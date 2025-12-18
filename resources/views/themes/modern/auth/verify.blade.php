@extends(template(). 'layouts.app')
@section('title', trans('Verify Email'))
@section('content')

<section class="min-h-screen flex items-center pt-20 pb-16">
    <div class="max-w-md mx-auto px-4 sm:px-6 w-full">
        <div class="glass rounded-2xl p-8 text-center">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center">
                <ion-icon name="mail-outline" class="text-3xl text-accent-400"></ion-icon>
            </div>
            <h1 class="text-2xl font-bold text-white mb-2">@lang('Verify Your Email')</h1>
            <p class="text-gray-400 mb-6">@lang('A verification link has been sent to your email address.')</p>

            <form action="{{ route('verification.resend') }}" method="POST">
                @csrf
                <button type="submit" class="text-accent-400 hover:text-accent-300 font-medium">
                    @lang('Click here to request another')
                </button>
            </form>
        </div>
    </div>
</section>

@endsection

