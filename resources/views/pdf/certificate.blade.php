{{-- Chứng chỉ PDF A4 ngang (dompdf). Font DejaVu để hiển thị tiếng Việt có dấu. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('pdf.certificate_title') }} - {{ $certificate->course->title }}</title>
    <style>
        /* A4 ngang = 842 x 595pt; dùng toạ độ tuyệt đối để dompdf dàn trang chính xác trong 1 trang */
        @page { margin: 0; size: 842pt 595pt; }
        * { font-family: 'DejaVu Sans', sans-serif; }
        html, body { margin: 0; padding: 0; color: #0F172A; }
        .page { position: relative; width: 842pt; height: 595pt; overflow: hidden; background: #FFFFFF; }
        .frame-outer { position: absolute; top: 18pt; left: 18pt; width: 794pt; height: 547pt; border: 5pt solid #4F46E5; }
        .frame-inner { position: absolute; top: 32pt; left: 32pt; width: 774pt; height: 527pt; border: 1.5pt solid #F59E0B; }
        .corner { position: absolute; width: 26pt; height: 26pt; background: #7C3AED; }
        .c-tl { top: 18pt; left: 18pt; }
        .c-tr { top: 18pt; left: 798pt; }
        .c-bl { top: 551pt; left: 18pt; }
        .c-br { top: 551pt; left: 798pt; }
        .content { position: absolute; top: 70pt; left: 70pt; width: 702pt; text-align: center; }
        .brand { font-size: 24pt; font-weight: bold; color: #4F46E5; letter-spacing: 1pt; }
        .title { margin-top: 18pt; font-size: 13pt; letter-spacing: 6pt; color: #D97706; font-weight: bold; }
        .label { margin-top: 16pt; font-size: 11pt; color: #64748B; }
        .name { margin-top: 4pt; font-family: 'DejaVu Serif', serif; font-size: 34pt; font-weight: bold; color: #0F172A; }
        .line { width: 300pt; margin: 8pt auto 0; border-top: 0.75pt solid #CBD5E1; }
        .course { margin-top: 6pt; font-size: 18pt; font-weight: bold; color: #4338CA; }
        .footer { position: absolute; top: 410pt; left: 80pt; width: 682pt; }
        .footer td { vertical-align: bottom; font-size: 9pt; color: #64748B; }
        .sign { font-family: 'DejaVu Serif', serif; font-style: italic; font-size: 15pt; color: #334155; }
        .sign-line { border-top: 0.75pt solid #94A3B8; padding-top: 3pt; margin-top: 3pt; }
        .strong { color: #0F172A; font-weight: bold; font-size: 11pt; }
    </style>
</head>
<body>
    <div class="page">
        <div class="frame-outer"></div>
        <div class="corner c-tl"></div><div class="corner c-tr"></div><div class="corner c-bl"></div><div class="corner c-br"></div>
        <div class="frame-inner"></div>

        <div class="content">
            <div class="brand">EduVerse</div>
            <div class="title">{{ __('pdf.certificate_heading') }}</div>
            <div class="label">{{ __('pdf.certifies') }}</div>
            <div class="name">{{ $certificate->user->name }}</div>
            <div class="line"></div>
            <div class="label">{{ __('pdf.completed_course') }}</div>
            <div class="course">{{ $certificate->course->title }}</div>
        </div>

        <table class="footer">
            <tr>
                <td style="width: 33%; text-align: left;">
                    {{ __('pdf.issued_at') }}<br>
                    <span class="strong">{{ $certificate->issued_at->format('d/m/Y') }}</span><br><br>
                    {{ __('pdf.verification_code') }}<br>
                    <span style="font-size: 7pt;">{{ $certificate->code }}</span>
                </td>
                <td style="width: 34%; text-align: center;">
                    <div class="sign">{{ $certificate->course->instructor?->name }}</div>
                    <div class="sign-line">{{ __('pdf.instructor') }}</div>
                </td>
                <td style="width: 33%; text-align: right;">
                    <img src="{{ $qr }}" alt="{{ __('pdf.qr_code') }}" style="width: 78pt; height: 78pt;"><br>
                    {{ __('pdf.scan_to_verify') }}
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
