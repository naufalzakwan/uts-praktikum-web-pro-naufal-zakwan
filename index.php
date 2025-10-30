<?php
require 'functions.php';


if (isLoggedIn() && isActive()) {
    header('Location: dashboard.php');
} else {
 
    header('Location: login.php');
}
exit;
?>
