<?php
session_start();
require '../vendor/autoload.php';

use Razorpay\Api\Api;

header('Content-Type: application/json');

$keyId     = "rzp_test_SqkeuTlieNzCKB";
$keySecret = "mohjRHVE837512cfW018z2JR";

$input  = json_decode(file_get_contents('php://input'), true);
$amount = $input['amount'];

$api   = new Api($keyId, $keySecret);
$order = $api->order->create([
    'amount'   => $amount * 100,
    'currency' => 'INR',
    'receipt'  => 'receipt_' . time(),
]);

echo json_encode($order->toArray());
?>