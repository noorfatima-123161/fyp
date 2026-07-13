@extends('layouts.admin')
@section('title', 'Support Tickets')
@section('header', 'Support Tickets')

@section('content')
<div class="section-card">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
        <h3 class="text-sm font-bold text-slate-800">All Support Tickets</h3>
        <span class="text-xs text-slate-500">{{ $tickets->total() }} total tickets</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs">
            <thead>
                <tr class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">#</th>
                    <th class="px-4 py-3 text-left font-semibold">Name</th>
                    <th class="px-4 py-3 text-left font-semibold">Email</th>
                    <th class="px-4 py-3 text-left font-semibold">Reason</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-left font-semibold">Submitted</th>
                    <th class="px-4 py-3 text-left font-semibold"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($tickets as $t)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 text-slate-500">{{ $t->id }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $t->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $t->email }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $t->reason }}</td>
                    <td class="px-4 py-3">
                        @if($t->status == 'responded')
                            <span class="status-badge badge-confirmed">Responded</span>
                        @elseif($t->status == 'closed')
                            <span class="status-badge badge-cancelled">Closed</span>
                        @else
                            <span class="status-badge badge-pending">Open</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $t->created_at->diffForHumans() }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('admin.support-tickets.show', $t->id) }}" class="text-blue-600 text-xs font-semibold hover:underline">View →</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 font-medium">No tickets found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($tickets->hasPages())
    <div class="px-5 py-3 border-t border-slate-100">
        {{ $tickets->links() }}
    </div>
    @endif
</div>
@endsection
