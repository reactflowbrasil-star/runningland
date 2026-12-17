export interface EventKit {
  sku: string;
  name: string;
  regularPrice: number;
  finalPrice: number;
  image: string;
  badge?: string;
  items: string[];
  includesShirt: boolean;
}

export const EVENT_DATA = {
  sku: "CDE26SP4",
  name: "Circuito das Estações 2026 - Verão - São Paulo",
  shortName: "Circuito das Estações 2026 - Verão",
  city: "São Paulo - SP",
  dateFormatted: "20 de Dezembro de 2026",
  dateShort: "20 DEZ 2026",
  weekday: "Domingo",
  subscriptionLimit: "19/12/2026 às 18h53",
  venue: "Praça Charles Miller — Pacaembu",
  localeNote:
    "Pacaembu / 10km 06h20 – Largada única. 5km 07h20 – Pelotões Quênia e Azul. 07h30 – Pelotão Verde. 07h50 – Pelotões Branco e Daycoval.",
  distances: ["5 km", "10 km"],
  shirtSizes: ["PP", "P", "M", "G", "GG", "XG", "BL P", "BL M", "BL G"],
  waves: [
    { distance: "10 km", time: "06h20", label: "Largada única" },
    { distance: "5 km", time: "07h20", label: "Pelotões Quênia e Azul" },
    { distance: "5 km", time: "07h30", label: "Pelotão Verde" },
    { distance: "5 km", time: "07h50", label: "Pelotões Branco e Daycoval" },
  ],
  bannerFull: "/sites/runningland/banner-full.jpg",
  bannerCard: "/sites/runningland/banner-card.jpg",
  bannerRl: "/sites/runningland/banner-rl.jpg",
  description:
    "Em 2026, o maior circuito de corridas de rua do mundo chega aos 20 anos celebrando histórias como a sua. No Circuito das Estações, cada etapa é um novo capítulo de superação, movimento e conquista. Complete sua mandala, reviva suas jornadas e escreva, passo a passo, a história que só você pode contar.",
  routes: {
    "5 km": {
      label: "Percurso 5 km",
      mapUrl:
        "https://www.google.com/maps/d/embed?mid=11567glcBL07wjtEhBVUl-_OYy1O_Q2s&ehbc=2E312F",
    },
    "10 km": {
      label: "Percurso 10 km",
      mapUrl:
        "https://www.google.com/maps/d/embed?mid=1baJnn0XOUg_r8_pno-bWliBjJAiVYGg&ehbc=2E312F",
    },
  },
  kits: [
    {
      sku: "CDE26SP4KB",
      name: "Kit Estações",
      regularPrice: 319.99,
      finalPrice: 249.99,
      image: "/sites/runningland/kit-estacoes.png",
      badge: "Mais escolhido",
      includesShirt: true,
      items: [
        "Camiseta oficial Etapa Verão 2026",
        "Sacochila exclusiva",
        "Número de peito + chip de cronometragem",
        "Medalha colecionável (pós-prova)",
      ],
    },
    {
      sku: "CDE26SP4KPLUS",
      name: "Kit Plus",
      regularPrice: 374.99,
      finalPrice: 304.99,
      image: "/sites/runningland/kit-plus.png",
      badge: "Completo",
      includesShirt: true,
      items: [
        "Camiseta oficial Etapa Verão 2026",
        "Viseira ou boné exclusivo",
        "Sacochila + Squeeze",
        "Número de peito + chip + Medalha",
      ],
    },
    {
      sku: "CDE26SP4KSUPER",
      name: "Kit Super",
      regularPrice: 509.98,
      finalPrice: 439.98,
      image: "/sites/runningland/kit-super.png",
      badge: "Premium",
      includesShirt: true,
      items: [
        "Camiseta oficial + Regata/Segunda peça",
        "Mochila esportiva exclusiva",
        "Acessórios premium da etapa Verão",
        "Número de peito + chip + Medalha",
      ],
    },
    {
      sku: "CDE26SP4KIP",
      name: "Inscrição Participação",
      regularPrice: 219.99,
      finalPrice: 169.99,
      image: "/sites/runningland/kit-participacao.png",
      includesShirt: false,
      items: [
        "Número de peito + chip de cronometragem",
        "Hidratação no percurso e chegada",
        "Medalha colecionável (pós-prova)",
      ],
    },
    {
      sku: "CDE26SP4KPTRC",
      name: "Kit Patrocinador",
      regularPrice: 319.99,
      finalPrice: 249.99,
      image: "/sites/runningland/kit-patrocinador.png",
      includesShirt: true,
      items: [
        "Camiseta oficial Etapa Verão 2026",
        "Sacochila + brindes dos patrocinadores",
        "Número de peito + chip + Medalha",
      ],
    },
    {
      sku: "CDE26SP4KBPC",
      name: "Kit Bota pra Correr",
      regularPrice: 319.99,
      finalPrice: 249.99,
      image: "/sites/runningland/kit-bpc.png",
      includesShirt: true,
      items: [
        "Camiseta oficial Etapa Verão 2026",
        "Itens especiais Bota pra Correr",
        "Número de peito + chip + Medalha",
      ],
    },
    {
      sku: "CDE26SP4KCPT",
      name: "Kit Capitão",
      regularPrice: 239.99,
      finalPrice: 127.99,
      image: "/sites/runningland/kit-capitao.png",
      badge: "-47% OFF",
      includesShirt: true,
      items: [
        "Exclusivo para capitães de equipe",
        "Camiseta oficial Etapa Verão 2026",
        "Número de peito + chip + Medalha",
      ],
    },
  ] satisfies EventKit[],
  regulationChapters: [
    {
      title: "CAPÍTULO I. DAS INFORMAÇÕES GERAIS",
      body: "O evento esportivo, aqui denominado “Evento”, será realizado em data, horário e local divulgado no próprio site oficial e/ou na tiqueteria oficial do evento. As informações gerais poderão ser consultadas no próprio site oficial e/ou na tiqueteria oficial do evento. Caso haja atualizações, as mesmas se encontrarão disponíveis nos canais oficiais.",
    },
    {
      title: "CAPÍTULO II. DA ORGANIZAÇÃO E REGRAS",
      body: "Este Evento é realizado pela Organizadora, conforme informações constantes na tiqueteria oficial. A participação é aberta a atletas de ambos os sexos, regularmente inscritos de acordo com o regulamento oficial da prova e respeitando a idade mínima exigida pela CBAt para cada distância.",
    },
    {
      title: "CAPÍTULO III. DAS INSCRIÇÕES E KITS",
      body: "As inscrições são pessoais e intransferíveis, realizadas exclusivamente pela internet até a data limite divulgada (19/12/2026 às 18h53) ou enquanto houver vagas disponíveis. A retirada de kits acontece nos dias que antecedem a prova, mediante apresentação de documento oficial com foto e comprovante de inscrição.",
    },
    {
      title: "CAPÍTULO IV. DA LARGADA, PERCURSO E CRONOMETRAGEM",
      body: "Os atletas deverão se posicionar em seus respectivos pelotões com antecedência mínima de 30 minutos. O uso do número de peito na parte frontal da camiseta e do chip de cronometragem é obrigatório durante todo o percurso de 5 km ou 10 km.",
    },
  ],
};

export function formatBRL(value: number): string {
  return value.toLocaleString("pt-BR", {
    style: "currency",
    currency: "BRL",
  });
}

export function discountPercent(regular: number, final: number): number {
  if (regular <= final) return 0;
  return Math.round(((regular - final) / regular) * 100);
}
