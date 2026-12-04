<?php
class Console {
    private int $id = 0;
    private string $name = '';
    private int $releaseYear = 1990;
    private string $generation = '';
    private string $description = '';
    private float $price = 0.0;
    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id=$value; }
    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name=$value; }
    public function getReleaseYear(): int { return $this->releaseYear; }
    public function setReleaseYear(int $value): void { $this->releaseYear=$value; }
    public function getGeneration(): string { return $this->generation; }
    public function setGeneration(string $value): void { $this->generation=$value; }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description=$value; }
    public function getPrice(): float { return $this->price; }
    public function setPrice(float $value): void { $this->price=$value; }
    public function toString(): string { return "[{$this->id}] {$this->name}"; }
}
