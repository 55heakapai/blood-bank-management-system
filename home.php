<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Blood Bank & Donor Management System</title>

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>
<div class="header">
  <?php
  $active = "home";
  include('head.php');
  ?>
</div>

<?php include 'ticker.php'; ?>
<?php include 'conn.php'; ?>

<?php
// ✅ Helper function to safely read Oracle CLOBs and sanitize text
function safeText($field) {
    if ($field instanceof OCI_Lob) {
        $data = $field->load(); // Load CLOB content
        $field->free();
    } else {
        $data = is_string($field) ? $field : '';
    }
    return nl2br(htmlspecialchars((string)$data, ENT_QUOTES, 'UTF-8'));
}
?>

<div id="page-container" style="margin-top:50px; position: relative; min-height: 84vh;">
  <div class="container">
    <div id="content-wrap" style="padding-bottom:75px;">

      <div id="demo" class="carousel slide" data-ride="carousel">
        <ul class="carousel-indicators">
          <li data-target="#demo" data-slide-to="0" class="active"></li>
          <li data-target="#demo" data-slide-to="1"></li>
        </ul>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="image/_107317099_blooddonor976.jpg" width="100%" height="500">
          </div>
          <div class="carousel-item">
            <img src="image/Blood-facts_10-illustration-graphics__canteen.png" width="100%" height="500">
          </div>
        </div>

        <a class="carousel-control-prev" href="#demo" data-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#demo" data-slide="next">
          <span class="carousel-control-next-icon"></span>
        </a>
      </div>

      <br>
      <h1 style="text-align:center;font-size:45px;">Welcome to BloodBank & Donor Management System</h1>
      <br>

      <div class="row">
        <!-- 🩸 The need for blood -->
        <div class="col-lg-4 mb-4">
          <div class="card">
            <h4 class="card-header bg-info text-white">The need for blood</h4>
            <div class="card-body overflow-auto" style="height:120px;text-align:left;">
              <?php
                $sql = "SELECT page_data FROM pages WHERE page_type='needforblood'";
                $stid = oci_parse($conn, $sql);
                oci_execute($stid);
                while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_LOBS)) {
                    echo safeText($row['PAGE_DATA']);
                }
                oci_free_statement($stid);
              ?>
            </div>
          </div>
        </div>

        <!-- 💧 Blood Tips -->
        <div class="col-lg-4 mb-4">
          <div class="card">
            <h4 class="card-header bg-info text-white">Blood Tips</h4>
            <div class="card-body overflow-auto" style="height:120px;text-align:left;">
              <?php
                $sql = "SELECT page_data FROM pages WHERE page_type='bloodtips'";
                $stid = oci_parse($conn, $sql);
                oci_execute($stid);
                while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_LOBS)) {
                    echo safeText($row['PAGE_DATA']);
                }
                oci_free_statement($stid);
              ?>
            </div>
          </div>
        </div>

        <!-- ❤️ Who you could help -->
        <div class="col-lg-4 mb-4">
          <div class="card">
            <h4 class="card-header bg-info text-white">Who you could help</h4>
            <div class="card-body overflow-auto" style="height:120px;text-align:left;">
              <?php
                $sql = "SELECT page_data FROM pages WHERE page_type='whoyouhelp'";
                $stid = oci_parse($conn, $sql);
                oci_execute($stid);
                while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_LOBS)) {
                    echo safeText($row['PAGE_DATA']);
                }
                oci_free_statement($stid);
              ?>
            </div>
          </div>
        </div>
      </div>

      <h2>Blood Donor Names</h2>
      <div class="row">
        <?php
          $sql = "SELECT donor_name, donor_number, donor_gender, donor_age, donor_address, blood_group
                  FROM donor_details
                  JOIN blood ON donor_details.donor_blood = blood.blood_id
                  WHERE ROWNUM <= 6
                  ORDER BY DBMS_RANDOM.VALUE";
          $stid = oci_parse($conn, $sql);
          oci_execute($stid);
          while ($row = oci_fetch_assoc($stid)) {
        ?>
        <div class="col-lg-4 col-sm-6 portfolio-item"><br>
          <div class="card" style="width:300px">
            <img class="card-img-top" src="image/blood_drop_logo.jpg" alt="Card image" style="width:100%;height:300px">
            <div class="card-body">
              <h3 class="card-title"><?php echo safeText($row['DONOR_NAME']); ?></h3>
              <p class="card-text">
                <b>Blood Group :</b> <?php echo safeText($row['BLOOD_GROUP']); ?><br>
                <b>Mobile No. :</b> <?php echo safeText($row['DONOR_NUMBER']); ?><br>
                <b>Gender :</b> <?php echo safeText($row['DONOR_GENDER']); ?><br>
                <b>Age :</b> <?php echo safeText($row['DONOR_AGE']); ?><br>
                <b>Address :</b> <?php echo safeText($row['DONOR_ADDRESS']); ?><br>
              </p>
            </div>
          </div>
        </div>
        <?php } oci_free_statement($stid); ?>
      </div>

      <br>

      <div class="row">
        <div class="col-lg-6">
          <h2>BLOOD GROUPS</h2>
          <p>
            <?php
              $sql = "SELECT page_data FROM pages WHERE page_type='bloodgroups'";
              $stid = oci_parse($conn, $sql);
              oci_execute($stid);
              while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_LOBS)) {
                  echo safeText($row['PAGE_DATA']);
              }
              oci_free_statement($stid);
            ?>
          </p>
        </div>
        <div class="col-lg-6">
          <img class="img-fluid rounded" src="image/blood_donationcover.jpeg" alt="">
        </div>
      </div>

      <hr>

      <div class="row mb-4">
        <div class="col-md-8">
          <h4>UNIVERSAL DONORS AND RECIPIENTS</h4>
          <p>
            <?php
              $sql = "SELECT page_data FROM pages WHERE page_type='universal'";
              $stid = oci_parse($conn, $sql);
              oci_execute($stid);
              while ($row = oci_fetch_array($stid, OCI_ASSOC + OCI_RETURN_LOBS)) {
                  echo safeText($row['PAGE_DATA']);
              }
              oci_free_statement($stid);
            ?>
          </p>
        </div>
        <div class="col-md-4">
          <a class="btn btn-lg btn-secondary btn-block" href="donate_blood.php" style="background-color:#7FB3D5;color:#273746;">Become a Donor</a>
        </div>
      </div>

      <?php
      if ($conn) {
          oci_close($conn);
      }
      include('footer.php');
      ?>
    </div>
  </div>
</div>
</body>
</html>
