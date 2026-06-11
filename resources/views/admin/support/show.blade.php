<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Ticket #{{ $ticket->id }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6">
<div class="max-w-3xl mx-auto">
    <a href="{{ route('admin.support-tickets.index') }}" class="text-sm text-primary mb-4 inline-block">← Back</a>
    <div class="bg-white shadow rounded-lg p-6">
        <h1 class="text-xl font-bold mb-2">Ticket #{{ $ticket->id }}</h1>
        <div class="text-sm text-gray-600 mb-4">Submitted {{ $ticket->created_at->toDayDateTimeString() }}</div>

        <div class="grid grid-cols-1 gap-4">
            <div><strong>Name:</strong> {{ $ticket->name }}</div>
            <div><strong>Email:</strong> {{ $ticket->email }}</div>
            <div><strong>Reason:</strong> {{ $ticket->reason }}</div>
            <div><strong>Message:</strong>
                <div class="mt-2 p-3 bg-gray-50 rounded">{{ $ticket->message }}</div>
            </div>
                <div><strong>Status:</strong> {{ $ticket->status }}</div>
                @if(session('success'))
                    <div class="mt-3 p-3 bg-emerald-50 text-emerald-700 rounded">{{ session('success') }}</div>
                @endif

                <div class="mt-4">
                    <h3 class="font-semibold">Send Reply</h3>
                    <form action="{{ route('admin.support-tickets.reply', $ticket->id) }}" method="POST" class="mt-2">
                        @csrf
                        <textarea name="admin_response" rows="5" class="w-full p-3 border rounded" placeholder="Write your response to the user...">{{ $ticket->admin_response ?? '' }}</textarea>
                        <div class="mt-2 flex space-x-2">
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded">Send Reply</button>
                            <form action="#" method="post"></form>
                        </div>
                    </form>
                </div>
        </div>
    </div>
</div>
</body>
</html>
