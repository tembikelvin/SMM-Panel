<section id="services" class="py-16 md:py-24 relative">
    <!-- Background accent -->
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-accent-500/5 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-primary-400 font-semibold text-sm uppercase tracking-wider mb-4">
                @lang(@$service['single']['heading'] ?? 'Our Services')
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                @lang(@$service['single']['title'] ?? 'Services We Offer')
            </h2>
            <p class="text-gray-400 text-lg">
                @lang(@strip_tags($service['single']['sub_title']) ?? 'Boost your presence across all major social platforms')
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-6">
            @forelse(@$service['multiple'] ?? [] as $item)
                <a href="{{ route('services') }}"
                   class="group glass rounded-2xl p-6 text-center hover:bg-white/10 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl hover:shadow-accent-500/10">
                    <!-- Icon -->
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        @if(isset($item->media->icon->path))
                            <img src="{{ getFile(@$item->media->icon->driver, @$item->media->icon->path) }}"
                                 alt="" class="w-10 h-10">
                        @else
                            <ion-icon name="logo-instagram" class="text-3xl text-accent-400"></ion-icon>
                        @endif
                    </div>

                    <!-- Title -->
                    <h3 class="text-white font-semibold text-sm md:text-base">
                        @lang(@$item->title)
                    </h3>
                </a>
            @empty
                <!-- Default services -->
                @foreach([
                    ['icon' => 'logo-instagram', 'color' => 'from-pink-500 to-purple-500', 'name' => 'Instagram'],
                    ['icon' => 'logo-facebook', 'color' => 'from-blue-600 to-blue-400', 'name' => 'Facebook'],
                    ['icon' => 'logo-youtube', 'color' => 'from-red-600 to-red-400', 'name' => 'YouTube'],
                    ['icon' => 'logo-twitter', 'color' => 'from-sky-500 to-sky-400', 'name' => 'Twitter'],
                    ['icon' => 'logo-tiktok', 'color' => 'from-gray-800 to-gray-600', 'name' => 'TikTok'],
                    ['icon' => 'logo-linkedin', 'color' => 'from-blue-700 to-blue-500', 'name' => 'LinkedIn'],
                    ['icon' => 'logo-twitch', 'color' => 'from-purple-600 to-purple-400', 'name' => 'Twitch'],
                    ['icon' => 'logo-discord', 'color' => 'from-indigo-600 to-indigo-400', 'name' => 'Discord'],
                    ['icon' => 'musical-notes', 'color' => 'from-green-600 to-green-400', 'name' => 'Spotify'],
                    ['icon' => 'globe-outline', 'color' => 'from-cyan-500 to-teal-400', 'name' => 'Web Traffic'],
                ] as $svc)
                    <a href="{{ route('services') }}"
                       class="group glass rounded-2xl p-6 text-center hover:bg-white/10 transition-all duration-300 hover:-translate-y-2">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gradient-to-br {{ $svc['color'] }} flex items-center justify-center group-hover:scale-110 transition-transform">
                            <ion-icon name="{{ $svc['icon'] }}" class="text-3xl text-white"></ion-icon>
                        </div>
                        <h3 class="text-white font-semibold text-sm md:text-base">@lang($svc['name'])</h3>
                    </a>
                @endforeach
            @endforelse
        </div>

        <!-- CTA -->
        <div class="text-center mt-12">
            <a href="{{ route('services') }}"
               class="inline-flex items-center gap-2 text-accent-400 hover:text-accent-300 font-semibold transition-colors">
                @lang('View All Services')
                <i data-feather="arrow-right" class="w-5 h-5"></i>
            </a>
        </div>
    </div>
</section>

