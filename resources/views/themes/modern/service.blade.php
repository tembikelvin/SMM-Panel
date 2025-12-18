@extends(template(). 'layouts.app')
@section('title', trans('Services'))
@section('content')

<section class="pt-28 pb-16 md:pt-32 md:pb-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto mb-12">
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
                @lang('Our Services')
            </h1>
            <p class="text-gray-400 text-lg">
                @lang('Browse our complete list of services and find the perfect solution for your needs')
            </p>
        </div>

        <!-- Filters -->
        <div class="flex flex-col sm:flex-row gap-4 mb-8">
            <div class="flex-1">
                <input type="text" id="search-service" placeholder="@lang('Search services...')"
                       class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-accent-500 transition-colors">
            </div>
            <select id="category-filter"
                    class="bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-accent-500 transition-colors">
                <option value="" class="bg-dark-900">@lang('All Categories')</option>
            </select>
        </div>

        <!-- Services Table -->
        <div class="glass rounded-2xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="text-left text-gray-400 text-sm font-medium px-6 py-4">@lang('ID')</th>
                            <th class="text-left text-gray-400 text-sm font-medium px-6 py-4">@lang('Service')</th>
                            <th class="text-left text-gray-400 text-sm font-medium px-6 py-4">@lang('Rate per 1K')</th>
                            <th class="text-left text-gray-400 text-sm font-medium px-6 py-4">@lang('Min')</th>
                            <th class="text-left text-gray-400 text-sm font-medium px-6 py-4">@lang('Max')</th>
                        </tr>
                    </thead>
                    <tbody id="services-table">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>

            <!-- Loading -->
            <div id="loading" class="text-center py-12">
                <div class="inline-block w-8 h-8 border-2 border-accent-500 border-t-transparent rounded-full animate-spin"></div>
                <p class="text-gray-400 mt-4">@lang('Loading services...')</p>
            </div>
        </div>
    </div>
</section>

@endsection

@push('script')
<script>
    $(document).ready(function() {
        let allServices = [];
        let categories = [];

        // Load categories
        $.get("{{ route('get.category') }}", function(data) {
            categories = data;
            data.forEach(cat => {
                $('#category-filter').append(`<option value="${cat.id}" class="bg-dark-900">${cat.name}</option>`);
            });
        });

        // Load services
        $.get("{{ route('get.services') }}", function(data) {
            allServices = data;
            renderServices(data);
            $('#loading').hide();
        });

        function renderServices(services) {
            let html = '';
            services.forEach(service => {
                html += `
                    <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                        <td class="px-6 py-4 text-gray-400">${service.id}</td>
                        <td class="px-6 py-4">
                            <div class="text-white font-medium">${service.name}</div>
                            <div class="text-gray-500 text-sm">${service.category_name || ''}</div>
                        </td>
                        <td class="px-6 py-4 text-accent-400 font-semibold">${service.price}</td>
                        <td class="px-6 py-4 text-gray-400">${service.min}</td>
                        <td class="px-6 py-4 text-gray-400">${service.max}</td>
                    </tr>
                `;
            });
            $('#services-table').html(html || '<tr><td colspan="5" class="text-center py-12 text-gray-500">No services found</td></tr>');
        }

        // Search filter
        $('#search-service').on('input', function() {
            filterServices();
        });

        // Category filter
        $('#category-filter').on('change', function() {
            filterServices();
        });

        function filterServices() {
            const search = $('#search-service').val().toLowerCase();
            const category = $('#category-filter').val();

            let filtered = allServices.filter(s => {
                const matchSearch = s.name.toLowerCase().includes(search);
                const matchCategory = !category || s.category_id == category;
                return matchSearch && matchCategory;
            });

            renderServices(filtered);
        }
    });
</script>
@endpush

