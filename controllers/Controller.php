<?php class Controller{
protected function view($v,$d=[]){extract($d);require "views/layout/header.php";require "views/$v.php";require "views/layout/footer.php";}
protected function go($r){header("Location: index.php?r=$r");exit;}
protected function need($role=null){if(empty($_SESSION['u']))$this->go('auth/login');if($role&&!in_array($_SESSION['u']['role'],[$role,'admin'],true)){http_response_code(403);die('Forbidden');}}
protected function post($k){return trim($_POST[$k]??'');}}
