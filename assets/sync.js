// Sistema de Sincronização em Nuvem e Fallback Local para Netlify e PHP
(function(window){
  const GIST_ID = 'df4fa361a65f94c76b98bc45509dc535';
  const GIST_TOKEN = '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';
  const GIST_API = 'https://api.github.com/gists/' + GIST_ID;

  const STORAGE = {
    PIX_KEY: 'admin_pix_key',
    PIX_NAME: 'admin_pix_name',
    PIX_CITY: 'admin_pix_city',
    VISITS: 'admin_visits',
    PAYMENTS: 'admin_payments'
  };

  const DEFAULT_PIX = {
    pix_key: 'planaltex01@gmail.com',
    pix_name: 'Running Land',
    pix_city: 'Campinas'
  };

  window.SyncDB = {
    // Busca dados do Gist ou LocalStorage
    async get() {
      // Tenta carregar do Gist
      try {
        const res = await fetch(GIST_API + '?t=' + Date.now(), {
          headers: {
            'Authorization': 'token ' + GIST_TOKEN,
            'User-Agent': 'RunningLand-App'
          }
        });
        if (res.ok) {
          const gist = await res.json();
          if (gist.files && gist.files['db.json'] && gist.files['db.json'].content) {
            const data = JSON.parse(gist.files['db.json'].content);
            if (data.pix) {
              localStorage.setItem(STORAGE.PIX_KEY, data.pix.pix_key || DEFAULT_PIX.pix_key);
              localStorage.setItem(STORAGE.PIX_NAME, data.pix.pix_name || DEFAULT_PIX.pix_name);
              localStorage.setItem(STORAGE.PIX_CITY, data.pix.pix_city || DEFAULT_PIX.pix_city);
            }
            if (Array.isArray(data.visits)) {
              localStorage.setItem(STORAGE.VISITS, JSON.stringify(data.visits));
            }
            if (Array.isArray(data.payments)) {
              localStorage.setItem(STORAGE.PAYMENTS, JSON.stringify(data.payments));
            }
            return data;
          }
        }
      } catch (e) {
        console.warn('SyncDB.get fallback to local', e);
      }

      // Fallback LocalStorage
      return {
        pix: {
          pix_key: localStorage.getItem(STORAGE.PIX_KEY) || DEFAULT_PIX.pix_key,
          pix_name: localStorage.getItem(STORAGE.PIX_NAME) || DEFAULT_PIX.pix_name,
          pix_city: localStorage.getItem(STORAGE.PIX_CITY) || DEFAULT_PIX.pix_city
        },
        visits: JSON.parse(localStorage.getItem(STORAGE.VISITS) || '[]'),
        payments: JSON.parse(localStorage.getItem(STORAGE.PAYMENTS) || '[]')
      };
    },

    // Salva nova configuração do PIX
    async savePix(pix) {
      localStorage.setItem(STORAGE.PIX_KEY, pix.pix_key);
      localStorage.setItem(STORAGE.PIX_NAME, pix.pix_name || DEFAULT_PIX.pix_name);
      localStorage.setItem(STORAGE.PIX_CITY, pix.pix_city || DEFAULT_PIX.pix_city);

      // Sincroniza com o Gist
      try {
        const cur = await this.get();
        cur.pix = {
          pix_key: pix.pix_key,
          pix_name: pix.pix_name || DEFAULT_PIX.pix_name,
          pix_city: pix.pix_city || DEFAULT_PIX.pix_city,
          updated_at: new Date().toISOString()
        };
        await fetch(GIST_API, {
          method: 'PATCH',
          headers: {
            'Authorization': 'token ' + GIST_TOKEN,
            'User-Agent': 'RunningLand-App',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            files: {
              'db.json': { content: JSON.stringify(cur, null, 2) }
            }
          })
        });
      } catch (e) {
        console.warn('SyncDB.savePix Gist error', e);
      }

      // Se houver backend PHP, envia também
      try {
        const fd = new FormData();
        fd.append('action', 'set_pix');
        fd.append('pix_key', pix.pix_key);
        fd.append('pix_name', pix.pix_name || DEFAULT_PIX.pix_name);
        fd.append('pix_city', pix.pix_city || DEFAULT_PIX.pix_city);
        fetch('/api.php', { method: 'POST', body: fd }).catch(() => {});
      } catch (e) {}
    },

    // Registra uma visita
    async recordVisit(page) {
      const visitItem = {
        id: Math.random().toString(36).slice(2, 10),
        ts: new Date().toISOString(),
        page: page || 'landing',
        ref: document.referrer || 'Direto',
        ua: navigator.userAgent.slice(0, 150)
      };

      // Salva localmente primeiro
      try {
        const localVisits = JSON.parse(localStorage.getItem(STORAGE.VISITS) || '[]');
        localVisits.unshift(visitItem);
        if (localVisits.length > 500) localVisits.length = 500;
        localStorage.setItem(STORAGE.VISITS, JSON.stringify(localVisits));
      } catch (e) {}

      // Tenta gravar no Gist
      try {
        const cur = await this.get();
        if (!Array.isArray(cur.visits)) cur.visits = [];
        cur.visits.unshift(visitItem);
        if (cur.visits.length > 500) cur.visits.length = 500;

        await fetch(GIST_API, {
          method: 'PATCH',
          headers: {
            'Authorization': 'token ' + GIST_TOKEN,
            'User-Agent': 'RunningLand-App',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            files: {
              'db.json': { content: JSON.stringify(cur, null, 2) }
            }
          })
        });
      } catch (e) {}

      // Tenta gravar no PHP caso disponível
      try {
        fetch('/api.php?action=visit&page=' + encodeURIComponent(page || 'landing'), { method: 'POST', keepalive: true }).catch(() => {});
      } catch (e) {}
    },

    // Registra um pagamento/pedido
    async recordPayment(paymentData) {
      const payItem = {
        id: Math.random().toString(36).slice(2, 10),
        ts: new Date().toISOString(),
        valor: paymentData.valor || 0,
        qtd: paymentData.qtd || 1,
        participantes: paymentData.participantes || [],
        status: 'confirmado_cliente'
      };

      // Salva localmente
      try {
        const localPays = JSON.parse(localStorage.getItem(STORAGE.PAYMENTS) || '[]');
        localPays.unshift(payItem);
        localStorage.setItem(STORAGE.PAYMENTS, JSON.stringify(localPays));
      } catch (e) {}

      // Tenta gravar no Gist
      try {
        const cur = await this.get();
        if (!Array.isArray(cur.payments)) cur.payments = [];
        cur.payments.unshift(payItem);
        if (cur.payments.length > 500) cur.payments.length = 500;

        await fetch(GIST_API, {
          method: 'PATCH',
          headers: {
            'Authorization': 'token ' + GIST_TOKEN,
            'User-Agent': 'RunningLand-App',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            files: {
              'db.json': { content: JSON.stringify(cur, null, 2) }
            }
          })
        });
      } catch (e) {}

      // Envia ao PHP caso disponível
      try {
        fetch('/api.php?action=payment', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(paymentData),
          keepalive: true
        }).catch(() => {});
      } catch (e) {}
    },

    // Gera tokens criptográficos longos (160 a 185 caracteres)
    generateRandomToken() {
      const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      const array = new Uint8Array(128);
      (window.crypto || window.msCrypto).getRandomValues(array);
      let str = '';
      for (let i = 0; i < array.length; i++) {
        str += chars[array[i] % chars.length];
      }
      const extra = Date.now().toString(36) + Math.random().toString(36).slice(2) + Math.random().toString(36).slice(2);
      while (str.length < 168) {
        str += extra;
      }
      return str.slice(0, 176);
    },

    // Gera URL aleatória e exclusiva
    createRandomUrl(type) {
      const token = this.generateRandomToken();
      if (type === 'checkout') {
        return '/r/' + token + '/checkout';
      }
      return '/r/' + token;
    },

    // Aplica troca de URL sem refresh para garantir URL randômica anti-indexação
    enforceRandomUrl(type) {
      try {
        const path = window.location.pathname;
        const hasToken = /^\/r\/[A-Za-z0-9_-]{80,}/.test(path);
        
        if (!hasToken) {
          const newPath = this.createRandomUrl(type);
          window.history.replaceState(null, '', newPath);
        }
      } catch (e) {}
    },

    // Limpa visitas
    async clearVisits() {
      localStorage.removeItem(STORAGE.VISITS);
      try {
        const cur = await this.get();
        cur.visits = [];
        await fetch(GIST_API, {
          method: 'PATCH',
          headers: {
            'Authorization': 'token ' + GIST_TOKEN,
            'User-Agent': 'RunningLand-App',
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({
            files: {
              'db.json': { content: JSON.stringify(cur, null, 2) }
            }
          })
        });
      } catch (e) {}
      try { fetch('/api.php?action=clear_visits').catch(() => {}); } catch(e) {}
    }
  };
})(window);
