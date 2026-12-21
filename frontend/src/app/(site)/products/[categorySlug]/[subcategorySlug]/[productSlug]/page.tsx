import {ProductPublicDTO} from "@/interfaces/course-answers/product.interface";
import {fetchPublicProductBySlugAction} from "@/actions/course-answers/product";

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
      description: test.description || `Ответы на вопросы тестирования ${test.name}`,
    };
  } catch (error) {
    console.error(`Ошибка загрузки метаданных  ${productSlug}:`, error);
    return {
      title: "Ответы не найдены.",
      description: "Запрашиваемые ответы не существуют.",
    };
  }
}

export default function ProductSlugPage()
