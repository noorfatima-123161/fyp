@extends(auth()->user()->hasRole('Admin') ? 'layouts.admin' : (auth()->user()->hasRole('Doctor') ? 'layouts.doctor' : 'layouts.patient'))

@section('title', 'Secure Messaging')
@section('header', 'Real-Time Chat')

@section('content')
<div class="flex h-[calc(100vh-12rem)] bg-gray-900/60 backdrop-blur-xl border border-gray-700/50 rounded-2xl overflow-hidden shadow-2xl">
    
    <!-- Sidebar: Contacts & Conversations -->
    <div class="w-1/3 border-r border-gray-700/50 flex flex-col bg-gray-800/40">
        <div class="p-4 border-b border-gray-700/50">
            <h3 class="text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-400">Conversations</h3>
        </div>
        
        <div class="flex-1 overflow-y-auto space-y-1 p-2">
            @forelse($conversations as $conv)
                @php 
                    $otherPerson = $isDoctor ? $conv->patient->user : $conv->doctor; 
                    $isActive = $activeConversation && $activeConversation->id == $conv->id;
                    $unreadCount = $conv->messages->where('is_read', false)->where('sender_id', '!=', auth()->id())->count();
                @endphp
                <a href="{{ route('chat.index', ['c' => $conv->id]) }}" class="block p-4 rounded-xl transition-all {{ $isActive ? 'bg-cyan-500/20 border border-cyan-500/30' : 'hover:bg-gray-700/50' }}">
                    <div class="flex justify-between items-center">
                        <span class="text-white font-semibold">{{ $otherPerson->name }}</span>
                        @if($unreadCount > 0)
                            <span class="bg-cyan-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $unreadCount }}</span>
                        @endif
                    </div>
                    <div class="text-gray-400 text-sm mt-1 truncate">
                        {{ $conv->messages->last() ? $conv->messages->last()->message : 'Click to start chatting' }}
                    </div>
                </a>
            @empty
                <div class="text-gray-500 p-4 text-center">No active conversations.</div>
            @endforelse
        </div>
        
        <!-- Start New Chat -->
        <div class="p-4 border-t border-gray-700/50">
            <form action="{{ route('chat.start') }}" method="POST" class="flex gap-2">
                @csrf
                <select name="contact_id" class="flex-1 bg-gray-700 text-white rounded-lg border-none focus:ring-2 focus:ring-cyan-500 text-sm">
                    <option value="">New Message to...</option>
                    @foreach($availableContacts as $contact)
                        @php $contactUser = $isDoctor ? $contact->user : $contact; @endphp
                        <option value="{{ $contactUser->id }}">{{ $contactUser->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-white p-2 rounded-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Chat Area -->
    <div class="w-2/3 flex flex-col relative">
        @if($activeConversation)
            @php $chatPartner = $isDoctor ? $activeConversation->patient->user : $activeConversation->doctor; @endphp
            <div class="p-4 border-b border-gray-700/50 bg-gray-800/60 backdrop-blur-md flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-cyan-400 to-blue-500 flex items-center justify-center text-white font-bold">
                        {{ substr($chatPartner->name, 0, 1) }}
                    </div>
                    <h3 class="text-xl font-bold text-white">{{ $chatPartner->name }}</h3>
                </div>
            </div>
            
            <div id="chat-messages" class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-900/30">
                <!-- Messages loaded via JS polling -->
                <div class="flex justify-center"><span class="text-gray-500 animate-pulse">Loading messages...</span></div>
            </div>

            <div class="p-4 bg-gray-800/80 border-t border-gray-700/50">
                <form id="sendMessageForm" class="flex gap-4">
                    @csrf
                    <input type="text" id="messageInput" autocomplete="off" placeholder="Type your message..." class="flex-1 bg-gray-700 text-white rounded-full px-6 py-3 border-none focus:ring-2 focus:ring-cyan-500 transition-all">
                    <button type="submit" class="bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-400 hover:to-blue-500 text-white rounded-full w-12 h-12 flex items-center justify-center shadow-lg transform hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 ml-1 transform rotate-45" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    </button>
                </form>
            </div>
            
            <script>
                const conversationId = {{ $activeConversation->id }};
                const currentUserId = {{ auth()->id() }};
                const messagesContainer = document.getElementById('chat-messages');
                const form = document.getElementById('sendMessageForm');
                const input = document.getElementById('messageInput');
                let lastMessageCount = 0;

                async function fetchMessages() {
                    try {
                        const response = await fetch(`/chat/${conversationId}/messages`);
                        const messages = await response.json();
                        
                        if (messages.length !== lastMessageCount) {
                            lastMessageCount = messages.length;
                            messagesContainer.innerHTML = '';
                            
                            messages.forEach(msg => {
                                const isMe = msg.sender_id === currentUserId;
                                const wrapperDiv = document.createElement('div');
                                wrapperDiv.className = `flex ${isMe ? 'justify-end' : 'justify-start'}`;
                                
                                const bubbleDiv = document.createElement('div');
                                bubbleDiv.className = `max-w-[70%] rounded-2xl px-5 py-3 shadow-md ${isMe ? 'bg-cyan-600 text-white rounded-br-sm' : 'bg-gray-700 text-gray-100 rounded-bl-sm'}`;
                                bubbleDiv.innerText = msg.message;
                                
                                wrapperDiv.appendChild(bubbleDiv);
                                messagesContainer.appendChild(wrapperDiv);
                            });
                            
                            messagesContainer.scrollTop = messagesContainer.scrollHeight;
                        }
                    } catch (e) { console.error('Polling error', e); }
                }

                form.addEventListener('submit', async (e) => {
                    e.preventDefault();
                    if(!input.value.trim()) return;
                    const msg = input.value;
                    input.value = '';
                    
                    try {
                        await fetch(`/chat/${conversationId}/messages`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ message: msg })
                        });
                        fetchMessages(); // instantly refresh
                    } catch (e) { console.error('Send error', e); }
                });

                // Poll every 3 seconds
                setInterval(fetchMessages, 3000);
                fetchMessages(); // initial load
            </script>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-gray-500">
                <svg class="w-20 h-20 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                <p class="text-xl">Select a conversation or start a new one.</p>
            </div>
        @endif
    </div>
</div>
@endsection
