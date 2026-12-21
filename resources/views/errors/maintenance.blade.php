<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $settings['platform_name'] ?? 'HOMEOCARE Pakistan' }} — Scheduled Maintenance</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F5EF] text-[#263632] flex items-center justify-center p-6">
    <div class="max-w-lg w-full bg-white rounded-3xl p-8 sm:p-10 shadow-sm border border-[#123F3B]/10 text-center space-y-4">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-[#123F3B] text-[#C5A66A] flex items-center justify-center font-bold text-xl">H</div>
        <h1 class="text-2xl font-bold text-[#123F3B]">{{ $settings['platform_name'] ?? 'HOMEOCARE Pakistan' }} is Under Maintenance</h1>
        <p class="text-sm text-[#263632]/75 leading-relaxed">
            We are performing scheduled platform updates to serve you better. Please check back shortly.
        </p>
        @if(!empty($settings['contact_email']))
            <p class="text-xs text-[#16766D] font-medium">Urgent inquiries: {{ $settings['contact_email'] }}</p>
        @endif
    </div>
</body>
</html>
