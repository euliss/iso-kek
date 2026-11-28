<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pemberitahuan Status Pendaftaran - Indonesia SEZ Outlook 2026</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f1f5f9; margin: 0; padding: 24px; color: #1e293b; }
        .card { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #e2e8f0; }
        .header { background: #d97706; color: #ffffff; padding: 28px 24px; text-align: center; }
        .header h1 { margin: 0 0 6px; font-size: 20px; font-weight: 700; }
        .content { padding: 32px 24px; }
        .details-box { background: #fefce8; border: 1px solid #fef08a; border-radius: 8px; padding: 16px; margin: 20px 0; }
        .details-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #fef9c3; font-size: 13px; }
        .details-row:last-child { border-bottom: none; }
        .label { color: #854d0e; font-weight: 500; }
        .value { color: #713f12; font-weight: 700; text-align: right; }
        .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 18px 24px; text-align: center; font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <div style="font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; color: #fef08a; margin-bottom: 4px;">Pemberitahuan Sistem</div>
            <h1>Email Anda Sudah Terdaftar Sebelumnya</h1>
            <p style="margin: 0; font-size: 13px; opacity: 0.95;">Indonesia SEZ Outlook 2026</p>
        </div>
        <div class="content">
            <p style="font-size: 14px; line-height: 1.6; color: #334155;">
                Halo <strong>{{ $registration->full_name }}</strong>,
            </p>
            <p style="font-size: 14px; line-height: 1.6; color: #334155;">
                Kami mendeteksi adanya upaya pendaftaran baru dengan alamat email <strong>{{ $registration->email }}</strong>. Sistem mencatat bahwa email Anda sudah terdaftar sebelumnya dengan data berikut:
            </p>

            <div class="details-box">
                <div class="details-row">
                    <span class="label">ID Registrasi:</span>
                    <span class="value" style="font-family: monospace;">{{ $registration->reg_code }}</span>
                </div>
                <div class="details-row">
                    <span class="label">Kategori Pendaftaran:</span>
                    <span class="value">{{ strtoupper($registration->type) }}</span>
                </div>
                <div class="details-row">
                    <span class="label">Instansi / Perusahaan:</span>
                    <span class="value">{{ $registration->organization }}</span>
                </div>
                <div class="details-row">
                    <span class="label">Status Saat Ini:</span>
                    <span class="value">{{ strtoupper($registration->status) }}</span>
                </div>
                <div class="details-row">
                    <span class="label">Waktu Pendaftaran Awal:</span>
                    <span class="value">{{ $registration->created_at->format('d M Y, H:i') }} WIB</span>
                </div>
            </div>

            <p style="font-size: 13px; line-height: 1.5; color: #475569;">
                Anda tidak perlu melakukan pendaftaran ulang. Silakan simpan nomor ID registrasi di atas untuk kebutuhan *check-in* pada hari pelaksanaan kegiatan di lokasi acara.
            </p>
            <p style="font-size: 13px; line-height: 1.5; color: #64748b;">
                Jika Anda memerlukan pembaruan data atau konfirmasi lebih lanjut, silakan balas email ini atau hubungi meja panitia KEK.
            </p>
        </div>
        <div class="footer">
            &copy; 2026 Sekretariat Jenderal Dewan Nasional Kawasan Ekonomi Khusus (Indonesia SEZ)
        </div>
    </div>
</body>
</html>
