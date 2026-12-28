<?php class BookController extends Controller{
function index(){$m=new BookModel;$this->view('books/list',['books'=>$m->search($_GET['q']??'',(int)($_GET['cat']??0),$_GET['min']??null,$_GET['max']??null),'cats'=>$m->categories()]);}
function home(){$m=new BookModel;$this->view('home',['books'=>array_slice($m->search(),0,4)]);}
function show(){$b=(new BookModel)->find((int)($_GET['id']??0));if(!$b){http_response_code(404);die('Not found');}$this->view('books/show',['b'=>$b]);}
function mine(){$this->need('seller');$this->view('books/mine',['books'=>(new BookModel)->mine($_SESSION['u']['id'])]);}
function form(){$this->need('seller');$m=new BookModel;$id=(int)($_GET['id']??0);$b=$id?$m->find($id):null;
if($b&&$b['seller_id']!=$_SESSION['u']['id']&&$_SESSION['u']['role']!=='admin')die('Forbidden');
if($_SERVER['REQUEST_METHOD']==='POST'){$d=['title'=>$this->post('title'),'author'=>$this->post('author'),'category_id'=>(int)$_POST['category_id'],'price'=>(float)$_POST['price'],'quantity'=>max(1,(int)$_POST['quantity']),'description'=>$this->post('description'),'status'=>in_array($_POST['status']??'',['available','sold','hidden'])?$_POST['status']:'available','seller_id'=>$_SESSION['u']['id']];
if($d['title']===''||$d['author']===''||$d['price']<0){flash('Title, author and valid price required');$this->go("book/form&id=$id");}
$img=null;if(!empty($_FILES['image']['tmp_name'])){$ext=strtolower(pathinfo($_FILES['image']['name'],PATHINFO_EXTENSION));$ok=in_array($ext,['jpg','jpeg','png','webp'])&&getimagesize($_FILES['image']['tmp_name'])&&$_FILES['image']['size']<2097152;
if($ok){$img='assets/images/uploads/'.bin2hex(random_bytes(8)).'.'.$ext;move_uploaded_file($_FILES['image']['tmp_name'],$img);}else flash('Invalid image (jpg/png/webp, max 2MB)');}
$m->save($id,$d,$img);$this->go('book/mine');}
$this->view('books/form',['b'=>$b,'cats'=>$m->categories()]);}
function delete(){$this->need('seller');$m=new BookModel;$b=$m->find((int)($_POST['id']??0));if($b&&($b['seller_id']==$_SESSION['u']['id']||$_SESSION['u']['role']==='admin'))$m->delete($b['id']);$this->go('book/mine');}}
