<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SupportReply;
use Carbon\Carbon;

class SupportTicketController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.support.index', compact('tickets'));
    }

    public function show(SupportTicket $support_ticket)
    {
        return view('admin.support.show', ['ticket' => $support_ticket]);
    }

    // POST: reply to a support ticket and send email to the user
    public function reply(Request $request, SupportTicket $support_ticket)
    {
        $data = $request->validate([
            'admin_response' => 'required|string|max:2000'
        ]);

        $responseText = $data['admin_response'];

        // update ticket
        $support_ticket->update([
            'admin_response' => $responseText,
            'responded_at' => Carbon::now(),
            'status' => 'responded'
        ]);

        // send email to user (best-effort)
        try {
            Mail::to($support_ticket->email)->send(new SupportReply($support_ticket, $responseText));
        } catch (\Throwable $e) {
            logger()->error('Failed to send support reply: ' . $e->getMessage());
        }

        return back()->with('success', 'Reply sent to user and ticket updated.');
    }
}
