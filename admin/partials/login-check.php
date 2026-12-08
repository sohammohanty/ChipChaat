<?php
if(empty($_SESSION['admin_id']))cc_redirect('admin/login.php');
$s=$conn->prepare('SELECT id FROM tbl_admin WHERE id=?');$s->bind_param('i',$_SESSION['admin_id']);$s->execute();$s->store_result();$valid=$s->num_rows===1;$s->close();if(!$valid){unset($_SESSION['admin_id'],$_SESSION['user']);cc_redirect('admin/login.php');}
