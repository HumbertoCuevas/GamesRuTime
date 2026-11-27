<?php
class RepositoryGame extends Repository {
    public function __construct() { $this->table='game'; }
    protected function toObject($row): Game {
        $obj=new Game();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setDescription((string)$row['description']);
        $obj->setPrice((float)$row['price']);
        $obj->setImage((string)$row['image']);
        return $obj;
    }
    protected function toArray($object): array {
        return ['id'=>$object->getId(), 'name'=>$object->getName(), 'description'=>$object->getDescription(), 'price'=>$object->getPrice(), 'image'=>$object->getImage()];
    }
}
