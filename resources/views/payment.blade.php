<div style="text-align: center; font-family: Arial, sans-serif; padding: 50px;">
    <h1 style="color: green;">Payment Page</h1>
    <p>Your order is almost complete!</p>
    
    <img src="{{ asset('icones/payment.jpg') }}" alt="Payment" style="width: 150px; margin: 20px;">

    <div style="margin-top: 40px;">
        <p style="font-size: 18px;">Select a payment method:</p>
        <button style="margin: 10px;">💳 Credit Card</button>
        <button style="margin: 10px;">💵 Cash on Delivery</button>
        <button style="margin: 10px;">📱 Mobile Pay</button>
    </div>

    <br><br>
   

<a href="{{ route('invoice', $orderId) }}">
    <button style="padding: 12px 25px; background-color: #2c7be5; color: white; border: none; border-radius: 5px;">
        📄 Download order (PDF)
    </button>
</a>

    <a href="{{ route('products') }}">
        <button style="padding: 10px 20px;">Back to Home</button>
    </a>
</div>

