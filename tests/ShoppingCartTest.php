<?php
declare(strict_types=1);

namespace Tests;

use App\ShoppingCart;
use PHPUnit\Framework\TestCase;

class ShoppingCartTest extends TestCase {
  public function testSubtotalIsCalculatedCorrectly(): void {
    $cart = new ShoppingCart(0.10);
    $cart->addItem("Book", 20.00);
    $cart->addItem("Pen", 5.00);

    $this->assertEquals(25.00, $cart->getSubtotal());
  }

  public function testTotalIncludesTax(): void {
    $cart = new ShoppingCart(0.10);
    $cart->addItem("Book", 20.00);

    $this->assertEquals(22.00, $cart->getTotal());
  }

  public function testCannotAddItemWithNegativePrice(): void {
    $this->expectException(\InvalidArgumentException::class);
    $cart = new ShoppingCart(0.10);
    $cart->addItem("Hack", -5.00);
  }
}
