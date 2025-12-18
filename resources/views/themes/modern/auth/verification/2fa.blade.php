@extends(template(). 'layouts.app')
@section('title', trans('2FA Verification'))
@section('content')

<section class="min-h-screen flex items-center pt-20 pb-16">
    <div class="max-w-md mx-auto px-4 sm:px-6 w-full">
        <div class="glass rounded-2xl p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center">
                    <ion-icon name="shield-checkmark-outline" class="text-3xl text-accent-400"></ion-icon>
                </div>
                <h1 class="text-2xl font-bold text-white mb-2">@lang('Two-Factor Authentication')</h1>
                <p class="text-gray-400">@lang('Enter the code from your authenticator app')</p>
            </div>

            <form action="{{ route('user.twoFA-Verify') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-gray-400 text-sm mb-2">@lang('Authentication Code')</label>
                    <input type="text" name="code" required
                           class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white text-center text-2xl tracking-widest focus:outline-none focus:border-accent-500 transition-colors">
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-accent-500 to-primary-500 text-white py-4 rounded-xl font-semibold transition-all hover:shadow-lg">
                    @lang('Verify')
                </button>
            </form>
        </div>
    </div>
</section>

@endsection

