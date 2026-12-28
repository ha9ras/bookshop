<?php
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function csrf(){$_SESSION['t']??=bin2hex(random_bytes(16));return '<input type="hidden" name="_t" value="'.$_SESSION['t'].'">';}
function csrf_check(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['t']??'',$_POST['_t']??''))die('Invalid CSRF token');}
function flash($m=null){if($m){$_SESSION['f']=$m;return;}$x=$_SESSION['f']??null;unset($_SESSION['f']);return $x;}
