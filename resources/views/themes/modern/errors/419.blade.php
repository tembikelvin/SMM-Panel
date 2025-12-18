@extends(template(). 'layouts.app')
@section('title', '419')
@section('content')
<section class="min-h-screen flex items-center pt-20 pb-16">
    <div class="max-w-md mx-auto px-4 w-full text-center">
        <div class="text-9xl font-bold gradient-text mb-4">419</div>
        <h1 class="text-2xl font-bold text-white mb-4">@lang('Session Expired')</h1>
        <p class="text-gray-400 mb-8">@lang('Your session has expired. Please refresh and try again.')</p>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-accent-500 to-primary-500 text-white px-6 py-3 rounded-full font-semibold">
            <ion-icon name="refresh-outline"></ion-icon> @lang('Refresh')
        </a>
    </div>
</section>
@endsection

