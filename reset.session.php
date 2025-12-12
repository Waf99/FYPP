<?php
session_start();
session_destroy();
header("Location: forgotpassword.php");
exit();
?>