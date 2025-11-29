<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $receipt->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 13px;
            margin: 40px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header img {
            width: 80px;
            height: auto;
            margin-bottom: 10px;
        }

        .company-name {
            font-size: 18px;
            font-weight: bold;
        }

        .company-info {
            font-size: 12px;
            line-height: 1.4;
            color: #555;
        }

        .divider {
            border-top: 2px solid #444;
            margin: 20px 0;
        }

        .details {
            width: 100%;
            margin-bottom: 20px;
        }

        .details td {
            padding: 3px 0;
            vertical-align: top;
        }

        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .items th {
            background: #f4f4f4;
            text-align: left;
            padding: 8px;
            border: 1px solid #ccc;
        }

        .items td {
            padding: 8px;
            border: 1px solid #ccc;
        }

        /* *** THIS IS THE RULE THAT ENSURES RIGHT ALIGNMENT ***
        nth-child(2) is Qty, nth-child(3) is Price, nth-child(4) is Total
        */
        .items td:nth-child(2),
        .items td:nth-child(3),
        .items td:nth-child(4) {
            text-align: right;
        }

        .summary {
            width: 300px;
            margin-top: 15px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .summary td {
            padding: 6px 8px;
            border: 1px solid #ccc;
        }

        .summary td:first-child {
            text-align: left;
        }

        .summary td:last-child {
            text-align: right;
        }

        .summary .total {
            background: #f4f4f4;
            font-weight: bold;
        }

        /* Style for the official receipt message, positioned below the summary table */
        .receipt-footer-message {
            position: fixed;
            /* Use fixed for PDF footer effect */
            bottom: 30px;
            /* Position 30px from the bottom margin */
            left: 0;
            right: 0;
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            color: #444;
        }

        .thankyou-footer-message {
            position: fixed;
            bottom: 60px;
            text-align: center;
            font-size: 13px;
        }

        .footer {
            text-align: center;
            font-size: 11px;
            color: #777;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="{{ public_path() . '/images/logo.png' }}" alt="Logo">
        <div class="company-name">BuildSync</div>
        <div class="company-info">
            123 Main St, City<br>
            buildsync@gmail.com<br>
            +63 9387 423 103
        </div>

    </div>
    <div class="divider"></div>

    <table class="details" width="100%">
        <tr>
            <td><strong>Receipt #:</strong> {{ $receipt->id }}</td>
            <td align="right"><strong>Date:</strong> {{ $receipt->ordered_date }}</td>
        </tr>
        <tr>
            <td><strong>Payment:</strong>
                {{ isset($receipt->payment_method) ? ucfirst($receipt->payment_method) : 'Cash' }}
            </td>
            <td align="right">
                <strong>Customer:</strong>
                {{ isset($receipt->user) ? $receipt->user->first_name . ' ' . $receipt->user->last_name : '' }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th width="30%">Item</th>
                <th width="30%">Description</th>
                <th width="10%">Unit</th>
                <th width="15%">Qty</th>
                <th width="20%">Price</th>
                <th width="25%">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($receipt->items as $item)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->item_description }}</td>
                    <td>{{ $item->unit }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tbody>
            <tr>
                <td>Subtotal</td>
                <td>{{ number_format($receipt->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td>Tax</td>
                <td>0.00</td>
            </tr>
            <tr>
                <td>Shipping</td>
                <td>50.00</td>
            </tr>
            <tr class="total">
                <td><strong>TOTAL</strong></td>
                <td><strong>{{ number_format($receipt->total_amount + 50, 2) }}</strong></td>
            </tr>


        </tbody>
    </table>
    <div class="thankyou-footer-message">
        Thank you for your purchase!
    </div>

    <div class="receipt-footer-message">
        *** This serves as your official receipt ***
    </div>



</body>

</html>
