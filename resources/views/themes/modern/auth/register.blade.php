@extends(template(). 'layouts.app')
@section('title', trans('Sign Up'))
@section('content')

<section class="min-h-screen flex items-center pt-20 pb-16">
    <div class="max-w-md mx-auto px-4 sm:px-6 w-full">

        <!-- Card -->
        <div class="glass rounded-2xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-white mb-2">@lang('Create Account')</h1>
                <p class="text-gray-400">@lang('Join us and start growing')</p>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">@lang('First Name')</label>
                        <input type="text" name="firstname" value="{{ old('firstname') }}" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors @error('firstname') border-red-500 @enderror">
                        @error('firstname')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">@lang('Last Name')</label>
                        <input type="text" name="lastname" value="{{ old('lastname') }}" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors @error('lastname') border-red-500 @enderror">
                        @error('lastname')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Username')</label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors @error('username') border-red-500 @enderror">
                    @error('username')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Email')</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Password')</label>
                    <input type="password" name="password" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Confirm Password')</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors">
                </div>

                @if(isset($sponsor))
                    <input type="hidden" name="sponsor" value="{{ $sponsor }}">
                @endif

                @if(basicControl()->manual_recaptcha || basicControl()->google_recaptcha)
                    <div class="g-recaptcha" data-sitekey="{{ basicControl()->google_recaptcha_site_key }}"></div>
                @endif

                <button type="submit"
                        class="w-full bg-gradient-to-r from-accent-500 to-primary-500 hover:from-accent-600 hover:to-primary-600 text-white py-4 rounded-xl font-semibold transition-all hover:shadow-lg hover:shadow-accent-500/25">
                    @lang('Create Account')
                </button>
            </form>

            <p class="text-center text-gray-400 mt-6">
                @lang('Already have an account?')
                <a href="{{ route('login') }}" class="text-accent-400 hover:text-accent-300 font-medium">
                    @lang('Sign In')
                </a>
            </p>
        </div>
    </div>
</section>

@endsection

