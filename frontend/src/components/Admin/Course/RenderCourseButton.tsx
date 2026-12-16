"use client";

import React, { useTransition } from "react";
import { useRouter } from "next/navigation";
import { Button } from "@/components/ui/button";
import { renderCourseAction } from "@/actions/testing/course";
import { toast } from "sonner";
import { Loader2, Save } from "lucide-react";

interface RenderCourseButtonProps {
  id: string;
}

export default function RenderCourseButton({ id }: RenderCourseButtonProps) {
  const router = useRouter();
  const [isPending, startTransition] = useTransition();

  const handleRender = () => {
    startTransition(async () => {
      const result = await renderCourseAction(id);

      if (!result.ok) {
        toast.error(result.error ?? "Ошибка при рендере курса");
        return;
      }

      toast.success("Курс успешно сохранен в файл!");
      router.refresh();
    });
  };

  return (
    <Button
      type="button"
      onClick={handleRender}
      disabled={isPending}
      className="w-auto cursor-pointer"
    >
      {isPending ? (
        <>
          <Loader2 className="mr-2 h-4 w-4 animate-spin" />
          Загрузка...
        </>
      ) : (
        <>
          <Save className="mr-2 h-4 w-4" />
          Рендер
        </>
      )}
    </Button>
  );
}
