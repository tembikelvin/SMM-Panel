<section id="api" class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Content -->
            <div>
                <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                    @lang(@$apiDocs['single']['heading'] ?? 'API Integration')
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                    @lang(@$apiDocs['single']['title'] ?? 'Powerful API for Developers')
                </h2>
                <p class="text-gray-400 text-lg leading-relaxed mb-8">
                    @lang(@strip_tags($apiDocs['single']['description']) ?? 'Integrate our services into your own platform with our easy-to-use REST API. Full documentation and support included.')
                </p>

                <ul class="space-y-4 mb-8">
                    <li class="flex items-center gap-3 text-gray-300">
                        <ion-icon name="checkmark-circle" class="text-xl text-green-400"></ion-icon>
                        @lang('RESTful API endpoints')
                    </li>
                    <li class="flex items-center gap-3 text-gray-300">
                        <ion-icon name="checkmark-circle" class="text-xl text-green-400"></ion-icon>
                        @lang('Real-time order status')
                    </li>
                    <li class="flex items-center gap-3 text-gray-300">
                        <ion-icon name="checkmark-circle" class="text-xl text-green-400"></ion-icon>
                        @lang('Comprehensive documentation')
                    </li>
                </ul>

                @auth
                    <a href="{{ route('user.api.docs') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-accent-500 to-primary-500 text-white px-6 py-3 rounded-full font-semibold transition-all hover:shadow-lg">
                        @lang('View API Docs')
                        <i data-feather="arrow-right" class="w-5 h-5"></i>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 bg-gradient-to-r from-accent-500 to-primary-500 text-white px-6 py-3 rounded-full font-semibold transition-all hover:shadow-lg">
                        @lang('Get API Access')
                        <i data-feather="arrow-right" class="w-5 h-5"></i>
                    </a>
                @endauth
            </div>

            <!-- Code Block -->
            <div class="glass rounded-2xl p-6 overflow-hidden">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-3 h-3 rounded-full bg-red-500"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                    <div class="w-3 h-3 rounded-full bg-green-500"></div>
                </div>
                <pre class="text-sm text-gray-300 overflow-x-auto"><code class="language-json">{
  "key": "YOUR_API_KEY",
  "action": "add",
  "service": 1,
  "link": "https://instagram.com/username",
  "quantity": 1000
}</code></pre>
            </div>
        </div>
    </div>
</section>

