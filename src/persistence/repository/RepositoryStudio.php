<?php
class RepositoryStudio extends Repository {
    public function __construct() { $this->table='studio'; }
    protected function toObject($row): Studio {
        $obj=new Studio();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setCountry((string)$row['country']);
        $obj->setFoundedYear((int)$row['founded_year']);
        $obj->setNotableGame((string)$row['notable_game']);
        return $obj;
    }
    protected function toArray($object): array {
        return ['id'=>$object->getId(),'name'=>$object->getName(),'country'=>$object->getCountry(),'founded_year'=>$object->getFoundedYear(),'notable_game'=>$object->getNotableGame()];
    }
}
