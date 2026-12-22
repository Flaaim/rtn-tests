import React from "react";
import { Metadata } from "next";
import { Toaster } from "sonner";
import { Header } from "@/components/Home/Header";
import { CartProvider } from "@/components/Product/Cart/cart-provider";

export const metadata: Metadata = {
  title: "Тесты Ростехнадзора",
  description:
    "Актуальные тесты Ростехнадзора для подготовки к аттестации по промышленной безопасности. Все области. Пройдите пробный экзамен онлайн на RTN-tests!",
};

export default function SiteLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <CartProvider>
      <div className="flex min-h-screen flex-col">
        {/* Центрированный ограничивающий контейнер. Ширина 1024px (max-w-5xl) примерно равна вашим 270+700+gap */}
        <div className="mx-auto flex w-full max-w-5xl flex-1 flex-col px-4 sm:px-6 md:px-8">
          <header className="pt-4 sm:pt-6">
            <Header />
          </header>

          {/* flex-1 заставляет main занимать всё доступное место, прижимая футер к низу */}
          <main className="flex-1 py-8 sm:py-12">
            {children}
            <Toaster position="top-center" richColors />
          </main>

          <footer className="pb-4 sm:pb-8 text-sm text-muted-foreground text-center sm:text-left">
            <div>
              © {new Date().getFullYear()} Платформа тестов Ростехнадзора. Все права защищены.
            </div>
            <div className="mt-1 text-xs text-muted-foreground/80">
              Григорьев Александр Иванович, ИНН 272497691420. Вопросы и предложения направлять по
              адресу:{" "}
              <a
                href="mailto:flaeim@gmail.com"
                className="hover:underline text-primary font-medium"
              >
                flaeim@gmail.com
              </a>
            </div>
          </footer>
        </div>
      </div>
    </CartProvider>
  );
}
