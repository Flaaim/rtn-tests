import { Badge } from "@/components/ui/badge";

export const STATUS_CONFIG: Record<string, { label: string; className: string }> = {
  draft: {
    label: "Черновик",
    className: "bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-50",
  },
  archived: {
    label: "Архив",
    className: "bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-50",
  },
  active: {
    label: "Активен",
    className: "bg-sky-50 text-sky-700 border-sky-200 hover:bg-sky-50",
  },
};

export interface ProductStatusBadgeProps {
  status: string;
}
export default function ProductStatusBadge({ status }: ProductStatusBadgeProps) {
  const config = STATUS_CONFIG[status];

  if (config) {
    return (
      <Badge variant="outline" className={config.className}>
        {config.label}
      </Badge>
    );
  }

  return <Badge variant="outline">{status}</Badge>;
}
