<?php
class RepositoryOffer extends Repository {
    public function __construct() { $this->table='offer'; }
    protected function toObject($row): Offer {
        $obj=new Offer();
        $obj->setId((int)$row['id']);
        $obj->setTitle((string)$row['title']);
        $obj->setDescription((string)$row['description']);
        $obj->setDiscount((string)$row['discount']);
        $obj->setValidUntil((string)$row['valid_until']);
        $obj->setActive((int)$row['active']);
        return $obj;
    }
    protected function toArray($object): array {
        return ['id'=>$object->getId(),'title'=>$object->getTitle(),'description'=>$object->getDescription(),'discount'=>$object->getDiscount(),'valid_until'=>$object->getValidUntil(),'active'=>$object->getActive()];
    }
}
