import { fetchCoursesPaginatedAction } from "@/actions/testing/course";
import AdminBreadcrumbs from "@/components/Admin/AdminBreadcrumbs";
import { AlertCircle } from "lucide-react";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { CourseItem } from "@/interfaces/course.interface";
import Pagination from "@/components/Pagination/Pagination";
import CourseSearch from "@/components/Admin/Course/CourseSearch";
import Link from "next/link";
import CourseStatusBadge from "@/components/Admin/Domain/Course/CourseStatusBadge";
import RemoveCourseDialog from "@/components/Admin/Course/RemoveCourseDialog";
import AddCourseDialog from "@/components/Admin/Course/AddCourseDialog";

interface AdminCoursesPageProps {
  searchParams: Promise<{ page?: string; perPage?: string; q?: string }>;
}

export default async function AdminCoursesPage({ searchParams }: AdminCoursesPageProps) {
  const currentPage = Number((await searchParams).page) || 1;
  const perPage = Number((await searchParams).perPage) || 15;
  const search = String((await searchParams).q || "");

  const result = await fetchCoursesPaginatedAction(currentPage, perPage, search);

  const formattedDate = (date: Date | string) => {
    return new Date(date).toLocaleString("ru-RU", {
      day: "2-digit",
      month: "2-digit",
      year: "numeric",
    });
  };

  if (!result.ok || !result.data) {
    return (
      <div className="space-y-6">
        <AdminBreadcrumbs items={[{ title: "Курсы" }]} />
        <div className="flex items-center justify-between">
          <h1 className="text-3xl font-bold">Курсы</h1>
        </div>
        <div className="mx-auto max-w-4xl p-4 md:p-8">
          <div className="flex min-h-[40vh] flex-col items-center justify-center space-y-4 text-center">
            <div className="flex size-16 items-center justify-center rounded-full bg-destructive/10 text-destructive">
              <AlertCircle className="size-8" />
            </div>
            <h2 className="text-xl font-semibold">Не удалось загрузить курсы</h2>
            <p className="text-sm text-muted-foreground">
              {result.error ?? "Произошла непредвиденная ошибка"}
            </p>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <AdminBreadcrumbs items={[{ title: "Курсы" }]} />
      <div className="flex items-center justify-between">
        <h1 className="text-3xl font-bold">Курсы</h1>
        <AddCourseDialog />
      </div>
      <CourseSearch />
      <div className="rounded-md border bg-white">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Название</TableHead>
              <TableHead>Шифр</TableHead>
              <TableHead>Создан</TableHead>
              <TableHead>Статус</TableHead>
              <TableHead>Продукт</TableHead>
              <TableHead>Удалить</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {result.data.items.length === 0 ? (
              <TableRow>
                <TableCell colSpan={5} className="text-muted-foreground">
                  Курсы отсутсвуют...
                </TableCell>
              </TableRow>
            ) : (
              result.data.items.map((course: CourseItem) => (
                <TableRow key={course.courseId}>
                  <TableCell className="font-medium min-w-0 max-w-[300px] truncate">
                    <Link
                      href={`/admin/testing/courses/${course.courseId}`}
                      className="hover:underline"
                    >
                      {course.name}
                    </Link>
                  </TableCell>
                  <TableCell className="font-medium">{course.cipher}</TableCell>
                  <TableCell className="font-medium">{formattedDate(course.createdAt)}</TableCell>
                  <TableCell className="font-medium">
                    <CourseStatusBadge status={course.status} />
                  </TableCell>
                  <TableCell>
                    {course.product ? (
                      <div>
                        <Link href={`/admin/course-answers/products/${course.product.productId}`}>
                          {course.product.amount ?? "-"} | {formattedDate(course.product.addedAt)}
                        </Link>
                      </div>
                    ) : (
                      "Не добавлен"
                    )}
                  </TableCell>
                  <TableCell>
                    <RemoveCourseDialog id={course.courseId} />
                  </TableCell>
                </TableRow>
              ))
            )}
          </TableBody>
        </Table>
      </div>
      <Pagination
        currentPage={currentPage}
        totalPages={result.data.totalPages}
        baseUrl="/admin/testing/courses"
      />
    </div>
  );
}
