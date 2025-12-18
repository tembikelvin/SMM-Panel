@extends(template(). 'layouts.app')
@section('title', @$blog->title)
@section('content')

<section class="pt-28 pb-16 md:pt-32 md:pb-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ url()->previous() }}" class="inline-flex items-center gap-2 text-accent-400 hover:text-accent-300 mb-6">
                <ion-icon name="arrow-back-outline"></ion-icon>
                @lang('Back')
            </a>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">@lang(@$blog->title)</h1>
            <div class="flex items-center gap-4 text-gray-400 text-sm">
                <span>{{ @$blog->created_at->format('M d, Y') }}</span>
            </div>
        </div>

        <!-- Featured Image -->
        @if(isset($blog->media->image->path))
            <div class="rounded-2xl overflow-hidden mb-8">
                <img src="{{ getFile(@$blog->media->image->driver, @$blog->media->image->path) }}"
                     alt="" class="w-full">
            </div>
        @endif

        <!-- Content -->
        <div class="prose prose-invert prose-lg max-w-none">
            {!! @$blog->description !!}
        </div>
    </div>
</section>

@endsection

