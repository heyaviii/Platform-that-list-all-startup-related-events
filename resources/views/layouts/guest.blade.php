<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>StartupSphere - Join the Hub</title>

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Tailwind Compilation -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                font-family: 'Plus Jakarta Sans', sans-serif;
            }
            h1, h2, h3, h4, h5, h6 {
                font-family: 'Outfit', sans-serif;
            }
            .glassmorphism {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(16px);
                border: 1px solid rgba(226, 232, 240, 0.8);
            }
            .dark .glassmorphism {
                background: rgba(15, 23, 42, 0.45);
                border: 1px solid rgba(51, 65, 85, 0.35);
            }
            .radial-glow {
                background: radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.15) 0%, rgba(168, 85, 247, 0.05) 50%, transparent 100%);
            }
        </style>
        <script>
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 min-h-screen flex flex-col justify-center items-center p-6 relative overflow-hidden radial-glow transition-colors duration-300">
        
        <!-- Background Glowing Orbs -->
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-600/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-[120px] pointer-events-none"></div>

        <!-- Inner Container -->
        <div class="w-full sm:max-w-md z-10 flex flex-col items-center">
            
            <!-- Branding/Logo -->
            <div class="mb-8 flex flex-col items-center">
                <a href="/" class="flex items-center space-x-3 mb-2 transform hover:scale-105 transition duration-300">
                    <span class="p-3 bg-gradient-to-tr from-purple-600 to-indigo-600 rounded-2xl text-white font-extrabold text-2xl shadow-xl shadow-purple-500/20">SS</span>
                    <span class="text-3xl font-extrabold bg-gradient-to-r from-purple-400 to-indigo-400 bg-clip-text text-transparent tracking-wide">StartupSphere</span>
                </a>
                <p class="text-xs text-slate-400 font-medium tracking-wide uppercase">Scale your ideas to the next level</p>
            </div>

            <!-- Auth Form Card -->
            <div class="w-full glassmorphism px-8 py-10 shadow-2xl rounded-3xl relative overflow-hidden border border-slate-800/80">
                <!-- Sleek Card Border Accent -->
                <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-purple-500 to-indigo-500"></div>

                {{ $slot }}
            </div>
            
            <a href="/" class="mt-8 text-xs text-slate-500 hover:text-purple-400 transition duration-200 flex items-center space-x-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Back to Landing Page</span>
            </a>
        </div>
    </body>
</html>
