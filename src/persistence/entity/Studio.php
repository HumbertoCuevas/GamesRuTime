<?php
class Studio {
    private int $id = 0;
    private string $name = '';
    private string $country = '';
    private int $foundedYear = 1990;
    private string $notableGame = '';
    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id=$value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name=$value; }
    public function getCountry(): string { return $this->country; }
    public function setCountry(string $value): void { $this->country=$value; }
    public function getFoundedYear(): int { return $this->foundedYear; }
    public function setFoundedYear(int $value): void { $this->foundedYear=$value; }
    public function getNotableGame(): string { return $this->notableGame; }
    public function setNotableGame(string $value): void { $this->notableGame=$value; }
    public function toString(): string { return "[{$this->id}] {$this->name}"; }
}
