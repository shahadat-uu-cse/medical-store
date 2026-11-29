<?php
// ========================================================
// SECTION 1: DESTROY ADMIN SESSION & REDIRECT TO LOGIN
// ========================================================
session_start();
session_unset();
session_destroy();
header("Location: login.php");
exit();
?>