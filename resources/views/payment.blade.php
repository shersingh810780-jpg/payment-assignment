<!DOCTYPE html>
<html>
<head>
<title>Payment Form</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>

body{
background: linear-gradient(120deg,#4e73df,#1cc88a);
height:100vh;
display:flex;
align-items:center;
justify-content:center;
font-family:Arial;
}

.payment-box{
background:white;
padding:40px;
border-radius:10px;
width:400px;
box-shadow:0px 5px 20px rgba(0,0,0,0.2);
}

.payment-title{
text-align:center;
font-size:24px;
font-weight:bold;
margin-bottom:25px;
}

.btn-pay{
background:#4e73df;
color:white;
font-weight:bold;
}

.btn-pay:hover{
background:#2e59d9;
}

</style>

</head>
<body>
@if(session('error'))
<script>
    alert("{{ session('error') }}");
</script>
@endif

<div class="payment-box">

<div class="payment-title">
Make Payment
</div>

<form action="{{route('create.payment')}}" method="POST">
@csrf

<div class="mb-3">
<label class="form-label">Amount</label>
<input type="number" name="amount" class="form-control" placeholder="Enter amount" required>
</div>

<div class="mb-3">
<label class="form-label">Currency</label>
<select name="currency" class="form-control">
<option value="INR">INR</option>
<option value="USD">USD</option>
</select>
</div>

<div class="mb-3">
<label class="form-label">Select Payment Gateway</label>

<select name="gateway" class="form-control">

<option value="stripe">Stripe</option>
<option value="razorpay">Razorpay</option>

</select>

</div>

<button type="submit" name="submit" class="btn btn-pay w-100">
Pay Now
</button>



</form>

</div>

</body>
</html>