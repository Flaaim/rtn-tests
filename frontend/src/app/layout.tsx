import type { Metadata } from "next";
import { Inter } from "next/font/google";
import "./globals.css";
import React from "react";
import {GoogleAnalytics} from "@next/third-parties/google";

const inter = Inter({
  variable: "--font-inter",
  subsets: ["cyrillic"],
  weight: ["400"],
});

export const metadata: Metadata = {
  title: "Платформа тестов Ростехнадзора",
  description: "Подготовка и прохождение тестов по облостям аттестации Ростехнадзора",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  const gaId = process.env.NEXT_PUBLIC_GA_ID;

  return (
    <html lang="ru">
      <body className={`${inter.className} flex min-h-full flex-col antialiased`}>{children}</body>
      {process.env.NODE_ENV === 'production' && gaId && (
        <GoogleAnalytics gaId={gaId} />
      )}
    </html>
  );
}
