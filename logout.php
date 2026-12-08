<?php require_once __DIR__.'/config/constants.php';unset($_SESSION['loggedin'],$_SESSION['u_id'],$_SESSION['username']);session_regenerate_id(true);cc_redirect('login.php');
