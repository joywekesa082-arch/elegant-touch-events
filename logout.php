
<?php
session_start();

// Clear customer session
unset($_SESSION['customer_id']);
unset($_SESSION['customer_name']);
unset($_SESSION['customer_email']);

// Destroy session
session_destroy();

// Return to account login page
header("Location: ../account.php");
exit();
?>
