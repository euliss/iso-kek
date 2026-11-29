<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Indonesia SEZ Outlook 2026</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f1f5f9; margin: 0; padding: 24px; color: #1e293b; }
        .card { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        .header { background: linear-gradient(135deg, #0b1e4f 0%, #1e3a8a 100%); color: #ffffff; padding: 28px 24px; text-align: center; }
        .header h1 { margin: 0 0 6px; font-size: 20px; font-weight: 700; letter-spacing: -0.5px; }
        .header p { margin: 0; font-size: 12px; opacity: 0.9; }
        .content { padding: 28px 24px; font-size: 14px; line-height: 1.7; color: #334155; }
        .regcode { display: inline-block; margin-top: 20px; padding: 6px 12px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; font-family: monospace; font-size: 13px; font-weight: 700; color: #1e3a8a; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 18px 24px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #93c5fd; margin-bottom: 4px;">Dewan Nasional Kawasan Ekonomi Khusus</div>
            <h1>INDONESIA SEZ OUTLOOK 2026</h1>
            <p>Ministerial Perspectives on Investment, Economic Growth &amp; Strategic Partnership Signing</p>
        </div>
        <div class="content">
            {!! nl2br(e($bodyText)) !!}

            <div>
                <span class="regcode">ID Registrasi: {{ $registration->reg_code }}</span>
            </div>
        </div>
        <div class="footer">
            Email ini dikirim oleh Panitia Indonesia SEZ Outlook 2026<br>
            Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus
        </div>
    </div>
</body>
</html>
