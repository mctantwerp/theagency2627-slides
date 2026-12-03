<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <title>{{ $deck->title }}</title>
    <x-branding-fonts />
    <style>{!! $css !!}</style>
    <style>
        html, body { margin: 0; padding: 0; background: #fff; color: #000; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .export-pdf .export-page { width: 338.67mm; break-after: page; }
        .export-pdf .export-page:last-child { break-after: auto; }
        .export-pdf .export-slide { height: 190.5mm; overflow: hidden; }
        .export-stack .export-slide { width: 1920px; height: 1080px; overflow: hidden; }
        .export-notes { padding: 8mm 21mm; font-size: 12pt; line-height: 1.5; white-space: pre-line; }
        .export-embed { display: flex; align-items: center; justify-content: center; aspect-ratio: 16 / 9; border: 0.2cqw solid var(--accent); font-size: 1.3cqw; word-break: break-all; text-align: center; padding: 1cqw; }
    </style>
</head>
<body class="export-{{ $mode }}">
    @foreach($slides as $entry)
        <section class="export-page">
            <div class="export-slide">
                <x-slide :deck="$deck" :slide="$entry['slide']" :number="$entry['number']" :total="$total" :section-number="$entry['section']" />
            </div>
            @if($withNotes && $entry['slide']->notes)
                <div class="export-notes">{{ $entry['slide']->notes }}</div>
            @endif
        </section>
    @endforeach
</body>
</html>
