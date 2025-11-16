<?php
require 'includes/db.php';
include 'includes/header.php';
?>

<h2 class="text-center mb-4">Our Menu</h2>

<!-- Search bar -->
<div class="row mb-4">
  <div class="col-md-8 mx-auto">
    <form method="GET" class="d-flex">
      <input type="text" name="search" class="form-control me-2" placeholder="Search for a dish..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
      <button type="submit" class="btn btn-primary">Search</button>
    </form>
  </div>
</div>

<div class="row">
<?php
// Search filter
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query = "SELECT * FROM menu";
if ($search !== '') {
    $safe = mysqli_real_escape_string($conn, $search);
    $query .= " WHERE dish_name LIKE '%$safe%' OR description LIKE '%$safe%'";
}

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
        <div class="col-md-3 mb-4">
          <div class="card h-100 shadow-sm">
            <img src="<?php echo $row['image_path']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['dish_name']); ?>">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?php echo htmlspecialchars($row['dish_name']); ?></h5>
              <p class="card-text small text-muted"><?php echo htmlspecialchars($row['description']); ?></p>
              <div class="mt-auto d-flex justify-content-between align-items-center">
                <strong>₹<?php echo number_format($row['price'], 2); ?></strong>
                <a href="order.php?dish_id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Order Now</a>
              </div>
            </div>
          </div>
        </div>
<?php
    }
} else {
    echo "<p class='text-center text-muted'>No dishes found!</p>";
}
?>
</div>

<?php include 'includes/footer.php'; ?>
