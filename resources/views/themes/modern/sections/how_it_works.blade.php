<section id="how-it-works" class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                @lang(@$howItWorks['single']['heading'] ?? 'How It Works')
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                @lang(@$howItWorks['single']['title'] ?? 'Get Started in 3 Easy Steps')
            </h2>
            <p class="text-gray-400 text-lg">
                @lang(@strip_tags($howItWorks['single']['sub_title']) ?? 'Simple process to boost your social media presence')
            </p>
        </div>

        <!-- Steps -->
        <div class="grid md:grid-cols-3 gap-8 md:gap-12 relative">
            <!-- Connecting line (desktop) -->
            <div class="hidden md:block absolute top-24 left-1/4 right-1/4 h-0.5 bg-gradient-to-r from-accent-500 via-primary-500 to-cyan-500"></div>

            @forelse(@$howItWorks['multiple'] ?? [] as $index => $item)
                <div class="relative text-center">
                    <!-- Step number -->
                    <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-br from-accent-500 to-primary-500 flex items-center justify-center text-2xl font-bold text-white shadow-lg shadow-accent-500/30 relative z-10">
                        {{ $index + 1 }}
                    </div>

                    <!-- Icon -->
                    <div class="w-20 h-20 mx-auto mb-6 rounded-2xl glass flex items-center justify-center">
                        @if(isset($item->media->icon->path))
                            <img src="{{ getFile(@$item->media->icon->driver, @$item->media->icon->path) }}"
                                 alt="" class="w-10 h-10">
                        @else
                            <ion-icon name="create-outline" class="text-4xl text-accent-400"></ion-icon>
                        @endif
                    </div>

                    <!-- Content -->
                    <h3 class="text-xl font-bold text-white mb-3">
                        @lang(@$item->title)
                    </h3>
                    <p class="text-gray-400 leading-relaxed max-w-xs mx-auto">
                        @lang(@strip_tags($item->description))
                    </p>
                </div>
            @empty
                @foreach([
                    ['icon' => 'person-add-outline', 'title' => 'Create Account', 'desc' => 'Sign up for free in just a few seconds with your email'],
                    ['icon' => 'wallet-outline', 'title' => 'Add Funds', 'desc' => 'Deposit using your preferred payment method securely'],
                    ['icon' => 'rocket-outline', 'title' => 'Place Order', 'desc' => 'Select a service and watch your growth begin instantly'],
                ] as $index => $step)
                    <div class="relative text-center">
                        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-gradient-to-br from-accent-500 to-primary-500 flex items-center justify-center text-2xl font-bold text-white shadow-lg shadow-accent-500/30 relative z-10">
                            {{ $index + 1 }}
                        </div>
                        <div class="w-20 h-20 mx-auto mb-6 rounded-2xl glass flex items-center justify-center">
                            <ion-icon name="{{ $step['icon'] }}" class="text-4xl text-accent-400"></ion-icon>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">@lang($step['title'])</h3>
                        <p class="text-gray-400 leading-relaxed max-w-xs mx-auto">@lang($step['desc'])</p>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

