<?php class AdminController extends Controller{
function __construct(){$this->need('admin');}
function dashboard(){$this->view('admin/dashboard',['s'=>(new OrderModel)->stats()]);}
function users(){$this->view('admin/users',['users'=>(new UserModel)->all()]);}
function books(){$this->view('admin/books',['books'=>(new BookModel)->all()]);}
function orders(){$m=new OrderModel;if($_SERVER['REQUEST_METHOD']==='POST'&&in_array($_POST['status'],['pending','paid','shipped','cancelled']))$m->setStatus((int)$_POST['id'],$_POST['status']);$this->view('admin/orders',['orders'=>$m->all()]);}}
