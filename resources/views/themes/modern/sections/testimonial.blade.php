<section id="testimonials" class="py-16 md:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-transparent via-primary-500/5 to-transparent"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                @lang(@$testimonial['single']['heading'] ?? 'Testimonials')
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                @lang(@$testimonial['single']['title'] ?? 'What Our Clients Say')
            </h2>
        </div>

        <!-- Testimonials Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse(@$testimonial['multiple'] ?? [] as $item)
                <div class="glass rounded-2xl p-6 md:p-8">
                    <!-- Stars -->
                    <div class="flex gap-1 mb-4">
                        @for($i = 0; $i < 5; $i++)
                            <ion-icon name="star" class="text-yellow-400"></ion-icon>
                        @endfor
                    </div>

                    <!-- Quote -->
                    <p class="text-gray-300 leading-relaxed mb-6">
                        "@lang(@strip_tags($item->description))"
                    </p>

                    <!-- Author -->
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-gradient-to-br from-accent-500 to-primary-500 flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(@$item->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="text-white font-semibold">@lang(@$item->name)</div>
                            <div class="text-gray-500 text-sm">@lang(@$item->designation ?? 'Verified Customer')</div>
                        </div>
                    </div>
                </div>
            @empty
                @foreach([
                    ['name' => 'Alex M.', 'role' => 'Content Creator', 'text' => 'Amazing service! My Instagram grew by 10K followers in just a week. The quality is outstanding.'],
                    ['name' => 'Sarah K.', 'role' => 'Business Owner', 'text' => 'Best SMM panel I have ever used. Fast delivery, great support, and affordable prices.'],
                    ['name' => 'Mike R.', 'role' => 'Influencer', 'text' => 'I have been using this service for 2 years now. Consistent quality and never had any issues.'],
                ] as $review)
                    <div class="glass rounded-2xl p-6 md:p-8">
                        <div class="flex gap-1 mb-4">
                            @for($i = 0; $i < 5; $i++)
                                <ion-icon name="star" class="text-yellow-400"></ion-icon>
                            @endfor
                        </div>
                        <p class="text-gray-300 leading-relaxed mb-6">"@lang($review['text'])"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-accent-500 to-primary-500 flex items-center justify-center text-white font-bold">
                                {{ strtoupper(substr($review['name'], 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-white font-semibold">@lang($review['name'])</div>
                                <div class="text-gray-500 text-sm">@lang($review['role'])</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

