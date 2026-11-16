<!DOCTYPE html>
<html lang="id">
<body style="font-family: monospace; color: #09090B; padding: 20px;">
    <h2>Multi-Factor Authentication</h2>
    <p>Halo {{ $userName }},</p>
    <p>Gunakan kode One-Time Password (OTP) berikut untuk menyelesaikan proses login Anda:</p>
    <div style="font-size: 28px; font-weight: bold; letter-spacing: 6px; padding: 14px 20px; border: 2px solid #09090B; display: inline-block; margin: 12px 0;">
        {{ $otpCode }}
    </div>
    <p>Kode ini berlaku selama <strong>5 menit</strong> dan hanya dapat digunakan satu kali. Jangan bagikan kode ini kepada siapa pun.</p>
</body>
</html>