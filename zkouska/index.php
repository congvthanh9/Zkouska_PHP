<?php
include "conn.php";
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Vu Thanh Cong</title>
    <link rel="icon" type="image/png" href="favicon.ico">
</head>

<body>
<h2>Přidání nového uživatele</h2>

<form method="POST" action="novy.php">
    <label>Jméno:</label><br>
    <input type="text" name="Jmeno" required><br><br>

    <label>Příjmení:</label><br>
    <input type="text" name="Prijmeni" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="Email" required><br><br>

    <input type="submit" value="Uložit">
</form>

<hr>

<h2>Seznam uživatelů</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Jméno</th>
        <th>Příjmení</th>
        <th>Email</th>
    </tr>

    <?php
    $sql = "SELECT Jmeno, Prijmeni, Email FROM uzivatele";
    $result = $conn->query($sql);

    foreach($result as $row){
        echo "<tr>";
        echo "<td>".$row['Jmeno']."</td>";
        echo "<td>".$row['Prijmeni']."</td>";
        echo "<td>".$row['Email']."</td>";
        echo "</tr>";
    }
    ?>
</table>

</body>
</html>
