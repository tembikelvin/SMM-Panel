<section class="py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h3 class="text-gray-500 text-sm uppercase tracking-wider">
                @lang(@$paymentPartner['single']['title'] ?? 'Trusted Payment Partners')
            </h3>
        </div>

        <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 opacity-60">
            @forelse(@$paymentPartner['multiple'] ?? [] as $item)
                @if(isset($item->media->icon->path))
                    <img src="{{ getFile(@$item->media->icon->driver, @$item->media->icon->path) }}"
                         alt="" class="h-8 md:h-10 w-auto grayscale hover:grayscale-0 transition-all">
                @endif
            @empty
                <div class="flex items-center gap-2 text-gray-400">
                    <ion-icon name="card-outline" class="text-2xl"></ion-icon>
                    <span>Visa</span>
                </div>
                <div class="flex items-center gap-2 text-gray-400">
                    <ion-icon name="card-outline" class="text-2xl"></ion-icon>
                    <span>Mastercard</span>
                </div>
                <div class="flex items-center gap-2 text-gray-400">
                    <ion-icon name="logo-paypal" class="text-2xl"></ion-icon>
                    <span>PayPal</span>
                </div>
                <div class="flex items-center gap-2 text-gray-400">
                    <ion-icon name="logo-bitcoin" class="text-2xl"></ion-icon>
                    <span>Bitcoin</span>
                </div>
            @endforelse
        </div>
    </div>
</section>

