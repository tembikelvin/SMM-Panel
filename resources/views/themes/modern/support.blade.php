@extends(template(). 'layouts.app')
@section('title', trans('Support'))
@section('content')

<section class="pt-28 pb-16 md:pt-32 md:pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">@lang('Support Center')</h1>
            <p class="text-gray-400 text-lg">@lang('How can we help you today?')</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <a href="{{ route('user.ticket.list') }}" class="glass rounded-2xl p-8 hover:bg-white/10 transition-all group">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <ion-icon name="chatbubbles-outline" class="text-2xl text-accent-400"></ion-icon>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">@lang('Support Tickets')</h3>
                <p class="text-gray-400">@lang('Create and manage your support tickets')</p>
            </a>

            <div class="glass rounded-2xl p-8">
                <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center mb-6">
                    <ion-icon name="mail-outline" class="text-2xl text-accent-400"></ion-icon>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">@lang('Email Us')</h3>
                <p class="text-gray-400">{{ basicControl()->email ?? 'support@example.com' }}</p>
            </div>
        </div>
    </div>
</section>

@endsection

