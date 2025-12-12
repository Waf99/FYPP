<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $host = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "asiabv";

    $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

    $sql = "DELETE FROM asia_bv WHERE id=$id";
    $conn->query($sql);
}
// Redirect back to table after delete
header("location: /asiabv/client.php");
exit;
?>