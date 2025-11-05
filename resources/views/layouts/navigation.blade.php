<nav x-data="{ open: false }" class="fixed top-0 inset-x-0 z-50 w-full">
    <!-- Fonts + small navbar-specific styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@400;600;700&family=Sora:wght@400;600;700&display=swap');
        .wetech-font { font-family: 'Inter','Poppins','Sora',system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,'Noto Sans',sans-serif; }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; left: 0; bottom: -2px; height: 2px; width: 0; background: linear-gradient(90deg, #2563EB, #7C3AED); transition: width .25s ease; }
        .nav-link:hover::after { width: 100%; }
    </style>

    <!-- Primary Navigation -->
    <div class="wetech-font bg-white/70 backdrop-blur-md supports-[backdrop-filter]:bg-white/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center">
                        <span class="text-2xl font-extrabold tracking-tight text-blue-900">WeTech</span>
                        <span class="sr-only">We Technology</span>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden md:flex md:items-center md:space-x-8">
                    <a href="{{ url('/') }}" class="nav-link text-[15px] font-medium text-blue-900 hover:text-indigo-700 transition">Home</a>
                    <a href="{{ url('/#about') }}" class="nav-link text-[15px] font-medium text-blue-900 hover:text-indigo-700 transition">About</a>
                    <a href="{{ url('/#services') }}" class="nav-link text-[15px] font-medium text-blue-900 hover:text-indigo-700 transition">Services</a>
                    <a href="{{ url('/#portfolio') }}" class="nav-link text-[15px] font-medium text-blue-900 hover:text-indigo-700 transition">Portfolio</a>
                    <a href="{{ url('/blog') }}" class="nav-link text-[15px] font-medium text-blue-900 hover:text-indigo-700 transition">Blog</a>
                    <a href="{{ url('/#contact') }}" class="nav-link text-[15px] font-medium text-blue-900 hover:text-indigo-700 transition">Contact</a>

                    <a href="{{ url('/#quote') }}" class="ml-2 inline-flex items-center rounded-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white px-4 py-2 text-sm font-semibold shadow-sm hover:shadow-md hover:opacity-90 transition">
                        {{ __('Get a Quote') }}
                    </a>
                </div>

                <!-- Mobile hamburger -->
                <div class="flex md:hidden">
                    <button @click="open = !open" aria-label="Toggle navigation" class="inline-flex items-center justify-center p-2 rounded-md text-blue-900 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        <svg x-show="!open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="open" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" x-transition class="md:hidden bg-white/80 backdrop-blur-md supports-[backdrop-filter]:bg-white/60 border-t border-gray-100">
        <div class="px-4 pt-2 pb-3 space-y-1 wetech-font">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-900 hover:bg-blue-50">Home</a>
            <a href="{{ url('/#about') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-900 hover:bg-blue-50">About</a>
            <a href="{{ url('/#services') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-900 hover:bg-blue-50">Services</a>
            <a href="{{ url('/#portfolio') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-900 hover:bg-blue-50">Portfolio</a>
            <a href="{{ url('/blog') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-900 hover:bg-blue-50">Blog</a>
            <a href="{{ url('/#contact') }}" class="block px-3 py-2 rounded-md text-base font-medium text-blue-900 hover:bg-blue-50">Contact</a>
            <a href="{{ url('/#quote') }}" class="mt-2 block w-full text-center rounded-full bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 text-white px-4 py-2 text-base font-semibold shadow-sm hover:shadow-md hover:opacity-90 transition">{{ __('Konsultasi Gratis') }}</a>
        </div>
    </div>
</nav>
