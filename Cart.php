<?php


class Cart
{
    /**
     * @var CartItem[]
     */
    private array $items = [];

    public function getItems(){
        return $this->items;
    }

    public function setItems(CartItem $cartItem){
        $this->items[] = $cartItem;
    }

    // TODO Generate getters and setters of properties

    /**
     * Add Product $product into cart. If product already exists inside cart
     * it must update quantity.
     * This must create CartItem and return CartItem from method
     * Bonus: $quantity must not become more than whatever
     * is $availableQuantity of the Product
     *
     * @param Product $product
     * @param int $quantity
     * @return CartItem
     */


    private function findCartItem(int $productId): ?CartItem
    {
        foreach ($this->items as $item) {
            if ($item->getProduct()->getId() === $productId) {
                return $item;
            }
        }
        return null;
    }
    
    public function addProduct(Product $product, int $quantity): CartItem 
    {

        //TODO Implement method
        $cartItem = $this->findCartItem($product->getId());
        if($cartItem){
            $cartItem->increaseQuantity($quantity);   
        }else{
            $cartItem = new CartItem($product, $quantity);

            $this->items[] = $cartItem;
        }
        return $cartItem;
    }

    /**
     * Remove product from cart
     *
     * @param Product $product
     */
    public function removeProduct(Product $product)
    {
        //TODO Implement method
    }

    /**
     * This returns total number of products added in cart
     *
     * @return int
     */
    public function getTotalQuantity(): int
    {
        //TODO Implement method
        $total = 0;
        foreach($this->items as $t){
            $total += $t->getQuantity();
        }
        return $total;
    }

    /**
     * This returns total price of products added in cart
     *
     * @return float
     */
    public function getTotalSum(): float
    {
        //TODO Implement method
        $total = 0;
        foreach ($this->items as $t){
            $total += ($t->getProduct()->getPrice() * $t->getQuantity());
        }
        return $total;
    }
}
