<section class="py-16 md:py-24">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative glass rounded-3xl p-8 md:p-12 lg:p-16 text-center overflow-hidden">
            <!-- Background gradient -->
            <div class="absolute inset-0 bg-gradient-to-br from-accent-500/20 via-transparent to-primary-500/20"></div>

            <div class="relative z-10">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                    @lang(@$callToAction['single']['title'] ?? 'Ready to Grow Your Social Media?')
                </h2>
                <p class="text-gray-400 text-lg mb-8 max-w-2xl mx-auto">
                    @lang(@strip_tags($callToAction['single']['description']) ?? 'Join thousands of satisfied customers and start growing your social media presence today.')
                </p>
                <a href="{{ @$callToAction['single']['media']->button_link ?? route('register') }}"
                   class="inline-flex items-center gap-2 bg-gradient-to-r from-accent-500 to-primary-500 hover:from-accent-600 hover:to-primary-600 text-white px-8 py-4 rounded-full text-lg font-semibold transition-all hover:shadow-xl hover:shadow-accent-500/30">
                    @lang(@$callToAction['single']['button_name'] ?? 'Get Started Free')
                    <i data-feather="arrow-right" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </div>
</section>

