<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="description" content="{{ __('Cognitia helps parents complete the M-CHAT-R or AQ-Child screening, gather observations from caregivers and educators, and plan follow-up. It does not diagnose.') }}" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/manifest.webmanifest">
<meta name="theme-color" content="#2E2A4F">
<meta name="csrf-token" content="{{ csrf_token() }}">

{{-- Apply the saved text size before the page paints, so it never jumps. --}}
<script>
    try {
        const size = localStorage.getItem('cognitia.textSize');
        if (size === 'large' || size === 'xlarge') { document.documentElement.dataset.textSize = size; }
    } catch (error) {}
</script>

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
