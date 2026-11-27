<?php
abstract class Repository {
    protected string $table;
    public function getAll(): array {
        $rows = MyConnetion::getInstance()->query("SELECT * FROM `{$this->table}` ORDER BY id");
        return array_map(fn($row) => $this->toObject($row), $rows);
    }
    public function getById(int $id): ?object {
        $rows = MyConnetion::getInstance()->query("SELECT * FROM `{$this->table}` WHERE id = :id", ['id'=>$id]);
        return isset($rows[0]) ? $this->toObject($rows[0]) : null;
    }
    public function save($object): bool {
        $data = $this->toArray($object);
        $id = (int) ($data['id'] ?? 0);
        if ($id === 0) {
            unset($data['id']);
            $keys = array_keys($data);
            $cols = implode(', ', array_map(fn($v) => '`'.$v.'`', $keys));
            $holders = implode(', ', array_map(fn($v) => ':'.$v, $keys));
            return MyConnetion::getInstance()->execute("INSERT INTO `{$this->table}` ({$cols}) VALUES ({$holders})", $data) > 0;
        }
        unset($data['id']);
        $pairs = implode(', ', array_map(fn($v) => '`'.$v.'` = :'.$v, array_keys($data)));
        // UPDATE conserva el ID y no borra/recrea la fila como REPLACE INTO.
        MyConnetion::getInstance()->execute("UPDATE `{$this->table}` SET {$pairs} WHERE id = :id", $data+['id'=>$id]);
        return true;
    }
    public function delete(int $id): bool {
        return MyConnetion::getInstance()->execute("DELETE FROM `{$this->table}` WHERE id = :id", ['id'=>$id]) > 0;
    }
    abstract protected function toObject($row): object;
    abstract protected function toArray($object): array;
}
