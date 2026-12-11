<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('Appointment preparation pack') }}</title>
    <style>
        @page { margin: 20mm 18mm 20mm 18mm; }
        body { font-family: 'DejaVu Serif', serif; font-size: 9.5pt; color: #000; line-height: 1.45; }
        h1 { font-size: 15pt; margin: 0 0 2mm; }
        h2 { font-size: 10.5pt; text-transform: uppercase; letter-spacing: 0.6pt; border-bottom: 1pt solid #000; padding-bottom: 1mm; margin: 6mm 0 2.5mm; page-break-after: avoid; }
        p { margin: 0 0 2mm; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2mm; }
        th, td { border: 0.5pt solid #000; padding: 1.4mm 2mm; text-align: left; vertical-align: top; }
        .pp-kv th { width: 28%; }
        .pp-table thead th { font-size: 8pt; text-transform: uppercase; }
        .pp-notice { border: 1pt solid #000; padding: 2.5mm 3mm; margin: 3mm 0 4mm; }
        .pp-source { font-size: 7.8pt; font-style: italic; }
        .pp-record { border: 0.5pt solid #000; padding: 2.5mm 3mm; margin-bottom: 3mm; page-break-inside: avoid; }
        ol { margin: 0 0 2mm 5mm; padding: 0; }
    </style>
</head>
<body>
    <h1>{{ __('Appointment preparation pack') }}</h1>
    @include('reports.partials.preparation-body')
</body>
</html>
