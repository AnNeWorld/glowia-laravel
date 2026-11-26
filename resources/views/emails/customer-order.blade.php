<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Confirmation — Glowia Jewels</title>

<style>
    body, table, td { -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; }
    table, td { mso-table-lspace:0pt; mso-table-rspace:0pt; }
    img { -ms-interpolation-mode:bicubic; border:0; display:block; }
    body { margin:0; padding:0; width:100% !important; }

    @media only screen and (max-width:640px){
        .wrapper{ width:100% !important; }
        .fluid{ width:100% !important; max-width:100% !important; }
        .stack{ display:block !important; width:100% !important; }
        .px-mobile{ padding-left:20px !important; padding-right:20px !important; }
        .hero-title{ font-size:26px !important; }
        .banner-badge{ width:60px !important; height:60px !important; }
        .item-thumb{ width:56px !important; }
        .hide-mobile{ display:none !important; }
    }
</style>

</head>
<body style="margin:0;padding:0;background-color:#EFEAE0;font-family:Arial,Helvetica,sans-serif;">

<!-- preheader (hidden preview text) -->
<div style="display:none;max-height:0;overflow:hidden;opacity:0;font-size:1px;line-height:1px;color:#EFEAE0;">
    Your Glowia Jewels order {{ $order->order_id }} is confirmed — here's everything you ordered.
