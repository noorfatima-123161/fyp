<!-- Add this widget to your Dashboard View -->
<div class="mt-8 bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">Recent System Activity</h3>
    </div>
    <ul class="divide-y divide-gray-200">
        @foreach(\App\Models\ActivityLog::with('user')->latest()->take(10)->get() as $log)
            <li class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-600">{{ $log->action }}</p>
                        <p class="text-sm text-gray-500">{{ $log->description }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-gray-400">{{ $log->created_at->format('M d, H:i') }}</p>
                        <p class="text-xs text-gray-400">by {{ $log->user ? $log->user->name : 'System' }}</p>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</div>
