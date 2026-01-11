<?php

class CartItem
{
    private Product $product;
    private int $quantity;
    
    public function __construct(Product $product, int $quantity) {
        
    $this->product = $product;
    $this->quantity = $quantity;
    }

    public function getProduct() : Product {
        return $this->product;
    }
    
    public function getQuantity() : int {
        return $this->quantity;
    }

    public function setQuantity(int $quantity = 1) {
        $this->quantity = $quantity;
    }

    public function increaseQuantity($quantity = 1)
    {
        $j = $this->getProduct()->getAvailableQuantity();
        if($this->getQuantity() + $quantity > $j){
            throw new Exception("this quantity is greater than the aviable quantity {$j}");
        };
        $this->quantity += $quantity;
    }

    public function decreaseQuantity($quantity)
    {
        if($this->getQuantity() - $quantity > 1){
            throw new Exception("the quantity must be greater or equal to 1");
        };
        $this->quantity -= $quantity;
    }


}