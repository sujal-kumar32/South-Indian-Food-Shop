<?php
require 'includes/db.php';
include 'includes/header.php';

// Step 1: Fetch dish info if dish_id is provided
$dish_id = isset($_GET['dish_id']) ? intval($_GET['dish_id']) : 0;
$dish = null;

if ($dish_id > 0) {
    $query = "SELECT * FROM menu WHERE id = $dish_id";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $dish = mysqli_fetch_assoc($result);
    }
}

// Step 2: Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $dish_id = intval($_POST['dish_id']);
    $quantity = intval($_POST['quantity']);

    // Fetch dish price
    $dishQuery = mysqli_query($conn, "SELECT price FROM menu WHERE id=$dish_id");
    $dishData = mysqli_fetch_assoc($dishQuery);
    $price = $dishData['price'];
    $total = $price * $quantity;

    // Insert order into database
    $insert = "INSERT INTO orders (customer_name, email, phone, address, dish_id, quantity, total)
               VALUES ('$name', '$email', '$phone', '$address', $dish_id, $quantity, $total)";
    if (mysqli_query($conn, $insert)) {
        echo "<div class='alert alert-success text-center mt-3'>✅ Order placed successfully! Total: ₹" . number_format($total,2) . "</div>";
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>❌ Failed to place order. Please try again.</div>";
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-lg">
      <div class="card-body">
        <h4 class="card-title mb-3 text-center">Place Your Order</h4>

        <?php if ($dish): ?>
          <div class="mb-3 text-center">
            <img src="<?php echo $dish['image_path']; ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($dish['dish_name']); ?>" style="max-height:200px; object-fit:cover;">
            <h5 class="mt-2"><?php echo htmlspecialchars($dish['dish_name']); ?> — ₹<?php echo number_format($dish['price'], 2); ?></h5>
          </div>
        <?php else: ?>
          <div class="alert alert-warning">No dish selected! Please go back to <a href="menu.php">menu</a>.</div>
        <?php endif; ?>

        <form method="POST">
          <input type="hidden" name="dish_id" value="<?php echo $dish_id; ?>">

          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" pattern="[0-9]{10}" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="3" required></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Total Price (₹)</label>
            <input type="text" id="totalPrice" class="form-control" readonly value="<?php echo $dish ? $dish['price'] : 0; ?>">
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg">Confirm Order</button>
            <a href="menu.php" class="btn btn-outline-secondary btn-lg ms-2">Back to Menu</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// Auto-update total when quantity changes
const price = <?php echo $dish ? $dish['price'] : 0; ?>;
const qtyInput = document.getElementById('quantity');
const totalInput = document.getElementById('totalPrice');
if(qtyInput) {
  qtyInput.addEventListener('input', () => {
    const qty = parseInt(qtyInput.value) || 1;
    totalInput.value = (price * qty).toFixed(2);
  });
}
</script>

<?php include 'includes/footer.php'; ?>
