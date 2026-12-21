import { ProductPublicDTO } from "@/interfaces/course-answers/product.interface";
import { fetchPublicProductBySlugAction } from "@/actions/course-answers/product";
import { notFound } from "next/navigation";
import { fetchPublicCategoryTreeAction } from "@/actions/course-answers/category";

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

  const treeResult = await fetchPublicCategoryTreeAction();

  if (!treeResult.ok || !treeResult.data) {
    notFound();
  }

  const parentCategory = treeResult.data?.find((c) => c.slug === categorySlug);
  const subcategory = parentCategory?.children?.find((c) => c.slug === subcategorySlug);

  if (!parentCategory || !subcategory) {
    notFound();
  }

  const productResult = await fetchPublicProductBySlugAction(productSlug);

  return <div></div>;
}
