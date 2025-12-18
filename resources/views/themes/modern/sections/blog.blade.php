<section id="blog" class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                @lang(@$blog['single']['heading'] ?? 'Blog')
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                @lang(@$blog['single']['title'] ?? 'Latest Articles')
            </h2>
        </div>

        <!-- Blog Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            @forelse(@$blog['multiple'] ?? [] as $item)
                <a href="{{ route('blog.details', @$item->slug) }}" class="group glass rounded-2xl overflow-hidden hover:-translate-y-1 transition-all duration-300">
                    @if(isset($item->media->image->path))
                        <div class="aspect-video overflow-hidden">
                            <img src="{{ getFile(@$item->media->image->driver, @$item->media->image->path) }}"
                                 alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                    @else
                        <div class="aspect-video bg-gradient-to-br from-accent-500/20 to-primary-500/20 flex items-center justify-center">
                            <ion-icon name="newspaper-outline" class="text-4xl text-accent-400/50"></ion-icon>
                        </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-white font-bold text-lg mb-2 group-hover:text-accent-400 transition-colors line-clamp-2">
                            @lang(@$item->title)
                        </h3>
                        <p class="text-gray-400 text-sm line-clamp-2">
                            @lang(@strip_tags($item->description))
                        </p>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-12">
                    <ion-icon name="newspaper-outline" class="text-6xl text-gray-600 mb-4"></ion-icon>
                    <p class="text-gray-500">@lang('No blog posts yet')</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

