<?php class AuthController extends Controller{
function login(){if($_SERVER['REQUEST_METHOD']==='POST'){$m=new UserModel;$u=$m->byEmail($this->post('email'));
if($u&&password_verify($_POST['password']??'',$u['password'])){session_regenerate_id(true);$_SESSION['u']=['id'=>$u['id'],'name'=>$u['name'],'role'=>$u['role']];
if(!empty($_POST['remember'])){$t=bin2hex(random_bytes(32));$m->setToken($u['id'],$t);setcookie('rm',$t,['expires'=>time()+2592000,'httponly'=>true,'samesite'=>'Lax']);}
$this->go($u['role']==='admin'?'admin/dashboard':'book/index');}flash('Invalid email or password');}
$this->view('auth/login');}
function register(){if($_SERVER['REQUEST_METHOD']==='POST'){$n=$this->post('name');$e=$this->post('email');$p=$_POST['password']??'';$role=($_POST['role']??'')==='seller'?'seller':'customer';
if($n===''||!filter_var($e,FILTER_VALIDATE_EMAIL)||strlen($p)<8)flash('Valid name, email and 8+ char password required');
elseif((new UserModel)->byEmail($e))flash('Email already registered');
else{(new UserModel)->create($n,$e,$p,$role);flash('Registered. Please log in.');$this->go('auth/login');}}
$this->view('auth/register');}
function logout(){if(!empty($_SESSION['u']))(new UserModel)->setToken($_SESSION['u']['id'],null);setcookie('rm','',time()-3600,'/');session_destroy();header('Location: index.php');exit;}
function profile(){$this->need();$m=new UserModel;$id=$_SESSION['u']['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){if(isset($_POST['pw'])){$u=$m->byEmail($m->find($id)['email']);if(password_verify($_POST['old']??'',$u['password'])&&strlen($_POST['pw'])>=8){$m->setPassword($id,$_POST['pw']);flash('Password changed');}else flash('Password change failed');}
else{$e=$this->post('email');if($this->post('name')&&filter_var($e,FILTER_VALIDATE_EMAIL)){$m->update($id,$this->post('name'),$e);$_SESSION['u']['name']=$this->post('name');flash('Profile updated');}else flash('Invalid data');}$this->go('auth/profile');}
$this->view('auth/profile',['user'=>$m->find($id),'orders'=>(new OrderModel)->byUser($id)]);}}
