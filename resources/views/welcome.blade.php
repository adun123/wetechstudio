<x-app-layout>
    <!-- Home / Hero Section -->
    <section class="relative pt-20">
        <!-- Hero Image Background with 3–5 rotating images -->
        <div class="relative overflow-hidden rounded-none shadow-xl h-[60vh] sm:h-[70vh]">
            <!-- Each image: zoom-in 10s, fade 1s, then stay 4s -->
            <div class="absolute inset-0 animate-[zoomFade_15s_infinite]">
                <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?q=80&w=1920&auto=format&fit=crop" alt="WeTech Studio Hero 1" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 animate-[zoomFade_15s_infinite_3s]">
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1920&auto=format&fit=crop" alt="WeTech Studio Hero 2" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 animate-[zoomFade_15s_infinite_6s]">
                <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3?q=80&w=1920&auto=format&fit=crop" alt="WeTech Studio Hero 3" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 animate-[zoomFade_15s_infinite_9s]">
                <img src="https://images.unsplash.com/photo-1559028006-448665bd7c7f?q=80&w=1920&auto=format&fit=crop" alt="WeTech Studio Hero 4" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 animate-[zoomFade_15s_infinite_12s]">
                <img src="https://images.unsplash.com/photo-1557804506-669a67965ba0?q=80&w=1920&auto=format&fit=crop" alt="WeTech Studio Hero 5" class="w-full h-full object-cover">
            </div>

            <!-- Overlay gradient for readability -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/20 to-transparent"></div>

            <!-- Headline + subtext on top of image -->
            <div class="absolute inset-0 flex items-center">
                <div class="w-full px-8 sm:px-12 lg:px-16">
                    <div class="max-w-3xl">
                        <h1 class="text-white text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight">
                            Transformasikan Ide Bisnismu Menjadi Produk Digital Nyata.
                        </h1>
                        <p class="mt-4 text-white/90 text-base sm:text-lg lg:text-xl max-w-2xl">
                            WeTech Studio membantu brand dan bisnis membangun website, aplikasi, dan sistem yang cepat, modern, dan efisien.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Glass Cards: Kanan & Kiri -->
            <div class="pointer-events-none">
                <!-- Left card -->
                <a href="{{ url('/#contact') }}" class="pointer-events-auto absolute left-6 sm:left-10 top-8 sm:top-10 backdrop-blur-md bg-white/70 border border-white/60 shadow-lg rounded-xl px-4 py-3 flex items-center gap-3 hover:bg-white/80 transition">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-semibold">💬</span>
                    <span class="text-blue-900 font-semibold">Konsultasi Sekarang</span>
                </a>

                <!-- Right card -->
                <a href="{{ url('/#portfolio') }}" class="pointer-events-auto absolute right-6 sm:right-10 bottom-8 sm:bottom-10 backdrop-blur-md bg-white/70 border border-white/60 shadow-lg rounded-xl px-4 py-3 flex items-center gap-3 hover:bg-white/80 transition">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-purple-600 text-white font-semibold">🗂️</span>
                    <span class="text-blue-900 font-semibold">Lihat Portofolio</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Tailwind custom animation keyframes -->
    <style>
        @keyframes zoomFade {
            0%   { opacity: 0; transform: scale(1); }
            6.67% { opacity: 1; }
            26.67% { opacity: 1; }
            33.33% { opacity: 0; transform: scale(1.1); }
            100% { opacity: 0; transform: scale(1.1); }
        }
    </style>

    <!-- Optional spacing after hero -->
    <div class="h-10"></div>

    <!-- About Section -->
    <section id="about" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-6 lg:px-8">
            <!-- Heading -->
            <div class="text-center mb-12">
                <h2 class="text-3xl sm:text-4xl font-extrabold text-gray-900 animate-[fadeInUp_1s_ease-out]">
                    Tentang WeTech Studio
                </h2>
                <p class="mt-4 text-lg text-gray-600 max-w-3xl mx-auto animate-[fadeInUp_1s_ease-out_0.2s]">
                    Kami adalah bagian dari WeTech Group yang berfokus pada pengembangan produk digital — mulai dari website, aplikasi mobile, hingga sistem bisnis custom.  
                    Dengan tim profesional di bidang teknologi dan desain, kami siap membawa ide Anda menjadi solusi digital nyata.
                </p>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">
                <div class="animate-[fadeInUp_1s_ease-out_0.4s]">
                    <div class="text-4xl font-bold text-indigo-600">50+</div>
                    <div class="mt-2 text-gray-700">Proyek Selesai</div>
                </div>
                <div class="animate-[fadeInUp_1s_ease-out_0.6s]">
                    <div class="text-4xl font-bold text-indigo-600">20+</div>
                    <div class="mt-2 text-gray-700">Klien Aktif</div>
                </div>
                <div class="animate-[fadeInUp_1s_ease-out_0.8s]">
                    <div class="text-4xl font-bold text-indigo-600">5</div>
                    <div class="mt-2 text-gray-700">Tahun Pengalaman</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional keyframes for scroll-triggered fade-in -->
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-app-layout>
