<?php
session_start();
session_destroy();
header("Location: welcomingpage.php");
exit;
?>
