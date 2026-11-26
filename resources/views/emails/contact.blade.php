<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Jewellery Enquiry</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body style="margin:0;padding:0;background:#f7f3ed;font-family:'Poppins',sans-serif;">

<div style="padding:2rem 1rem;">
<div style="max-width:600px;margin:0 auto;border-radius:16px;overflow:hidden;box-shadow:0 2px 20px rgba(0,0,0,0.08);">

    {{-- ===== HEADER ===== --}}
    <div style="background:#fff8ee;padding:2.5rem 2rem 2rem;text-align:center;border-bottom:2px solid #e8c97a;">

        <div style="width:62px;height:62px;border-radius:50%;background:#fdf3d8;border:2px solid #e8c97a;display:flex;align-items:center;justify-content:center;font-size:26px;margin:0 auto 1rem;">
            💍
        </div>

        <h1 style="font-family:'Playfair Display',serif;color:#5a3e10;font-size:22px;margin:0 0 5px;">
            New Jewellery Enquiry
        </h1>
        <p style="color:#b8924a;font-size:11px;letter-spacing:2px;text-transform:uppercase;margin:0;">
            Inquiry Notification
        </p>
        <p style="color:#d4a85a;font-size:13px;letter-spacing:5px;margin-top:12px;">✦ ✦ ✦</p>

    </div>

    {{-- ===== BODY ===== --}}
    <div style="background:#fff;padding:2rem;">

        {{-- Alert --}}
        <div style="background:#fffcf3;border-left:3px solid #d4a85a;border-radius:0 8px 8px 0;padding:12px 16px;margin-bottom:1.8rem;">
            <p style="font-size:13px;color:#8a6a30;line-height:1.7;margin:0;">
                A new jewellery inquiry has been received. Please review the details below and follow up with the customer at your earliest convenience.
            </p>
        </div>

        {{-- Section: Customer Details --}}
        <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#d4a85a;font-weight:500;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid #f0e5cc;">
            Customer Details
        </div>

        {{-- Info Grid (table for email safety) --}}
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:1.8rem;">
            <tr>
                <td width="50%" style="padding:0 5px 10px 0;">
                    <div style="background:#fdfaf3;border-radius:8px;padding:12px 14px;border:1px solid #ede5cc;">
                        <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#c0994a;margin-bottom:5px;">Name</div>
                        <div style="font-size:14px;color:#4a3010;font-weight:500;">{{ $data['name'] }}</div>
                    </div>
                </td>
                <td width="50%" style="padding:0 0 10px 5px;">
                    <div style="background:#fdfaf3;border-radius:8px;padding:12px 14px;border:1px solid #ede5cc;">
                        <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#c0994a;margin-bottom:5px;">Phone</div>
                        <div style="font-size:14px;color:#4a3010;font-weight:500;">{{ $data['phone'] }}</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td width="50%" style="padding:0 5px 10px 0;">
                    <div style="background:#fdfaf3;border-radius:8px;padding:12px 14px;border:1px solid #ede5cc;">
                        <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#c0994a;margin-bottom:5px;">Email</div>
                        <div style="font-size:13px;color:#b87030;font-weight:500;">{{ $data['email'] }}</div>
                    </div>
                </td>
                <td width="50%" style="padding:0 0 10px 5px;">
                    <div style="background:#fdfaf3;border-radius:8px;padding:12px 14px;border:1px solid #ede5cc;">
                        <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#c0994a;margin-bottom:5px;">City</div>
                        <div style="font-size:14px;color:#4a3010;font-weight:500;">{{ $data['city'] }}</div>
                    </div>
                </td>
            </tr>
            <tr>
                <td width="50%" style="padding:0 5px 0 0;">
                    <div style="background:#fdfaf3;border-radius:8px;padding:12px 14px;border:1px solid #ede5cc;">
                        <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#c0994a;margin-bottom:7px;">Jewellery Type</div>
                        <span style="background:#fef6e0;color:#a07020;font-size:12px;font-weight:500;padding:3px 12px;border-radius:20px;display:inline-block;">
                            {{ $data['jewellery_type'] }}
                        </span>
                    </div>
                </td>
                <td width="50%" style="padding:0 0 0 5px;">
                    <div style="background:#fdfaf3;border-radius:8px;padding:12px 14px;border:1px solid #ede5cc;">
                        <div style="font-size:10px;letter-spacing:1.5px;text-transform:uppercase;color:#c0994a;margin-bottom:7px;">Budget</div>
                        <span style="background:#edf7ee;color:#2d6a35;font-size:12px;font-weight:500;padding:3px 12px;border-radius:20px;display:inline-block;">
                            {{ $data['budget'] }}
                        </span>
                    </div>
                </td>
            </tr>
        </table>

        {{-- Section: Message --}}
        <div style="font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#d4a85a;font-weight:500;margin-bottom:14px;padding-bottom:8px;border-bottom:1px solid #f0e5cc;">
            Message
        </div>

        <div style="background:#fdfaf3;border-radius:8px;padding:16px;border:1px solid #ede5cc;">
            <p style="font-size:14px;color:#4a3010;line-height:1.8;margin:0;">{{ $data['message'] }}</p>
        </div>

    </div>

    {{-- ===== FOOTER ===== --}}
    <div style="background:#fef9ee;padding:1.5rem 2rem;text-align:center;border-top:1px solid #ede5cc;">

        <p style="font-family:'Playfair Display',serif;color:#7a5520;font-size:15px;margin:0 0 10px;">
            Fine Jewellery House
        </p>

        <div style="display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:12px;">
            <span style="width:40px;height:1px;background:#d4a85a;display:inline-block;"></span>
            <span style="width:4px;height:4px;border-radius:50%;background:#d4a85a;display:inline-block;"></span>
            <span style="width:40px;height:1px;background:#d4a85a;display:inline-block;"></span>
        </div>

        <p style="color:#b8924a;font-size:11px;letter-spacing:1px;margin:0 0 4px;">
            This is an automated notification from your website.
        </p>
        <p style="color:#c8aa70;font-size:11px;margin:0;">
            © {{ date('Y') }} Fine Jewellery House. All rights reserved.
        </p>

    </div>

</div>
</div>

</body>
</html>