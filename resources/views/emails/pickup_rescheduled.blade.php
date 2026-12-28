<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reschedule Penjemputan</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f3; padding: 20px;">
    <div style="max-width: 550px; margin: auto; background: #ffffff; border-radius: 12px; padding: 24px; border: 1px solid #d1dfd2;">
        <h2 style="color: #1E3F35; margin-top: 0;">Jadwal Penjemputan Diubah</h2>
        <p>Halo, <strong>{{ $pickup->user->name ?? 'Warga Eco-Recycle' }}</strong>,</p>
        <p>Kurir kami telah menjadwalkan ulang penjemputan sampah Anda dengan rincian berikut:</p>

        <div style="background: #f0f5f1; padding: 14px; border-radius: 8px; margin: 16px 0;">
            <p style="margin: 4px 0;"><strong>Jadwal Baru:</strong> {{ $newSchedule }}</p>
            <p style="margin: 4px 0;"><strong>Alasan:</strong> {{ $reason }}</p>
        </div>

        <p style="font-size: 13px; color: #555;">
            Jika jadwal baru ini kurang sesuai, silakan cek kembali melalui Dashboard Warga Eco-Recycle Anda.
        </p>
        <p style="margin-bottom: 0;">Terima kasih,<br><strong>Tim Eco-Recycle Surabaya</strong></p>
    </div>
</body>
</html>