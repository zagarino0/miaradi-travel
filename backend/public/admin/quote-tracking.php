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
:root{font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;color:#24211f;background:#f7f5f2;--red:#922d20;--line:#e8e1dc;--muted:#7d756f}
*{box-sizing:border-box}body{margin:0}main{max-width:1440px;margin:30px auto;padding:0 22px 50px}h1{margin:5px 0 8px;font-size:clamp(25px,3vw,34px);letter-spacing:-.04em}.muted{color:var(--muted);font-size:13px}.head{display:flex;justify-content:space-between;align-items:flex-start;gap:18px;flex-wrap:wrap}.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}button,input,select{font:inherit}.button{border:1px solid var(--line);border-radius:9px;background:white;padding:10px 14px;cursor:pointer;color:#312b27}.button.primary{background:var(--red);border-color:var(--red);color:white}.summary{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:24px 0}.metric,.panel,.stage{background:#fff;border:1px solid var(--line);border-radius:14px}.metric{padding:18px}.metric span{display:block;color:var(--muted);font-size:12px}.metric strong{display:block;font-size:28px;margin-top:5px}.pipeline{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;align-items:start}.stage{overflow:hidden}.stage-head{padding:16px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;gap:8px;align-items:center}.stage-head h2{font-size:14px;margin:0}.count{border-radius:99px;background:#f4efeb;padding:4px 8px;font-size:11px}.stage-list{padding:10px;display:grid;gap:9px;min-height:120px}.request{border:1px solid #eee8e3;border-radius:11px;padding:12px;min-width:0}.request strong{display:block;font-size:13px;overflow-wrap:anywhere}.request .route{margin-top:5px;font-size:12px;color:#5d554f}.request .meta{margin-top:9px;display:flex;justify-content:space-between;gap:8px;color:var(--muted);font-size:11px}.request .age{margin-top:8px;font-size:11px;color:#8b3428}.request .age.ok{color:#39815c}.request a{display:inline-block;margin-top:9px;color:var(--red);font-size:12px;font-weight:700;text-decoration:none}.toolbar{display:flex;gap:10px;flex-wrap:wrap;margin:18px 0}.toolbar input,.toolbar select{background:white;border:1px solid var(--line);border-radius:9px;padding:10px 12px;min-width:190px}.notice{padding:14px;border-radius:10px;background:#fff5e7;color:#81551a;font-size:13px}.empty{padding:22px 12px;color:var(--muted);font-size:12px;text-align:center}.status{margin-top:12px;font-size:12px;color:var(--muted)}@media(max-width:1000px){.pipeline{grid-template-columns:repeat(2,minmax(0,1fr))}.summary{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:620px){main{padding:0 12px 30px;margin:20px auto}.pipeline,.summary{grid-template-columns:1fr}.stage-list{min-height:0}}
</style>
</head>
<body>
<?php require __DIR__ . '/_navbar.php'; ?>
<main>
  <div class="head">
    <div><div class="muted">SERVICE CLIENTÈLE · PILOTAGE</div><h1>Suivi des demandes</h1><p class="muted">Visualisez l’avancement des demandes de devis par étape, repérez les dossiers en attente et priorisez les relances.</p></div>
    <div class="actions"><a class="button" href="index.php?tab=quotes" style="text-decoration:none">Ouvrir la boîte de réception</a><button class="button primary" id="refresh">Actualiser</button></div>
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
    return '<article class="request"><strong>'+esc(q.full_name||'Client')+'</strong><div class="route">'+esc(title)+'</div><div class="meta"><span>'+esc(formatDate(q.created_at))+'</span><span>'+esc(labelStatus(q.status))+'</span></div>'+(waiting?'<div class="age '+(h<48?'ok':'')+'">'+(h>=48?'En attente depuis '+Math.floor(h/24)+' j':'Reçue il y a '+Math.max(1,Math.floor(h))+' h')+'</div>':'')+'<a href="index.php?tab=quotes" title="Ouvrir la boîte de réception">Consulter la demande →</a></article>';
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