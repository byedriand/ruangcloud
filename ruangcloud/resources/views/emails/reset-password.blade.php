<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Atur Ulang Kata Sandi RuangCloud</title>
</head>
<body style="margin:0;padding:0;background-color:#e8f3ee;font-family:'Segoe UI',Arial,Helvetica,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#e8f3ee;padding:32px 12px;">
  <tr>
    <td align="center">
      <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:560px;width:100%;background-color:#ffffff;border-radius:24px;overflow:hidden;box-shadow:0 18px 45px rgba(6,57,42,.16);">
        <tr>
          <td style="background-color:#0a5c40;background-image:linear-gradient(120deg,#06392a 0%,#0a5c40 45%,#0b7a5c 75%,#10a37a 100%);padding:34px 40px 30px;">
            <table role="presentation" cellpadding="0" cellspacing="0">
              <tr>
                <td style="width:44px;height:44px;border-radius:14px;background-color:rgba(255,255,255,.16);text-align:center;vertical-align:middle;font-size:22px;color:#ffffff;">&#9729;</td>
                <td style="padding-left:14px;color:#ffffff;font-size:24px;font-weight:800;letter-spacing:-.5px;">ruang<span style="color:#6ee7c8;">cloud</span></td>
              </tr>
            </table>
            <p style="margin:26px 0 6px;color:#a7f3d0;font-size:11px;font-weight:700;letter-spacing:2.5px;">PEMULIHAN AKUN</p>
            <h1 style="margin:0;color:#ffffff;font-size:30px;line-height:1.2;font-weight:800;letter-spacing:-.5px;">Atur ulang kata sandi kamu</h1>
          </td>
        </tr>
        <tr>
          <td style="padding:34px 40px 8px;">
            <p style="margin:0 0 14px;color:#1a2320;font-size:17px;font-weight:700;">Halo, {{ $name }}!</p>
            <p style="margin:0 0 24px;color:#526159;font-size:15px;line-height:1.65;">
              Kami menerima permintaan untuk mengatur ulang kata sandi akun RuangCloud kamu.
              Klik tombol di bawah untuk membuat kata sandi baru.
            </p>
            <table role="presentation" cellpadding="0" cellspacing="0" align="center" style="margin:0 auto;">
              <tr>
                <td style="border-radius:14px;background-color:#0aa982;background-image:linear-gradient(90deg,#0aa982,#12c49a);box-shadow:0 10px 24px rgba(10,169,130,.35);">
                  <a href="{{ $url }}" target="_blank" style="display:inline-block;padding:15px 38px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">Atur Ulang Kata Sandi</a>
                </td>
              </tr>
            </table>
            <p style="margin:22px 0 0;text-align:center;">
              <span style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:#ecfdf5;color:#047857;font-size:12px;font-weight:700;">Berlaku 60 menit &middot; hanya dapat dipakai satu kali</span>
            </p>
          </td>
        </tr>
        <tr>
          <td style="padding:26px 40px 34px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#f2f8f5;border:1px solid #dcebe3;border-radius:16px;">
              <tr>
                <td style="padding:16px 18px;color:#526159;font-size:13px;line-height:1.6;">
                  <strong style="color:#1a2320;">Tidak merasa meminta ini?</strong><br>
                  Abaikan saja email ini. Kata sandi kamu tidak akan berubah dan akunmu tetap aman.
                </td>
              </tr>
            </table>
            <p style="margin:22px 0 0;color:#94a39b;font-size:12px;line-height:1.6;word-break:break-all;">
              Tombol tidak bisa diklik? Salin tautan ini ke browser kamu:<br>
              <a href="{{ $url }}" target="_blank" style="color:#0a8a6c;text-decoration:underline;">{{ $url }}</a>
            </p>
          </td>
        </tr>
        <tr>
          <td style="padding:20px 40px;background-color:#f7faf8;border-top:1px solid #e3ede7;text-align:center;color:#94a39b;font-size:12px;">
            &copy; {{ date('Y') }} RuangCloud &middot; Sistem Informasi Penyimpanan Cloud Terdistribusi<br>
            Email ini dikirim otomatis, mohon tidak membalas.
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
</body>
</html>
