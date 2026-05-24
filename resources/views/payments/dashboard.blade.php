<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Redirecting to Payment</title>
</head>
<body>
    <p>Redirecting to payment page...</p>

    <form id="arb-payment-form" method="post" action="{{ $actionUrl }}">
        <input type="hidden" name="PaymentID" value="{{ $paymentId }}">
        {{-- لو البوابة محتاجة حقول إضافية، نحطها هنا --}}
    </form>

    <script>
        document.getElementById('arb-payment-form').submit();
    </script>
</body>
</html>
