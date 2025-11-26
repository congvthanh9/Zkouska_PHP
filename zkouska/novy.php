<?php
include "conn.php";

$Jmeno = $_POST["Jmeno"];
$Prijmeni = $_POST["Prijmeni"];
$Email = $_POST["Email"];

$sql = "INSERT INTO uzivatele (Jmeno, Prijmeni, Email)
        VALUES ('$Jmeno', '$Prijmeni', '$Email')";

$conn->query($sql);

header("Location: index.php");
exit;
?>
