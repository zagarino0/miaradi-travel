<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Demandes de devis — MIARADI-TRAVEL</title>
<style>
:root{--red:#922D20;--red-dark:#762218;--paper:#f4f1ed;--ink:#24211f;--muted:#827a74;--line:#e2ddd8;--nav:#202733;--nav-muted:#aeb7c3;--white:#fff;--sans:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Arial,sans-serif}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.55 var(--sans)}button,input,select,textarea{font:inherit}button{cursor:pointer;transition:background .18s,border-color .18s,transform .18s,box-shadow .18s}button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,a:focus-visible{outline:3px solid #c98c7e;outline-offset:2px}a{color:var(--red);text-underline-offset:3px}.hidden{display:none!important}
.app-shell{min-height:100vh;display:grid;grid-template-columns:236px minmax(0,1fr)}.sidebar{background:var(--nav);color:#fff;padding:25px 14px;display:flex;flex-direction:column;gap:26px;min-height:100vh}.side-brand{font-size:18px;letter-spacing:.07em;font-weight:800;padding:0 11px 23px;border-bottom:1px solid #ffffff20}.side-brand span{font-weight:400;color:#c5cbd3}.side-label{padding:0 12px;color:#8591a0;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;margin-bottom:8px}.side-nav{display:grid;gap:5px}.side-nav button,.side-nav a{width:100%;display:flex;align-items:center;gap:12px;text-align:left;border:0;border-radius:7px;padding:12px 13px;background:transparent;color:#d3d9e0;text-decoration:none;font-weight:550}.side-nav button:hover,.side-nav a:hover{background:#ffffff10;color:#fff}.side-nav button.active{background:#922d20;color:#fff;box-shadow:0 4px 12px #0002}.nav-icon{width:18px;text-align:center;font-size:16px;opacity:.9}.side-bottom{margin-top:auto;color:#96a1ae;font-size:11px;padding:12px}
.workspace{min-width:0}.topbar{height:64px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 30px;gap:18px;position:sticky;top:0;z-index:5}.topbar-left{display:flex;align-items:center;gap:15px}.crumb{color:#7d7771;font-size:12px}.topbar-actions{display:flex;align-items:center;gap:12px}.topbar-icon{width:35px;height:35px;display:grid;place-items:center;border:1px solid var(--line);border-radius:50%;color:#5d5a57;background:#fff}.avatar{width:34px;height:34px;display:grid;place-items:center;border-radius:50%;background:#f0ddd5;color:var(--red);font-weight:800}.content{max-width:1600px;margin:auto;padding:28px 30px 60px}.page-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:23px}.eyebrow{font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--red);font-weight:800}.page-heading h1{font-size:29px;line-height:1.2;letter-spacing:-.035em;margin:5px 0 7px}.page-heading p{margin:0;color:var(--muted)}.button{border:1px solid var(--red);border-radius:5px;padding:11px 16px;background:var(--red);color:#fff;font-weight:650;box-shadow:none}.button:hover{background:var(--red-dark);border-color:var(--red-dark);transform:translateY(-1px)}.button:disabled{opacity:.55;cursor:wait;transform:none}.button.secondary{background:#fff;color:var(--ink);border:1px solid #d8d2cc;box-shadow:none}.button.secondary:hover{background:#f7f2ed;border-color:#bba99e;color:var(--red)}
.kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin:0 0 22px}.kpi{min-height:118px;border-radius:6px;color:#fff;padding:17px 18px;position:relative;overflow:hidden;box-shadow:0 4px 12px #27211b0d}.kpi:nth-child(1){background:#5d57d9}.kpi:nth-child(2){background:#3296ef}.kpi:nth-child(3){background:#e9a91b}.kpi:nth-child(4){background:#d95c61}.kpi-label{font-size:12px;opacity:.92}.kpi-value{font-size:29px;line-height:1.15;font-weight:800;letter-spacing:-.04em;margin:8px 0 3px}.kpi-note{font-size:11px;opacity:.88}.kpi-mark{position:absolute;right:16px;top:12px;font-size:19px;opacity:.65}
.panel{margin-top:20px;padding:25px;background:#fff;border:1px solid var(--line);border-radius:7px;box-shadow:0 3px 12px #2c201408}.panel h2{font-size:21px;letter-spacing:-.025em;margin:0 0 9px}.panel h3{font-size:18px;margin:0 0 15px}.login{max-width:480px;margin:9vh auto}.field{display:grid;gap:7px;margin:13px 0;font-weight:600}.field input,.field select,.field textarea{width:100%;padding:12px 13px;border:1px solid #d9d3cd;border-radius:3px;background:#fcfaf8;color:var(--ink);font-weight:400}.field input:focus,.field select:focus,.field textarea:focus{outline:0;border-color:var(--red);box-shadow:0 0 0 3px #922d2012}.field textarea{min-height:90px;resize:vertical}.row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.tabs{display:flex;gap:5px;margin:0 0 20px;padding:0;border-bottom:1px solid var(--line);width:100%;max-width:100%}.tabs button{padding:12px 17px;border:0;border-bottom:3px solid transparent;background:transparent;color:#716963;font-weight:700}.tabs button:hover{background:#eee8e2}.tabs button.active{border-bottom-color:var(--red);color:var(--red);background:transparent}.table-wrap{overflow:auto;border:1px solid var(--line);border-radius:5px;margin-top:18px}table{border-collapse:separate;border-spacing:0;width:100%;min-width:760px;background:#fff}th,td{text-align:left;padding:14px 13px;border-bottom:1px solid #eee9e4;vertical-align:top}th{position:sticky;top:64px;background:#f8f6f3;font-size:10px;letter-spacing:.13em;text-transform:uppercase;color:#756b63;font-weight:800;white-space:nowrap}tbody tr:last-child td{border-bottom:0}tbody tr:hover td{background:#fcfaf8}td{overflow-wrap:anywhere}td strong{font-size:14px;font-weight:750}.status{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:3px;background:#f2eee9;font-size:11px;font-weight:750;white-space:nowrap}.status-new{background:#fff4dc;color:#8a5a00}.status-progress{background:#edf3fb;color:#245b9e}.status-replied{background:#e9f5ee;color:#237344}.status-closed{background:#eeeae6;color:#655b54}.status-spam{background:#fcebea;color:#a52a24}.notice{min-height:24px;margin:12px 0;color:var(--red);font-weight:600}.actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.quote-message{max-width:300px;white-space:pre-wrap;overflow-wrap:anywhere;color:#554b45;line-height:1.55;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}.quote-status{min-width:155px;max-width:100%;padding:9px 30px 9px 11px;border:1px solid #ded4cc;border-radius:3px;background:#fff;color:var(--ink);font-weight:600}.quote-status[value="new"]{border-color:#e7c37d;background:#fff4dc}.quote-status[value="in_progress"]{border-color:#b8cbea;background:#edf3fb}.quote-status[value="replied"]{border-color:#a9d5ba;background:#e9f5ee}.detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.detail-item{padding:15px 16px;background:#fcfaf8;border:1px solid var(--line);border-radius:5px;min-width:0}.detail-item strong{display:block;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:#82756c;margin-bottom:7px}.detail-item p{margin:0;white-space:pre-wrap;overflow-wrap:anywhere}.detail-wide{grid-column:1/-1}.hint{font-size:12px;color:var(--muted);font-weight:400}.cover-tools{display:grid;grid-template-columns:minmax(0,1fr) 180px;gap:16px;align-items:start}.cover-preview{width:100%;aspect-ratio:4/3;object-fit:cover;background:#f5efe9;border:1px solid var(--line);border-radius:5px;display:block}.cover-preview-wrap{display:grid;gap:6px}.upload-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 15px;border:1px solid var(--red);border-radius:4px;background:var(--red);color:#fff;cursor:pointer;width:max-content;max-width:100%;font-weight:650}.upload-button:hover{background:var(--red-dark)}.cover-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.upload-progress{font-size:12px;color:var(--muted)}#quote-detail-panel{scroll-margin-top:80px}#quote-reply-form{margin-top:24px!important;padding-top:24px!important;border-top:1px solid var(--line)}#quote-send-reply{min-width:175px}#quote-reply-status{margin-top:12px}.top #logout{flex-shrink:0}
/* Corbeille des demandes : fenêtre modale avec consultation et restauration. */
.quote-trash-modal[hidden]{display:none!important}.quote-trash-modal{position:fixed;inset:0;z-index:1000;display:grid;place-items:center;padding:22px;background:rgba(28,25,38,.48);backdrop-filter:blur(3px)}
.quote-trash-dialog{width:min(1080px,100%);max-height:min(84vh,820px);display:flex;flex-direction:column;background:#fff;border:0;border-radius:14px;box-shadow:0 24px 80px #17132330;overflow:hidden}
.quote-trash-dialog-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:22px 26px 17px;border-bottom:1px solid #f0eef2}.quote-trash-dialog-head h2{margin:0;font-size:21px;letter-spacing:-.03em;color:#302c3a}.quote-trash-dialog-head p{margin:6px 0 0;color:#817b8d;font-size:12px}
.quote-trash-dialog-body{padding:18px 26px 24px;overflow:auto;min-height:130px}.quote-trash-tools{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:12px}.quote-trash-search{display:flex;align-items:center;gap:10px;max-width:560px;flex:1;padding:0;border:0;border-radius:0;background:transparent;color:#514b60}.quote-trash-search input{width:100%;min-width:0;padding:12px 14px;border:1px solid #e7e4e9;border-radius:8px;outline:0;background:#fff;font:inherit;font-size:12px}.quote-trash-search input:focus{border-color:#c7b2ac;box-shadow:0 0 0 3px #922d2010}
.quote-trash-table-wrap{border:0!important;border-radius:0!important;box-shadow:none!important;overflow-x:auto;margin-top:0!important}.quote-trash-table{width:100%;min-width:620px;border:0;border-radius:0;overflow:visible;border-collapse:collapse;border-spacing:0}.quote-trash-table th{position:static;background:#f7f6f8;padding:11px 13px!important;font-size:10px!important;border-bottom:1px solid #eae7ec}.quote-trash-table td{padding:13px!important;font-size:12px;border-bottom:1px solid #eeecf0!important}.quote-trash-table tr:last-child td{border-bottom:0!important}.quote-trash-table tbody tr:hover td{background:#fcfbfc}
.quote-trash-actions{display:flex;gap:6px;justify-content:flex-end;white-space:nowrap}.quote-trash-actions button{padding:8px 11px;border:0;border-radius:6px;background:#922d20;color:#fff;font-size:11px;font-weight:650}.quote-trash-actions button:hover{background:#762218;color:#fff}
.quote-trash-dialog-foot{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 26px;border-top:1px solid #f0eef2;background:#fff}.quote-trash-foot-actions{display:flex;align-items:center;gap:8px}.quote-trash-empty-button{border:1px solid #a52f20!important;background:#a52f20!important;color:#fff!important}.quote-trash-empty-button:hover:not(:disabled){background:#842619!important;border-color:#842619!important}.quote-trash-empty-button:disabled{opacity:.45;cursor:not-allowed}.quote-trash-empty{padding:34px 12px;text-align:center;color:#817b8d;font-size:13px}.quote-trash-tools[hidden],.quote-trash-table-wrap[hidden],.quote-trash-empty-state[hidden]{display:none!important}.quote-trash-empty-state{min-height:190px;display:flex;align-items:center;justify-content:center;text-align:center;color:#817b8d;font-size:14px}
@media(max-width:600px){.quote-trash-modal{padding:10px}.quote-trash-dialog{max-height:92vh;border-radius:12px}.quote-trash-dialog-head{padding:17px}.quote-trash-dialog-body{padding:12px}.quote-trash-tools{align-items:stretch;flex-direction:column}.quote-trash-dialog-foot{padding:12px;flex-wrap:wrap}}
/* Barre d’actions groupées inspirée de Gmail : aucune corbeille dans chaque ligne. */
.quote-bulk-toolbar{display:flex;align-items:center;gap:5px;min-height:48px;margin:12px 0 8px;padding:7px 9px;border:1px solid #eceaf2;border-radius:9px;background:#fff}
.quote-bulk-toolbar .quote-select-all{display:flex;align-items:center;gap:7px;padding:0 10px 0 2px;margin-right:5px;border-right:1px solid #eceaf2;color:#5d5968}
.quote-bulk-toolbar input[type=checkbox],.quote-row-select{width:16px;height:16px;accent-color:#685acb;cursor:pointer;flex-shrink:0}
.quote-toolbar-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:36px;height:36px;padding:0 12px;border:0;border-radius:0;background:transparent;color:#922d20;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap;box-shadow:none}
.quote-toolbar-button:hover:not(:disabled){background:transparent;border-color:transparent;color:#7d2117;text-decoration:underline}
.quote-toolbar-button:disabled{opacity:.35;cursor:not-allowed}
.quote-toolbar-button.quote-delete-selected{margin-left:2px}
.quote-toolbar-button.quote-delete-selected:hover:not(:disabled){background:transparent;border-color:transparent;color:#7d2117;text-decoration:underline}

/* Force les deux actions à rester sans fond ni bordure, même si des styles globaux de boutons existent. */
#quote-bulk-trash,
#quote-delete-selected,
#quote-bulk-trash:disabled,
#quote-delete-selected:disabled{background:transparent!important;background-color:transparent!important;border:0!important;border-color:transparent!important;border-radius:0!important;box-shadow:none!important}
#quote-bulk-trash:hover,
#quote-bulk-trash:focus-visible,
#quote-delete-selected:hover:not(:disabled),
#quote-delete-selected:focus-visible{background:transparent!important;background-color:transparent!important;border:0!important;box-shadow:none!important;color:#7d2117;text-decoration:underline}
#quote-bulk-trash svg,#quote-delete-selected svg{color:inherit}

/* Lisibilité garantie des actions : styles explicites contre les règles globales du thème. */
.quote-bulk-toolbar #quote-bulk-trash,
.quote-bulk-toolbar #quote-delete-selected{
  display:inline-flex!important;visibility:visible!important;align-items:center!important;justify-content:center!important;
  width:auto!important;min-width:max-content!important;max-width:none!important;flex:0 0 auto!important;
  gap:8px!important;padding:4px 8px!important;margin:0 2px!important;
  color:#922d20!important;font-size:13px!important;font-weight:700!important;line-height:1.4!important;
  opacity:1!important;text-indent:0!important;overflow:visible!important;
  background:transparent!important;border:0!important;border-radius:0!important;box-shadow:none!important;
}
.quote-bulk-toolbar #quote-bulk-trash svg,
.quote-bulk-toolbar #quote-delete-selected svg{display:inline-block!important;visibility:visible!important;width:18px!important;height:18px!important;flex:0 0 18px!important;stroke:#922d20!important;opacity:1!important}
.quote-bulk-toolbar #quote-bulk-trash span,
.quote-bulk-toolbar #quote-delete-selected span{display:inline!important;visibility:visible!important;white-space:nowrap!important;color:#922d20!important;opacity:1!important}
.quote-bulk-toolbar #quote-delete-selected:disabled{color:#922d20!important;opacity:.55!important;cursor:not-allowed!important}
.quote-bulk-toolbar #quote-bulk-trash:hover,
.quote-bulk-toolbar #quote-delete-selected:hover:not(:disabled){background:transparent!important;border:0!important;color:#7d2117!important;text-decoration:underline}
@media(max-width:480px){
 .quote-bulk-toolbar #quote-bulk-trash,.quote-bulk-toolbar #quote-delete-selected{width:auto!important;min-width:max-content!important;padding:4px 5px!important;font-size:12px!important;gap:5px!important}
}



.quote-toolbar-button svg{width:17px;height:17px;flex-shrink:0;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.quote-list-row{display:grid;grid-template-columns:22px minmax(0,1fr);align-items:center;gap:5px}
.quote-row-select{justify-self:center}
.quote-list-row .quote-list-item{min-width:0}
@media(max-width:480px){.quote-bulk-toolbar{gap:2px;padding:6px}.quote-toolbar-button{width:32px}.quote-list-row{grid-template-columns:20px minmax(0,1fr);gap:3px}}
/* CRM inbox split view */
.crm-layout{display:grid;grid-template-columns:minmax(300px,.88fr) minmax(360px,1.12fr);gap:16px;align-items:start;margin-top:22px}
.crm-list-panel{min-width:0;background:#fff;border:1px solid var(--line);border-radius:6px;padding:15px}
.crm-list-heading{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px}
.crm-list-heading strong{font-size:14px}.crm-table{min-width:0;width:100%;table-layout:fixed}
.crm-table th{position:static;padding:10px 7px;font-size:9px}.crm-table td{padding:11px 7px;font-size:12px}
.crm-table th:nth-child(1){width:56%}.crm-table th:nth-child(2){width:27%}.crm-table th:nth-child(3){width:17%}
.crm-table .quote-message{font-size:11px;-webkit-line-clamp:2}
.crm-table .quote-status{min-width:0;width:100%;font-size:10px;padding:7px 3px}
.crm-table .button{padding:7px 8px;font-size:11px;white-space:normal}
.crm-table tbody tr:hover td{background:#fbf3ef}
#quote-detail-panel{margin-top:0;min-width:0;padding:19px;max-height:calc(100vh - 150px);overflow:auto}
#quote-detail-panel h2{font-size:19px}#quote-detail-panel .detail-grid{grid-template-columns:1fr}
#quote-detail-panel .detail-wide{grid-column:auto}#quote-detail-panel .detail-item{padding:12px}
#quote-detail-panel #quote-reply-form h3{font-size:16px}
.crm-table td:first-child strong{display:block;margin-bottom:3px}
@media(max-width:1000px){.crm-layout{grid-template-columns:1fr}.crm-table{table-layout:auto}.crm-table th:nth-child(1),.crm-table th:nth-child(2),.crm-table th:nth-child(3){width:auto}#quote-detail-panel{max-height:none}}
@media(max-width:1100px){.app-shell{grid-template-columns:190px minmax(0,1fr)}.content{padding:23px 20px}.topbar{padding:0 20px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.sidebar{padding-inline:10px}}
@media(max-width:760px){.app-shell{grid-template-columns:1fr}.sidebar{min-height:0;padding:12px;gap:12px}.side-brand{padding:5px 8px 12px}.side-label,.side-bottom{display:none}.side-nav{display:flex;overflow:auto}.side-nav button,.side-nav a{white-space:nowrap;width:auto;padding:10px}.workspace{min-width:0}.topbar{height:54px;padding:0 14px}.content{padding:18px 12px 40px}.page-heading{align-items:flex-start}.page-heading h1{font-size:25px}.page-heading .button{padding:9px 10px}.kpi-grid{gap:9px}.kpi{min-height:105px;padding:13px}.kpi-value{font-size:25px}.panel{padding:17px 13px;margin-top:14px}.row,.detail-grid{grid-template-columns:1fr}.detail-wide{grid-column:auto}.cover-tools{grid-template-columns:1fr}.cover-preview-wrap{max-width:240px}.tabs{overflow:auto}.tabs button{white-space:nowrap;padding:11px 12px}.table-wrap{margin-inline:-2px}#quotes-panel .actions>.button{width:auto}.quote-status{min-width:140px}.topbar-actions{gap:7px}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*,*:before,*:after{transition:none!important}}

/* MIARADI admin refresh — soft lavender SaaS workspace */
:root{--red:#922D20;--red-dark:#762218;--paper:#f7f6fb;--ink:#252331;--muted:#858292;--line:#eceaf2;--nav:#fff;--nav-muted:#8d8a9c;--white:#fff;--lavender:#eeeaff;--lavender-strong:#7568d8;--sans:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Arial,sans-serif}
body{background:var(--paper);color:var(--ink);font-size:13px}
.app-shell{grid-template-columns:250px minmax(0,1fr);background:var(--paper)}
.sidebar{background:#fff;color:var(--ink);padding:24px 16px 18px;gap:30px;border-right:1px solid #eeedf3;box-shadow:5px 0 24px #30205a04}
.side-brand{display:flex;align-items:center;gap:11px;padding:0 9px 23px;border-bottom:1px solid #efedf4;letter-spacing:0;font-size:initial}
.side-logo{width:43px;height:43px;object-fit:contain;border-radius:12px;background:#fbf4f0;padding:4px}
.side-brand-copy{display:grid;gap:2px}
.side-brand-copy strong{font-size:16px;letter-spacing:.07em;font-weight:850;color:#2d2935}
.side-brand-copy small{font-size:9px;font-weight:800;letter-spacing:.17em;color:#9a948f}
.side-label{padding:0 12px;color:#a29eaf;font-size:9px;letter-spacing:.16em;margin-bottom:10px}
.side-nav{gap:7px}
.side-nav button,.side-nav a{gap:12px;padding:12px 13px;border-radius:11px;color:#777487;font-size:12px;font-weight:650;transition:background .18s,color .18s,transform .18s}
.side-nav button:hover,.side-nav a:hover{background:#f7f5fc;color:var(--red);transform:translateX(2px)}
.side-nav button.active{background:#f2edff;color:#6658c8;box-shadow:inset 3px 0 #7667d8}
.nav-icon{width:18px;display:inline-grid;place-items:center;font-size:17px}
.side-bottom{padding:13px 10px;color:#aaa5b4;font-size:10px;line-height:1.8}
.workspace{min-width:0}
.topbar{height:70px;padding:0 34px;background:rgba(255,255,255,.9);border-bottom:1px solid #eeedf3;backdrop-filter:blur(16px)}
.topbar-left{gap:16px}.topbar-menu{width:36px;height:36px;display:grid;place-items:center;border:1px solid #eeebf3;border-radius:11px;background:#fff;color:#777286}
.topbar-menu svg,.topbar-actions svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
.topbar-menu:hover{background:#f6f2ff;color:#6e60d2}
.crumb{font-size:11px;color:#9a96a5}.crumb-divider{padding:0 7px;color:#d2cedb}.crumb strong{color:#4c4858;font-weight:750}
.topbar-actions{gap:12px}.topbar-status{display:flex;align-items:center;gap:7px;color:#898596;font-size:10px}.topbar-status span{width:7px;height:7px;border-radius:50%;background:#47b881;box-shadow:0 0 0 3px #47b88120}
.topbar-icon{width:37px;height:37px;border:1px solid #eeebf3;color:#8b8698;background:#fff}
.avatar{width:36px;height:36px;background:#f6e9e4;color:var(--red);font-size:12px}
#logout{display:flex;align-items:center;gap:7px;border-radius:10px;padding:9px 12px;font-size:11px}
.content{max-width:1700px;padding:34px 36px 64px}
.page-heading{align-items:center;margin-bottom:25px}
.eyebrow{font-size:9px;letter-spacing:.18em;color:#8d4c41}
.page-heading h1{font-size:30px;font-weight:800;letter-spacing:-.045em;margin:6px 0 8px;color:#282532}
.page-heading p{font-size:12px;color:#898596}
.button{border-radius:10px;padding:10px 15px;font-size:11px;font-weight:750;box-shadow:0 5px 12px #922d2012}
.button:hover{box-shadow:0 8px 18px #922d201c}
.button.secondary{background:#fff;color:#686476;border-color:#e9e6ef;box-shadow:none}
.button.secondary:hover{background:#f8f6fc;border-color:#d7d1e7;color:var(--red)}
.kpi-grid{gap:16px;margin-bottom:25px}
.kpi{min-height:132px;display:flex;flex-direction:column;justify-content:center;padding:20px 21px 19px 76px;position:relative;background:#fff!important;color:var(--ink)!important;border:1px solid #eeecf3;border-radius:16px;box-shadow:0 5px 22px #2c234009}
.kpi:before{content:"";position:absolute;left:20px;top:23px;width:42px;height:42px;border-radius:13px;background:#f1edff}
.kpi:nth-child(2):before{background:#e8f4ff}.kpi:nth-child(3):before{background:#fff3df}.kpi:nth-child(4):before{background:#e6f7ee}
.kpi-mark{left:31px;right:auto;top:34px;font-size:17px;color:#7567d6;opacity:1;z-index:1}
.kpi:nth-child(2) .kpi-mark{color:#4396d6}.kpi:nth-child(3) .kpi-mark{color:#d89b27}.kpi:nth-child(4) .kpi-mark{color:#35a873}
.kpi-label{font-size:11px;font-weight:650;color:#898596;opacity:1}
.kpi-value{font-size:29px;font-weight:850;letter-spacing:-.05em;color:#2c2938;margin:8px 0 4px}
.kpi-note{font-size:10px;color:#9a96a5;opacity:1}
.panel{margin-top:21px;padding:24px;background:#fff;border:1px solid #eeecf3;border-radius:16px;box-shadow:0 5px 22px #2c234008}
.panel h2{font-size:18px;font-weight:800;color:#302c3a;margin-bottom:8px}
.panel h3{font-size:15px;font-weight:800;color:#302c3a}
.field input,.field select,.field textarea{border-radius:10px;background:#fbfaff;border-color:#e6e2ee;padding:12px 13px}
.field input:focus,.field select:focus,.field textarea:focus{border-color:#a69be9;box-shadow:0 0 0 3px #7568d81a}
.tabs{gap:7px;margin-bottom:19px;border-bottom:1px solid #eeecf3}
.tabs button{border-radius:9px 9px 0 0;padding:12px 16px;font-size:11px}
.tabs button:hover{background:#f7f5fc}.tabs button.active{border-bottom-color:#7568d8;color:#6b5dcd;background:#f5f2ff}
.table-wrap{border:1px solid #eeecf3;border-radius:12px;margin-top:16px}
table{background:#fff;min-width:760px}
th{background:#faf9fd;color:#9691a2;font-size:9px;letter-spacing:.12em;border-bottom-color:#eeecf3}
th,td{padding:14px 13px;border-bottom-color:#f0eef5}
tbody tr:hover td{background:#fbfaff}
td strong{color:#34303e;font-size:12px}
.status{border-radius:7px;padding:5px 9px;font-size:10px}
.status-new{background:#fff4df;color:#a36a09}.status-progress{background:#eeeaff;color:#6858c9}.status-replied{background:#e7f7ee;color:#258458}.status-closed{background:#f0eef4;color:#736e7c}.status-spam{background:#fdeceb;color:#a52a24}
.notice{border-radius:9px}
.quote-status{border-radius:8px}
.detail-item{background:#fbfaff;border-radius:10px;border-color:#eeecf3}
.cover-preview{border-radius:12px;border-color:#eeecf3}
.upload-button{border-radius:9px}
.crm-layout{grid-template-columns:minmax(320px,.92fr) minmax(360px,1.08fr);gap:18px;margin-top:20px}
.crm-list-panel{padding:17px;border:1px solid #eeecf3;border-radius:14px;background:#fff}
.crm-list-heading{margin-bottom:13px}.crm-list-heading strong{font-size:12px;color:#34303e}
.crm-table{border:0;min-width:0}.crm-table th{padding:11px 9px}.crm-table td{padding:13px 9px;font-size:11px}
.crm-table td:first-child strong{font-size:12px}
.crm-table .quote-message{color:#898596;font-size:10px;line-height:1.55}
.crm-table .button{border-radius:8px}
#quote-detail-panel{border-radius:14px;padding:20px;box-shadow:none}
#quote-detail-panel .detail-item{border-radius:10px}
#quote-reply-form{border-color:#eeecf3!important}
#quote-send-reply{min-width:150px}
#notice:empty{display:none}
#circuits-panel>.actions h2{margin:0}
#new-circuit{white-space:nowrap}
@media(max-width:1100px){.app-shell{grid-template-columns:215px minmax(0,1fr)}.content{padding:25px 22px}.topbar{padding:0 22px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.kpi{min-height:118px}}
@media(max-width:760px){.app-shell{grid-template-columns:1fr}.sidebar{position:fixed;z-index:20;inset:0 auto 0 0;width:min(285px,85vw);min-height:100dvh;transform:translateX(-105%);transition:transform .22s ease;box-shadow:20px 0 60px #211b3820;padding:20px 15px}.sidebar.is-open{transform:translateX(0)}.topbar{height:60px;padding:0 13px}.topbar-status{display:none}.content{padding:22px 13px 40px}.page-heading h1{font-size:26px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.kpi{min-height:112px;padding:16px 12px 15px 58px;border-radius:13px}.kpi:before{left:12px;top:19px;width:34px;height:34px;border-radius:10px}.kpi-mark{left:22px;top:27px;font-size:14px}.kpi-value{font-size:24px}.kpi-label{font-size:10px}.kpi-note{font-size:9px}.panel{padding:18px 13px;margin-top:15px;border-radius:13px}.crm-layout{grid-template-columns:1fr}.crm-list-panel{padding:12px}#quote-detail-panel{max-height:none}.topbar-actions{gap:8px}.avatar{width:32px;height:32px}#logout{padding:8px}.side-nav{flex-direction:column;overflow:visible}.side-nav button,.side-nav a{width:100%}}
@media(max-width:420px){.kpi-grid{grid-template-columns:1fr}.kpi{min-height:100px}.page-heading{gap:10px}.topbar-actions{gap:6px}.crumb{font-size:10px}.button{padding:9px 11px}}
@media(prefers-reduced-motion:reduce){.sidebar{transition:none}}@media(min-width:761px){.sidebar{position:fixed;inset:0 auto 0 0;width:250px;height:100vh;min-height:0;overflow-y:auto;overscroll-behavior:contain;z-index:30}.workspace{grid-column:2;min-width:0}.topbar{position:sticky;top:0;z-index:25}}


/* Travel package catalogue inspired by the supplied dashboard reference */
.circuits-workspace{padding:25px;margin-top:0}
.catalogue-heading{display:flex;align-items:center;justify-content:space-between;gap:18px;margin-bottom:22px}
.catalogue-heading h2{font-size:23px;margin:5px 0 7px;letter-spacing:-.035em}
.catalogue-heading p{margin:0;max-width:560px;color:var(--muted);font-size:11px;line-height:1.65}
.catalogue-heading .button{flex-shrink:0;padding:12px 16px}
.catalogue-toolbar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:21px}
.catalogue-search{display:flex;align-items:center;gap:10px;flex:1;min-width:220px;height:42px;padding:0 13px;border:1px solid #eceaf2;border-radius:10px;background:#fbfaff;color:#9994a6}
.catalogue-search svg{width:17px;height:17px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round}
.catalogue-search input{width:100%;min-width:0;border:0;outline:0;background:transparent;color:var(--ink);font:inherit;font-size:11px}
.catalogue-search input:focus{box-shadow:none}
.catalogue-search:focus-within{border-color:#a69be9;box-shadow:0 0 0 3px #7568d81a}
.catalogue-filter{height:42px;display:flex;align-items:center;gap:9px;padding:0 11px;border:1px solid #eceaf2;border-radius:10px;background:#fff;color:#9994a6;font-size:10px}
.catalogue-filter select{max-width:140px;border:0;outline:0;background:transparent;color:#4c4858;font:inherit;font-weight:700;cursor:pointer}
.catalogue-count{font-size:10px;color:#9691a2;white-space:nowrap}
.circuit-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px}
.circuit-card{min-width:0;overflow:hidden;border:1px solid #eeecf3;border-radius:15px;background:#fff;box-shadow:0 4px 18px #2c234008;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease}
.circuit-card:hover{transform:translateY(-3px);box-shadow:0 12px 27px #2c234011;border-color:#e0dbea}
.circuit-cover{position:relative;aspect-ratio:1.55/1;overflow:hidden;background:linear-gradient(135deg,#eeeaff,#f8e7dc)}
.circuit-cover img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .35s ease}
.circuit-card:hover .circuit-cover img{transform:scale(1.035)}
.circuit-cover-placeholder{display:grid;place-items:center;width:100%;height:100%;color:#a49cb9;font-size:36px}
.circuit-cover-placeholder svg{width:42px;height:42px;fill:none;stroke:currentColor;stroke-width:1.2}
.circuit-status{position:absolute;top:12px;left:12px;display:inline-flex;align-items:center;gap:6px;padding:6px 9px;border:1px solid #ffffffa6;border-radius:7px;background:#ffffffed;color:#26865c;font-size:9px;font-weight:800;box-shadow:0 3px 9px #24152a0a}
.circuit-status:before{content:"";width:6px;height:6px;border-radius:50%;background:#35b47a}
.circuit-status.draft{color:#a36a09}
.circuit-status.draft:before{background:#e5a52e}
.circuit-card-body{padding:15px 15px 14px}
.circuit-meta{display:flex;align-items:center;gap:7px;flex-wrap:wrap;margin-bottom:9px}
.circuit-chip{display:inline-flex;align-items:center;padding:5px 8px;border-radius:6px;background:#f1edff;color:#6b5dcd;font-size:9px;font-weight:750}
.circuit-chip.region{background:#eef6fc;color:#4386b5}
.circuit-card h3{margin:0 0 7px;color:#302c3a;font-size:15px;line-height:1.35;font-weight:800;letter-spacing:-.02em}
.circuit-summary{display:-webkit-box;min-height:36px;margin:0;color:#898596;font-size:10px;line-height:1.65;overflow:hidden;-webkit-line-clamp:2;-webkit-box-orient:vertical}
.circuit-card-footer{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:15px;padding-top:12px;border-top:1px solid #f0eef5}
.circuit-duration{display:flex;align-items:center;gap:7px;color:#777286;font-size:10px;font-weight:700;white-space:nowrap}
.circuit-duration svg{width:15px;height:15px;fill:none;stroke:#9993a6;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.circuit-actions{display:flex;align-items:center;gap:6px}
.circuit-actions .button{padding:7px 9px;border-radius:7px;font-size:10px;box-shadow:none}
.circuit-actions .circuit-delete{color:#a34b45;background:#fff;border-color:#f0e5e4}
.circuit-actions .circuit-delete:hover{background:#fff3f2;border-color:#e8c9c6}
.circuit-empty{grid-column:1/-1;display:grid;justify-items:center;gap:9px;padding:48px 20px;border:1px dashed #ded9e9;border-radius:14px;text-align:center;color:#8f899f}
.circuit-empty strong{color:#454052;font-size:13px}
.circuit-empty span{font-size:11px}
@media(max-width:1250px){.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:760px){.circuits-workspace{padding:16px 12px}.catalogue-heading{align-items:flex-start;flex-direction:column}.catalogue-heading .button{width:100%;justify-content:center}.catalogue-heading h2{font-size:21px}.catalogue-toolbar{gap:9px}.catalogue-search{flex-basis:100%;min-width:0}.catalogue-filter{flex:1;justify-content:space-between}.catalogue-count{width:100%}.circuit-grid{grid-template-columns:1fr;gap:13px}.circuit-cover{aspect-ratio:1.7/1}.circuit-card-body{padding:14px}.circuit-card-footer{flex-wrap:wrap}}
@media(prefers-reduced-motion:reduce){.circuit-card,.circuit-cover img{transition:none}}


/* Quote requests — conversation-first CRM inspired by the reference */
#quotes-panel{padding:24px;margin-top:0;background:#fff}
#quotes-panel>.actions{padding:0 2px 20px;border-bottom:1px solid #f0eef5}
#quotes-panel>.actions h2{font-size:24px;letter-spacing:-.04em}
#quotes-panel>.actions p{margin-top:7px;font-size:11px}
.crm-layout{display:grid;grid-template-columns:minmax(320px,.83fr) minmax(0,1.17fr);align-items:stretch;gap:0;margin-top:0;min-height:600px}
.crm-list-panel{padding:21px 18px 18px;border:0;border-right:1px solid #eeecf3;border-radius:0;background:#fff;min-width:0}
.crm-list-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;margin:0 0 16px}
.crm-list-heading strong{font-size:15px;color:#302c3a}
.crm-list-heading p{margin:5px 0 0;font-size:10px}
#crm-quote-count{padding:5px 8px;background:#f4f1ff;color:#7062ce;border-radius:7px;white-space:nowrap;font-size:10px}
.quote-search{display:flex;align-items:center;gap:9px;height:40px;padding:0 11px;border:1px solid #eceaf2;border-radius:10px;background:#fbfaff;color:#a09bad}
.quote-search svg{width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round}
.quote-search input{width:100%;min-width:0;border:0;outline:0;background:transparent;font:inherit;font-size:11px;color:#302c3a}
.quote-search:focus-within{border-color:#a69be9;box-shadow:0 0 0 3px #7568d81a}
.quote-filter-tabs{display:flex;align-items:center;gap:5px;overflow-x:auto;margin:15px 0 10px;padding-bottom:9px;border-bottom:1px solid #f0eef5}
.quote-filter-tabs button{display:flex;align-items:center;gap:6px;flex-shrink:0;padding:8px 9px;border:0;border-radius:8px;background:transparent;color:#777286;font:inherit;font-size:10px;font-weight:650;cursor:pointer}
.quote-filter-tabs button span{padding:2px 5px;border-radius:5px;background:#f0eef5;color:#7d778b;font-size:9px}
.quote-filter-tabs button.active{background:#eeeaff;color:#685acb}
.quote-filter-tabs button.active span{background:#fff;color:#685acb}
.quote-list{display:flex;flex-direction:column;gap:5px;max-height:680px;overflow:auto}
.quote-list-item{display:grid;grid-template-columns:37px minmax(0,1fr);gap:10px;width:100%;padding:12px 10px;border:1px solid transparent;border-radius:11px;background:#fff;text-align:left;cursor:pointer;transition:background .16s,border-color .16s}
.quote-list-item:hover{background:#faf9fe;border-color:#f0edf8}
.quote-list-item.active{background:#fff2a9;border-color:#f6e58d}
.quote-avatar{display:grid;place-items:center;width:37px;height:37px;border-radius:50%;background:#f1edff;color:#695ac9;font-size:12px;font-weight:850;letter-spacing:-.03em}
.quote-list-copy{min-width:0}
.quote-list-top{display:flex;align-items:center;justify-content:space-between;gap:8px}
.quote-list-top strong{overflow:hidden;color:#302c3a;font-size:11px;font-weight:800;text-overflow:ellipsis;white-space:nowrap}
.quote-list-date{flex-shrink:0;color:#9994a5;font-size:9px}
.quote-list-circuit{display:block;margin-top:4px;overflow:hidden;color:#635d70;font-size:10px;text-overflow:ellipsis;white-space:nowrap}
.quote-list-message{display:block;margin-top:5px;overflow:hidden;color:#898596;font-size:10px;line-height:1.5;text-overflow:ellipsis;white-space:nowrap}
.quote-list-bottom{display:flex;align-items:center;justify-content:space-between;gap:6px;margin-top:7px}
.quote-list-bottom .status{padding:4px 7px;font-size:9px}
.quote-conversation{display:flex;flex-direction:column;min-width:0;margin:0!important;padding:0!important;border:0!important;border-radius:0!important;box-shadow:none!important;background:#fff!important}
.quote-conversation>.actions{padding:17px 20px;border-bottom:1px solid #f0eef5}
.quote-conversation>.actions h2{font-size:15px!important;letter-spacing:-.02em}
.quote-conversation>.actions .button{font-size:10px}
#quote-detail-content{padding:18px 20px 0}
.quote-client-header{display:flex;align-items:center;gap:12px;padding-bottom:17px;border-bottom:1px solid #f0eef5}
.quote-client-header .quote-avatar{width:44px;height:44px;font-size:14px}
.quote-client-header strong{display:block;color:#302c3a;font-size:13px}
.quote-client-header a{display:block;margin-top:4px;color:#898596;font-size:10px;text-decoration:none}
.quote-client-header a:hover{color:var(--red);text-decoration:underline}
.quote-client-meta{margin-left:auto;text-align:right;color:#898596;font-size:9px;line-height:1.8}
.quote-thread{display:flex;flex-direction:column;gap:14px;padding:21px 20px;min-height:150px}
.quote-day-divider{align-self:center;padding:6px 11px;border-radius:99px;background:#f5f3f8;color:#898596;font-size:9px}
.quote-bubble-row{display:flex;align-items:flex-end;gap:8px;max-width:92%}
.quote-bubble-row.outgoing{align-self:flex-end;flex-direction:row-reverse}
.quote-bubble-row .quote-avatar{width:27px;height:27px;flex-shrink:0;font-size:9px}
.quote-bubble-wrap{min-width:0}
.quote-bubble{padding:11px 13px;border:1px solid #eeecf3;border-radius:13px 13px 13px 4px;background:#fff;color:#363241;font-size:11px;line-height:1.7;white-space:pre-wrap;overflow-wrap:anywhere}
.quote-bubble-row.outgoing .quote-bubble{border-color:#e9def9;border-radius:13px 13px 4px 13px;background:#f0e3ff}
.quote-bubble-meta{margin-top:5px;color:#9a95a4;font-size:9px}
.quote-thread-empty{padding:15px;border:1px dashed #e8e3f0;border-radius:10px;color:#898596;font-size:10px;text-align:center}
#quote-detail-content .detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:9px;margin-top:15px}
#quote-detail-content .detail-item{padding:11px;border:1px solid #efedf4;border-radius:9px;background:#fbfaff;min-width:0}
#quote-detail-content .detail-item strong{font-size:9px;color:#9691a2}
#quote-detail-content .detail-item p{margin:6px 0 0;color:#403b4d;font-size:10px;line-height:1.6;overflow-wrap:anywhere}
#quote-detail-content .detail-wide{grid-column:1/-1}
#quote-detail-content .hint{font-size:9px}
#quote-reply-form{margin:0!important;padding:17px 20px 20px!important;border-top:1px solid #eeecf3!important;background:#fdfcff}
#quote-reply-form h3{margin-bottom:12px;font-size:13px}
#quote-reply-form .field{margin-bottom:10px;font-size:10px}
#quote-reply-form input,#quote-reply-form textarea{background:#fff;font-size:11px}
#quote-reply-form textarea{min-height:100px;resize:vertical}
#quote-reply-form .actions{align-items:center;justify-content:space-between;gap:10px}
#quote-send-reply{min-width:140px}
#quote-detail-close-status{border-radius:8px}
.quote-empty{padding:40px 15px;text-align:center;color:#9691a2;font-size:11px;line-height:1.7}
.quote-empty strong{display:block;margin-bottom:5px;color:#454052;font-size:12px}
@media(max-width:1050px){.crm-layout{grid-template-columns:minmax(270px,.8fr) minmax(0,1.2fr)}.crm-list-panel{padding:16px 12px}.quote-conversation>.actions{padding:15px}.quote-thread{padding:16px 13px}#quote-detail-content{padding:15px 13px 0}#quote-reply-form{padding:15px 13px!important}}
@media(max-width:760px){#quotes-panel{padding:14px 10px}.crm-layout{grid-template-columns:1fr;min-height:0}.crm-list-panel{border-right:0;border-bottom:1px solid #eeecf3;padding:14px 0}.quote-list{max-height:430px}.quote-conversation{min-height:400px}.quote-conversation>.actions{padding:14px 4px}.quote-thread{padding:16px 4px}.quote-bubble-row{max-width:96%}#quote-detail-content{padding:14px 4px 0}#quote-reply-form{padding:14px 4px!important}#quote-detail-content .detail-grid{grid-template-columns:1fr}.quote-client-meta{display:none}}


.filter-options-panel{margin-top:22px;background:#fffdfc;border-color:#e8d9d4}.filter-options-panel .catalogue-heading{margin-bottom:16px}.filter-options-panel form{padding:18px;background:#fbf8f6;border:1px solid #eee3df;border-radius:12px}.filter-options-panel .table-wrap{margin-top:18px}.filter-options-panel table{min-width:560px}.filter-options-panel .button.secondary{box-shadow:none}.filter-option-delete{padding:7px 10px!important;color:#922D20!important;background:#fff!important;border:1px solid #ecd2cb!important;border-radius:8px!important}

/* Nettoyage visuel global de l’administration : moins d’encadrements et de reliefs. */
.panel,.crm-list-panel,.detail-item,.filter-options-panel{border-color:#eeecf1;border-radius:8px;box-shadow:none}
.panel{padding:22px}
.crm-list-panel{border-radius:8px;box-shadow:none}
.detail-item{background:#fbfafc}
.table-wrap{border-color:#eeecf1;border-radius:8px;box-shadow:none}
table{background:#fff}
th{background:#f8f7fa;color:#777383}
td,th{border-bottom-color:#efedf2}
.field input,.field select,.field textarea,.quote-status{border-radius:6px}
.button,.button.secondary,.upload-button{border-radius:6px;box-shadow:none}
.tabs{gap:7px}
.tabs button{border-radius:6px 6px 0 0}
.filter-options-panel{background:#fff}
.filter-options-panel form{background:#fff;border-color:#eeecf1;border-radius:8px}
.filter-option-delete{border:0!important;background:transparent!important;border-radius:5px!important}
@media(max-width:760px){.panel{padding:16px}.crm-list-panel{padding:12px}}

</style>

<style id="miaradi-dashboard-style-fix">
/* Dashboard visual consistency: MIARADI ivory + terracotta */
:root {
  --paper: #f7f5f1;
  --ink: #282522;
  --muted: #817a73;
  --line: #e9e2dc;
}
html, body, body * {
  font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Arial, sans-serif !important;
}
body { background: var(--paper) !important; color: var(--ink) !important; }
.topbar {
  min-height: 68px !important;
  height: auto !important;
  flex-wrap: wrap !important;
  align-items: center !important;
  gap: 10px !important;
  padding: 10px 24px !important;
  background: rgba(255,255,255,.96) !important;
  border-bottom: 1px solid var(--line) !important;
}
.topbar-left { min-width: max-content !important; }
.admin-topnav {
  display: flex !important;
  flex: 1 1 auto !important;
  flex-wrap: wrap !important;
  align-items: center !important;
  gap: 5px !important;
  min-width: 0 !important;
}
.topnav-trigger {
  min-height: 38px !important;
  padding: 9px 12px !important;
  border: 1px solid #e8dfd8 !important;
  border-radius: 9px !important;
  background: #fff !important;
  color: #514941 !important;
  font-size: 12px !important;
  font-weight: 700 !important;
  line-height: 1.35 !important;
  box-shadow: none !important;
}
.topnav-trigger:hover,
.topnav-group.is-open > .topnav-trigger,
.topnav-trigger[aria-expanded="true"] {
  background: #f8ece7 !important;
  border-color: #e5c9bf !important;
  color: #922d20 !important;
}
.topnav-dropdown {
  background: #fff !important;
  border: 1px solid var(--line) !important;
  border-radius: 12px !important;
  box-shadow: 0 16px 42px rgba(40,30,20,.13) !important;
}
.topbar-settings-button {
  min-height: 38px !important;
  border: 1px solid #922d20 !important;
  border-radius: 9px !important;
  background: #922d20 !important;
  color: #fff !important;
  font-weight: 750 !important;
}
.topbar-settings-button span:first-child { color: #fff !important; }
.topbar-settings-button:hover {
  background: #762218 !important;
  border-color: #762218 !important;
  color: #fff !important;
}
.content { max-width: 1700px !important; padding: 30px 32px 56px !important; }
.page-heading h1 { font-family: Inter, ui-sans-serif, system-ui, sans-serif !important; }
.kpi-label, .kpi-note, .catalogue-count, .catalogue-filter,
.page-heading p, .eyebrow, .catalogue-heading p {
  font-family: Inter, ui-sans-serif, system-ui, sans-serif !important;
}
.kpi {
  border: 1px solid #eee6df !important;
  border-radius: 15px !important;
  box-shadow: 0 5px 20px rgba(48,35,25,.045) !important;
}
.panel, .circuit-card, .crm-list-panel {
  border-color: #eae3dd !important;
  box-shadow: 0 5px 20px rgba(48,35,25,.04) !important;
}
.catalogue-search, .catalogue-filter {
  background: #fff !important;
  border-color: #e8e0d9 !important;
}
@media (max-width: 1100px) {
  .topbar { padding: 10px 18px !important; }
  .admin-topnav { flex: 1 1 100% !important; order: 3 !important; }
  .topbar-actions { margin-left: 0 !important; }
  .content { padding: 24px 20px 44px !important; }
}
@media (max-width: 600px) {
  .topbar { padding: 10px 12px !important; gap: 7px !important; }
  .admin-topnav { flex-wrap: wrap !important; overflow: visible !important; }
  .topnav-trigger { font-size: 11px !important; padding: 8px 9px !important; }
  .content { padding: 20px 12px 36px !important; }
}
</style>



<style id="miaradi-navbar-horizontal-fix">
/* One horizontal navbar row; equal-height controls and no clipping at the left edge. */
.topbar {
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 10px !important;
  box-sizing: border-box !important;
  width: max-content !important;
  min-width: 100% !important;
  height: auto !important;
  min-height: 64px !important;
  padding: 10px 20px !important;
  overflow: visible !important;
}
.topbar-left {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  height: 40px !important;
  white-space: nowrap !important;
}
.admin-topnav {
  display: flex !important;
  flex: 0 0 auto !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 6px !important;
  width: max-content !important;
  min-width: max-content !important;
  height: 40px !important;
  overflow: visible !important;
}
.admin-topnav .topnav-group {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  height: 40px !important;
}
.admin-topnav .topnav-trigger,
.topbar-settings-button {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  justify-content: center !important;
  height: 40px !important;
  min-height: 40px !important;
  box-sizing: border-box !important;
  margin: 0 !important;
  padding: 0 11px !important;
  line-height: 1 !important;
  white-space: nowrap !important;
}
.topbar-actions {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  height: 40px !important;
  min-width: max-content !important;
  margin: 0 !important;
}
@media (max-width: 1100px) {
  .topbar { gap: 7px !important; padding-left: 12px !important; padding-right: 12px !important; }
  .admin-topnav { gap: 5px !important; }
  .admin-topnav .topnav-trigger,
  .topbar-settings-button { padding-left: 8px !important; padding-right: 8px !important; font-size: 11px !important; }
}
</style>


<style id="miaradi-dropdown-unified-style-v1">
/* Tous les sous-menus de la navbar partagent le même style MIARADI */
html body .workspace > .topbar .topnav-group {
  position: relative !important;
}
html body .workspace > .topbar .topnav-group .topnav-dropdown {
  display: none;
  position: absolute !important;
  top: calc(100% + 7px) !important;
  left: 0 !important;
  z-index: 1300 !important;
  width: max-content !important;
  min-width: 265px !important;
  max-width: min(340px, calc(100vw - 24px)) !important;
  padding: 7px !important;
  overflow: auto !important;
  background: #fff !important;
  border: 1px solid #eee6e1 !important;
  border-radius: 12px !important;
  box-shadow: 0 14px 34px rgba(40, 30, 25, .14) !important;
}
html body .workspace > .topbar .topnav-group.is-open > .topnav-dropdown {
  display: block !important;
}
html body .workspace > .topbar .topnav-dropdown .side-nav {
  display: flex !important;
  flex-direction: column !important;
  align-items: stretch !important;
  gap: 3px !important;
  width: 100% !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow: visible !important;
  background: transparent !important;
}
html body .workspace > .topbar .topnav-dropdown .side-nav > a,
html body .workspace > .topbar .topnav-dropdown .side-nav > button {
  display: flex !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 11px !important;
  width: 100% !important;
  min-width: 0 !important;
  min-height: 42px !important;
  height: auto !important;
  max-height: none !important;
  margin: 0 !important;
  padding: 10px 12px !important;
  border: 1px solid transparent !important;
  border-radius: 8px !important;
  background: #fff !important;
  color: #302c2a !important;
  box-shadow: none !important;
  font: inherit !important;
  font-size: 12px !important;
  font-weight: 550 !important;
  line-height: 1.45 !important;
  text-align: left !important;
  text-decoration: none !important;
  white-space: normal !important;
  cursor: pointer !important;
  transform: none !important;
}
html body .workspace > .topbar .topnav-dropdown .side-nav > a:hover,
html body .workspace > .topbar .topnav-dropdown .side-nav > button:hover,
html body .workspace > .topbar .topnav-dropdown .side-nav > a:focus-visible,
html body .workspace > .topbar .topnav-dropdown .side-nav > button:focus-visible,
html body .workspace > .topbar .topnav-dropdown .side-nav > .active {
  background: #f8eeeb !important;
  border-color: #f3e1dc !important;
  color: #922d20 !important;
  box-shadow: none !important;
}
html body .workspace > .topbar .topnav-dropdown .side-nav .nav-icon {
  display: inline-grid !important;
  place-items: center !important;
  flex: 0 0 18px !important;
  width: 18px !important;
  min-width: 18px !important;
  margin: 0 !important;
  color: inherit !important;
  font-size: 14px !important;
  line-height: 1 !important;
}
@media (max-width: 850px) {
  html body .workspace > .topbar .topnav-group .topnav-dropdown {
    position: fixed !important;
    top: auto !important;
    left: 12px !important;
    right: 12px !important;
    width: auto !important;
    min-width: 0 !important;
    max-width: none !important;
    max-height: 65vh !important;
    overflow: auto !important;
  }
}
</style>


<style id="miaradi-navbar-neutral-menu-v1">
/* Navbar : retirer les couleurs accentuées des boutons de menu et sous-menus. */
html body .workspace > .topbar .topnav-trigger,
html body .workspace > .topbar .topbar-settings-button {
  background: #fff !important;
  border-color: #e6e3df !important;
  color: #34312f !important;
  box-shadow: none !important;
}
html body .workspace > .topbar .topnav-trigger:hover,
html body .workspace > .topbar .topnav-trigger:focus-visible,
html body .workspace > .topbar .topnav-group.is-open > .topnav-trigger,
html body .workspace > .topbar .topnav-trigger[aria-expanded="true"],
html body .workspace > .topbar .topbar-settings-button:hover {
  background: #f5f4f2 !important;
  border-color: #dcd8d3 !important;
  color: #34312f !important;
}
html body .workspace > .topbar .topnav-dropdown {
  background: #fff !important;
  border-color: #e6e3df !important;
}
html body .workspace > .topbar .admin-topnav .side-nav a,
html body .workspace > .topbar .admin-topnav .side-nav button {
  background: transparent !important;
  color: #34312f !important;
}
html body .workspace > .topbar .admin-topnav .side-nav a:hover,
html body .workspace > .topbar .admin-topnav .side-nav button:hover,
html body .workspace > .topbar .admin-topnav .side-nav .active {
  background: #f5f4f2 !important;
  color: #34312f !important;
}
html body .workspace > .topbar .topbar-settings-button span:first-child {
  color: inherit !important;
}
</style>


<style id="miaradi-navbar-borderless-icons-v2">
/* Navbar épurée : aucune bordure autour des boutons ou des sous-menus, avec icônes. */
html body .workspace > .topbar .topnav-trigger,
html body .workspace > .topbar .topbar-settings-button {
  border: 0 !important;
  outline-offset: 3px;
  box-shadow: none !important;
  background: transparent !important;
  color: #34312f !important;
}
html body .workspace > .topbar .topnav-trigger::before {
  display: inline-grid;
  place-items: center;
  width: 18px;
  flex: 0 0 18px;
  font-size: 16px;
  line-height: 1;
  color: #6f6b66;
}
html body .workspace > .topbar .topnav-group[data-topnav-group="0"] > .topnav-trigger::before { content: "▦"; }
html body .workspace > .topbar .topnav-group[data-topnav-group="1"] > .topnav-trigger::before { content: "✉"; }
html body .workspace > .topbar .topnav-group[data-topnav-group="2"] > .topnav-trigger::before { content: "⌂"; }
html body .workspace > .topbar .topnav-group[data-topnav-group="3"] > .topnav-trigger::before { content: "♙"; }
html body .workspace > .topbar .topnav-trigger:hover,
html body .workspace > .topbar .topnav-trigger:focus-visible,
html body .workspace > .topbar .topnav-group.is-open > .topnav-trigger,
html body .workspace > .topbar .topnav-trigger[aria-expanded="true"],
html body .workspace > .topbar .topbar-settings-button:hover {
  border: 0 !important;
  background: #f5f4f2 !important;
  color: #34312f !important;
}
html body .workspace > .topbar .topnav-dropdown {
  border: 0 !important;
  box-shadow: 0 12px 32px rgba(25,20,35,.12) !important;
}
html body .workspace > .topbar .topbar-settings-button span:first-child {
  color: #6f6b66 !important;
}
</style>


<style id="miaradi-navbar-centered-hover-v3">
/* Navigation centrée, sans chevrons, avec ouverture automatique au survol. */
html body .workspace > .topbar {
  justify-content: space-between !important;
  gap: 14px !important;
}
html body .workspace > .topbar > .admin-topnav {
  flex: 1 1 auto !important;
  width: auto !important;
  min-width: 0 !important;
  justify-content: center !important;
  overflow: visible !important;
}
html body .workspace > .topbar > .topbar-actions {
  margin-left: auto !important;
}
html body .workspace > .topbar .topnav-chevron {
  display: none !important;
}
html body .workspace > .topbar .topnav-trigger {
  gap: 7px !important;
}
html body .workspace > .topbar .topnav-group:hover > .topnav-dropdown,
html body .workspace > .topbar .topnav-group:focus-within > .topnav-dropdown,
html body .workspace > .topbar .topnav-group.is-open > .topnav-dropdown {
  display: block !important;
}
html body .workspace > .topbar .topnav-dropdown {
  top: calc(100% + 2px) !important;
}
@media (max-width: 1100px) {
  html body .workspace > .topbar > .admin-topnav {
    flex: 1 1 auto !important;
    width: auto !important;
    min-width: 0 !important;
    justify-content: center !important;
    overflow: visible !important;
  }
}
@media (max-width: 850px) {
  html body .workspace > .topbar {
    flex-wrap: wrap !important;
  }
  html body .workspace > .topbar > .admin-topnav {
    order: 3 !important;
    flex: 1 0 100% !important;
    width: 100% !important;
    justify-content: center !important;
    overflow-x: auto !important;
  }
  html body .workspace > .topbar .topnav-dropdown {
    position: absolute !important;
    top: calc(100% + 2px) !important;
    left: 0 !important;
    right: auto !important;
    width: max-content !important;
    min-width: 230px !important;
    max-width: min(320px, calc(100vw - 24px)) !important;
    max-height: 65vh !important;
    overflow: auto !important;
  }
}
</style>


<style id="miaradi-navbar-final-layout-fix">
  html body .app-shell>.workspace>.topbar{
    position:sticky!important;top:0!important;z-index:9000!important;
    display:grid!important;grid-template-columns:minmax(145px,1fr) auto minmax(190px,1fr)!important;
    align-items:center!important;justify-content:initial!important;gap:12px!important;
    width:100%!important;min-width:0!important;max-width:100%!important;
    height:auto!important;min-height:64px!important;padding:10px clamp(12px,2vw,28px)!important;
    box-sizing:border-box!important;overflow:visible!important;
  }
  html body .app-shell>.workspace>.topbar>.topbar-left{grid-column:1;grid-row:1;min-width:0!important;height:40px!important}
  html body .app-shell>.workspace>.topbar>.admin-topnav{
    grid-column:2;grid-row:1;display:flex!important;flex:0 1 auto!important;
    flex-direction:row!important;flex-wrap:nowrap!important;align-items:center!important;
    justify-content:center!important;gap:clamp(2px,.45vw,8px)!important;
    width:max-content!important;min-width:0!important;max-width:100%!important;height:44px!important;
    margin:0 auto!important;overflow:visible!important;
  }
  html body .app-shell>.workspace>.topbar>.topbar-actions{grid-column:3;grid-row:1;justify-self:end;min-width:0!important;height:44px!important;margin:0!important}
  html body .app-shell>.workspace>.topbar .topnav-group{height:44px!important;min-width:0!important}
  html body .app-shell>.workspace>.topbar .topnav-trigger,
  html body .app-shell>.workspace>.topbar .topbar-settings-button{
    display:inline-flex!important;align-items:center!important;justify-content:center!important;
    height:44px!important;min-height:44px!important;padding:0 10px!important;margin:0!important;
    border:0!important;border-radius:9px!important;background:transparent!important;
    color:#34312f!important;box-shadow:none!important;font-size:12px!important;
    line-height:1!important;white-space:nowrap!important;
  }
  html body .app-shell>.workspace>.topbar .topnav-trigger:hover,
  html body .app-shell>.workspace>.topbar .topnav-trigger:focus-visible,
  html body .app-shell>.workspace>.topbar .topnav-group:hover>.topnav-trigger,
  html body .app-shell>.workspace>.topbar .topnav-group:focus-within>.topnav-trigger,
  html body .app-shell>.workspace>.topbar .topnav-group.is-open>.topnav-trigger,
  html body .app-shell>.workspace>.topbar .topbar-settings-button:hover{
    background:#f7f3f0!important;color:#922d20!important;
  }
  html body .app-shell>.workspace>.topbar .topnav-dropdown{z-index:10001!important;top:calc(100% + 1px)!important}
  @media(max-width:1100px) and (min-width:851px){
    html body .app-shell>.workspace>.topbar{grid-template-columns:minmax(0,1fr) auto!important;gap:8px!important}
    html body .app-shell>.workspace>.topbar>.topbar-left{grid-column:1;grid-row:1}
    html body .app-shell>.workspace>.topbar>.admin-topnav{grid-column:1/-1;grid-row:2;justify-self:center;width:100%!important;overflow-x:auto!important;justify-content:center!important}
    html body .app-shell>.workspace>.topbar>.topbar-actions{grid-column:2;grid-row:1}
  }
  @media(max-width:850px){
    html body .app-shell>.workspace>.topbar{display:flex!important;flex-wrap:wrap!important;gap:5px!important;min-height:0!important}
    html body .app-shell>.workspace>.topbar>.topbar-left{flex:1 1 auto!important}
    html body .app-shell>.workspace>.topbar>.topbar-actions{margin-left:auto!important}
    html body .app-shell>.workspace>.topbar>.admin-topnav{order:3!important;flex:1 0 100%!important;width:100%!important;max-width:100%!important;justify-content:flex-start!important;overflow-x:auto!important;overflow-y:visible!important}
  }
</style>

<style id="miaradi-dashboard-navbar-adapter">.miaradi-admin-navbar{position:sticky!important;top:0!important}.miaradi-admin-navbar+.app-shell{min-height:calc(100vh - 68px)}.miaradi-admin-navbar~.app-shell>.sidebar{display:none!important}.miaradi-admin-navbar~.app-shell{grid-template-columns:minmax(0,1fr)!important}.miaradi-admin-navbar~.app-shell .topbar{display:none!important}.miaradi-admin-navbar~.app-shell .content{max-width:1680px!important;padding:26px clamp(13px,2.3vw,36px) 52px!important}@media(max-width:760px){.miaradi-admin-navbar~.app-shell{grid-template-columns:minmax(0,1fr)!important}.miaradi-admin-navbar~.app-shell .content{padding:18px 12px 40px!important}}</style>
<style id="miaradi-dashboard-single-navbar">
/* Une seule navigation visible sur le tableau de bord : celle de _navbar.php */
/* Hide the dashboard legacy navigation row; keep the shared navbar above .app-shell. */
html body .app-shell .workspace .topbar,
html body .app-shell .topbar,
html body .workspace .topbar {
  display: none !important;
}
html body .miaradi-admin-navbar .miaradi-admin-menu-trigger,
html body .miaradi-admin-navbar .miaradi-admin-menu-link,
html body .miaradi-admin-navbar .miaradi-admin-nav-right a {
  background: transparent !important;
  border: 0 !important;
  box-shadow: none !important;
}
html body .miaradi-admin-navbar .miaradi-admin-menu-trigger:hover,
html body .miaradi-admin-navbar .miaradi-admin-menu-trigger:focus-visible,
html body .miaradi-admin-navbar .miaradi-admin-menu-item:hover > .miaradi-admin-menu-trigger,
html body .miaradi-admin-navbar .miaradi-admin-menu-item:focus-within > .miaradi-admin-menu-trigger,
html body .miaradi-admin-navbar .miaradi-admin-menu-item.is-active > .miaradi-admin-menu-trigger,
html body .miaradi-admin-navbar .miaradi-admin-menu-link:hover,
html body .miaradi-admin-navbar .miaradi-admin-nav-right a:hover {
  background: transparent !important;
  color: var(--miaradi-nav-accent) !important;
}
</style>
<style id="miaradi-quote-inbox-neutral-cards">
/* Neutraliser le fond terracotta des cartes de demandes dans la boîte de réception. */
html body .app-shell #quotes-panel .quote-list .quote-list-item {
  background: #ffffff !important;
  color: #302c3a !important;
  border: 1px solid #eeecf3 !important;
  box-shadow: none !important;
}
html body .app-shell #quotes-panel .quote-list .quote-list-item:hover {
  background: #faf9fe !important;
  border-color: #e5e0f2 !important;
}
html body .app-shell #quotes-panel .quote-list .quote-list-item.active {
  background: #f1eeff !important;
  border-color: #dcd5fb !important;
}
html body .app-shell #quotes-panel .quote-list .quote-list-item .quote-list-top strong {
  color: #302c3a !important;
}
html body .app-shell #quotes-panel .quote-list .quote-list-item .quote-list-circuit {
  color: #635d70 !important;
}
</style>

</head>
<body>
<?php require_once __DIR__ . '/_navbar.php'; ?>
<div class="app-shell">
  <aside class="sidebar legacy-sidebar" id="admin-sidebar" hidden aria-hidden="true"></aside>
  <div class="workspace"><header class="topbar"><div class="topbar-left"><span class="crumb"><strong id="breadcrumb-current">Tableau de bord</strong></span></div><nav class="admin-topnav" aria-label="Navigation administration"><div class="topnav-group" data-topnav-group="0"><button type="button" class="topnav-trigger" aria-expanded="false"><span>Catalogue & médias</span><span class="topnav-chevron" aria-hidden="true">⌄</span></button><div class="topnav-dropdown">
      <nav class="side-nav">
        <button class="active" data-tab="circuits"><span class="nav-icon">▦</span> Catalogue des circuits</button>
        <a href="circuit-pages.php"><span class="nav-icon">▤</span> Pages détaillées des circuits</a>
        <a href="gallery.php"><span class="nav-icon">▧</span> Galerie médias</a>
        <a href="about-background.php"><span class="nav-icon">▧</span> Fond de la page À propos</a>
      </nav>
    </div></div>
<div class="topnav-group" data-topnav-group="1"><button type="button" class="topnav-trigger" aria-expanded="false"><span>Demandes clients</span><span class="topnav-chevron" aria-hidden="true">⌄</span></button><div class="topnav-dropdown">
      <nav class="side-nav">
        <button data-tab="quotes"><span class="nav-icon">✉</span> Demandes de devis</button>
      </nav>
    </div></div>
<div class="topnav-group" data-topnav-group="2"><button type="button" class="topnav-trigger" aria-expanded="false"><span>Pages du site à modifier</span><span class="topnav-chevron" aria-hidden="true">⌄</span></button><div class="topnav-dropdown">
      <nav class="side-nav">
        <a href="content.php"><span class="nav-icon">⌂</span> Page d’accueil</a>
        <a href="about-content.php"><span class="nav-icon">✎</span> Page À propos</a>
        <a href="engagement-pages.php"><span class="nav-icon">♡</span> Pages des engagements</a>
        <a href="footer-partners.php"><span class="nav-icon">♧</span> Partenaires du pied de page</a>
        <a href="privacy-policy.php"><span class="nav-icon">▤</span> Politique de confidentialité</a>
      </nav>
    </div></div>
<div class="topnav-group" data-topnav-group="3"><button type="button" class="topnav-trigger" aria-expanded="false"><span>Administration</span><span class="topnav-chevron" aria-hidden="true">⌄</span></button><div class="topnav-dropdown">
      <nav class="side-nav">
        
        <a href="users.php"><span class="nav-icon">♙</span> Utilisateurs et rôles</a>
        <button type="button" data-tab="account"><span class="nav-icon">♙</span> Mon compte</button>
      </nav>
    </div></div></nav><div class="topbar-actions"><button type="button" id="site-management-shortcut" class="topbar-settings-button" title="Ouvrir les paramètres du catalogue"><span aria-hidden="true">⚙</span><span>Paramètres du catalogue</span></button></div></header><div class="content"><div class="page-heading"><div><div class="eyebrow">Vue d’ensemble</div><h1>Tableau de bord</h1><p class="muted">Suivez le catalogue et les demandes de voyage MIARADI.</p></div></div>
  <section id="admin-startup-status" role="status" style="margin:28px 30px;padding:18px 20px;background:#fff;border:1px solid var(--line);border-radius:7px;color:var(--muted)">
  <strong style="display:block;color:var(--ink);margin-bottom:5px">Ouverture de l’espace administrateur…</strong>
  <span id="admin-startup-message">Vérification de la session sécurisée et connexion à l’API.</span>
  <button id="admin-startup-retry" class="button secondary" type="button" style="display:none;margin-top:12px">Réessayer</button>
</section>
<main id="dashboard" class="hidden">
    <section class="kpi-grid" aria-label="Indicateurs des demandes de devis"><article class="kpi"><span class="kpi-mark">✉</span><div class="kpi-label">Demandes de devis</div><div class="kpi-value" id="kpi-quotes">—</div><div class="kpi-note">Total des demandes actives de la boîte de réception</div></article><article class="kpi"><span class="kpi-mark">◷</span><div class="kpi-label">À traiter</div><div class="kpi-value" id="kpi-pending">—</div><div class="kpi-note">Nouvelles et en cours de traitement</div></article><article class="kpi"><span class="kpi-mark">✓</span><div class="kpi-label">Clients contactés</div><div class="kpi-value" id="kpi-replied">—</div><div class="kpi-note">Demandes avec réponse envoyée</div></article></section>
    
    <section class="panel hidden" id="account-panel"><div class="eyebrow">Espace sécurisé</div><h2>Administration du compte</h2><p class="muted">Consultez l’état de votre session et gérez votre accès à l’espace d’administration MIARADI-TRAVEL.</p><div class="account-card"><div class="account-card-icon" aria-hidden="true">♙</div><div class="account-card-copy"><h3>Session administrateur</h3><p class="muted">Votre session est actuellement authentifiée. Déconnectez-vous lorsque vous avez terminé vos opérations.</p></div><button class="button" type="button" id="account-logout"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg> Déconnexion</button></div></section>
    <p class="notice" id="notice" role="status"></p>
    <section class="panel circuits-workspace" id="circuits-panel">
      <div class="catalogue-heading">
        <div><div class="eyebrow">Vos destinations</div><h2>Catalogue des circuits</h2><p class="muted">Organisez vos voyages, leurs visuels et leur visibilité sur le site MIARADI.</p></div>
        <div class="actions"><button class="button" id="new-circuit" type="button"><span aria-hidden="true">＋</span> Ajouter un circuit</button></div>
      </div>
      <div class="catalogue-toolbar">
        <label class="catalogue-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><input id="circuit-search" type="search" placeholder="Rechercher un circuit, une région…" aria-label="Rechercher un circuit"></label>
        <label class="catalogue-filter"><span>Visibilité</span><select id="circuit-filter"><option value="all">Tous les circuits</option><option value="published">Publiés</option><option value="draft">Brouillons</option></select></label>
        <span class="catalogue-count" id="catalogue-count">Chargement des circuits…</span>
      </div>
      <div class="circuit-grid" id="circuits-list" aria-live="polite"></div>
    </section>
    <section class="panel hidden filter-options-panel" id="filter-options-panel">
        <div class="catalogue-heading"><div><div class="eyebrow">Configuration du catalogue</div><h2>Paramètres du catalogue</h2><p>Gérez les régions, les thématiques et les durées disponibles pour classer les circuits et filtrer les résultats sur le site public.</p></div><button class="button secondary" id="close-filter-options" type="button">Fermer</button></div>
        <form id="filter-option-form">
          <div class="row">
            <label class="field">Type de paramètre<select name="option_type" id="filter-option-type" required><option value="region">Région</option><option value="theme">Thématique</option><option value="duration">Durée</option></select></label>
            <label class="field">Libellé affiché au public<input name="option_label" id="filter-option-label" maxlength="120" required placeholder="Ex. Ouest, Nature, 3–5 jours"></label>
          </div>
          <div class="row">
            <label class="field">Identifiant utilisé par le filtre<input name="option_value" id="filter-option-value" maxlength="100" required placeholder="Ex. west, nature, 3-5"><span class="hint">Utilisez une valeur courte et stable. Pour une durée, indiquez un nombre ou une plage de jours, par exemple 3-5.</span></label>
            <label class="field">Ordre d’affichage<input name="sort_order" type="number" value="0" required></label>
          </div>
          <div class="actions"><button class="button" id="save-filter-option" type="submit">＋ Ajouter cette option</button><button class="button secondary" id="reload-filter-options" type="button">Actualiser la liste</button></div>
          <p class="notice" id="filter-option-notice" role="status"></p>
        </form>
        <div class="table-wrap"><table><thead><tr><th>Catégorie</th><th>Libellé public</th><th>Valeur</th><th>Ordre</th><th>Action</th></tr></thead><tbody id="filter-options-list"><tr><td colspan="5">Chargement des options…</td></tr></tbody></table></div>
    </section>
    <section class="panel hidden" id="quotes-panel">
      <div class="actions" style="justify-content:space-between;align-items:center">
        <div><div class="eyebrow">Service clientèle</div><h2>Boîte de réception</h2><p class="muted">Sélectionnez une demande pour consulter le voyage, répondre au client et suivre son statut.</p></div>
        <button class="button secondary" id="refresh-quotes" type="button">↻ Actualiser</button>
      </div>
      <div class="crm-layout">
        <div class="crm-list-panel">
          <div class="crm-list-heading"><div><strong>Boîte de réception</strong><p class="muted">Suivez les projets de voyage de vos clients.</p></div><span id="crm-quote-count" class="hint">Chargement…</span></div>
          <label class="quote-search"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg><input id="quote-search" type="search" placeholder="Rechercher un client, un circuit…" aria-label="Rechercher une demande de devis"></label>
          <div class="quote-filter-tabs" role="group" aria-label="Filtrer les demandes">
            <button type="button" class="active" data-quote-filter="all">Toutes <span id="quote-count-all">0</span></button>
            <button type="button" data-quote-filter="new">Nouvelles <span id="quote-count-new">0</span></button>
            <button type="button" data-quote-filter="in_progress">En cours <span id="quote-count-progress">0</span></button>
            <button type="button" data-quote-filter="replied">Répondues <span id="quote-count-replied">0</span></button>
          </div>
          <div class="quote-bulk-toolbar" role="toolbar" aria-label="Actions sur les demandes sélectionnées">
            <label class="quote-select-all" title="Tout sélectionner"><input type="checkbox" id="quote-select-all" aria-label="Sélectionner toutes les demandes visibles"><span id="quote-selected-count">0</span></label>
            <button type="button" class="quote-toolbar-button" id="quote-bulk-trash" aria-label="Ouvrir la corbeille des demandes" title="Ouvrir la corbeille">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m-11 0 1 14h12l1-14M10 10v6m4-6v6"/></svg><span>Corbeille</span>
            </button>
            <button type="button" class="quote-toolbar-button quote-delete-selected" id="quote-delete-selected" aria-label="Supprimer les demandes sélectionnées" title="Placer les demandes sélectionnées dans la corbeille" disabled>
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13M10 11v5m4-5v5"/></svg><span>Suppression</span>
            </button>
          </div>
          <div class="quote-list" id="quotes-list" aria-live="polite"></div>
        </div>
        <section class="panel quote-conversation hidden" id="quote-detail-panel" aria-labelledby="quote-detail-title"><div class="actions" style="justify-content:space-between;align-items:center"><h2 id="quote-detail-title">Détail de la demande</h2><button class="button secondary" id="close-quote-detail" type="button">Fermer</button></div><div id="quote-detail-content"></div><form id="quote-reply-form" style="margin-top:20px;border-top:1px solid var(--line);padding-top:18px"><h3>Répondre au client</h3><label class="field">Objet de l’e-mail<input id="quote-reply-subject" name="subject" required maxlength="200" value="Votre demande de voyage — MIARADI-TRAVEL"></label><label class="field">Message<textarea id="quote-reply-message" name="message" required maxlength="10000" rows="8" placeholder="Rédigez votre réponse au client…"></textarea></label><div class="actions"><button class="button" id="quote-send-reply" type="submit">Envoyer la réponse</button><span class="hint">Le statut et la date ne changent que si le serveur de messagerie accepte l’envoi.</span></div><p class="notice" id="quote-reply-status" role="status"></p></form><div class="actions" style="margin-top:18px"><button class="button secondary" id="quote-detail-close-status" type="button">Clôturer la demande</button></div></section>
      </div>
    </section>
    <div class="quote-trash-modal" id="quote-trash-modal" hidden>
      <section class="quote-trash-dialog" role="dialog" aria-modal="true" aria-labelledby="quote-trash-title">
        <header class="quote-trash-dialog-head"><div><h2 id="quote-trash-title">Corbeille des demandes</h2><p>Toutes les demandes de devis déplacées ici restent récupérables. Vous pouvez les restaurer dans la boîte de réception.</p></div><button type="button" class="button secondary" id="quote-trash-close" aria-label="Fermer la corbeille">Fermer</button></header>
        <div class="quote-trash-dialog-body">
          <div class="quote-trash-tools" id="quote-trash-tools"><label class="quote-trash-search"><span aria-hidden="true">⌕</span><input id="quote-trash-search" type="search" placeholder="Rechercher un client ou un circuit…" aria-label="Rechercher dans la corbeille"></label><span class="hint" id="quote-trash-count">Chargement…</span></div>
          <div class="table-wrap quote-trash-table-wrap" id="quote-trash-table-wrap" style="margin-top:0"><table class="quote-trash-table"><thead><tr><th>Client</th><th>Voyage / Demande</th><th>Date de suppression</th><th>Action</th></tr></thead><tbody id="quote-trash-list"><tr><td colspan="4">Chargement de la corbeille…</td></tr></tbody></table></div>
          <div class="quote-trash-empty-state" id="quote-trash-empty-state" hidden>La corbeille est vide.</div>
          <p class="notice" id="quote-trash-notice" role="status"></p>
        </div>
        <footer class="quote-trash-dialog-foot"><span class="hint">Les demandes restent conservées jusqu’à leur restauration.</span><div class="quote-trash-foot-actions"><button type="button" class="button quote-trash-empty-button" id="quote-trash-empty" disabled>Vider la corbeille</button></div></footer>
      </section>
    </div>
    <section class="panel hidden" id="editor-panel"><div class="editor-heading"><h2 id="editor-title">Modifier un circuit</h2><button type="button" class="button secondary" id="manage-circuit-program" disabled>Gérer le programme</button></div><form id="circuit-form">
      <input type="hidden" name="id">
      <div class="row"><label class="field">Slug (URL)<input name="slug" required maxlength="180" pattern="[a-z0-9]+(-[a-z0-9]+)*"></label><label class="field">Ordre d'affichage<input name="sort_order" type="number" value="0" required></label></div>
      <div class="row"><label class="field">Titre français<input name="title_fr" maxlength="200"></label><label class="field">Titre anglais<input name="title_en" maxlength="200"></label></div>
      <div class="row"><label class="field">Résumé français<textarea name="summary_fr" maxlength="10000"></textarea></label><label class="field">Résumé anglais<textarea name="summary_en" maxlength="10000"></textarea></label></div>
      <div class="row"><label class="field">Région<select name="region" id="circuit-region"><option value="">Choisir une région</option></select><span class="hint">Options gérées dans les paramètres du catalogue.</span></label><label class="field">Thématique<select name="theme" id="circuit-theme"><option value="">Choisir une thématique</option></select><span class="hint">Options gérées dans les paramètres du catalogue.</span></label></div>
      <div class="row"><div class="field"><label for="circuit-duration">Durée du circuit</label><select name="duration_option" id="circuit-duration"><option value="">Choisir une durée</option></select><span class="hint">Les durées sont gérées dans les paramètres du catalogue. « Sur mesure » permet de ne pas définir de plage fixe.</span></div><label class="field">Nombre de nuits<input name="duration_nights" type="number" min="0" max="363" step="1" placeholder="Ex. : 4"></label></div>
      <div class="field"><label for="cover-file">Photo de couverture du circuit</label><div class="cover-tools"><div><div class="cover-actions"><label class="upload-button" for="cover-file">＋ Ajouter une photo de couverture</label><input id="cover-file" type="file" accept="image/jpeg,image/png,image/webp" hidden><span class="hint">JPG, PNG ou WebP · 10 Mo maximum</span></div><p class="hint" id="cover-status" role="status">Sélectionnez une photo pour remplacer la couverture actuelle.</p><label class="field">Chemin de l'image (avancé)<input name="image_path" maxlength="500" placeholder="assets/images/circuits/nom.jpg"></label></div><div class="cover-preview-wrap"><img id="cover-preview" class="cover-preview" alt="Aperçu de la couverture du circuit" hidden><span id="cover-empty" class="hint">Aucun aperçu disponible</span></div></div></div>
      <label class="field"><span><input name="is_published" type="checkbox"> Publier ce circuit</span></label>
      <div class="actions"><button class="button" type="submit">Enregistrer</button><button class="button secondary" type="button" id="cancel-editor">Annuler</button></div>
    </form></section>
  </main>
  </div></div>
</div>
<script>
(() => {
  const $ = (s) => document.querySelector(s);
  let csrf = '';
  let circuits = [];
  let circuitFilterOptions = {region:[], theme:[], duration:[]};
  let circuitOptionsPromise = null;
  let circuitOptionsLoaded = false;
  let selectedCover = null;
  let coverPreviewUrl = null;
  const coverFile = () => $('#cover-file');
  function siteRoot() { const marker = '/backend/public/admin/'; const path = location.pathname; const index = path.indexOf(marker); return index >= 0 ? path.slice(0, index) : ''; }
  function showCoverPreview(path) { const img = $('#cover-preview'); if (coverPreviewUrl) { URL.revokeObjectURL(coverPreviewUrl); coverPreviewUrl = null; } const src = path ? (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/') ? path : siteRoot() + '/' + path) : ''; if (!src) { img.hidden = true; img.removeAttribute('src'); $('#cover-empty').hidden = false; return; } img.src = src; img.hidden = false; $('#cover-empty').hidden = true; img.onerror = () => { img.hidden = true; $('#cover-empty').hidden = false; $('#cover-empty').textContent = 'Aperçu indisponible pour ce chemin.'; }; img.onload = () => { $('#cover-empty').hidden = true; }; }
  coverFile().addEventListener('change', () => { selectedCover = coverFile().files?.[0] || null; if (coverPreviewUrl) URL.revokeObjectURL(coverPreviewUrl); if (selectedCover) { if (selectedCover.size > 10 * 1024 * 1024) { selectedCover = null; coverFile().value = ''; $('#cover-status').textContent = 'Fichier trop volumineux : 10 Mo maximum.'; return; } coverPreviewUrl = URL.createObjectURL(selectedCover); $('#cover-preview').src = coverPreviewUrl; $('#cover-preview').hidden = false; $('#cover-empty').hidden = true; $('#cover-status').textContent = selectedCover.name + ' — prêt à être envoyé à l’enregistrement.'; } else { $('#cover-status').textContent = 'Aucune nouvelle photo sélectionnée.'; showCoverPreview($('#circuit-form').elements.image_path.value); } });
  const api = (path) => '../api/' + path;
  async function request(path, options = {}, retrying = false) {
    const headers = {'Accept':'application/json', ...(options.body && !(options.body instanceof FormData) ? {'Content-Type':'application/json'} : {}), ...(options.mutate ? {'X-CSRF-Token':csrf} : {})};
    const response = await fetch(api(path), {credentials:'same-origin', ...options, headers});
    const payload = await response.json().catch(() => ({}));

    // A PHP session can expire or be rotated while the admin tab stays open.
    // Re-check it once before showing an authentication error for a secondary API.
    if (response.status === 401 && !retrying && path !== 'admin/session.php') {
      const sessionResponse = await fetch(api('admin/session.php'), {
        method: 'GET',
        credentials: 'same-origin',
        headers: {'Accept':'application/json', 'Cache-Control':'no-store'}
      });
      const sessionPayload = await sessionResponse.json().catch(() => ({}));
      if (sessionResponse.ok && sessionPayload?.data?.authenticated) {
        csrf = sessionPayload.data.csrfToken || csrf;
        return request(path, options, true);
      }
      location.replace('login.php');
      throw new Error('Votre session administrateur a expiré. Veuillez vous reconnecter.');
    }

    if (!response.ok) throw new Error(payload.error?.message || 'Une erreur est survenue.');
    return payload;
  }
  function notice(text) { $('#notice').textContent = text || ''; }
  function esc(value) { return String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
  function showDashboard(session) {
    csrf = session.csrfToken || '';
    $('#admin-startup-status').classList.add('hidden');
    $('#dashboard').classList.remove('hidden');
    loadCircuits(); loadQuotes();
  }
  async function checkSession() {
    const status = $('#admin-startup-status');
    const message = $('#admin-startup-message');
    const retry = $('#admin-startup-retry');
    retry.style.display = 'none';
    message.textContent = 'Vérification de la session sécurisée et connexion à l’API…';
    try {
      const result = await request('admin/session.php');
      if (result?.data?.authenticated) {
        showDashboard(result.data);
        return;
      }
      location.replace('login.php');
    } catch (error) {
      status.classList.remove('hidden');
      message.textContent = 'Impossible de charger l’administration. Vérifiez que XAMPP (Apache/MySQL) fonctionne, que la migration de sécurité est appliquée et que l’API répond. Détail : ' + (error?.message || 'erreur inconnue');
      retry.style.display = 'inline-flex';
    }
  }
  $('#admin-startup-retry').addEventListener('click', checkSession);
  $('#account-logout').addEventListener('click', async () => {
    try { await request('admin/session.php', {method:'POST', mutate:true, body:JSON.stringify({action:'logout'})}); } catch (_) {}
    location.replace('login.php');
  });
  function circuitImagePath(path) {
    const value = String(path || '').trim();
    if (!value) return '';
    if (value.startsWith('http://') || value.startsWith('https://') || value.startsWith('//') || value.startsWith('data:') || value.startsWith('/')) return value;
    const relative = value.startsWith('./') ? value.slice(2) : value;
    return siteRoot() + '/' + relative;
  }
  function renderCircuits() {
    const search = ($('#circuit-search')?.value || '').trim().toLocaleLowerCase('fr');
    const filter = $('#circuit-filter')?.value || 'all';
    const filtered = circuits.filter(c => {
      const searchable = [c.title_fr,c.title_en,c.region,c.theme,c.slug,c.summary_fr].filter(Boolean).join(' ').toLocaleLowerCase('fr');
      return (!search || searchable.includes(search)) && (filter === 'all' || (filter === 'published' ? Boolean(c.is_published) : !Boolean(c.is_published)));
    });
    $('#catalogue-count').textContent = filtered.length + ' circuit' + (filtered.length > 1 ? 's' : '') + (filtered.length !== circuits.length ? ' affiché(s) sur ' + circuits.length : ' au catalogue');
    $('#circuits-list').innerHTML = filtered.map(c => {
      const image = circuitImagePath(c.image_path);
      const duration = c.duration_min && c.duration_max ? c.duration_min + '–' + c.duration_max + ' jours' : (c.duration_min ? 'Dès ' + c.duration_min + ' jours' : (c.duration_max ? 'Jusqu’à ' + c.duration_max + ' jours' : 'Durée sur devis'));
      const region = c.region ? '<span class="circuit-chip region">' + esc(c.region) + '</span>' : '';
      const theme = c.theme ? '<span class="circuit-chip">' + esc(c.theme) + '</span>' : '';
      const imageMarkup = image ? '<img src="' + esc(image) + '" alt="Photo du circuit ' + esc(c.title_fr) + '" loading="lazy" onerror="this.style.display=\'none\';this.nextElementSibling.hidden=false"><div class="circuit-cover-placeholder" hidden aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/></svg></div>' : '<div class="circuit-cover-placeholder" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9" r="1.5"/><path d="m21 15-5-5L5 20"/></svg></div>';
      return '<article class="circuit-card"><div class="circuit-cover">' + imageMarkup + '<span class="circuit-status ' + (c.is_published ? '' : 'draft') + '">' + (c.is_published ? 'Publié' : 'Brouillon') + '</span></div><div class="circuit-card-body"><div class="circuit-meta">' + region + theme + '</div><h3>' + esc(c.title_fr || 'Circuit sans titre') + '</h3><p class="circuit-summary">' + esc(c.summary_fr || 'Ajoutez une description pour présenter ce circuit aux voyageurs.') + '</p><div class="circuit-card-footer"><span class="circuit-duration"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>' + esc(duration) + '</span><div class="circuit-actions"><button class="button secondary" type="button" data-edit="' + Number(c.id) + '">Modifier</button><button class="button secondary circuit-delete" type="button" data-delete="' + Number(c.id) + '">Supprimer</button></div></div></div></article>';
    }).join('') || '<div class="circuit-empty"><strong>' + (circuits.length ? 'Aucun circuit trouvé' : 'Votre catalogue est prêt à commencer') + '</strong><span>' + (circuits.length ? 'Essayez un autre mot-clé ou modifiez le filtre de visibilité.' : 'Ajoutez votre premier circuit pour le présenter dans cet espace.') + '</span></div>';
    $('#circuits-list').querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () => editCircuit(Number(b.dataset.edit))));
    $('#circuits-list').querySelectorAll('[data-delete]').forEach(b => b.addEventListener('click', () => deleteCircuit(Number(b.dataset.delete))));
  }
  async function loadCircuits() {
    try {
      const result = await request('admin/circuits.php'); circuits = result.data;
      renderCircuits();
    } catch (error) { notice(error.message); }
  }
  $('#circuit-search').addEventListener('input', renderCircuits);
  $('#circuit-filter').addEventListener('change', renderCircuits);
  function fillCircuitSelect(name, options, selected, placeholder) {
    const select = document.querySelector('#circuit-' + name);
    const values = [...options];
    if (selected && !values.some(option => String(option.option_label) === String(selected))) {
      values.push({option_label:String(selected), option_value:String(selected), legacy:true});
    }
    select.replaceChildren(new Option(placeholder, ''));
    values.forEach(option => {
      const opt = new Option(option.option_label + (option.legacy ? ' (valeur actuelle)' : ''), option.option_label);
      opt.dataset.optionValue = option.option_value || option.option_label;
      select.add(opt);
    });
    select.value = selected == null ? '' : String(selected);
  }
  function durationValue(min, max) {
    if (min == null && max == null) return 'custom';
    if (min != null && max != null) return Number(min) + '-' + Number(max);
    return min != null ? String(min) : String(max);
  }
  function fillDurationSelect(selectedValue) {
    const select = $('#circuit-duration');
    const values = [...circuitFilterOptions.duration];
    if (selectedValue && !values.some(option => String(option.option_value) === String(selectedValue))) {
      values.push({option_label:selectedValue === 'custom' ? 'Sur mesure' : selectedValue.replace('-', '–') + ' jours', option_value:selectedValue, legacy:true});
    }
    select.replaceChildren(new Option('Choisir une durée', ''));
    values.forEach(option => {
      const opt = new Option(option.option_label + (option.legacy ? ' (valeur actuelle)' : ''), option.option_value);
      opt.dataset.legacy = option.legacy ? 'true' : 'false';
      select.add(opt);
    });
    select.value = selectedValue || '';
  }
  async function ensureCircuitFilterOptions() {
    if (circuitOptionsLoaded) return;
    if (!circuitOptionsPromise) {
      circuitOptionsPromise = request('admin/filter-options.php').then(result => {
        const active = (result.data || []).filter(option => option.is_active);
        circuitFilterOptions = {
          region: active.filter(option => option.option_type === 'region'),
          theme: active.filter(option => option.option_type === 'theme'),
          duration: active.filter(option => option.option_type === 'duration')
        };
        circuitOptionsLoaded = true;
      }).finally(() => { circuitOptionsPromise = null; });
    }
    await circuitOptionsPromise;
  }
  async function editCircuit(id = null) {
    const form = $('#circuit-form');
    try { await ensureCircuitFilterOptions(); }
    catch (error) { notice('Impossible de charger les paramètres du catalogue : ' + error.message); return; }
    form.reset(); selectedCover = null; coverFile().value = ''; $('#cover-status').textContent = 'Sélectionnez une photo pour remplacer la couverture actuelle.';
    const c = circuits.find(item => item.id === id);
    $('#editor-title').textContent = c ? 'Modifier un circuit' : 'Ajouter un circuit';
    for (const key of ['id','slug','title_fr','title_en','summary_fr','summary_en','image_path','sort_order']) form.elements[key].value = c?.[key] ?? (key === 'sort_order' ? 0 : '');
    form.elements.duration_nights.value = c?.duration_nights ?? '';
    fillCircuitSelect('region', circuitFilterOptions.region, c?.region ?? '', 'Choisir une région');
    fillCircuitSelect('theme', circuitFilterOptions.theme, c?.theme ?? '', 'Choisir une thématique');
    fillDurationSelect(durationValue(c?.duration_min ?? null, c?.duration_max ?? null));
    form.elements.is_published.checked = Boolean(c?.is_published); showCoverPreview(c?.image_path || '');
    $('#editor-panel').classList.remove('hidden'); $('#editor-panel').scrollIntoView({behavior:'smooth',block:'start'});
  }
  async function deleteCircuit(id) {
    if (!confirm('Supprimer ce circuit ? Les demandes associées resteront conservées.')) return;
    try { await request('admin/circuits.php?id='+id, {method:'DELETE', mutate:true}); notice('Circuit supprimé.'); await loadCircuits(); }
    catch (error) { notice(error.message); }
  }
  $('#new-circuit').addEventListener('click', () => editCircuit());
  $('#cancel-editor').addEventListener('click', () => $('#editor-panel').classList.add('hidden'));
  $('#circuit-form').addEventListener('submit', async (event) => {
    event.preventDefault(); const f = event.currentTarget;
    const value = (name) => f.elements[name].value.trim();
    const intOrNull = (name) => value(name) === '' ? null : Number(value(name));
    const id = value('id');
    const selectedDuration = value('duration_option');
    let durationMin = null, durationMax = null;
    if (selectedDuration && selectedDuration !== 'custom') {
      const match = selectedDuration.match(/^(\d{1,3})(?:-(\d{1,3}))?$/);
      if (!match) { notice('La durée sélectionnée est invalide.'); return; }
      durationMin = Number(match[1]); durationMax = match[2] ? Number(match[2]) : Number(match[1]);
    }
    const existing = id ? circuits.find(item => item.id === Number(id)) : null;
    const slug = value('slug') || existing?.slug || '';
    const titleFr = value('title_fr') || existing?.title_fr || '';
    const summaryFr = value('summary_fr') || existing?.summary_fr || '';
    if (!id && (!slug || !titleFr || !summaryFr)) { notice('Pour créer un circuit, renseignez le slug, le titre français et le résumé français.'); return; }
    const nightsValue = value('duration_nights');
    const durationNights = nightsValue === '' ? null : Number(nightsValue);
    if (durationNights !== null && (!Number.isInteger(durationNights) || durationNights < 0 || durationNights > 363)) { notice('Le nombre de nuits doit être compris entre 0 et 363.'); return; }
    const payload = {slug,title_fr:titleFr,title_en:value('title_en')||null,summary_fr:summaryFr,summary_en:value('summary_en')||null,region:value('region')||null,theme:value('theme')||null,duration_min:durationMin,duration_max:durationMax,duration_nights:durationNights,image_path:value('image_path')||null,is_published:f.elements.is_published.checked,sort_order:Number(value('sort_order')||0)};
    if (id) payload.id = Number(id);
    try {
      if (selectedCover) {
        $('#cover-status').textContent = 'Envoi de la photo…';
        const upload = new FormData(); upload.append('cover', selectedCover);
        const uploaded = await request('admin/circuit-cover.php', {method:'POST', mutate:true, body:upload});
        payload.image_path = uploaded.data.image_path;
        selectedCover = null; coverFile().value = ''; $('#cover-status').textContent = 'Photo envoyée. Enregistrement du circuit…';
      }
      await request('admin/circuits.php', {method:id?'PATCH':'POST', mutate:true, body:JSON.stringify(payload)});
      $('#editor-panel').classList.add('hidden');
      // Always reveal the saved item, including drafts that are hidden by the "Publiés" filter.
      $('#circuit-filter').value = 'all';
      $('#circuit-search').value = '';
      notice(payload.is_published
        ? 'Circuit publié et enregistré.'
        : 'Circuit enregistré en brouillon. Pour le rendre visible sur le site, modifiez-le et cochez « Publier ce circuit ».');
      await loadCircuits();
    } catch (error) { notice(error.message); }
  });
  const quoteStatusLabels = {new:'Nouvelle demande',in_progress:'En cours de traitement',replied:'Client contacté',closed:'Clôturée',spam:'Indésirable'};
  let quoteRequests = [];
  let selectedQuote = null;
  function quoteStatusBadge(status) {
    const label = quoteStatusLabels[status] || quoteStatusLabels.new;
    const tone = ({new:'status-new',in_progress:'status-progress',replied:'status-replied',closed:'status-closed',spam:'status-spam'})[status] || 'status-new';
    return '<span class="status '+tone+'">'+esc(label)+'</span>';
  }
  function formatQuoteDate(value) {
    if (!value) return 'Non renseignée';
    const parsed = new Date(String(value).replace(' ', 'T'));
    return Number.isNaN(parsed.getTime()) ? String(value) : parsed.toLocaleString('fr-FR');
  }
  async function saveQuoteStatus(id, status, reload) {
    await request('admin/quotes.php', {method:'PATCH', mutate:true, body:JSON.stringify({id:Number(id),status})});
    const quote = quoteRequests.find(item => Number(item.id) === Number(id));
    if (quote) quote.status = status;
    notice('Statut enregistré : ' + quoteStatusLabels[status] + '.');
    if (reload) await loadQuotes();
    if (selectedQuote && Number(selectedQuote.id) === Number(id)) renderQuoteDetail(selectedQuote);
  }
  function renderQuoteDetail(q) {
    selectedQuote = q;
    const fields = [
      ['Nom du client', q.full_name],
      ['Adresse e-mail', q.email],
      ['Téléphone / WhatsApp', q.phone || 'Non renseigné'],
      ['Circuit demandé', q.circuit_title_fr || q.circuit_title_en || 'Voyage sur mesure'],
      ['Date de départ souhaitée', q.desired_departure_date || 'À définir'],
      ['Date de retour souhaitée', q.desired_return_date || 'À définir'],
      ['Nombre de voyageurs', q.traveler_count ?? 'Non précisé'],
      ['Langue préférée', q.preferred_language === 'en' ? 'Anglais' : 'Français'],
      ['Date de réception', formatQuoteDate(q.created_at)],
      ['Date de réponse envoyée', formatQuoteDate(q.replied_at)],
      ['Consentement de confidentialité', q.privacy_consent_at ? 'Consentement enregistré' : 'Non indiqué'],
      ['Message du client', q.message || 'Aucun message fourni', true],
      ...(q.reply_message ? [['Dernière réponse envoyée', q.reply_message, true]] : [])
    ];
    const initials = quoteInitials(q.full_name);
    const thread = '<div class="quote-thread"><span class="quote-day-divider">'+esc(formatQuoteDate(q.created_at))+'</span><div class="quote-bubble-row"><span class="quote-avatar">'+esc(initials)+'</span><div class="quote-bubble-wrap"><div class="quote-bubble">'+esc(q.message || 'Aucun message fourni.')+'</div><div class="quote-bubble-meta">Demande initiale · '+esc(formatQuoteDate(q.created_at))+'</div></div></div>'+(q.reply_message ? '<div class="quote-bubble-row outgoing"><span class="quote-avatar">M</span><div class="quote-bubble-wrap"><div class="quote-bubble">'+esc(q.reply_message)+'</div><div class="quote-bubble-meta">MIARADI · '+esc(formatQuoteDate(q.replied_at || q.updated_at || q.created_at))+'</div></div></div>' : '<div class="quote-thread-empty">Aucune réponse envoyée. Vous pouvez répondre au client ci-dessous.</div>')+'</div>';
    const clientHeader = '<div class="quote-client-header"><span class="quote-avatar">'+esc(initials)+'</span><div><strong>'+esc(q.full_name || 'Client')+'</strong><a href="mailto:'+esc(q.email || '')+'">'+esc(q.email || 'E-mail non renseigné')+'</a>'+(q.phone ? '<a href="https://wa.me/'+esc(String(q.phone).replace(/\\D/g,''))+'" target="_blank" rel="noopener noreferrer">WhatsApp : '+esc(q.phone)+'</a>' : '')+'</div><div class="quote-client-meta">'+quoteStatusBadge(q.status)+'<br>'+esc(q.traveler_count ?? '—')+' voyageur(s)</div></div>';
    const detailGrid = '<div class="detail-grid">' + fields.filter(([label]) => !['Nom du client','Adresse e-mail','Téléphone / WhatsApp','Message du client','Dernière réponse envoyée'].includes(label)).map(([label,value,wide]) => '<div class="detail-item '+(wide?'detail-wide':'')+'"><strong>'+esc(label)+'</strong><p>'+esc(value)+'</p></div>').join('') + '<div class="detail-item"><strong>Statut actuel</strong><p>'+quoteStatusBadge(q.status)+'</p><p class="hint">Le statut évolue automatiquement selon le traitement de la demande.</p></div></div>';
    $('#quote-detail-content').innerHTML = clientHeader + thread + detailGrid;
    const subject = q.reply_subject || 'Votre demande de voyage — MIARADI-TRAVEL';
    const firstName = String(q.full_name || '').trim().split(/\s+/)[0] || 'Bonjour';
    const defaultBody = q.preferred_language === 'en'
      ? 'Thank you for contacting MIARADI-TRAVEL. We are reviewing your travel project and will get back to you with the next steps.'
      : 'Nous vous remercions d’avoir contacté MIARADI-TRAVEL. Nous étudions votre projet de voyage à Madagascar et reviendrons vers vous avec les prochaines étapes.';
    $('#quote-reply-subject').value = subject;
    $('#quote-reply-message').value = q.reply_message || defaultBody;
    $('#quote-reply-status').textContent = '';
    const closeButton = $('#quote-detail-close-status');
    closeButton.textContent = q.status === 'closed' ? 'Demande clôturée' : 'Clôturer la demande';
    closeButton.disabled = q.status === 'closed';
    closeButton.onclick = async () => {
      try { await saveQuoteStatus(q.id, 'closed', true); }
      catch (error) { notice(error.message); }
    };
    $('#quote-detail-panel').classList.remove('hidden');
    $('#quote-detail-panel').scrollIntoView({behavior:'smooth',block:'start'});
  }
  $('#quote-reply-form').addEventListener('submit', async event => {
    event.preventDefault();
    if (!selectedQuote) return;
    const button = $('#quote-send-reply');
    const status = $('#quote-reply-status');
    const subject = $('#quote-reply-subject').value.trim();
    const message = $('#quote-reply-message').value.trim();
    if (!subject || !message) { status.textContent = 'Renseignez l’objet et le message.'; return; }
    button.disabled = true;
    status.textContent = 'Envoi en cours…';
    try {
      const result = await request('admin/quote-reply.php', {
        method: 'POST',
        mutate: true,
        body: JSON.stringify({id: Number(selectedQuote.id), subject, message})
      });
      selectedQuote.reply_subject = subject;
      selectedQuote.reply_message = message;
      selectedQuote.replied_at = result.data.replied_at;
      selectedQuote.status = 'replied';
      status.textContent = result.message || 'Réponse acceptée par le serveur de messagerie.';
      notice('Réponse envoyée au transport de messagerie. Statut mis à jour : Client contacté.');
      await loadQuotes();
      const refreshed = quoteRequests.find(item => Number(item.id) === Number(selectedQuote.id)) || selectedQuote;
      renderQuoteDetail(refreshed);
    } catch (error) {
      status.textContent = error.message;
      notice(error.message);
    } finally {
      button.disabled = false;
    }
  });
  async function loadQuotes() {
    try {
      const result = await request('admin/quotes.php');
      quoteRequests = result.data || [];
      $('#kpi-quotes').textContent = quoteRequests.length;
      $('#kpi-pending').textContent = quoteRequests.filter(q => ['new','in_progress'].includes(q.status)).length;
      $('#kpi-replied').textContent = quoteRequests.filter(q => q.status === 'replied').length;
      $('#crm-quote-count').textContent = quoteRequests.length + (quoteRequests.length === 1 ? ' demande' : ' demandes');
      $('#quote-count-all').textContent = quoteRequests.length;
      $('#quote-count-new').textContent = quoteRequests.filter(q => q.status === 'new').length;
      $('#quote-count-progress').textContent = quoteRequests.filter(q => q.status === 'in_progress').length;
      $('#quote-count-replied').textContent = quoteRequests.filter(q => q.status === 'replied').length;
      renderQuoteList();
    } catch (error) { notice(error.message); }
  }
  let activeQuoteFilter = 'all';
  const selectedQuoteIds = new Set();
  function quoteInitials(name) {
    return String(name || '?').trim().split(/\\s+/).filter(Boolean).slice(0,2).map(part => part[0]).join('').toLocaleUpperCase('fr') || '?';
  }
  function renderQuoteList() {
    const query = ($('#quote-search')?.value || '').trim().toLocaleLowerCase('fr');
    const visible = quoteRequests.filter(q => {
      const content = [q.full_name,q.email,q.circuit_title_fr,q.circuit_title_en,q.message].filter(Boolean).join(' ').toLocaleLowerCase('fr');
      return (!query || content.includes(query)) && (activeQuoteFilter === 'all' || q.status === activeQuoteFilter);
    });
    $('#quotes-list').innerHTML = visible.map(q => {
      const active = selectedQuote && Number(selectedQuote.id) === Number(q.id);
      const checked = selectedQuoteIds.has(Number(q.id));
      return '<article class="quote-list-row"><input type="checkbox" class="quote-row-select" data-select-quote="'+Number(q.id)+'" aria-label="Sélectionner la demande de '+esc(q.full_name || 'client')+'" '+(checked?'checked':'')+'><button type="button" class="quote-list-item '+(active?'active':'')+'" data-detail="'+Number(q.id)+'" aria-pressed="'+Boolean(active)+'"><span class="quote-avatar">'+esc(quoteInitials(q.full_name))+'</span><span class="quote-list-copy"><span class="quote-list-top"><strong>'+esc(q.full_name || 'Client')+'</strong><span class="quote-list-date">'+esc(formatQuoteDate(q.created_at))+'</span></span><span class="quote-list-circuit">'+esc(q.circuit_title_fr || q.circuit_title_en || 'Voyage sur mesure')+'</span><span class="quote-list-message">'+esc(q.message || 'Aucun message')+'</span><span class="quote-list-bottom">'+quoteStatusBadge(q.status)+'<span class="hint">'+esc(q.preferred_language === 'en' ? 'EN' : 'FR')+'</span></span></span></button></article>';
    }).join('') || '<div class="quote-empty"><strong>'+(quoteRequests.length?'Aucun résultat':'Votre boîte de réception est vide')+'</strong>'+(quoteRequests.length?'Essayez un autre filtre ou un autre terme de recherche.':'Les nouvelles demandes de devis apparaîtront ici.')+'</div>';
    syncQuoteSelection(visible);
    $('#quotes-list').querySelectorAll('[data-select-quote]').forEach(checkbox => checkbox.addEventListener('change', () => {
      const id = Number(checkbox.dataset.selectQuote);
      if (checkbox.checked) selectedQuoteIds.add(id); else selectedQuoteIds.delete(id);
      syncQuoteSelection(visible);
    }));
    $('#quotes-list').querySelectorAll('[data-detail]').forEach(button => button.addEventListener('click', async () => {
        const quote = quoteRequests.find(item => Number(item.id) === Number(button.dataset.detail));
        if (!quote) return;

        // Prendre automatiquement en charge une nouvelle demande dès son ouverture.
        if (quote.status === 'new') {
          button.disabled = true;
          try {
            await request('admin/quotes.php', {
              method: 'PATCH',
              mutate: true,
              body: JSON.stringify({id: Number(quote.id), status: 'in_progress'})
            });
            quote.status = 'in_progress';
            notice('Demande prise en charge automatiquement.');
            await loadQuotes();
            const refreshedQuote = quoteRequests.find(item => Number(item.id) === Number(quote.id)) || quote;
            renderQuoteDetail(refreshedQuote);
          } catch (error) {
            notice(error.message);
            renderQuoteDetail(quote);
          } finally {
            button.disabled = false;
          }
          return;
        }

        renderQuoteDetail(quote);
      }));
  }
  function syncQuoteSelection(visibleQuotes) {
    const visibleIds = visibleQuotes.map(q => Number(q.id));
    const selectedVisible = visibleIds.filter(id => selectedQuoteIds.has(id)).length;
    const selectAll = $('#quote-select-all');
    selectAll.checked = visibleIds.length > 0 && selectedVisible === visibleIds.length;
    selectAll.indeterminate = selectedVisible > 0 && selectedVisible < visibleIds.length;
    $('#quote-selected-count').textContent = String(selectedQuoteIds.size);
    $('#quote-bulk-trash').disabled = false;
    $('#quote-delete-selected').disabled = selectedQuoteIds.size === 0;
  }
  $('#quote-select-all').addEventListener('change', () => {
    const query = ($('#quote-search')?.value || '').trim().toLocaleLowerCase('fr');
    const visible = quoteRequests.filter(q => {
      const content = [q.full_name,q.email,q.circuit_title_fr,q.circuit_title_en,q.message].filter(Boolean).join(' ').toLocaleLowerCase('fr');
      return (!query || content.includes(query)) && (activeQuoteFilter === 'all' || q.status === activeQuoteFilter);
    });
    visible.forEach(q => $('#quote-select-all').checked ? selectedQuoteIds.add(Number(q.id)) : selectedQuoteIds.delete(Number(q.id)));
    renderQuoteList();
  });
  let trashedQuoteRequests = [];
  function closeQuoteTrash() {
    $('#quote-trash-modal').hidden = true;
    document.body.style.overflow = '';
  }
  async function openQuoteTrash() {
    $('#quote-trash-modal').hidden = false;
    document.body.style.overflow = 'hidden';
    $('#quote-trash-tools').hidden = false;
    $('#quote-trash-table-wrap').hidden = false;
    $('#quote-trash-empty-state').hidden = true;
    $('#quote-trash-list').innerHTML = '<tr><td colspan="4">Chargement de la corbeille…</td></tr>';
    $('#quote-trash-count').textContent = 'Chargement…';
    $('#quote-trash-notice').textContent = '';
    $('#quote-trash-search').value = '';
    try {
      const result = await request('admin/quotes.php?view=trash');
      trashedQuoteRequests = result.data || [];
      renderQuoteTrash();
    } catch (error) {
      trashedQuoteRequests = [];
      $('#quote-trash-tools').hidden = true;
      $('#quote-trash-table-wrap').hidden = true;
      $('#quote-trash-empty-state').hidden = false;
      $('#quote-trash-empty-state').textContent = error.message || 'Impossible de charger la corbeille.';
      $('#quote-trash-count').textContent = 'Indisponible';
    }
  }
  function renderQuoteTrash() {
    const query = ($('#quote-trash-search').value || '').trim().toLocaleLowerCase('fr');
    const visible = trashedQuoteRequests.filter(q => [q.full_name,q.email,q.circuit_title_fr,q.circuit_title_en,q.message].filter(Boolean).join(' ').toLocaleLowerCase('fr').includes(query));
    $('#quote-trash-count').textContent = trashedQuoteRequests.length+' demande(s)';
    $('#quote-trash-empty').disabled = trashedQuoteRequests.length === 0;
    const isTrashEmpty = trashedQuoteRequests.length === 0;
    $('#quote-trash-tools').hidden = isTrashEmpty;
    $('#quote-trash-table-wrap').hidden = isTrashEmpty;
    $('#quote-trash-empty-state').hidden = !isTrashEmpty;
    $('#quote-trash-list').innerHTML = visible.map(q => '<tr><td><strong>'+esc(q.full_name || 'Client')+'</strong><div class="hint">'+esc(q.email || '')+'</div></td><td>'+esc(q.circuit_title_fr || q.circuit_title_en || 'Voyage sur mesure')+'<div class="hint">'+esc(q.message || '')+'</div></td><td>'+esc(formatQuoteDate(q.deleted_at || q.created_at))+'</td><td><div class="quote-trash-actions"><button type="button" data-restore-quote="'+Number(q.id)+'">↶ Restaurer</button></div></td></tr>').join('') || (isTrashEmpty ? '' : '<tr><td colspan="4" class="quote-trash-empty">Aucune demande ne correspond à la recherche.</td></tr>');
    $('#quote-trash-list').querySelectorAll('[data-restore-quote]').forEach(button => button.addEventListener('click', async () => {
      const id = Number(button.dataset.restoreQuote);
      button.disabled = true;
      try {
        await request('admin/quotes.php', {method:'DELETE', mutate:true, body:JSON.stringify({id, action:'restore'})});
        trashedQuoteRequests = trashedQuoteRequests.filter(q => Number(q.id) !== id);
        renderQuoteTrash();
        $('#quote-trash-notice').textContent = 'Demande restaurée dans la boîte de réception.';
        await loadQuotes();
      } catch (error) {
        $('#quote-trash-notice').textContent = error.message;
        button.disabled = false;
      }
    }));
  }
  $('#quote-delete-selected').addEventListener('click', async () => {
    const ids = [...selectedQuoteIds].filter(id => quoteRequests.some(q => Number(q.id) === Number(id)));
    if (!ids.length) {
      $('#quote-trash-notice').textContent = 'Sélectionnez au moins une demande à supprimer.';
      return;
    }
    const confirmed = window.confirm('Placer '+ids.length+' demande(s) sélectionnée(s) dans la corbeille ? Vous pourrez les restaurer ensuite.');
    if (!confirmed) return;
    const button = $('#quote-delete-selected');
    button.disabled = true;
    button.dataset.originalLabel = button.innerHTML;
    button.innerHTML = '<span>Suppression…</span>';
    const failures = [];
    for (const id of ids) {
      try {
        await request('admin/quotes.php', {method:'DELETE', mutate:true, body:JSON.stringify({id, action:'trash'})});
        selectedQuoteIds.delete(id);
      } catch (error) {
        failures.push(error.message || 'Erreur inconnue');
      }
    }
    await loadQuotes();
    if (failures.length) {
      window.alert('Certaines demandes n’ont pas pu être placées dans la corbeille :\n'+failures.join('\n'));
    } else {
      window.alert(ids.length+' demande(s) placée(s) dans la corbeille. Vous pouvez les restaurer depuis Corbeille.');
    }
    button.innerHTML = button.dataset.originalLabel || '<span>Suppression</span>';
    delete button.dataset.originalLabel;
    syncQuoteSelection(quoteRequests);
  });
  $('#quote-bulk-trash').addEventListener('click', openQuoteTrash);
  $('#quote-trash-close').addEventListener('click', closeQuoteTrash);
  $('#quote-trash-modal').addEventListener('click', event => {
    if (event.target === $('#quote-trash-modal')) closeQuoteTrash();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !$('#quote-trash-modal').hidden) closeQuoteTrash();
  });
  $('#quote-trash-empty').addEventListener('click', async () => {
    if (!trashedQuoteRequests.length) return;
    const count = trashedQuoteRequests.length;
    const confirmed = window.confirm('Vider définitivement la corbeille et supprimer '+count+' demande(s) ? Cette action est irréversible.');
    if (!confirmed) return;
    const button = $('#quote-trash-empty');
    button.disabled = true;
    button.textContent = 'Suppression…';
    try {
      const result = await request('admin/quotes.php', {method:'DELETE', mutate:true, body:JSON.stringify({action:'empty_trash'})});
      trashedQuoteRequests = [];
      renderQuoteTrash();
      $('#quote-trash-notice').textContent = (result.data?.deleted_count ?? count)+' demande(s) supprimée(s) définitivement.';
      await loadQuotes();
    } catch (error) {
      $('#quote-trash-notice').textContent = error.message || 'Impossible de vider la corbeille.';
      button.disabled = trashedQuoteRequests.length === 0;
    } finally {
      button.textContent = 'Vider la corbeille';
    }
  });
  $('#quote-trash-search').addEventListener('input', renderQuoteTrash);
  $('#quote-search').addEventListener('input', renderQuoteList);
  document.querySelectorAll('[data-quote-filter]').forEach(button => button.addEventListener('click', () => {
    activeQuoteFilter = button.dataset.quoteFilter;
    document.querySelectorAll('[data-quote-filter]').forEach(item => item.classList.toggle('active', item === button));
    renderQuoteList();
  }));
  $('#refresh-quotes').addEventListener('click', loadQuotes);
  $('#close-quote-detail').addEventListener('click', () => $('#quote-detail-panel').classList.add('hidden'));
  document.querySelectorAll('[data-tab]').forEach(button => button.addEventListener('click', async () => {
    const tab=button.dataset.tab;
    document.querySelectorAll('[data-tab]').forEach(b=>b.classList.toggle('active',b.dataset.tab===tab));
    const account=tab==='account', quotes=tab==='quotes';
    $('#dashboard').classList.toggle('account-active',account);
    const title=account?'Administration':quotes?'Demandes de devis':'Catalogue des circuits';
    $('#breadcrumb-current').textContent=title;
    document.querySelector('.page-heading h1').textContent=title;
    document.querySelector('.page-heading .eyebrow').textContent=account?'Administration':quotes?'Service clientèle':'Vue d’ensemble';
    $('#account-panel').classList.toggle('hidden',!account);
    $('#circuits-panel').classList.toggle('hidden',quotes||account);
    $('#quotes-panel').classList.toggle('hidden',!quotes);
    $('#filter-options-panel').classList.add('hidden'); $('#site-management-shortcut').classList.remove('active'); $('#editor-panel').classList.add('hidden'); $('#quote-detail-panel').classList.add('hidden');
    if(quotes) await loadQuotes(); else if(!account) await loadCircuits();
  }));
  document.querySelector('[data-tab="quotes"]')?.click();
  const sidebarToggle = $('#sidebar-toggle');
  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
      const opened = $('#admin-sidebar').classList.toggle('is-open');
      sidebarToggle.setAttribute('aria-expanded', String(opened));
    });
  }
  document.querySelectorAll('.side-nav [data-tab], .side-nav a').forEach(button => button.addEventListener('click', () => {
    $('#admin-sidebar')?.classList.remove('is-open', 'mobile-panel-open');
    if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'false');
    const mobileToggle = $('#mobile-sidebar-toggle');
    if (mobileToggle) {
      mobileToggle.setAttribute('aria-expanded', 'false');
      mobileToggle.setAttribute('aria-label', 'Afficher le menu');
      mobileToggle.innerHTML = '<span aria-hidden="true">☰</span>';
    }
  }));
  const filterOptionForm = $('#filter-option-form');
  const filterOptionPanel = $('#filter-options-panel');
  const filterOptionLabels = {region:'Région',theme:'Thématique',duration:'Durée'};
  function filterOptionNotice(message) { $('#filter-option-notice').textContent = message || ''; }
  async function loadFilterOptions() {
    const tbody = $('#filter-options-list');
    tbody.innerHTML = '<tr><td colspan="5">Chargement des options…</td></tr>';
    try {
      const result = await request('admin/filter-options.php');
      const options = result.data || [];
      circuitOptionsLoaded = false; circuitOptionsPromise = null;
      tbody.innerHTML = options.map(option => '<tr><td>'+esc(filterOptionLabels[option.option_type] || option.option_type)+'</td><td><strong>'+esc(option.option_label)+'</strong></td><td><code>'+esc(option.option_value)+'</code></td><td>'+Number(option.sort_order)+'</td><td><button type="button" class="button filter-option-delete" data-delete-filter-option="'+Number(option.id)+'">Supprimer</button></td></tr>').join('') || '<tr><td colspan="5">Aucune option enregistrée pour le moment.</td></tr>';
      tbody.querySelectorAll('[data-delete-filter-option]').forEach(button => button.addEventListener('click', async () => {
        if (!window.confirm('Supprimer cette option du catalogue ? Si elle est utilisée par un circuit, la suppression sera refusée.')) return;
        button.disabled = true;
        try {
          await request('admin/filter-options.php?id='+encodeURIComponent(button.dataset.deleteFilterOption), {method:'DELETE', mutate:true});
          filterOptionNotice('Option supprimée.');
          await loadFilterOptions();
        } catch (error) {
          filterOptionNotice(error.message);
          button.disabled = false;
        }
      }));
    } catch (error) {
      tbody.innerHTML = '<tr><td colspan="5">'+esc(error.message)+'</td></tr>';
      filterOptionNotice(error.message);
    }
  }
  async function openCatalogSettings() {
    // Ouvrir un écran dédié à la configuration des filtres du catalogue.
    document.querySelectorAll('[data-tab]').forEach(button => button.classList.remove('active'));
    $('#site-management-shortcut').classList.add('active');
    $('#breadcrumb-current').textContent = 'Paramètres du catalogue';
    document.querySelector('.page-heading h1').textContent = 'Paramètres du catalogue';
    document.querySelector('.page-heading .eyebrow').textContent = 'Configuration du catalogue';
    document.querySelector('.page-heading p').textContent = 'Configurez les régions, thématiques et durées proposées dans les filtres publics, sans modifier les fiches des circuits.';
    $('#circuits-panel').classList.add('hidden');
    $('#quotes-panel').classList.add('hidden');
    $('#editor-panel').classList.add('hidden');
    $('#quote-detail-panel').classList.add('hidden');
    filterOptionPanel.classList.remove('hidden');
    filterOptionPanel.scrollIntoView({behavior:'smooth', block:'start'});
    await loadFilterOptions();
  }
  $('#site-management-shortcut').addEventListener('click', async () => {
    $('#admin-sidebar')?.classList.remove('is-open');
    const toggle = $('#sidebar-toggle');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
    await openCatalogSettings();
  });
  $('#close-filter-options').addEventListener('click', () => {
    filterOptionPanel.classList.add('hidden');
    $('#site-management-shortcut').classList.remove('active');
    document.querySelector('.page-heading h1').textContent = 'Catalogue des circuits';
    document.querySelector('.page-heading .eyebrow').textContent = 'Vos destinations';
    document.querySelector('.page-heading p').textContent = 'Organisez vos voyages, leurs visuels et leur visibilité sur le site MIARADI.';
    $('#circuits-panel').classList.remove('hidden');
    document.querySelectorAll('[data-tab="circuits"]').forEach(button => button.classList.add('active'));
  });
  $('#reload-filter-options').addEventListener('click', loadFilterOptions);
  $('#filter-option-type').addEventListener('change', () => {
    const type = $('#filter-option-type').value;
    $('#filter-option-label').placeholder = type === 'region' ? 'Ex. Ouest' : type === 'theme' ? 'Ex. Nature' : 'Ex. 3–5 jours';
    $('#filter-option-value').placeholder = type === 'region' ? 'Ex. west' : type === 'theme' ? 'Ex. nature' : 'Ex. 3-5';
  });
  filterOptionForm.addEventListener('submit', async event => {
    event.preventDefault();
    filterOptionNotice('');

    // Lire les champs directement évite d'envoyer des valeurs absentes si le formulaire
    // est réorganisé ou si le navigateur restaure des valeurs automatiquement.
    const type = $('#filter-option-type').value;
    const label = $('#filter-option-label').value.trim();
    const valueInput = $('#filter-option-value');
    const sortInput = filterOptionForm.elements.sort_order;
    let optionValue = valueInput.value.trim().toLocaleLowerCase('fr')
      .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
      .replace(/[^a-z0-9-]+/g, '-').replace(/^-+|-+$/g, '');

    if (!label) {
      filterOptionNotice('Le libellé affiché au public est obligatoire.');
      $('#filter-option-label').focus();
      return;
    }

    // Une plage numérique correspond à une durée, pas à un identifiant de région/thème.
    // Dans ce cas, générer un identifiant stable à partir du libellé (ex. Ouest -> ouest).
    if (type !== 'duration' && /^\d{1,3}(?:-\d{1,3})?$/.test(optionValue)) {
      optionValue = label.toLocaleLowerCase('fr').normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9-]+/g, '-')
        .replace(/^-+|-+$/g, '');
      valueInput.value = optionValue;
    }
    if (!optionValue) {
      filterOptionNotice('L’identifiant utilisé par le filtre est obligatoire.');
      valueInput.focus();
      return;
    }

    const order = Number(sortInput.value);
    if (!Number.isInteger(order)) {
      filterOptionNotice('L’ordre d’affichage doit être un nombre entier.');
      sortInput.focus();
      return;
    }

    const button = $('#save-filter-option');
    button.disabled = true;
    const payload = {
      option_type: type,
      option_label: label,
      option_value: optionValue,
      sort_order: order
    };
    try {
      await request('admin/filter-options.php', {method:'POST', mutate:true, body:JSON.stringify(payload)});
      filterOptionForm.elements.option_label.value = '';
      filterOptionForm.elements.option_value.value = '';
      filterOptionNotice('Option ajoutée. Elle sera disponible dans les filtres publics et les formulaires de circuits.');
      circuitOptionsLoaded = false; circuitOptionsPromise = null;
      await loadFilterOptions();
    } catch (error) {
      filterOptionNotice(error.message);
    } finally {
      button.disabled = false;
    }
  });
  const requestedTab = new URLSearchParams(window.location.search).get('tab');
  if (['circuits', 'quotes', 'account'].includes(requestedTab)) {
    const requestedTabButton = document.querySelector('[data-tab="' + requestedTab + '"]');
    requestedTabButton?.click();
    if (requestedTab) history.replaceState(null, '', window.location.pathname);
  }
  checkSession();
})();
</script>
<style>
#admin-sidebar { gap:15px; }
#admin-sidebar .side-group { display:grid; gap:6px; min-width:0; }
#admin-sidebar .side-section-toggle {
 display:flex; align-items:center; justify-content:space-between; gap:10px;
 width:100%; padding:10px 12px; border:1px solid transparent; border-radius:9px;
 background:transparent; color:#777487; font-size:10px; font-weight:800;
 letter-spacing:.09em; text-transform:uppercase; text-align:left;
}
#admin-sidebar .side-section-toggle:hover,
#admin-sidebar .side-group.is-expanded .side-section-toggle { background:#f5f3ff; color:#6256c8; }
#admin-sidebar .side-section-chevron { font-size:16px; letter-spacing:0; transition:transform .18s ease; }
#admin-sidebar .side-group.is-expanded .side-section-chevron { transform:rotate(180deg); }
#admin-sidebar .side-nav[hidden] { display:none !important; }
#admin-sidebar .side-nav { display:grid; gap:4px; }
#admin-sidebar .side-nav button,#admin-sidebar .side-nav a { min-width:0; line-height:1.4; }
@media (min-width:761px) { #admin-sidebar { max-height:100vh; overflow-y:auto; scrollbar-width:thin; } }
@media (max-width:760px) { #admin-sidebar .side-section-toggle { white-space:nowrap; flex:0 0 auto; } #admin-sidebar .side-group { flex:0 0 auto; } }
</style>
<script>
document.querySelectorAll('#admin-sidebar .side-section-toggle').forEach(toggle => {
 toggle.addEventListener('click', () => {
  const group=toggle.closest('.side-group');
  const nav=document.getElementById(toggle.getAttribute('aria-controls'));
  const opening=toggle.getAttribute('aria-expanded')!=='true';
  toggle.setAttribute('aria-expanded',String(opening));
  nav.hidden=!opening;
  group.classList.toggle('is-expanded',opening);
 });
});
</script>
<style>
/* Navigation à deux niveaux inspirée de la capture : rail sombre + panneau contextuel. */
@media (min-width:761px) {
  .app-shell { grid-template-columns:310px minmax(0,1fr) !important; }
  #admin-sidebar { width:310px !important; padding:0 !important; display:flex; flex-direction:row; gap:0 !important; background:#fff; overflow:hidden !important; }
  #admin-sidebar .sidebar-rail { width:54px; flex:0 0 54px; min-height:100vh; display:flex; flex-direction:column; align-items:center; gap:10px; padding:12px 5px; background:#111; color:#fff; }
  #admin-sidebar .rail-toggle { width:42px; height:42px; display:flex; align-items:center; justify-content:center; border:0; border-radius:10px; background:transparent; color:#d9d9df; font-size:20px; cursor:pointer; transition:background .18s,color .18s; }
  #admin-sidebar .rail-toggle:hover { background:#292929; color:#fff; }
  #admin-sidebar .rail-toggle.active { background:#fff; color:#922d20; box-shadow:0 4px 14px #0003; }
  #admin-sidebar .sidebar-panel { width:256px; min-width:0; height:100vh; overflow-y:auto; padding:20px 12px 16px; display:flex; flex-direction:column; gap:12px; background:#fff; border-right:1px solid #eeedf3; }
  #admin-sidebar .side-brand { padding:0 6px 18px; border-bottom:1px solid #eeeaf3; }
  #admin-sidebar .side-panel-heading { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:0 8px 4px; color:#292638; font-size:16px; font-weight:700; }
  #admin-sidebar #side-panel-collapse { width:30px; height:30px; border:1px solid #e8e5ef; border-radius:8px; background:#fff; color:#777487; cursor:pointer; font-size:17px; }
  #admin-sidebar .side-group { display:none; gap:8px; }
  #admin-sidebar .side-group.is-expanded { display:grid; }
  #admin-sidebar .side-section-toggle { min-height:40px; border:1px solid #eeebf3; border-radius:9px; background:#faf9fc; padding:10px 11px; color:#403c51; font-size:11px; letter-spacing:.02em; }
  #admin-sidebar .side-group.is-expanded > .side-section-toggle { background:#f4f0ff; border-color:#e5ddff; color:#6254ca; }
  #admin-sidebar .side-nav { padding:3px 0 0 3px; gap:4px; }
  #admin-sidebar .side-nav button,#admin-sidebar .side-nav a { border-radius:8px; padding:11px 10px; font-size:12px; color:#686579; }
  #admin-sidebar .side-nav button:hover,#admin-sidebar .side-nav a:hover { background:#f5f3fa; color:#922d20; transform:none; }
  #admin-sidebar .side-nav button.active { background:#f2edff; color:#6557c8; box-shadow:inset 3px 0 #7667d8; }
  #admin-sidebar .side-bottom { margin-top:auto; }
}
@media (max-width:760px) {
  #admin-sidebar { padding:0 !important; gap:0 !important; flex-direction:row; }
  #admin-sidebar .sidebar-rail { display:flex; flex-direction:column; align-items:center; gap:8px; width:48px; flex:0 0 48px; padding:12px 4px; background:#111; color:#fff; }
  #admin-sidebar .rail-toggle { width:38px; height:38px; border:0; border-radius:9px; background:transparent; color:#ddd; font-size:18px; }
  #admin-sidebar .rail-toggle.active { background:#fff; color:#922d20; }
  #admin-sidebar .sidebar-panel { position:fixed; left:52px; top:0; bottom:0; z-index:25; width:min(252px,calc(100vw - 52px)); min-width:0; height:100vh; padding:14px 10px; overflow-y:auto; background:#fff; box-shadow:0 10px 28px #17102020; transform:translateX(-110%); visibility:hidden; transition:transform .18s ease,visibility .18s; }
  #admin-sidebar:hover .sidebar-panel,#admin-sidebar:focus-within .sidebar-panel { transform:translateX(0); visibility:visible; }
  #admin-sidebar .side-panel-heading { display:flex; justify-content:space-between; align-items:center; font-weight:700; padding:8px; }
  #admin-sidebar .side-group { display:none; }
  #admin-sidebar .side-group.is-expanded { display:grid; }
}
</style>
<script>
(() => {
 const sidebar=document.getElementById('admin-sidebar');
 if(!sidebar) return;
 const mobileToggle=document.getElementById('mobile-sidebar-toggle');
 const syncMobileToggle=()=>{
   const opened=sidebar.classList.contains('mobile-panel-open');
   if(mobileToggle){
     mobileToggle.setAttribute('aria-expanded',String(opened));
     mobileToggle.setAttribute('aria-label',opened?'Masquer le menu':'Afficher le menu');
     mobileToggle.innerHTML=opened?'<span aria-hidden="true">×</span>':'<span aria-hidden="true">☰</span>';
   }
 };
 mobileToggle?.addEventListener('click',()=>{
   if(window.matchMedia('(max-width:760px)').matches){
     const collapsed=sidebar.classList.toggle('mobile-sidebar-collapsed');
     sidebar.classList.remove('mobile-panel-open');
     mobileToggle.setAttribute('aria-expanded',String(!collapsed));
     mobileToggle.setAttribute('aria-label',collapsed?'Afficher la barre latérale':'Masquer la barre latérale');
     mobileToggle.title=collapsed?'Afficher la barre latérale':'Masquer la barre latérale';
     mobileToggle.innerHTML=collapsed?'<span aria-hidden="true">☰</span>':'<span aria-hidden="true">×</span>';
     return;
   }
   sidebar.classList.toggle('mobile-panel-open');
   syncMobileToggle();
 });
 const groups=[...sidebar.querySelectorAll('.side-group[data-section]')];
 const rails=[...sidebar.querySelectorAll('.rail-toggle')];
 const title=document.getElementById('side-panel-title');
 function activateSection(index) {
   groups.forEach((group,i)=>{
     const active=i===index;
     group.classList.toggle('is-expanded',active);
     const nav=group.querySelector('.side-nav');
     nav.hidden=!active;
   });
   rails.forEach((button,i)=>{
     const active=i===index;
     button.classList.toggle('active',active);
     button.setAttribute('aria-pressed',String(active));
   });
   title.textContent=groups[index]?.dataset.title || '';
   sidebar.classList.remove('rail-only');
   const collapse=document.getElementById('side-panel-collapse');
   if(collapse){collapse.textContent='«';collapse.setAttribute('aria-label','Réduire le panneau');}
 }
 rails.forEach(button=>{
   const index=Number(button.dataset.railSection);
   // La rubrique change au clic ou au focus clavier, pas au simple passage de la souris.
   button.addEventListener('click',()=>{
     activateSection(index);
     if (window.matchMedia('(max-width: 760px)').matches) {
       sidebar.classList.add('mobile-panel-open');
       syncMobileToggle();
     }
   });
   button.addEventListener('focusin',()=>activateSection(index));
   button.setAttribute('aria-pressed', String(button.classList.contains('active')));
 });
 const collapse=document.getElementById('side-panel-collapse');
 collapse?.addEventListener('click',()=>{
   const collapsed=sidebar.classList.toggle('rail-only');
   collapse.textContent=collapsed?'»':'«';
   collapse.setAttribute('aria-label',collapsed?'Afficher le panneau':'Réduire le panneau');
 });
})();
</script>
<style id="miaradi-navbar-force-final">
/* FINAL OVERRIDE: one row, natural order, equal-height buttons, scroll instead of wrapping. */
.workspace > .topbar {
  display: flex !important;
  flex-flow: row nowrap !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 8px !important;
  box-sizing: border-box !important;
  width: 100% !important;
  min-width: 0 !important;
  min-height: 64px !important;
  padding: 10px 20px !important;
  overflow-x: auto !important;
  overflow-y: visible !important;
  white-space: nowrap !important;
}
.workspace > .topbar > .topbar-left {
  order: 0 !important;
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  width: max-content !important;
  min-width: max-content !important;
  height: 40px !important;
  overflow: visible !important;
}
.workspace > .topbar > .admin-topnav {
  order: 1 !important;
  display: flex !important;
  flex: 0 0 auto !important;
  flex-flow: row nowrap !important;
  align-items: center !important;
  gap: 6px !important;
  width: max-content !important;
  min-width: max-content !important;
  height: 40px !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow: visible !important;
}
.workspace > .topbar > .admin-topnav > .topnav-group {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  height: 40px !important;
}
.workspace > .topbar > .admin-topnav .topnav-trigger,
.workspace > .topbar > .topbar-actions .topbar-settings-button {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  justify-content: center !important;
  height: 40px !important;
  min-height: 40px !important;
  max-height: 40px !important;
  box-sizing: border-box !important;
  margin: 0 !important;
  padding: 0 11px !important;
  line-height: 1 !important;
  white-space: nowrap !important;
}
.workspace > .topbar > .topbar-actions {
  order: 2 !important;
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  width: max-content !important;
  min-width: max-content !important;
  height: 40px !important;
  margin: 0 !important;
  padding: 0 !important;
}
@media (max-width: 1100px) {
  .workspace > .topbar { gap: 6px !important; padding-left: 12px !important; padding-right: 12px !important; }
  .workspace > .topbar > .admin-topnav { gap: 4px !important; }
  .workspace > .topbar > .admin-topnav .topnav-trigger,
  .workspace > .topbar > .topbar-actions .topbar-settings-button {
    padding-left: 8px !important;
    padding-right: 8px !important;
    font-size: 11px !important;
  }
}
</style>

<style>
/* Sidebar admin : sections organisées par type de gestion et par page éditable. */
#admin-sidebar {
  gap: 22px;
}
#admin-sidebar .side-group {
  display: grid;
  gap: 0;
  min-width: 0;
}
#admin-sidebar .side-label {
  margin-bottom: 8px;
  line-height: 1.4;
}
#admin-sidebar .side-nav {
  gap: 4px;
}
#admin-sidebar .side-nav button,
#admin-sidebar .side-nav a {
  min-width: 0;
  line-height: 1.4;
}
@media (min-width: 761px) {
  #admin-sidebar {
    max-height: 100vh;
    overflow-y: auto;
    scrollbar-width: thin;
  }
}
</style>


<style>
/* Style visuel des boutons de section : le comportement d’ouverture reste inchangé. */
#admin-sidebar .side-section-toggle {
  min-height: 44px;
  padding: 12px 13px;
  border: 1px solid #eeeaf7;
  border-radius: 11px;
  background: #ffffff;
  color: #4b4860;
  box-shadow: 0 2px 8px rgba(31, 24, 58, .035);
  font-size: 10px;
  font-weight: 800;
  letter-spacing: .075em;
  transition: background .18s ease, border-color .18s ease, color .18s ease, box-shadow .18s ease;
}
#admin-sidebar .side-section-toggle:hover {
  border-color: #dcd4ff;
  background: #faf9ff;
  color: #6557d2;
  box-shadow: 0 4px 12px rgba(75, 58, 150, .07);
}
#admin-sidebar .side-group.is-expanded > .side-section-toggle {
  border-color: #e5deff;
  background: #f3f0ff;
  color: #5d50c9;
  box-shadow: inset 3px 0 0 #7565ed;
}
#admin-sidebar .side-section-chevron {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 22px;
  height: 22px;
  flex: 0 0 22px;
  border-radius: 7px;
  background: #f4f2fa;
  color: #77718e;
  font-size: 15px;
}
#admin-sidebar .side-group.is-expanded .side-section-chevron {
  background: #e6e0ff;
  color: #5d50c9;
}
#admin-sidebar .side-nav {
  padding: 4px 0 2px 8px;
}
</style>


<style>
@media (min-width:761px) {
  #admin-sidebar.rail-only { width:54px !important; }
  .app-shell:has(#admin-sidebar.rail-only) { grid-template-columns:54px minmax(0,1fr) !important; }
  #admin-sidebar.rail-only .sidebar-panel { display:none !important; }
}
</style>

<style>
/* Navigation contextuelle inspirée de la vidéo : rail noir étiqueté et panneau de pages associé. */
@media (min-width:761px) {
  .app-shell { grid-template-columns:58px minmax(0,1fr) !important; }
  #admin-sidebar { position:relative; width:58px !important; min-height:100vh; padding:0 !important; display:flex; flex-direction:row; gap:0 !important; background:#111; overflow:visible !important; z-index:20; }
  #admin-sidebar .sidebar-rail { position:fixed; inset:0 auto 0 0; width:58px; flex:0 0 58px; min-height:100vh; display:flex; flex-direction:column; align-items:stretch; gap:8px; padding:12px 4px; background:#111; color:#fff; z-index:30; }
  #admin-sidebar .rail-toggle { width:50px; min-height:58px; padding:7px 2px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:5px; border:0; border-radius:9px; background:transparent; color:#d7d7dc; cursor:pointer; transition:background .16s,color .16s; }
  #admin-sidebar .rail-toggle .rail-icon { font-size:20px; line-height:1; }
  #admin-sidebar .rail-toggle small { display:block; max-width:52px; font-size:9px; line-height:1.15; text-align:center; overflow-wrap:anywhere; color:inherit; }
  #admin-sidebar .rail-toggle:hover { background:#292929; color:#fff; }
  #admin-sidebar .rail-toggle.active { background:#2b2b2b; color:#fff; box-shadow:inset 3px 0 #922d20; }
  #admin-sidebar .sidebar-panel { position:fixed; left:58px; top:0; bottom:0; z-index:25; width:252px; min-width:0; height:100vh; overflow-y:auto; padding:20px 12px 16px; display:flex; flex-direction:column; gap:14px; background:#fff; border-right:1px solid #eeedf3; box-shadow:0 10px 28px #17102020; transform:translateX(-110%); visibility:hidden; transition:transform .18s ease,visibility .18s; }
  #admin-sidebar:hover .sidebar-panel,#admin-sidebar:focus-within .sidebar-panel { transform:translateX(0); visibility:visible; }
  #admin-sidebar .side-brand { padding:0 6px 18px; border-bottom:1px solid #eeeaf3; }
  #admin-sidebar .side-panel-heading { display:flex; align-items:center; justify-content:space-between; gap:8px; padding:0 8px 4px; color:#292638; font-size:17px; font-weight:600; }
  #admin-sidebar #side-panel-collapse { width:34px; height:34px; border:1px solid #e8e5ef; border-radius:9px; background:#fff; color:#777487; cursor:pointer; font-size:18px; }
  #admin-sidebar .side-group { display:none; gap:8px; }
  #admin-sidebar .side-group.is-expanded { display:grid; }
  #admin-sidebar .side-nav { display:grid; padding:0; gap:3px; }
  #admin-sidebar .side-nav[hidden] { display:none !important; }
  #admin-sidebar .side-nav button,#admin-sidebar .side-nav a { border-radius:8px; padding:11px 10px; font-size:13px; color:#5f5d6a; line-height:1.35; }
  #admin-sidebar .side-nav button:hover,#admin-sidebar .side-nav a:hover { background:#f5f3fa; color:#922d20; transform:none; }
  #admin-sidebar .side-nav button.active { background:#f2edff; color:#6557c8; box-shadow:inset 3px 0 #7667d8; }
  #admin-sidebar .side-bottom { margin-top:auto; }
  #admin-sidebar.rail-only { width:58px !important; }
  .app-shell:has(#admin-sidebar.rail-only) { grid-template-columns:58px minmax(0,1fr) !important; }
  #admin-sidebar.rail-only .sidebar-panel { transform:translateX(-110%); visibility:hidden; }
}
@media (max-width:760px) {
  #admin-sidebar { padding:0 !important; gap:0 !important; flex-direction:row; }
  #admin-sidebar .sidebar-rail { display:flex; flex-direction:column; align-items:stretch; gap:6px; width:52px; flex:0 0 52px; padding:10px 3px; background:#111; color:#fff; }
  #admin-sidebar .rail-toggle { width:46px; min-height:50px; padding:5px 1px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:4px; border:0; border-radius:8px; background:transparent; color:#ddd; }
  #admin-sidebar .rail-toggle .rail-icon { font-size:18px; }
  #admin-sidebar .rail-toggle small { display:block; font-size:8px; line-height:1.1; text-align:center; color:inherit; }
  #admin-sidebar .rail-toggle.active { background:#292929; color:#fff; box-shadow:inset 3px 0 #922d20; }
  #admin-sidebar .sidebar-panel { flex:1; min-width:0; padding:14px 10px; overflow-y:auto; }
  #admin-sidebar .side-panel-heading { display:flex; justify-content:space-between; align-items:center; font-weight:700; padding:8px; }
  #admin-sidebar .side-group { display:none; }
  #admin-sidebar .side-group.is-expanded { display:grid; }
}
</style>

<style>
/* Bouton dédié pour afficher/masquer le panneau de navigation sur mobile. */
.mobile-sidebar-toggle { display:none; }
@media (max-width:760px) {
  #admin-sidebar .mobile-sidebar-toggle {
    display:flex !important; flex:0 0 44px !important; width:44px !important;
    height:42px !important; align-items:center; justify-content:center;
    margin:0 0 8px; border:1px solid #393939; border-radius:9px;
    background:#242424; color:#fff; font-size:21px; line-height:1;
    cursor:pointer;
  }
  #admin-sidebar .mobile-sidebar-toggle[aria-expanded="true"] {
    background:#922d20; border-color:#922d20;
  }
}
/* Navigation mobile : rail fixe visible et panneau ouvert au toucher. */
@media (max-width:760px) {
  #admin-sidebar {
    position:fixed !important; inset:0 auto 0 0 !important;
    width:52px !important; height:100dvh !important; min-height:0 !important;
    display:flex !important; flex-direction:row !important; padding:0 !important;
    gap:0 !important; transform:none !important; visibility:visible !important;
    overflow:visible !important; z-index:1000 !important; background:#111 !important;
  }
  #admin-sidebar .sidebar-rail {
    position:relative !important; inset:auto !important; width:52px !important;
    height:100% !important; min-height:0 !important; flex:0 0 52px !important;
  }
  #admin-sidebar .sidebar-panel {
    position:fixed !important; left:52px !important; top:0 !important; bottom:0 !important;
    width:min(270px,calc(100vw - 52px)) !important; height:100dvh !important;
    transform:translateX(-110%) !important; visibility:hidden !important;
    z-index:1001 !important; background:#fff !important;
    box-shadow:0 10px 28px #17102020 !important;
    transition:transform .18s ease,visibility .18s ease !important;
  }
  #admin-sidebar.mobile-panel-open .sidebar-panel {
    transform:translateX(0) !important; visibility:visible !important;
  }
  #admin-sidebar .rail-toggle { flex:0 0 auto !important; }
  /* Le bouton agit aussi sur la barre noire elle-même. Il reste accessible une fois repliée. */
  #admin-sidebar .mobile-sidebar-toggle {
    position:fixed !important; left:4px !important; top:8px !important;
    z-index:1102 !important; margin:0 !important;
    box-shadow:0 3px 12px #0003;
  }
  #admin-sidebar.mobile-sidebar-collapsed {
    width:0 !important; overflow:visible !important;
    pointer-events:none !important;
  }
  #admin-sidebar.mobile-sidebar-collapsed .sidebar-rail {
    width:0 !important; flex-basis:0 !important; padding:0 !important;
    overflow:visible !important; pointer-events:none !important;
  }
  #admin-sidebar.mobile-sidebar-collapsed .rail-toggle { display:none !important; }
  #admin-sidebar.mobile-sidebar-collapsed .mobile-sidebar-toggle {
    pointer-events:auto !important; left:4px !important;
    background:#111 !important; border-color:#393939 !important;
  }
  #admin-sidebar.mobile-sidebar-collapsed .sidebar-panel {
    transform:translateX(-110%) !important; visibility:hidden !important;
  }
}
</style>


<style>
/* Finition responsive mobile : contenu lisible, cartes aérées et navigation sans chevauchement. */
@media (max-width:760px) {
  .app-shell {
    display:grid !important;
    grid-template-columns:minmax(0,1fr) !important;
    width:100%;
    overflow-x:clip;
  }
  .workspace {
    min-width:0 !important;
    width:100%;
  }
  .topbar {
    min-height:60px;
    height:auto !important;
    padding:10px 12px 10px 58px !important;
    gap:10px;
    background:rgba(255,255,255,.96);
    border-bottom:1px solid #ece8e5;
    box-shadow:0 3px 12px rgba(40,24,20,.035);
  }
  .topbar > * { min-width:0; }
  .topbar h1,.topbar .page-title {
    font-size:13px;
    line-height:1.3;
    overflow-wrap:anywhere;
  }
  .topbar-actions { flex-wrap:wrap; justify-content:flex-end; }
  #logout { font-size:10px; padding:7px 9px; border-radius:9px; }
  .content {
    width:100%;
    min-width:0;
    padding:20px 12px 36px !important;
  }
  .page-heading { gap:12px; margin-bottom:18px; }
  .page-heading h1 { font-size:clamp(22px,6vw,27px) !important; line-height:1.15; letter-spacing:-.035em; }
  .page-heading p { font-size:12px; line-height:1.6; }
  .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)) !important; gap:10px !important; }
  .kpi {
    min-width:0;
    min-height:116px !important;
    padding:15px 10px 13px 48px !important;
    border:1px solid #eee8e5;
    border-radius:14px !important;
    box-shadow:0 5px 18px rgba(49,31,25,.045);
    overflow-wrap:anywhere;
  }
  .kpi:before { left:10px !important; top:15px !important; width:29px !important; height:29px !important; }
  .kpi-mark { left:19px !important; top:22px !important; }
  .kpi-value { font-size:clamp(21px,6vw,27px) !important; line-height:1.1; margin:5px 0; }
  .kpi-label { font-size:10px !important; line-height:1.4; }
  .kpi-note { font-size:9px !important; line-height:1.45; }
  .panel {
    min-width:0;
    padding:16px 12px !important;
    border:1px solid #eee8e5;
    border-radius:14px !important;
    box-shadow:0 5px 20px rgba(49,31,25,.04);
  }
  .tabs { max-width:100%; gap:6px; padding-bottom:3px; }
  .tabs button { flex:0 0 auto; font-size:11px; }
  #admin-sidebar .mobile-sidebar-toggle {
    width:42px !important; height:42px !important;
    border-radius:11px !important;
    background:#171717 !important;
    border:1px solid #383838 !important;
    box-shadow:0 5px 16px rgba(0,0,0,.22) !important;
    font-size:20px !important;
  }
  #admin-sidebar.mobile-sidebar-collapsed .mobile-sidebar-toggle {
    background:#171717 !important;
  }
  #admin-sidebar.mobile-panel-open .mobile-sidebar-toggle {
    background:#922d20 !important;
    border-color:#922d20 !important;
  }
  #admin-sidebar .sidebar-panel {
    padding:18px 14px 22px !important;
    border-radius:0 16px 16px 0;
  }
  #admin-sidebar .side-brand { padding-bottom:16px !important; }
  #admin-sidebar .side-panel-heading { font-size:15px; padding:8px 6px 12px; }
  #admin-sidebar .side-nav button,#admin-sidebar .side-nav a {
    min-height:42px;
    border-radius:10px !important;
    font-size:12px !important;
  }
}
@media (max-width:420px) {
  .kpi-grid { grid-template-columns:minmax(0,1fr) !important; }
  .kpi { min-height:94px !important; padding:14px 12px 12px 52px !important; }
  .kpi:before { left:12px !important; top:16px !important; }
  .kpi-mark { left:21px !important; top:23px !important; }
  .page-heading { flex-direction:column; align-items:stretch !important; }
  .page-heading .button { align-self:flex-start; }
  .topbar-actions { max-width:65%; }
}
@media (prefers-reduced-motion:reduce) {
  #admin-sidebar .sidebar-panel,.kpi,.panel { transition:none !important; }
}
</style>


<style>
/* Correctif de superposition : réserver la largeur réelle du rail noir au dashboard. */
@media (max-width:760px) {
  .app-shell {
    display:block !important;
    width:100% !important;
    min-width:0 !important;
    overflow-x:clip !important;
  }
  #admin-sidebar {
    width:52px !important;
  }
  .app-shell > .workspace {
    display:block !important;
    width:calc(100% - 52px) !important;
    max-width:calc(100% - 52px) !important;
    min-width:0 !important;
    margin-left:52px !important;
    box-sizing:border-box !important;
  }
  #admin-sidebar.mobile-sidebar-collapsed {
    width:0 !important;
  }
  .app-shell:has(#admin-sidebar.mobile-sidebar-collapsed) > .workspace {
    width:100% !important;
    max-width:100% !important;
    margin-left:0 !important;
  }
  .workspace .content,
  .workspace .topbar,
  #dashboard,
  #circuits-panel,
  .circuits-workspace {
    min-width:0 !important;
    max-width:100% !important;
    box-sizing:border-box !important;
  }
  .workspace .content { overflow-x:clip; }
  .catalogue-heading { align-items:flex-start; flex-wrap:wrap; gap:12px; }
  .catalogue-toolbar { min-width:0; flex-wrap:wrap; gap:10px; }
  .catalogue-search { min-width:0; width:100%; }
  .catalogue-filter { min-width:0; max-width:100%; }
  .catalogue-count { overflow-wrap:anywhere; }
  .circuit-grid { min-width:0 !important; grid-template-columns:minmax(0,1fr) !important; }
  .circuit-card { min-width:0; max-width:100%; }
}
</style>


<style>
/* Mobile: laisser une zone de sécurité sous le bouton flottant du menu. */
@media (max-width:760px) {
  .workspace .topbar {
    padding-left:64px !important;
  }
  .workspace .content {
    padding-left:14px !important;
    padding-right:12px !important;
  }
  .workspace .page-heading {
    padding-left:2px;
  }
  .workspace .catalogue-heading {
    padding-left:2px;
  }
  #admin-sidebar .mobile-sidebar-toggle {
    left:5px !important;
    top:8px !important;
    width:38px !important;
    height:38px !important;
  }
}
</style>


<style>
/* Réserver la place du bouton fixe au-dessus des icônes de la barre noire. */
@media (max-width:760px) {
  #admin-sidebar .sidebar-rail {
    padding-top:56px !important;
    box-sizing:border-box !important;
  }
  #admin-sidebar .mobile-sidebar-toggle {
    position:fixed !important;
    top:8px !important;
    left:5px !important;
    z-index:1102 !important;
  }
  #admin-sidebar .rail-toggle:first-of-type {
    margin-top:0 !important;
  }
}
</style>


<style>
/* Les rubriques de la barre noire ouvrent leur menu au survol (desktop) et au toucher (mobile). */
@media (min-width:761px) {
  #admin-sidebar .sidebar-panel {
    transform:translateX(-110%);
    visibility:hidden;
    pointer-events:none;
  }
  #admin-sidebar .sidebar-rail:hover + .sidebar-panel,
  #admin-sidebar .sidebar-rail:focus-within + .sidebar-panel,
  #admin-sidebar .sidebar-panel:hover,
  #admin-sidebar .sidebar-panel:focus-within {
    transform:translateX(0);
    visibility:visible;
    pointer-events:auto;
  }
  #admin-sidebar .rail-toggle {
    position:relative;
  }
  #admin-sidebar .rail-toggle:hover,
  #admin-sidebar .rail-toggle:focus-visible {
    background:#303030;
    color:#fff;
  }
  #admin-sidebar .rail-toggle:hover::after {
    content:attr(title);
    position:absolute;
    left:calc(100% + 8px);
    top:50%;
    transform:translateY(-50%);
    z-index:1200;
    padding:7px 10px;
    border-radius:7px;
    background:#242424;
    color:#fff;
    font-size:11px;
    white-space:nowrap;
    box-shadow:0 5px 16px #0003;
    pointer-events:none;
  }
}
@media (max-width:760px) {
  /* Sur écran tactile, les rubriques s'ouvrent au clic; pas de survol fiable. */
  #admin-sidebar .sidebar-panel { pointer-events:auto; }
}
</style>

<script>
(() => {
  const sidebar = document.getElementById('admin-sidebar');
  if (!sidebar) return;
  const rail = sidebar.querySelector('.sidebar-rail');
  const groups = [...sidebar.querySelectorAll('.side-group[data-section]')];
  const rails = [...sidebar.querySelectorAll('.rail-toggle[data-rail-section]')];
  const title = document.getElementById('side-panel-title');
  if (!rail || !groups.length || !rails.length) return;

  function openSection(button) {
    const index = Number(button.dataset.railSection);
    groups.forEach((group, i) => {
      const active = i === index;
      group.classList.toggle('is-expanded', active);
      const nav = group.querySelector('.side-nav');
      if (nav) nav.hidden = !active;
    });
    rails.forEach((item, i) => {
      const active = i === index;
      item.classList.toggle('active', active);
      item.setAttribute('aria-pressed', String(active));
    });
    if (title) title.textContent = groups[index]?.dataset.title || '';
  }

  rails.forEach(button => {
    button.addEventListener('mouseenter', () => {
      if (window.matchMedia('(min-width:761px)').matches) openSection(button);
    });
    button.addEventListener('focus', () => {
      if (window.matchMedia('(min-width:761px)').matches) openSection(button);
    });
  });
})();
</script>


<style>
/* Mobile: masquer toute la barre noire au chargement, garder uniquement le bouton flottant. */
@media (max-width:760px) {
  #admin-sidebar {
    width:0 !important;
    pointer-events:none !important;
    background:transparent !important;
  }
  #admin-sidebar .sidebar-rail {
    width:0 !important;
    flex-basis:0 !important;
    padding:0 !important;
    overflow:visible !important;
    pointer-events:none !important;
  }
  #admin-sidebar .rail-toggle {
    display:none !important;
  }
  #admin-sidebar .mobile-sidebar-toggle {
    display:flex !important;
    pointer-events:auto !important;
    left:5px !important;
    top:8px !important;
    z-index:1102 !important;
    background:#171717 !important;
    color:#fff !important;
  }
  #admin-sidebar .sidebar-panel {
    display:flex !important;
    left:0 !important;
    width:min(285px,85vw) !important;
    transform:translateX(-110%) !important;
    visibility:hidden !important;
    pointer-events:none !important;
    border-radius:0 16px 16px 0;
  }
  #admin-sidebar.mobile-panel-open {
    width:52px !important;
    pointer-events:auto !important;
    background:#111 !important;
  }
  #admin-sidebar.mobile-panel-open .sidebar-rail {
    width:52px !important;
    flex-basis:52px !important;
    padding:56px 3px 10px !important;
    pointer-events:auto !important;
  }
  #admin-sidebar.mobile-panel-open .rail-toggle {
    display:flex !important;
  }
  #admin-sidebar.mobile-panel-open .sidebar-panel {
    left:52px !important;
    width:min(270px,calc(100vw - 52px)) !important;
    transform:translateX(0) !important;
    visibility:visible !important;
    pointer-events:auto !important;
  }
  #admin-sidebar.mobile-sidebar-collapsed {
    width:0 !important;
    pointer-events:none !important;
  }
  #admin-sidebar.mobile-sidebar-collapsed .mobile-sidebar-toggle {
    pointer-events:auto !important;
  }
}
</style>
<script>
(() => {
  const sidebar = document.getElementById('admin-sidebar');
  const toggle = document.getElementById('mobile-sidebar-toggle');
  if (!sidebar || !toggle) return;
  const mobile = () => window.matchMedia('(max-width:760px)').matches;
  function setMenuOpen(open) {
    sidebar.classList.toggle('mobile-panel-open', open);
    sidebar.classList.toggle('mobile-sidebar-collapsed', !open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Masquer le menu' : 'Afficher le menu');
    toggle.title = open ? 'Masquer le menu' : 'Afficher le menu';
    toggle.innerHTML = open
      ? '<span aria-hidden="true">×</span>'
      : '<span aria-hidden="true">☰</span>';
  }
  if (mobile()) setMenuOpen(false);
  toggle.addEventListener('click', () => {
    if (mobile()) setMenuOpen(!sidebar.classList.contains('mobile-panel-open'));
  });
  window.addEventListener('resize', () => {
    if (mobile() && !sidebar.classList.contains('mobile-panel-open')) setMenuOpen(false);
    if (!mobile()) {
      sidebar.classList.remove('mobile-panel-open','mobile-sidebar-collapsed');
      toggle.setAttribute('aria-expanded','false');
    }
  });
})();
</script>


<style>
/* Stabilisation finale du menu mobile : panneau vertical, largeur stable, fermé par défaut. */
@media (max-width:760px) {
  #admin-sidebar .sidebar-panel {
    position:fixed !important;
    top:0 !important;
    bottom:0 !important;
    left:52px !important;
    width:min(268px,calc(100vw - 52px)) !important;
    max-width:none !important;
    height:100dvh !important;
    box-sizing:border-box !important;
    display:flex !important;
    flex-direction:column !important;
    align-items:stretch !important;
    justify-content:flex-start !important;
    padding:18px 14px 22px !important;
    overflow-y:auto !important;
    background:#fff !important;
    border-radius:0 14px 14px 0 !important;
    transform:translateX(-110%) !important;
    visibility:hidden !important;
    pointer-events:none !important;
    z-index:1101 !important;
  }
  #admin-sidebar.mobile-panel-open .sidebar-panel {
    left:52px !important;
    transform:translateX(0) !important;
    visibility:visible !important;
    pointer-events:auto !important;
  }
  #admin-sidebar .side-brand {
    display:flex !important;
    flex-direction:row !important;
    align-items:center !important;
    justify-content:flex-start !important;
    gap:10px !important;
    width:100% !important;
    box-sizing:border-box !important;
    text-align:left !important;
  }
  #admin-sidebar .side-brand-copy {
    display:flex !important;
    flex-direction:column !important;
    align-items:flex-start !important;
    text-align:left !important;
  }
  #admin-sidebar .side-panel-heading {
    display:flex !important;
    align-items:center !important;
    justify-content:space-between !important;
    text-align:left !important;
    width:100% !important;
  }
  #admin-sidebar .side-group.is-expanded {
    display:grid !important;
    grid-template-columns:minmax(0,1fr) !important;
    width:100% !important;
  }
  #admin-sidebar .side-nav {
    display:grid !important;
    grid-template-columns:minmax(0,1fr) !important;
    flex-direction:column !important;
    align-items:stretch !important;
    width:100% !important;
    gap:4px !important;
    padding:4px 0 !important;
  }
  #admin-sidebar .side-nav[hidden] { display:none !important; }
  #admin-sidebar .side-nav a,
  #admin-sidebar .side-nav button {
    display:flex !important;
    width:100% !important;
    min-width:0 !important;
    box-sizing:border-box !important;
    white-space:normal !important;
    text-align:left !important;
    justify-content:flex-start !important;
  }
  #admin-sidebar:not(.mobile-panel-open) .sidebar-panel {
    visibility:hidden !important;
    pointer-events:none !important;
    transform:translateX(-110%) !important;
  }
}
</style>
<script>
(() => {
  const sidebar = document.getElementById('admin-sidebar');
  const toggle = document.getElementById('mobile-sidebar-toggle');
  if (!sidebar || !toggle) return;
  const isMobile = () => window.matchMedia('(max-width:760px)').matches;
  function setOpen(open) {
    sidebar.classList.toggle('mobile-panel-open', open);
    sidebar.classList.toggle('mobile-sidebar-collapsed', !open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
    toggle.title = open ? 'Fermer le menu' : 'Ouvrir le menu';
    toggle.innerHTML = open ? '<span aria-hidden="true">×</span>' : '<span aria-hidden="true">☰</span>';
  }
  if (isMobile()) setOpen(false);
  /* Capture le clic avant les anciens écouteurs pour éviter les doubles bascules. */
  toggle.addEventListener('click', event => {
    if (!isMobile()) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    setOpen(!sidebar.classList.contains('mobile-panel-open'));
  }, true);
  window.addEventListener('resize', () => {
    if (isMobile()) setOpen(false);
    else {
      sidebar.classList.remove('mobile-panel-open','mobile-sidebar-collapsed');
      toggle.setAttribute('aria-expanded','false');
      toggle.innerHTML = '<span aria-hidden="true">☰</span>';
    }
  });
})();
</script>


<style>
/* Uniformiser la hauteur du champ "Nombre de nuits" avec le select de durée. */
#circuit-form [name="duration_nights"] {
  display:block;
  width:100%;
  min-width:0;
  height:48px;
  min-height:48px;
  box-sizing:border-box;
  padding:0 14px;
  border:1px solid #e5dfef;
  border-radius:11px;
  background:#fbfaff;
  color:#202033;
  font:inherit;
  line-height:normal;
  appearance:auto;
}
#circuit-form [name="duration_nights"]:focus {
  outline:2px solid rgba(146,45,32,.18);
  border-color:#922d20;
}
#circuit-form [name="duration_nights"]::-webkit-inner-spin-button,
#circuit-form [name="duration_nights"]::-webkit-outer-spin-button {
  margin:0;
}

<style>
#editor-panel .editor-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:16px}
#editor-panel .editor-heading h2{margin:0}
#manage-circuit-program{white-space:nowrap}
#manage-circuit-program:disabled{opacity:.45;cursor:not-allowed}
</style>
<script>
(()=>{
 const form=document.getElementById('circuit-form');
 const button=document.getElementById('manage-circuit-program');
 if(!form||!button)return;
 const sync=()=>{const id=Number(form.elements.id?.value||0);button.disabled=!id;};
 form.addEventListener('input',sync);
 form.addEventListener('change',sync);
 button.addEventListener('click',()=>{
   const id=Number(form.elements.id?.value||0);
   if(!id)return;
   window.location.href='circuit-pages.php?circuit_id='+encodeURIComponent(String(id));
 });
 const observer=new MutationObserver(sync);
 observer.observe(form,{subtree:true,childList:true,attributes:true});
 sync();
})();
</script>

<style>
/* Sur tablette et mobile, ne garder que le formulaire actif pendant l'édition. */
@media (max-width: 1024px) {
  body:has(#editor-panel:not(.hidden)) #circuits-panel,
  body:has(#editor-panel:not(.hidden)) #circuits-panel ~ .filter-options-panel {
    display: none !important;
  }
  body:has(#editor-panel:not(.hidden)) #editor-panel {
    width: 100%;
    max-width: 100%;
    margin-inline: 0;
  }
}
</style>

<style>
/* Mobile : masquer le rail noir dans toutes les vues du tableau de bord. */
@media (max-width: 760px) {
  .miaradi-global-rail,
  #miaradi-global-rail,
  .miaradi-global-flyout { display: none !important; }
  body { padding-left: 0 !important; }
}
</style>














<style id="miaradi-admin-audit-refactor-v2">
:root{--admin-bg:#f6f7fb;--admin-surface:#fff;--admin-ink:#222431;--admin-muted:#777b8c;--admin-line:#e6e8f0;--admin-accent:#6258d9;--admin-accent-hover:#5147c4;--admin-accent-soft:#efedff;--admin-success:#16856b;--admin-warning:#a96d19;--admin-radius:12px;--admin-shadow:0 2px 5px rgba(30,34,65,.025),0 8px 24px rgba(30,34,65,.035)}
html,body{background:var(--admin-bg)!important;color:var(--admin-ink)!important;font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif!important;font-size:13px;line-height:1.55}
body{min-width:320px}h1,h2,h3,h4{color:var(--admin-ink)!important;letter-spacing:-.025em}p{color:var(--admin-muted)}a{transition:color .16s,background .16s}
.app-shell,.workspace{background:var(--admin-bg)!important;min-width:0}.sidebar,.side-brand{background:#fff!important;box-shadow:none!important}.sidebar{border-right:1px solid var(--admin-line)!important}.side-brand{border-bottom:1px solid var(--admin-line)!important}
.side-label,.eyebrow{color:#85899a!important;letter-spacing:.13em!important;font-size:10px!important;font-weight:800!important}.side-nav a,.side-nav button,.miaradi-global-trigger{border-radius:8px!important;transition:background .16s,color .16s!important}.side-nav a:hover,.side-nav button:hover,.miaradi-global-trigger:hover{background:#f5f5fb!important;color:var(--admin-accent)!important}.side-nav .active,.miaradi-global-trigger.active{background:var(--admin-accent-soft)!important;color:var(--admin-accent)!important}.side-nav .active{box-shadow:inset 3px 0 var(--admin-accent)!important}
.topbar,.top{background:rgba(255,255,255,.96)!important;border-bottom:1px solid var(--admin-line)!important;box-shadow:none!important;backdrop-filter:blur(10px)}.crumb,.breadcrumb{color:#565a69!important;font-weight:700!important}
.content,.wrap{max-width:1680px!important;padding:26px clamp(13px,2.3vw,36px) 52px!important;min-width:0}.page-heading,.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:18px;padding:4px 0 20px!important;margin:0 0 22px!important;border-bottom:1px solid var(--admin-line)!important}.page-heading h1,.heading h1,h1{font-size:clamp(25px,2.4vw,34px)!important;line-height:1.16!important;font-weight:800!important}.page-heading p,.heading p{max-width:700px;font-size:12px!important;line-height:1.7!important;color:var(--admin-muted)!important}
.panel,.kpi,.circuit-card,.page-item,.media-card,.image-card,.crm-list-panel,.crm-table,.table-wrap,.tablewrap,.list,.layout>.panel{background:var(--admin-surface)!important;border:1px solid var(--admin-line)!important;border-radius:var(--admin-radius)!important;box-shadow:var(--admin-shadow)!important}.panel{padding:20px!important}.panel h2,.panel h3{margin-top:0!important}
button,.button,.btn{border-radius:8px!important;font-weight:700!important;box-shadow:none!important;transition:background .16s,border-color .16s,transform .16s!important;max-width:100%}button:not(.secondary):not(.soft),.button:not(.secondary),.btn:not(.secondary):not(.soft){background:var(--admin-accent)!important;border-color:var(--admin-accent)!important;color:#fff!important}button:not(:disabled):hover,.button:hover,.btn:hover{background-color:var(--admin-accent-hover)!important}button.secondary,.button.secondary,.btn.secondary,.btn.soft,.secondary{background:#fff!important;color:#4f5362!important;border:1px solid var(--admin-line)!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{width:100%;max-width:100%;min-width:0;box-sizing:border-box!important;border:1px solid #dfe2eb!important;border-radius:8px!important;background:#fff!important;color:var(--admin-ink)!important;min-height:40px;padding:10px 12px!important;font:inherit!important}textarea{line-height:1.6!important}input:focus,select:focus,textarea:focus{outline:none!important;border-color:#aaa4f3!important;box-shadow:0 0 0 3px rgba(98,88,217,.10)!important}label,.field label{color:#454958!important;font-weight:700!important}.hint,.help,.muted,.kpi-note,.subtitle{color:var(--admin-muted)!important}.notice,.msg{border-radius:9px!important}
.kpi-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:14px!important;margin:0 0 22px!important}.kpi{position:relative!important;display:flex!important;flex-direction:column!important;align-items:flex-start!important;min-width:0!important;min-height:132px!important;padding:17px 18px!important;overflow:hidden!important}.kpi-mark,.kpi-icon{position:static!important;order:0!important;display:flex!important;align-items:center!important;justify-content:center!important;width:34px!important;height:34px!important;flex:0 0 34px!important;margin:0 0 10px auto!important;border-radius:9px!important;background:var(--admin-accent-soft)!important;color:var(--admin-accent)!important;opacity:1!important;font-size:15px!important}.kpi-label{order:1!important;margin:0 0 3px!important;color:var(--admin-muted)!important;font-size:11px!important;line-height:1.4!important;opacity:1!important}.kpi-value{order:2!important;margin:0 0 5px!important;color:var(--admin-ink)!important;font-size:27px!important;line-height:1.15!important;font-weight:800!important}.kpi-note{order:3!important;font-size:10px!important;line-height:1.5!important;opacity:1!important}.kpi:nth-child(2) .kpi-mark,.kpi-icon.green{background:#e4f5ef!important;color:var(--admin-success)!important}.kpi:nth-child(3) .kpi-mark,.kpi-icon.warm{background:#fff3df!important;color:var(--admin-warning)!important}.kpi:nth-child(4) .kpi-mark,.kpi-icon.purple{background:#efedff!important;color:var(--admin-accent)!important}
.circuits-workspace{padding:20px!important;border-radius:14px!important;background:#fff!important;border:1px solid var(--admin-line)!important;box-shadow:var(--admin-shadow)!important}.catalogue-heading{margin-bottom:16px!important}.catalogue-toolbar{gap:10px!important;margin-bottom:17px!important}.catalogue-search{min-width:0!important;overflow:hidden!important}.catalogue-search input{min-width:0!important;border-radius:8px!important}.circuit-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important;gap:15px!important}.circuit-card{min-width:0!important;overflow:hidden!important;border-radius:12px!important;transition:box-shadow .18s!important}.circuit-card:hover,.media-card:hover{box-shadow:0 8px 24px rgba(30,34,65,.075)!important}.circuit-cover{aspect-ratio:16/9!important;overflow:hidden!important;background:#f0f1f6!important}.circuit-cover img,.circuit-cover>img{display:block!important;width:100%!important;height:100%!important;object-fit:cover!important}.circuit-card-body{padding:15px!important}.circuit-card h3{font-size:15px!important;line-height:1.4!important;overflow-wrap:anywhere!important}.circuit-summary{line-height:1.65!important}.circuit-card-footer{border-top:1px solid var(--admin-line)!important;padding-top:12px!important;margin-top:12px!important}.circuit-chip,.pill,.tag,.summary-chip{border-radius:6px!important}.media-grid{gap:14px!important}.media-card{overflow:hidden!important}.preview-wrap,.preview{background:#f4f5fa!important}.tabs,.quote-filter-tabs{border-radius:9px!important}
table{width:100%;border-collapse:separate!important;border-spacing:0!important}th{background:#f7f8fb!important;color:#777b8c!important;font-size:10px!important;text-transform:uppercase;letter-spacing:.06em}td,th{border-bottom:1px solid var(--admin-line)!important;padding:11px 12px!important}.form-actions,.actions,.sticky-save{gap:9px}.grid2,.panel-layout,.fields{min-width:0}img{max-width:100%}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:760px){.content,.wrap{padding:17px 12px 34px!important}.page-heading,.heading{align-items:flex-start!important;flex-direction:column!important;gap:11px!important;padding-bottom:16px!important;margin-bottom:17px!important}.page-heading h1,.heading h1,h1{font-size:26px!important}.panel{padding:14px!important}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important}.kpi{min-height:122px!important;padding:12px!important;border-radius:10px!important}.kpi-mark,.kpi-icon{width:28px!important;height:28px!important;flex-basis:28px!important;margin-bottom:8px!important}.kpi-value{font-size:23px!important}.circuit-grid,.media-grid{grid-template-columns:minmax(0,1fr)!important}.circuits-workspace{padding:11px!important}.catalogue-heading{align-items:flex-start!important;flex-direction:column!important}.catalogue-toolbar{align-items:stretch!important;flex-wrap:wrap!important}.catalogue-search{flex-basis:100%!important;width:100%!important}.form-actions,.actions,.sticky-save{flex-wrap:wrap!important}.topbar{min-height:52px!important}.layout,.panel-layout,.grid2{grid-template-columns:minmax(0,1fr)!important}.sticky-save{position:sticky;bottom:0;background:#fff!important;padding:10px!important;border-top:1px solid var(--admin-line)!important;z-index:10}.tablewrap,.table-wrap{overflow-x:auto!important}.tablewrap table,.table-wrap table{min-width:560px}.miaradi-global-flyout{max-width:calc(100vw - 54px)!important}}
@media(max-width:420px){.kpi-grid{gap:8px!important}.kpi{padding:10px!important}.kpi-value{font-size:21px!important}.page-heading h1,.heading h1,h1{font-size:24px!important}}
</style>
<style id="miaradi-minimal-saas-final-v1">
:root{--m-bg:#f7f7fa;--m-card:#fff;--m-text:#242431;--m-muted:#777889;--m-line:#e8e8ef;--m-brand:#922d20;--m-brand-hover:#762319;--m-brand-soft:#f8eeeb;--m-radius:13px;--m-shadow:0 2px 4px rgba(31,31,49,.025),0 8px 24px rgba(31,31,49,.035)}
html,body{background:var(--m-bg)!important;color:var(--m-text)!important;font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif!important;font-size:13px;line-height:1.55}
body{min-width:320px}h1,h2,h3,h4{color:var(--m-text)!important;letter-spacing:-.025em}p{color:var(--m-muted)}img{max-width:100%}
.app-shell,.workspace,.wrap,.shell{background:var(--m-bg)!important;min-width:0}
.sidebar,.side-brand,.miaradi-global-rail{background:#fff!important;box-shadow:none!important}.sidebar,.miaradi-global-rail{border-right:1px solid var(--m-line)!important}.side-brand{border-bottom:1px solid var(--m-line)!important}
.side-label,.eyebrow{color:#8b8997!important;letter-spacing:.14em!important;font-size:10px!important;font-weight:800!important}
.side-nav a,.side-nav button,.miaradi-global-trigger{border-radius:8px!important;transition:background .16s,color .16s!important}
.side-nav a:hover,.side-nav button:hover,.miaradi-global-trigger:hover{background:#f8f5f4!important;color:var(--m-brand)!important}
.side-nav .active,.miaradi-global-trigger.active{background:var(--m-brand-soft)!important;color:var(--m-brand)!important}
.side-nav .active{box-shadow:inset 3px 0 var(--m-brand)!important}
.topbar,.top,.toolbar{background:rgba(255,255,255,.96)!important;border-bottom:1px solid var(--m-line)!important;box-shadow:none!important;backdrop-filter:blur(10px)}
.crumb,.breadcrumb{color:#565666!important;font-weight:700!important}
.content,.wrap{max-width:1680px!important;padding:26px clamp(13px,2.3vw,36px) 52px!important;min-width:0}
.page-heading,.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:18px;padding:4px 0 20px!important;margin:0 0 22px!important;border-bottom:1px solid var(--m-line)!important}
.page-heading h1,.heading h1,h1{font-size:clamp(25px,2.4vw,34px)!important;line-height:1.16!important;font-weight:800!important}
.page-heading p,.heading p,.intro{max-width:720px;font-size:12px!important;line-height:1.7!important;color:var(--m-muted)!important}
.panel,.kpi,.circuit-card,.page-item,.media-card,.image-card,.crm-list-panel,.crm-table,.table-wrap,.tablewrap,.list,.layout>.panel{background:var(--m-card)!important;border:1px solid var(--m-line)!important;border-radius:var(--m-radius)!important;box-shadow:var(--m-shadow)!important}
.panel{padding:20px!important}.panel h2,.panel h3{margin-top:0!important}
button,.button,.btn{border-radius:8px!important;font-weight:700!important;box-shadow:none!important;transition:background .16s,border-color .16s,transform .16s!important;max-width:100%}
button:not(.secondary):not(.soft),.button:not(.secondary),.btn:not(.secondary):not(.soft){background:var(--m-brand)!important;border-color:var(--m-brand)!important;color:#fff!important}
button:not(:disabled):hover,.button:hover,.btn:hover{background-color:var(--m-brand-hover)!important;border-color:var(--m-brand-hover)!important}
button.secondary,.button.secondary,.btn.secondary,.btn.soft,.secondary{background:#fff!important;color:#51515f!important;border:1px solid var(--m-line)!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{width:100%;max-width:100%;min-width:0;box-sizing:border-box!important;border:1px solid #e0e0e9!important;border-radius:8px!important;background:#fff!important;color:var(--m-text)!important;min-height:40px;padding:10px 12px!important;font:inherit!important}
textarea{line-height:1.6!important}input:focus,select:focus,textarea:focus{outline:none!important;border-color:#c58e83!important;box-shadow:0 0 0 3px rgba(146,45,32,.09)!important}
label,.field label{color:#454553!important;font-weight:700!important}.hint,.help,.muted,.kpi-note,.subtitle{color:var(--m-muted)!important}.notice,.msg{border-radius:9px!important}
.kpi-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:14px!important;margin:0 0 22px!important}
.kpi{position:relative!important;display:flex!important;flex-direction:column!important;align-items:flex-start!important;min-width:0!important;min-height:132px!important;padding:17px 18px!important;overflow:hidden!important}
.kpi-mark,.kpi-icon{position:static!important;order:0!important;display:flex!important;align-items:center!important;justify-content:center!important;width:34px!important;height:34px!important;flex:0 0 34px!important;margin:0 0 10px auto!important;border-radius:9px!important;background:var(--m-brand-soft)!important;color:var(--m-brand)!important;opacity:1!important;font-size:15px!important}
.kpi-label{order:1!important;margin:0 0 3px!important;color:var(--m-muted)!important;font-size:11px!important;line-height:1.4!important;opacity:1!important}
.kpi-value{order:2!important;margin:0 0 5px!important;color:var(--m-text)!important;font-size:27px!important;line-height:1.15!important;font-weight:800!important}
.kpi-note{order:3!important;font-size:10px!important;line-height:1.5!important;opacity:1!important}
.kpi:nth-child(2) .kpi-mark,.kpi-icon.green{background:#e5f5ee!important;color:#16856b!important}.kpi:nth-child(3) .kpi-mark,.kpi-icon.warm{background:#fff3df!important;color:#a96d19!important}.kpi:nth-child(4) .kpi-mark,.kpi-icon.purple{background:#efedff!important;color:#6258d9!important}
.circuits-workspace{padding:20px!important;border-radius:14px!important;background:#fff!important;border:1px solid var(--m-line)!important;box-shadow:var(--m-shadow)!important}
.catalogue-heading{margin-bottom:16px!important}.catalogue-toolbar{gap:10px!important;margin-bottom:17px!important}.catalogue-search{min-width:0!important;overflow:hidden!important}.catalogue-search input{min-width:0!important;border-radius:8px!important}
.circuit-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important;gap:15px!important}
.circuit-card{min-width:0!important;overflow:hidden!important;border-radius:12px!important;transition:box-shadow .18s!important}.circuit-card:hover,.media-card:hover{box-shadow:0 8px 24px rgba(31,31,49,.075)!important}
.circuit-cover{aspect-ratio:16/9!important;overflow:hidden!important;background:#f0f1f5!important}.circuit-cover img,.circuit-cover>img{display:block!important;width:100%!important;height:100%!important;object-fit:cover!important}
.circuit-card-body{padding:15px!important}.circuit-card h3{font-size:15px!important;line-height:1.4!important;overflow-wrap:anywhere!important}.circuit-summary{line-height:1.65!important}.circuit-card-footer{border-top:1px solid var(--m-line)!important;padding-top:12px!important;margin-top:12px!important}
.circuit-chip,.pill,.tag,.summary-chip{border-radius:6px!important}.media-grid{gap:14px!important}.media-card{overflow:hidden!important}.preview-wrap,.preview{background:#f4f4f8!important}
table{width:100%;border-collapse:separate!important;border-spacing:0!important}th{background:#f8f8fb!important;color:#777889!important;font-size:10px!important;text-transform:uppercase;letter-spacing:.06em}td,th{border-bottom:1px solid var(--m-line)!important;padding:11px 12px!important}
.form-actions,.actions,.sticky-save{gap:9px}.grid2,.panel-layout,.fields{min-width:0}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:760px){.content,.wrap{padding:17px 12px 34px!important}.page-heading,.heading{align-items:flex-start!important;flex-direction:column!important;gap:11px!important;padding-bottom:16px!important;margin-bottom:17px!important}.page-heading h1,.heading h1,h1{font-size:26px!important}.panel{padding:14px!important}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:9px!important}.kpi{min-height:122px!important;padding:12px!important;border-radius:10px!important}.kpi-mark,.kpi-icon{width:28px!important;height:28px!important;flex-basis:28px!important;margin-bottom:8px!important}.kpi-value{font-size:23px!important}.circuit-grid,.media-grid{grid-template-columns:minmax(0,1fr)!important}.circuits-workspace{padding:11px!important}.catalogue-heading{align-items:flex-start!important;flex-direction:column!important}.catalogue-toolbar{align-items:stretch!important;flex-wrap:wrap!important}.catalogue-search{flex-basis:100%!important;width:100%!important}.form-actions,.actions,.sticky-save{flex-wrap:wrap!important}.topbar,.top{min-height:52px!important}.layout,.panel-layout,.grid2{grid-template-columns:minmax(0,1fr)!important}.sticky-save,.sticky{position:sticky;bottom:0;background:#fff!important;padding:10px!important;border-top:1px solid var(--m-line)!important;z-index:10}.tablewrap,.table-wrap{overflow-x:auto!important}.tablewrap table,.table-wrap table{min-width:560px}.miaradi-global-flyout{max-width:calc(100vw - 54px)!important}.miaradi-global-rail{z-index:40!important}.miaradi-global-trigger{min-height:42px!important}}
@media(max-width:420px){.kpi-grid{gap:8px!important}.kpi{padding:10px!important}.kpi-value{font-size:21px!important}.page-heading h1,.heading h1,h1{font-size:24px!important}}
</style>
<style id="miaradi-settings-navbar-v1">
.topbar-actions{display:flex;align-items:center;justify-content:flex-end;gap:10px;min-width:0}
.topbar-settings-button{display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px!important;min-height:38px!important;padding:8px 13px!important;border:1px solid var(--line,#e8e8ef)!important;border-radius:9px!important;background:#fff!important;color:var(--ink,#242431)!important;font-size:12px!important;font-weight:700!important;white-space:nowrap!important;box-shadow:none!important}
.topbar-settings-button span:first-child{font-size:16px;color:var(--red,#922D20)}
.topbar-settings-button:hover{background:#f8eeeb!important;border-color:#e8cfc8!important;color:var(--red,#922D20)!important}
@media(max-width:600px){.topbar-settings-button{min-height:35px!important;padding:7px 9px!important;font-size:11px!important;gap:6px!important}.topbar{padding-left:12px!important;padding-right:12px!important}.topbar-left{min-width:0}.crumb{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}}
@media(max-width:390px){.topbar-settings-button span:last-child{max-width:105px;overflow:hidden;text-overflow:ellipsis}}
</style>
<style id="miaradi-all-sections-navbar-v1">
/* Navigation principale déplacée de la barre latérale vers la navbar */
#admin-sidebar.legacy-sidebar,[hidden]#admin-sidebar{display:none!important}
.workspace{margin-left:0!important;width:100%!important;min-width:0!important}
.topbar{position:sticky;top:0;z-index:1000;display:flex!important;align-items:center;gap:18px;min-height:68px;padding:10px 24px!important;background:rgba(255,255,255,.97)!important;border-bottom:1px solid var(--line,#e8e8ef)!important;backdrop-filter:blur(12px)}
.topbar-left{flex:0 0 auto;min-width:max-content}
.admin-topnav{display:flex;align-items:center;gap:5px;flex:1;min-width:0}
.topnav-group{position:relative}
.topnav-trigger{display:inline-flex;align-items:center;gap:9px;min-height:40px;padding:10px 12px;border:1px solid transparent;border-radius:9px;background:transparent;color:var(--ink,#242431);font:inherit;font-size:12px;font-weight:650;white-space:nowrap;cursor:pointer}
.topnav-trigger:hover,.topnav-group.is-open>.topnav-trigger,.topnav-trigger[aria-expanded="true"]{background:#f8eeeb;border-color:#edd8d2;color:var(--red,#922D20)}
.topnav-chevron{font-size:15px;transition:transform .18s ease}
.topnav-group.is-open .topnav-chevron{transform:rotate(180deg)}
.topnav-dropdown{display:none;position:absolute;top:calc(100% + 8px);left:0;z-index:1200;min-width:250px;max-width:min(320px,90vw);padding:7px;background:#fff;border:1px solid var(--line,#e8e8ef);border-radius:12px;box-shadow:0 16px 42px rgba(25,20,35,.13)}
.topnav-group.is-open .topnav-dropdown{display:block}
.admin-topnav .side-nav{display:flex!important;flex-direction:column;gap:3px}
.admin-topnav .side-nav[hidden]{display:flex!important}
.admin-topnav .side-nav a,.admin-topnav .side-nav button{display:flex;align-items:center;gap:10px;width:100%;min-height:40px;padding:10px 12px;border:0;border-radius:8px;background:transparent;color:var(--ink,#242431);text-align:left;text-decoration:none;font:inherit;font-size:12px;font-weight:550;cursor:pointer}
.admin-topnav .side-nav a:hover,.admin-topnav .side-nav button:hover,.admin-topnav .side-nav .active{background:#f8eeeb;color:var(--red,#922D20)}
.admin-topnav .nav-icon{width:18px;flex:0 0 18px;text-align:center}
.topbar-actions{margin-left:auto;flex:0 0 auto}
@media(max-width:850px){
 .topbar{flex-wrap:wrap;gap:8px;padding:10px 12px!important}
 .topbar-left{flex:1}
 .admin-topnav{order:3;flex:1 0 100%;overflow-x:auto;overflow-y:visible;padding:2px 0 4px;gap:4px}
 .topnav-trigger{padding:8px 10px;min-height:36px}
 .topnav-dropdown{position:fixed;top:auto;left:12px;right:12px;max-width:none;max-height:65vh;overflow:auto}
 .topbar-actions{margin-left:auto}
}
@media(max-width:420px){.topnav-trigger{font-size:11px;padding:7px 8px;gap:5px}.topbar{min-height:auto}.topbar-actions .topbar-settings-button span:last-child{max-width:90px}}
</style>
<script id="miaradi-all-sections-navbar-js">
(function(){
 const groups=[...document.querySelectorAll('.topnav-group')];
 groups.forEach(group=>{
   const trigger=group.querySelector('.topnav-trigger');
   trigger.addEventListener('click',event=>{
     event.stopPropagation();
     const open=!group.classList.contains('is-open');
     groups.forEach(other=>{other.classList.remove('is-open');other.querySelector('.topnav-trigger').setAttribute('aria-expanded','false')});
     if(open){group.classList.add('is-open');trigger.setAttribute('aria-expanded','true')}
   });
 });
 document.addEventListener('click',event=>{if(!event.target.closest('.admin-topnav'))groups.forEach(group=>{group.classList.remove('is-open');group.querySelector('.topnav-trigger').setAttribute('aria-expanded','false')})});
 document.addEventListener('keydown',event=>{if(event.key==='Escape')groups.forEach(group=>{group.classList.remove('is-open');group.querySelector('.topnav-trigger').setAttribute('aria-expanded','false')})});
 document.querySelectorAll('.admin-topnav .side-nav a,.admin-topnav .side-nav button').forEach(link=>link.addEventListener('click',()=>{groups.forEach(group=>{group.classList.remove('is-open');group.querySelector('.topnav-trigger').setAttribute('aria-expanded','false')})}));
})();
</script>
<style id="miaradi-navbar-spacing-fix">
/* Navbar continue sur toute la largeur et paramètres près des autres rubriques */
.app-shell{display:block!important;grid-template-columns:minmax(0,1fr)!important;width:100%!important;max-width:none!important;margin:0!important;padding:0!important}
#admin-sidebar.legacy-sidebar{display:none!important;width:0!important;min-width:0!important}
.workspace{display:block!important;grid-column:1/-1!important;width:100%!important;max-width:none!important;margin:0!important;padding:0!important;min-width:0!important}
.topbar{width:100%!important;box-sizing:border-box!important;gap:8px!important;padding-left:24px!important;padding-right:24px!important}
.admin-topnav{flex:0 1 auto!important;min-width:0!important;gap:5px!important}
.topbar-actions{display:flex!important;align-items:center!important;flex:0 0 auto!important;margin-left:0!important}
.topbar-settings-button{white-space:nowrap!important;margin-left:0!important}
@media(max-width:850px){
 .topbar{gap:7px!important;padding-left:12px!important;padding-right:12px!important}
 .admin-topnav{flex:1 0 100%!important;order:3!important}
 .topbar-actions{margin-left:0!important}
}
</style>
<style id="miaradi-navbar-settings-adjacent-v2">
/* Keep catalogue settings alongside the section buttons instead of at the far edge */
.topbar{display:flex!important;flex-wrap:nowrap!important;justify-content:flex-start!important;align-items:center!important;gap:10px!important;padding-inline:24px!important}
.topbar-left{flex:0 0 auto!important;min-width:max-content!important}
.admin-topnav{order:0!important;flex:0 1 auto!important;width:auto!important;min-width:0!important}
.topbar-actions{order:0!important;flex:0 0 auto!important;margin:0!important}
.topbar-settings-button{margin:0!important}
.topbar::after{content:none!important;display:none!important}
@media(max-width:1100px){
 .topbar{flex-wrap:wrap!important;justify-content:flex-start!important;gap:8px!important;padding:10px 14px!important}
 .topbar-left{flex:0 0 auto!important}
 .admin-topnav{order:2!important;flex:1 0 100%!important;width:100%!important;overflow:visible!important}
 .topbar-actions{order:1!important;margin-left:0!important}
 .topnav-group{flex:0 0 auto}
}
@media(max-width:600px){
 .admin-topnav{display:flex!important;flex-wrap:wrap!important;overflow:visible!important}
 .topnav-trigger{white-space:normal!important;max-width:48vw!important}
 .topbar-actions .topbar-settings-button{max-width:100%!important}
}
</style>

<style id="miaradi-navbar-structure-fix">
/* Navbar fix: keep all primary navigation in one aligned row; scroll horizontally if needed. */
html body .workspace > .topbar {
  position: sticky !important;
  top: 0 !important;
  z-index: 1000 !important;
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 8px !important;
  width: 100% !important;
  height: auto !important;
  min-height: 64px !important;
  max-height: none !important;
  box-sizing: border-box !important;
  margin: 0 !important;
  padding: 8px 16px !important;
  overflow: visible !important;
  white-space: nowrap !important;
}
html body .workspace > .topbar > .topbar-left {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  order: 0 !important;
  width: max-content !important;
  min-width: max-content !important;
  height: 40px !important;
  margin: 0 !important;
}
html body .workspace > .topbar > .admin-topnav {
  display: flex !important;
  flex: 0 0 auto !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  align-items: center !important;
  order: 1 !important;
  gap: 6px !important;
  width: max-content !important;
  min-width: max-content !important;
  height: 40px !important;
  margin: 0 !important;
  padding: 0 !important;
  overflow: visible !important;
}
html body .workspace > .topbar > .admin-topnav > .topnav-group {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  height: 40px !important;
  margin: 0 !important;
}
html body .workspace > .topbar .topnav-trigger,
html body .workspace > .topbar .topbar-settings-button {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  justify-content: center !important;
  box-sizing: border-box !important;
  height: 40px !important;
  min-height: 40px !important;
  max-height: 40px !important;
  margin: 0 !important;
  padding: 0 11px !important;
  line-height: 1.2 !important;
  white-space: nowrap !important;
}
html body .workspace > .topbar > .topbar-actions {
  display: flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  order: 2 !important;
  width: max-content !important;
  min-width: max-content !important;
  height: 40px !important;
  margin: 0 !important;
  padding: 0 !important;
}
html body .workspace > .topbar .topnav-group .topnav-dropdown {
  overflow: auto !important;
}
@media (max-width: 1100px) {
  html body .workspace > .topbar {
    flex-wrap: nowrap !important;
    gap: 5px !important;
    padding-left: 10px !important;
    padding-right: 10px !important;
  }
  html body .workspace > .topbar > .admin-topnav {
    flex-wrap: nowrap !important;
    flex: 0 0 auto !important;
    order: 1 !important;
    width: max-content !important;
    min-width: max-content !important;
    overflow: visible !important;
  }
  html body .workspace > .topbar .topnav-trigger,
  html body .workspace > .topbar .topbar-settings-button {
    padding-left: 8px !important;
    padding-right: 8px !important;
    font-size: 11px !important;
  }
}
</style>


<style id="miaradi-navbar-center-all-sections-v2">
/* Centrer réellement la navigation et la conserver visible dans l'administration. */
html body .workspace > .topbar {
  position: sticky !important;
  top: 0 !important;
  z-index: 2000 !important;
  display: grid !important;
  grid-template-columns: minmax(0,1fr) auto minmax(0,1fr) !important;
  align-items: center !important;
  justify-content: stretch !important;
  gap: 12px !important;
  width: 100% !important;
  min-height: 68px !important;
  height: auto !important;
  padding: 10px 22px !important;
  overflow: visible !important;
  box-sizing: border-box !important;
  background: rgba(255,255,255,.98) !important;
}
html body .workspace > .topbar > .topbar-left {
  grid-column: 1 !important;
  justify-self: start !important;
  min-width: 0 !important;
  width: auto !important;
  max-width: 100% !important;
}
html body .workspace > .topbar > .admin-topnav {
  grid-column: 2 !important;
  justify-self: center !important;
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 6px !important;
  width: max-content !important;
  min-width: 0 !important;
  max-width: 100% !important;
  height: auto !important;
  margin: 0 auto !important;
  padding: 0 !important;
  overflow: visible !important;
}
html body .workspace > .topbar > .topbar-actions {
  grid-column: 3 !important;
  justify-self: end !important;
  display: flex !important;
  align-items: center !important;
  justify-content: flex-end !important;
  min-width: 0 !important;
  width: auto !important;
  margin: 0 !important;
}
html body .workspace > .topbar .topnav-group {
  position: relative !important;
  flex: 0 0 auto !important;
}
html body .workspace > .topbar .topnav-trigger,
html body .workspace > .topbar .topbar-settings-button {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  height: 40px !important;
  min-height: 40px !important;
  max-height: 40px !important;
  margin: 0 !important;
  white-space: nowrap !important;
}
html body .workspace > .topbar .topnav-dropdown {
  z-index: 2100 !important;
  max-height: min(65vh, 480px) !important;
  overflow-y: auto !important;
}
/* Le bandeau reste disponible dans toutes les vues/sections de l'administration. */
html body .workspace {
  min-width: 0 !important;
}
@media (max-width: 1250px) {
  html body .workspace > .topbar {
    grid-template-columns: minmax(0,1fr) auto !important;
    gap: 8px !important;
  }
  html body .workspace > .topbar > .topbar-left {
    grid-column: 1 !important;
    grid-row: 1 !important;
  }
  html body .workspace > .topbar > .topbar-actions {
    grid-column: 2 !important;
    grid-row: 1 !important;
  }
  html body .workspace > .topbar > .admin-topnav {
    grid-column: 1 / -1 !important;
    grid-row: 2 !important;
    justify-self: center !important;
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: auto !important;
    overflow-y: visible !important;
    scrollbar-width: thin;
  }
}
@media (max-width: 600px) {
  html body .workspace > .topbar {
    grid-template-columns: minmax(0,1fr) auto !important;
    padding: 9px 12px !important;
    gap: 7px !important;
  }
  html body .workspace > .topbar > .admin-topnav {
    justify-content: flex-start !important;
    width: 100% !important;
  }
  html body .workspace > .topbar .topnav-trigger {
    font-size: 11px !important;
    padding: 0 9px !important;
  }
  html body .workspace > .topbar .topnav-dropdown {
    position: fixed !important;
    top: auto !important;
    left: 12px !important;
    right: 12px !important;
    width: auto !important;
    max-width: none !important;
    max-height: 65vh !important;
  }
}
</style>


<style id="miaradi-mobile-quote-layout-fix">
/* Empêche les règles desktop du CRM de forcer une largeur minimale sur téléphone. */
@media (max-width: 760px) {
  html body .miaradi-admin-navbar ~ .app-shell,
  html body .miaradi-admin-navbar ~ .app-shell > .workspace,
  html body .miaradi-admin-navbar ~ .app-shell .content,
  html body .miaradi-admin-navbar ~ .app-shell #quotes-panel,
  html body .miaradi-admin-navbar ~ .app-shell .crm-layout,
  html body .miaradi-admin-navbar ~ .app-shell .crm-list-panel,
  html body .miaradi-admin-navbar ~ .app-shell .quote-list {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
  }
  html body .miaradi-admin-navbar ~ .app-shell .content {
    margin: 0 !important;
    padding: 14px 10px 32px !important;
  }
  html body .miaradi-admin-navbar ~ .app-shell #quotes-panel {
    padding: 12px 8px !important;
    overflow: visible !important;
  }
  html body .miaradi-admin-navbar ~ .app-shell .crm-layout {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    gap: 10px !important;
    margin: 0 !important;
  }
  html body .miaradi-admin-navbar ~ .app-shell .crm-list-panel {
    padding: 10px 0 !important;
    border-right: 0 !important;
  }
  html body .miaradi-admin-navbar ~ .app-shell .quote-list-item {
    grid-template-columns: 30px minmax(0, 1fr) !important;
    gap: 8px !important;
    padding: 10px 8px !important;
  }
  html body .miaradi-admin-navbar ~ .app-shell .quote-client-meta {
    display: none !important;
  }
}
</style>

<style id="miaradi-dashboard-mobile-fit-final">
/* Ajustement final : le tableau de bord doit utiliser toute la largeur du téléphone. */
@media (max-width: 600px) {
  html, body {
    width: 100% !important;
    max-width: 100% !important;
    overflow-x: hidden !important;
  }
  body .miaradi-admin-navbar ~ .app-shell,
  body .miaradi-admin-navbar ~ .app-shell > .workspace,
  body .miaradi-admin-navbar ~ .app-shell > .workspace > .content,
  body .miaradi-admin-navbar ~ .app-shell #dashboard {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    box-sizing: border-box !important;
  }
  body .miaradi-admin-navbar ~ .app-shell > .workspace > .content {
    padding: 16px 12px 32px !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 9px !important;
    box-sizing: border-box !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi {
    min-width: 0 !important;
    width: 100% !important;
    padding: 12px 9px !important;
    overflow-wrap: anywhere !important;
    box-sizing: border-box !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-label,
  body .miaradi-admin-navbar ~ .app-shell .kpi-note {
    overflow-wrap: anywhere !important;
    word-break: normal !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .panel,
  body .miaradi-admin-navbar ~ .app-shell .circuits-workspace {
    min-width: 0 !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
  }
}
@media (max-width: 360px) {
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid {
    grid-template-columns: minmax(0, 1fr) !important;
  }
}
</style>

<style id="miaradi-dashboard-viewport-width-fix">
/* Mobile: use the viewport width, without a clipped second KPI column. */
@media screen and (max-width: 480px) {
  html, body {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 !important;
    overflow-x: clip !important;
  }
  body .miaradi-admin-navbar,
  body .miaradi-admin-navbar + .app-shell,
  body .miaradi-admin-navbar ~ .app-shell,
  body .miaradi-admin-navbar ~ .app-shell > .workspace,
  body .miaradi-admin-navbar ~ .app-shell .content,
  body .miaradi-admin-navbar ~ .app-shell #dashboard {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    box-sizing: border-box !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .content {
    padding: 18px 12px 36px !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .page-heading {
    min-width: 0 !important;
    width: 100% !important;
    overflow-wrap: anywhere !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    gap: 10px !important;
    box-sizing: border-box !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi {
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .panel,
  body .miaradi-admin-navbar ~ .app-shell .circuits-workspace,
  body .miaradi-admin-navbar ~ .app-shell .circuit-grid {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    box-sizing: border-box !important;
  }
}
</style>

<style id="miaradi-dashboard-two-column-mobile">
/* Requested layout: keep dashboard KPI cards in two columns on mobile. */
@media screen and (max-width: 480px) {
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 9px !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi {
    min-width: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
    min-height: 112px !important;
    padding: 10px 8px !important;
    overflow-wrap: anywhere !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-label {
    font-size: 10px !important;
    line-height: 1.3 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-note {
    font-size: 9px !important;
    line-height: 1.35 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-value {
    font-size: 22px !important;
  }
}
</style>

<style id="miaradi-compact-dashboard-kpis">
@media screen and (max-width: 480px) {
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 8px !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi {
    min-height: 104px !important;
    height: auto !important;
    padding: 9px 8px !important;
    border-radius: 10px !important;
    gap: 5px !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-mark,
  body .miaradi-admin-navbar ~ .app-shell .kpi-icon {
    width: 25px !important;
    height: 25px !important;
    flex-basis: 25px !important;
    margin-bottom: 4px !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-label {
    font-size: 10px !important;
    line-height: 1.25 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-value {
    font-size: 21px !important;
    line-height: 1.1 !important;
    margin-bottom: 2px !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-note {
    font-size: 9px !important;
    line-height: 1.3 !important;
  }
}
</style>

<style id="miaradi-remove-empty-kpi-space">
@media (max-width: 480px) {
  .kpi-grid { grid-template-columns:repeat(2,minmax(0,1fr)) !important; gap:8px !important; }
  .kpi-grid > .kpi {
    position:relative !important;
    min-height:0 !important;
    height:auto !important;
    padding:10px 9px 11px !important;
    gap:0 !important;
  }
  .kpi-grid > .kpi > .kpi-mark,
  .kpi-grid > .kpi > .kpi-icon {
    position:absolute !important;
    top:9px !important;
    right:9px !important;
    left:auto !important;
    width:25px !important;
    height:25px !important;
    min-width:25px !important;
    flex:0 0 25px !important;
    margin:0 !important;
    display:flex !important;
  }
  .kpi-grid > .kpi > .kpi-label { margin:0 32px 3px 0 !important; line-height:1.25 !important; }
  .kpi-grid > .kpi > .kpi-value { margin:2px 0 3px !important; line-height:1.1 !important; }
  .kpi-grid > .kpi > .kpi-note { line-height:1.3 !important; }
}
</style>

<style id="miaradi-dashboard-kpi-match-gallery">
/* Match the compact KPI card style used by the media gallery on phones. */
@media (max-width: 480px) {
  .kpi-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 9px !important;
    align-items: stretch !important;
  }
  .kpi-grid > .kpi {
    display: block !important;
    position: relative !important;
    box-sizing: border-box !important;
    min-width: 0 !important;
    min-height: 0 !important;
    height: auto !important;
    padding: 11px 10px 12px !important;
    border: 1px solid var(--admin-line, #e7e5ee) !important;
    border-radius: 11px !important;
    background: #fff !important;
    color: var(--admin-ink, #292638) !important;
    box-shadow: 0 3px 12px rgba(35, 29, 55, .05) !important;
    overflow: hidden !important;
  }
  .kpi-grid > .kpi:before,
  .kpi-grid > .kpi:after {
    display: none !important;
    content: none !important;
  }
  .kpi-grid > .kpi > .kpi-mark {
    position: absolute !important;
    top: 9px !important;
    right: 9px !important;
    left: auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 26px !important;
    height: 26px !important;
    margin: 0 !important;
    font-size: 13px !important;
    opacity: 1 !important;
    border-radius: 8px !important;
    background: #f8eeeb !important;
    color: var(--admin-accent, #922d20) !important;
  }
  .kpi-grid > .kpi:nth-child(2) > .kpi-mark {
    background: #e4f5ef !important;
    color: #168875 !important;
  }
  .kpi-grid > .kpi:nth-child(3) > .kpi-mark {
    background: #fff3df !important;
    color: #bd7b18 !important;
  }
  .kpi-grid > .kpi:nth-child(4) > .kpi-mark {
    background: #efedff !important;
    color: #6558d9 !important;
  }
  .kpi-grid > .kpi > .kpi-label {
    margin: 0 29px 5px 0 !important;
    padding: 0 !important;
    font-size: 10px !important;
    line-height: 1.35 !important;
    color: var(--admin-muted, #898596) !important;
    overflow-wrap: anywhere !important;
  }
  .kpi-grid > .kpi > .kpi-value {
    margin: 0 0 4px !important;
    font-size: 22px !important;
    line-height: 1.1 !important;
    color: var(--admin-ink, #292638) !important;
  }
  .kpi-grid > .kpi > .kpi-note {
    margin: 0 !important;
    padding: 0 !important;
    font-size: 9px !important;
    line-height: 1.35 !important;
    color: var(--admin-muted, #898596) !important;
    overflow-wrap: anywhere !important;
  }
}
</style>

<style id="miaradi-dashboard-remove-bottom-whitespace-v2">
@media screen and (max-width: 480px) {
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi {
    display: flex !important;
    flex-direction: column !important;
    align-items: flex-start !important;
    justify-content: flex-start !important;
    min-height: 0 !important;
    height: auto !important;
    padding: 9px 9px 10px !important;
    gap: 0 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi > .kpi-mark,
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi > .kpi-icon {
    position: absolute !important;
    top: 8px !important;
    right: 8px !important;
    left: auto !important;
    width: 24px !important;
    height: 24px !important;
    min-width: 24px !important;
    flex: 0 0 24px !important;
    margin: 0 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi > .kpi-label {
    width: calc(100% - 27px) !important;
    margin: 0 0 3px !important;
    padding: 0 !important;
    line-height: 1.25 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi > .kpi-value {
    margin: 0 0 3px !important;
    padding: 0 !important;
    line-height: 1.05 !important;
  }
  body .miaradi-admin-navbar ~ .app-shell .kpi-grid > .kpi > .kpi-note {
    margin: 0 !important;
    padding: 0 !important;
    line-height: 1.25 !important;
    min-height: 0 !important;
  }
}
</style>

<style id="miaradi-admin-account-page-v1">
/* La rubrique Administration devient une page dédiée, sans indicateurs ni raccourcis du tableau de bord. */
#dashboard.account-active > .kpi-grid,
#dashboard.account-active > nav.tabs { display: none !important; }
#dashboard.account-active > .page-heading { margin-bottom: 22px; }
#dashboard.account-active #account-panel {
  display: block;
  max-width: 900px;
  margin-top: 0;
  padding: clamp(22px, 4vw, 36px);
  border-radius: 16px;
}
#dashboard.account-active #account-panel[hidden],
#dashboard.account-active #account-panel.hidden { display: none !important; }
#account-panel > h2 { margin-top: 6px; font-size: clamp(22px, 3vw, 28px); }
#account-panel > p { max-width: 650px; line-height: 1.75; }
#account-panel .account-card {
  display: grid;
  grid-template-columns: 48px minmax(0,1fr) auto;
  align-items: center;
  gap: 18px;
  margin-top: 26px;
  padding: 22px;
  border: 1px solid var(--line);
  border-radius: 14px;
  background: #fcfbfe;
}
#account-panel .account-card-icon {
  width: 46px; height: 46px; display: grid; place-items: center;
  border-radius: 13px; background: #f2edff; color: #7568d8; font-size: 22px;
}
#account-panel .account-card-copy h3 { margin: 0 0 6px; font-size: 15px; }
#account-panel .account-card-copy p { margin: 0; line-height: 1.65; }
#account-panel #account-logout { min-height: 42px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; white-space: nowrap; }
#account-panel #account-logout svg { width: 17px; height: 17px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
@media (max-width: 600px) {
  #dashboard.account-active #account-panel { padding: 20px 15px; }
  #account-panel .account-card { grid-template-columns: 40px minmax(0,1fr); gap: 12px; padding: 16px; }
  #account-panel .account-card-icon { width: 40px; height: 40px; }
  #account-panel .account-card-copy { min-width: 0; }
  #account-panel #account-logout { grid-column: 1 / -1; width: 100%; }
}
</style>


<style id="miaradi-quote-filter-neutral-final">
/* Palette neutre pour les filtres de la boîte de réception des devis. */
html body #quotes-panel .crm-list-panel .quote-filter-tabs button,
html body #quotes-panel .crm-list-panel .quote-filter-tabs button:focus,
html body #quotes-panel .crm-list-panel .quote-filter-tabs button:hover {
  background: #f4f3f8 !important;
  color: #403b4d !important;
  border: 1px solid #e7e4ef !important;
  box-shadow: none !important;
}
html body #quotes-panel .crm-list-panel .quote-filter-tabs button span {
  background: #e8e5f1 !important;
  color: #5d566d !important;
}
html body #quotes-panel .crm-list-panel .quote-filter-tabs button.active {
  background: #eae6fb !important;
  color: #4e438e !important;
  border-color: #d9d1f5 !important;
}
html body #quotes-panel .crm-list-panel .quote-filter-tabs button.active span {
  background: #ffffff !important;
  color: #4e438e !important;
}

/* Nettoyage visuel de la boîte de réception : suppression des cadres imbriqués. */
body{background:#f7f7f9;color:#242833}
.content{max-width:1540px;padding-top:26px}
.page-heading{padding-bottom:16px;border-bottom:1px solid #e7e7eb;margin-bottom:20px}
.kpi-grid{gap:14px;margin-bottom:22px}
.kpi{background:#fff!important;color:#242833!important;border:1px solid #e8e8ed!important;border-radius:12px!important;box-shadow:none!important;min-height:108px}
.kpi-label{color:#5f6470!important;opacity:1!important}
.kpi-value{color:#202431!important}
.kpi-note{color:#747986!important;opacity:1!important}
.panel{background:transparent;border:0;border-radius:0;box-shadow:none;padding:18px 0;margin-top:18px}
.panel h2,.panel h3{color:#242833}
.crm-layout{display:block!important;margin-top:14px!important}
.crm-list-panel{border:0!important;border-radius:0!important;background:transparent!important;box-shadow:none!important;padding:0!important;max-width:none!important}
.crm-list-heading{padding-bottom:10px;border-bottom:1px solid #e8e8ed}
.crm-list,.crm-list-items,.quote-list{border:0!important;box-shadow:none!important;background:transparent!important}
.crm-list-item,.quote-list-item,.quote-item{box-shadow:none!important;border:0!important;border-bottom:1px solid #e9e9ee!important;border-radius:0!important;background:transparent!important}
.crm-list-item:hover,.quote-list-item:hover,.quote-item:hover{background:#f1f1f5!important}
.quote-bulk-toolbar{border:0!important;border-radius:0!important;box-shadow:none!important;background:transparent!important;border-bottom:1px solid #e8e8ed!important}
input,select,textarea{box-shadow:none}
.button,.button.secondary{box-shadow:none}
@media(max-width:760px){.content{padding:20px 16px 40px}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}

</style>

</body>
</html>
