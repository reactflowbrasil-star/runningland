"use client";

import React, { useState } from "react";
import {
  Calendar,
  MapPin,
  Clock,
  Check,
  ShoppingCart,
  Search,
  User,
  ChevronRight,
  Route,
  FileText,
  Info,
  X,
  Trash2,
  ShieldCheck,
  Sparkles,
  Award,
} from "lucide-react";
import {
  EVENT_DATA,
  EventKit,
  formatBRL,
  discountPercent,
} from "./data";

interface CartItem {
  id: string;
  kit: EventKit;
  distance: string;
  shirtSize: string;
}

type TabKey = "sobre" | "percursos" | "largadas" | "regulamento";

export default function RunninglandEventPage() {
  const [selectedKit, setSelectedKit] = useState<EventKit>(EVENT_DATA.kits[0]);
  const [selectedDistance, setSelectedDistance] = useState<string>("5 km");
  const [selectedShirt, setSelectedShirt] = useState<string>("M");
  const [activeTab, setActiveTab] = useState<TabKey>("sobre");
  const [activeRoute, setActiveRoute] = useState<"5 km" | "10 km">("5 km");
  const [cart, setCart] = useState<CartItem[]>([]);
  const [cartOpen, setCartOpen] = useState(false);
  const [addedFeedback, setAddedFeedback] = useState(false);
  const [searchQuery, setSearchQuery] = useState("");

  const handleAddToCart = (kit: EventKit = selectedKit) => {
    const newItem: CartItem = {
      id: `${kit.sku}-${Date.now()}`,
      kit,
      distance: selectedDistance,
      shirtSize: kit.includesShirt ? selectedShirt : "Sem camiseta",
    };
    setCart((prev) => [...prev, newItem]);
    setAddedFeedback(true);
    setCartOpen(true);
    setTimeout(() => setAddedFeedback(false), 2000);
  };

  const removeFromCart = (id: string) => {
    setCart((prev) => prev.filter((item) => item.id !== id));
  };

  const cartTotal = cart.reduce((sum, item) => sum + item.kit.finalPrice, 0);

  return (
    <div className="min-h-screen flex flex-col bg-[#f5f6f7] text-[#1a1a1a]">
      {/* Top Announcement Bar */}
      <div className="bg-[#06bd00] text-white text-xs font-semibold py-1.5 px-4 text-center font-[family-name:var(--font-montserrat)] tracking-wide">
        20 ANOS DO CIRCUITO DAS ESTAÇÕES • INSCRIÇÕES ABERTAS ATÉ{" "}
        {EVENT_DATA.subscriptionLimit.toUpperCase()}
      </div>

      {/* Main Header */}
      <header className="sticky top-0 z-40 bg-[#121212] text-white border-b border-white/10 shadow-md">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
          {/* Logo */}
          <a
            href="#topo"
            className="flex items-center gap-2 shrink-0 group"
            aria-label="Running Land"
          >
            <div className="w-9 h-9 rounded-lg bg-[#06bd00] flex items-center justify-center font-black text-black text-lg font-[family-name:var(--font-montserrat)] tracking-tighter">
              RL
            </div>
            <div className="leading-none">
              <span className="block font-black text-base tracking-tight font-[family-name:var(--font-montserrat)]">
                RUNNING<span className="text-[#06bd00]">LAND</span>
              </span>
              <span className="block text-[10px] text-neutral-400 tracking-widest uppercase">
                Tiqueteria Oficial
              </span>
            </div>
          </a>

          {/* Search bar (desktop) */}
          <div className="hidden md:flex flex-1 max-w-md relative">
            <input
              type="text"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              placeholder="Buscar corridas, cidades ou circuitos..."
              className="w-full bg-white/10 border border-white/15 rounded-full py-2 pl-4 pr-10 text-sm text-white placeholder:text-neutral-400 focus:outline-none focus:border-[#06bd00]"
            />
            <Search className="w-4 h-4 text-neutral-400 absolute right-3.5 top-1/2 -translate-y-1/2" />
          </div>

          {/* Nav actions */}
          <nav className="flex items-center gap-2 sm:gap-5 text-sm">
            <a
              href="#kits"
              className="hidden lg:inline-block text-neutral-300 hover:text-[#06bd00] transition font-medium"
            >
              Kits
            </a>
            <a
              href="#detalhes"
              className="hidden lg:inline-block text-neutral-300 hover:text-[#06bd00] transition font-medium"
            >
              Percursos
            </a>
            <a
              href="https://www.runningland.com.br"
              target="_blank"
              rel="noreferrer"
              className="hidden sm:flex items-center gap-1.5 text-neutral-300 hover:text-white transition"
            >
              <User className="w-4 h-4" />
              <span>Entrar</span>
            </a>
            <button
              type="button"
              onClick={() => setCartOpen(true)}
              className="relative flex items-center gap-2 bg-[#06bd00] hover:bg-[#05a300] text-black font-bold px-3.5 py-2 rounded-full transition cursor-pointer font-[family-name:var(--font-montserrat)] text-xs sm:text-sm"
            >
              <ShoppingCart className="w-4 h-4" />
              <span className="hidden sm:inline">Carrinho</span>
              {cart.length > 0 && (
                <span className="bg-black text-[#06bd00] text-[11px] font-black w-5 h-5 rounded-full flex items-center justify-center">
                  {cart.length}
                </span>
              )}
            </button>
          </nav>
        </div>
      </header>

      {/* Breadcrumb */}
      <div id="topo" className="bg-white border-b border-neutral-200">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex items-center gap-1.5 text-xs text-neutral-500 overflow-x-auto whitespace-nowrap">
          <a href="#topo" className="hover:text-[#06bd00]">
            Início
          </a>
          <ChevronRight className="w-3.5 h-3.5 shrink-0" />
          <span>Corridas de Rua</span>
          <ChevronRight className="w-3.5 h-3.5 shrink-0" />
          <span>São Paulo</span>
          <ChevronRight className="w-3.5 h-3.5 shrink-0" />
          <span className="text-neutral-900 font-semibold">
            {EVENT_DATA.name}
          </span>
        </div>
      </div>

      {/* Hero Banner */}
      <section className="relative bg-[#111827] text-white overflow-hidden">
        <div className="relative w-full max-w-7xl mx-auto">
          <div className="relative aspect-[16/6] sm:aspect-[21/7] w-full overflow-hidden">
            <img
              src={EVENT_DATA.bannerFull}
              alt={EVENT_DATA.name}
              className="w-full h-full object-cover object-center"
            />
            <div className="absolute inset-0 bg-gradient-to-t from-black/85 via-black/35 to-transparent" />
          </div>

          {/* Hero Overlay Content */}
          <div className="px-4 sm:px-6 pb-6 sm:pb-8 -mt-20 sm:-mt-28 relative z-10 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div className="space-y-2.5 max-w-3xl">
              <div className="flex flex-wrap items-center gap-2">
                <span className="bg-[#06bd00] text-black text-xs font-black uppercase px-2.5 py-1 rounded font-[family-name:var(--font-montserrat)]">
                  {EVENT_DATA.dateShort}
                </span>
                <span className="bg-white/15 backdrop-blur-sm text-white text-xs font-semibold px-2.5 py-1 rounded border border-white/20">
                  5 km • 10 km
                </span>
                <span className="bg-amber-400/20 text-amber-300 text-xs font-semibold px-2.5 py-1 rounded border border-amber-400/30 flex items-center gap-1">
                  <Award className="w-3.5 h-3.5" /> Edição 20 Anos
                </span>
              </div>
              <h1 className="text-2xl sm:text-4xl font-black tracking-tight leading-tight font-[family-name:var(--font-montserrat)]">
                {EVENT_DATA.name}
              </h1>
              <div className="flex flex-wrap items-center gap-x-5 gap-y-1.5 text-sm text-neutral-200">
                <span className="flex items-center gap-1.5">
                  <Calendar className="w-4 h-4 text-[#06bd00]" />
                  {EVENT_DATA.weekday}, {EVENT_DATA.dateFormatted}
                </span>
                <span className="flex items-center gap-1.5">
                  <MapPin className="w-4 h-4 text-[#06bd00]" />
                  {EVENT_DATA.venue} • {EVENT_DATA.city}
                </span>
              </div>
            </div>

            <div className="flex items-center gap-3 shrink-0">
              <a
                href="#kits"
                className="bg-[#06bd00] hover:bg-[#05a300] text-black font-black uppercase text-sm px-6 py-3.5 rounded-lg shadow-lg transition font-[family-name:var(--font-montserrat)] tracking-wide"
              >
                Inscreva-se agora
              </a>
            </div>
          </div>
        </div>
      </section>

      {/* Quick Info Cards */}
      <section className="max-w-7xl w-full mx-auto px-4 sm:px-6 -mt-2 sm:mt-6">
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
          <div className="bg-white rounded-xl p-4 border border-neutral-200 shadow-sm flex items-start gap-3">
            <div className="p-2 rounded-lg bg-[#06bd00]/10 text-[#06bd00]">
              <Calendar className="w-5 h-5" />
            </div>
            <div>
              <p className="text-[11px] uppercase font-bold text-neutral-400 font-[family-name:var(--font-montserrat)]">
                Data da Prova
              </p>
              <p className="text-sm font-bold text-neutral-900">
                20/12/2026 (Dom)
              </p>
            </div>
          </div>

          <div className="bg-white rounded-xl p-4 border border-neutral-200 shadow-sm flex items-start gap-3">
            <div className="p-2 rounded-lg bg-[#06bd00]/10 text-[#06bd00]">
              <MapPin className="w-5 h-5" />
            </div>
            <div>
              <p className="text-[11px] uppercase font-bold text-neutral-400 font-[family-name:var(--font-montserrat)]">
                Local
              </p>
              <p className="text-sm font-bold text-neutral-900">
                Pacaembu • São Paulo
              </p>
            </div>
          </div>

          <div className="bg-white rounded-xl p-4 border border-neutral-200 shadow-sm flex items-start gap-3">
            <div className="p-2 rounded-lg bg-[#06bd00]/10 text-[#06bd00]">
              <Route className="w-5 h-5" />
            </div>
            <div>
              <p className="text-[11px] uppercase font-bold text-neutral-400 font-[family-name:var(--font-montserrat)]">
                Distâncias
              </p>
              <p className="text-sm font-bold text-neutral-900">5 km e 10 km</p>
            </div>
          </div>

          <div className="bg-white rounded-xl p-4 border border-neutral-200 shadow-sm flex items-start gap-3">
            <div className="p-2 rounded-lg bg-[#06bd00]/10 text-[#06bd00]">
              <Clock className="w-5 h-5" />
            </div>
            <div>
              <p className="text-[11px] uppercase font-bold text-neutral-400 font-[family-name:var(--font-montserrat)]">
                Inscrições até
              </p>
              <p className="text-sm font-bold text-neutral-900">
                {EVENT_DATA.subscriptionLimit}
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* Main Content: Kits + Sticky Configurator */}
      <main className="max-w-7xl w-full mx-auto px-4 sm:px-6 py-8 space-y-12 flex-1">
        <section id="kits" className="scroll-mt-20">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
            <div>
              <span className="text-xs font-black uppercase tracking-wider text-[#06bd00] font-[family-name:var(--font-montserrat)]">
                Passo 1 de 2
              </span>
              <h2 className="text-2xl sm:text-3xl font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                Escolha o seu Kit
              </h2>
            </div>
            <p className="text-sm text-neutral-500">
              {EVENT_DATA.kits.length} opções disponíveis para esta etapa
            </p>
          </div>

          <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {/* Kits Grid */}
            <div className="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
              {EVENT_DATA.kits.map((kit) => {
                const isSelected = selectedKit.sku === kit.sku;
                const off = discountPercent(kit.regularPrice, kit.finalPrice);

                return (
                  <div
                    key={kit.sku}
                    onClick={() => setSelectedKit(kit)}
                    className={`bg-white rounded-2xl border-2 transition-all cursor-pointer overflow-hidden flex flex-col ${
                      isSelected
                        ? "border-[#06bd00] shadow-lg ring-2 ring-[#06bd00]/20"
                        : "border-neutral-200 hover:border-neutral-300 shadow-sm"
                    }`}
                  >
                    {/* Kit Image */}
                    <div className="relative bg-neutral-50 p-4 h-52 flex items-center justify-center border-b border-neutral-100">
                      <img
                        src={kit.image}
                        alt={kit.name}
                        className="max-h-44 w-auto object-contain"
                      />
                      {kit.badge && (
                        <span className="absolute top-3 left-3 bg-[#121212] text-white text-[11px] font-bold uppercase px-2.5 py-1 rounded-full font-[family-name:var(--font-montserrat)]">
                          {kit.badge}
                        </span>
                      )}
                      {off > 0 && (
                        <span className="absolute top-3 right-3 bg-[#06bd00] text-black text-[11px] font-black px-2 py-0.5 rounded font-[family-name:var(--font-montserrat)]">
                          -{off}%
                        </span>
                      )}
                    </div>

                    {/* Kit Info */}
                    <div className="p-4 flex-1 flex flex-col justify-between gap-4">
                      <div>
                        <div className="flex items-start justify-between gap-2">
                          <h3 className="text-lg font-extrabold text-neutral-900 font-[family-name:var(--font-montserrat)]">
                            {kit.name}
                          </h3>
                          {isSelected && (
                            <span className="w-6 h-6 rounded-full bg-[#06bd00] text-black flex items-center justify-center shrink-0">
                              <Check className="w-4 h-4 stroke-[3]" />
                            </span>
                          )}
                        </div>
                        <ul className="mt-2.5 space-y-1.5">
                          {kit.items.map((item) => (
                            <li
                              key={item}
                              className="text-xs text-neutral-600 flex items-start gap-1.5"
                            >
                              <Check className="w-3.5 h-3.5 text-[#06bd00] shrink-0 mt-0.5" />
                              <span>{item}</span>
                            </li>
                          ))}
                        </ul>
                      </div>

                      <div className="pt-3 border-t border-neutral-100 flex items-end justify-between">
                        <div>
                          {kit.regularPrice > kit.finalPrice && (
                            <span className="block text-xs text-neutral-400 line-through">
                              {formatBRL(kit.regularPrice)}
                            </span>
                          )}
                          <span className="text-xl font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                            {formatBRL(kit.finalPrice)}
                          </span>
                        </div>
                        <button
                          type="button"
                          onClick={(e) => {
                            e.stopPropagation();
                            setSelectedKit(kit);
                          }}
                          className={`text-xs font-bold uppercase px-3.5 py-2 rounded-lg transition font-[family-name:var(--font-montserrat)] cursor-pointer ${
                            isSelected
                              ? "bg-[#06bd00] text-black"
                              : "bg-neutral-100 hover:bg-neutral-200 text-neutral-800"
                          }`}
                        >
                          {isSelected ? "Selecionado" : "Selecionar"}
                        </button>
                      </div>
                    </div>
                  </div>
                );
              })}
            </div>

            {/* Sticky Registration Summary */}
            <aside className="lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-2xl border border-neutral-200 shadow-md p-5 space-y-5">
              <div className="flex items-center justify-between border-b border-neutral-100 pb-3">
                <div>
                  <span className="text-[11px] font-bold uppercase text-[#06bd00] font-[family-name:var(--font-montserrat)]">
                    Passo 2 de 2
                  </span>
                  <h3 className="text-lg font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                    Configurar Inscrição
                  </h3>
                </div>
                <Sparkles className="w-5 h-5 text-[#06bd00]" />
              </div>

              {/* Selected kit preview */}
              <div className="flex items-center gap-3 bg-neutral-50 p-3 rounded-xl border border-neutral-100">
                <img
                  src={selectedKit.image}
                  alt={selectedKit.name}
                  className="w-16 h-16 object-contain bg-white rounded-lg p-1 border border-neutral-200"
                />
                <div className="min-w-0">
                  <p className="font-bold text-sm text-neutral-900 truncate font-[family-name:var(--font-montserrat)]">
                    {selectedKit.name}
                  </p>
                  <p className="text-xs text-neutral-500">
                    SKU: {selectedKit.sku}
                  </p>
                  <p className="text-base font-black text-[#06bd00] font-[family-name:var(--font-montserrat)]">
                    {formatBRL(selectedKit.finalPrice)}
                  </p>
                </div>
              </div>

              {/* Distance selector */}
              <div>
                <label className="block text-xs font-bold uppercase text-neutral-500 mb-2 font-[family-name:var(--font-montserrat)]">
                  Distância
                </label>
                <div className="grid grid-cols-2 gap-2">
                  {EVENT_DATA.distances.map((dist) => (
                    <button
                      key={dist}
                      type="button"
                      onClick={() => setSelectedDistance(dist)}
                      className={`py-2.5 rounded-lg text-sm font-bold border-2 transition cursor-pointer font-[family-name:var(--font-montserrat)] ${
                        selectedDistance === dist
                          ? "border-[#06bd00] bg-[#06bd00]/10 text-neutral-900"
                          : "border-neutral-200 text-neutral-600 hover:border-neutral-300"
                      }`}
                    >
                      {dist}
                    </button>
                  ))}
                </div>
              </div>

              {/* Shirt size selector */}
              {selectedKit.includesShirt && (
                <div>
                  <label className="block text-xs font-bold uppercase text-neutral-500 mb-2 font-[family-name:var(--font-montserrat)]">
                    Tamanho da Camiseta
                  </label>
                  <div className="grid grid-cols-3 gap-2">
                    {EVENT_DATA.shirtSizes.map((size) => (
                      <button
                        key={size}
                        type="button"
                        onClick={() => setSelectedShirt(size)}
                        className={`py-2 rounded-lg text-xs font-bold border transition cursor-pointer ${
                          selectedShirt === size
                            ? "border-[#06bd00] bg-[#06bd00] text-black"
                            : "border-neutral-200 text-neutral-700 hover:border-neutral-400"
                        }`}
                      >
                        {size}
                      </button>
                    ))}
                  </div>
                </div>
              )}

              {/* CTA */}
              <button
                type="button"
                onClick={() => handleAddToCart(selectedKit)}
                className="w-full bg-[#06bd00] hover:bg-[#05a300] text-black font-black uppercase py-3.5 rounded-xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer font-[family-name:var(--font-montserrat)] text-sm"
              >
                <ShoppingCart className="w-4 h-4" />
                {addedFeedback
                  ? "Adicionado ao carrinho!"
                  : "Adicionar ao carrinho"}
              </button>

              <div className="flex items-center gap-2 text-xs text-neutral-500 pt-1">
                <ShieldCheck className="w-4 h-4 text-[#06bd00] shrink-0" />
                <span>
                  Compra segura • Parcele em até 4x no cartão ou pague via Pix
                </span>
              </div>
            </aside>
          </div>
        </section>

        {/* Detailed Event Tabs */}
        <section id="detalhes" className="scroll-mt-20">
          <div className="bg-white rounded-2xl border border-neutral-200 shadow-sm overflow-hidden">
            {/* Tab Bar */}
            <div className="flex overflow-x-auto border-b border-neutral-200 bg-neutral-50">
              {(
                [
                  { key: "sobre", label: "Sobre o Evento", icon: Info },
                  { key: "percursos", label: "Percursos (5km e 10km)", icon: Route },
                  { key: "largadas", label: "Largadas e Pelotões", icon: Clock },
                  { key: "regulamento", label: "Regulamento", icon: FileText },
                ] as const
              ).map(({ key, label, icon: Icon }) => (
                <button
                  key={key}
                  type="button"
                  onClick={() => setActiveTab(key)}
                  className={`flex items-center gap-2 px-5 py-4 text-sm font-bold whitespace-nowrap border-b-2 transition cursor-pointer font-[family-name:var(--font-montserrat)] ${
                    activeTab === key
                      ? "border-[#06bd00] text-[#06bd00] bg-white"
                      : "border-transparent text-neutral-600 hover:text-neutral-900"
                  }`}
                >
                  <Icon className="w-4 h-4" />
                  {label}
                </button>
              ))}
            </div>

            {/* Tab Panels */}
            <div className="p-6">
              {activeTab === "sobre" && (
                <div className="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                  <div className="md:col-span-7 space-y-4">
                    <h3 className="text-xl font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                      20 Anos de Circuito das Estações — Etapa Verão
                    </h3>
                    <p className="text-neutral-700 leading-relaxed">
                      {EVENT_DATA.description}
                    </p>
                    <div className="bg-[#06bd00]/10 border border-[#06bd00]/30 rounded-xl p-4 text-sm text-neutral-800">
                      <strong className="font-bold block mb-1">
                        Informações de Largada:
                      </strong>
                      {EVENT_DATA.localeNote}
                    </div>
                  </div>
                  <div className="md:col-span-5">
                    <img
                      src={EVENT_DATA.bannerCard}
                      alt="Banner Circuito das Estações Verão 2026"
                      className="w-full rounded-xl border border-neutral-200 shadow-sm"
                    />
                  </div>
                </div>
              )}

              {activeTab === "percursos" && (
                <div className="space-y-4">
                  <div className="flex flex-wrap items-center justify-between gap-3">
                    <h3 className="text-lg font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                      Mapa Oficial dos Percursos
                    </h3>
                    <div className="flex gap-2">
                      {(["5 km", "10 km"] as const).map((routeKey) => (
                        <button
                          key={routeKey}
                          type="button"
                          onClick={() => setActiveRoute(routeKey)}
                          className={`px-4 py-2 rounded-lg text-xs font-bold uppercase transition cursor-pointer font-[family-name:var(--font-montserrat)] ${
                            activeRoute === routeKey
                              ? "bg-[#06bd00] text-black"
                              : "bg-neutral-100 text-neutral-700 hover:bg-neutral-200"
                          }`}
                        >
                          Percurso {routeKey}
                        </button>
                      ))}
                    </div>
                  </div>
                  <div className="rounded-xl overflow-hidden border border-neutral-200 h-[420px] bg-neutral-100">
                    <iframe
                      title={EVENT_DATA.routes[activeRoute].label}
                      src={EVENT_DATA.routes[activeRoute].mapUrl}
                      className="w-full h-full border-0"
                      loading="lazy"
                    />
                  </div>
                </div>
              )}

              {activeTab === "largadas" && (
                <div className="space-y-4">
                  <h3 className="text-lg font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                    Horários de Largada — Pacaembu
                  </h3>
                  <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    {EVENT_DATA.waves.map((wave) => (
                      <div
                        key={`${wave.distance}-${wave.time}`}
                        className="p-4 rounded-xl border border-neutral-200 bg-neutral-50 flex items-center justify-between"
                      >
                        <div>
                          <span className="inline-block text-xs font-black uppercase px-2 py-0.5 rounded bg-[#06bd00] text-black font-[family-name:var(--font-montserrat)] mb-1">
                            {wave.distance}
                          </span>
                          <p className="font-bold text-neutral-900 text-sm">
                            {wave.label}
                          </p>
                        </div>
                        <span className="text-xl font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                          {wave.time}
                        </span>
                      </div>
                    ))}
                  </div>
                </div>
              )}

              {activeTab === "regulamento" && (
                <div className="space-y-4">
                  <h3 className="text-lg font-black text-neutral-900 font-[family-name:var(--font-montserrat)]">
                    Regulamento Geral
                  </h3>
                  <div className="space-y-3">
                    {EVENT_DATA.regulationChapters.map((ch) => (
                      <div
                        key={ch.title}
                        className="p-4 rounded-xl border border-neutral-200 bg-neutral-50"
                      >
                        <h4 className="font-bold text-sm text-neutral-900 font-[family-name:var(--font-montserrat)] mb-1.5">
                          {ch.title}
                        </h4>
                        <p className="text-sm text-neutral-600 leading-relaxed">
                          {ch.body}
                        </p>
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>
          </div>
        </section>
      </main>

      {/* Footer */}
      <footer className="bg-[#121212] text-neutral-400 border-t border-white/10 mt-12">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 sm:grid-cols-3 gap-8 text-sm">
          <div className="space-y-2">
            <div className="font-black text-white text-lg font-[family-name:var(--font-montserrat)]">
              RUNNING<span className="text-[#06bd00]">LAND</span>
            </div>
            <p className="text-xs leading-relaxed">
              A maior plataforma de corridas de rua do Brasil. Circuito das
              Estações, Night Run, Bravus Race e muito mais.
            </p>
          </div>
          <div>
            <h4 className="text-white font-bold mb-2 font-[family-name:var(--font-montserrat)]">
              Links Rápidos
            </h4>
            <ul className="space-y-1.5 text-xs">
              <li>
                <a href="#kits" className="hover:text-[#06bd00]">
                  Kits disponíveis
                </a>
              </li>
              <li>
                <a href="#detalhes" className="hover:text-[#06bd00]">
                  Percursos e Regulamento
                </a>
              </li>
              <li>
                <a
                  href="https://www.runningland.com.br/circuito-das-estacoes-2026-ver-o-s-o-paulo"
                  target="_blank"
                  rel="noreferrer"
                  className="hover:text-[#06bd00]"
                >
                  Página original na Running Land
                </a>
              </li>
            </ul>
          </div>
          <div>
            <h4 className="text-white font-bold mb-2 font-[family-name:var(--font-montserrat)]">
              Evento
            </h4>
            <p className="text-xs">{EVENT_DATA.name}</p>
            <p className="text-xs mt-1">
              {EVENT_DATA.dateFormatted} • {EVENT_DATA.city}
            </p>
          </div>
        </div>
        <div className="border-t border-white/10 py-4 text-center text-xs text-neutral-500">
          © 2026 Running Land — Clone local para desenvolvimento e demonstração.
        </div>
      </footer>

      {/* Cart Slide-over Drawer */}
      {cartOpen && (
        <div className="fixed inset-0 z-50 flex justify-end bg-black/50 backdrop-blur-xs">
          <div className="w-full max-w-md bg-white h-full shadow-2xl flex flex-col">
            <div className="p-4 border-b border-neutral-200 flex items-center justify-between">
              <h3 className="font-black text-base font-[family-name:var(--font-montserrat)] flex items-center gap-2">
                <ShoppingCart className="w-5 h-5 text-[#06bd00]" />
                Seu Carrinho ({cart.length})
              </h3>
              <button
                type="button"
                onClick={() => setCartOpen(false)}
                className="p-1.5 rounded-lg hover:bg-neutral-100 cursor-pointer"
                aria-label="Fechar carrinho"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            <div className="flex-1 overflow-y-auto p-4 space-y-3">
              {cart.length === 0 ? (
                <p className="text-sm text-neutral-500 text-center py-12">
                  Seu carrinho está vazio. Selecione um kit para começar sua
                  inscrição!
                </p>
              ) : (
                cart.map((item) => (
                  <div
                    key={item.id}
                    className="flex gap-3 p-3 rounded-xl border border-neutral-200 bg-neutral-50"
                  >
                    <img
                      src={item.kit.image}
                      alt={item.kit.name}
                      className="w-16 h-16 object-contain bg-white rounded-lg p-1 border border-neutral-200"
                    />
                    <div className="flex-1 min-w-0">
                      <p className="font-bold text-sm text-neutral-900 truncate">
                        {item.kit.name}
                      </p>
                      <p className="text-xs text-neutral-500">
                        {item.distance} • Camiseta: {item.shirtSize}
                      </p>
                      <p className="font-black text-sm text-[#06bd00] mt-1">
                        {formatBRL(item.kit.finalPrice)}
                      </p>
                    </div>
                    <button
                      type="button"
                      onClick={() => removeFromCart(item.id)}
                      className="text-neutral-400 hover:text-red-500 p-1 cursor-pointer self-start"
                      aria-label="Remover item"
                    >
                      <Trash2 className="w-4 h-4" />
                    </button>
                  </div>
                ))
              )}
            </div>

            {cart.length > 0 && (
              <div className="p-4 border-t border-neutral-200 space-y-3 bg-neutral-50">
                <div className="flex items-center justify-between font-black text-base font-[family-name:var(--font-montserrat)]">
                  <span>Total</span>
                  <span>{formatBRL(cartTotal)}</span>
                </div>
                <a
                  href="https://www.runningland.com.br/circuito-das-estacoes-2026-ver-o-s-o-paulo"
                  target="_blank"
                  rel="noreferrer"
                  className="block w-full text-center bg-[#06bd00] hover:bg-[#05a300] text-black font-black uppercase py-3 rounded-xl text-sm font-[family-name:var(--font-montserrat)] transition"
                >
                  Finalizar na Running Land
                </a>
              </div>
            )}
          </div>
        </div>
      )}
    </div>
  );
}
