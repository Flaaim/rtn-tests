"use client";

import React, { createContext, useContext, useState, useSyncExternalStore } from "react";

export interface CartItem {
  productId: string;
  name: string;
  amount: number;
}

interface CartContextValue {
  items: CartItem[];
  isOpen: boolean;
  setIsOpen: (open: boolean) => void;
  addItem: (item: CartItem) => void;
  removeItem: (productId: string) => void;
  clearCart: () => void;
  hasItem: (productId: string) => boolean;
  totalAmount: number;
}

const STORAGE_KEY = "rtn_answers_cart";
const CART_EVENT = "rtn-cart-updated";
const EMPTY_ITEMS: CartItem[] = [];

// Кэшируем распарсенный массив, чтобы getSnapshot возвращал ту же ссылку при неизменных данных
let cachedRaw: string | null = null;
let cachedItems: CartItem[] = EMPTY_ITEMS;

function getSnapshot(): CartItem[] {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (raw === cachedRaw) {
      return cachedItems;
    }
    cachedRaw = raw;
    cachedItems = raw ? (JSON.parse(raw) as CartItem[]) : EMPTY_ITEMS;
    return cachedItems;
  } catch {
    localStorage.removeItem(STORAGE_KEY);
    cachedRaw = null;
    cachedItems = EMPTY_ITEMS;
    return EMPTY_ITEMS;
  }
}

function getServerSnapshot(): CartItem[] {
  return EMPTY_ITEMS;
}

function subscribe(callback: () => void): () => void {
  const onStorage = (e: StorageEvent) => {
    if (e.key === STORAGE_KEY) callback();
  };
  window.addEventListener("storage", onStorage);
  window.addEventListener(CART_EVENT, callback);

  return () => {
    window.removeEventListener("storage", onStorage);
    window.removeEventListener(CART_EVENT, callback);
  };
}

function saveItems(nextItems: CartItem[]): void {
  const raw = JSON.stringify(nextItems);
  localStorage.setItem(STORAGE_KEY, raw);
  cachedRaw = raw;
  cachedItems = nextItems;
  window.dispatchEvent(new Event(CART_EVENT));
}

const CartContext = createContext<CartContextValue | null>(null);

export function CartProvider({ children }: { children: React.ReactNode }) {
  const items = useSyncExternalStore(subscribe, getSnapshot, getServerSnapshot);
  const [isOpen, setIsOpen] = useState(false);

  const addItem = (item: CartItem) => {
    const current = getSnapshot();
    if (current.some((i) => i.productId === item.productId)) return;
    saveItems([...current, item]);
  };

  const removeItem = (productId: string) => {
    saveItems(getSnapshot().filter((i) => i.productId !== productId));
  };

  const clearCart = () => {
    saveItems([]);
  };

  const hasItem = (productId: string) =>
    items.some((i) => i.productId === productId);

  const totalAmount = items.reduce((sum, item) => sum + item.amount, 0);

  return (
    <CartContext.Provider
      value={{
        items,
        isOpen,
        setIsOpen,
        addItem,
        removeItem,
        clearCart,
        hasItem,
        totalAmount,
      }}
    >
      {children}
    </CartContext.Provider>
  );
}

export function useCart() {
  const ctx = useContext(CartContext);
  if (!ctx) throw new Error("useCart must be used within CartProvider");
  return ctx;
}
