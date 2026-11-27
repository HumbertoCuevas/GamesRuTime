<?php
abstract class Controller {
    protected ?Repository $repository = null;
    public function getRepository(): Repository { return $this->repository; }
    protected abstract function validate(object $object): bool;
    public function save($object): bool {
        if (!$this->validate($object)) return false;
        return $this->repository->save($object);
    }
}
