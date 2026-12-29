{{-- Mise en page commune des documents PDF : en-tête société, styles de base et pied de page. --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <style>
        @page { margin: 30px 34px 58px; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: "DejaVu Sans", sans-serif; font-size: 10.5px; color: #1a2540; line-height: 1.45; }
        .header { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .header td { vertical-align: middle; }
        .logo { width: 58px; height: 58px; }
        .brand { font-size: 17px; font-weight: bold; color: #1a2f5e; letter-spacing: .4px; }
        .brand small { display: block; font-size: 8.5px; font-weight: normal; color: #6b7a99; letter-spacing: .2px; margin-top: 2px; }
        .company { text-align: right; font-size: 8.6px; color: #6b7a99; line-height: 1.55; }
        .rule { height: 3px; background: #d6262e; margin: 0 0 20px; }
        .title { font-size: 18px; font-weight: bold; color: #1a2f5e; margin: 0 0 2px; }
        .subtitle { color: #6b7a99; font-size: 9.5px; margin: 0 0 16px; }
        .meta { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .meta td { background: #f5f6fa; border: 1px solid #dde3ee; padding: 8px 10px; }
        .meta .label { display: block; font-size: 7.6px; text-transform: uppercase; letter-spacing: .08em; color: #6b7a99; }
        .meta .value { display: block; font-size: 11px; font-weight: bold; color: #1a2f5e; margin-top: 2px; }
        .section { margin-bottom: 14px; page-break-inside: avoid; }
        .section-title { font-size: 8.2px; font-weight: bold; text-transform: uppercase; letter-spacing: .1em; color: #1a2f5e; border-bottom: 1px solid #dde3ee; padding-bottom: 4px; margin-bottom: 8px; }
        .kv { width: 100%; border-collapse: collapse; }
        .kv td { padding: 3px 0; vertical-align: top; font-size: 9.8px; }
        .kv .k { width: 38%; color: #6b7a99; }
        .kv .v { font-weight: bold; color: #1a2540; }
        .footer { position: fixed; bottom: -38px; left: 0; right: 0; border-top: 1px solid #dde3ee; padding-top: 7px; font-size: 7.8px; color: #6b7a99; }
        .footer .right { text-align: right; }
        @yield('styles')
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width:70px">
                @if ($logo)<img class="logo" src="{{ $logo }}" alt="">@endif
            </td>
            <td>
                <div class="brand">{{ $settings['company_name'] }}<small>Clés auto · Programmation · Douala</small></div>
            </td>
            <td class="company">
                {{ $settings['address'] }}<br>
                {{ $settings['phone'] }} · {{ $settings['email'] }}<br>
                {{ $settings['opening_hours'] }}
            </td>
        </tr>
    </table>
    <div class="rule"></div>

    @yield('content')

    <div class="footer">
        <table style="width:100%">
            <tr>
                <td>{{ $settings['company_name'] }} · {{ $settings['phone'] }} · {{ $settings['email'] }}</td>
                <td class="right">Généré le {{ $generatedAt->translatedFormat('d/m/Y à H:i') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
