<?php
class Game {
    private int $id = 0;
    private string $name = '';
    private string $description = '';
    private float $price = 0.0;
    private string $image = 'sin-imagen.svg';
    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id=$value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name=$value; }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description=$value; }
    public function getPrice(): float { return $this->price; }
    public function setPrice(float $value): void { $this->price=$value; }
    public function getImage(): string { return $this->image; }
    public function setImage(string $value): void { $this->image=$value; }
    public function toString(): string { return "[{$this->id}] {$this->name}"; }
}
