<?php class OrderModel extends Model{
function checkout($uid,$items,$addr,$method){$this->db->beginTransaction();try{$tot=0;
foreach($items as $i){$st=$this->q("UPDATE books SET quantity=quantity-?,status=IF(quantity<=0,'sold',status) WHERE id=? AND quantity>=?",[$i['quantity'],$i['book_id'],$i['quantity']]);if(!$st->rowCount())throw new Exception("Insufficient stock: ".$i['title']);$tot+=$i['price']*$i['quantity'];}
$this->q("INSERT INTO orders(user_id,total,address) VALUES(?,?,?)",[$uid,$tot,$addr]);$oid=$this->db->lastInsertId();
foreach($items as $i)$this->q("INSERT INTO order_items(order_id,book_id,quantity,price) VALUES(?,?,?,?)",[$oid,$i['book_id'],$i['quantity'],$i['price']]);
$m=PaymentFactory::create($method);$r=$m->pay($tot);(new PaymentModel)->record($oid,$m,$tot,$r);
if($r['status']==='success')$this->q("UPDATE orders SET status='paid' WHERE id=?",[$oid]);
$this->q("INSERT INTO notifications(user_id,message) VALUES(?,?)",[$uid,"Order #$oid placed"]);
$this->db->commit();return $oid;}catch(Exception $e){$this->db->rollBack();throw $e;}}
function byUser($uid){return $this->q("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC",[$uid])->fetchAll();}
function all(){return $this->q("SELECT o.*,u.name FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll();}
function find($id){return $this->q("SELECT o.*,u.name,u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=?",[$id])->fetch();}
function lines($id){return $this->q("SELECT oi.*,b.title FROM order_items oi JOIN books b ON b.id=oi.book_id WHERE order_id=?",[$id])->fetchAll();}
function setStatus($id,$s){$this->q("UPDATE orders SET status=? WHERE id=?",[$s,$id]);}
function stats(){return ['users'=>$this->q("SELECT COUNT(*) FROM users")->fetchColumn(),'books'=>$this->q("SELECT COUNT(*) FROM books")->fetchColumn(),'orders'=>$this->q("SELECT COUNT(*) FROM orders")->fetchColumn(),'sales'=>$this->q("SELECT COALESCE(SUM(total),0) FROM orders WHERE status IN('paid','shipped')")->fetchColumn(),
'daily'=>$this->q("SELECT DATE(created_at) d,COUNT(*) n,SUM(total) t FROM orders GROUP BY d ORDER BY d DESC LIMIT 14")->fetchAll()];}}
