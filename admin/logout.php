<?php require_once __DIR__.'/../config/constants.php';unset($_SESSION['admin_id'],$_SESSION['user']);session_regenerate_id(true);cc_redirect('admin/login.php');
