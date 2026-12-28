<?php class Model{protected PDO $db;function __construct(){$this->db=Database::get();}
protected function q($sql,$p=[]){$s=$this->db->prepare($sql);$s->execute($p);return $s;}}
