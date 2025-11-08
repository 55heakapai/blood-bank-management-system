<?php
include 'conn.php';

if (isset($_POST['submit'])) {
    $fullname = $_POST['fullname'];
    $mobileno = $_POST['mobileno'];
    $emailid = $_POST['emailid'] ?? '';
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood = $_POST['blood'];
    $address = $_POST['address'];

    $sql = "INSERT INTO donor_details (donor_name, donor_number, donor_email, donor_age, donor_gender, donor_blood, donor_address)
            VALUES (:fullname, :mobileno, :emailid, :age, :gender, :blood, :address)";

    $stid = oci_parse($conn, $sql);

    oci_bind_by_name($stid, ":fullname", $fullname);
    oci_bind_by_name($stid, ":mobileno", $mobileno);
    oci_bind_by_name($stid, ":emailid", $emailid);
    oci_bind_by_name($stid, ":age", $age);
    oci_bind_by_name($stid, ":gender", $gender);
    oci_bind_by_name($stid, ":blood", $blood);
    oci_bind_by_name($stid, ":address", $address);

    $r = oci_execute($stid, OCI_COMMIT_ON_SUCCESS);

    if ($r) {
        echo "<script>alert('Donor information saved successfully!'); window.location='donate_blood.php';</script>";
    } else {
        $e = oci_error($stid);
        echo "<script>alert('Error: " . addslashes($e['message']) . "');</script>";
    }

    oci_free_statement($stid);
    oci_close($conn);
}
?>
