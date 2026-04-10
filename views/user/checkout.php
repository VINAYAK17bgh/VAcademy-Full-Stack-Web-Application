<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <h1 class="h4 mb-3">Checkout</h1>
  <p class="text-muted small mb-4">Confirm your order and complete payment securely with Razorpay.</p>

  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
          <h2 class="h6 mb-3">Order summary</h2>
          <div class="table-responsive mb-3">
            <table class="table align-middle mb-0">
              <thead>
                <tr>
                  <th scope="col">Course</th>
                  <th scope="col" class="text-end">Price</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($cart as $item): ?>
                  <tr>
                    <td>
                      <div class="fw-semibold small mb-1"><?= htmlspecialchars($item['title']); ?></div>
                    </td>
                    <td class="text-end">₹<?= number_format((float)$item['price'], 2); ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Total</span>
            <span class="fw-bold">₹<?= number_format((float)$total, 2); ?></span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h2 class="h6 mb-3">Payment</h2>
          <p class="small text-muted mb-3">You will be redirected to Razorpay's secure payment window.</p>

          <button id="rzp-button" class="btn btn-primary w-100 mb-3">Pay with Razorpay</button>

          <p class="text-muted small mb-0">
            By completing this payment, you agree to our terms and conditions. Your purchase will be automatically added to your account.
          </p>
        </div>
      </div>
    </div>
  </div>

  <form id="rzp-payment-form" method="post" action="<?= BASE_URL; ?>/?page=payment_callback" class="d-none">
    <input type="hidden" name="order_id" value="<?= (int)$order['id']; ?>">
    <input type="hidden" name="order_number" value="<?= htmlspecialchars($order['order_number']); ?>">
    <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
    <input type="hidden" name="razorpay_order_id" id="razorpay_order_id" value="<?= htmlspecialchars($razorpayOrder['id']); ?>">
    <input type="hidden" name="razorpay_signature" id="razorpay_signature">
  </form>
</main>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
  (function () {
    var options = {
      key: "<?= htmlspecialchars(RAZORPAY_KEY_ID); ?>",
      amount: <?= (int)$amountPaise; ?>,
      currency: "<?= htmlspecialchars(RAZORPAY_CURRENCY); ?>",
      name: "<?= htmlspecialchars(RAZORPAY_DISPLAY_NAME); ?>",
      description: "Course purchase #<?= htmlspecialchars($order['order_number']); ?>",
      order_id: "<?= htmlspecialchars($razorpayOrder['id']); ?>",
      prefill: {
        name: "<?= htmlspecialchars($user['name'] ?? ''); ?>",
        email: "<?= htmlspecialchars($user['email'] ?? ''); ?>"
      },
      theme: {
        color: "#4f46e5"
      },
      handler: function (response) {
        var form = document.getElementById('rzp-payment-form');
        document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
        document.getElementById('razorpay_signature').value = response.razorpay_signature;
        form.submit();
      }
    };

    var rzp = new Razorpay(options);
    var button = document.getElementById('rzp-button');
    if (button) {
      button.addEventListener('click', function (e) {
        e.preventDefault();
        rzp.open();
      });
    }
  }());
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
