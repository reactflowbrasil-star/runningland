<?php
session_start();
$logged = !empty($_SESSION['admin_ok']);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Painel</title>
<style>
  :root { --bg:#0f0f12; --card:#1a1a22; --border:#2a2a35; --green:#22c55e; --gold:#eda507; --text:#e4e4e7; --muted:#71717a; }
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:system-ui,-apple-system,sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
  a{color:var(--gold)}
  .wrap{max-width:1100px;margin:0 auto;padding:24px 16px 60px}
  .login-box{max-width:380px;margin:12vh auto;background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px}
  .login-box h1{font-size:20px;margin-bottom:6px}
  .login-box p{color:var(--muted);font-size:13px;margin-bottom:20px}
  label{display:block;font-size:12px;font-weight:600;color:var(--muted);margin-bottom:6px}
  input,select{width:100%;padding:12px 14px;border-radius:10px;border:1px solid var(--border);background:#121218;color:var(--text);font-size:14px;margin-bottom:14px}
  input:focus{outline:none;border-color:var(--gold)}
  button,.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;background:var(--gold);color:#111;border:none;font-weight:800;font-size:14px;padding:12px 18px;border-radius:10px;cursor:pointer}
  button.secondary{background:transparent;color:var(--text);border:1px solid var(--border)}
  button.danger{background:#7f1d1d;color:#fff}
  button:hover{filter:brightness(1.08)}
  .err{color:#f87171;font-size:13px;margin-bottom:12px;display:none}
  .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;flex-wrap:wrap;gap:12px}
  .top h1{font-size:22px}
  .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:28px}
  .card{background:var(--card);border:1px solid var(--border);border-radius:14px;padding:18px}
  .card .lbl{font-size:12px;color:var(--muted);margin-bottom:6px}
  .card .val{font-size:26px;font-weight:800}
  .card .val small{font-size:14px;font-weight:600;color:var(--muted)}
  h2{font-size:16px;margin:24px 0 12px}
  table{width:100%;border-collapse:collapse;font-size:13px}
  th,td{text-align:left;padding:10px 8px;border-bottom:1px solid var(--border)}
  th{color:var(--muted);font-weight:600;font-size:11px;text-transform:uppercase}
  .tabs{display:flex;gap:8px;margin-bottom:16px;flex-wrap:wrap}
  .tabs button{background:var(--card);color:var(--text);border:1px solid var(--border);font-weight:600}
  .tabs button.active{background:var(--gold);color:#111}
  .panel{display:none}
  .panel.active{display:block}
  .row{display:flex;gap:10px;flex-wrap:wrap;align-items:end}
  .row > div{flex:1;min-width:160px}
  .badge{display:inline-block;padding:3px 8px;border-radius:6px;font-size:11px;font-weight:700;background:#14532d;color:#86efac}
  .muted{color:var(--muted);font-size:12px}
  .scroll{overflow-x:auto;max-height:420px;overflow-y:auto}
</style>
</head>
<body>
<div class="wrap">

<div id="loginView" style="<?= $logged ? 'display:none' : '' ?>">
  <div class="login-box">
    <h1>Painel</h1>
    <p>Acesso restrito</p>
    <div class="err" id="loginErr"></div>
    <label>Usuário</label>
    <input type="text" id="user" autocomplete="username">
    <label>Senha</label>
    <input type="password" id="pass" autocomplete="current-password">
    <button style="width:100%" onclick="doLogin()">Entrar</button>
  </div>
</div>

<div id="appView" style="<?= $logged ? '' : 'display:none' ?>">
  <div class="top">
    <h1>Painel · Circuito</h1>
    <div style="display:flex;gap:8px">
      <button class="secondary" onclick="loadAll()">Atualizar</button>
      <button class="secondary" onclick="doLogout()">Sair</button>
    </div>
  </div>

  <div class="grid" id="statsGrid">
    <div class="card"><div class="lbl">Visitas (total)</div><div class="val" id="sVisits">—</div></div>
    <div class="card"><div class="lbl">Visitas hoje</div><div class="val" id="sVisitsToday">—</div></div>
    <div class="card"><div class="lbl">Pagamentos</div><div class="val" id="sPayCount">—</div></div>
    <div class="card"><div class="lbl">Total recebido</div><div class="val" id="sPaySum">—</div></div>
    <div class="card"><div class="lbl">Hoje (R$)</div><div class="val" id="sPayToday">—</div></div>
  </div>

  <div class="tabs">
    <button class="active" data-tab="visitas" onclick="tab(this)">Visitas</button>
    <button data-tab="pagamentos" onclick="tab(this)">Pagamentos</button>
    <button data-tab="pix" onclick="tab(this)">Chave PIX</button>
  </div>

  <div class="panel active" id="tab-visitas">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
      <h2 style="margin:0">Últimas visitas</h2>
      <button class="danger" onclick="clearVisits()">Limpar visitas</button>
    </div>
    <div class="card scroll">
      <table>
        <thead><tr><th>Data</th><th>Página</th><th>IP</th><th>Origem</th></tr></thead>
        <tbody id="visitsBody"><tr><td colspan="4" class="muted">Carregando…</td></tr></tbody>
      </table>
    </div>
  </div>

  <div class="panel" id="tab-pagamentos">
    <h2>Pagamentos confirmados (cliente)</h2>
    <div class="card scroll">
      <table>
        <thead><tr><th>Data</th><th>Valor</th><th>Qtd</th><th>Participantes</th><th>IP</th></tr></thead>
        <tbody id="payBody"><tr><td colspan="5" class="muted">Carregando…</td></tr></tbody>
      </table>
    </div>
  </div>

  <div class="panel" id="tab-pix">
    <h2>Chave PIX</h2>
    <div class="card">
      <p class="muted" style="margin-bottom:14px">Alterar a chave atualiza o checkout automaticamente.</p>
      <div class="row">
        <div>
          <label>Chave PIX</label>
          <input type="text" id="pixKey" placeholder="email, cpf, telefone ou aleatória">
        </div>
        <div>
          <label>Nome no PIX</label>
          <input type="text" id="pixName" placeholder="Recebedor">
        </div>
        <div>
          <label>Cidade</label>
          <input type="text" id="pixCity" placeholder="Cidade">
        </div>
      </div>
      <button onclick="savePix()">Salvar chave PIX</button>
      <span id="pixMsg" class="muted" style="margin-left:12px"></span>
    </div>
  </div>
</div>

</div>
<script>
const API = (function(){
  var p = location.pathname.replace(/\/painel(\/.*)?$/, '');
  return (p ? p : '') + '/api.php';
})();

function tab(btn){
  document.querySelectorAll('.tabs button').forEach(b=>b.classList.remove('active'));
  document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('tab-'+btn.dataset.tab).classList.add('active');
}

async function doLogin(){
  const errEl = document.getElementById('loginErr');
  errEl.style.display = 'none';
  try {
    const fd = new FormData();
    fd.append('action','login');
    fd.append('user', document.getElementById('user').value.trim());
    fd.append('pass', document.getElementById('pass').value);
    const r = await fetch(API, {method:'POST', body:fd, credentials:'same-origin'});
    const j = await r.json();
    if(!j.ok){
      errEl.style.display='block';
      errEl.textContent = j.error || 'Credenciais inválidas';
      return;
    }
    document.getElementById('loginView').style.display='none';
    document.getElementById('appView').style.display='block';
    loadAll();
  } catch(e) {
    errEl.style.display = 'block';
    errEl.textContent = 'Erro de conexão: ' + e.message;
  }
}

async function doLogout(){
  try { await fetch(API+'?action=logout', {credentials:'same-origin'}); } catch(e){}
  location.reload();
}

function money(n){
  return 'R$ ' + (Number(n)||0).toFixed(2).replace('.',',');
}
function fmt(ts){
  if(!ts) return '—';
  try { return new Date(ts).toLocaleString('pt-BR'); } catch(e){ return ts; }
}

async function loadAll(){
  try {
    const s = await fetch(API+'?action=stats', {credentials:'same-origin'}).then(r=>r.json());
    if(!s || !s.ok){
      if(s && s.error==='unauthorized') {
        document.getElementById('appView').style.display='none';
        document.getElementById('loginView').style.display='block';
      }
      return;
    }
    document.getElementById('sVisits').textContent = s.visits_total ?? 0;
    document.getElementById('sVisitsToday').textContent = s.visits_today ?? 0;
    document.getElementById('sPayCount').textContent = s.payments_total ?? 0;
    document.getElementById('sPaySum').textContent = money(s.payments_sum);
    document.getElementById('sPayToday').textContent = money(s.payments_today_sum);
    document.getElementById('pixKey').value = s.pix_key||'';
    document.getElementById('pixName').value = s.pix_name||'';
    document.getElementById('pixCity').value = s.pix_city||'';

    const v = await fetch(API+'?action=visits&limit=200', {credentials:'same-origin'}).then(r=>r.json());
    const vb = document.getElementById('visitsBody');
    if(!v || !v.items || !v.items.length) {
      vb.innerHTML='<tr><td colspan="4" class="muted">Nenhuma visita registrada</td></tr>';
    } else {
      vb.innerHTML = v.items.map(i=>`<tr>
        <td>${fmt(i.ts)}</td>
        <td><span class="badge">${i.page||'—'}</span></td>
        <td>${i.ip||'—'}</td>
        <td class="muted">${(i.ref||'—').slice(0,60)}</td>
      </tr>`).join('');
    }

    const p = await fetch(API+'?action=payments', {credentials:'same-origin'}).then(r=>r.json());
    const pb = document.getElementById('payBody');
    if(!p || !p.items || !p.items.length) {
      pb.innerHTML='<tr><td colspan="5" class="muted">Nenhum pagamento registrado</td></tr>';
    } else {
      pb.innerHTML = p.items.map(i=>{
        const nomes = (i.participantes||[]).map(x=>x.nome||x.email||'').filter(Boolean).join(', ');
        return `<tr>
          <td>${fmt(i.ts)}</td>
          <td><strong>${money(i.valor)}</strong></td>
          <td>${i.qtd||'—'}</td>
          <td class="muted">${nomes||'—'}</td>
          <td>${i.ip||'—'}</td>
        </tr>`;
      }).join('');
    }
  } catch(e) {
    console.error('Erro ao carregar dados:', e);
  }
}

async function savePix(){
  const fd = new FormData();
  fd.append('action','set_pix');
  fd.append('pix_key', document.getElementById('pixKey').value);
  fd.append('pix_name', document.getElementById('pixName').value);
  fd.append('pix_city', document.getElementById('pixCity').value);
  const j = await fetch(API, {method:'POST', body:fd, credentials:'same-origin'}).then(r=>r.json());
  const m = document.getElementById('pixMsg');
  m.textContent = j.ok ? 'Salvo!' : (j.error||'Erro');
  m.style.color = j.ok ? '#86efac' : '#f87171';
}

async function clearVisits(){
  if(!confirm('Limpar todas as visitas?')) return;
  await fetch(API+'?action=clear_visits', {credentials:'same-origin'});
  loadAll();
}

document.getElementById('pass').addEventListener('keydown', e=>{ if(e.key==='Enter') doLogin(); });
<?php if ($logged): ?>loadAll();<?php endif; ?>
</script>
</body>
</html>
