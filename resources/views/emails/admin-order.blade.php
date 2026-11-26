

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Order</title>
</head>
<body style="margin:0;padding:0;background:#f6f6f6;font-family:Arial,sans-serif;">

<table width="100%"
       cellpadding="0"
       cellspacing="0"
       style="background:#f6f6f6;padding:30px 0;">

    <tr>

        <td align="center">

            <table width="650"
                   cellpadding="0"
                   cellspacing="0"
                   style="background:#ffffff;
                          border-radius:14px;
                          overflow:hidden;">

                <tr>

                    <td style="background:#111111;
                               padding:25px;
                               text-align:center;">

                        <h1 style="color:#ffffff;
                                   margin:0;
                                   font-size:30px;">

                            New Order Received

                        </h1>

                    </td>

                </tr>

                <tr>

                    <td style="padding:35px;">

                        <p>

                            <strong>Order ID:</strong>

                            {{ $order->order_id }}

                        </p>

                        <p>

                            <strong>Customer:</strong>

                            {{ $order->first_name }}

                        </p>

                        <p>

                            <strong>Phone:</strong>

                            {{ $order->phone }}

                        </p>

                        <p>

                            <strong>Email:</strong>

                            {{ $order->email }}

                        </p>

                        <p>

                            <strong>Payment:</strong>

                            {{ $order->payment_method }}

                        </p>

                        @if($cart && $cart->items)

                        <table width="100%"
                               cellpadding="10"
                               cellspacing="0"
                               style="border-collapse:collapse;
                                      margin-top:20px;">

                            <tr style="background:#111;color:#fff;">

                                <th align="left">
                                    Image
                                </th>

                                <th align="left">
                                    Product
                                </th>

                                <th align="center">
                                    Qty
                                </th>

                                <th align="right">
                                    Price
                                </th>

                            </tr>

                            @foreach($cart->items as $item)

                            <tr>

                                <td style="border-bottom:1px solid #eee;">

                                    <img src="{{ url('storage/'.$item->product_image) }}"
                                         width="70"
                                         style="border-radius:10px;">

                                </td>

                                <td style="border-bottom:1px solid #eee;">

                                    {{ $item->product_name }}

                                </td>

                                <td align="center"
                                    style="border-bottom:1px solid #eee;">

                                    {{ $item->qty }}

                                </td>

                                <td align="right"
                                    style="border-bottom:1px solid #eee;
                                           font-weight:bold;">

                                    ₹{{ number_format($item->total_price,2) }}

                                </td>

                            </tr>

                            @endforeach

                        </table>

                        @endif

                    </td>

                </tr>

            </table>

        </td>

    </tr>

</table>

</body>
</html>