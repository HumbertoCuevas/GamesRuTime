<?php
class RepositoryUser extends Repository {
    public function __construct(){ $this->table='user'; }
    protected function toObject($row): User {
        $obj=new User();
        $obj->setId((int)$row['id']);
        $obj->setName((string)$row['name']);
        $obj->setPhone((string)$row['phone']);
        $obj->setEmail((string)$row['email']);
        $obj->setPassword((string)$row['password']);
        return $obj;
    }
    protected function toArray($object): array {
        return ['id'=>$object->getId(),'name'=>$object->getName(),'phone'=>$object->getPhone(),'email'=>$object->getEmail(),'password'=>$object->getPassword()];
    }
    public function getByEmail(string $email): ?User {
        $rows=MyConnetion::getInstance()->query("SELECT * FROM `{$this->table}` WHERE email=:email LIMIT 1", ['email'=>$email]);
        return isset($rows[0]) ? $this->toObject($rows[0]) : null;
    }
}
