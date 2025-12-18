@extends(template(). 'layouts.app')
@section('title', trans('Sign In'))
@section('content')

<section class="min-h-screen flex items-center pt-20 pb-16">
    <div class="max-w-md mx-auto px-4 sm:px-6 w-full">

        <!-- Card -->
        <div class="glass rounded-2xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-white mb-2">@lang('Welcome Back')</h1>
                <p class="text-gray-400">@lang('Sign in to your account')</p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Email or Username')</label>
                    <input type="text" name="username" value="{{ old('username') }}" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors @error('username') border-red-500 @enderror">
                    @error('username')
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

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-white/20 bg-white/5 text-accent-500 focus:ring-accent-500">
                        <span class="text-gray-400 text-sm">@lang('Remember me')</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="text-accent-400 hover:text-accent-300 text-sm">
                        @lang('Forgot password?')
                    </a>
                </div>

                @if(basicControl()->manual_recaptcha || basicControl()->google_recaptcha)
                    <div class="g-recaptcha" data-sitekey="{{ basicControl()->google_recaptcha_site_key }}"></div>
                @endif

                <button type="submit"
                        class="w-full bg-gradient-to-r from-accent-500 to-primary-500 hover:from-accent-600 hover:to-primary-600 text-white py-4 rounded-xl font-semibold transition-all hover:shadow-lg hover:shadow-accent-500/25">
                    @lang('Sign In')
                </button>
            </form>

            <p class="text-center text-gray-400 mt-6">
                @lang("Don't have an account?")
                <a href="{{ route('register') }}" class="text-accent-400 hover:text-accent-300 font-medium">
                    @lang('Sign Up')
                </a>
            </p>
        </div>
    </div>
</section>

@endsection

