<?php
class RepositoryConsole extends Repository {
    public function __construct() { $this->table='console'; }
    protected function toObject($row): Console {
        $obj=new Console();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setReleaseYear((int)$row['release_year']);
        $obj->setGeneration((string)$row['generation']);
        $obj->setDescription((string)$row['description']);
        $obj->setPrice((float)$row['price']);
        return $obj;
    }
    protected function toArray($object): array {
        return ['id'=>$object->getId(),'name'=>$object->getName(),'release_year'=>$object->getReleaseYear(),'generation'=>$object->getGeneration(),'description'=>$object->getDescription(),'price'=>$object->getPrice()];
    }
}
