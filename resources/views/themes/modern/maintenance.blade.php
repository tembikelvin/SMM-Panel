<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>@lang('Maintenance Mode')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .gradient-text {
            background: linear-gradient(135deg, #8b5cf6 0%, #0ea5e9 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-[#080714] min-h-screen flex items-center justify-center p-4">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-blue-500/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 text-center max-w-lg">
        <div class="w-24 h-24 mx-auto mb-8 rounded-full bg-gradient-to-br from-purple-500/20 to-blue-500/20 flex items-center justify-center">
            <ion-icon name="construct-outline" class="text-5xl text-purple-400"></ion-icon>
        </div>
        <h1 class="text-4xl font-bold text-white mb-4">@lang('Under Maintenance')</h1>
        <p class="text-gray-400 text-lg mb-8">
            {{ @$maintenanceMode->message ?? trans('We are currently performing scheduled maintenance. Please check back soon.') }}
        </p>
        <div class="inline-flex items-center gap-2 text-gray-500">
            <ion-icon name="time-outline"></ion-icon>
            @lang('We will be back shortly')
        </div>
    </div>
</body>
</html>

