"use client";

import { usePathname, useRouter, useSearchParams } from "next/navigation";
import React, { useTransition } from "react";

const items: StatusSelectProps[] = [
  { label: "Черновик", value: "draft" },
  { label: "Архив", value: "archived" },
  { label: "Активен", value: "active" },
];

interface StatusSelectProps {
  label: string;
  value: string;
}

export default function StatusSelect() {
  const searchParams = useSearchParams();
  const pathname = usePathname();
  const { replace } = useRouter();
  const [isPending, startTransition] = useTransition();

  const currentStatus = searchParams.get("status") || "";

  const handleChange = (e: React.ChangeEvent<HTMLSelectElement>) => {
    const newStatus = e.target.value;
    const params = new URLSearchParams(searchParams.toString());

    if (newStatus) {
      params.set("status", newStatus);
    } else {
      params.delete("status");
    }

    params.set("page", "1");

    startTransition(() => {
      replace(`${pathname}?${params.toString()}`, { scroll: false });
    });
  };

  return (
    <select
      id="status"
      value={currentStatus}
      onChange={handleChange}
      disabled={isPending}
      className="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50"
    >
      <option value="" defaultChecked={true}>
        -- Выберите статус --
      </option>
      {items.map((status) => (
        <option key={status.value} value={status.value}>
          {status.label}
        </option>
      ))}
    </select>
  );
}
