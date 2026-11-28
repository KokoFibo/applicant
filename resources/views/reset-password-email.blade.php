<!doctype html>
<html lang="{{ $copy['locale'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>{{ $copy['subject'] }}</title>
    <style>
        @media only screen and (max-width: 620px) {
            .mail-shell { width: 100% !important; }
            .mail-pad { padding-left: 22px !important; padding-right: 22px !important; }
            .mail-header { padding: 22px !important; }
            .mail-title { font-size: 26px !important; line-height: 33px !important; }
            .mail-copy { font-size: 14px !important; line-height: 23px !important; }
            .mail-button { display: block !important; width: auto !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#f1f3f4;color:#2f3238;font-family:Arial,'Segoe UI',sans-serif;-webkit-text-size-adjust:100%;">
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;color:transparent;">
        {{ $copy['preheader'] }}
    </div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="width:100%;background:#f1f3f4;">
        <tr>
            <td align="center" style="padding:32px 14px;">
                <table role="presentation" class="mail-shell" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px;max-width:600px;background:#ffffff;border:1px solid #d3d6da;border-radius:18px;overflow:hidden;">
                    <tr>
                        <td class="mail-header" style="padding:26px 30px;background:#1f2125;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    @if($logoUrl)
                                        <td width="44" valign="middle" style="width:44px;padding-right:13px;">
                                            <span style="display:inline-block;width:42px;height:42px;border-radius:50%;background:#ffffff;text-align:center;line-height:42px;">
                                                <img src="{{ $logoUrl }}" width="32" height="32" alt="" style="display:inline-block;vertical-align:middle;max-width:32px;max-height:32px;object-fit:contain;">
                                            </span>
                                        </td>
                                    @endif
                                    <td valign="middle" style="color:#ffffff;font-size:17px;font-weight:700;line-height:22px;">
                                        {{ $companyName }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td class="mail-pad" style="padding:34px 38px 12px;">
                            <p style="margin:0 0 12px;color:{{ $primaryColor }};font-size:12px;font-weight:700;letter-spacing:1.3px;text-transform:uppercase;">
                                {{ $copy['eyebrow'] }}
                            </p>
                            <h1 class="mail-title" style="margin:0;color:#1f2125;font-size:32px;line-height:39px;font-weight:700;letter-spacing:-0.7px;">
                                {{ $copy['heading'] }}
                            </h1>
                            <p class="mail-copy" style="margin:24px 0 8px;color:#2f3238;font-size:15px;line-height:25px;font-weight:600;">
                                {{ $copy['greeting'] }}
                            </p>
                            <p class="mail-copy" style="margin:0;color:#535963;font-size:15px;line-height:26px;">
                                {{ $copy['intro'] }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="mail-pad" style="padding:25px 38px 8px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center" bgcolor="{{ $primaryColor }}" style="border-radius:9px;">
                                        <a class="mail-button" href="{{ $resetUrl }}" style="display:inline-block;padding:13px 24px;color:#ffffff;font-size:14px;line-height:20px;font-weight:700;text-decoration:none;border-radius:9px;">
                                            {{ $copy['action'] }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td class="mail-pad" style="padding:20px 38px 28px;">
                            <p style="margin:0 0 7px;color:#69707b;font-size:12px;line-height:19px;">
                                {{ $copy['fallback'] }}
                            </p>
                            <p style="margin:0;color:#535963;font-size:12px;line-height:19px;word-break:break-all;">
                                <a href="{{ $resetUrl }}" style="color:{{ $primaryColor }};text-decoration:underline;">{{ $resetUrl }}</a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td class="mail-pad" style="padding:0 38px 18px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8f9fa;border:1px solid #e5e7e9;border-radius:12px;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <p style="margin:0 0 4px;color:#2f3238;font-size:13px;line-height:20px;font-weight:700;">
                                            {{ $copy['expiry_title'] }}
                                        </p>
                                        <p style="margin:0;color:#69707b;font-size:12px;line-height:20px;">
                                            {{ $copy['expiry_text'] }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td class="mail-pad" style="padding:0 38px 34px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e9ebed;">
                                <tr>
                                    <td style="padding-top:18px;">
                                        <p style="margin:0 0 4px;color:#444952;font-size:13px;line-height:20px;font-weight:700;">
                                            {{ $copy['ignore_title'] }}
                                        </p>
                                        <p style="margin:0;color:#69707b;font-size:12px;line-height:20px;">
                                            {{ $copy['ignore_text'] }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td class="mail-pad" style="padding:20px 30px;background:#f8f9fa;border-top:1px solid #e5e7e9;text-align:center;">
                            <p style="margin:0 0 4px;color:#878e98;font-size:11px;line-height:18px;">
                                {{ $copy['privacy'] }}
                            </p>
                            <p style="margin:0;color:#878e98;font-size:11px;line-height:18px;">
                                © {{ $year }} {{ $companyName }}. {{ $copy['rights'] }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
