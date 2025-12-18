<section class="py-16 md:py-20 relative">
    <div class="absolute inset-0 bg-gradient-to-r from-accent-500/10 via-primary-500/10 to-cyan-500/10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @forelse(@$counter['multiple'] ?? [] as $item)
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold gradient-text mb-2">
                        @lang(@$item->title)
                    </div>
                    <div class="text-gray-400">@lang(@$item->sub_title)</div>
                </div>
            @empty
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold gradient-text mb-2">10K+</div>
                    <div class="text-gray-400">@lang('Active Users')</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold gradient-text mb-2">50M+</div>
                    <div class="text-gray-400">@lang('Orders Delivered')</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold gradient-text mb-2">500+</div>
                    <div class="text-gray-400">@lang('Services')</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold gradient-text mb-2">99%</div>
                    <div class="text-gray-400">@lang('Satisfaction')</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

