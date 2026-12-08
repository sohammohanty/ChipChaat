<?php
function cc_redirect($path){header('Location: '.SITEURL.$path, true, 303); exit;}
function cc_escape($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function cc_token(){return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function cc_csrf(){if(!hash_equals(cc_token(),(string)($_POST['csrf']??''))){http_response_code(403);exit('Invalid form token. Reload the page.');}}
function cc_field(){return '<input type="hidden" name="csrf" value="'.cc_token().'">';}
function cc_verify($password,$hash){return password_verify($password,$hash)||(preg_match('/^[a-f0-9]{32}$/i',$hash)&&hash_equals(strtolower($hash),md5($password)));}
function cc_login($conn,$table,$username,$password){
 if(!in_array($table,['tbl_admin','users'],true)) return null;
 $s=$conn->prepare("SELECT id,username,password FROM $table WHERE username=? LIMIT 2");$s->bind_param('s',$username);$s->execute();$s->store_result();$s->bind_result($id,$name,$hash);
 if($s->num_rows!==1||!$s->fetch()||!cc_verify($password,$hash)){$s->close();return null;} $s->close();
 if(password_needs_rehash($hash,PASSWORD_DEFAULT)){$new=password_hash($password,PASSWORD_DEFAULT);$s=$conn->prepare("UPDATE $table SET password=? WHERE id=? AND password=?");$s->bind_param('sis',$new,$id,$hash);$s->execute();$s->close();}
 session_regenerate_id(true);return ['id'=>(int)$id,'username'=>$name];
}
function cc_attempt($key){$a=$_SESSION[$key]??['count'=>0,'time'=>time()];if(time()-$a['time']>300)$a=['count'=>0,'time'=>time()];if($a['count']>=8)return false;$a['count']++;$_SESSION[$key]=$a;return true;}
