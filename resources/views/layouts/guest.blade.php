<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>HMS Portal | Authentication</title>

    <!-- Tailwind CSS (via CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2b333e',
                        clinical: {
                            bg: '#f8fafc',
                            card: '#ffffff',
                            border: '#e2e8f0',
                            teal: '#2b333e',
                            emerald: '#1e293b',
                            muted: '#64748b'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
        .glass-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02);
        }
    </style>
</head>
<body class="text-gray-900 antialiased bg-clinical-bg min-h-screen flex items-center justify-center p-4 relative overflow-x-hidden">

    <!-- Subtle blur decorations -->
    <div class="absolute -left-32 -top-32 w-96 h-96 bg-slate-200/50 rounded-full blur-3xl"></div>
    <div class="absolute -right-32 -bottom-32 w-96 h-96 bg-slate-200/50 rounded-full blur-3xl"></div>

    <div class="w-full max-w-md relative z-10">
        
        <!-- Header / Logo -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center space-x-2.5 bg-white border border-gray-200 px-4 py-2 rounded-2xl mb-3 shadow-sm">
                <div class="w-2.5 h-2.5 rounded-full bg-primary animate-pulse"></div>
                <span class="text-sm font-semibold tracking-wider text-gray-900">
                    HMS CarePortal
                </span>
            </div>
            <p class="text-xs text-gray-500">Professional Clinical Operations & Patient Management</p>
        </div>

        <!-- Auth Card -->
        <div class="glass-card w-full p-8 rounded-3xl shadow-lg">
            {{ $slot }}
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-6 text-[10px] text-gray-400 font-medium">
            HMS CarePortal &copy; {{ date('Y') }}. HIPAA Compliant & Secure.
        </div>
    </div>
</body>
</html>
