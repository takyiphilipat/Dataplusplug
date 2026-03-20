<!DOCTYPE html>
<html>
<body style="font-family: sans-serif; padding: 20px; background: #f8f9fa;">
    <div style="max-width:500px; margin:0 auto; background:#fff; padding:30px; border-radius:8px;">
        <h2 style="color:#333;">Verify Your Email</h2>
        <p style="color:#666;">Use the OTP below to complete your registration:</p>
        <div style="text-align:center; margin: 30px 0;">
            <span style="font-size:36px; font-weight:bold; letter-spacing:12px; color:#007bff;">
                {{ $otp }}
            </span>
        </div>
        <p style="color:#666;">This code expires in <strong>10 minutes</strong>.</p>
        <p style="color:#999; font-size:13px;">If you didn't request this, ignore this email.</p>
    </div>
</body>
</html>