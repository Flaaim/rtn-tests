import { ProductPublicDTO } from "@/interfaces/course-answers/product.interface";
import { fetchPublicProductBySlugAction } from "@/actions/course-answers/product";
import { notFound } from "next/navigation";
import { fetchPublicCategoryTreeAction } from "@/actions/course-answers/category";
import { AddToCartButton } from "@/components/Product/Cart/AddToCartButton";
import Link from "next/link";
import { Badge } from "@/components/ui/badge";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Calendar, CheckCircle2, ChevronRight, FileText, Mail, ShieldCheck } from "lucide-react";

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
      title: `Ответы: ${product.cipher} ${product.name}`,
      description: `Ответы на вопросы тестирования ${product.cipher} ${product.name}. Актуальные на ${new Date().getFullYear()}. Скачать в формате PDF`,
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

  const formattedDate = new Date(product.addedAt).toLocaleDateString("ru-RU", {
    day: "numeric",
    month: "long",
    year: "numeric",
  });
  const formattedPrice = Number(product.amount).toLocaleString("ru-RU");

  return (
    <main className="mx-auto max-w-5xl px-4 py-8">
      {/* Хлебные крошки */}
      <nav className="flex flex-wrap items-center text-sm font-medium text-muted-foreground">
        <Link href="/" className="hover:text-foreground transition-colors">
          Главная
        </Link>
        <ChevronRight className="mx-2 h-4 w-4 shrink-0" />
        <Link href="/products" className="hover:text-foreground transition-colors">
          Каталог
        </Link>
        <ChevronRight className="mx-2 h-4 w-4 shrink-0" />
        <Link
          href={`/products/${categorySlug}`}
          className="hover:text-foreground transition-colors line-clamp-1 max-w-[150px] sm:max-w-none"
        >
          {parentCategory?.name}
        </Link>
        <ChevronRight className="mx-2 h-4 w-4 shrink-0" />
        <span className="text-foreground line-clamp-1">{subcategory.name}</span>
      </nav>

      <div className="grid grid-cols-1 items-start gap-8 my-3 lg:grid-cols-3 ">
        {/* Левая колонка: описание и детали */}
        <div className="space-y-6 lg:col-span-2">
          <h1 className="text-2xl font-bold tracking-tight sm:text-3xl">Ответы: {product.name}</h1>
          <div className="space-y-4">
            <div className="flex flex-wrap items-center gap-2">
              {product.cipher && (
                <Badge variant="secondary" className="gap-1 font-mono text-xs">
                  Шифр: {product.cipher}
                </Badge>
              )}
              <Badge variant="outline" className="gap-1 text-xs">
                <FileText className="h-3 w-3" />
                PDF-файл
              </Badge>
              <Badge variant="outline" className="gap-1 text-xs text-muted-foreground">
                <Calendar className="h-3 w-3" />
                Обновлено {formattedDate}
              </Badge>
            </div>
            <p className="text-muted-foreground">
              Полный комплект актуальных вопросов и правильных ответов для подготовки к
              тестированию. Удобно читать с телефона, компьютера или распечатать.
            </p>
          </div>

          <Card>
            <CardHeader>
              <CardTitle className="text-lg">Что входит в комплект</CardTitle>
            </CardHeader>
            <CardContent>
              <ul className="space-y-3 text-sm">
                <li className="flex items-start gap-2.5">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                  <span>Все актуальные вопросы экзамена с выделенными правильными ответами</span>
                </li>
                <li className="flex items-start gap-2.5">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                  <span>Удобный PDF-формат с поддержкой быстрого поиска по тексту (Ctrl+F)</span>
                </li>
                <li className="flex items-start gap-2.5">
                  <CheckCircle2 className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                  <span>
                    Мгновенная автоматическая отправка на указанный email сразу после оплаты
                  </span>
                </li>
              </ul>
            </CardContent>
          </Card>

          <Card>
            <CardHeader>
              <CardTitle className="text-lg">Как получить ответы</CardTitle>
            </CardHeader>
            <CardContent>
              <ol className="space-y-2.5 text-sm text-muted-foreground">
                <li>
                  <span className="font-medium text-foreground">1.</span> Добавьте нужные области
                  аттестации в корзину.
                </li>
                <li>
                  <span className="font-medium text-foreground">2.</span> Укажите ваш email в
                  корзине и оплатите заказ — регистрация не требуется.
                </li>
                <li>
                  <span className="font-medium text-foreground">3.</span> Письмо с PDF-файлами
                  придёт на почту в течение пары минут после оплаты.
                </li>
              </ol>
            </CardContent>
          </Card>
        </div>

        {/* Правая колонка: липкая карточка покупки */}
        <aside className="lg:sticky lg:top-24">
          <Card className="shadow-sm">
            <CardHeader className="pb-4">
              <p className="text-sm text-muted-foreground">Стоимость комплекта</p>
              <div className="flex items-baseline gap-1">
                <span className="text-3xl font-bold tracking-tight">{formattedPrice} ₽</span>
              </div>
            </CardHeader>

            <CardContent className="space-y-4">
              <div className="[&>button]:w-full">
                <AddToCartButton
                  item={{
                    productId: product.productId,
                    name: product.name,
                    amount: Number(product.amount),
                  }}
                />
              </div>

              <div className="space-y-2 border-t pt-4 text-xs text-muted-foreground">
                <div className="flex items-center gap-2">
                  <Mail className="h-4 w-4 shrink-0 text-primary" />
                  <span>Доставка на email сразу после оплаты</span>
                </div>
                <div className="flex items-center gap-2">
                  <ShieldCheck className="h-4 w-4 shrink-0 text-primary" />
                  <span>Оплата без обязательной регистрации</span>
                </div>
              </div>
            </CardContent>
          </Card>
        </aside>
      </div>
    </main>
  );
}
