<?php class BookModel extends Model{
function search($q='',$cat=0,$min=null,$max=null){$w=["b.status='available'","b.quantity>0"];$p=[];
if($q!==''){$w[]="(b.title LIKE ? OR b.author LIKE ?)";$p[]="%$q%";$p[]="%$q%";}
if($cat){$w[]="b.category_id=?";$p[]=$cat;}if($min!==null&&$min!==''){$w[]="b.price>=?";$p[]=$min;}if($max!==null&&$max!==''){$w[]="b.price<=?";$p[]=$max;}
return $this->q("SELECT b.*,c.name cat,(SELECT path FROM book_images WHERE book_id=b.id LIMIT 1) img FROM books b JOIN categories c ON c.id=b.category_id WHERE ".implode(' AND ',$w)." ORDER BY b.id DESC",$p)->fetchAll();}
function find($id){return $this->q("SELECT b.*,c.name cat,u.name seller,(SELECT path FROM book_images WHERE book_id=b.id LIMIT 1) img FROM books b JOIN categories c ON c.id=b.category_id JOIN users u ON u.id=b.seller_id WHERE b.id=?",[$id])->fetch();}
function categories(){return $this->q("SELECT * FROM categories")->fetchAll();}
function mine($uid){return $this->q("SELECT * FROM books WHERE seller_id=? ORDER BY id DESC",[$uid])->fetchAll();}
function all(){return $this->q("SELECT b.*,u.name seller FROM books b JOIN users u ON u.id=b.seller_id ORDER BY b.id DESC")->fetchAll();}
function save($id,$d,$img=null){if($id){$this->q("UPDATE books SET title=?,author=?,category_id=?,price=?,quantity=?,description=?,status=? WHERE id=?",[$d['title'],$d['author'],$d['category_id'],$d['price'],$d['quantity'],$d['description'],$d['status'],$id]);}
else{$this->q("INSERT INTO books(seller_id,title,author,category_id,price,quantity,description) VALUES(?,?,?,?,?,?,?)",[$d['seller_id'],$d['title'],$d['author'],$d['category_id'],$d['price'],$d['quantity'],$d['description']]);$id=$this->db->lastInsertId();}
if($img)$this->q("INSERT INTO book_images(book_id,path) VALUES(?,?)",[$id,$img]);return $id;}
function delete($id){$this->q("DELETE FROM books WHERE id=?",[$id]);}}
