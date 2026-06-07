<?php
session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];
$source  = $_GET['source'] ?? 'cart';
$items   = [];
$total   = 0;

if ($source === 'buynow') {

    $food_id = $_SESSION['buy_now_food_id'];

    $stmt = $conn->prepare("SELECT * FROM foods WHERE id = ?");
    $stmt->execute([$food_id]);
    $food = $stmt->fetch(PDO::FETCH_ASSOC);

    $items = [[
        'food_name' => $food['food_name'],
        'price'     => $food['price'],
        'image'     => $food['image'],
        'quantity'  => 1,
        'food_id'=>$food_id
    ]];

    $total = $food['price'];

} else {

    $stmt = $conn->prepare("
        SELECT cart.*, cart.food_id, foods.food_name, foods.price, foods.image
        FROM cart
        JOIN foods ON cart.food_id = foods.id
        WHERE cart.user_id = ?
    ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row">

            <div class="col-md-7">
                <div class="card shadow border-0 p-4">
                    <h3 class="fw-bold mb-4">Order Summary</h3>

                    <?php foreach($items as $item): ?>
                    <div class="d-flex align-items-center mb-3 border-bottom pb-3">

                        <!-- Clickable Image -->
                        <img src="../restaurant/uploads/<?php echo explode(',', $item['image'])[0]; ?>" width="90"
                            height="90" style="object-fit:cover;border-radius:10px;cursor:pointer;" class="foodImgClick"
                            data-id="<?php echo $item['food_id'] ?? ''; ?>"
                            data-name="<?php echo $item['food_name']; ?>">

                        <div class="ms-3">
                            <h5 class="fw-bold"><?php echo $item['food_name']; ?></h5>

                            <?php if($source === 'buynow'): ?>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <button class="btn btn-outline-secondary btn-sm" id="minusBtn">-</button>
                                <input type="number" id="buyNowQty" value="1" min="1" class="form-control text-center"
                                    style="width:60px;">
                                <button class="btn btn-outline-secondary btn-sm" id="plusBtn">+</button>
                            </div>
                            <?php else: ?>
                            <p class="mb-1">Qty: <?php echo $item['quantity']; ?></p>
                            <?php endif; ?>

                            <p class="fw-bold text-success mb-0">
                                Price: ₹<?php echo $item['price'] * $item['quantity']; ?>
                            </p>
                        </div>

                    </div>
                    <?php endforeach; ?>

                   
                    <div class="modal fade" id="imgModal" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0">
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold" id="imgModalTitle"></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div id="imgGallery" class="row g-3"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php if($source === 'buynow'): ?>
                    <h4 class="fw-bold mt-4">
                        Grand Total: ₹<span id="buyNowTotal"><?php echo $total; ?></span>
                    </h4>
                    <?php else: ?>
                    <h4 class="fw-bold mt-4">
                        Grand Total: ₹<?php echo $total; ?>
                    </h4>
                    <?php endif; ?>

                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow border-0 p-4">
                    <h3 class="fw-bold mb-4">Delivery Details</h3>

                    <div id="msg"></div>

                    <form id="placeOrderForm">
                        <input type="hidden" name="source" value="<?php echo $source; ?>">
                        <input type="hidden" name="quantity" id="hiddenQty" value="1">
                        <div class="mb-3">
                            <label class="fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold">Delivery Address</label>
                            <textarea name="address" class="form-control" rows="4"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="fw-semibold">Payment Method</label>
                            <select name="payment_method" class="form-control">
                                <option value="COD">Cash On Delivery</option>
                                <option value="Razorpay">Razorpay</option>
                            </select>
                        </div>

                        <button type="button" id="placeOrderBtn" class="btn btn-success w-100 py-2 fw-bold">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="../assets/custom.js"></script>
    <script>
    var RAZORPAY_KEY = 'rzp_test_SqkeuTlieNzCKB';
    var TOTAL_AMOUNT = <?php echo $total; ?>;
    var source = '<?php echo $source; ?>';
    var unitPrice = <?php echo $total; ?>;

    if (source === 'buynow') {

        $('#plusBtn').on('click', function() {
            let qty = parseInt($('#buyNowQty').val());
            qty++;
            $('#buyNowQty').val(qty);
            $('#hiddenQty').val(qty);
            $('#buyNowTotal').text(unitPrice * qty);
            TOTAL_AMOUNT = unitPrice * qty;
        });

        $('#minusBtn').on('click', function() {
            let qty = parseInt($('#buyNowQty').val());
            if (qty > 1) {
                qty--;
                $('#buyNowQty').val(qty);
                $('#hiddenQty').val(qty);
                $('#buyNowTotal').text(unitPrice * qty);
                TOTAL_AMOUNT = unitPrice * qty;
            }
        });

        $('#buyNowQty').on('input', function() {
            let qty = parseInt($(this).val());
            if (qty < 1 || isNaN(qty)) {
                $(this).val(1);
                qty = 1;
            }
            $('#hiddenQty').val(qty);
            $('#buyNowTotal').text(unitPrice * qty);
            TOTAL_AMOUNT = unitPrice * qty;
        });
    }
    </script>
</body>

</html>