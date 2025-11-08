<?php
$conn = oci_connect('blood_donation', 'blood', 'localhost/ORCL');
if (!$conn) {
    $e = oci_error();
    die("Connection failed: " . $e['message']);
}
?>
