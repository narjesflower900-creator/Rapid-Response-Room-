<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
// to clear the session and log out the user
?>