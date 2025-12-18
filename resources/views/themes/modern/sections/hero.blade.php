<section class="min-h-screen flex items-center pt-20 pb-16 md:pt-28 md:pb-24 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Content -->
            <div class="text-center lg:text-left order-2 lg:order-1">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 glass rounded-full px-4 py-2 mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    <span class="text-sm text-gray-300">@lang('Trusted by 10,000+ users')</span>
                </div>

                <!-- Heading -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    <span class="text-white">@lang(@$hero['single']['title'] ?? 'Grow Your Social')</span>
                    <span class="gradient-text block mt-2">@lang('Presence Today')</span>
                </h1>

                <!-- Description -->
                <p class="text-gray-400 text-lg md:text-xl leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                    @lang(@strip_tags($hero['single']['short_description']) ?? 'The most powerful SMM panel to boost your social media growth with real engagement and instant delivery.')
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ @$hero['single']['media']->button_link ?? route('register') }}"
                       class="group bg-gradient-to-r from-accent-500 to-primary-500 hover:from-accent-600 hover:to-primary-600 text-white px-8 py-4 rounded-full text-lg font-semibold transition-all hover:shadow-xl hover:shadow-accent-500/30 flex items-center justify-center gap-2">
                        @lang(@$hero['single']['button_name'] ?? 'Start Now')
                        <i data-feather="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="#services"
                       class="glass hover:bg-white/10 text-white px-8 py-4 rounded-full text-lg font-semibold transition-all flex items-center justify-center gap-2">
                        <ion-icon name="play-circle-outline" class="text-2xl"></ion-icon>
                        @lang('View Services')
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-12 pt-8 border-t border-white/10">
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-bold gradient-text">10K+</div>
                        <div class="text-gray-500 text-sm mt-1">@lang('Happy Users')</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-bold gradient-text">50M+</div>
                        <div class="text-gray-500 text-sm mt-1">@lang('Orders Delivered')</div>
                    </div>
                    <div class="text-center lg:text-left">
                        <div class="text-2xl sm:text-3xl font-bold gradient-text">24/7</div>
                        <div class="text-gray-500 text-sm mt-1">@lang('Support')</div>
                    </div>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="order-1 lg:order-2 relative">
                <div class="relative z-10 animate-float">
                    @if(isset($hero['single']['media']->image->path))
                        <img src="{{ getFile(@$hero['single']['media']->image->driver, @$hero['single']['media']->image->path) }}"
                             alt="Hero" class="w-full max-w-lg mx-auto drop-shadow-2xl rounded-2xl">
                    @else
                        <!-- Placeholder graphic -->
                        <div class="w-full max-w-lg mx-auto aspect-square glass rounded-3xl p-8 flex items-center justify-center">
                            <div class="text-center">
                                <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gradient-to-br from-accent-500 to-primary-500 flex items-center justify-center animate-pulse-glow">
                                    <ion-icon name="rocket-outline" class="text-5xl text-white"></ion-icon>
                                </div>
                                <div class="space-y-3">
                                    <div class="h-4 bg-white/10 rounded-full w-48 mx-auto"></div>
                                    <div class="h-4 bg-white/10 rounded-full w-36 mx-auto"></div>
                                    <div class="h-4 bg-white/10 rounded-full w-24 mx-auto"></div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Decorative elements -->
                <div class="absolute -top-8 -right-8 w-32 h-32 bg-accent-500/30 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-primary-500/30 rounded-full blur-2xl"></div>

                <!-- Floating cards -->
                <div class="hidden md:block absolute top-10 -left-10 glass rounded-xl p-4 animate-float" style="animation-delay: 0.5s;">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-pink-500 to-rose-500 flex items-center justify-center">
                            <ion-icon name="heart" class="text-white text-lg"></ion-icon>
                        </div>
                        <div>
                            <div class="text-white font-semibold">+1,234</div>
                            <div class="text-gray-400 text-xs">@lang('Likes')</div>
                        </div>
                    </div>
                </div>

                <div class="hidden md:block absolute bottom-20 -right-6 glass rounded-xl p-4 animate-float" style="animation-delay: 1s;">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center">
                            <ion-icon name="people" class="text-white text-lg"></ion-icon>
                        </div>
                        <div>
                            <div class="text-white font-semibold">+5,678</div>
                            <div class="text-gray-400 text-xs">@lang('Followers')</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

