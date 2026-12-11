<?php 
declare(strict_types=1);

namespace App;

class ShoppingCart {
  private array $items = [];

  private float $taxRate;

  public function __construct(float $taxRate) {
    $this->taxRate = $taxRate;
  }

  public function addItem(string $name, float $price): void {
    if ($price < 0) {
      throw new \InvalidArgumentException("Price cannot be negative.");
    }
    $this->items[] = ['name' => $name, 'price' => $price];
  }

  public function getSubtotal(): float {
    $subtotal = 0.0;
    foreach ($this->items as $item) {
      $subtotal += $item['price'];
    }
    return $subtotal;
  }

  public function getTotal(): float {
    $subtotal = $this->getSubtotal();
    $tax = $subtotal * $this->taxRate;
    return $subtotal + $tax;
  }
}
