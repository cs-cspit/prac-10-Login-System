<?php
session_start();
session_unset();
session_destroy();
// FIX: Redirect to the correct login file (index.php)
header("Location: index.php?logout=1");
exit();
?>
