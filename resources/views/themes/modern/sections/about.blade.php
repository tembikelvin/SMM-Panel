<section id="about" class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Image -->
            <div class="relative">
                @if(isset($about['single']['media']->image->path))
                    <img src="{{ getFile(@$about['single']['media']->image->driver, @$about['single']['media']->image->path) }}"
                         alt="About" class="rounded-2xl w-full">
                @else
                    <div class="aspect-square glass rounded-2xl flex items-center justify-center">
                        <div class="text-center">
                            <ion-icon name="business-outline" class="text-8xl text-accent-400/50"></ion-icon>
                        </div>
                    </div>
                @endif
                <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-accent-500/30 rounded-full blur-2xl"></div>
            </div>

            <!-- Content -->
            <div>
                <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                    @lang(@$about['single']['heading'] ?? 'About Us')
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                    @lang(@$about['single']['title'] ?? 'We Help You Grow')
                </h2>
                <p class="text-gray-400 text-lg leading-relaxed mb-8">
                    @lang(@strip_tags($about['single']['description']) ?? 'We are a leading SMM panel providing high-quality social media marketing services to help businesses and individuals grow their online presence.')
                </p>

                <div class="grid grid-cols-2 gap-6">
                    <div class="glass rounded-xl p-4 text-center">
                        <div class="text-3xl font-bold gradient-text mb-1">10K+</div>
                        <div class="text-gray-500 text-sm">@lang('Happy Clients')</div>
                    </div>
                    <div class="glass rounded-xl p-4 text-center">
                        <div class="text-3xl font-bold gradient-text mb-1">50M+</div>
                        <div class="text-gray-500 text-sm">@lang('Orders Completed')</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

