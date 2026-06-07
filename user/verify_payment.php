<?php
$keySecret = "mohjRHVE837512cfW018z2JR";

$order_id   = $_POST['razorpay_order_id'];
$payment_id = $_POST['razorpay_payment_id'];
$signature  = $_POST['razorpay_signature'];

$expectedSig = hash_hmac('sha256', $order_id . '|' . $payment_id, $keySecret);

if ($expectedSig === $signature) {
    echo 'success';
} else {
    echo 'failed';
}
?>