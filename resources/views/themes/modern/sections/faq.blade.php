<section id="faq" class="py-16 md:py-24">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Header -->
        <div class="text-center mb-16">
            <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                @lang(@$faq['single']['heading'] ?? 'FAQ')
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                @lang(@$faq['single']['title'] ?? 'Frequently Asked Questions')
            </h2>
        </div>

        <!-- FAQ Items -->
        <div class="space-y-4">
            @forelse(@$faq['multiple'] ?? [] as $index => $item)
                <div class="faq-item glass rounded-xl overflow-hidden">
                    <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left"
                            onclick="toggleFaq(this)">
                        <span class="text-white font-semibold pr-4">@lang(@$item->title)</span>
                        <ion-icon name="chevron-down-outline" class="text-xl text-accent-400 transition-transform"></ion-icon>
                    </button>
                    <div class="faq-content hidden px-6 pb-5">
                        <p class="text-gray-400 leading-relaxed">@lang(@strip_tags($item->description))</p>
                    </div>
                </div>
            @empty
                @foreach([
                    ['q' => 'How fast is the delivery?', 'a' => 'Most orders start within minutes and complete within hours, depending on the service and quantity ordered.'],
                    ['q' => 'Is it safe to use your services?', 'a' => 'Yes, we use safe methods that comply with platform guidelines to ensure your account remains secure.'],
                    ['q' => 'What payment methods do you accept?', 'a' => 'We accept various payment methods including credit cards, PayPal, cryptocurrency, and more.'],
                    ['q' => 'Do you offer refunds?', 'a' => 'Yes, if we cannot deliver your order, you will receive a full refund to your account balance.'],
                ] as $index => $faqItem)
                    <div class="faq-item glass rounded-xl overflow-hidden">
                        <button class="faq-toggle w-full px-6 py-5 flex items-center justify-between text-left"
                                onclick="toggleFaq(this)">
                            <span class="text-white font-semibold pr-4">@lang($faqItem['q'])</span>
                            <ion-icon name="chevron-down-outline" class="text-xl text-accent-400 transition-transform"></ion-icon>
                        </button>
                        <div class="faq-content hidden px-6 pb-5">
                            <p class="text-gray-400 leading-relaxed">@lang($faqItem['a'])</p>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>

@push('script')
<script>
    function toggleFaq(btn) {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('ion-icon');
        const isOpen = !content.classList.contains('hidden');

        // Close all others
        document.querySelectorAll('.faq-content').forEach(c => c.classList.add('hidden'));
        document.querySelectorAll('.faq-toggle ion-icon').forEach(i => i.style.transform = 'rotate(0deg)');

        if (!isOpen) {
            content.classList.remove('hidden');
            icon.style.transform = 'rotate(180deg)';
        }
    }
</script>
@endpush

