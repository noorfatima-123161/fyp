@extends('layouts.admin')
@section('title', 'Ticket #' . $ticket->id)
@section('header', 'Support Ticket #' . $ticket->id)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.support-tickets.index') }}" class="text-blue-600 text-xs font-semibold hover:underline">← Back to all tickets</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    {{-- Ticket Details --}}
    <div class="section-card lg:col-span-2">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800">Ticket Details</h3>
            @if($ticket->status == 'responded')
                <span class="status-badge badge-confirmed">Responded</span>
            @elseif($ticket->status == 'closed')
                <span class="status-badge badge-cancelled">Closed</span>
            @else
                <span class="status-badge badge-pending">Open</span>
            @endif
        </div>
        <div class="p-5 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold mb-1">Name</p>
                    <p class="text-sm text-slate-800 font-medium">{{ $ticket->name }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold mb-1">Email</p>
                    <p class="text-sm text-slate-800 font-medium">{{ $ticket->email }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold mb-1">Reason</p>
                    <p class="text-sm text-slate-800 font-medium">{{ $ticket->reason }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold mb-1">Submitted</p>
                    <p class="text-sm text-slate-800 font-medium">{{ $ticket->created_at->toDayDateTimeString() }}</p>
                </div>
            </div>
            <div>
                <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold mb-1">Message</p>
                <div class="mt-1 p-4 bg-slate-50 rounded-lg text-sm text-slate-700 leading-relaxed">{{ $ticket->message }}</div>
            </div>

            @if($ticket->admin_response)
            <div>
                <p class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold mb-1">Admin Response</p>
                <div class="mt-1 p-4 bg-blue-50 border border-blue-100 rounded-lg text-sm text-blue-800 leading-relaxed">{{ $ticket->admin_response }}</div>
                @if($ticket->responded_at)
                <p class="text-[10px] text-slate-400 mt-1">Responded {{ \Carbon\Carbon::parse($ticket->responded_at)->diffForHumans() }}</p>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- Reply Form --}}
    <div class="section-card">
        <div class="px-5 py-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-slate-800">Send Reply</h3>
        </div>
        <div class="p-5">
            <form action="{{ route('admin.support-tickets.reply', $ticket->id) }}" method="POST">
                @csrf
                <textarea name="admin_response" rows="8" 
                    class="w-full p-3 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-blue-400 bg-slate-50 resize-none" 
                    placeholder="Write your response to the user...">{{ old('admin_response', $ticket->admin_response ?? '') }}</textarea>
                @error('admin_response')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
                <button type="submit" class="mt-3 w-full px-4 py-2.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    Send Reply
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
