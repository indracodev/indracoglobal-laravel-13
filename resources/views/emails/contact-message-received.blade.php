<!DOCTYPE html>
<html lang="id">

<head>
   <meta charset="UTF-8">
   <title>Pesan Kontak Baru</title>
</head>

<body style="font-family: Arial, Helvetica, sans-serif; color: #262626; line-height: 1.5; margin: 0; padding: 20px; background-color: #f5f5f5;">
   <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e0e0e0; padding: 24px;">
      <h1 style="font-size: 18px; color: #01645b; margin: 0 0 8px 0;">Pesan Kontak Baru</h1>
      <p style="font-size: 13px; color: #666666; margin: 0 0 20px 0;">
         Pesan baru dikirim melalui formulir kontak situs web {{ $companyName }}.
      </p>

      <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 18px;">
         <tr>
            <td style="padding: 6px 0; color: #666666; width: 120px; vertical-align: top;">Nama</td>
            <td style="padding: 6px 0; font-weight: bold;">{{ $contactMessage->name }}</td>
         </tr>
         <tr>
            <td style="padding: 6px 0; color: #666666; vertical-align: top;">Surel</td>
            <td style="padding: 6px 0;">{{ $contactMessage->email }}</td>
         </tr>
         @if ($contactMessage->phone)
            <tr>
               <td style="padding: 6px 0; color: #666666; vertical-align: top;">Telepon</td>
               <td style="padding: 6px 0;">{{ $contactMessage->phone }}</td>
            </tr>
         @endif
         <tr>
            <td style="padding: 6px 0; color: #666666; vertical-align: top;">Subjek</td>
            <td style="padding: 6px 0; font-weight: bold;">{{ $contactMessage->title }}</td>
         </tr>
      </table>

      <div style="background-color: #f8f9fa; border-left: 3px solid #01645b; padding: 12px 16px; margin-bottom: 20px; white-space: pre-line; font-size: 14px;">{{ $contactMessage->message }}</div>

      <p style="margin: 0;">
         <a href="{{ $adminUrl }}" style="display: inline-block; background-color: #01645b; color: #ffffff; text-decoration: none; padding: 10px 16px; font-size: 13px;">
            Buka di Panel Admin
         </a>
      </p>
   </div>
</body>

</html>
