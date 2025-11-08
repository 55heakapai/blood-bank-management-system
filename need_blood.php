<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Need Blood</title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

  <style>
    /* ✅ Keeps footer below content */
    html,
    body {
      height: 100%;
    }

    #page-container {
      position: relative;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    #content-wrap {
      flex: 1 0 auto;
      padding-bottom: 80px;
    }

    footer {
      flex-shrink: 0;
      position: relative;
      bottom: 0;
      width: 100%;
      height: auto;
    }
  </style>
</head>

<body>
  <?php
  $active = 'need';
  include('head.php');
  include('conn.php'); // Oracle connection
  ?>

  <div id="page-container">
    <div id="content-wrap" class="container" style="margin-top:50px;">
      <div class="row">
        <div class="col-lg-6">
          <h1 class="mt-4 mb-3">Need Blood</h1>
        </div>
      </div>

      <!-- Form Section -->
      <form name="needblood" action="" method="post">
        <div class="row">
          <!-- Blood Group -->
          <div class="col-lg-4 mb-4">
            <div class="font-italic">Blood Group<span style="color:red">*</span></div>
            <div>
              <!-- Blood Group Dropdown -->
<select name="blood" class="form-control" required>
  <option value="" selected disabled>Select</option>
  <?php
  $sql = "SELECT BLOOD_ID, BLOOD_GROUP FROM BLOOD";
  $stmt = oci_parse($conn, $sql);
  oci_execute($stmt);
  while ($row = oci_fetch_assoc($stmt)) {
    echo '<option value="' . htmlspecialchars($row['BLOOD_GROUP']) . '">' . htmlspecialchars($row['BLOOD_GROUP']) . '</option>';
  }
  ?>
</select>

              </select>
            </div>
          </div>

          <!-- Reason -->
          <div class="col-lg-4 mb-4">
            <div class="font-italic">Reason, why do you need blood?<span style="color:red">*</span></div>
            <div><textarea class="form-control" name="address" required></textarea></div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 mb-4">
            <div>
              <input type="submit" name="search" class="btn btn-primary" value="Search" style="cursor:pointer">
            </div>
          </div>
        </div>
      </form>

      <!-- Search Results -->
      <div class="row">
      <?php
if (isset($_POST['search'])) {
  $bg = $_POST['blood'];
  $address = $_POST['address'];

  $sql = "SELECT 
          d.DONOR_NAME AS DONORNAME,
          d.DONOR_NUMBER AS DONORNUMBER,
          d.DONOR_GENDER AS DONORGENDER,
          d.DONOR_AGE AS DONORAGE,
          d.DONOR_ADDRESS AS DONORADDRESS,
          b.BLOOD_GROUP AS BLOODGROUP
        FROM DONOR_DETAILS d
        INNER JOIN BLOOD b ON TRIM(d.DONOR_BLOOD) = TRIM(b.BLOOD_ID)
        WHERE TRIM(b.BLOOD_GROUP) = TRIM(:bg)
        ORDER BY d.DONOR_NAME";


  $stmt = oci_parse($conn, $sql);
  oci_bind_by_name($stmt, ":bg", $bg);
  $exec = oci_execute($stmt);

  if (!$exec) {
    $e = oci_error($stmt);
    echo "<div class='alert alert-danger'>SQL Error: " . htmlspecialchars($e['message']) . "</div>";
  }

  $count = 0;

  while ($row = oci_fetch_assoc($stmt)) {
    $count++;
    echo '
      <div class="col-lg-4 col-sm-6 portfolio-item mb-4">
        <div class="card shadow-sm" style="width:300px;">
          <img class="card-img-top" src="image/blood_drop_logo.jpg" alt="Blood Donor" style="width:100%;height:300px;">
          <div class="card-body">
            <h3 class="card-title">' . htmlspecialchars($row['DONORNAME']) . '</h3>
            <p class="card-text">
              <b>Blood Group:</b> ' . htmlspecialchars($row['BLOODGROUP']) . '<br>
              <b>Mobile No.:</b> ' . htmlspecialchars($row['DONORNUMBER']) . '<br>
              <b>Gender:</b> ' . htmlspecialchars($row['DONORGENDER']) . '<br>
              <b>Age:</b> ' . htmlspecialchars($row['DONORAGE']) . '<br>
              <b>Address:</b> ' . htmlspecialchars($row['DONORADDRESS']) . '
            </p>
          </div>
        </div>
      </div>';
  }

  if ($count == 0) {
    echo '<div class="alert alert-danger col-12">No Donor Found For your selected blood group.</div>';
  }

  echo '<div class="col-12 mt-4">
          <div class="alert alert-info">
            <b>Reason provided:</b> ' . htmlspecialchars($address) . '
          </div>
        </div>';
}

?>


      </div>
    </div>

    <!-- Footer Always Below -->
    <?php include 'footer.php'; ?>
  </div>

</body>

</html>
