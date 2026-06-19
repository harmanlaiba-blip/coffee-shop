<?php
session_start();

// saari session values hata do
session_unset();

// session destroy kar do
session_destroy();

// login page par wapas bhej do
header("Location: login.php");
exit;
?>
