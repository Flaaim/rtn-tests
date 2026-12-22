"use client";

import { Button } from "@/components/ui/button";
import { CartItem, useCart } from "./cart-provider";
import { ShoppingCart, Check } from "lucide-react";

export function AddToCartButton({ item }: { item: CartItem }) {
  const { addItem, hasItem, setIsOpen } = useCart();
  const inCart = hasItem(item.productId);

  const handleClick = () => {
    if (inCart) {
      setIsOpen(true);
      return;
    }
    addItem(item);
    setIsOpen(true);
  };

  return (
    <Button onClick={handleClick} size="lg" variant={inCart ? "secondary" : "default"}>
      {inCart ? (
        <>
          <Check className="mr-2 h-4 w-4" />В корзине — перейти к оплате
        </>
      ) : (
        <>
          <ShoppingCart className="mr-2 h-4 w-4" />
          Купить за {item.amount} ₽
        </>
      )}
    </Button>
  );
}
