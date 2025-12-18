<section id="contact" class="py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">

            <!-- Content -->
            <div>
                <span class="inline-block text-accent-400 font-semibold text-sm uppercase tracking-wider mb-4">
                    @lang(@$contact['single']['heading'] ?? 'Contact Us')
                </span>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-6">
                    @lang(@$contact['single']['title'] ?? 'Get in Touch')
                </h2>
                <p class="text-gray-400 text-lg mb-8">
                    @lang(@strip_tags($contact['single']['description']) ?? 'Have questions? We are here to help 24/7.')
                </p>

                <!-- Contact Info -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl glass flex items-center justify-center">
                            <ion-icon name="mail-outline" class="text-2xl text-accent-400"></ion-icon>
                        </div>
                        <div>
                            <div class="text-gray-500 text-sm">@lang('Email')</div>
                            <div class="text-white">{{ basicControl()->email ?? 'support@example.com' }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl glass flex items-center justify-center">
                            <ion-icon name="chatbubbles-outline" class="text-2xl text-accent-400"></ion-icon>
                        </div>
                        <div>
                            <div class="text-gray-500 text-sm">@lang('Live Chat')</div>
                            <div class="text-white">@lang('Available 24/7')</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="glass rounded-2xl p-6 md:p-8">
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">@lang('Your Name')</label>
                        <input type="text" name="name" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors"
                               placeholder="@lang('John Doe')">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">@lang('Email Address')</label>
                        <input type="email" name="email" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors"
                               placeholder="@lang('john@example.com')">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">@lang('Subject')</label>
                        <input type="text" name="subject" required
                               class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors"
                               placeholder="@lang('How can we help?')">
                    </div>
                    <div>
                        <label class="block text-gray-400 text-sm mb-2">@lang('Message')</label>
                        <textarea name="message" rows="4" required
                                  class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors resize-none"
                                  placeholder="@lang('Your message...')"></textarea>
                    </div>
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-accent-500 to-primary-500 hover:from-accent-600 hover:to-primary-600 text-white py-4 rounded-xl font-semibold transition-all hover:shadow-lg hover:shadow-accent-500/25">
                        @lang('Send Message')
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

