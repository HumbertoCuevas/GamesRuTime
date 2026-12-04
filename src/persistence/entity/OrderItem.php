<?php
class OrderItem {
    private int $id = 0;
    private string $customerName = '';
    private string $customerEmail = '';
    private string $gameTitle = '';
    private int $quantity = 1;
    private float $total = 0.0;
    private string $orderDate = '';
    private string $status = 'Pendiente';
    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id=$value; }
    public function getCustomerName(): string { return $this->customerName; }
    public function setCustomerName(string $value): void { $this->customerName=$value; }
    public function getCustomerEmail(): string { return $this->customerEmail; }
    public function setCustomerEmail(string $value): void { $this->customerEmail=$value; }
    public function getGameTitle(): string { return $this->gameTitle; }
    public function setGameTitle(string $value): void { $this->gameTitle=$value; }
    public function getQuantity(): int { return $this->quantity; }
    public function setQuantity(int $value): void { $this->quantity=$value; }
    public function getTotal(): float { return $this->total; }
    public function setTotal(float $value): void { $this->total=$value; }
    public function getOrderDate(): string { return $this->orderDate; }
    public function setOrderDate(string $value): void { $this->orderDate=$value; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $value): void { $this->status=$value; }
    public function toString(): string { return "[{$this->id}] {$this->gameTitle}"; }
}
