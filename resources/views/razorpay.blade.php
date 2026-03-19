
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
var options = {
    "key": "{{ env('RAZORPAY_KEY') }}",
    "amount": "{{ $order['amount'] }}",
    "currency": "INR",
    "name": "My App",
    "description": "Payment ID {{ $payment->id }}",
    "order_id": "{{ $order['id'] }}",

    "handler": function (response){
        window.location.href = "/razorpay-success/{{ $payment->id }}";
    }
};

var rzp = new Razorpay(options);

window.onload = function(){
    rzp.open();
}
</script>