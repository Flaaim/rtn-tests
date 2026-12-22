"use client";

import { useCart } from "@/components/Product/Cart/cart-provider";
import React, { useState } from "react";
import { Sheet, SheetContent, SheetFooter, SheetHeader, SheetTitle } from "@/components/ui/sheet";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Trash2 } from "lucide-react";
import { createPaymentOrderAction } from "@/actions/course-answers/product";
import { toast } from "sonner";

export function CartSheet() {
  const { items, isOpen, setIsOpen, removeItem, totalAmount } = useCart();
  const [email, setEmail] = useState("");
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleCheckout = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!email.trim() || items.length === 0) return;

    setLoading(true);
    setError(null);
    try {
      const result = await createPaymentOrderAction({
        email: email.trim(),
        items: items.map((i) => i.productId),
      });

      if (result.ok && result.data) {
        window.location.assign(result.data.confirmationUrl);
        return;
      }

      toast.error("Произошла ошибка при формировании платежа!");
    } catch {
      setError("Ошибка сети. Проверьте подключение.");
    } finally {
      setLoading(false);
    }
  };

  return (
    <Sheet open={isOpen} onOpenChange={setIsOpen}>
      <SheetContent className="flex flex-col">
        <SheetHeader>
          <SheetTitle>Корзина ({items.length})</SheetTitle>
        </SheetHeader>

        {items.length === 0 ? (
          <p className="mt-8 text-sm text-muted-foreground">
            Корзина пуста. Добавьте нужные комплекты ответов.
          </p>
        ) : (
          <form
            onSubmit={handleCheckout}
            className="mt-4 flex flex-1 flex-col justify-between gap-6"
          >
            <ul className="space-y-3 overflow-y-auto">
              {items.map((item) => (
                <li
                  key={item.productId}
                  className="flex items-start justify-between gap-2 rounded-md border p-3"
                >
                  <div className="text-sm">
                    <p className="font-medium leading-snug">{item.name}</p>
                    <p className="mt-1 text-muted-foreground">{item.amount} ₽</p>
                  </div>
                  <Button
                    type="button"
                    variant="ghost"
                    size="icon"
                    onClick={() => removeItem(item.productId)}
                  >
                    <Trash2 className="h-4 w-4" />
                  </Button>
                </li>
              ))}
            </ul>

            <SheetFooter className="flex-col gap-3 sm:flex-col">
              <div className="flex justify-between text-base font-semibold">
                <span>Итого:</span>
                <span>{totalAmount} ₽</span>
              </div>

              <div className="space-y-1.5">
                <Input
                  type="email"
                  required
                  placeholder="Email для отправки ответов"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />
                <p className="text-xs text-muted-foreground">
                  Файлы с ответами придут на эту почту сразу после оплаты.
                </p>
              </div>

              {error && <p className="text-sm text-destructive">{error}</p>}

              <Button type="submit" className="w-full" size="lg" disabled={loading}>
                {loading ? "Переходим к оплате..." : `Оплатить ${totalAmount} ₽`}
              </Button>
            </SheetFooter>
          </form>
        )}
      </SheetContent>
    </Sheet>
  );
}
