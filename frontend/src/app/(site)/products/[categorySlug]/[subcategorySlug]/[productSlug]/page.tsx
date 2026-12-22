import { ProductPublicDTO } from "@/interfaces/course-answers/product.interface";
import { fetchPublicProductBySlugAction } from "@/actions/course-answers/product";
import { notFound } from "next/navigation";
import { fetchPublicCategoryTreeAction } from "@/actions/course-answers/category";
import { AddToCartButton } from "@/components/Product/Cart/AddToCartButton";

interface ProductSlugPageProps {
  params: Promise<{ categorySlug: string; subcategorySlug: string; productSlug: string }>;
}

export async function generateMetadata({ params }: ProductSlugPageProps) {
  const { productSlug } = await params;

  try {
    const result = await fetchPublicProductBySlugAction(productSlug);
    if (!result.ok || !result.data) {
      return {
        title: "Сервис недоступен",
        description: "Не удалось загрузить данные ответов.",
      };
    }
    const product: ProductPublicDTO = result.data;
    return {
      title: `Ответы на тестирование: ${product.name}`,
      description: `Ответы на вопросы тестирования ${product.name}`,
    };
  } catch (error) {
    console.error(`Ошибка загрузки метаданных  ${productSlug}:`, error);
    return {
      title: "Ответы не найдены.",
      description: "Запрашиваемые ответы не существуют.",
    };
  }
}

export default async function ProductSlugPage({ params }: ProductSlugPageProps) {
  const { categorySlug, subcategorySlug, productSlug } = await params;

  const [treeResult, productResult] = await Promise.all([
    fetchPublicCategoryTreeAction(),
    fetchPublicProductBySlugAction(productSlug),
  ]);

  if (!treeResult.ok || !treeResult.data || !productResult.ok || !productResult.data) {
    notFound();
  }

  const parentCategory = treeResult.data?.find((c) => c.slug === categorySlug);
  const subcategory = parentCategory?.children?.find((c) => c.slug === subcategorySlug);

  if (!parentCategory || !subcategory) {
    notFound();
  }

  const product: ProductPublicDTO = productResult.data;

  return (
    <main className="mx-auto max-w-4xl px-4 py-8">
      <nav className="mb-4 text-sm text-muted-foreground">
        {parentCategory.name} / {subcategory.name}
      </nav>

      <div className="rounded-xl border bg-card p-6 shadow-sm">
        <h1 className="text-2xl font-bold tracking-tight">{product.name}</h1>

        {/* Если в ProductPublicDTO есть описание, шифр или кол-во вопросов — выведите их здесь */}
        <div className="mt-6 flex flex-wrap items-center justify-between gap-4 border-t pt-6">
          <div>
            <p className="text-sm text-muted-foreground">Стоимость комплекта ответов</p>
            <p className="text-3xl font-bold">{product.amount} ₽</p>
          </div>

          <AddToCartButton
            item={{
              productId: product.productId, // проверьте точное имя поля в ProductPublicDTO (id или productId)
              name: product.name,
              amount: Number(product.amount),
            }}
          />
        </div>
      </div>
    </main>
  );
}
