<?php class OrderController extends Controller{
function checkout(){$this->need();$uid=$_SESSION['u']['id'];$items=(new CartModel)->items($uid);if(!$items)$this->go('cart/index');
if($_SERVER['REQUEST_METHOD']==='POST'){$addr=$this->post('address');if(strlen($addr)<5){flash('Address required');$this->go('order/checkout');}
try{$oid=(new OrderModel)->checkout($uid,$items,$addr,$_POST['method']??'');(new CartModel)->clear($uid);$this->go("order/confirmation&id=$oid");}catch(Exception $e){flash($e->getMessage());$this->go('cart/index');}}
$this->view('orders/checkout',['items'=>$items]);}
private function own($id){$m=new OrderModel;$o=$m->find($id);if(!$o||($o['user_id']!=$_SESSION['u']['id']&&$_SESSION['u']['role']!=='admin'))die('Forbidden');return [$o,$m->lines($id)];}
function confirmation(){$this->need();[$o,$l]=$this->own((int)$_GET['id']);$this->view('orders/confirmation',compact('o','l'));}
function invoice(){$this->need();[$o,$l]=$this->own((int)$_GET['id']);$this->view('orders/invoice',compact('o','l'));}
function history(){$this->need();$this->view('orders/history',['orders'=>(new OrderModel)->byUser($_SESSION['u']['id'])]);}}
