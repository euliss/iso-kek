<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Registrasi - Indonesia SEZ Outlook 2026</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f1f5f9; margin: 0; padding: 24px; color: #1e293b; }
        .card { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        .header { background: linear-gradient(135deg, #0b1e4f 0%, #1e3a8a 100%); color: #ffffff; padding: 32px 24px; text-align: center; }
        .header h1 { margin: 0 0 8px; font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
        .header p { margin: 0; font-size: 13px; opacity: 0.9; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 9999px; font-size: 11px; font-weight: 700; text-transform: uppercase; margin-top: 12px; }
        .badge-investor { background: #fef08a; color: #854d0e; }
        .badge-umum { background: #bae6fd; color: #0369a1; }
        .content { padding: 32px 24px; }
        .greeting { font-size: 16px; margin-bottom: 16px; font-weight: 600; }
        .details-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin: 20px 0; }
        .details-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        .details-row:last-child { border-bottom: none; }
        .label { color: #64748b; font-weight: 500; }
        .value { color: #0f172a; font-weight: 600; text-align: right; }
        .qr-placeholder { text-align: center; margin: 24px 0; padding: 16px; background: #eff6ff; border: 1px dashed #93c5fd; border-radius: 8px; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 20px 24px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #93c5fd; margin-bottom: 4px;">Dewan Nasional Kawasan Ekonomi Khusus</div>
            <h1>INDONESIA SEZ OUTLOOK 2026</h1>
            <p>Ministerial Perspectives on Investment, Economic Growth & Strategic Partnership Signing</p>
            <span class="badge {{ $registration->type === 'investor' ? 'badge-investor' : 'badge-umum' }}">
                Kategori: {{ strtoupper($registration->type) }} ({{ $registration->status === 'under_review' ? 'Menunggu Verifikasi' : 'Terkonfirmasi' }})
            </span>
        </div>
        <div class="content">
            <div class="greeting">Yth. Bapak/Ibu {{ $registration->full_name }},</div>
            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0 0 16px;">
                @if($registration->type === 'investor')
                    Terima kasih telah mendaftar pada jalur <strong>Investor & Mitra Strategis</strong>. Pendaftaran Anda telah kami terima dan saat ini sedang dalam proses kurasi oleh Tim Business Matching Sekretariat Dewan KEK.
                @else
                    Terima kasih atas partisipasi Anda. Pendaftaran Anda untuk menghadiri <strong>Indonesia SEZ Outlook 2026</strong> telah <strong>BERHASIL TERKONFIRMASI</strong>.
                @endif
            </p>

            <div class="details-box">
                <div class="details-row">
                    <span class="label">Nomor Registrasi (ID):</span>
                    <span class="value" style="color: #1e3a8a; font-family: monospace; font-size: 14px;">{{ $registration->reg_code }}</span>
                </div>
                <div class="details-row">
                    <span class="label">Instansi / Perusahaan:</span>
                    <span class="value">{{ $registration->organization }}</span>
                </div>
                <div class="details-row">
                    <span class="label">Jabatan:</span>
                    <span class="value">{{ $registration->job_title }}</span>
                </div>
                <div class="details-row">
                    <span class="label">Waktu & Tanggal:</span>
                    <span class="value">Senin / Selasa, 7–8 Desember 2026</span>
                </div>
                <div class="details-row">
                    <span class="label">Lokasi Acara:</span>
                    <span class="value">Hotel Indonesia Kempinski / Borobudur Jakarta</span>
                </div>
                <div class="details-row">
                    <span class="label">Tipe Kehadiran:</span>
                    <span class="value">{{ strtoupper($registration->attendance_type ?? 'LURING') }}</span>
                </div>
            </div>

            <div class="qr-placeholder">
                <div style="font-size: 12px; font-weight: 700; color: #1e40af; margin-bottom: 6px;">DIGITAL E-PASS PASSCODE</div>
                <div style="font-size: 20px; font-weight: 800; letter-spacing: 2px; color: #0b1e4f; font-family: monospace;">{{ $registration->reg_code }}</div>
                <div style="font-size: 11px; color: #64748b; margin-top: 4px;">Harap tunjukkan kode registrasi ini atau lampiran email ini di meja registrasi on-site.</div>
            </div>

            <p style="font-size: 13px; line-height: 1.5; color: #64748b; margin: 16px 0 0;">
                <em>Dresscode: PDU / Sipil Lengkap / Batik Lengan Panjang Formal.</em>
            </p>
        </div>
        <div class="footer">
            &copy; 2026 Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus (Indonesia SEZ).<br>
            Jl. Medan Merdeka Barat No. 8, Jakarta Pusat | Email: sekretariat@kek.go.id
        </div>
    </div>
</body>
</html>
