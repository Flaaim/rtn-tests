"use client";

import { ShoppingCart } from "lucide-react";
import { Button } from "@/components/ui/button";
import { useCart } from "@/components/Product/Cart/cart-provider";

export function CartButton() {
  const { items, setIsOpen } = useCart();

  return (
    <Button variant="outline" size="sm" className="relative" onClick={() => setIsOpen(true)}>
      <ShoppingCart className="h-4 w-4" />
      <span className="ml-2 hidden sm:inline">Корзина</span>
      {items.length > 0 && (
        <span className="ml-1.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-primary px-1 text-xs font-medium text-primary-foreground">
          {items.length}
        </span>
      )}
    </Button>
  );
}
