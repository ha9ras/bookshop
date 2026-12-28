<?php // Front controller + authentication middleware
session_start();chdir(__DIR__);
foreach(['config','models','controllers'] as $d)foreach(glob("$d/*.php") as $f)if(basename($f)!=='config.php')require_once $f;
require_once 'helpers/helpers.php';
header('X-Frame-Options: DENY');header('X-Content-Type-Options: nosniff');
if(empty($_SESSION['u'])&&!empty($_COOKIE['rm'])){try{$u=(new UserModel)->byToken($_COOKIE['rm']);if($u)$_SESSION['u']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];}catch(Throwable $e){}}
csrf_check();
[$c,$a]=array_pad(explode('/',$_GET['r']??'book/home'),2,'index');
$cls=ucfirst(preg_replace('/\W/','',$c)).'Controller';$a=preg_replace('/\W/','',$a);
if(!class_exists($cls)||!method_exists($cls,$a)||!(new ReflectionMethod($cls,$a))->isPublic()||$a==='__construct'){http_response_code(404);die('Page not found');}
(new $cls)->$a();
