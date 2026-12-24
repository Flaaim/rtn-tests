import { fetchOrdersPagination } from "@/actions/course-answers/order";
import AdminBreadcrumbs from "@/components/Admin/AdminBreadcrumbs";
import { AlertCircle } from "lucide-react";
import { ListOrdersDTO, OrderDTO } from "@/interfaces/course-answers/order.interface";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import Link from "next/link";
import OrderStatusBadge from "@/components/Admin/Domain/CourseAnswers/Order/OrderStatusBadge";

interface AdminOrdersPageProps {
  searchParams: Promise<{ page?: string; perPage?: string }>;
}

export default async function AdminOrdersPage({ searchParams }: AdminOrdersPageProps) {
  const currentPage = Number((await searchParams).page) || 1;
  const perPage = Number((await searchParams).perPage) || 15;
  const result = await fetchOrdersPagination(currentPage, perPage);

  if (!result.ok || !result.data) {
    return (
      <div className="space-y-6">
        <AdminBreadcrumbs items={[{ title: "Заказы" }]} />
        <div className="flex items-center justify-between">
          <h1 className="text-3xl font-bold">Заказы</h1>
        </div>
        <div className="mx-auto max-w-4xl p-4 md:p-8">
          <div className="flex min-h-[40vh] flex-col items-center justify-center space-y-4 text-center">
            <div className="flex size-16 items-center justify-center rounded-full bg-destructive/10 text-destructive">
              <AlertCircle className="size-8" />
            </div>
            <h2 className="text-xl font-semibold">Не удалось загрузить заказы</h2>
            <p className="text-sm text-muted-foreground">
              {result.error ?? "Произошла непредвиденная ошибка"}
            </p>
          </div>
        </div>
      </div>
    );
  }

  const paginatedOrders: ListOrdersDTO = result.data;
  const orders = paginatedOrders.items;

  return (
    <div className="space-y-6">
      <AdminBreadcrumbs items={[{ title: "Заказы" }]} />
      <div className="flex items-center justify-between">
        <h1 className="text-3xl font-bold">Заказы</h1>
      </div>
      <div className="rounded-md border bg-white">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Id</TableHead>
              <TableHead>Email</TableHead>
              <TableHead>Статус</TableHead>
              <TableHead>Дата создания</TableHead>
              <TableHead>Пользователь</TableHead>
              <TableHead>Быстрые действия</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {orders.map((order: OrderDTO) => (
              <TableRow key={order.id}>
                <TableCell className="font-medium">
                  <Link
                    href={`/admin/course-answers/orders/${order.id}`}
                    className="hover:underline"
                  >
                    {order.id}
                  </Link>
                </TableCell>
                <TableCell className="font-medium">{order.email}</TableCell>
                <TableCell className="font-medium">
                  <OrderStatusBadge status={order.status} />
                </TableCell>
                <TableCell className="font-medium">
                  {new Date(order.createdAt).toLocaleDateString("ru-RU")}
                </TableCell>
                <TableCell className="font-medium min-w-0 max-w-[250px] truncate">
                  {order.userId}
                </TableCell>
                <TableCell className="font-medium"></TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </div>
    </div>
  );
}
