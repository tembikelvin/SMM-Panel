@extends(template(). 'layouts.app')
@section('title', trans('Reset Password'))
@section('content')

<section class="min-h-screen flex items-center pt-20 pb-16">
    <div class="max-w-md mx-auto px-4 sm:px-6 w-full">
        <div class="glass rounded-2xl p-8">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-white mb-2">@lang('Reset Password')</h1>
                <p class="text-gray-400">@lang('Enter your new password')</p>
            </div>

            <form action="{{ route('password.reset.update') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Email')</label>
                    <input type="email" name="email" value="{{ $email ?? old('email') }}" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-accent-500 transition-colors">
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('New Password')</label>
                    <input type="password" name="password" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-accent-500 transition-colors">
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Confirm Password')</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-accent-500 transition-colors">
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-accent-500 to-primary-500 text-white py-4 rounded-xl font-semibold transition-all hover:shadow-lg">
                    @lang('Reset Password')
                </button>
            </form>
        </div>
    </div>
</section>

@endsection

