@php
    $hasTitr = file_exists(storage_path('fonts/bahijtitr.ttf'));
@endphp

<style>
    @if($isRtl && $hasTitr)
    body { font-family: 'bahijtitr', 'xbriyaz', sans-serif; font-size: 10pt; color: #333; }
    @else
    body { font-family: 'xbriyaz', sans-serif; font-size: 10pt; color: #333; }
    @endif

    /* ───────────── Always-Pashto sections — explicit Bahij Titr ─────────────
       These blocks contain Pashto text in EVERY report (regardless of
       report language), so they get the font unconditionally.
    */
    .inst-text,
    .inst-text-prominent,
    .date-label,
    .footer-ps,
    .report-title {
        font-family: 'bahijtitr', 'xbriyaz', sans-serif !important;
    }

    /* Numbers / Latin dates — always xbriyaz */
    table.data td.num,
    .date-value {
        font-family: 'xbriyaz', sans-serif !important;
        direction: ltr;
    }
    .date-value { unicode-bidi: embed; }

    /* Institutional Header */
    .header-container { page-break-inside: avoid; margin-bottom: 6mm; }
    .header-logos { width: 45mm; height: 45mm; }
    .header-logos1 { width: 40mm; height: 40mm; }

    .inst-text {
        font-size: 14pt;
        line-height: 1.6;
        color: #0b5d4b;
        text-align: center;
    }
    .inst-text-prominent { font-size: 18pt; font-weight: bold; }

    .date-section { width: 100%; font-size: 10pt; color: #444; margin-top: 10px; margin-bottom: 8px; }
    .green-divider { border-bottom: 2px solid #0b5d4b; margin-bottom: 6mm; }

    /* Report Title */
    .report-title-container { text-align: center; margin-bottom: 15px; page-break-inside: avoid; }
    .report-title {
        display: inline-block;
        background-color: #e7f2ee;
        color: #0b5d4b;
        padding: 10px 30px;
        border-radius: 12px;
        font-size: 18pt;
        font-weight: bold;
    }
    .report-subtitle { color: #5b6b67; font-size: 11pt; margin-top: 8px; }

    /* Charts & Tables */
    table.charts { width: 100%; border-collapse: collapse; margin-bottom: 20px; page-break-inside: avoid; }
    table.charts td { width: 50%; padding: 10px; vertical-align: top; text-align: center; }
    table.charts img { max-width: 100%; height: auto; border: 1px solid #dbe3e0; border-radius: 8px; }

    table.data { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 9pt; }
    table.data thead { display: table-header-group; }
    table.data tr { page-break-inside: avoid; }

    table.data th {
        background-color: #e7f2ee; color: #0b5d4b; font-weight: bold; padding: 8px;
        border: 1px solid #0b5d4b; text-align: {{ $isRtl ? 'right' : 'left' }};
    }
    table.data td {
        padding: 8px; border: 1px solid #dbe3e0; text-align: {{ $isRtl ? 'right' : 'left' }};
    }
    table.data tbody tr:nth-child(even) { background-color: #fbf4e2; }
    table.data tbody tr:nth-child(odd)  { background-color: #ffffff; }

    table.data td.num {
        text-align: {{ $isRtl ? 'left' : 'right' }};
        font-weight: bold;
        color: #0b5d4b;
    }

    .missing { text-align: center; color: #999; font-size: 9pt; padding: 30px; border: 1px dashed #ccc; background-color: #fafafa; border-radius: 8px; }

    /* Footer */
    .footer-container { page-break-inside: avoid; margin-top: 15mm; font-size: 8.5pt; color: #555; }
</style>

<!-- Header -->
<div class="header-container" dir="ltr">
    <table width="100%" style="border-collapse: collapse;">
        <tr>
            <td width="20%" align="center" style="vertical-align: middle;">
                <img src="{{ public_path('images/VCLogomax.png') }}" class="header-logos" alt="">
            </td>

            <td width="60%" align="center" style="vertical-align: middle;">
                <div class="inst-text" dir="rtl">
                    د افغانستان اسلامي امارت<br>
                    د لوړو زده کړو وزارت<br>
                    <span>کندهار پوهنتون</span><br>
                    کندهار پوهنتون نړۍوال کانفرانس
                </div>
            </td>

            <td width="20%" align="center" style="vertical-align: middle;">
                <img src="{{ public_path('images/ministry-logo.png') }}" class="header-logos1" alt="">
            </td>
        </tr>
    </table>

    <!-- Dates -->
    <table width="100%" class="date-section" style="margin-top: 5px;">
        <tr>
            <td width="50%" align="left">
                <div class="date-label" dir="rtl" style="text-align: right;">
                    عیسوي نېټه: <span class="date-value" dir="rtl">{{ $dates['gregorian'] }}</span>
                </div>
            </td>
            <td width="50%" align="right" style="line-height: 1.6;">
                <div class="date-label" dir="rtl" style="text-align: right;">
                    هجري شمسي: <span class="date-value" dir="rtl">{{ $dates['shamsi'] }}</span><br>
                    هجري قمري: <span class="date-value" dir="rtl">{{ $dates['qamari'] }}</span>
                </div>
            </td>
        </tr>
    </table>

    <div class="green-divider"></div>
</div>

<!-- REPORT CONTENT -->
<div dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    @yield('content')
</div>

<!-- FOOTER -->
<div class="footer-container" dir="ltr">
    <div style="border-top: 1px solid #0b5d4b; padding-top: 10px;">

        <table width="100%" style="margin-bottom: 15px;">
            <tr>
                <td align="center" style="width: 50%; line-height: 1.6;">
                    <strong class="footer-ps" dir="rtl">د علمي څېړنو مرستیال</strong><br>
                    <span class="footer-ps" dir="rtl" style="color: #888;">(لاسلیک)</span>
                </td>
                <td align="center" style="width: 50%; line-height: 1.6;">
                    Authorized Person / Signature<br>
                    <span style="color: #888;">(Signature Area)</span>
                </td>
            </tr>
        </table>

        <div style="text-align: center; color: #777; line-height: 1.5;">
            This is an official research metric report generated by Kandahar University Research Database.<br>
            <span class="footer-ps" dir="rtl" style="display: inline-block;">یادونه: دغه راپور د کندهار پوهنتون د علمي څېړنو د ډیټابېس څخه په اتوماتیک ډول ترتیب سوی دی.</span>
        </div>
    </div>
</div>