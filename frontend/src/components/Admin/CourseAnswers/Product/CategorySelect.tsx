"use client";

import React, { useTransition } from "react";
import { usePathname, useRouter, useSearchParams } from "next/navigation";

interface CategorySelectProps {
  items: { categoryId: string; name: string; isLeaf: boolean }[];
}

export default function CategorySelect({ items }: CategorySelectProps) {
  const searchParams = useSearchParams();
  const pathname = usePathname();
  const { replace } = useRouter();
  const [isPending, startTransition] = useTransition();

  const currentCategoryId = searchParams.get("categoryId") || "";

  const handleChange = (e: React.ChangeEvent<HTMLSelectElement>) => {
    const newCategory = e.target.value;
    const params = new URLSearchParams(searchParams.toString());

    if (newCategory) {
      params.set("categoryId", newCategory);
    } else {
      params.delete("categoryId");
    }

    params.set("page", "1");

    startTransition(() => {
      replace(`${pathname}?${params.toString()}`, { scroll: false });
    });
  };

  return (
    <select
      id="categoryId"
      value={currentCategoryId}
      onChange={handleChange}
      disabled={isPending}
      className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50"
    >
      <option value="" defaultChecked={true}>
        -- Выберите категорию --
      </option>
      <option value="none">Без категории</option>
      {items.map((cat) => (
        <option
          key={cat.categoryId}
          value={cat.categoryId}
          disabled={!cat.isLeaf} // ❗️ Отключаем выбор, если есть дочерние элементы
          className={!cat.isLeaf ? "font-bold text-muted-foreground bg-muted/20" : ""}
        >
          {cat.name}
        </option>
      ))}
    </select>
  );
}
