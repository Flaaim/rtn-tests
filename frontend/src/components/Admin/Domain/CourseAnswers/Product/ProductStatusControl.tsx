"use client";

import { useState, useTransition } from "react";
import { toast } from "sonner";
import { TableCell } from "@/components/ui/table";
import { Switch } from "@/components/ui/switch";
import { updateProductStatusAction } from "@/actions/course-answers/product";
import ProductStatusBadge from "@/components/Admin/Domain/CourseAnswers/Product/ProductStatusBadge";

const STATUS_CONFIG: Record<string, boolean> = {
  active: true,
  archived: false,
};

interface SwitchStatusProps {
  id: string;
  initialStatus: string;
}

export default function ProductStatusControl({ id, initialStatus }: SwitchStatusProps) {
  const [isPending, startTransition] = useTransition();

  const [currentStatus, setCurrentStatus] = useState<string>(initialStatus);
  const isChecked = STATUS_CONFIG[currentStatus] ?? false;

  const handleToggle = (nextChecked: boolean) => {
    const nextStatus = nextChecked ? "active" : "archived";
    setCurrentStatus(nextStatus);

    startTransition(async () => {
      const result = await updateProductStatusAction(id, nextChecked);

      if (!result.ok) {
        toast.error("Ошибка при обновлении статуса");
        setCurrentStatus(initialStatus);
      }
    });
  };

  return (
    <>
      <TableCell className="font-medium">
        <ProductStatusBadge status={currentStatus} />
      </TableCell>
      <TableCell>
        <div className="flex items-center gap-2">
          <Switch
            id={`switch-${id}`}
            checked={isChecked}
            disabled={isPending}
            onCheckedChange={handleToggle}
          />
          {isPending && (
            <span className="text-sm text-muted-foreground animate-pulse">Обновление...</span>
          )}
        </div>
      </TableCell>
    </>
  );
}
