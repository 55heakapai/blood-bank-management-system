<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Donate Blood</title>
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>
<?php
$active = 'donate';
include('head.php');
?>

<div id="page-container" style="margin-top:50px; position: relative; min-height: 84vh;">
  <div class="container">
    <div id="content-wrap" style="padding-bottom:50px;">
      <div class="row">
        <div class="col-lg-6">
          <h1 class="mt-4 mb-3">Donate Blood</h1>
        </div>
      </div>

      <form name="donor" action="savedata.php" method="post">
        <div class="row">
          <div class="col-lg-4 mb-4">
            <div class="font-italic">Full Name<span style="color:red">*</span></div>
            <input type="text" name="fullname" class="form-control" required>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="font-italic">Mobile Number<span style="color:red">*</span></div>
            <input type="text" name="mobileno" class="form-control" required>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="font-italic">Email Id</div>
            <input type="email" name="emailid" class="form-control">
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 mb-4">
            <div class="font-italic">Age<span style="color:red">*</span></div>
            <input type="number" name="age" class="form-control" required>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="font-italic">Gender<span style="color:red">*</span></div>
            <select name="gender" class="form-control" required>
              <option value="">Select</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
            </select>
          </div>

          <div class="col-lg-4 mb-4">
            <div class="font-italic">Blood Group<span style="color:red">*</span></div>
            <select name="blood" class="form-control" required>
              <option value="" selected disabled>Select</option>
              <?php
              include 'conn.php';
              $sql = "SELECT blood_id, blood_group FROM blood";
              $stid = oci_parse($conn, $sql);
              oci_execute($stid);
              while ($row = oci_fetch_assoc($stid)) {
                echo '<option value="' . htmlspecialchars($row['BLOOD_ID'], ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($row['BLOOD_GROUP'], ENT_QUOTES, 'UTF-8') . '</option>';
              }
              oci_free_statement($stid);
              ?>
            </select>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-8 mb-4">
            <div class="font-italic">Address<span style="color:red">*</span></div>
            <textarea class="form-control" name="address" rows="3" required></textarea>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 mb-4">
            <input type="submit" name="submit" class="btn btn-primary" value="Submit" style="cursor:pointer;">
          </div>
        </div>
      </form>

    </div>
  </div>
  <?php include('footer.php'); ?>
</div>
</body>
</html>
