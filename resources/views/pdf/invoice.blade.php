<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; }
        h1 { text-align: center; }
    </style>
</head>
<body>

<h1>Invoice</h1>

<p><strong>Order ID:</strong> {{ $order->id }}</p>
<p><strong>Date:</strong> {{ $order->date }}</p>

<table>
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Total</th>
    </tr>

    @foreach($lines as $line)
        <tr>
            <td>{{ $line->product_id }}</td>
            <td>{{ $line->price }} MAD</td>
            <td>{{ $line->qt }}</td>
            <td>{{ $line->price * $line->qt }} MAD</td>
        </tr>
    @endforeach
</table>

</body>
</html>
