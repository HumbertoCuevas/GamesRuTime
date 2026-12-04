<?php
class RepositoryOrderItem extends Repository {
    public function __construct() { $this->table='order_item'; }
    protected function toObject($row): OrderItem {
        $obj=new OrderItem();
        $obj->setId((int)$row['id']);
        $obj->setCustomerName((string)$row['customer_name']);
        $obj->setCustomerEmail((string)$row['customer_email']);
        $obj->setGameTitle((string)$row['game_title']);
        $obj->setQuantity((int)$row['quantity']);
        $obj->setTotal((float)$row['total']);
        $obj->setOrderDate((string)$row['order_date']);
        $obj->setStatus((string)$row['status']);
        return $obj;
    }
    protected function toArray($object): array {
        return ['id'=>$object->getId(),'customer_name'=>$object->getCustomerName(),'customer_email'=>$object->getCustomerEmail(),'game_title'=>$object->getGameTitle(),'quantity'=>$object->getQuantity(),'total'=>$object->getTotal(),'order_date'=>$object->getOrderDate(),'status'=>$object->getStatus()];
    }
}
