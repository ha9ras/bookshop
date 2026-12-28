<?php // Factory Pattern: PaymentFactory::create() returns the right payment object
interface PaymentMethod{function name():string;function pay(float $amt):array;}
class CardPayment implements PaymentMethod{function name():string{return 'card';}function pay(float $a):array{return ['status'=>'success','ref'=>'CARD'.strtoupper(bin2hex(random_bytes(4)))];}}
class CashPayment implements PaymentMethod{function name():string{return 'cash';}function pay(float $a):array{return ['status'=>'pending','ref'=>'COD'.strtoupper(bin2hex(random_bytes(4)))];}}
class WalletPayment implements PaymentMethod{function name():string{return 'wallet';}function pay(float $a):array{return ['status'=>'success','ref'=>'WAL'.strtoupper(bin2hex(random_bytes(4)))];}}
class PaymentFactory{static function create(string $m):PaymentMethod{return match($m){'card'=>new CardPayment,'cash'=>new CashPayment,'wallet'=>new WalletPayment,default=>throw new InvalidArgumentException('Bad payment method')};}}
class PaymentModel extends Model{function record($oid,PaymentMethod $m,$amt,$r){$this->q("INSERT INTO payments(order_id,method,amount,reference,status) VALUES(?,?,?,?,?)",[$oid,$m->name(),$amt,$r['ref'],$r['status']]);}}
