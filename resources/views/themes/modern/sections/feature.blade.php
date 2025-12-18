<section id="features" class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                @lang(@$feature['single']['heading'] ?? 'Why Choose Us')
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                @lang(@$feature['single']['title'] ?? 'Powerful Features for Your Growth')
            </h2>
            <p class="text-gray-400 text-lg">
                @lang(@strip_tags($feature['single']['sub_title']) ?? 'Everything you need to boost your social media presence')
            </p>
        </div>

        <!-- Features Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse(@$feature['multiple'] ?? [] as $item)
                <div class="group glass rounded-2xl p-6 md:p-8 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1">
                    <!-- Icon -->
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        @if(isset($item->media->icon->path))
                            <img src="{{ getFile(@$item->media->icon->driver, @$item->media->icon->path) }}"
                                 alt="" class="w-8 h-8">
                        @else
                            <ion-icon name="flash-outline" class="text-2xl text-accent-400"></ion-icon>
                        @endif
                    </div>

                    <!-- Content -->
                    <h3 class="text-xl font-bold text-white mb-3">
                        @lang(@$item->title)
                    </h3>
                    <p class="text-gray-400 leading-relaxed">
                        @lang(@strip_tags($item->description))
                    </p>
                </div>
            @empty
                <!-- Default features if none set -->
                @foreach([
                    ['icon' => 'zap', 'ion' => 'flash-outline', 'title' => 'Instant Delivery', 'desc' => 'Get your orders delivered within minutes, not hours or days.'],
                    ['icon' => 'shield', 'ion' => 'shield-checkmark-outline', 'title' => 'Safe & Secure', 'desc' => 'Your account safety is our top priority with secure methods.'],
                    ['icon' => 'dollar-sign', 'ion' => 'wallet-outline', 'title' => 'Best Prices', 'desc' => 'Competitive pricing with no hidden fees or surprises.'],
                    ['icon' => 'headphones', 'ion' => 'headset-outline', 'title' => '24/7 Support', 'desc' => 'Our team is always here to help you with any questions.'],
                    ['icon' => 'refresh-cw', 'ion' => 'sync-outline', 'title' => 'Auto Refill', 'desc' => 'Automatic refill for drops to maintain your numbers.'],
                    ['icon' => 'trending-up', 'ion' => 'trending-up-outline', 'title' => 'Real Growth', 'desc' => 'Genuine engagement that helps your account grow naturally.'],
                ] as $feat)
                    <div class="group glass rounded-2xl p-6 md:p-8 hover:bg-white/10 transition-all duration-300 hover:-translate-y-1">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <ion-icon name="{{ $feat['ion'] }}" class="text-2xl text-accent-400"></ion-icon>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">@lang($feat['title'])</h3>
                        <p class="text-gray-400 leading-relaxed">@lang($feat['desc'])</p>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

