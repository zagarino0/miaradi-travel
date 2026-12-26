<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) { header('Location: login.php'); exit; }
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Suivi des demandes — MIARADI-TRAVEL</title>
<style>
:root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",sans-serif;color:#292635;background:#f7f6fb;--ink:#292635;--muted:#858293;--line:#ece9f1;--paper:#f7f6fb;--white:#fff;--accent:#922d20;--purple:#7465d3;--purple-soft:#f0edff;--green:#26835a;--green-soft:#e8f7ef;--amber:#a86e09;--amber-soft:#fff4df;--blue:#377bb7;--blue-soft:#eaf4ff}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink)}button,input,select{font:inherit}button:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid #c5bdf4;outline-offset:2px}
main{max-width:1600px;margin:0 auto;padding:32px clamp(14px,3vw,42px) 60px}.head{position:sticky;top:68px;z-index:45;display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin:0 0 12px;padding:14px 0 10px;background:var(--paper)}.eyebrow{font-size:10px;font-weight:800;letter-spacing:.17em;text-transform:uppercase;color:var(--accent)}h1{font-size:clamp(26px,3vw,34px);letter-spacing:-.045em;line-height:1.15;margin:7px 0 8px}.muted{color:var(--muted);font-size:13px}.head p{margin:0}.actions{display:flex;gap:9px;align-items:center;flex-wrap:wrap}.button{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:1px solid var(--line);border-radius:10px;background:#fff;padding:10px 15px;cursor:pointer;color:var(--ink);font-size:12px;font-weight:750;white-space:nowrap}.button:hover{background:#f4f1fa}.button.primary{background:var(--accent);border-color:var(--accent);color:#fff}.button.primary:hover{background:#762218}.summary{position:sticky;top:160px;z-index:44;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:0 0 12px;padding:8px 0 10px;background:var(--paper)}.metric{position:relative;min-width:0;min-height:112px;padding:20px 18px 18px 70px;border:1px solid var(--line);border-radius:15px;background:#fff;box-shadow:0 5px 22px #2c234008}.metric:before{position:absolute;left:19px;top:20px;width:38px;height:38px;display:grid;place-items:center;border-radius:12px;background:var(--purple-soft);color:var(--purple);font-size:18px;font-weight:700}.metric:nth-child(1):before{content:"◷"}.metric:nth-child(2):before{content:"↗";background:var(--amber-soft);color:var(--amber)}.metric:nth-child(3):before{content:"✉";background:var(--blue-soft);color:var(--blue)}.metric:nth-child(4):before{content:"✓";background:var(--green-soft);color:var(--green)}.metric span{display:block;color:var(--muted);font-size:11px;font-weight:700}.metric strong{display:block;font-size:29px;line-height:1.2;letter-spacing:-.05em;margin-top:6px}.toolbar{position:sticky;top:280px;z-index:43;display:flex;align-items:center;gap:9px;flex-wrap:wrap;margin:0 -28px 18px;padding:8px 28px 14px;background:#f7f6fb}.toolbar input,.toolbar select{height:42px;min-width:0;border:1px solid var(--line);border-radius:10px;background:#fff;color:var(--ink);padding:10px 12px;font-size:12px}.toolbar input{flex:1 1 300px;max-width:430px}.toolbar select{flex:0 1 220px;min-width:175px}.pipeline{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;align-items:start}.stage{min-width:0;overflow:visible;border:1px solid var(--line);border-radius:15px;background:#fff;box-shadow:0 5px 22px #2c234008}.stage-head{position:sticky;top:344px;z-index:20;min-height:54px;padding:14px 15px;border-bottom:1px solid var(--line);border-radius:14px 14px 0 0;background:#fbfaff;display:flex;justify-content:space-between;gap:8px;align-items:center}.stage-head h2{font-size:13px;margin:0;letter-spacing:-.015em}.count{border-radius:8px;background:var(--purple-soft);color:#6558bd;padding:5px 8px;font-size:10px;font-weight:800;white-space:nowrap}.stage-list{padding:10px;display:grid;gap:9px;min-height:120px}.request{border:1px solid var(--line);border-radius:12px;padding:12px;background:#fff;min-width:0;transition:border-color .15s,background .15s}.request:hover{border-color:#d7d0f5;background:#fcfbff}.request strong{display:block;font-size:12px;overflow-wrap:anywhere}.request .route{margin-top:5px;font-size:11px;color:#777286;overflow-wrap:anywhere}.request .meta{margin-top:9px;display:flex;justify-content:space-between;gap:8px;color:var(--muted);font-size:10px}.request .age{margin-top:8px;font-size:10px;color:#922d20}.request .age.ok{color:#39815c}.request a{display:inline-block;margin-top:9px;color:var(--accent);font-size:11px;font-weight:800;text-decoration:none}.request a:hover{text-decoration:underline}.empty{padding:24px 12px;color:var(--muted);font-size:11px;text-align:center}.notice{padding:14px;border-radius:10px;background:#fff4df;color:#81551a;font-size:12px}.status{margin:12px 0 0;font-size:11px;color:var(--muted)}
@media(max-width:1100px){.pipeline{grid-template-columns:repeat(2,minmax(0,1fr))}.summary{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:650px){.head{position:sticky;top:112px;z-index:45;padding:14px 12px 10px;margin:0 -12px;background:#f7f6fb}.summary{top:218px;z-index:44;margin:0 -12px;padding:8px 12px 12px;grid-template-columns:repeat(2,minmax(0,1fr))}.toolbar{top:425px;margin:0 -12px 14px;padding:8px 12px 12px;background:#f7f6fb}.stage-head{top:490px}main{padding:22px 12px 40px}.head{align-items:stretch;flex-direction:column;gap:14px}.actions{width:100%}.actions .button{flex:1}.summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin:18px 0}.metric{min-height:100px;padding:14px 10px 13px 53px;border-radius:12px}.metric:before{left:10px;top:14px;width:32px;height:32px;border-radius:10px}.metric strong{font-size:25px}.metric span{font-size:10px}.pipeline{grid-template-columns:1fr;gap:12px}.toolbar{display:grid;grid-template-columns:1fr 1fr;gap:8px}.toolbar input{grid-column:1/-1;max-width:none;width:100%}.toolbar select{width:100%;min-width:0}.stage-list{min-height:0}}
@media(prefers-reduced-motion:reduce){*{scroll-behavior:auto!important;transition:none!important}}

/* Correctif sticky : éviter que l'en-tête, les statistiques et les filtres masquent les cartes. */
.head,.summary,.toolbar{position:relative;top:auto;z-index:auto}
.head{padding-top:14px}
.summary{margin-top:0}
.toolbar{margin-top:0}
.stage-head{position:sticky;top:64px;z-index:20;background:#fbfaff}
@media(max-width:650px){
  .head,.summary,.toolbar{position:relative;top:auto;z-index:auto}
  .stage-head{position:sticky;top:64px;z-index:20}
}

/* Suivi : colonnes sobres, sans empilement de cartes et de bordures. */
:root{--paper:#f7f7f9;--line:#e8e8ed;--muted:#737987;--accent:#922d20}
body{background:#f7f7f9;color:#242833}
main{max-width:1540px;padding-top:26px}
.head{background:#f7f7f9;border-bottom:1px solid #e7e7eb;padding:12px 0 18px;margin-bottom:18px}
.summary{background:#f7f7f9;gap:14px;padding:4px 0 12px}
.metric{border:1px solid #e8e8ed;border-radius:10px;box-shadow:none;min-height:100px;padding-top:17px;padding-bottom:15px}
.toolbar{background:#f7f7f9;margin:0 0 16px;padding:8px 0 14px}
.toolbar input,.toolbar select{border-radius:7px;border-color:#e2e3e8;box-shadow:none}
.pipeline{gap:16px}
.stage{border:0;border-top:2px solid #e3e3e9;border-radius:0;background:transparent;box-shadow:none}
.stage-head{position:static;border:0;border-bottom:1px solid #e7e7eb;border-radius:0;background:transparent;padding:13px 2px}
.stage-list{padding:10px 0;gap:0}
.request{border:0;border-bottom:1px solid #e7e7eb;border-radius:0;padding:14px 3px;background:transparent}
.request:hover{border-color:#d8d5e5;background:#f0eff4}
.empty{padding:28px 10px}
@media(max-width:760px){main{padding:20px 14px 40px}.summary{position:static;grid-template-columns:repeat(2,minmax(0,1fr))}.toolbar{position:static}.stage-head{position:static}}

</style>
</head>
<body>
<?php require __DIR__ . '/_navbar.php'; ?>
<main>
  <div class="head">
    <div><div class="muted">SERVICE CLIENTÈLE · PILOTAGE</div><h1>Suivi des demandes</h1><p class="muted">Visualisez l’avancement des demandes de devis par étape, repérez les dossiers en attente et priorisez les relances.</p></div>
    <div class="actions"><button class="button primary" id="refresh">Actualiser</button></div>
  </div>
  <div class="summary">
    <div class="metric"><span>À traiter</span><strong id="m-new">—</strong></div>
    <div class="metric"><span>En cours</span><strong id="m-progress">—</strong></div>
    <div class="metric"><span>Répondues</span><strong id="m-replied">—</strong></div>
    <div class="metric"><span>En attente depuis plus de 48 h</span><strong id="m-late">—</strong></div>
  </div>
  <div class="toolbar">
    <input id="search" type="search" placeholder="Rechercher un client ou un circuit…" aria-label="Rechercher un client ou un circuit">
    <select id="age"><option value="all">Tous les délais</option><option value="late">En attente depuis plus de 48 h</option><option value="recent">Moins de 48 h</option></select>
    <select id="period"><option value="all">Toute période</option><option value="7">7 derniers jours</option><option value="30">30 derniers jours</option></select>
  </div>
  <div class="pipeline" id="pipeline" aria-live="polite">
    <section class="stage"><div class="stage-head"><h2>À traiter</h2><span class="count">…</span></div><div class="stage-list"><div class="empty">Chargement…</div></div></section>
    <section class="stage"><div class="stage-head"><h2>En cours</h2><span class="count">…</span></div><div class="stage-list"><div class="empty">Chargement…</div></div></section>
    <section class="stage"><div class="stage-head"><h2>Réponse envoyée</h2><span class="count">…</span></div><div class="stage-list"><div class="empty">Chargement…</div></div></section>
    <section class="stage"><div class="stage-head"><h2>Clôturées / indésirables</h2><span class="count">…</span></div><div class="stage-list"><div class="empty">Chargement…</div></div></section>
  </div>
  <p class="status" id="status" role="status"></p>
</main>
<script>
(function(){
  const $=id=>document.getElementById(id);
  let requests=[];
  const stages=[
    {title:'À traiter',statuses:['new']},
    {title:'En cours',statuses:['in_progress']},
    {title:'Réponse envoyée',statuses:['replied']},
    {title:'Clôturées / indésirables',statuses:['closed','spam']}
  ];
  const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const date=v=>{const d=new Date(String(v||'').replace(' ','T'));return Number.isNaN(d.getTime())?null:d};
  const ageHours=q=>{const d=date(q.created_at);return d?Math.max(0,(Date.now()-d.getTime())/3600000):0};
  const formatDate=v=>{const d=date(v);return d?new Intl.DateTimeFormat('fr-FR',{dateStyle:'medium',timeStyle:'short'}).format(d):'Date inconnue'};
  const labelStatus=s=>({'new':'À traiter','in_progress':'En cours','replied':'Répondu','closed':'Clôturé','spam':'Indésirable'}[s]||s);
  function visible(q){
    const term=$('search').value.trim().toLocaleLowerCase('fr');
    const hay=[q.full_name,q.email,q.phone,q.circuit_title_fr,q.circuit_title_en,q.message].join(' ').toLocaleLowerCase('fr');
    if(term&&!hay.includes(term))return false;
    const h=ageHours(q);if($('age').value==='late'&&(h<48||!['new','in_progress'].includes(q.status)))return false;
    if($('age').value==='recent'&&h>=48)return false;
    const days=$('period').value;if(days!=='all'&&h>Number(days)*24)return false;
    return true;
  }
  function card(q){
    const h=ageHours(q),waiting=['new','in_progress'].includes(q.status);
    const title=q.circuit_title_fr||q.circuit_title_en||'Voyage sur mesure';
    return '<article class="request"><strong>'+esc(q.full_name||'Client')+'</strong><div class="route">'+esc(title)+'</div><div class="meta"><span>'+esc(formatDate(q.created_at))+'</span><span>'+esc(labelStatus(q.status))+'</span></div>'+(waiting?'<div class="age '+(h<48?'ok':'')+'">'+(h>=48?'En attente depuis '+Math.floor(h/24)+' j':'Reçue il y a '+Math.max(1,Math.floor(h))+' h')+'</div>':'')+'<a href="https://miaradi-travel.com/backend/public/admin/quotes-dashboard.php" title="Ouvrir la boîte de réception">Consulter la demande →</a></article>';
  }
  function render(){
    const filtered=requests.filter(visible);
    $('m-new').textContent=requests.filter(q=>q.status==='new').length;
    $('m-progress').textContent=requests.filter(q=>q.status==='in_progress').length;
    $('m-replied').textContent=requests.filter(q=>q.status==='replied').length;
    $('m-late').textContent=requests.filter(q=>['new','in_progress'].includes(q.status)&&ageHours(q)>=48).length;
    $('pipeline').innerHTML=stages.map(s=>{
      const rows=filtered.filter(q=>s.statuses.includes(q.status)).sort((a,b)=>{
        const aw=['new','in_progress'].includes(a.status)?ageHours(a):0,bw=['new','in_progress'].includes(b.status)?ageHours(b):0;
        return bw-aw;
      });
      return '<section class="stage"><div class="stage-head"><h2>'+s.title+'</h2><span class="count">'+rows.length+'</span></div><div class="stage-list">'+(rows.length?rows.map(card).join(''):'<div class="empty">Aucune demande dans cette étape.</div>')+'</div></section>';
    }).join('');
  }
  async function load(){
    $('status').textContent='Chargement des demandes…';
    try{
      const res=await fetch('../api/admin/quotes.php',{credentials:'same-origin',headers:{Accept:'application/json','Cache-Control':'no-cache'}});
      const json=await res.json();
      if(!res.ok||!Array.isArray(json.data))throw new Error(json.error?.message||'Impossible de charger les demandes.');
      requests=json.data;render();$('status').textContent=requests.length+' demandes chargées. Les dossiers en attente sont classés par ancienneté.';
    }catch(e){$('status').textContent=e.message||'Erreur de chargement.';$('pipeline').innerHTML='<div class="notice">Les demandes ne sont pas accessibles pour le moment. Vérifiez votre session administrateur puis actualisez.</div>';}
  }
  ['search','age','period'].forEach(id=>$(id).addEventListener(id==='search'?'input':'change',render));
  $('refresh').addEventListener('click',load);
  load();
})();
</script>
</body></html>