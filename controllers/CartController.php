<?php class CartController extends Controller{
function index(){$this->need();$this->view('cart/index',['items'=>(new CartModel)->items($_SESSION['u']['id'])]);}
function add(){$this->need();(new CartModel)->add($_SESSION['u']['id'],(int)$_POST['book_id']);flash('Added to cart');$this->go('cart/index');}
function update(){$this->need();(new CartModel)->setQty($_SESSION['u']['id'],(int)$_POST['book_id'],(int)$_POST['qty']);$this->go('cart/index');}
function remove(){$this->need();(new CartModel)->remove($_SESSION['u']['id'],(int)$_POST['book_id']);$this->go('cart/index');}}
