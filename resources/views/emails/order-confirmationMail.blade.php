<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Order Confirmation</title>

</head>

<body style="
    margin:0;
    padding:0;
    background-color:#f4f4f4;
    font-family:Arial, Helvetica, sans-serif;
">

    <table width="100%" cellpadding="0" cellspacing="0">

        <tr>

            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0"
                       style="
                       background:#ffffff;
                       margin-top:30px;
                       border-radius:10px;
                       overflow:hidden;
                       box-shadow:0 0 10px rgba(0,0,0,0.1);
                       ">

                    <!-- Header -->
                    <tr>

                        <td style="
                            background:#0d6efd;
                            color:white;
                            padding:25px;
                            text-align:center;
                        ">

                            <h1 style="margin:0;">
                                MyShop
                            </h1>

                            <p style="margin-top:10px;">
                                Order Confirmation
                            </p>

                        </td>

                    </tr>

                    <!-- Body -->
                    <tr>

                        <td style="padding:30px;">

                            <h2 style="color:#333;">

                                Hello {{ $order->name }},

                            </h2>

                            <p style="
                                color:#555;
                                line-height:1.8;
                            ">

                                Thank you for shopping with us.

                                Your order has been placed successfully.

                            </p>

                            <table width="100%"
                                   cellpadding="10"
                                   cellspacing="0"
                                   style="
                                   border-collapse:collapse;
                                   margin-top:20px;
                                   ">

                                <tr style="background:#f8f9fa;">

                                    <td>
                                        <strong>Order Number</strong>
                                    </td>

                                    <td>
                                        {{ $order->order_number }}
                                    </td>

                                </tr>

                                <tr>

                                    <td>
                                        <strong>Total Amount</strong>
                                    </td>

                                    <td>
                                        ₹{{ $order->total_amount }}
                                    </td>

                                </tr>

                                <tr style="background:#f8f9fa;">

                                    <td>
                                        <strong>Payment Method</strong>
                                    </td>

                                    <td>
                                        {{ $order->payment_method }}
                                    </td>

                                </tr>

                                <tr>

                                    <td>
                                        <strong>Payment Status</strong>
                                    </td>

                                    <td>
                                        {{ $order->payment_status }}
                                    </td>

                                </tr>

                                <tr style="background:#f8f9fa;">

                                    <td>
                                        <strong>Order Status</strong>
                                    </td>

                                    <td>
                                        {{ $order->status }}
                                    </td>

                                </tr>

                            </table>

                            <!-- Shipping Address -->
                            <div style="margin-top:30px;">

                                <h3 style="color:#333;">

                                    Shipping Address

                                </h3>

                                <p style="
                                    color:#555;
                                    line-height:1.7;
                                ">

                                    {{ $order->address }} <br>

                                    {{ $order->city }},
                                    {{ $order->state }} -
                                    {{ $order->pincode }}

                                </p>

                            </div>

                            <!-- Order Items -->
                            <div style="margin-top:30px;">

                                <h3 style="color:#333;">

                                    Ordered Items

                                </h3>

                                <table width="100%"
                                       cellpadding="10"
                                       cellspacing="0"
                                       border="1"
                                       style="
                                       border-collapse:collapse;
                                       border-color:#ddd;
                                       ">

                                    <thead style="background:#0d6efd; color:white;">

                                        <tr>

                                            <th align="left">
                                                Product
                                            </th>

                                            <th align="center">
                                                Qty
                                            </th>

                                            <th align="right">
                                                Price
                                            </th>

                                            <th align="right">
                                                Subtotal
                                            </th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                        @foreach($order->items as $item)

                                        <tr>

                                            <td>
                                                {{ $item->product->name }}
                                            </td>

                                            <td align="center">
                                                {{ $item->quantity }}
                                            </td>

                                            <td align="right">
                                                ₹{{ $item->price }}
                                            </td>

                                            <td align="right">
                                                ₹{{ $item->subtotal }}
                                            </td>

                                        </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                            <!-- Footer Message -->
                            <div style="
                                margin-top:40px;
                                text-align:center;
                            ">

                                <p style="
                                    color:#777;
                                    line-height:1.8;
                                ">

                                    We will notify you once your order is shipped.

                                </p>

                                <p style="
                                    color:#777;
                                ">

                                    Thank you for choosing
                                    <strong>MyShop</strong>

                                </p>

                            </div>

                        </td>

                    </tr>

                    <!-- Footer -->
                    <tr>

                        <td style="
                            background:#f8f9fa;
                            padding:20px;
                            text-align:center;
                            color:#777;
                            font-size:14px;
                        ">

                            © {{ date('Y') }} MyShop.
                            All Rights Reserved.

                        </td>

                    </tr>

                </table>

            </td>

        </tr>

    </table>

</body>

</html>

