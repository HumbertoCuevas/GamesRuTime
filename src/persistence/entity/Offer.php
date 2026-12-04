<?php
class Offer {
    private int $id = 0;
    private string $title = '';
    private string $description = '';
    private string $discount = '';
    private string $validUntil = '';
    private int $active = 1;
    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id=$value; }
    public function getTitle(): string { return $this->title; }
    public function setTitle(string $value): void { $this->title=$value; }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description=$value; }
    public function getDiscount(): string { return $this->discount; }
    public function setDiscount(string $value): void { $this->discount=$value; }
    public function getValidUntil(): string { return $this->validUntil; }
    public function setValidUntil(string $value): void { $this->validUntil=$value; }
    public function getActive(): int { return $this->active; }
    public function setActive(int $value): void { $this->active=$value; }
    public function toString(): string { return "[{$this->id}] {$this->title}"; }
}
