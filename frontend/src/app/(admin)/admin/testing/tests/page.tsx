import AdminBreadcrumbs from "@/components/Admin/AdminBreadcrumbs";
import { fetchTestsPaginatedAction } from "@/actions/testing/test";
import { AlertCircle } from "lucide-react";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import Link from "next/link";
import Pagination from "@/components/Pagination/Pagination";
import { TestItem } from "@/interfaces/test.interface";
import AddTestDialog from "@/components/Admin/Testing/Test/AddTestDialog";
import TestStatusControl from "@/components/Admin/Domain/Test/TestStatusControl";
import RemoveTestDialog from "@/components/Admin/Testing/Test/RemoveTestDialog";
import { fetchCategoryToSelectOption, fetchCategoryTreeAction } from "@/actions/testing/category";
import TestSearch from "@/components/Admin/Testing/Test/TestSearch";
import { CategorySelectOption } from "@/interfaces/category.interface";
import CategorySelect from "@/components/Admin/Testing/Test/CategorySelect";
import StatusSelect from "@/components/Admin/Testing/Test/StatusSelect";

function flattenCategories(
  categories: CategorySelectOption[],
  level = 0
): { categoryId: string; name: string; isLeaf: boolean }[] {
  let result: { categoryId: string; name: string; isLeaf: boolean }[] = [];

  for (const cat of categories) {
    const hasChildren = cat.children && cat.children.length > 0;
    const prefix = level > 0 ? "— ".repeat(level) : "";

    result.push({
      categoryId: cat.categoryId,
      name: `${prefix}${cat.name}`,
      isLeaf: !hasChildren, // Если нет детей, значит это конечная категория (лист)
    });

    if (hasChildren) {
      result = result.concat(flattenCategories(cat.children || [], level + 1));
    }
  }

  return result;
}

interface AdminTestsPageProps {
  searchParams: Promise<{
    page?: string;
    perPage?: string;
    q?: string;
    categoryId?: string;
    status?: string;
  }>;
}

export default async function AdminTestsPage({ searchParams }: AdminTestsPageProps) {
  const params = await searchParams;
  const currentPage = Number((await params).page) || 1;
  const perPage = Number((await params).perPage) || 15;
  const search = String((await params).q || "");
  const categoryId = String((await params).categoryId || "");
  const status = String((await params).status || "");

  const [result, categoriesResult, categoriesSelect] = await Promise.all([
    fetchTestsPaginatedAction(currentPage, perPage, search, categoryId, status),
    fetchCategoryTreeAction(),
    fetchCategoryToSelectOption(),
  ]);

  if (!result.ok || !result.data) {
    return (
      <div className="space-y-6">
        <AdminBreadcrumbs items={[{ title: "Тесты" }]} />
        <div className="flex items-center justify-between">
          <h1 className="text-3xl font-bold">Тесты</h1>
        </div>
        <div className="mx-auto max-w-4xl p-4 md:p-8">
          <div className="flex min-h-[40vh] flex-col items-center justify-center space-y-4 text-center">
            <div className="flex size-16 items-center justify-center rounded-full bg-destructive/10 text-destructive">
              <AlertCircle className="size-8" />
            </div>
            <h2 className="text-xl font-semibold">Не удалось загрузить тесты</h2>
            <p className="text-sm text-muted-foreground">
              {result.error ?? "Произошла непредвиденная ошибка"}
            </p>
          </div>
        </div>
      </div>
    );
  }

  const categoriesTree = categoriesResult.ok && categoriesResult.data ? categoriesResult.data : [];
  const categories = categoriesSelect.ok && categoriesSelect.data ? categoriesSelect.data : [];

  const flattenCat = flattenCategories(categories);

  return (
    <div className="space-y-6">
      <AdminBreadcrumbs items={[{ title: "Тесты" }]} />
      <div className="flex items-center justify-between">
        <h1 className="text-3xl font-bold">Тесты</h1>
        <AddTestDialog categories={categoriesTree} />
      </div>
      <div className="flex gap-1">
        <TestSearch />
        <CategorySelect items={flattenCat} />
        <StatusSelect />
      </div>
      <div className="rounded-md border bg-white">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Название</TableHead>
              <TableHead>Шифр</TableHead>
              <TableHead>Создан</TableHead>
              <TableHead>Статус</TableHead>
              <TableHead>Категория</TableHead>
              <TableHead>Удалить</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {result.data.items.length === 0 ? (
              <TableRow>
                <TableCell colSpan={5} className="text-muted-foreground">
                  Тесты отсутствуют...
                </TableCell>
              </TableRow>
            ) : (
              result.data.items.map((test: TestItem) => (
                <TableRow key={test.testId}>
                  <TableCell className="font-medium min-w-0 max-w-[300px] truncate">
                    <Link href={`/admin/testing/tests/${test.testId}`} className="hover:underline">
                      {test.name}
                    </Link>
                  </TableCell>
                  <TableCell className="font-medium">{test.cipher}</TableCell>
                  <TableCell className="font-medium">
                    {new Date(test.createdAt).toLocaleDateString("ru-RU")}
                  </TableCell>
                  <TableCell>
                    <TestStatusControl id={test.testId} initialStatus={test.status} />
                  </TableCell>
                  <TableCell className="font-medium">{test.categoryName}</TableCell>
                  <TableCell>
                    <RemoveTestDialog id={test.testId} />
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
        baseUrl="/admin/testing/tests"
      />
    </div>
  );
}
