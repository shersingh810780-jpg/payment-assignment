<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
</head>
<body style="text-align:center; font-family:sans-serif;">

    <h1 style="color:green;">✅ Payment Successful</h1>

    <p>Amount Paid: <b>₹{{ $payment->amount }}</b></p>

    <a href="/dashboard">
        <button style="padding:10px 20px;">Go to Dashboard</button>
    </a>

</body>
</html>