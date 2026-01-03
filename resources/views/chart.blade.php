<!DOCTYPE html>
<html>
<head>
    <title>Your Order Summary</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5f8fa;
            display: flex;
            justify-content: center;
            padding: 40px;
        }

        .container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 600px;
        }

        h2 {
            color: #3f4a8a; /* 🟣 Your requested color */
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th, td {
            border: 1px solid #dfe6e9;
            padding: 14px;
            font-size: 16px;
        }

        th {
            background-color: #ecf0f1;
            color: #3f4a8a;
        }

        .button-row {
            margin-top: 15px;
        }

        .button-row form {
            display: inline-block;
            margin: 0 10px;
        }

        button {
            background-color: #3f4a8a; /* 🟣 Your requested color */
            color: white;
            padding: 10px 20px;
            font-size: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #2d3666; /* darker version */
        }

        .back-btn {
            margin-top: 25px;
        }

        .back-btn a button {
            background-color: #888;
        }

        .back-btn a button:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        @if (empty($cart))
            <h2>Your cart is empty.</h2>
        @else
            <h2>Your Order Summary</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product ID</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($cart as $c)
                        <tr>
                            <td>{{ $c[0] }}</td>
                            <td>{{ $c[1] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="button-row">
                {{-- <form action="{{ route('order') }}" method="POST"> --}}
                    @csrf
                    <button type="submit">Clear cart</button>
                </form>

                <form action="{{ route('order') }}" method="POST">
                @csrf
                <button type="submit">Confirm Order</button>
                </form>

            </div>

            <div class="back-btn">
                <a href="{{ route('products') }}">
                    <button type="button">Back</button>
                </a>
            </div>
        @endif
    </div>
</body>
</html>
