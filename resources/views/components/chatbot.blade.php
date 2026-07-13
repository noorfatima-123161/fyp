@php
    $role = auth()->user() ? auth()->user()->getRoleNames()->first() : 'Patient';
@endphp

<!-- Chatbot Button -->
<button id="hms-chatbot-btn" class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 rounded-full bg-gradient-to-tr from-indigo-600 to-teal-500 text-white shadow-lg hover:shadow-xl transition-all duration-300 transform hover:scale-110 focus:outline-none group">
    <!-- Icon -->
    <svg class="w-7 h-7 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <!-- Head outline -->
        <rect x="4" y="7" width="16" height="12" rx="3" />
        <!-- Antenna -->
        <path d="M12 7V4m0 0a1 1 0 110-2 1 1 0 010 2z" />
        <!-- Eyes -->
        <path d="M9 12h.01M15 12h.01" stroke-linecap="round" stroke-width="3" />
        <!-- Smile -->
        <path d="M9 15c1 1 3 1 4 0" stroke-linecap="round" />
        <!-- Ears -->
        <path d="M2 11v4M22 11v4" stroke-linecap="round" />
    </svg>
    <!-- Pulse Effect -->
    <span class="absolute inset-0 rounded-full bg-teal-400 opacity-20 animate-ping pointer-events-none"></span>
</button>

