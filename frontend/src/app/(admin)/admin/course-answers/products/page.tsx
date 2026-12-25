import { fetchProductsPaginationAction } from "@/actions/course-answers/product";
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
import Link from "next/link";
import Pagination from "@/components/Pagination/Pagination";
import { ProductDTO } from "@/interfaces/course-answers/product.interface";
import RemoveProductDialog from "@/components/Admin/CourseAnswers/Product/RemoveProductDialog";
import ProductSearch from "@/components/Admin/CourseAnswers/Product/ProductSearch";
import { fetchCategoryToSelectOption } from "@/actions/course-answers/category";
import CategorySelect from "@/components/Admin/CourseAnswers/Product/CategorySelect";
import { CategorySelectOption } from "@/interfaces/course-answers/category.interface";
import StatusSelect from "@/components/Admin/CourseAnswers/Product/StatusSelect";
import ProductStatusControl from "@/components/Admin/Domain/CourseAnswers/Product/ProductStatusControl";

interface AdminProductsPageProps {
  searchParams: Promise<{
    page?: string;
    perPage?: string;
    q?: string;
    categoryId?: string;
    onlyWithoutCategory?: string;
    status?: string;
  }>;
}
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

export default async function AdminProductsPage({ searchParams }: AdminProductsPageProps) {
  const params = await searchParams;
  const currentPage = Number((await params).page) || 1;
  const perPage = Number((await params).perPage) || 15;
  const search = String((await params).q || "");
  const categoryId = String((await params).categoryId || "");
  const status = String((await params).status || "");

  const [result, categoriesResult] = await Promise.all([
    fetchProductsPaginationAction(currentPage, perPage, search, categoryId, status),
    fetchCategoryToSelectOption(),
  ]);

  if (!result.ok || !result.data) {
    return (
      <div className="space-y-6">
        <AdminBreadcrumbs items={[{ title: "Продукты" }]} />
        <div className="flex items-center justify-between">
          <h1 className="text-3xl font-bold">Продукты</h1>
        </div>
        <div className="mx-auto max-w-4xl p-4 md:p-8">
          <div className="flex min-h-[40vh] flex-col items-center justify-center space-y-4 text-center">
            <div className="flex size-16 items-center justify-center rounded-full bg-destructive/10 text-destructive">
              <AlertCircle className="size-8" />
            </div>
            <h2 className="text-xl font-semibold">Не удалось загрузить продукты</h2>
            <p className="text-sm text-muted-foreground">
              {result.error ?? "Произошла непредвиденная ошибка"}
            </p>
          </div>
        </div>
      </div>
    );
  }

  const paginatedProducts = result.data;
  const products = result.data.items;
  const categories = categoriesResult.ok && categoriesResult.data ? categoriesResult.data : [];

  const flattenCat = flattenCategories(categories);

  return (
    <div className="space-y-6">
      <AdminBreadcrumbs items={[{ title: "Продукты" }]} />
      <div className="flex items-center justify-between">
        <h1 className="text-3xl font-bold">Продукты</h1>
      </div>
      <div className="flex gap-1">
        <ProductSearch />
        <CategorySelect items={flattenCat} />
        <StatusSelect />
      </div>

      <div className="rounded-md border bg-white">
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>Название</TableHead>
              <TableHead>Шифр</TableHead>
              <TableHead>Стоимость</TableHead>
              <TableHead>Статус</TableHead>
              <TableHead>Категория</TableHead>
              <TableHead>Дата добавления</TableHead>
              <TableHead>Быстрые действия</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {products.map((product: ProductDTO) => (
              <TableRow key={product.productId}>
                <TableCell className="font-medium min-w-0 max-w-[250px] truncate">
                  <Link
                    href={`/admin/course-answers/products/${product.productId}`}
                    className="hover:underline"
                  >
                    {product.name}
                  </Link>
                </TableCell>
                <TableCell className="font-medium">{product.cipher}</TableCell>
                <TableCell className="font-medium">{product?.amount ?? "-"}</TableCell>
                <TableCell>
                  <ProductStatusControl id={product.productId} initialStatus={product.status} />
                </TableCell>
                <TableCell className="font-medium min-w-0 max-w-[300px] truncate">
                  {product.categoryName}
                </TableCell>
                <TableCell className="font-medium">
                  {new Date(product.addedAt).toLocaleDateString("ru-RU")}
                </TableCell>
                <TableCell>
                  <RemoveProductDialog id={product.productId} />
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </div>
      <Pagination
        currentPage={currentPage}
        totalPages={paginatedProducts.totalPages}
        baseUrl="/admin/course-answers/products"
      />
    </div>
  );
}
