<?php class CartModel extends Model{
function id($uid){$this->q("INSERT IGNORE INTO cart(user_id) VALUES(?)",[$uid]);return $this->q("SELECT id FROM cart WHERE user_id=?",[$uid])->fetchColumn();}
function items($uid){return $this->q("SELECT ci.book_id,ci.quantity,b.title,b.price,b.quantity stock FROM cart_items ci JOIN books b ON b.id=ci.book_id WHERE ci.cart_id=?",[$this->id($uid)])->fetchAll();}
function add($uid,$b){$this->q("INSERT INTO cart_items(cart_id,book_id) VALUES(?,?) ON DUPLICATE KEY UPDATE quantity=quantity+1",[$this->id($uid),$b]);}
function setQty($uid,$b,$q){$this->q("UPDATE cart_items SET quantity=? WHERE cart_id=? AND book_id=?",[max(1,$q),$this->id($uid),$b]);}
function remove($uid,$b){$this->q("DELETE FROM cart_items WHERE cart_id=? AND book_id=?",[$this->id($uid),$b]);}
function clear($uid){$this->q("DELETE FROM cart_items WHERE cart_id=?",[$this->id($uid)]);}}
