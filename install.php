<?php // Run once: http://localhost/bookshop/install.php  (import database/schema.sql first). Delete afterwards.
require 'config/Database.php';$db=Database::get();
$db->prepare("INSERT IGNORE INTO users(name,email,password,role) VALUES(?,?,?,?)")->execute(['Admin','admin@books.test',password_hash('Admin@123',PASSWORD_DEFAULT),'admin']);
$db->prepare("INSERT IGNORE INTO users(name,email,password,role) VALUES(?,?,?,?)")->execute(['Sara Seller','seller@books.test',password_hash('Seller@123',PASSWORD_DEFAULT),'seller']);
$db->prepare("INSERT IGNORE INTO users(name,email,password,role) VALUES(?,?,?,?)")->execute(['Omar Customer','customer@books.test',password_hash('Customer@123',PASSWORD_DEFAULT),'customer']);
$sid=$db->query("SELECT id FROM users WHERE email='seller@books.test'")->fetchColumn();
if(!$db->query("SELECT COUNT(*) FROM books")->fetchColumn())foreach([['Clean Code','Robert C. Martin',1,25],['Software Engineering','Ian Sommerville',1,30],['Database System Concepts','Silberschatz',1,28],['Principles of Management','Robbins',3,18]] as $b)$db->prepare("INSERT INTO books(seller_id,title,author,category_id,price,quantity,description) VALUES(?,?,?,?,?,3,'Used, good condition')")->execute([$sid,$b[0],$b[1],$b[2],$b[3]]);
echo "Installed. Users: admin@books.test/Admin@123, seller@books.test/Seller@123, customer@books.test/Customer@123. Delete install.php now.";
