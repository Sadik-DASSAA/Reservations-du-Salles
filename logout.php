<?php
session_start();
session_destroy();
header("Location: choise.php");
exit;
?>
