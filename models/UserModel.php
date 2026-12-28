<?php class UserModel extends Model{
function create($n,$e,$p,$role='customer'){$this->q("INSERT INTO users(name,email,password,role) VALUES(?,?,?,?)",[$n,$e,password_hash($p,PASSWORD_DEFAULT),$role]);return $this->db->lastInsertId();}
function byEmail($e){return $this->q("SELECT * FROM users WHERE email=?",[$e])->fetch();}
function find($id){return $this->q("SELECT id,name,email,role FROM users WHERE id=?",[$id])->fetch();}
function all(){return $this->q("SELECT id,name,email,role,created_at FROM users ORDER BY id DESC")->fetchAll();}
function update($id,$n,$e){$this->q("UPDATE users SET name=?,email=? WHERE id=?",[$n,$e,$id]);}
function setPassword($id,$p){$this->q("UPDATE users SET password=? WHERE id=?",[password_hash($p,PASSWORD_DEFAULT),$id]);}
function setToken($id,$t){$this->q("UPDATE users SET remember_token=? WHERE id=?",[$t?hash('sha256',$t):null,$id]);}
function byToken($t){return $this->q("SELECT * FROM users WHERE remember_token=?",[hash('sha256',$t)])->fetch();}}
