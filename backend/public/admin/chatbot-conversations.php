<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
if (empty($_SESSION['admin_id']) || empty($_SESSION['admin_email'])) { header('Location: login.php'); exit; }
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$csrf = (string) $_SESSION['csrf_token'];
?><!doctype html><html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Conversations IA — MIARADI-TRAVEL</title>
<style>
:root{font-family:Inter,system-ui,sans-serif;color:#24211f;background:#f5f2ef}*{box-sizing:border-box}body{margin:0}.wrap{max-width:1380px;margin:30px auto;padding:0 20px}h1{margin:7px 0;font-size:30px}.muted{color:#77716c;font-size:12px}.panel{background:#fff;border:1px solid #e6ded8;border-radius:12px;padding:20px;margin-top:20px;overflow:auto}.status{color:#922d20;min-height:22px}table{border-collapse:collapse;width:100%;min-width:900px}th,td{text-align:left;padding:12px 10px;border-bottom:1px solid #eee8e3;vertical-align:top;font-size:13px}th{font-size:10px;color:#77716c;text-transform:uppercase;letter-spacing:.08em}button,select{border:1px solid #d8cec5;border-radius:7px;padding:8px 10px;background:#fff;cursor:pointer}button.primary{background:#922d20;color:#fff;border-color:#922d20}.pill{display:inline-block;padding:4px 8px;border-radius:99px;background:#f0ebe6;font-size:11px}.last{max-width:320px;white-space:pre-wrap;overflow-wrap:anywhere}.tools{display:flex;gap:8px;align-items:center;flex-wrap:wrap}dialog{width:min(760px,calc(100% - 24px));max-height:85vh;border:1px solid #e6ded8;border-radius:14px;padding:0}dialog::backdrop{background:#17171788}.modal-head{padding:16px 20px;border-bottom:1px solid #eee;display:flex;justify-content:space-between;align-items:center}.history{padding:18px;display:flex;flex-direction:column;gap:10px;overflow:auto;max-height:65vh}.msg{padding:11px 13px;border-radius:10px;white-space:pre-wrap;overflow-wrap:anywhere;max-width:90%;background:#f7f3ef}.msg.user{align-self:flex-end;background:#922d20;color:white}.msg small{display:block;opacity:.7;font-size:10px;margin-bottom:5px}.lead{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:15px}@media(max-width:600px){.lead{grid-template-columns:1fr}.wrap{padding:0 12px}}
</style><style id="miaradi-admin-global-button-system">
/* Système commun : mêmes dimensions, typographie, couleurs et états pour tous les boutons admin. */
button, .button, .btn, .upload-button, .action-button, input[type="button"], input[type="submit"], input[type="reset"], [role="button"] {
  box-sizing:border-box;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  min-height:40px;
  padding:10px 15px;
  border:1px solid #922d20 !important;
  border-radius:6px !important;
  background:#922d20 !important;
  color:#fff !important;
  font:inherit;
  font-weight:650;
  line-height:1.25;
  text-decoration:none;
  box-shadow:none !important;
  transform:none !important;
  cursor:pointer;
  transition:background-color .16s ease,border-color .16s ease,color .16s ease,box-shadow .16s ease !important;
}
button:not(:disabled):not([aria-disabled="true"]):hover,
.button:not(:disabled):not([aria-disabled="true"]):hover,
.btn:not(:disabled):not([aria-disabled="true"]):hover,
.upload-button:not(:disabled):hover,
.action-button:not(:disabled):hover,
input[type="button"]:not(:disabled):hover,
input[type="submit"]:not(:disabled):hover,
input[type="reset"]:not(:disabled):hover,
[role="button"]:not([aria-disabled="true"]):hover {
  background:#762319 !important;
  border-color:#762319 !important;
  color:#fff !important;
  box-shadow:0 3px 9px rgba(118,35,25,.16) !important;
  transform:none !important;
}
button:disabled,.button:disabled,.btn:disabled,.upload-button:disabled,
input[type="button"]:disabled,input[type="submit"]:disabled,input[type="reset"]:disabled {
  opacity:.55;
  cursor:not-allowed !important;
  box-shadow:none !important;
  transform:none !important;
}
button:focus-visible,.button:focus-visible,.btn:focus-visible,.upload-button:focus-visible,
input[type="button"]:focus-visible,input[type="submit"]:focus-visible,input[type="reset"]:focus-visible,
[role="button"]:focus-visible {
  outline:3px solid rgba(146,45,32,.3) !important;
  outline-offset:2px !important;
}
@media(prefers-reduced-motion:reduce) {
  button,.button,.btn,.upload-button,.action-button,input[type="button"],input[type="submit"],input[type="reset"],[role="button"] {transition:none !important}
}
</style>
<link rel="stylesheet" href="admin-buttons.css?v=1">
</head><body><?php require __DIR__.'/_navbar.php'; ?><main class="wrap"><small style="color:#922d20;font-weight:800;letter-spacing:.13em">ASSISTANT VIRTUEL</small><h1>Conversations IA & prospects</h1><p class="muted">Historique des échanges du chatbot web. Les conversations sont enregistrées uniquement après consentement.</p><section class="panel"><div id="status" class="status" role="status">Chargement…</div><table><thead><tr><th>Prospect</th><th>Projet de voyage</th><th>Dernier message</th><th>Échanges</th><th>Statut</th><th>Actions</th></tr></thead><tbody id="rows"><tr><td colspan="6">Chargement…</td></tr></tbody></table></section></main>
<dialog id="history-dialog"><div class="modal-head"><div><strong id="dialog-title">Historique de conversation</strong><div id="lead" class="lead"></div></div><button type="button" id="close-dialog">Fermer ✕</button></div><div id="history" class="history" aria-live="polite"></div></dialog>
<script>
const API='../api/admin/chatbot-conversations.php',CSRF=<?=json_encode($csrf)?>,rows=document.querySelector('#rows'),status=document.querySelector('#status'),dialog=document.querySelector('#history-dialog'),historyBox=document.querySelector('#history');
let conversations=[];
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const statusLabels={open:'Ouverte',qualified:'Prospect qualifié',handed_off:'Transmise à l’équipe',closed:'Clôturée'};
async function request(url,options={}){const r=await fetch(url,{credentials:'same-origin',...options});const d=await r.json().catch(()=>({}));if(!r.ok)throw Error(d?.error?.message||'Erreur serveur');return d}
function render(){status.textContent=conversations.length+' conversation(s)';rows.innerHTML=conversations.length?conversations.map(c=>'<tr><td><strong>'+esc(c.prospect_name||'Visiteur non identifié')+'</strong><br><span class="muted">'+esc(c.prospect_email||c.prospect_phone||'Coordonnées non renseignées')+'</span></td><td>'+esc(c.circuit_title||'À préciser')+'<br><span class="muted">'+esc(c.desired_departure_date||'Date flexible/non précisée')+' · '+esc(c.traveler_count||'—')+' voyageur(s)</span></td><td><div class="last">'+esc(c.last_message||'—')+'</div></td><td>'+esc(c.message_count)+'</td><td><select data-status="'+c.id+'">'+Object.entries(statusLabels).map(([v,l])=>'<option value="'+v+'" '+(c.status===v?'selected':'')+'>'+l+'</option>').join('')+'</select></td><td><button class="primary" data-history="'+c.id+'">Voir l’historique</button></td></tr>').join(''):'<tr><td colspan="6">Aucune conversation enregistrée.</td></tr>'}
async function load(){try{const d=await request(API,{headers:{Accept:'application/json'}});conversations=d.data||[];render()}catch(e){status.textContent=e.message;rows.innerHTML=''}}
async function showHistory(id){const c=conversations.find(x=>String(x.id)===String(id));if(!c)return;document.querySelector('#dialog-title').textContent='Conversation #'+c.id;document.querySelector('#lead').innerHTML='<div><b>Nom</b><br>'+esc(c.prospect_name||'—')+'</div><div><b>E-mail / téléphone</b><br>'+esc(c.prospect_email||'—')+' / '+esc(c.prospect_phone||'—')+'</div><div><b>Départ</b><br>'+esc(c.desired_departure_date||'—')+'</div><div><b>Retour · voyageurs</b><br>'+esc(c.desired_return_date||'—')+' · '+esc(c.traveler_count||'—')+'</div>';historyBox.innerHTML='<p>Chargement de l’historique…</p>';dialog.showModal();try{const d=await request(API,{method:'PATCH',headers:{'Content-Type':'application/json','X-CSRF-Token':CSRF,'Accept':'application/json'},body:JSON.stringify({id:c.id})});historyBox.innerHTML=(d.data?.messages||[]).map(m=>'<div class="msg '+(m.role==='user'?'user':'assistant')+'"><small>'+esc(m.role==='user'?'Visiteur':m.role==='assistant'?'Conseiller IA':'Système')+' · '+esc(m.created_at)+'</small>'+esc(m.content)+'</div>').join('')||'<p>Aucun message.</p>'}catch(e){historyBox.textContent=e.message}}
rows.addEventListener('click',e=>{const b=e.target.closest('[data-history]');if(b)showHistory(b.dataset.history)});
rows.addEventListener('change',async e=>{const s=e.target.closest('[data-status]');if(!s)return;const old=conversations.find(c=>String(c.id)===s.dataset.status)?.status; s.disabled=true;try{await request(API,{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':CSRF},body:JSON.stringify({id:Number(s.dataset.status),status:s.value})});const c=conversations.find(c=>String(c.id)===s.dataset.status);if(c)c.status=s.value;status.textContent='Statut mis à jour.'}catch(err){s.value=old||'open';status.textContent=err.message}finally{s.disabled=false}});
document.querySelector('#close-dialog').addEventListener('click',()=>dialog.close());load();
</script></body></html>