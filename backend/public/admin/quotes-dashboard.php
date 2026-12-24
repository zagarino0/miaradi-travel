<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Demandes de devis — MIARADI-TRAVEL</title>
<style>
:root{--ink:#292635;--muted:#858293;--line:#ece9f1;--paper:#f7f6fb;--white:#fff;--accent:#922d20;--accent-soft:#f7e9e5;--purple:#7465d3;--purple-soft:#f0edff;--green:#26835a;--green-soft:#e8f7ef;--amber:#a86e09;--amber-soft:#fff4df;--blue:#377bb7;--blue-soft:#eaf4ff}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.55 Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif}button,input,textarea,select{font:inherit}button{cursor:pointer}button:focus-visible,input:focus-visible,textarea:focus-visible,select:focus-visible{outline:3px solid #c5bdf4;outline-offset:2px}
.page{max-width:1600px;margin:auto;padding:32px clamp(14px,3vw,42px) 60px}.heading{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:24px}.eyebrow{font-size:10px;font-weight:800;letter-spacing:.17em;text-transform:uppercase;color:var(--accent)}h1{font-size:clamp(26px,3vw,34px);letter-spacing:-.045em;line-height:1.15;margin:7px 0 8px}.sub{color:var(--muted);margin:0}.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid var(--accent);border-radius:10px;background:var(--accent);color:#fff;padding:10px 15px;font-weight:750;font-size:12px}.btn:hover{background:#762218}.btn:disabled{opacity:.55;cursor:wait}.btn-light{background:#fff;color:var(--ink);border-color:var(--line)}.btn-light:hover{background:#f4f1fa}.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:22px}.stat{position:relative;min-height:125px;padding:20px 20px 18px 76px;border:1px solid var(--line);border-radius:15px;background:#fff;box-shadow:0 5px 22px #2c234008}.stat-icon{position:absolute;left:20px;top:21px;width:40px;height:40px;display:grid;place-items:center;border-radius:12px;background:var(--purple-soft);color:var(--purple);font-size:18px}.stat:nth-child(2) .stat-icon{background:var(--amber-soft);color:var(--amber)}.stat:nth-child(3) .stat-icon{background:var(--blue-soft);color:var(--blue)}.stat:nth-child(4) .stat-icon{background:var(--green-soft);color:var(--green)}.stat-label{font-size:11px;color:var(--muted);font-weight:700}.stat-value{font-size:30px;line-height:1.2;font-weight:850;letter-spacing:-.05em;margin:7px 0 3px}.stat-note{font-size:10px;color:#a09baa}.stat-link{cursor:pointer;transition:border-color .15s,box-shadow .15s}.stat-link:hover,.stat-link:focus-visible{border-color:#c9c0f4;box-shadow:0 0 0 3px #7465d31a}.stat-link[aria-pressed="true"]{border-color:#b9adef;box-shadow:inset 0 0 0 1px #b9adef}
.workspace{display:grid;grid-template-columns:minmax(310px,.78fr) minmax(0,1.22fr);gap:18px;align-items:start}.panel{min-width:0;background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 5px 22px #2c234008}.list-panel{padding:19px}.panel-head{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:15px}.panel-head h2{font-size:17px;margin:0;letter-spacing:-.025em}.count{white-space:nowrap;padding:6px 9px;background:var(--purple-soft);color:#6558bd;border-radius:8px;font-size:10px;font-weight:800}.inbox-toolbar{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:13px}.filters{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin:0;min-width:0}.search{position:relative;flex:0 1 300px;min-width:190px;margin:0 0 0 auto}.search input{width:100%;border:1px solid var(--line);border-radius:10px;padding:9px 12px 9px 34px;background:#fbfaff;font-size:12px}.search span{position:absolute;left:12px;top:6px;color:#9893a6;font-size:16px}.filter{padding:8px 9px}.toolbar-actions{display:flex;gap:7px;align-items:center;margin:0 0 13px}.trash-toggle{display:inline-flex;align-items:center;gap:6px;border:0;border-radius:0;padding:6px 2px;background:transparent;color:#922d20;font-size:12px;font-weight:750;box-shadow:none}.trash-toggle.active{background:#fdeceb;border-color:#e4bcb7}.empty-trash{border:1px solid #e4bcb7;border-radius:9px;padding:8px 11px;background:#922d20;color:#fff;font-size:11px;font-weight:750}.empty-trash:disabled{opacity:.5;cursor:wait}.quote-restore{display:inline-flex;align-items:center;gap:5px;border:1px solid #cfe8d9;border-radius:8px;padding:6px 9px;background:#f0fbf4;color:#23764e;font-size:10px;font-weight:800}.inbox-toolbar .filter b{margin-left:4px}.filter{border:1px solid var(--line);border-radius:9px;padding:8px 10px;background:#f8f7fb;color:#6c687a;font-size:11px;font-weight:750}.filter b{margin-left:5px;color:#898397}.filter.active{background:var(--purple-soft);border-color:#ddd6fb;color:#5c4fba}.quote-list{display:grid;gap:8px;max-height:calc(100vh - 385px);min-height:180px;overflow:auto;padding-right:3px}.quote{display:grid;grid-template-columns:36px minmax(0,1fr);gap:10px;width:100%;padding:12px;text-align:left;border:1px solid var(--line);border-radius:12px;background:#fff;color:inherit}.quote:hover{border-color:#d7d0f5;background:#fcfbff}.quote.active{border-color:#c9c0f4;background:#f8f6ff;box-shadow:inset 3px 0 var(--purple)}.avatar{display:grid;place-items:center;width:36px;height:36px;border-radius:50%;background:var(--purple-soft);color:var(--purple);font-size:11px;font-weight:850}.quote-body{min-width:0}.quote-top{display:flex;justify-content:space-between;gap:8px;align-items:start}.quote-top strong{font-size:12px;overflow-wrap:anywhere}.date{font-size:9px;color:#9893a3;white-space:nowrap}.circuit{font-size:11px;font-weight:700;margin-top:4px;color:#575264}.message{font-size:10px;color:var(--muted);margin-top:3px;overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow-wrap:anywhere}.quote-bottom{display:flex;justify-content:space-between;gap:8px;align-items:center;margin-top:8px}.badge{display:inline-flex;align-items:center;border-radius:7px;padding:4px 7px;font-size:9px;font-weight:800;white-space:nowrap}.new{background:var(--amber-soft);color:var(--amber)}.in_progress{background:var(--purple-soft);color:#6558bd}.replied{background:var(--green-soft);color:var(--green)}.closed{background:#f0eef4;color:#736e7c}.spam{background:#fdeceb;color:#a52a24}.lang{font-size:9px;color:#9a95a5}.empty{padding:30px 16px;text-align:center;color:var(--muted);font-size:12px;border:1px dashed var(--line);border-radius:12px}
.detail{padding:22px;min-height:400px}.detail-empty{min-height:360px;display:grid;place-content:center;text-align:center;color:var(--muted);padding:25px}.detail-empty .empty-icon{font-size:30px;margin-bottom:10px}.detail-head{display:flex;justify-content:space-between;gap:15px;align-items:flex-start;padding-bottom:18px;border-bottom:1px solid var(--line)}.client{display:flex;gap:12px;min-width:0}.client .avatar{width:44px;height:44px;flex:0 0 44px}.client h2{font-size:17px;margin:0 0 4px;overflow-wrap:anywhere}.client a{display:block;color:#777286;text-decoration:none;font-size:11px;overflow-wrap:anywhere}.client a:hover{color:var(--accent)}.detail-actions{display:grid;gap:8px;justify-items:end}.status-select{max-width:170px;border:1px solid var(--line);border-radius:8px;padding:8px;background:#fff;color:var(--ink);font-size:11px}.details-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;margin:12px 0}.detail-item{min-width:0;border:1px solid var(--line);border-radius:10px;background:#fcfbfe;padding:9px 11px}.detail-item.wide{grid-column:1/-1}.detail-item label{display:block;color:#918b9f;font-size:9px;font-weight:850;letter-spacing:.1em;text-transform:uppercase;margin-bottom:5px}.detail-item p{margin:0;font-size:12px;white-space:pre-wrap;overflow-wrap:anywhere}.thread{border:1px solid var(--line);border-radius:12px;padding:12px;background:#fcfbfe;margin-top:12px}.thread h3,.reply h3{font-size:13px;margin:0 0 11px}.bubble{background:#fff;border:1px solid var(--line);border-radius:0 10px 10px 10px;padding:12px;font-size:12px;white-space:pre-wrap;overflow-wrap:anywhere}.bubble.outgoing{margin-top:9px;border-color:#dcd5f7;background:#f4f1ff}.bubble-meta{font-size:9px;color:#9892a5;margin:5px 0 0}.reply{margin-top:18px;border-top:1px solid var(--line);padding-top:18px}.field{display:grid;gap:6px;margin:12px 0;font-size:11px;font-weight:750}.field input,.field textarea{width:100%;padding:11px 12px;border:1px solid var(--line);border-radius:9px;background:#fcfbff;color:var(--ink);font-weight:400}.field textarea{min-height:88px;resize:vertical}.notice{min-height:20px;margin:12px 0;color:var(--accent);font-size:11px;font-weight:700}.notice:empty{display:none}.detail[hidden]{display:none}
.workspace{display:block}.list-panel{padding:22px}.status-groups{display:grid;gap:18px}.status-group{border:1px solid var(--line);border-radius:13px;overflow:hidden;background:#fff}.status-group-head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:13px 15px;background:#fbfaff;border-bottom:1px solid var(--line)}.status-group-head h3{font-size:13px;margin:0}.status-group-body{display:grid}.status-group-body .quote{position:relative;display:grid;grid-template-columns:36px minmax(0,1fr);gap:10px;width:100%;border:0;border-radius:0;border-bottom:1px solid var(--line);padding:14px 16px;text-align:left;background:#fff;color:inherit;cursor:pointer}.status-group-body .quote:last-child{border-bottom:0}.status-group-body .quote:hover{background:#fcfbff}.status-group-body .quote.active{box-shadow:inset 3px 0 var(--purple);background:#faf9ff}.quote-main{min-width:0} .heading-actions{display:flex;align-items:center;gap:9px;flex-wrap:wrap;justify-content:flex-end}.trash-notification{display:inline-grid;place-items:center;min-width:21px;height:21px;padding:0 6px;border-radius:999px;background:#e8e3ff;color:#5c4fba;font-size:10px;font-weight:900;box-shadow:0 1px 3px #29263520}.trash-backdrop{position:fixed;inset:0;z-index:1100;display:grid;place-items:center;padding:20px;background:#17132188;backdrop-filter:blur(3px)}.trash-backdrop[hidden]{display:none!important}.trash-dialog{width:min(760px,100%);max-height:min(78vh,720px);overflow:auto;border:1px solid var(--line);border-radius:16px;background:#fff;padding:22px;box-shadow:0 24px 90px #17132155}.trash-dialog-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding-bottom:16px;border-bottom:1px solid var(--line)}.trash-dialog-head h2{margin:0;font-size:20px}.trash-dialog-head p{margin:5px 0 0;color:var(--muted);font-size:12px}.trash-dialog-actions{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:14px 0}.trash-list{display:grid;gap:8px}.trash-list .status-group{margin:0}.quote-delete{display:inline-grid;place-items:center;width:32px;height:32px;flex:0 0 32px;border:1px solid #ead7d5;border-radius:9px;background:#fff;color:#922d20;line-height:1;transition:background .15s,border-color .15s,transform .15s}.quote-delete svg,.trash-toggle svg{width:16px;height:16px;display:block;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}.quote-delete:hover{background:#fdeceb;border-color:#d9a6a0;transform:translateY(-1px)}.quote-delete:disabled{opacity:.5;cursor:wait;transform:none}.quote-bottom{min-width:0}.quote-bottom .quote-delete{margin-left:auto}.status-group-body .quote:focus-visible{outline:3px solid #c5bdf4;outline-offset:-3px}.group-empty{padding:14px 16px;color:var(--muted);font-size:11px}.detail.modal-open{position:fixed;z-index:1001;left:50%;top:50%;transform:translate(-50%,-50%);width:min(1040px,calc(100vw - 40px));max-height:min(78vh,760px);overflow:auto;overscroll-behavior:contain;box-shadow:0 24px 90px #17132155;border-radius:16px;padding:20px}.detail.modal-open[hidden]{display:none!important}body:has(.detail.modal-open)::before{content:"";position:fixed;inset:0;background:#17132188;z-index:1000;backdrop-filter:blur(3px)}.modal-close{border:1px solid var(--line);border-radius:9px;background:#fff;padding:8px 12px;color:var(--ink);font-weight:750;font-size:11px;white-space:nowrap}.modal-close:hover{background:#f6f3fb}.detail-head{align-items:center}.detail-actions{display:flex;align-items:center;gap:8px;flex-wrap:wrap;justify-content:flex-end}
@media(max-width:1000px){.workspace{grid-template-columns:1fr}.quote-list{max-height:none}.detail-empty{min-height:180px}.status-group-body .quote{padding:12px}}
@media(max-width:650px){.list-panel{padding:13px}.detail.modal-open{width:calc(100vw - 16px);max-height:calc(100vh - 24px);top:12px;transform:translateX(-50%);padding:14px}.detail-head{align-items:flex-start}.detail-actions{width:100%}.modal-close{margin-left:auto}.status-group-head{padding:12px}}
@media(max-width:900px){.inbox-toolbar{align-items:stretch;flex-direction:column}.search{flex:1 1 auto;width:100%;min-width:0;margin:0}.filters{order:1}.search{order:2}.toolbar-actions{flex-wrap:wrap}}@media(max-width:650px){.trash-dialog{padding:14px}.trash-dialog-head{flex-direction:column}.trash-dialog-head .modal-close{align-self:flex-end}.heading-actions{width:100%;justify-content:stretch}.heading-actions button{flex:1}.page{padding:22px 12px 40px}.heading{align-items:flex-start;flex-direction:column}.heading .btn{width:100%}.stats{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}.stat{min-height:106px;padding:14px 10px 13px 54px;border-radius:12px}.stat-icon{left:10px;top:14px;width:34px;height:34px}.stat-value{font-size:25px}.stat-label{font-size:10px}.stat-note{font-size:9px}.list-panel,.detail{padding:13px}.quote-list{max-height:360px}.quote-top{display:block}.date{display:block;margin-top:3px}.details-grid{grid-template-columns:1fr}.detail-item.wide{grid-column:auto}.detail-head{flex-direction:column}.detail-actions{justify-items:start}.status-select{max-width:100%;width:100%}.detail-actions .btn{width:100%}.client h2{font-size:15px}}
@media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important}}

/* Modal detail: keep the client identity and actions visible while the content scrolls. */
.detail.modal-open{scrollbar-width:none;-ms-overflow-style:none}
.detail.modal-open::-webkit-scrollbar{width:0;height:0;display:none}
.detail.modal-open .detail-head{position:sticky;top:-20px;z-index:5;background:#fff;margin:-20px 0 0;padding:16px 0 14px;box-shadow:0 1px 0 var(--line);gap:14px}
.detail.modal-open .client{flex:1 1 220px;align-items:center}
.detail.modal-open .detail-actions{flex:0 1 auto;display:flex;align-items:center;justify-content:flex-end;gap:8px}
.detail.modal-open .status-select{max-width:190px}
.detail.modal-open .modal-close{flex:0 0 auto}
@media(max-width:760px){
 .detail.modal-open .detail-head{top:-14px;margin:-14px 0 0;padding:12px 0;flex-wrap:wrap}
 .detail.modal-open .client{flex:1 1 100%}
 .detail.modal-open .detail-actions{flex:1 1 auto;justify-content:flex-start}
 .detail.modal-open .modal-close{margin-left:auto}
}
</style>
</head>
<body>
<?php require __DIR__ . '/_navbar.php'; ?>
<main class="page">
  <header class="heading">
    <div><div class="eyebrow">Service clientèle · Espace dédié</div><h1>Demandes de devis</h1><p class="sub">Un espace indépendant pour qualifier, traiter et répondre aux projets de voyage.</p></div>
    <div class="heading-actions"><button class="trash-toggle" id="trash-toggle" type="button" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m-11 0 1 15h12l1-15M10 10v7m4-7v7"/></svg><span>Corbeille</span><span class="trash-notification" id="trash-count">—</span></button><button class="btn btn-light" id="refresh" type="button">↻ Actualiser les demandes</button></div>
  </header>
  <section class="stats" aria-label="Indicateurs des demandes de devis">
    <article class="stat stat-link" data-stat-filter="all" role="button" tabindex="0" aria-label="Afficher toutes les demandes"><span class="stat-icon">▤</span><div class="stat-label">Total des demandes</div><div class="stat-value" id="stat-total">—</div><div class="stat-note">Toutes les demandes enregistrées</div></article>
    <article class="stat stat-link" data-stat-filter="pending" role="button" tabindex="0" aria-label="Afficher les demandes à traiter"><span class="stat-icon">◷</span><div class="stat-label">À traiter</div><div class="stat-value" id="stat-pending">—</div><div class="stat-note">Nouvelles et en cours</div></article>
    <article class="stat stat-link" data-stat-filter="new" role="button" tabindex="0" aria-label="Afficher les demandes en attente de réponse"><span class="stat-icon">✉</span><div class="stat-label">En attente de réponse</div><div class="stat-value" id="stat-new">—</div><div class="stat-note">Demandes jamais répondues</div></article>
    <article class="stat stat-link" data-stat-filter="replied" role="button" tabindex="0" aria-label="Afficher les clients contactés"><span class="stat-icon">✓</span><div class="stat-label">Clients contactés</div><div class="stat-value" id="stat-replied">—</div><div class="stat-note">Réponses enregistrées</div></article>
  </section>
  <p class="notice" id="notice" role="status"></p>
  <section class="workspace">
    <div class="panel list-panel">
      <div class="panel-head"><h2>Boîte de réception</h2><span class="count" id="list-count">Chargement…</span></div>
      <div class="inbox-toolbar">
        <div class="filters" role="group" aria-label="Filtrer les demandes">
          <button class="filter active" data-filter="all" type="button">Toutes <b id="count-all">0</b></button>
          <button class="filter" data-filter="pending" type="button">À traiter <b id="count-pending">0</b></button>
          <button class="filter" data-filter="new" type="button">Nouvelles <b id="count-new">0</b></button>
          <button class="filter" data-filter="in_progress" type="button">En cours <b id="count-progress">0</b></button>
          <button class="filter" data-filter="replied" type="button">Répondues <b id="count-replied">0</b></button>
        </div>
        <label class="search"><span aria-hidden="true">⌕</span><input id="search" type="search" placeholder="Rechercher…" aria-label="Rechercher une demande"></label>
      </div>
      <div class="quote-list" id="quote-list" aria-live="polite"><div class="empty">Chargement des demandes…</div></div>
    </div>
    <section class="panel detail" id="detail" aria-label="Détail de la demande" hidden>
      <div class="detail-empty"><div class="empty-icon">✉</div><strong>Sélectionnez une demande</strong><p>Les coordonnées, dates de voyage et échanges s’afficheront ici.</p></div>
    </section>
  </section>
</main>
<div class="trash-backdrop" id="trash-modal" hidden role="dialog" aria-modal="true" aria-labelledby="trash-title"><section class="trash-dialog"><header class="trash-dialog-head"><div><h2 id="trash-title"><svg viewBox="0 0 24 24" aria-hidden="true" style="width:20px;height:20px;vertical-align:-3px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 15h12l1-15M10 10v7m4-7v7"/></svg> Corbeille des demandes</h2><p>Les demandes supprimées peuvent être restaurées ou effacées définitivement.</p></div><button class="modal-close" id="close-trash" type="button" aria-label="Fermer la corbeille">Fermer ✕</button></header><div class="trash-dialog-actions"><span class="count" id="trash-modal-count">Chargement…</span><button class="empty-trash" id="empty-trash" type="button" hidden><svg viewBox="0 0 24 24" aria-hidden="true" style="width:14px;height:14px;vertical-align:-3px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round"><path d="M3 6h18M8 6V4h8v2m-11 0 1 15h12l1-15M10 10v7m4-7v7"/></svg> Vider la corbeille</button></div><div class="trash-list" id="trash-list"><div class="empty">Chargement de la corbeille…</div></div></section></div>
<script>
(() => {
  const $ = (s) => document.querySelector(s);
  let csrf = '', requests = [], selected = null, activeFilter = 'all', trashView = false, loading = false;
  const labels = {new:'Nouvelle',in_progress:'En cours de traitement',replied:'Client contacté',closed:'Clôturée',spam:'Indésirable'};
  const esc = v => String(v ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const initials = name => String(name || '?').trim().split(/\s+/).filter(Boolean).slice(0,2).map(x => x[0]).join('').toLocaleUpperCase('fr') || '?';
  const date = value => { if(!value) return 'Non renseignée'; const d = new Date(String(value).replace(' ','T')); return Number.isNaN(d.getTime()) ? String(value) : d.toLocaleString('fr-FR'); };
  const badge = status => '<span class="badge '+esc(status)+'">'+esc(labels[status] || labels.new)+'</span>';
  function notice(message){ $('#notice').textContent = message || ''; }
  async function request(path, options={}, retry=false){
    const headers = {'Accept':'application/json',...(options.body?{'Content-Type':'application/json'}:{}),...(options.mutate?{'X-CSRF-Token':csrf}:{})};
    const response = await fetch('../api/'+path,{credentials:'same-origin',cache:'no-store',...options,headers});
    const payload = await response.json().catch(()=>({}));
    if(response.status===401 && !retry && path!=='admin/session.php'){
      const sessionResponse=await fetch('../api/admin/session.php',{credentials:'same-origin',headers:{'Accept':'application/json','Cache-Control':'no-store'}});
      const session=await sessionResponse.json().catch(()=>({}));
      if(sessionResponse.ok && session?.data?.authenticated){csrf=session.data.csrfToken||csrf;return request(path,options,true);}
      location.replace('login.php'); throw new Error('Votre session a expiré. Veuillez vous reconnecter.');
    }
    if(!response.ok) throw new Error(payload.error?.message || 'Une erreur est survenue.');
    return payload;
  }
  async function start(){
    try{
      const session=await request('admin/session.php');
      if(!session?.data?.authenticated){location.replace('login.php');return;}
      csrf=session.data.csrfToken||'';
      await load();
    }catch(e){notice(e.message);$('#quote-list').innerHTML='<div class="empty">Impossible de charger les demandes. Vérifiez votre session puis actualisez.</div>';}
  }
  async function load(){
    if(loading)return;
    loading=true;const refreshButton=$('#refresh');refreshButton.disabled=true;refreshButton.textContent='↻ Actualisation…';
    try{
      const result=await request('admin/quotes.php'+(trashView?'?view=trash':''));
      requests=Array.isArray(result.data)?result.data:[];
      if(trashView){
        $('#trash-count').textContent=requests.length;
        $('#trash-modal-count').textContent=requests.length+' élément'+(requests.length===1?'':'s');
        $('#trash-list').innerHTML=renderTrash();
        $('#empty-trash').hidden=requests.length===0;
        bindTrashActions();
        notice('');return;
      }
      // One canonical status tally feeds both dashboard cards and inbox counters.
      const counts = requests.reduce((acc, q) => {
        const status = labels[q.status] ? q.status : 'new';
        acc[status] = (acc[status] || 0) + 1;
        acc.total += 1;
        return acc;
      }, {total:0,new:0,in_progress:0,replied:0,closed:0,spam:0});
      const pending = counts.new + counts.in_progress;
      $('#stat-total').textContent=counts.total;
      $('#stat-pending').textContent=pending;
      $('#stat-new').textContent=counts.new;
      $('#stat-replied').textContent=counts.replied;
      $('#list-count').textContent=counts.total+' demande'+(counts.total===1?'':'s');
      try{const trashResult=await request('admin/quotes.php?view=trash');$('#trash-count').textContent=Array.isArray(trashResult.data)?trashResult.data.length:'—';}catch(_trashError){$('#trash-count').textContent='!';}
      $('#count-all').textContent=counts.total;
      $('#count-new').textContent=counts.new;
      $('#count-progress').textContent=counts.in_progress;
      $('#count-replied').textContent=counts.replied;
      renderList();
      if(selected){const updated=requests.find(q=>Number(q.id)===Number(selected.id));if(updated){selected=updated;if(!$('#detail').hidden)renderDetail(updated)}else{selected=null;renderEmpty()}}
      notice('');
    }catch(e){notice(e.message);}finally{loading=false;refreshButton.disabled=false;refreshButton.textContent='↻ Actualiser les demandes';}
  }
  function renderTrash(){
    if(!requests.length)return '<div class="empty">La corbeille est vide.</div>';
    return '<section class="status-group"><header class="status-group-head"><h3>Demandes supprimées</h3><span class="count">'+requests.length+' élément'+(requests.length===1?'':'s')+'</span></header><div class="status-group-body">'+requests.map(q=>'<article class="quote" data-id="'+Number(q.id)+'" role="button" tabindex="0"><span class="avatar">'+esc(initials(q.full_name))+'</span><span class="quote-main"><span class="quote-top"><strong>'+esc(q.full_name||'Client')+'</strong><span class="date">'+esc(date(q.deleted_at||q.created_at))+'</span></span><span class="circuit">'+esc(q.circuit_title_fr||q.circuit_title_en||'Voyage sur mesure')+'</span><span class="message">'+esc(q.message||'Aucun message')+'</span><span class="quote-bottom"><span class="badge closed">Dans la corbeille</span><button type="button" class="quote-restore" data-restore-id="'+Number(q.id)+'">↶ Restaurer</button></span></span></article>').join('')+'</div></section>';
  }
  function renderList(){
    if(trashView){$('#quote-list').innerHTML=renderTrash();bindTrashActions();return;}
    const query=$('#search').value.trim().toLocaleLowerCase('fr');
    const visible=requests.filter(q=>{
      const hay=[q.full_name,q.email,q.phone,q.circuit_title_fr,q.circuit_title_en,q.message].filter(Boolean).join(' ').toLocaleLowerCase('fr');
      return (!query||hay.includes(query))&&(activeFilter==='all'||(activeFilter==='pending'?['new','in_progress'].includes(q.status):q.status===activeFilter));
    });
    const order=['new','in_progress','replied','closed','spam'];
    const groupLabels={new:'Nouvelles demandes',in_progress:'Demandes en cours',replied:'Demandes répondues',closed:'Demandes clôturées',spam:'Demandes indésirables'};
    const groups=order.filter(status=>activeFilter==='all'||activeFilter===status||(activeFilter==='pending'&&['new','in_progress'].includes(status))).map(status=>{
      const items=visible.filter(q=>(q.status||'new')===status);
      return '<section class="status-group"><header class="status-group-head"><h3>'+esc(groupLabels[status])+'</h3><span class="count">'+items.length+' demande'+(items.length===1?'':'s')+'</span></header><div class="status-group-body">'+(items.map(q=>'<article class="quote '+(selected&&Number(selected.id)===Number(q.id)?'active':'')+'" data-id="'+Number(q.id)+'" role="button" tabindex="0" aria-pressed="'+Boolean(selected&&Number(selected.id)===Number(q.id))+'"><span class="avatar">'+esc(initials(q.full_name))+'</span><span class="quote-main"><span class="quote-top"><strong>'+esc(q.full_name||'Client')+'</strong><span class="date">'+esc(date(q.created_at))+'</span></span><span class="circuit">'+esc(q.circuit_title_fr||q.circuit_title_en||'Voyage sur mesure')+'</span><span class="message">'+esc(q.message||'Aucun message')+'</span><span class="quote-bottom">'+badge(q.status||'new')+'<span class="lang">'+(q.preferred_language==='en'?'EN':'FR')+'</span><button type="button" class="quote-delete" data-delete-id="'+Number(q.id)+'" aria-label="Supprimer la demande de '+esc(q.full_name||'client')+'" title="Supprimer"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m-11 0 1 15h12l1-15M10 10v7m4-7v7"/></svg></button></span></span></article>').join('')||'<div class="group-empty">Aucune demande dans cette catégorie.</div>')+'</div></section>';
    }).join('');
    $('#quote-list').innerHTML=groups||'<div class="empty">Aucun résultat pour ces filtres.</div>';
    $('#quote-list').querySelectorAll('.quote[data-id]').forEach(card=>{const open=event=>{if(event.target.closest('[data-delete-id]'))return;selected=requests.find(q=>Number(q.id)===Number(card.dataset.id));renderList();renderDetail(selected);};card.addEventListener('click',open);card.addEventListener('keydown',event=>{if((event.key==='Enter'||event.key===' ')&&event.target===card){event.preventDefault();open(event);}});});
    $('#quote-list').querySelectorAll('[data-delete-id]').forEach(button=>button.addEventListener('click',async event=>{event.stopPropagation();const id=Number(button.dataset.deleteId),quote=requests.find(q=>Number(q.id)===id);if(!quote||!window.confirm('Déplacer la demande de '+(quote.full_name||'ce client')+' vers la corbeille ? Vous pourrez la restaurer.'))return;button.disabled=true;try{await request('admin/quotes.php',{method:'DELETE',mutate:true,body:JSON.stringify({id,action:'trash'})});if(selected&&Number(selected.id)===id){selected=null;renderEmpty();}notice('Demande déplacée dans la corbeille.');await load();}catch(error){notice(error.message);button.disabled=false;}}));
  }
  function renderEmpty(){ $('#detail').classList.remove('modal-open'); $('#detail').hidden=true; $('#detail').innerHTML='<div class="detail-empty"><div class="empty-icon">✉</div><strong>Sélectionnez une demande</strong><p>Les coordonnées, dates de voyage et échanges s’afficheront ici.</p></div>'; }
  function renderDetail(q){
    if(!q){renderEmpty();return;}
    $('#detail').hidden=false;$('#detail').classList.add('modal-open');
    const fields=[
      ['Circuit demandé',q.circuit_title_fr||q.circuit_title_en||'Voyage sur mesure'],
      ['Départ souhaité',q.desired_departure_date||'À définir'],
      ['Retour souhaité',q.desired_return_date||'À définir'],
      ['Nombre de voyageurs',q.traveler_count??'Non précisé'],
      ['Langue préférée',q.preferred_language==='en'?'Anglais':'Français'],
      ['Date de réception',date(q.created_at)],
      ['Date de réponse',date(q.replied_at)],
      ['Consentement de confidentialité',q.privacy_consent_at?'Consentement enregistré':'Non indiqué'],
      ['Message du client',q.message||'Aucun message fourni',true]
    ];
    const thread='<div class="thread"><h3>Historique des échanges</h3><div class="bubble">'+esc(q.message||'Aucun message fourni')+'</div><div class="bubble-meta">Demande initiale · '+esc(date(q.created_at))+'</div>'+(q.reply_message?'<div class="bubble outgoing">'+esc(q.reply_message)+'</div><div class="bubble-meta">Dernière réponse · '+esc(date(q.replied_at))+'</div>':'<p class="sub" style="font-size:11px;margin:10px 0 0">Aucune réponse enregistrée pour le moment.</p>')+'</div>';
    $('#detail').innerHTML='<div class="detail-head"><div class="client"><span class="avatar">'+esc(initials(q.full_name))+'</span><div><h2>'+esc(q.full_name||'Client')+'</h2><a href="mailto:'+esc(q.email||'')+'">'+esc(q.email||'E-mail non renseigné')+'</a>'+(q.phone?'<a href="https://wa.me/'+esc(String(q.phone).replace(/\D/g,''))+'" target="_blank" rel="noopener noreferrer">'+esc(q.phone)+' · WhatsApp</a>':'')+'</div></div><div class="detail-actions"><select class="status-select" id="status-select" aria-label="Statut de la demande">'+Object.entries(labels).map(([v,l])=>'<option value="'+v+'" '+(q.status===v?'selected':'')+'>'+esc(l)+'</option>').join('')+'</select><button class="btn btn-light" id="save-status" type="button">Enregistrer le statut</button></div><button class="modal-close" id="close-detail" type="button" aria-label="Fermer le détail">Fermer ✕</button></div><div class="details-grid">'+fields.filter(f=>f[0]!=='Message du client').map(f=>'<div class="detail-item"><label>'+esc(f[0])+'</label><p>'+esc(f[1])+'</p></div>').join('')+'<div class="detail-item wide"><label>Message initial</label><p>'+esc(q.message||'Aucun message fourni')+'</p></div></div>'+thread+'<form class="reply" id="reply-form"><h3>Répondre au client</h3><label class="field">Objet de l’e-mail<input id="reply-subject" maxlength="200" required value="'+esc(q.reply_subject||'Votre demande de voyage — MIARADI-TRAVEL')+'"></label><label class="field">Message<textarea id="reply-message" maxlength="10000" required placeholder="Rédigez votre réponse au client">'+esc(q.reply_message|| (q.preferred_language==='en'?'Thank you for contacting MIARADI-TRAVEL. We are reviewing your travel project and will get back to you with the next steps.':'Nous vous remercions d’avoir contacté MIARADI-TRAVEL. Nous étudions votre projet de voyage à Madagascar et reviendrons vers vous avec les prochaines étapes.'))+'</textarea></label><button class="btn" id="send-reply" type="submit">Envoyer la réponse</button><p class="notice" id="reply-notice" role="status"></p></form>';
    $('#close-detail').addEventListener('click',()=>{ $('#detail').classList.remove('modal-open');$('#detail').hidden=true; });
    $('#save-status').addEventListener('click',async()=>{
      const status=$('#status-select').value,button=$('#save-status');button.disabled=true;
      try{await request('admin/quotes.php',{method:'PATCH',mutate:true,body:JSON.stringify({id:Number(q.id),status})});notice('Statut mis à jour.');await load();}
      catch(e){notice(e.message);}finally{button.disabled=false;}
    });
    $('#reply-form').addEventListener('submit',async event=>{
      event.preventDefault();const button=$('#send-reply'),status=$('#reply-notice'),subject=$('#reply-subject').value.trim(),message=$('#reply-message').value.trim();
      if(!subject||!message){status.textContent='Renseignez l’objet et le message.';return;}
      button.disabled=true;status.textContent='Envoi en cours…';
      try{const result=await request('admin/quote-reply.php',{method:'POST',mutate:true,body:JSON.stringify({id:Number(q.id),subject,message})});notice(result.message||'Réponse transmise au service de messagerie.');await load();}
      catch(e){status.textContent=e.message;notice(e.message);}finally{button.disabled=false;}
    });
  }
  function bindTrashActions(){
    $('#trash-list').querySelectorAll('[data-restore-id]').forEach(button=>button.addEventListener('click',async event=>{event.stopPropagation();const id=Number(button.dataset.restoreId),quote=requests.find(q=>Number(q.id)===id);if(!quote||!window.confirm('Restaurer la demande de '+(quote.full_name||'ce client')+' ?'))return;button.disabled=true;try{await request('admin/quotes.php',{method:'DELETE',mutate:true,body:JSON.stringify({id,action:'restore'})});notice('Demande restaurée dans la boîte de réception.');trashView=false;$('#trash-modal').hidden=true;$('#trash-toggle').classList.remove('active');$('#trash-toggle').setAttribute('aria-pressed','false');await load();}catch(error){notice(error.message);button.disabled=false;}}));
  }
  $('#trash-toggle').addEventListener('click',async()=>{trashView=true;$('#trash-modal').hidden=false;$('#trash-toggle').classList.add('active');$('#trash-toggle').setAttribute('aria-pressed','true');$('#trash-list').innerHTML='<div class="empty">Chargement de la corbeille…</div>';await load();});
  function closeTrash(){trashView=false;$('#trash-modal').hidden=true;$('#trash-toggle').classList.remove('active');$('#trash-toggle').setAttribute('aria-pressed','false');}
  $('#close-trash').addEventListener('click',closeTrash);
  $('#trash-modal').addEventListener('click',event=>{if(event.target===$('#trash-modal'))closeTrash();});
  document.addEventListener('keydown',event=>{if(event.key==='Escape'&&!$('#trash-modal').hidden)closeTrash();});
  $('#empty-trash').addEventListener('click',async()=>{if(!trashView||!requests.length)return;if(!window.confirm('Vider définitivement la corbeille ('+requests.length+' demandes) ? Cette action est irréversible.'))return;const button=$('#empty-trash');button.disabled=true;try{await request('admin/quotes.php',{method:'DELETE',mutate:true,body:JSON.stringify({action:'empty_trash'})});notice('Corbeille vidée.');await load();}catch(error){notice(error.message);}finally{button.disabled=false;}});
  $('#refresh').addEventListener('click',load);
  $('#search').addEventListener('input',renderList);
  function setFilter(filter){activeFilter=filter;document.querySelectorAll('[data-filter]').forEach(b=>b.classList.toggle('active',b.dataset.filter===filter));document.querySelectorAll('[data-stat-filter]').forEach(card=>card.setAttribute('aria-pressed',String(card.dataset.statFilter===filter)));renderList();}
  document.querySelectorAll('[data-filter]').forEach(button=>button.addEventListener('click',()=>setFilter(button.dataset.filter)));
  document.querySelectorAll('[data-stat-filter]').forEach(card=>{card.addEventListener('click',()=>setFilter(card.dataset.statFilter));card.addEventListener('keydown',event=>{if(event.key==='Enter'||event.key===' '){event.preventDefault();setFilter(card.dataset.statFilter);}});});
  start();
})();
</script>
</body>
</html>