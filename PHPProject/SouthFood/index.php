<?php
require 'includes/db.php';
include 'includes/header.php';
?>

<div class="hero mb-4">
  <div class="row align-items-center">
    <div class="col-md-6">
      <h1 class="display-5">Authentic Taste of South India</h1>
      <p class="lead">Freshly made idlis, dosas, vadas and more — served with love and spice.</p>
      <a href="menu.php" class="btn btn-primary btn-lg">Explore Menu</a>
      <a href="order.php" class="btn btn-outline-success btn-lg ms-2">Order Now</a>
    </div>
    <div class="col-md-6 text-center">
      <img src="assets/img/dosa.jpg" class="img-fluid rounded" alt="Dosa" style="max-height:300px;">
    </div>
  </div>
</div>

<!-- Some featured items (fetch a few from DB) -->
<div class="row">
<?php
$sql = "SELECT * FROM menu LIMIT 4";
$res = mysqli_query($conn, $sql);
while ($row = mysqli_fetch_assoc($res)) {
?>
  <div class="col-md-3 mb-4">
    <div class="card h-100 shadow-sm">
      <img src="<?php echo $row['image_path']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['dish_name']); ?>">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"><?php echo htmlspecialchars($row['dish_name']); ?></h5>
        <p class="card-text small"><?php echo htmlspecialchars($row['description']); ?></p>
        <div class="mt-auto d-flex justify-content-between align-items-center">
          <strong>₹<?php echo number_format($row['price'],2); ?></strong>
          <a href="order.php?dish_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-success">Order</a>
        </div>
      </div>
    </div>
  </div>
<?php } ?>
</div>

<?php include 'includes/footer.php'; ?>
