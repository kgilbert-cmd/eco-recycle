<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengajuan Mitra Disetujui</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #F3EDE0; padding: 24px; color: #2E5339;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 32px; border: 1px solid #d1e0ce;">
        <h2 style="margin-top: 0;">Selamat, {{ $partnership->cafe_name }}! 🌿</h2>
        <p>Halo <strong>{{ $partnership->pic_name }}</strong>,</p>
        <p>Pengajuan kerja sama kafe Anda dengan <strong>Eco-Recycle Surabaya</strong> telah <strong>disetujui</strong> oleh Admin.</p>
        <p>Silakan segera login ke website Eco-Recycle menggunakan email dan password yang telah Anda daftarkan untuk mulai menggunakan dashboard mitra kafe.</p>

        <p style="margin: 28px 0;">
            <a href="{{ url('/login') }}"
               style="background-color: #2E5339; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 10px; font-weight: bold;">
                Login ke Eco-Recycle
            </a>
        </p>

        <p style="font-size: 12px; color: #666;">
            Email akun Anda: <strong>{{ $partnership->email }}</strong>
        </p>
    </div>
</body>
</html>