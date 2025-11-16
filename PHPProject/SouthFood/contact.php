<?php
require 'includes/db.php';
include 'includes/header.php';

// Handle form submission
if (isset($_POST['send_message'])) {
    // Sanitize input
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert into database
    $sql = "INSERT INTO contact_messages (name, email, subject, message)
            VALUES ('$name', '$email', '$subject', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('✅ Message sent successfully! Thank you.');</script>";
    } else {
        echo "<script>alert('❌ Something went wrong: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<div class="container mt-5">
  <h2 class="text-center mb-4">📩 Contact Us</h2>
  <p class="text-center text-muted mb-4">We’d love to hear from you! Fill out the form below to send your message.</p>

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm p-4">
        <form method="POST" action="">
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" placeholder="Subject" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" rows="4" class="form-control" placeholder="Write your message here..." required></textarea>
          </div>

          <button type="submit" name="send_message" class="btn btn-primary w-100">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
