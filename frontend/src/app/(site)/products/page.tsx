import { fetchPublicCategoryTreeAction } from "@/actions/course-answers/category";
import { CategoryDTO } from "@/interfaces/category.interface";
import Link from "next/link";
import {
  ArrowRight,
  BookOpen,
  CheckCircle2,
  ChevronRight,
  Download,
  FileText,
  Flame,
  GraduationCap,
  ShieldCheck,
  Zap,
} from "lucide-react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Metadata } from "next";

const getCategoryIcon = (slug: string) => {
  if (slug.includes("pozharnaya")) return <Flame className="h-6 w-6 text-orange-500" />;
  if (slug.includes("elektro")) return <Zap className="h-6 w-6 text-yellow-500" />;
  if (slug.includes("ohrana-truda")) return <ShieldCheck className="h-6 w-6 text-blue-500" />;
  return <BookOpen className="h-6 w-6 text-primary" />;
};

const HIGHLIGHTS = [
  {
    icon: FileText,
    label: "Удобный формат PDF",
  },
  {
    icon: CheckCircle2,
    label: "Актуальная база 2026 года",
  },
  {
    icon: Download,
    label: "Мгновенный доступ после оплаты",
  },
];

export const metadata: Metadata = {
  title: "Каталог ответов на тесты",
  description:
    "На странице каталога вы найдете ответы на вопросы тестирования промышленной безопасности (Ростехнадзор), электробезопасности, охраны труда и других смежных направлений проверки знаний.",
};

export default async function CatalogPage() {
  const result = await fetchPublicCategoryTreeAction();

  if (!result.ok || !result.data) {
    return (
      <div className="flex h-64 w-full items-center justify-center rounded-lg border border-dashed text-muted-foreground">
        Не удалось загрузить каталог ответов на тесты.
      </div>
    );
  }

  const tree: CategoryDTO[] = result.data;

  return (
    <div className="space-y-8 pb-10">
      {/* Хлебные крошки, заголовок и переключатель на тренажёр */}
      <div className="space-y-4">
        <nav className="flex items-center text-sm font-medium text-muted-foreground">
          <Link href="/" className="transition-colors hover:text-foreground">
            Главная
          </Link>
          <ChevronRight className="mx-2 h-4 w-4" />
          <span className="text-foreground">Каталог ответов</span>
        </nav>

        <div className="space-y-2">
          <h1 className="text-3xl font-extrabold tracking-tight md:text-4xl">
            Каталог ответов на вопросы тестирования
          </h1>
          <p className="text-lg text-muted-foreground">
            Готовые сборники с правильными ответами для быстрой подготовки и распечатки.
          </p>
        </div>

        {/* Блок УТП */}
        <div className="flex flex-wrap items-center gap-3 pt-1">
          {HIGHLIGHTS.map(({ icon: Icon, label }) => (
            <div
              key={label}
              className="inline-flex items-center gap-2 rounded-full border bg-muted/40 px-3 py-1.5 text-xs font-medium text-foreground sm:text-sm"
            >
              <Icon className="h-4 w-4 text-primary" />
              <span>{label}</span>
            </div>
          ))}
        </div>

        {/* Мягкий переключатель на тесты */}
        <div className="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-dashed bg-muted/20 px-4 py-2.5 text-sm">
          <span className="flex items-center gap-2 text-muted-foreground">
            <GraduationCap className="h-4 w-4 shrink-0 text-primary" />
            Нужен интерактивный тренажёр для самопроверки?
          </span>
          <Link
            href="/catalog"
            className="inline-flex items-center gap-1 font-medium text-primary hover:underline"
          >
            Перейти к онлайн-тестам
            <ArrowRight className="h-3.5 w-3.5" />
          </Link>
        </div>
      </div>

      {/* Сетка категорий */}
      <div className="grid grid-cols-1 gap-6 sm:grid-cols-2">
        {tree.map((category) => {
          const hasChildren = Boolean(category.children && category.children.length > 0);

          return (
            <Card
              key={category.id}
              className="group/card relative flex flex-col transition-all duration-200 hover:border-primary/50 hover:shadow-md"
            >
              <CardHeader className="pb-4">
                <div className="flex items-start justify-between gap-2">
                  <CardTitle className="flex items-center gap-3 text-xl">
                    <div className="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-muted/60 transition-colors group-hover/card:bg-primary/10">
                      {getCategoryIcon(category.slug)}
                    </div>
                    <Link
                      href={`/products/${category.slug}`}
                      className="leading-snug before:absolute before:inset-0 hover:text-primary focus:outline-none"
                    >
                      {category.name}
                    </Link>
                  </CardTitle>

                  <Badge variant="secondary" className="shrink-0 font-mono text-xs">
                    PDF
                  </Badge>
                </div>
              </CardHeader>

              <CardContent className="pointer-events-none relative z-10 flex flex-1 flex-col gap-2">
                {hasChildren ? (
                  <div className="flex flex-1 flex-col gap-1">
                    {category.children!.slice(0, 3).map((sub) => (
                      <Link
                        key={sub.id}
                        href={`/products/${category.slug}/${sub.slug}`}
                        className="group/link pointer-events-auto -mx-2 flex items-center justify-between rounded-md p-2 text-sm transition-colors hover:bg-muted"
                      >
                        <span className="font-medium text-muted-foreground transition-colors group-hover/link:text-foreground">
                          {sub.name}
                        </span>
                        <ArrowRight className="h-4 w-4 shrink-0 text-primary opacity-0 transition-all group-hover/link:translate-x-1 group-hover/link:opacity-100" />
                      </Link>
                    ))}

                    <div className="mt-auto pt-3">
                      <Link
                        href={`/products/${category.slug}`}
                        className="pointer-events-auto inline-flex items-center gap-1.5 text-sm font-medium text-primary hover:underline"
                      >
                        {category.children!.length > 3
                          ? `Все сборники раздела (${category.children!.length})`
                          : "Смотреть все сборники"}
                        <ArrowRight className="h-3.5 w-3.5" />
                      </Link>
                    </div>
                  </div>
                ) : (
                  <div className="mt-auto pt-4">
                    <span className="inline-flex items-center gap-1.5 text-sm font-medium text-primary">
                      Смотреть сборники ответов
                      <ArrowRight className="h-3.5 w-3.5 transition-transform group-hover/card:translate-x-1" />
                    </span>
                  </div>
                )}
              </CardContent>
            </Card>
          );
        })}
      </div>
    </div>
  );
}
