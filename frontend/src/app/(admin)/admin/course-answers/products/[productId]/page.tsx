import { fetchProductAction } from "@/actions/course-answers/product";
import { ProductFull } from "@/interfaces/course-answers/product.interface";
import AdminBreadcrumbs from "@/components/Admin/AdminBreadcrumbs";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { PUBLIC_ASSETS_URL } from "@/app/api";
import ChangeAmountProductDialog from "@/components/Admin/CourseAnswers/Product/ChangeAmountProductDialog";
import SendProductDialog from "@/components/Admin/CourseAnswers/Product/SendProductDialog";
import ChangeCategoryProductDialog from "@/components/Admin/CourseAnswers/Product/ChangeCategoryProductDialog";
import { fetchCategoryTreeAction } from "@/actions/course-answers/category";
import ProductStatusControl from "@/components/Admin/Domain/CourseAnswers/Product/ProductStatusControl";
import RenameProductDialog from "@/components/Admin/CourseAnswers/Product/RenameProductDialog";

interface ProductOverviewPageProps {
  params: Promise<{ productId: string }>;
}

export default async function ProductOverviewPage({ params }: ProductOverviewPageProps) {
  const { productId } = await params;

  const [result, categoriesResult] = await Promise.all([
    fetchProductAction(productId),
    fetchCategoryTreeAction(),
  ]);

  if (!result.ok || !result.data) {
    return null;
  }

  const product: ProductFull = result.data;

  const categoriesTree = categoriesResult.ok && categoriesResult.data ? categoriesResult.data : [];

  const currentCategory = product.category;

  const items = [
    { title: "Продукты", href: "/admin/course-answers/products" },
    { title: product.cipher },
  ];

  const formattedDate = new Date(product.addedAt).toLocaleString("ru-RU", {
    day: "2-digit",
    month: "2-digit",
    year: "numeric",
  });

  const pdfUrl = product
    ? `${PUBLIC_ASSETS_URL}${process.env.NEXT_PUBLIC_COURSE_ANSWERS}${product.filePath}`
    : "#";

  return (
    <div className="space-y-6">
      <AdminBreadcrumbs items={items} />
      <div className="flex items-center justify-between">
        <h1 className="text-3xl font-bold">Продукт: {product.name}</h1>
        <div>
          <Button size="sm" className="w-fit">
            <a href={pdfUrl} target="_blank" rel="noopener noreferrer">
              Посмотреть PDF
            </a>
          </Button>
        </div>
        <div>
          <SendProductDialog id={product.productId} />
        </div>
      </div>
      <div className="space-y-6">
        <Card>
          <CardHeader>
            <div className="grid grid-cols-2 gap-4 items-center">
              <CardTitle>Продукт: {product.name}</CardTitle>
              <div className="justify-self-end">
                <RenameProductDialog
                  id={product.productId}
                  name={product.name}
                  cipher={product.cipher}
                />
              </div>
            </div>
          </CardHeader>
          <CardContent className="space-y-4 text-sm">
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <p className="text-muted-foreground font-medium">Id</p>
                <p className="font-mono">{product.productId}</p>
              </div>
              <div>
                <p className="text-muted-foreground font-medium">Шифр</p>
                <p className="font-mono">{product.cipher}</p>
              </div>
              <div>
                <p className="text-muted-foreground font-medium">Курс Id</p>
                <p className="font-mono">{product.courseId}</p>
              </div>
              <div>
                <p className="text-muted-foreground font-medium">Стоимость</p>
                <p className="font-mono">
                  {product?.amount ?? "-"}
                  <ChangeAmountProductDialog id={product.productId} amount={product.amount} />
                </p>
              </div>
              <div>
                <p className="text-muted-foreground font-medium">Путь к файлу</p>
                <p className="font-mono">{product.filePath}</p>
              </div>
              <div>
                <p className="text-muted-foreground font-medium">Дата добавления</p>
                <p className="font-mono">{formattedDate}</p>
              </div>
            </div>

            <div className="grid grid-cols-2 sm:grid-cols-2">
              <div>
                <p className="text-muted-foreground font-medium">Категория:</p>
                <p className="font-mono">{currentCategory?.name ?? "Без категории"}</p>
                <ChangeCategoryProductDialog
                  productId={product.productId}
                  currentCategory={currentCategory}
                  categories={categoriesTree}
                />
              </div>
              <div>
                <p className="text-muted-foreground font-medium">Статус</p>
                <ProductStatusControl id={product.productId} initialStatus={product.status} />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  );
}
