<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

logoutUser();
header('Location: ' . SITE_URL . 'login.php');
exit;
?>
