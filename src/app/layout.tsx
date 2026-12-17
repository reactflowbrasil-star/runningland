import type { Metadata } from "next";
import { Montserrat, Open_Sans } from "next/font/google";
import "./globals.css";

const montserrat = Montserrat({
  variable: "--font-montserrat",
  subsets: ["latin"],
  weight: ["400", "500", "600", "700", "800", "900"],
});

const openSans = Open_Sans({
  variable: "--font-open-sans",
  subsets: ["latin"],
  weight: ["400", "600", "700"],
});

export const metadata: Metadata = {
  title: "Circuito das Estações 2026 - Verão - São Paulo | Running Land",
  description:
    "Em 2026, o maior circuito de corridas de rua do mundo chega aos 20 anos. Inscreva-se na etapa Verão São Paulo - 5km e 10km no Pacaembu.",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html
      lang="pt-BR"
      className={`${montserrat.variable} ${openSans.variable} h-full antialiased`}
    >
      <body className="min-h-full flex flex-col bg-[#f5f6f7] text-[#1a1a1a] font-[family-name:var(--font-open-sans)]">
        {children}
      </body>
    </html>
  );
}