<!-- Chatbot Panel -->
<div id="hms-chatbot-panel" class="fixed bottom-24 right-6 z-50 w-[350px] sm:w-[400px] h-[500px] rounded-2xl border border-white/20 shadow-2xl flex flex-col overflow-hidden transition-all duration-300 transform scale-95 opacity-0 pointer-events-none" style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);">
    <!-- Header -->
    <div class="p-4 bg-gradient-to-r from-[#1a3a6b] to-indigo-800 text-white flex items-center justify-between shadow-md">
        <div class="flex items-center space-x-3">
            <div class="w-2.5 h-2.5 bg-emerald-400 rounded-full animate-pulse"></div>
            <div>
                <h4 class="text-sm font-bold tracking-wide">HMS Assist</h4>
                <p class="text-[10px] text-indigo-200">Local AI chatbot (Offline)</p>
            </div>
        </div>
        <button id="hms-chatbot-close" class="text-white/80 hover:text-white transition-colors focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Messages -->
    <div id="hms-chatbot-messages" class="flex-1 p-4 overflow-y-auto space-y-3 flex flex-col text-xs scroll-smooth">
        <!-- Bot Greeting -->
        <div class="bg-indigo-50 border border-indigo-100/50 text-slate-700 p-3 rounded-2xl rounded-tl-none self-start max-w-[80%] shadow-sm">
            <p class="font-semibold text-indigo-700 mb-1">HMS Assistant</p>
            <p>Hello! I am your HMS client-side assistant. How can I help you navigate your portal today?</p>
        </div>

        <!-- Suggestion Chips Container -->
        <div id="hms-chatbot-suggestions" class="flex flex-wrap gap-1.5 py-1">
            @if($role === 'Doctor')
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">How to write prescriptions?</button>
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">Where are my appointments?</button>
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">How to view patient vitals?</button>
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">How to update laboratory results?</button>
            @else
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">How to book an appointment?</button>
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">Where are my prescriptions?</button>
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">How to view lab reports?</button>
                <button class="suggestion-chip px-2.5 py-1 bg-white border border-slate-200 hover:border-indigo-400 hover:bg-indigo-50/50 text-[11px] text-indigo-600 rounded-full transition-all duration-200 font-medium shadow-sm">Where is billing invoice?</button>
            @endif
        </div>
    </div>

    <!-- Input Footer -->
    <div class="p-3 border-t border-slate-200/50 bg-white/50 flex items-center space-x-2">
        <input type="text" id="hms-chatbot-input" class="flex-1 px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 bg-white/80" placeholder="Type a message or question...">
        <button id="hms-chatbot-send" class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center hover:bg-indigo-700 transition-colors focus:outline-none">
            <svg class="w-4 h-4 transform rotate-90" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
            </svg>
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const chatBtn = document.getElementById('hms-chatbot-btn');
    const chatPanel = document.getElementById('hms-chatbot-panel');
    const closeBtn = document.getElementById('hms-chatbot-close');
    const sendBtn = document.getElementById('hms-chatbot-send');
    const chatInput = document.getElementById('hms-chatbot-input');
    const messagesContainer = document.getElementById('hms-chatbot-messages');
    const userRole = "{{ $role }}";

    // Open/Close toggle
    chatBtn.addEventListener('click', () => {
        chatPanel.classList.toggle('scale-95');
        chatPanel.classList.toggle('opacity-0');
        chatPanel.classList.toggle('pointer-events-none');
    });

    closeBtn.addEventListener('click', () => {
        chatPanel.classList.add('scale-95');
        chatPanel.classList.add('opacity-0');
        chatPanel.classList.add('pointer-events-none');
    });

    // Local Knowledge Base
    const chatResponses = [
        {
            keywords: ["hi", "hello", "hey", "greetings", "assalam", "aoa"],
            response: "Hello! I am your local Hospital Management System chatbot. How can I help you today?"
        },
        {
            keywords: ["disease", "diseases", "treatment", "treatments", "illness", "illnesses", "care", "specialties", "departments", "department"],
            response: "We treat a wide range of diseases and provide treatments in major departments: General Medicine, Pediatrics (child care), Orthopedics (bone & joint pain), Cardiology (heart care), Gynecology (women's health), and Emergency Triage."
        },
        {
            keywords: ["doctor time", "doctor availability", "doctor schedule", "doctor hours", "available doctors", "dr. smith", "timings", "timing", "schedule", "dr smith"],
            response: "Our hospital doctors are generally available from Monday to Saturday, 9:00 AM to 5:00 PM. Specifically: Dr. Smith (General Physician) is available from 9:00 AM - 1:00 PM. Specialised consultants (Cardiology, Orthopedics) can be booked via appointment slots from the dashboard."
        },
        {
            keywords: ["dashboard", "home", "main page"],
            response: userRole === 'Doctor' 
                ? "Your Doctor Dashboard lists today's schedule, total appointments, pending lab reports, and recent prescriptions. You can click 'Doctor Dashboard' in the sidebar to return here."
                : "Your Patient Dashboard displays your upcoming appointments, recent prescriptions, lab reports, and billing status. Click 'Patient Dashboard' in the sidebar to return here."
        },
        {
            keywords: ["appointment", "appointments", "book", "date", "slot"],
            response: userRole === 'Doctor'
                ? "You can view, schedule, and change statuses of appointments under the 'Appointments' tab in the sidebar."
                : "To book or view your appointments, navigate to the 'Appointments' section in the sidebar, select a doctor and date, and choose a time."
        },
        {
            keywords: ["prescription", "prescriptions", "medicine", "pharmacy", "dispense", "medicines"],
            response: userRole === 'Doctor'
                ? "Go to the 'Prescriptions' tab in the sidebar and click 'Create Prescription' to prescribe medications, set dosages, and send it directly to the pharmacy."
                : "You can find your prescriptions under the 'Prescriptions' section in the sidebar. You can also view if your medicines have been dispensed by the pharmacy."
        },
        {
            keywords: ["record", "records", "medical records", "vitals", "history"],
            response: userRole === 'Doctor'
                ? "You can view patient records and check their vitals by going to the 'Patients' list and selecting the specific patient."
                : "Under the 'Medical Records' page in the sidebar, you can review all details of your past diagnostics and treatments."
        },
        {
            keywords: ["lab", "report", "reports", "laboratory", "pdf"],
            response: userRole === 'Doctor'
                ? "Under the 'Lab Results' section in the sidebar, you can enter diagnostic details and create or edit reports for patients."
                : "Under the 'Lab Reports' section in the sidebar, you can view and download PDF versions of your diagnostic reports."
        },
        {
            keywords: ["billing", "billing & payments", "invoice", "payment", "bills", "outstanding"],
            response: userRole === 'Doctor'
                ? "Go to the 'Billing' page in the sidebar to inspect patient invoices, payments, and generated reports."
                : "Under 'Billing & Payments' in the sidebar, you can check outstanding invoices and make secure online payments."
        },
        {
            keywords: ["message", "messages", "chat", "conversation", "inbox"],
            response: "In the 'Messages' tab, you can start or resume secure real-time conversations with doctors or patients under your care."
        },
        {
            keywords: ["profile", "settings", "credentials", "password", "email", "height", "weight"],
            response: "Go to the 'Profile Settings' page in the sidebar to change your personal details, update your password, or change system credentials."
        },
        {
            keywords: ["emergency", "admit", "triage", "discharge", "bed"],
            response: "If you are experiencing a life-threatening situation, please call our 24/7 helpline immediately or go to the nearest emergency room."
        },
        {
            keywords: ["help", "support", "ticket", "tickets", "problem", "issue"],
            response: "For system support or technical issues, you can file a support ticket from your portal or contact us directly at support@hms.com."
        }
    ];

    // Response Search Logic
    function getResponse(input) {
        const cleanInput = input.toLowerCase().trim();
        let bestMatch = null;
        let maxScore = 0;

        for (const item of chatResponses) {
            let score = 0;
            for (const kw of item.keywords) {
                if (cleanInput.includes(kw)) {
                    score += kw.length; // Priority to longer matching keywords
                }
            }
            if (score > maxScore) {
                maxScore = score;
                bestMatch = item;
            }
        }

        if (bestMatch) {
            return bestMatch.response;
        }

        // Fallback responses tailored to the app
        return "I'm not fully sure about that. Try asking about your dashboard, appointments, prescriptions, billing, lab reports, or messages.";
    }

    // Append Message to UI
    function appendMessage(sender, text, isBot = false) {
        const msgDiv = document.createElement('div');
        msgDiv.className = isBot
            ? "bg-indigo-50 border border-indigo-100/50 text-slate-700 p-3 rounded-2xl rounded-tl-none self-start max-w-[80%] shadow-sm"
            : "bg-indigo-600 text-white p-3 rounded-2xl rounded-tr-none self-end max-w-[80%] shadow-sm";

        if (isBot) {
            const label = document.createElement('p');
            label.className = "font-semibold text-indigo-700 mb-1";
            label.innerText = "HMS Assistant";
            msgDiv.appendChild(label);
        }

        const content = document.createElement('p');
        content.innerText = text;
        msgDiv.appendChild(content);

        // Remove suggestions from flow when a message is added
        const suggestions = document.getElementById('hms-chatbot-suggestions');
        if (suggestions) {
            messagesContainer.insertBefore(msgDiv, suggestions);
        } else {
            messagesContainer.appendChild(msgDiv);
        }

        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Simulate Bot Typing Indicator
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.id = "hms-chatbot-typing";
        typingDiv.className = "bg-indigo-50 border border-indigo-100/50 text-slate-500 p-3 rounded-2xl rounded-tl-none self-start max-w-[80%] shadow-sm flex items-center space-x-1.5";
        typingDiv.innerHTML = `
            <div class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
            <div class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
            <div class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
        `;
        
        const suggestions = document.getElementById('hms-chatbot-suggestions');
        if (suggestions) {
            messagesContainer.insertBefore(typingDiv, suggestions);
        } else {
            messagesContainer.appendChild(typingDiv);
        }
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        return typingDiv;
    }

    // Process Message Input
    function handleSend() {
        const text = chatInput.value.trim();
        if (!text) return;

        appendMessage("User", text, false);
        chatInput.value = '';

        const typing = showTypingIndicator();

        // Simulate network/AI delay
        const delay = Math.floor(Math.random() * (1200 - 600 + 1)) + 600;
        setTimeout(() => {
            typing.remove();
            const reply = getResponse(text);
            appendMessage("Bot", reply, true);
        }, delay);
    }

    // Event Listeners
    sendBtn.addEventListener('click', handleSend);
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') handleSend();
    });

    // Suggestion Chips Click
    document.querySelectorAll('.suggestion-chip').forEach(chip => {
        chip.addEventListener('click', function () {
            chatInput.value = this.innerText;
            handleSend();
        });
    });
});
</script>
