@php
    $currencyRes = request()->cookie('currency');
    $currencyCookie = json_decode($currencyRes);
@endphp

<nav id="main-nav" class="fixed top-0 left-0 right-0 z-50 transition-all duration-500 bg-dark-950/80 backdrop-blur-xl border-b border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-14 md:h-16">

            <!-- Logo -->
            <a href="{{ url('/') }}" class="flex-shrink-0">
                <img src="{{ getFile(basicControl()->logo_driver, basicControl()->logo) }}"
                     alt="Logo" class="h-7 md:h-8 w-auto">
            </a>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center gap-10">
                {!! renderHeaderMenu(getHeaderMenuData(), 'flex items-center gap-8', 'text-gray-400 hover:text-cyan-400 transition-all duration-300 text-[13px] font-semibold uppercase tracking-wide relative after:absolute after:bottom-[-4px] after:left-0 after:w-0 after:h-[2px] after:bg-cyan-400 after:transition-all after:duration-300 hover:after:w-full') !!}

                @if(count($currencies) > 0)
                    <select class="select-currency bg-white/5 border border-white/10 rounded-md px-3 py-1.5 text-xs text-gray-400 focus:outline-none focus:border-cyan-400 transition-all cursor-pointer">
                        @foreach($currencies as $currency)
                            <option value="{{ $currency->code }}" class="bg-dark-900"
                                {{ isset($currencyCookie->code) && $currency->code == $currencyCookie->code ? 'selected' : '' }}>
                                {{ $currency->code }}
                            </option>
                        @endforeach
                    </select>
                @endif

                @guest
                    <a href="{{ route('login') }}"
                       class="text-gray-400 hover:text-white transition-all duration-300 text-[13px] font-semibold uppercase tracking-wide">
                        @lang('Sign In')
                    </a>
                    <a href="{{ route('register') }}"
                       class="relative overflow-hidden bg-cyan-500 hover:bg-cyan-400 text-dark-950 px-6 py-2 rounded-md text-[13px] font-bold uppercase tracking-wide transition-all duration-300 hover:shadow-[0_0_20px_rgba(34,211,238,0.4)] hover:-translate-y-0.5">
                        @lang('Get Started')
                    </a>
                @endguest

                @auth
                    <a href="{{ route('user.dashboard') }}"
                       class="text-gray-400 hover:text-cyan-400 transition-all duration-300 text-[13px] font-semibold uppercase tracking-wide flex items-center gap-2">
                        <i data-feather="grid" class="w-4 h-4"></i>
                        @lang('Dashboard')
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                class="text-gray-400 hover:text-rose-400 transition-all duration-300 text-[13px] font-semibold uppercase tracking-wide flex items-center gap-2">
                            <i data-feather="log-out" class="w-4 h-4"></i>
                            @lang('Logout')
                        </button>
                    </form>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <button id="mobile-menu-btn" class="lg:hidden p-2 text-gray-400 hover:text-cyan-400 transition-colors">
                <i data-feather="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu Overlay -->
<div id="mobile-menu" class="mobile-menu fixed inset-0 z-50 lg:hidden">
    <div class="absolute inset-0 bg-dark-950/98 backdrop-blur-2xl">
        <div class="flex flex-col h-full p-6">
            <!-- Close button -->
            <div class="flex justify-end">
                <button id="close-menu-btn" class="p-2 text-gray-400 hover:text-cyan-400 transition-colors">
                    <i data-feather="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Mobile nav links -->
            <div class="flex-1 flex flex-col items-center justify-center gap-8">
                {!! renderHeaderMenu(getHeaderMenuData(), 'flex flex-col items-center gap-6', 'text-lg text-gray-400 hover:text-cyan-400 transition-all duration-300 font-semibold uppercase tracking-wide') !!}

                <div class="w-12 h-px bg-cyan-500/30 my-2"></div>

                @guest
                    <a href="{{ route('login') }}"
                       class="text-lg text-gray-400 hover:text-white transition-all duration-300 font-semibold uppercase tracking-wide">
                        @lang('Sign In')
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-cyan-500 hover:bg-cyan-400 text-dark-950 px-8 py-3 rounded-md text-sm font-bold uppercase tracking-wide transition-all duration-300 hover:shadow-[0_0_20px_rgba(34,211,238,0.4)]">
                        @lang('Get Started')
                    </a>
                @endguest

                @auth
                    <a href="{{ route('user.dashboard') }}"
                       class="text-lg text-gray-400 hover:text-cyan-400 transition-all duration-300 font-semibold uppercase tracking-wide flex items-center gap-3">
                        <ion-icon name="grid-outline" class="text-xl"></ion-icon>
                        @lang('Dashboard')
                    </a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="text-lg text-gray-400 hover:text-rose-400 transition-all duration-300 font-semibold uppercase tracking-wide flex items-center gap-3">
                            <ion-icon name="log-out-outline" class="text-xl"></ion-icon>
                            @lang('Logout')
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</div>

@push('script')
<script>
    $(document).ready(function() {
        $('.select-currency').on('change', function() {
            $.ajax({
                url: "{{ route('set.currency') }}",
                type: 'POST',
                data: { _token: '{{ csrf_token() }}', currency: $(this).val() },
                success: function(response) {
                    if (response.success) location.reload();
                }
            });
        });
    });
</script>
@endpush

