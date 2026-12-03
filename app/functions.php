<?php
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function url($p=''):string{return rtrim(BASE_PATH,'/').'/'.ltrim($p,'/');}
function redirect($p):never{header('Location: '.url($p));exit;}
function user():?array{return $_SESSION['user']??null;}
function require_login():void{if(!user()) {flash('error','Please sign in first.');redirect('auth/login.php');}}
function require_role($r):void{require_login();if(user()['role']!==$r){http_response_code(403);exit('Forbidden');}}
function csrf_token():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function csrf_field():string{return '<input type="hidden" name="csrf" value="'.e(csrf_token()).'">';}
function verify_csrf():void{if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Invalid CSRF token. Reload and try again.');}}
function flash($k,$v=null){if($v!==null){$_SESSION['flash'][$k]=$v;return null;}$x=$_SESSION['flash'][$k]??null;unset($_SESSION['flash'][$k]);return $x;}
function slugify($s):string{$s=strtolower(trim($s));$s=preg_replace('/[^a-z0-9]+/','-',$s);return trim($s,'-')?:'product';}
