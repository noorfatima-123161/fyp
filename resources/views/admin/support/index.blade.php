<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Tickets</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6">
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Support Tickets</h1>

    <div class="bg-white shadow rounded-lg p-4">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-500 uppercase">
                    <th class="py-2">#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Reason</th>
                    <th>Submitted</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($tickets as $t)
                <tr class="border-t">
                    <td class="py-3">{{ $t->id }}</td>
                    <td>{{ $t->name }}</td>
                    <td>{{ $t->email }}</td>
                    <td>{{ $t->reason }}</td>
                    <td>{{ $t->created_at->diffForHumans() }}</td>
                    <td class="text-right"><a href="{{ route('admin.support-tickets.show', $t->id) }}" class="text-primary text-xs font-semibold">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-6 text-center text-gray-500">No tickets found.</td></tr>
            @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $tickets->links() }}</div>
    </div>
</div>
</body>
</html>
