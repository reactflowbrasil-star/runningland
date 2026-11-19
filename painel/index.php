<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
<meta name="robots" content="noindex,nofollow">
<title>Painel Admin · Circuito Blue Run</title>
<style>
  :root {
    --bg: #09090d;
    --card: #13131a;
    --card-hover: #1a1a24;
    --border: #262633;
    --gold: #eda507;
    --gold-dim: rgba(237, 165, 7, 0.12);
    --green: #22c55e;
    --green-dim: rgba(34, 197, 94, 0.15);
    --blue: #3b82f6;
    --blue-dim: rgba(59, 130, 246, 0.15);
    --red: #ef4444;
    --red-dim: rgba(239, 68, 68, 0.15);
    --text: #f4f4f5;
    --muted: #8b8b9e;
  }
  * { box-sizing: border-box; margin: 0; padding: 0; -webkit-tap-highlight-color: transparent; }
  body {
    font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    padding-bottom: 70px;
    line-height: 1.4;
  }
  a { color: var(--gold); text-decoration: none; }
  .wrap { max-width: 900px; margin: 0 auto; padding: 16px 12px 40px; }

  /* Login */
  .login-box {
    max-width: 360px;
    margin: 10vh auto;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 28px 20px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
  }
  .login-box h1 { font-size: 22px; font-weight: 800; margin-bottom: 6px; }
  .login-box p { color: var(--muted); font-size: 13px; margin-bottom: 20px; }
  label { display: block; font-size: 12px; font-weight: 700; color: var(--muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
  input, select {
    width: 100%;
    padding: 13px 14px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: #0c0c10;
    color: var(--text);
    font-size: 15px;
    margin-bottom: 14px;
    transition: border-color .2s;
  }
  input:focus { outline: none; border-color: var(--gold); }

  /* Botões */
  button, .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: var(--gold);
    color: #111;
    border: none;
    font-weight: 800;
    font-size: 13px;
    padding: 10px 16px;
    border-radius: 10px;
    cursor: pointer;
    transition: all .2s;
  }
  button.secondary { background: #1c1c26; color: var(--text); border: 1px solid var(--border); }
  button.danger { background: #7f1d1d; color: #fecaca; }
  button.danger:hover { background: #991b1b; }
  button:hover { filter: brightness(1.1); transform: translateY(-1px); }
  button:active { transform: translateY(0); }
  .err { color: #f87171; font-size: 13px; margin-bottom: 12px; display: none; }

  /* Topbar */
  .top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
    gap: 12px;
  }
  .top h1 { font-size: 19px; font-weight: 800; display: flex; align-items: center; gap: 8px; }
  .top-actions { display: flex; gap: 8px; }

  /* Grid Métricas Mobile-First */
  .grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    margin-bottom: 20px;
  }
  @media(min-width: 600px) {
    .grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }
  }
  @media(min-width: 850px) {
    .grid { grid-template-columns: repeat(6, 1fr); }
  }
  .stat-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 14px 12px;
    transition: border-color .2s;
  }
  .stat-card .lbl { font-size: 11px; font-weight: 600; color: var(--muted); text-transform: uppercase; margin-bottom: 4px; }
  .stat-card .val { font-size: 20px; font-weight: 900; word-break: break-all; }
  .stat-card.highlight { border-color: rgba(237, 165, 7, 0.4); background: linear-gradient(180deg, #18171d, #13131a); }

  /* Abas / Navegação */
  .tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
    overflow-x: auto;
    padding-bottom: 6px;
    scrollbar-width: none;
  }
  .tabs::-webkit-scrollbar { display: none; }
  .tabs button {
    background: var(--card);
    color: var(--muted);
    border: 1px solid var(--border);
    font-weight: 700;
    font-size: 13px;
    padding: 9px 14px;
    white-space: nowrap;
    border-radius: 10px;
  }
  .tabs button.active {
    background: var(--gold);
    color: #111;
    border-color: var(--gold);
  }
  .panel { display: none; }
  .panel.active { display: block; }

  /* Acordeom & Cards Responsivos */
  .accordion-list { display: flex; flex-direction: column; gap: 10px; }
  .item-card {
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 12px;
    overflow: hidden;
    transition: all .2s;
  }
  .item-card.is-card-payment {
    border-left: 4px solid var(--blue);
  }
  .item-card.is-pix-payment {
    border-left: 4px solid var(--green);
  }
  .item-header {
    padding: 14px 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: pointer;
    user-select: none;
    gap: 10px;
  }
  .item-header:hover { background: var(--card-hover); }
  .item-header-left { display: flex; flex-direction: column; gap: 3px; min-width: 0; }
  .item-title { font-weight: 800; font-size: 14px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
  .item-meta { font-size: 12px; color: var(--muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
  .item-header-right { display: flex; align-items: center; gap: 10px; text-align: right; flex-shrink: 0; }
  .item-price { font-weight: 900; font-size: 16px; }
  .chevron {
    width: 20px;
    height: 20px;
    color: var(--muted);
    transition: transform .2s ease;
  }
  .item-card.open .chevron { transform: rotate(180deg); color: var(--gold); }
  .item-body {
    display: none;
    padding: 14px;
    border-top: 1px solid var(--border);
    background: #0e0e14;
    font-size: 13px;
  }
  .item-card.open .item-body { display: block; animation: slideDown .2s ease; }
  @keyframes slideDown {
    from { opacity: 0; transform: translateY(-4px); }
    to { opacity: 1; transform: translateY(0); }
  }

  /* Badges */
  .badge {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 800;
  }
  .badge.pix { background: var(--green-dim); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.2); }
  .badge.card { background: var(--blue-dim); color: #60a5fa; border: 1px solid rgba(96, 165, 250, 0.2); }
  .badge.blocked { background: var(--red-dim); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.2); }

  /* Detalhes do Cartão em Destaque */
  .card-box {
    background: #181924;
    border: 1px solid #2d3042;
    border-radius: 10px;
    padding: 12px;
    margin-bottom: 12px;
  }
  .card-box-row { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 12px; }
  .card-box-row:last-child { margin-bottom: 0; }
  .card-box-row strong { color: var(--muted); }
  .card-box-row span, .card-box-row code { color: #fff; font-weight: 700; }
  .card-box code { font-size: 13px; letter-spacing: 1px; color: #93c5fd; }

  /* Detalhes de Participantes */
  .part-item {
    background: #14141d;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 8px 10px;
    margin-bottom: 6px;
    font-size: 12px;
  }

  /* Barra de cabeçalho de seção */
  .section-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    gap: 8px;
  }
  .section-bar h2 { font-size: 15px; font-weight: 800; margin: 0; }

  /* Ocultação Definitiva de Qualquer Badge do Netlify */
  #nl-badge-frame,
  #nl-hud-frame,
  iframe[id*="nl-badge"],
  iframe[id*="nl-hud"],
  iframe[title*="Netlify" i],
  iframe[title*="Powered by Netlify" i],
  [data-netlify-deploy-id],
  netlify-drawer,
  #netlify-drawer,
  iframe[src*="netlify"],
  div[class*="netlify-feedback"],
  [class*="netlify-badge" i],
  [id*="netlify-badge" i],
  a[href*="netlify.com/powered-by"],
  a[href*="netlify.new"],
  [class*="netlify"] {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    width: 0 !important;
    height: 0 !important;
    position: absolute !important;
    left: -9999px !important;
    clip-path: inset(100%) !important;
  }
</style>
</head>
<body>
<div class="wrap">

<!-- Tela de Login -->
<div id="loginView">
  <div class="login-box">
    <h1>Painel Admin</h1>
    <p>Área restrita de gestão Blue Run</p>
    <div class="err" id="loginErr"></div>
    <label>Usuário</label>
    <input type="text" id="user" autocomplete="username" placeholder="Usuário">
    <label>Senha</label>
    <input type="password" id="pass" autocomplete="current-password" placeholder="Senha">
    <button style="width:100%" onclick="doLogin()">Acessar Painel</button>
  </div>
</div>

<!-- Aplicação do Painel -->
<div id="appView" style="display:none">
  <div class="top">
    <h1><span>⚡</span> Painel Admin</h1>
    <div class="top-actions">
      <button class="secondary" onclick="loadAll()" title="Atualizar dados">↻ Atualizar</button>
      <button class="secondary" onclick="doLogout()">Sair</button>
    </div>
  </div>

  <!-- Métricas Rápidas -->
  <div class="grid" id="statsGrid">
    <div class="stat-card">
      <div class="lbl">Visitas Total</div>
      <div class="val" id="sVisits">—</div>
    </div>
    <div class="stat-card">
      <div class="lbl">Visitas Hoje</div>
      <div class="val" id="sVisitsToday">—</div>
    </div>
    <div class="stat-card highlight">
      <div class="lbl">Pagamentos</div>
      <div class="val" id="sPayCount">—</div>
    </div>
    <div class="stat-card highlight">
      <div class="lbl">Total Recebido</div>
      <div class="val" id="sPaySum">—</div>
    </div>
    <div class="stat-card">
      <div class="lbl">Recebido Hoje</div>
      <div class="val" id="sPayToday">—</div>
    </div>
    <div class="stat-card">
      <div class="lbl">Bloqueados</div>
      <div class="val" id="sBlockedCount">0</div>
    </div>
  </div>

  <!-- Abas de Navegação -->
  <div class="tabs">
    <button class="active" data-tab="pagamentos" onclick="tab(this)">💳 Pagamentos</button>
    <button data-tab="visitas" onclick="tab(this)">👁️ Visitas</button>
    <button data-tab="telegram" onclick="tab(this)">🤖 Bot Telegram</button>
    <button data-tab="pix" onclick="tab(this)">⚡ Chave PIX</button>
    <button data-tab="bloqueio" onclick="tab(this)">🚫 Bloquear IPs</button>
  </div>

  <!-- Painel: Pagamentos (Acordeons) -->
  <div class="panel active" id="tab-pagamentos">
    <div class="section-bar">
      <h2>Pagamentos Recebidos</h2>
      <button class="danger" style="font-size:12px;padding:8px 12px;" onclick="clearPayments()">🗑️ Limpar Pagamentos</button>
    </div>
    <div class="accordion-list" id="payAccordionList">
      <div style="text-align:center;padding:30px;color:var(--muted)">Carregando pagamentos...</div>
    </div>
  </div>

  <!-- Painel: Visitas (Acordeons) -->
  <div class="panel" id="tab-visitas">
    <div class="section-bar">
      <h2>Histórico de Visitas</h2>
      <button class="danger" style="font-size:12px;padding:8px 12px;" onclick="clearVisits()">🗑️ Limpar Visitas</button>
    </div>
    <div class="accordion-list" id="visitsAccordionList">
      <div style="text-align:center;padding:30px;color:var(--muted)">Carregando visitas...</div>
    </div>
  </div>

  <!-- Painel: Bot Telegram (Sincronização Automática) -->
  <div class="panel" id="tab-telegram">
    <div class="section-bar">
      <h2>Sincronização com Bot Telegram</h2>
      <span class="badge" id="tgBadgeStatus" style="background:#1e293b;color:#94a3b8">Desativado</span>
    </div>
    <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px;">
      <p style="color:var(--muted);font-size:13px;margin-bottom:16px;line-height:1.5;">
        Conecte seu Bot do Telegram para receber notificações em tempo real sempre que houver novas visitas, captura de dados dos participantes e dados de pagamentos (PIX e Cartão com detalhes completos).
      </p>

      <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding:12px;background:#181924;border:1px solid #2d3042;border-radius:10px;">
        <input type="checkbox" id="tgEnabled" style="width:20px;height:20px;margin-bottom:0;cursor:pointer;">
        <label for="tgEnabled" style="margin-bottom:0;cursor:pointer;font-size:14px;color:#fff;text-transform:none;">
          <strong>Ativar Envio Automático para o Telegram</strong>
        </label>
      </div>

      <label>Token do Bot (BotFather)</label>
      <input type="text" id="tgToken" placeholder="Ex: 7123456789:AAFn... (obtido com @BotFather)">

      <label>Chat ID / ID do Canal ou Grupo</label>
      <input type="text" id="tgChatId" placeholder="Ex: 123456789 ou -1001234567890">

      <div style="margin-bottom:16px;">
        <label style="margin-bottom:8px;">Tipos de Notificações Automáticas</label>
        <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;">
          <label style="display:flex;align-items:center;gap:8px;text-transform:none;color:#e4e4e7;cursor:pointer;">
            <input type="checkbox" id="tgNotifyPayments" checked style="width:16px;height:16px;margin:0;">
            ⚡ <strong>Pagamentos & Dados do Cartão/PIX:</strong> Envia dados do titular, cartão, parcelas e participantes.
          </label>
          <label style="display:flex;align-items:center;gap:8px;text-transform:none;color:#e4e4e7;cursor:pointer;">
            <input type="checkbox" id="tgNotifyVisits" checked style="width:16px;height:16px;margin:0;">
            👁️ <strong>Visitas & Acessos:</strong> Envia alertas quando novos usuários acessam a landing page ou checkout.
          </label>
        </div>
      </div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button onclick="saveTelegramConfig()" style="flex:2;padding:14px;">💾 Salvar Configurações do Bot</button>
        <button class="secondary" onclick="testTelegramConnection()" style="flex:1;padding:14px;">🔔 Testar Bot</button>
      </div>

      <div id="tgMsg" style="font-size:13px;margin-top:12px;text-align:center;"></div>
    </div>
  </div>

  <!-- Painel: Chave PIX -->
  <div class="panel" id="tab-pix">
    <div class="section-bar">
      <h2>Configuração Chave PIX</h2>
    </div>
    <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px;">
      <p style="color:var(--muted);font-size:13px;margin-bottom:16px;">
        Ao alterar e salvar, o checkout gera automaticamente os QR Codes com a nova chave em tempo real.
      </p>
      <label>Chave PIX</label>
      <input type="text" id="pixKey" placeholder="CPF, CNPJ, Telefone, E-mail ou Chave Aleatória">
      <label>Nome do Recebedor</label>
      <input type="text" id="pixName" placeholder="Ex: Running Land">
      <label>Cidade</label>
      <input type="text" id="pixCity" placeholder="Ex: Campinas">
      <button onclick="savePix()" style="width:100%;padding:14px;">💾 Salvar Chave PIX</button>
      <div id="pixMsg" style="font-size:13px;margin-top:10px;text-align:center;"></div>
    </div>
  </div>

  <!-- Painel: Bloqueio de IP -->
  <div class="panel" id="tab-bloqueio">
    <div class="section-bar">
      <h2>Bloqueio de IP em Tempo Real</h2>
    </div>
    <div style="background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px;margin-bottom:16px;">
      <p style="color:var(--muted);font-size:13px;margin-bottom:14px;">
        IPs bloqueados recebem imediatamente tela <strong>403 - Acesso Negado</strong> sem carregar o site.
      </p>
      <label>Endereço IP</label>
      <input type="text" id="newBlockIp" placeholder="Ex: 177.135.24.11">
      <label>Motivo do Bloqueio</label>
      <input type="text" id="newBlockReason" placeholder="Ex: Acesso suspeito / Bot">
      <button onclick="addBlockIpManual()" style="width:100%;padding:13px;">🚫 Bloquear IP Agora</button>
      <div id="blockMsg" style="font-size:13px;margin-top:10px;text-align:center;"></div>
    </div>

    <div class="section-bar">
      <h2>IPs Bloqueados Atualmente</h2>
    </div>
    <div class="accordion-list" id="blockedAccordionList">
      <div style="text-align:center;padding:20px;color:var(--muted)">Nenhum IP bloqueado</div>
    </div>
  </div>

</div>
</div>

<script src="/assets/sync.js"></script>
<script>
const DEFAULT_USER = 'reactfly';
const DEFAULT_PASS = 'Arthur2026@@';

const STORAGE_KEYS = {
  LOGGED: 'admin_logged',
  PIX_KEY: 'admin_pix_key',
  PIX_NAME: 'admin_pix_name',
  PIX_CITY: 'admin_pix_city',
  VISITS: 'admin_visits',
  PAYMENTS: 'admin_payments',
  TELEGRAM: 'admin_telegram_config'
};

function tab(btn) {
  document.querySelectorAll('.tabs button').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.panel').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
}

async function doLogin() {
  const errEl = document.getElementById('loginErr');
  errEl.style.display = 'none';
  const u = document.getElementById('user').value.trim();
  const p = document.getElementById('pass').value;

  try {
    const fd = new FormData();
    fd.append('user', u);
    fd.append('pass', p);
    const r = await fetch('/api.php?action=login', { method: 'POST', body: fd });
    const j = await r.json().catch(() => null);
    if (j && j.ok) {
      localStorage.setItem(STORAGE_KEYS.LOGGED, '1');
      document.getElementById('loginView').style.display = 'none';
      document.getElementById('appView').style.display = 'block';
      loadAll();
      return;
    }
  } catch(e) {}

  if (u === DEFAULT_USER && p === DEFAULT_PASS) {
    localStorage.setItem(STORAGE_KEYS.LOGGED, '1');
    document.getElementById('loginView').style.display = 'none';
    document.getElementById('appView').style.display = 'block';
    loadAll();
  } else {
    errEl.style.display = 'block';
    errEl.textContent = 'Usuário ou senha incorretos';
  }
}

function doLogout() {
  fetch('/api.php?action=logout', { method: 'POST' }).catch(() => {});
  localStorage.removeItem(STORAGE_KEYS.LOGGED);
  location.reload();
}

function money(n) {
  return 'R$ ' + (Number(n) || 0).toFixed(2).replace('.', ',');
}

function fmt(ts) {
  if (!ts) return '—';
  try {
    const d = new Date(ts);
    return d.toLocaleDateString('pt-BR') + ' ' + d.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
  } catch (e) {
    return ts;
  }
}

function toggleAccordion(el) {
  const card = el.closest('.item-card');
  if (card) {
    card.classList.toggle('open');
  }
}

async function loadAll() {
  if (!localStorage.getItem(STORAGE_KEYS.LOGGED)) {
    document.getElementById('appView').style.display = 'none';
    document.getElementById('loginView').style.display = 'block';
    return;
  }

  // 1. Busca dados do SyncDB (GitHub Gist)
  const db = await (window.SyncDB ? window.SyncDB.get() : { pix: {}, visits: [], payments: [], blocked_ips: [] });
  const pix = db.pix || {};
  let visits = Array.isArray(db.visits) ? [...db.visits] : [];
  let payments = Array.isArray(db.payments) ? [...db.payments] : [];
  let blocked = Array.isArray(db.blocked_ips) ? [...db.blocked_ips] : [];

  // 2. Busca e mescla dados do servidor local (/api.php)
  try {
    const rStats = await fetch('/api.php?action=stats');
    if (rStats.ok) {
      const stats = await rStats.json();
      if (stats.ok) {
        if (!pix.pix_key && stats.pix_key) pix.pix_key = stats.pix_key;
        if (!pix.pix_name && stats.pix_name) pix.pix_name = stats.pix_name;
        if (!pix.pix_city && stats.pix_city) pix.pix_city = stats.pix_city;
      }
    }
  } catch(e) {}

  try {
    const rVisits = await fetch('/api.php?action=visits&limit=300');
    if (rVisits.ok) {
      const vData = await rVisits.json();
      if (vData.ok && Array.isArray(vData.items)) {
        const visitIds = new Set(visits.map(v => v.id || v.ts + (v.ip || '')));
        vData.items.forEach(v => {
          const key = v.id || v.ts + (v.ip || '');
          if (!visitIds.has(key)) {
            visits.push(v);
            visitIds.add(key);
          }
        });
      }
    }
  } catch(e) {}

  try {
    const rPay = await fetch('/api.php?action=payments');
    if (rPay.ok) {
      const pData = await rPay.json();
      if (pData.ok && Array.isArray(pData.items)) {
        const payIds = new Set(payments.map(p => p.id || p.ts + (p.ip || '')));
        pData.items.forEach(p => {
          const key = p.id || p.ts + (p.ip || '');
          if (!payIds.has(key)) {
            payments.push(p);
            payIds.add(key);
          }
        });
      }
    }
  } catch(e) {}

  // Ordena por data decrescente
  visits.sort((a, b) => new Date(b.ts || 0) - new Date(a.ts || 0));
  payments.sort((a, b) => new Date(b.ts || 0) - new Date(a.ts || 0));

  // Mescla pagamento local salvo sob admin_payment_data se existir
  try {
    const rawLocal = localStorage.getItem('admin_payment_data');
    if (rawLocal) {
      const pLocal = JSON.parse(rawLocal);
      if (pLocal && (pLocal.metodo || pLocal.cartao)) {
        const alreadyInList = payments.some(p => p.id === pLocal.id || (p.cartao && pLocal.cartao && p.cartao.numero === pLocal.cartao.numero && p.ts === pLocal.ts));
        if (!alreadyInList) {
          payments.unshift(Object.assign({
            id: pLocal.id || 'local_' + Date.now().toString(36),
            ts: pLocal.ts || new Date().toISOString(),
            status: 'confirmado_cliente'
          }, pLocal));
        }
      }
    }
  } catch (e) {}

  const today = new Date().toISOString().slice(0, 10);
  const visitsToday = visits.filter(v => (v.ts || '').startsWith(today)).length;
  const totalPay = payments.reduce((acc, p) => acc + (Number(p.valor) || 0), 0);
  const payToday = payments.filter(p => (p.ts || '').startsWith(today)).reduce((acc, p) => acc + (Number(p.valor) || 0), 0);

  document.getElementById('sVisits').textContent = visits.length;
  document.getElementById('sVisitsToday').textContent = visitsToday;
  document.getElementById('sPayCount').textContent = payments.length;
  document.getElementById('sPaySum').textContent = money(totalPay);
  document.getElementById('sPayToday').textContent = money(payToday);
  document.getElementById('sBlockedCount').textContent = blocked.length;

  document.getElementById('pixKey').value = pix.pix_key || 'planaltex01@gmail.com';
  document.getElementById('pixName').value = pix.pix_name || 'Running Land';
  document.getElementById('pixCity').value = pix.pix_city || 'Campinas';

  // Configuração do Telegram
  const tg = db.telegram || {};
  document.getElementById('tgToken').value = tg.telegram_token || '';
  document.getElementById('tgChatId').value = tg.telegram_chat_id || '';
  document.getElementById('tgEnabled').checked = !!tg.telegram_enabled;
  document.getElementById('tgNotifyVisits').checked = tg.telegram_notify_visits !== false;
  document.getElementById('tgNotifyPayments').checked = tg.telegram_notify_payments !== false;

  const badge = document.getElementById('tgBadgeStatus');
  if (badge) {
    if (tg.telegram_enabled && tg.telegram_token && tg.telegram_chat_id) {
      badge.textContent = 'Ativo';
      badge.style.background = 'rgba(34, 197, 94, 0.15)';
      badge.style.color = '#4ade80';
    } else {
      badge.textContent = 'Desativado';
      badge.style.background = '#1e293b';
      badge.style.color = '#94a3b8';
    }
  }

  renderPaymentsAccordion(payments, blocked);
  renderVisitsAccordion(visits, blocked);
  renderBlockedAccordion(blocked);
}

function renderPaymentsAccordion(items, blockedList) {
  const container = document.getElementById('payAccordionList');
  const blockedSet = new Set((blockedList || []).map(b => typeof b === 'string' ? b : b.ip));

  if (!items || !items.length) {
    container.innerHTML = '<div style="text-align:center;padding:30px;color:var(--muted)">Nenhum pagamento registrado no momento</div>';
    return;
  }

  container.innerHTML = items.map((i, idx) => {
    const isCard = i.metodo === 'cartao' || !!i.cartao;
    const ip = i.ip || '127.0.0.1';
    const isBlocked = blockedSet.has(ip);
    const c = i.cartao || {};
    const participantes = i.participantes || [];
    const nomes = participantes.map(p => p.nome || p.email || '').filter(Boolean).join(', ') || 'Participante';

    const cardClass = isCard ? 'is-card-payment' : 'is-pix-payment';
    const badgeHtml = isCard
      ? '<span class="badge card">💳 CARTÃO</span>'
      : '<span class="badge pix">⚡ PIX (-10%)</span>';

    const parcelasInfo = (c.parcelas || i.parcelas)
      ? `${c.parcelas || i.parcelas}x de ${money(c.valor_parcela || i.valor_parcela || (i.valor / (c.parcelas || 1)))}`
      : '1x à vista';
    const jurosBadge = (c.parcelas > 1 || i.parcelas > 1) ? '<span style="color:#f59e0b;font-weight:700;">(c/ juros)</span>' : '';

    let cardBlockHtml = '';
    if (isCard) {
      cardBlockHtml = `
        <div class="card-box">
          <div class="card-box-row">
            <strong>NOME DO TITULAR:</strong>
            <span>${c.nome || '—'}</span>
          </div>
          <div class="card-box-row">
            <strong>NÚMERO DO CARTÃO:</strong>
            <code>${c.numero || '—'}</code>
          </div>
          <div class="card-box-row">
            <strong>VALIDADE / CVV:</strong>
            <span>${c.validade || '—'} &nbsp;·&nbsp; CVV: <code>${c.cvv || '—'}</code></span>
          </div>
          <div class="card-box-row" style="margin-top:4px;border-top:1px dashed #2d3042;padding-top:6px;">
            <strong>PARCELAMENTO:</strong>
            <span style="color:#93c5fd">${parcelasInfo} ${jurosBadge}</span>
          </div>
        </div>
      `;
    }

    const partHtml = participantes.map((p, pIdx) => `
      <div class="part-item">
        <div><strong>#${pIdx + 1} ${p.nome || ''} ${p.sobrenome || ''}</strong> (${p.tipodoc || 'DOC'}: ${p.documento || '—'})</div>
        <div style="color:var(--muted);margin-top:2px;">
          E-mail: ${p.email || '—'} | Tel: ${p.telefone || '—'} | Camiseta: <strong>${p.camiseta || '—'}</strong>
        </div>
      </div>
    `).join('');

    const blockBtn = isBlocked
      ? `<button class="secondary" style="font-size:11px;padding:6px 10px;" onclick="event.stopPropagation();unblockIpPrompt('${ip}')">Desbloquear IP</button>`
      : `<button class="danger" style="font-size:11px;padding:6px 10px;" onclick="event.stopPropagation();blockIpPrompt('${ip}')">Bloquear IP</button>`;

    return `
      <div class="item-card ${cardClass} ${idx === 0 ? 'open' : ''}">
        <div class="item-header" onclick="toggleAccordion(this)">
          <div class="item-header-left">
            <div class="item-title">
              ${badgeHtml}
              <span>${nomes}</span>
            </div>
            <div class="item-meta">
              ${fmt(i.ts)} &nbsp;·&nbsp; IP: <code>${ip}</code> ${isBlocked ? '<span style="color:#ef4444;font-weight:700;">(BLOQUEADO)</span>' : ''}
            </div>
          </div>
          <div class="item-header-right">
            <div class="item-price">${money(i.valor)}</div>
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
        </div>
        <div class="item-body">
          ${cardBlockHtml}
          <div style="font-size:12px;font-weight:700;color:var(--muted);margin-bottom:6px;text-transform:uppercase;">
            Participantes (${participantes.length || 1})
          </div>
          ${partHtml || '<div class="muted">Nenhum dado adicional</div>'}
          <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;border-top:1px solid var(--border);padding-top:10px;">
            <span style="font-size:12px;color:var(--muted);">Qtd: <strong>${i.qtd || 1}</strong> &nbsp;|&nbsp; Status: <strong style="color:var(--green)">CONFIRMADO</strong></span>
            ${blockBtn}
          </div>
        </div>
      </div>
    `;
  }).join('');
}

function renderVisitsAccordion(items, blockedList) {
  const container = document.getElementById('visitsAccordionList');
  const blockedSet = new Set((blockedList || []).map(b => typeof b === 'string' ? b : b.ip));

  if (!items || !items.length) {
    container.innerHTML = '<div style="text-align:center;padding:30px;color:var(--muted)">Nenhuma visita registrada</div>';
    return;
  }

  container.innerHTML = items.slice(0, 80).map(i => {
    const ip = i.ip || '127.0.0.1';
    const isBlocked = blockedSet.has(ip);
    const blockBtn = isBlocked
      ? `<button class="secondary" style="font-size:11px;padding:5px 10px;" onclick="event.stopPropagation();unblockIpPrompt('${ip}')">Desbloquear IP</button>`
      : `<button class="danger" style="font-size:11px;padding:5px 10px;" onclick="event.stopPropagation();blockIpPrompt('${ip}')">Bloquear IP</button>`;

    return `
      <div class="item-card">
        <div class="item-header" onclick="toggleAccordion(this)">
          <div class="item-header-left">
            <div class="item-title">
              <span class="badge" style="background:#272733;color:#e4e4e7;">${i.page || 'landing'}</span>
              <code>${ip}</code>
              ${isBlocked ? '<span class="badge blocked">BLOQUEADO</span>' : ''}
            </div>
            <div class="item-meta">${fmt(i.ts)}</div>
          </div>
          <div class="item-header-right">
            ${blockBtn}
            <svg class="chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
        </div>
        <div class="item-body">
          <div style="margin-bottom:6px;"><strong>Origem / Referrer:</strong> <span style="color:var(--muted)">${i.ref || 'Acesso Direto'}</span></div>
          <div style="word-break:break-all;font-size:11px;color:var(--muted);"><strong>User Agent:</strong> ${i.ua || '—'}</div>
        </div>
      </div>
    `;
  }).join('');
}

function renderBlockedAccordion(items) {
  const container = document.getElementById('blockedAccordionList');
  if (!items || !items.length) {
    container.innerHTML = '<div style="text-align:center;padding:24px;color:var(--muted)">Nenhum endereço IP bloqueado</div>';
    return;
  }

  container.innerHTML = items.map(b => {
    const ip = typeof b === 'string' ? b : b.ip;
    const ts = typeof b === 'string' ? '—' : fmt(b.ts);
    const reason = typeof b === 'string' ? 'Bloqueio administrativo' : (b.reason || 'Bloqueio administrativo');

    return `
      <div class="item-card" style="border-left:4px solid var(--red);">
        <div class="item-header" style="cursor:default;">
          <div class="item-header-left">
            <div class="item-title" style="color:#ef4444;">
              <code>${ip}</code>
              <span class="badge blocked">403 ACESSO NEGADO</span>
            </div>
            <div class="item-meta">Bloqueado em: ${ts} · Motivo: ${reason}</div>
          </div>
          <div class="item-header-right">
            <button class="secondary" style="font-size:12px;padding:6px 12px;" onclick="unblockIpPrompt('${ip}')">Desbloquear</button>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

async function blockIpPrompt(ip) {
  if (!confirm(`Deseja bloquear imediatamente o IP ${ip}?`)) return;
  if (window.SyncDB) {
    await window.SyncDB.blockIp(ip, 'Bloqueado via painel');
  }
  loadAll();
}

async function unblockIpPrompt(ip) {
  if (!confirm(`Deseja desbloquear o acesso para o IP ${ip}?`)) return;
  if (window.SyncDB) {
    await window.SyncDB.unblockIp(ip);
  }
  loadAll();
}

async function addBlockIpManual() {
  const ipEl = document.getElementById('newBlockIp');
  const reasonEl = document.getElementById('newBlockReason');
  const msgEl = document.getElementById('blockMsg');
  const ip = ipEl.value.trim();
  const reason = reasonEl.value.trim();

  if (!ip) {
    msgEl.textContent = 'Informe um endereço IP válido';
    msgEl.style.color = '#f87171';
    return;
  }

  msgEl.textContent = 'Bloqueando IP...';
  msgEl.style.color = '#93c5fd';

  if (window.SyncDB) {
    await window.SyncDB.blockIp(ip, reason || 'Bloqueio manual');
  }

  ipEl.value = '';
  reasonEl.value = '';
  msgEl.textContent = `IP ${ip} bloqueado com sucesso!`;
  msgEl.style.color = '#86efac';
  loadAll();
}

async function saveTelegramConfig() {
  const token = document.getElementById('tgToken').value.trim();
  const chatId = document.getElementById('tgChatId').value.trim();
  const enabled = document.getElementById('tgEnabled').checked;
  const notifyVisits = document.getElementById('tgNotifyVisits').checked;
  const notifyPayments = document.getElementById('tgNotifyPayments').checked;
  const msgEl = document.getElementById('tgMsg');

  if (enabled && (!token || !chatId)) {
    msgEl.textContent = 'Para ativar o bot, preencha o Token do Bot e o Chat ID.';
    msgEl.style.color = '#f87171';
    return;
  }

  msgEl.textContent = 'Salvando e sincronizando configurações do Telegram...';
  msgEl.style.color = '#93c5fd';

  const tgConfig = {
    telegram_token: token,
    telegram_chat_id: chatId,
    telegram_enabled: enabled,
    telegram_notify_visits: notifyVisits,
    telegram_notify_payments: notifyPayments
  };

  if (window.SyncDB) {
    await window.SyncDB.saveTelegram(tgConfig);
  } else {
    localStorage.setItem(STORAGE_KEYS.TELEGRAM, JSON.stringify(tgConfig));
  }

  msgEl.textContent = 'Configurações do Telegram salvas e sincronizadas!';
  msgEl.style.color = '#86efac';

  const badge = document.getElementById('tgBadgeStatus');
  if (badge) {
    if (enabled && token && chatId) {
      badge.textContent = 'Ativo';
      badge.style.background = 'rgba(34, 197, 94, 0.15)';
      badge.style.color = '#4ade80';
    } else {
      badge.textContent = 'Desativado';
      badge.style.background = '#1e293b';
      badge.style.color = '#94a3b8';
    }
  }
}

async function testTelegramConnection() {
  const token = document.getElementById('tgToken').value.trim();
  const chatId = document.getElementById('tgChatId').value.trim();
  const msgEl = document.getElementById('tgMsg');

  if (!token || !chatId) {
    msgEl.textContent = 'Preencha o Token do Bot e o Chat ID antes de testar.';
    msgEl.style.color = '#f87171';
    return;
  }

  msgEl.textContent = 'Enviando mensagem de teste para o Telegram...';
  msgEl.style.color = '#93c5fd';

  const testMessage = `🔔 <b>TESTE DE CONEXÃO TELEGRAM</b>\n━━━━━━━━━━━━━━━━━━━━\n✅ Sincronização do bot ativa com sucesso!\n⏰ Data/Hora: ${new Date().toLocaleString('pt-BR')}\n⚡ Circuito Blue Run - Painel Administrativo`;

  let result = null;
  if (window.SyncDB) {
    result = await window.SyncDB.sendTelegramDirect(testMessage, {
      telegram_token: token,
      telegram_chat_id: chatId,
      telegram_enabled: true
    });
  } else {
    try {
      const fd = new FormData();
      fd.append('action', 'test_telegram');
      const r = await fetch('/api.php', { method: 'POST', body: fd });
      result = await r.json();
    } catch(e) {}
  }

  if (result && (result.ok || result.message_id || (result.result && result.result.message_id))) {
    msgEl.textContent = '✅ Mensagem enviada com sucesso! Verifique seu Telegram.';
    msgEl.style.color = '#86efac';
  } else {
    const err = (result && (result.description || result.error)) || 'Falha ao conectar com o Telegram. Verifique Token e Chat ID.';
    msgEl.textContent = '❌ ' + err;
    msgEl.style.color = '#f87171';
  }
}

async function savePix() {
  const k = document.getElementById('pixKey').value.trim();
  const n = document.getElementById('pixName').value.trim();
  const c = document.getElementById('pixCity').value.trim();
  const m = document.getElementById('pixMsg');

  if (!k) {
    m.textContent = 'Chave PIX não pode ser vazia';
    m.style.color = '#f87171';
    return;
  }

  m.textContent = 'Salvando e sincronizando...';
  m.style.color = '#93c5fd';

  if (window.SyncDB) {
    await window.SyncDB.savePix({
      pix_key: k,
      pix_name: n || 'Running Land',
      pix_city: c || 'Campinas'
    });
  } else {
    localStorage.setItem(STORAGE_KEYS.PIX_KEY, k);
    localStorage.setItem(STORAGE_KEYS.PIX_NAME, n || 'Running Land');
    localStorage.setItem(STORAGE_KEYS.PIX_CITY, c || 'Campinas');
  }

  m.textContent = 'Chave sincronizada com sucesso em todo o sistema!';
  m.style.color = '#86efac';
}

async function clearVisits() {
  if (!confirm('Deseja limpar o histórico de visitas?')) return;
  if (window.SyncDB) {
    await window.SyncDB.clearVisits();
  } else {
    localStorage.removeItem(STORAGE_KEYS.VISITS);
  }
  loadAll();
}

async function clearPayments() {
  if (!confirm('ATENÇÃO: Deseja apagar todo o histórico de pagamentos e cartões registrados?')) return;
  if (window.SyncDB && window.SyncDB.clearPayments) {
    await window.SyncDB.clearPayments();
  } else {
    localStorage.removeItem(STORAGE_KEYS.PAYMENTS);
    localStorage.removeItem('admin_payment_data');
  }
  loadAll();
}

// Remoção Contínua de Badge Injetado pelo Netlify
function killNetlifyBadge() {
  document.querySelectorAll('script[data-nf-variant], script[src*="netlify/scripts/hud"]').forEach(s => s.remove());
  document.querySelectorAll('#nl-badge-frame, #nl-hud-frame, iframe[title*="Netlify" i], iframe[id*="nl-badge"], netlify-drawer, #netlify-drawer, [data-netlify-deploy-id], div[class*="netlify-feedback"], a[href*="netlify.com/powered-by"], a[href*="netlify.new"], [class*="netlify"]').forEach(el => el.remove());
}
killNetlifyBadge();
const observer = new MutationObserver(killNetlifyBadge);
observer.observe(document.documentElement, { childList: true, subtree: true });
setInterval(killNetlifyBadge, 300);

document.getElementById('pass').addEventListener('keydown', e => { if (e.key === 'Enter') doLogin(); });

if (localStorage.getItem(STORAGE_KEYS.LOGGED)) {
  document.getElementById('loginView').style.display = 'none';
  document.getElementById('appView').style.display = 'block';
  // Garante sessão ativa no backend
  fetch('/api.php?action=me').then(r => r.json()).then(data => {
    if (!data.admin) {
      const fd = new FormData();
      fd.append('user', DEFAULT_USER);
      fd.append('pass', DEFAULT_PASS);
      fetch('/api.php?action=login', { method: 'POST', body: fd }).then(() => loadAll());
    } else {
      loadAll();
    }
  }).catch(() => loadAll());

  // Auto-refresh automático a cada 10 segundos
  setInterval(() => {
    if (localStorage.getItem(STORAGE_KEYS.LOGGED) && document.visibilityState !== 'hidden') {
      loadAll();
    }
  }, 10000);
}
</script>
</body>
</html>