</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color:#EFEAE0;padding:36px 0;">
<tr>
<td align="center">

    <table role="presentation" class="wrapper" width="640" cellpadding="0" cellspacing="0" style="width:640px;max-width:640px;background:#ffffff;border-radius:18px;overflow:hidden;box-shadow:0 12px 40px rgba(23,20,15,0.10);">

        <!-- TOP GOLD RIBBON -->
        <tr>
            <td style="background:linear-gradient(90deg,#9C7A38,#C6A15B,#E9D9A8,#C6A15B,#9C7A38);background-color:#C6A15B;height:6px;line-height:6px;font-size:0;">&nbsp;</td>
        </tr>

        <!-- HEADER -->
        <tr>
            <td align="center" style="background-color:#17140F;padding:34px 20px 30px;">

                <p style="margin:0 0 6px;color:#C6A15B;font-family:Georgia,'Times New Roman',serif;font-size:11px;letter-spacing:4px;text-transform:uppercase;">
                    Glowia&nbsp;Jewels
                </p>

                <h1 style="margin:0;color:#F3ECDC;font-family:Georgia,'Times New Roman',serif;font-size:24px;font-weight:normal;letter-spacing:1px;">
                    Fine Jewellery, Delivered With Care
                </h1>

            </td>
        </tr>

        <!-- CONFIRMATION BANNER -->
        <tr>
            <td align="center" class="px-mobile" style="background:#FAF6EC;padding:44px 40px 36px;">

                <table role="presentation" cellpadding="0" cellspacing="0">
                <tr>
                <td align="center" class="banner-badge" style="width:72px;height:72px;border-radius:50%;background:#17140F;">
                    <table role="presentation" width="100%" height="72" cellpadding="0" cellspacing="0"><tr><td align="center" valign="middle" style="height:72px;">
                        <span style="color:#E9D9A8;font-size:32px;line-height:1;">&#10003;</span>
                    </td></tr></table>
                </td>
                </tr>
                </table>

                <h2 class="hero-title" style="margin:22px 0 10px;color:#17140F;font-family:Georgia,'Times New Roman',serif;font-size:32px;font-weight:normal;">
                    Order Confirmed
                </h2>

                <p style="margin:0;color:#6E6555;font-size:15px;line-height:24px;max-width:420px;">
                    Hello {{ $order->first_name }}, thank you for choosing Glowia Jewels.
                    Your order has been placed successfully and is now being prepared.
                </p>

            </td>
        </tr>

        <!-- ORDER META -->
        <tr>
            <td class="px-mobile" style="padding:0 40px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#FAF6EC;border:1px solid #E9E1CD;border-radius:14px;">
                <tr>

                    <td class="stack" width="50%" style="padding:20px 24px;border-right:1px solid #E9E1CD;">
                        <p style="margin:0 0 4px;font-family:Georgia,serif;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#9C7A38;">Order ID</p>
                        <p style="margin:0;font-size:15px;color:#17140F;font-weight:bold;">{{ $order->order_id }}</p>
                    </td>

                    <td class="stack" width="50%" style="padding:20px 24px;">
                        <p style="margin:0 0 4px;font-family:Georgia,serif;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#9C7A38;">Payment Method</p>
                        <p style="margin:0;font-size:15px;color:#17140F;font-weight:bold;">{{ $order->payment_method }}</p>
                    </td>

                </tr>
                </table>

            </td>
        </tr>

        @if($cart && $cart->items && $cart->items->count())

        <!-- ITEMS -->
        <tr>
            <td class="px-mobile" style="padding:30px 40px 6px;">
                <p style="margin:0 0 4px;font-family:Georgia,serif;font-size:10px;letter-spacing:2px;text-transform:uppercase;color:#9C7A38;">
                    {{ $cart->items->count() }} {{ Str::plural('Item', $cart->items->count()) }} In Your Order
                </p>
            </td>
        </tr>

        <tr>
            <td class="px-mobile" style="padding:6px 40px 0;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">

                    @foreach($cart->items as $item)

                    <tr>
                        <td style="padding:16px 0;border-bottom:1px solid #EDE7D6;">

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>

                                <td class="item-thumb" width="72" valign="top" style="width:72px;">
                                    <img src="{{ url('storage/'.$item->product_image) }}"
                                         width="64"
                                         height="64"
                                         alt="{{ $item->product_name }}"
                                         style="width:64px;height:64px;border-radius:12px;object-fit:cover;border:1px solid #E9E1CD;">
                                </td>

                                <td valign="middle" style="padding-left:16px;">
                                    <p style="margin:0 0 4px;font-size:15px;color:#17140F;font-weight:bold;">
                                        {{ $item->product_name }}
                                    </p>
                                    <p style="margin:0;font-size:13px;color:#6E6555;">
                                        Qty: {{ $item->qty }}
                                    </p>
                                </td>

                                <td align="right" valign="middle" style="white-space:nowrap;">
                                    <p style="margin:0;font-size:15px;color:#17140F;font-weight:bold;">
                                        &#8377;{{ number_format($item->total_price,2) }}
                                    </p>
                                </td>

                            </tr>
                            </table>

                        </td>
                    </tr>

                    @endforeach

                </table>

            </td>
        </tr>

        <!-- TOTAL -->
        <tr>
            <td class="px-mobile" style="padding:14px 40px 8px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#17140F;border-radius:14px;">
                <tr>
                    <td style="padding:20px 26px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                        <tr>
                            <td style="font-family:Georgia,serif;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#C6A15B;">
                                Order Total
                            </td>
                            <td align="right" style="font-family:Georgia,'Times New Roman',serif;font-size:26px;color:#E9D9A8;font-weight:bold;">
                                &#8377;{{ number_format($cart->total_amount ?? $cart->items->sum('total_price'),2) }}
                            </td>
                        </tr>
                        </table>
                    </td>
                </tr>
                </table>

            </td>
        </tr>

        @endif

        <!-- CTA -->
        <tr>
            <td align="center" style="padding:34px 40px 8px;">

                <table role="presentation" cellpadding="0" cellspacing="0">
                <tr>
                    <td align="center" style="border-radius:10px;background:#C6A15B;">
                        <a href="{{ url('/') }}"
                           target="_blank"
                           style="display:inline-block;padding:15px 38px;font-family:Georgia,serif;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:#17140F;text-decoration:none;font-weight:bold;">
                            Continue Shopping
                        </a>
                    </td>
                </tr>
                </table>

            </td>
        </tr>

        <!-- TRUST STRIP -->
        <tr>
            <td class="px-mobile" style="padding:30px 40px 10px;">

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #EDE7D6;padding-top:22px;">
                <tr>

                    <td align="center" class="stack" width="33.3%" style="padding:14px 6px;">
                        <p style="margin:0;font-size:12px;color:#6E6555;">&#128142; Certified Jewellery</p>
                    </td>

                    <td align="center" class="stack" width="33.3%" style="padding:14px 6px;border-left:1px solid #EDE7D6;border-right:1px solid #EDE7D6;">
                        <p style="margin:0;font-size:12px;color:#6E6555;">&#128230; Secure Packaging</p>
                    </td>

                    <td align="center" class="stack" width="33.3%" style="padding:14px 6px;">
                        <p style="margin:0;font-size:12px;color:#6E6555;">&#128260; 7-Day Easy Return</p>
                    </td>

                </tr>
                </table>

            </td>
        </tr>

        <!-- FOOTER -->
        <tr>
            <td align="center" style="background:#FAF6EC;padding:26px 30px;">
                <p style="margin:0 0 6px;font-size:13px;color:#6E6555;">
                    Questions about your order? Just reply to this email.
                </p>
                <p style="margin:0;font-size:12px;color:#B9AE93;">
                    &copy; {{ date('Y') }} Glowia Jewels. All Rights Reserved.
                </p>
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>