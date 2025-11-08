<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>

<?php 
$active = 'why';
include('head.php');
?>

<div id="page-container" style="margin-top:50px; position: relative; min-height: 84vh;">
  <div class="container">
    <div id="content-wrap" style="padding-bottom:50px;">
      <div class="row">
        <div class="col-lg-6">
          <h1 class="mt-4 mb-3">Why Should I Donate Blood ?</h1>
          <p>
            <?php
              include 'conn.php';
              
              // Oracle query
              $sql = "SELECT page_data FROM pages WHERE page_type = 'donor'";
              $stmt = oci_parse($conn, $sql);
              oci_execute($stmt);

              $found = false;
              while ($row = oci_fetch_assoc($stmt)) {
                  $found = true;
                  // Handle CLOBs or large data safely
                  $data = $row['PAGE_DATA'];
                  if (is_object($data)) {
                      $data = $data->load(); // load CLOB content
                  }
                  echo htmlspecialchars($data);
              }

              if (!$found) {
                  echo "No data available.";
              }

              oci_free_statement($stmt);
              oci_close($conn);
            ?>
          </p>
        </div>

        <div class="col-lg-6">
          <img class="img-fluid rounded" 
               src="image/08f2fccc45d2564f74ead4a6d5086871.png" 
               style="height:600px; width:500px" 
               alt="error">
        </div>
      </div>
    </div>
  </div>

  <?php include('footer.php'); ?>
</div>

</body>
</html>
