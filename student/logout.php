<?php

session_start();

/* Prevent browser from showing cached protected pages */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

/* Clear session */
session_unset();
session_destroy();

/* Go to student login page */
header("Location: login.php");
exit();

?>