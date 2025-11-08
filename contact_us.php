<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <title>Contact Us</title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>
<?php 
$active = 'contact';
include 'head.php'; 
include 'conn.php'; // Oracle DB connection
?>

<div id="page-container" style="margin-top:50px; position: relative;min-height: 84vh;">
  <div class="container">
    <div id="content-wrap" style="padding-bottom:50px;">
      <h1 class="mt-4 mb-3">Contact</h1>
      <div class="row">

        <!-- Left: Contact Form -->
        <div class="col-lg-8 mb-4">
          <h3>Send us a Message</h3>

          <?php
  if (isset($_POST['send'])) {
    $full_name = $_POST['full_name'] ?? '';
    $phone     = $_POST['phone'] ?? '';
    $email     = $_POST['email'] ?? '';
    $message   = $_POST['message'] ?? '';

    if (!empty($full_name) && !empty($phone) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO CONTACT_MESSAGES (FULL_NAME, PHONE, EMAIL, MESSAGE) 
                VALUES (:full_name, :phone, :email, :message)";
        $stmt = oci_parse($conn, $sql);
        oci_bind_by_name($stmt, ":full_name", $full_name);
        oci_bind_by_name($stmt, ":phone", $phone);
        oci_bind_by_name($stmt, ":email", $email);
        oci_bind_by_name($stmt, ":message", $message);

        if (oci_execute($stmt)) {
            echo "<div class='alert alert-success'>✅ Message sent successfully!</div>";
        } else {
            $e = oci_error($stmt);
            echo "<div class='alert alert-danger'>❌ Error sending message: ".$e['message']."</div>";
        }
    }
}


          ?>

<form method="post" action="">
  <div class="form-group">
    <label>Full Name:</label>
    <input type="text" class="form-control" name="full_name" required>
  </div>

  <div class="form-group">
    <label>Phone Number:</label>
    <input type="tel" class="form-control" name="phone" required>
  </div>

  <div class="form-group">
    <label>Email Address:</label>
    <input type="email" class="form-control" name="email" required>
  </div>

  <div class="form-group">
    <label>Message:</label>
    <textarea class="form-control" name="message" required></textarea>
  </div>

  <button type="submit" name="send" class="btn btn-primary">Send Message</button>
</form>


        </div>

        <!-- Right: Contact Details -->
        <div class="col-lg-4 mb-4">
          <h2>Contact Details</h2>

          <?php
          $sql_info = "SELECT * FROM CONTACT_INFO";
          $stmt_info = oci_parse($conn, $sql_info);
          oci_execute($stmt_info);

          $found = false;
          while ($row = oci_fetch_assoc($stmt_info)) {
            $found = true;
            echo '
              <div class="mt-3">
                <p><h4>Address:</h4> ' . htmlspecialchars($row['CONTACT_ADDRESS']) . '</p>
                <p><h4>Contact Number:</h4> ' . htmlspecialchars($row['CONTACT_PHONE']) . '</p>
                <p><h4>Email:</h4> <a href="mailto:' . htmlspecialchars($row['CONTACT_MAIL']) . '">' . htmlspecialchars($row['CONTACT_MAIL']) . '</a></p>
              </div>
            ';
          }

          if (!$found) {
            echo '<div class="alert alert-warning">No contact information available.</div>';
          }
          ?>
        </div>
      </div>
    </div>
  </div>

  <?php include 'footer.php'; ?>
</div>
</body>
</html>
