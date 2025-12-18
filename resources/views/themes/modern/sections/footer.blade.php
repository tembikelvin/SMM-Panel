<footer class="pt-16 md:pt-24 pb-8 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 mb-12">
            <!-- Brand -->
            <div class="sm:col-span-2 lg:col-span-1">
                <a href="{{ url('/') }}" class="inline-block mb-6">
                    <img src="{{ getFile(basicControl()->logo_driver, basicControl()->logo) }}"
                         alt="Logo" class="h-10 w-auto">
                </a>
                <p class="text-gray-400 text-sm leading-relaxed mb-6">
                    @lang(@$footer['single']['description'] ?? 'The most trusted SMM panel for boosting your social media presence with real engagement.')
                </p>
                <!-- Social Links -->
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full glass flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-all">
                        <ion-icon name="logo-facebook" class="text-lg"></ion-icon>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full glass flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-all">
                        <ion-icon name="logo-twitter" class="text-lg"></ion-icon>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full glass flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-all">
                        <ion-icon name="logo-instagram" class="text-lg"></ion-icon>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full glass flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-all">
                        <ion-icon name="logo-telegram" class="text-lg"></ion-icon>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-semibold mb-6">@lang('Quick Links')</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('page') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('Home')</a></li>
                    <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('Services')</a></li>
                    <li><a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('Sign In')</a></li>
                    <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('Sign Up')</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h4 class="text-white font-semibold mb-6">@lang('Services')</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('Instagram')</a></li>
                    <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('Facebook')</a></li>
                    <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('YouTube')</a></li>
                    <li><a href="{{ route('services') }}" class="text-gray-400 hover:text-white transition-colors text-sm">@lang('TikTok')</a></li>
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="text-white font-semibold mb-6">@lang('Support')</h4>
                <ul class="space-y-3">
                    <li class="flex items-center gap-3 text-gray-400 text-sm">
                        <ion-icon name="mail-outline" class="text-accent-400"></ion-icon>
                        <span>{{ basicControl()->email ?? 'support@example.com' }}</span>
                    </li>
                    <li class="flex items-center gap-3 text-gray-400 text-sm">
                        <ion-icon name="chatbubble-outline" class="text-accent-400"></ion-icon>
                        <span>@lang('24/7 Live Chat')</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-8 border-t border-white/5">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-sm text-center md:text-left">
                    © {{ date('Y') }} {{ basicControl()->site_title }}. @lang('All rights reserved.')
                </p>
                <div class="flex gap-6">
                    <a href="#" class="text-gray-500 hover:text-gray-300 text-sm transition-colors">@lang('Privacy Policy')</a>
                    <a href="#" class="text-gray-500 hover:text-gray-300 text-sm transition-colors">@lang('Terms of Service')</a>
                </div>
            </div>
        </div>
    </div>
</footer>

