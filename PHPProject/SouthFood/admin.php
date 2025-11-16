<?php
require 'includes/db.php';
include 'includes/header.php';

// ✅ Handle adding new dishes
if (isset($_POST['add_dish'])) {
    $dish_name = mysqli_real_escape_string($conn, $_POST['dish_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $image_path = mysqli_real_escape_string($conn, $_POST['image_path']);

    $insert = "INSERT INTO menu (dish_name, description, price,image_path ) 
               VALUES ('$dish_name', '$description', '$price', '$image_path')";
    mysqli_query($conn, $insert);
    echo "<script>alert('✅ Dish added successfully!');window.location='admin.php';</script>";
}

// ✅ Handle deleting a dish
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM menu WHERE id=$id");
    echo "<script>alert('❌ Dish deleted!');window.location='admin.php';</script>";
}

// 📨 Handle deleting contact messages
if (isset($_GET['delete_msg'])) {
    $msg_id = intval($_GET['delete_msg']);
    mysqli_query($conn, "DELETE FROM contact_messages WHERE id=$msg_id");
    echo "<script>alert('🗑️ Message deleted successfully!');window.location='admin.php';</script>";
}
?>

<div class="container mt-4">
  <h2 class="text-center mb-4 fw-bold text-success">Admin Dashboard 🍛</h2>

  <!-- ✅ Add Dish Form -->
  <div class="card mb-5 p-3 shadow-sm border-success">
    <h4 class="text-success">Add New Dish</h4>
    <form method="POST">
      <div class="row g-3">
        <div class="col-md-4">
          <input type="text" name="dish_name" class="form-control" placeholder="Dish Name" required>
        </div>
        <div class="col-md-4">
          <input type="text" name="description" class="form-control" placeholder="Description">
        </div>
        <div class="col-md-2">
          <input type="number" name="price" class="form-control" placeholder="Price" step="0.01" required>
        </div>
        <div class="col-md-2">
          <input type="text" name="image_path" class="form-control" placeholder="Image Path (assets/images/...)">
        </div>
      </div>
      <button type="submit" name="add_dish" class="btn btn-success mt-3">Add Dish</button>
    </form>
  </div>

  <!-- ✅ Dishes List -->
  <h4>All Menu Items</h4>
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Dish Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $res = mysqli_query($conn, "SELECT * FROM menu ORDER BY id DESC");
      while ($row = mysqli_fetch_assoc($res)) {
          echo "
          <tr>
            <td>{$row['id']}</td>
            <td>{$row['dish_name']}</td>
            <td>{$row['description']}</td>
            <td>₹{$row['price']}</td>
            <td><img src='{$row['image_path']}' width='80' height='60' style='object-fit:cover;'></td>
            <td><a href='admin.php?delete={$row['id']}' class='btn btn-danger btn-sm'>Delete</a></td>
          </tr>
          ";
      }
      ?>
    </tbody>
  </table>

  <!-- ✅ Orders Section -->
  <h4 class="mt-5">Customer Orders</h4>
  <table class="table table-striped table-bordered align-middle">
    <thead class="table-warning">
      <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Dish</th>
        <th>Quantity</th>
        <th>Address</th>
        <th>Total (₹)</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $orders = mysqli_query($conn, "SELECT o.*, m.dish_name 
                                     FROM orders o 
                                     JOIN menu m ON o.dish_id = m.id 
                                     ORDER BY o.id DESC");
      while ($o = mysqli_fetch_assoc($orders)) {
          echo "
          <tr>
            <td>{$o['id']}</td>
            <td>{$o['customer_name']}</td>
            <td>{$o['email']}</td>
            <td>{$o['phone']}</td>
            <td>{$o['dish_name']}</td>
            <td>{$o['quantity']}</td>
            <td>{$o['address']}</td>
            <td>₹" . number_format($o['total'], 2) . "</td>
          </tr>
          ";
      }
      ?>
    </tbody>
  </table>

  <!-- 📨 Contact Messages Section -->
  <h4 class="mt-5 text-primary">📨 Contact Messages</h4>
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-info">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Message</th>
        <th>Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $messages = mysqli_query($conn, "SELECT * FROM contact_messages ORDER BY id DESC");
      while ($msg = mysqli_fetch_assoc($messages)) {
          echo "
          <tr>
            <td>{$msg['id']}</td>
            <td>{$msg['name']}</td>
            <td>{$msg['email']}</td>
            <td>{$msg['subject']}</td>
            <td>{$msg['message']}</td>
            <td>{$msg['created_at']}</td>
            <td><a href='admin.php?delete_msg={$msg['id']}' class='btn btn-danger btn-sm'>Delete</a></td>
          </tr>
          ";
      }
      ?>
    </tbody>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
