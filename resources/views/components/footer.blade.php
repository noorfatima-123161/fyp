<!-- resources/views/components/footer.blade.php -->
<footer class="w-full bg-[#2b333e] text-gray-300 pt-16 pb-8 z-10 relative overflow-hidden border-t border-slate-700">
    <div class="max-w-[1400px] mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
            
            <!-- Brand & About -->
            <div class="col-span-1 md:col-span-1 space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="h-10 w-10 rounded-xl bg-slate-700 flex items-center justify-center border border-slate-600">
                        <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 10.5V20a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-9.5m14 0a2 2 0 0 0-2-2h-3m-7 2a2 2 0 0 1 2-2h3m-6 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v6.5M12 11h.01M12 15h.01M12 18h.01"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-bold tracking-wider text-white">HMS CarePortal</span>
                </div>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Empowering modern healthcare through streamlined workflows, secure digital vaults, and AI-driven clinical routing.
                </p>
                <div class="flex space-x-4 pt-2">
                    <!-- Social Icons Mockups -->
                    <a href="#" class="h-8 w-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 hover:text-white hover:bg-slate-700 hover:border-slate-600 transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="h-8 w-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-300 hover:text-white hover:bg-slate-700 hover:border-slate-600 transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-span-1">
                <h4 class="text-white font-bold text-md mb-4">Portals & Access</h4>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li><a href="{{ route('login') }}?role=Patient" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> Patient Gateway</a></li>
                    <li><a href="{{ route('login') }}?role=Doctor" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> Practitioner Station</a></li>
                    <li><a href="{{ route('login') }}?role=Admin" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> Command Control</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> New Registration</a></li>
                </ul>
            </div>

            <!-- Explore -->
            <div class="col-span-1">
                <h4 class="text-white font-bold text-md mb-4">Explore</h4>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li><a href="{{ route('services') }}" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> Medical Services</a></li>
                    <li><a href="{{ route('metrics') }}" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> Core Metrics</a></li>
                    <li><a href="#" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> Telemedicine Info</a></li>
                    <li><a href="#" class="hover:text-white transition-colors flex items-center"><span class="mr-2 text-slate-500">▹</span> Smart Diagnostics</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-span-1">
                <h4 class="text-white font-bold text-md mb-4">Contact & Support</h4>
                <ul class="space-y-4 text-sm text-slate-300">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-slate-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>support@careportal.hms<br><span class="text-xs text-slate-500">24/7 Monitored</span></span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-slate-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>+1 (800) 123-4567<br><span class="text-xs text-slate-500">Emergency Line: 911</span></span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 text-slate-400 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>123 Medical Plaza, New York<br><span class="text-xs text-slate-500">Suite 10</span></span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-slate-700 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} Hospital Management System. All rights reserved. Certified clinician directories are encrypted and HIPAA compliant.</p>
            <div class="flex space-x-6">
                <a href="#" class="hover:text-white transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white transition-colors">Terms of Service</a>
                <a href="#" class="hover:text-white transition-colors flex items-center">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse mr-2"></span>
                    System Status: Operational
                </a>
            </div>
        </div>
    </div>
</footer>
