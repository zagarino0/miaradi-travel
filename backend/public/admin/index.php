<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Administration — MIARADI-TRAVEL</title>
<style>
:root{--red:#922D20;--red-dark:#762218;--paper:#f4f1ed;--ink:#24211f;--muted:#827a74;--line:#e2ddd8;--nav:#202733;--nav-muted:#aeb7c3;--white:#fff;--sans:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Arial,sans-serif}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--paper);color:var(--ink);font:14px/1.55 var(--sans)}button,input,select,textarea{font:inherit}button{cursor:pointer;transition:background .18s,border-color .18s,transform .18s,box-shadow .18s}button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible,a:focus-visible{outline:3px solid #c98c7e;outline-offset:2px}a{color:var(--red);text-underline-offset:3px}.hidden{display:none!important}
.app-shell{min-height:100vh;display:grid;grid-template-columns:236px minmax(0,1fr)}.sidebar{background:var(--nav);color:#fff;padding:25px 14px;display:flex;flex-direction:column;gap:26px;min-height:100vh}.side-brand{font-size:18px;letter-spacing:.07em;font-weight:800;padding:0 11px 23px;border-bottom:1px solid #ffffff20}.side-brand span{font-weight:400;color:#c5cbd3}.side-label{padding:0 12px;color:#8591a0;font-size:10px;font-weight:800;letter-spacing:.16em;text-transform:uppercase;margin-bottom:8px}.side-nav{display:grid;gap:5px}.side-nav button,.side-nav a{width:100%;display:flex;align-items:center;gap:12px;text-align:left;border:0;border-radius:7px;padding:12px 13px;background:transparent;color:#d3d9e0;text-decoration:none;font-weight:550}.side-nav button:hover,.side-nav a:hover{background:#ffffff10;color:#fff}.side-nav button.active{background:#922d20;color:#fff;box-shadow:0 4px 12px #0002}.nav-icon{width:18px;text-align:center;font-size:16px;opacity:.9}.side-bottom{margin-top:auto;color:#96a1ae;font-size:11px;padding:12px}
.workspace{min-width:0}.topbar{height:64px;background:#fff;border-bottom:1px solid var(--line);display:flex;align-items:center;justify-content:space-between;padding:0 30px;gap:18px;position:sticky;top:0;z-index:5}.topbar-left{display:flex;align-items:center;gap:15px}.crumb{color:#7d7771;font-size:12px}.topbar-actions{display:flex;align-items:center;gap:12px}.topbar-icon{width:35px;height:35px;display:grid;place-items:center;border:1px solid var(--line);border-radius:50%;color:#5d5a57;background:#fff}.avatar{width:34px;height:34px;display:grid;place-items:center;border-radius:50%;background:#f0ddd5;color:var(--red);font-weight:800}.content{max-width:1600px;margin:auto;padding:28px 30px 60px}.page-heading{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:23px}.eyebrow{font-size:10px;letter-spacing:.16em;text-transform:uppercase;color:var(--red);font-weight:800}.page-heading h1{font-size:29px;line-height:1.2;letter-spacing:-.035em;margin:5px 0 7px}.page-heading p{margin:0;color:var(--muted)}.button{border:1px solid var(--red);border-radius:5px;padding:11px 16px;background:var(--red);color:#fff;font-weight:650;box-shadow:none}.button:hover{background:var(--red-dark);border-color:var(--red-dark);transform:translateY(-1px)}.button:disabled{opacity:.55;cursor:wait;transform:none}.button.secondary{background:#fff;color:var(--ink);border:1px solid #d8d2cc;box-shadow:none}.button.secondary:hover{background:#f7f2ed;border-color:#bba99e;color:var(--red)}
.kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:15px;margin:0 0 22px}.kpi{min-height:118px;border-radius:6px;color:#fff;padding:17px 18px;position:relative;overflow:hidden;box-shadow:0 4px 12px #27211b0d}.kpi:nth-child(1){background:#5d57d9}.kpi:nth-child(2){background:#3296ef}.kpi:nth-child(3){background:#e9a91b}.kpi:nth-child(4){background:#d95c61}.kpi-label{font-size:12px;opacity:.92}.kpi-value{font-size:29px;line-height:1.15;font-weight:800;letter-spacing:-.04em;margin:8px 0 3px}.kpi-note{font-size:11px;opacity:.88}.kpi-mark{position:absolute;right:16px;top:12px;font-size:19px;opacity:.65}
.panel{margin-top:20px;padding:25px;background:#fff;border:1px solid var(--line);border-radius:7px;box-shadow:0 3px 12px #2c201408}.panel h2{font-size:21px;letter-spacing:-.025em;margin:0 0 9px}.panel h3{font-size:18px;margin:0 0 15px}.login{max-width:480px;margin:9vh auto}.field{display:grid;gap:7px;margin:13px 0;font-weight:600}.field input,.field select,.field textarea{width:100%;padding:12px 13px;border:1px solid #d9d3cd;border-radius:3px;background:#fcfaf8;color:var(--ink);font-weight:400}.field input:focus,.field select:focus,.field textarea:focus{outline:0;border-color:var(--red);box-shadow:0 0 0 3px #922d2012}.field textarea{min-height:90px;resize:vertical}.row{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.tabs{display:flex;gap:5px;margin:0 0 20px;padding:0;border-bottom:1px solid var(--line);width:100%;max-width:100%}.tabs button{padding:12px 17px;border:0;border-bottom:3px solid transparent;background:transparent;color:#716963;font-weight:700}.tabs button:hover{background:#eee8e2}.tabs button.active{border-bottom-color:var(--red);color:var(--red);background:transparent}.table-wrap{overflow:auto;border:1px solid var(--line);border-radius:5px;margin-top:18px}table{border-collapse:separate;border-spacing:0;width:100%;min-width:760px;background:#fff}th,td{text-align:left;padding:14px 13px;border-bottom:1px solid #eee9e4;vertical-align:top}th{position:sticky;top:64px;background:#f8f6f3;font-size:10px;letter-spacing:.13em;text-transform:uppercase;color:#756b63;font-weight:800;white-space:nowrap}tbody tr:last-child td{border-bottom:0}tbody tr:hover td{background:#fcfaf8}td{overflow-wrap:anywhere}td strong{font-size:14px;font-weight:750}.status{display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:3px;background:#f2eee9;font-size:11px;font-weight:750;white-space:nowrap}.status-new{background:#fff4dc;color:#8a5a00}.status-progress{background:#edf3fb;color:#245b9e}.status-replied{background:#e9f5ee;color:#237344}.status-closed{background:#eeeae6;color:#655b54}.status-spam{background:#fcebea;color:#a52a24}.notice{min-height:24px;margin:12px 0;color:var(--red);font-weight:600}.actions{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.quote-message{max-width:300px;white-space:pre-wrap;overflow-wrap:anywhere;color:#554b45;line-height:1.55;display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}.quote-status{min-width:155px;max-width:100%;padding:9px 30px 9px 11px;border:1px solid #ded4cc;border-radius:3px;background:#fff;color:var(--ink);font-weight:600}.quote-status[value="new"]{border-color:#e7c37d;background:#fff4dc}.quote-status[value="in_progress"]{border-color:#b8cbea;background:#edf3fb}.quote-status[value="replied"]{border-color:#a9d5ba;background:#e9f5ee}.detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.detail-item{padding:15px 16px;background:#fcfaf8;border:1px solid var(--line);border-radius:5px;min-width:0}.detail-item strong{display:block;font-size:10px;letter-spacing:.12em;text-transform:uppercase;color:#82756c;margin-bottom:7px}.detail-item p{margin:0;white-space:pre-wrap;overflow-wrap:anywhere}.detail-wide{grid-column:1/-1}.hint{font-size:12px;color:var(--muted);font-weight:400}.cover-tools{display:grid;grid-template-columns:minmax(0,1fr) 180px;gap:16px;align-items:start}.cover-preview{width:100%;aspect-ratio:4/3;object-fit:cover;background:#f5efe9;border:1px solid var(--line);border-radius:5px;display:block}.cover-preview-wrap{display:grid;gap:6px}.upload-button{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:11px 15px;border:1px solid var(--red);border-radius:4px;background:var(--red);color:#fff;cursor:pointer;width:max-content;max-width:100%;font-weight:650}.upload-button:hover{background:var(--red-dark)}.cover-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}.upload-progress{font-size:12px;color:var(--muted)}#quote-detail-panel{scroll-margin-top:80px}#quote-reply-form{margin-top:24px!important;padding-top:24px!important;border-top:1px solid var(--line)}#quote-send-reply{min-width:175px}#quote-reply-status{margin-top:12px}.top #logout{flex-shrink:0}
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
</style>
</head>
<body>
<div class="app-shell">
  <aside class="sidebar" id="admin-sidebar">
  <div class="sidebar-rail" aria-label="Navigation principale">
    <button type="button" id="mobile-sidebar-toggle" class="mobile-sidebar-toggle" aria-expanded="false" aria-controls="admin-sidebar-panel" aria-label="Afficher le menu" title="Afficher / masquer le menu"><span aria-hidden="true">☰</span></button>
    <button type="button" class="rail-toggle active" data-rail-section="0" aria-label="Catalogue et médias" title="Catalogue & médias"><span class="rail-icon">▦</span><small>Catalogue</small></button>
    <button type="button" class="rail-toggle" data-rail-section="1" aria-label="Demandes clients" title="Demandes clients"><span class="rail-icon">✉</span><small>Demandes</small></button>
    <button type="button" class="rail-toggle" data-rail-section="2" aria-label="Pages du site à modifier" title="Pages du site à modifier"><span class="rail-icon">✎</span><small>Pages du site</small></button>
    <button type="button" class="rail-toggle" data-rail-section="3" aria-label="Administration" title="Administration"><span class="rail-icon">⚙</span><small>Admin</small></button>
  </div>
  <div class="sidebar-panel" id="admin-sidebar-panel">
    <div class="side-brand"><img src="../../../assets/miaradi-logo.png" alt="" class="side-logo"><span class="side-brand-copy"><strong>MIARADI</strong><small>ESPACE ADMIN</small></span></div>
    <div class="side-panel-heading"><span id="side-panel-title">Catalogue & médias</span><button type="button" id="side-panel-collapse" aria-label="Réduire le panneau">«</button></div>
    <div class="side-group is-expanded" data-section="0" data-title="Catalogue & médias">
      <nav class="side-nav" id="side-section-0">
        <button class="active" data-tab="circuits"><span class="nav-icon">▦</span> Catalogue des circuits</button>
        <a href="circuit-pages.php"><span class="nav-icon">▤</span> Pages détaillées des circuits</a>
        <a href="gallery.php"><span class="nav-icon">▧</span> Galerie médias</a>
      </nav>
    </div>
    <div class="side-group" data-section="1" data-title="Demandes clients">
      <nav class="side-nav" id="side-section-1" hidden>
        <button data-tab="quotes"><span class="nav-icon">✉</span> Demandes de devis</button>
      </nav>
    </div>
    <div class="side-group" data-section="2" data-title="Pages du site à modifier">
      <nav class="side-nav" id="side-section-2" hidden>
        <a href="content.php"><span class="nav-icon">⌂</span> Page d’accueil</a>
        <a href="about-content.php"><span class="nav-icon">✎</span> Page À propos</a>
        <a href="engagement-pages.php"><span class="nav-icon">♡</span> Pages des engagements</a>
        <a href="footer-partners.php"><span class="nav-icon">♧</span> Partenaires du pied de page</a>
        <a href="privacy-policy.php"><span class="nav-icon">▤</span> Politique de confidentialité</a>
      </nav>
    </div>
    <div class="side-group" data-section="3" data-title="Administration">
      <nav class="side-nav" id="side-section-3" hidden>
        <button type="button" id="site-management-shortcut"><span class="nav-icon">⚙</span> Paramètres du catalogue</button>
        <a href="users.php"><span class="nav-icon">♙</span> Utilisateurs et rôles</a>
        <button type="button" data-tab="account"><span class="nav-icon">♙</span> Mon compte</button>
      </nav>
    </div>
    <div class="side-bottom">MIARADI-TRAVEL<br>Administration sécurisée</div>
  </div>
</aside>
  <div class="workspace"><header class="topbar"><div class="topbar-left"><span class="crumb"><strong id="breadcrumb-current">Tableau de bord</strong></span></div><div class="topbar-actions"></div></header><div class="content"><div class="page-heading"><div><div class="eyebrow">Vue d’ensemble</div><h1>Tableau de bord</h1><p class="muted">Suivez le catalogue et les demandes de voyage MIARADI.</p></div></div>
  <section id="admin-startup-status" role="status" style="margin:28px 30px;padding:18px 20px;background:#fff;border:1px solid var(--line);border-radius:7px;color:var(--muted)">
  <strong style="display:block;color:var(--ink);margin-bottom:5px">Ouverture de l’espace administrateur…</strong>
  <span id="admin-startup-message">Vérification de la session sécurisée et connexion à l’API.</span>
  <button id="admin-startup-retry" class="button secondary" type="button" style="display:none;margin-top:12px">Réessayer</button>
</section>
<main id="dashboard" class="hidden">
    <section class="kpi-grid" aria-label="Indicateurs du site"><article class="kpi"><span class="kpi-mark">▦</span><div class="kpi-label">Circuits au catalogue</div><div class="kpi-value" id="kpi-circuits">—</div><div class="kpi-note" id="kpi-circuits-note">Chargement des données</div></article><article class="kpi"><span class="kpi-mark">✉</span><div class="kpi-label">Demandes de devis</div><div class="kpi-value" id="kpi-quotes">—</div><div class="kpi-note">Demandes enregistrées en base</div></article><article class="kpi"><span class="kpi-mark">◷</span><div class="kpi-label">À traiter</div><div class="kpi-value" id="kpi-pending">—</div><div class="kpi-note">Nouvelles demandes et en cours</div></article><article class="kpi"><span class="kpi-mark">✓</span><div class="kpi-label">Clients contactés</div><div class="kpi-value" id="kpi-replied">—</div><div class="kpi-note">Réponses enregistrées</div></article></section>
    <nav class="tabs"><button class="active" data-tab="circuits">Catalogue des circuits</button><button data-tab="quotes">Demandes de devis</button></nav>
    <section class="panel hidden" id="account-panel"><div class="eyebrow">Espace personnel</div><h2>Mon compte</h2><p class="muted">Gérez votre session d’administration MIARADI-TRAVEL.</p><div class="account-card" style="margin-top:18px;padding:20px;border:1px solid var(--line);border-radius:12px;background:#fff"><h3>Session administrateur</h3><p class="muted">Votre session est actuellement authentifiée.</p><button class="button" type="button" id="account-logout"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg> Déconnexion</button></div></section>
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
          <div class="quote-list" id="quotes-list" aria-live="polite"></div>
        </div>
        <section class="panel quote-conversation hidden" id="quote-detail-panel" aria-labelledby="quote-detail-title"><div class="actions" style="justify-content:space-between;align-items:center"><h2 id="quote-detail-title">Détail de la demande</h2><button class="button secondary" id="close-quote-detail" type="button">Fermer</button></div><div id="quote-detail-content"></div><form id="quote-reply-form" style="margin-top:20px;border-top:1px solid var(--line);padding-top:18px"><h3>Répondre au client</h3><label class="field">Objet de l’e-mail<input id="quote-reply-subject" name="subject" required maxlength="200" value="Votre demande de voyage — MIARADI-TRAVEL"></label><label class="field">Message<textarea id="quote-reply-message" name="message" required maxlength="10000" rows="8" placeholder="Rédigez votre réponse au client…"></textarea></label><div class="actions"><button class="button" id="quote-send-reply" type="submit">Envoyer la réponse</button><span class="hint">Le statut et la date ne changent que si le serveur de messagerie accepte l’envoi.</span></div><p class="notice" id="quote-reply-status" role="status"></p></form><div class="actions" style="margin-top:18px"><button class="button secondary" id="quote-detail-close-status" type="button">Clôturer la demande</button></div></section>
      </div>
    </section>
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
      $('#kpi-circuits').textContent = circuits.length;
      $('#kpi-circuits-note').textContent = circuits.filter(c => Boolean(c.is_published)).length + ' publié(s) · ' + circuits.filter(c => !Boolean(c.is_published)).length + ' brouillon(s)';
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
    const clientHeader = '<div class="quote-client-header"><span class="quote-avatar">'+esc(initials)+'</span><div><strong>'+esc(q.full_name || 'Client')+'</strong><a href="mailto:'+esc(q.email || '')+'">'+esc(q.email || 'E-mail non renseigné')+'</a></div><div class="quote-client-meta">'+quoteStatusBadge(q.status)+'<br>'+esc(q.traveler_count ?? '—')+' voyageur(s)</div></div>';
    const detailGrid = '<div class="detail-grid">' + fields.filter(([label]) => !['Nom du client','Adresse e-mail','Message du client','Dernière réponse envoyée'].includes(label)).map(([label,value,wide]) => '<div class="detail-item '+(wide?'detail-wide':'')+'"><strong>'+esc(label)+'</strong><p>'+esc(value)+'</p></div>').join('') + '<div class="detail-item"><strong>Statut actuel</strong><p>'+quoteStatusBadge(q.status)+'</p><p class="hint">Le statut évolue automatiquement selon le traitement de la demande.</p></div></div>';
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
      return '<button type="button" class="quote-list-item '+(active?'active':'')+'" data-detail="'+Number(q.id)+'" aria-pressed="'+Boolean(active)+'"><span class="quote-avatar">'+esc(quoteInitials(q.full_name))+'</span><span class="quote-list-copy"><span class="quote-list-top"><strong>'+esc(q.full_name || 'Client')+'</strong><span class="quote-list-date">'+esc(formatQuoteDate(q.created_at))+'</span></span><span class="quote-list-circuit">'+esc(q.circuit_title_fr || q.circuit_title_en || 'Voyage sur mesure')+'</span><span class="quote-list-message">'+esc(q.message || 'Aucun message')+'</span><span class="quote-list-bottom">'+quoteStatusBadge(q.status)+'<span class="hint">'+esc(q.preferred_language === 'en' ? 'EN' : 'FR')+'</span></span></span></button>';
    }).join('') || '<div class="quote-empty"><strong>'+(quoteRequests.length?'Aucun résultat':'Votre boîte de réception est vide')+'</strong>'+(quoteRequests.length?'Essayez un autre filtre ou un autre terme de recherche.':'Les nouvelles demandes de devis apparaîtront ici.')+'</div>';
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
    const title=account?'Mon compte':quotes?'Demandes de devis':'Catalogue des circuits';
    $('#breadcrumb-current').textContent=title;
    document.querySelector('.page-heading h1').textContent=title;
    document.querySelector('.page-heading .eyebrow').textContent=account?'Espace personnel':quotes?'Service clientèle':'Vue d’ensemble';
    $('#account-panel').classList.toggle('hidden',!account);
    $('#circuits-panel').classList.toggle('hidden',quotes||account);
    $('#quotes-panel').classList.toggle('hidden',!quotes);
    $('#filter-options-panel').classList.add('hidden'); $('#site-management-shortcut').classList.remove('active'); $('#editor-panel').classList.add('hidden'); $('#quote-detail-panel').classList.add('hidden');
    if(quotes) await loadQuotes(); else if(!account) await loadCircuits();
  }));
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
</script></body>
</html>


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

<style id="admin-design-harmony">
/* MIARADI admin — harmonisation visuelle, sans toucher aux comportements métier */
:root{--admin-red:#922D20;--admin-red-dark:#762218;--admin-paper:#FBF8F5;--admin-ink:#29231f;--admin-muted:#827a75;--admin-line:#e9e1dc;--admin-surface:#fff;--admin-radius:14px}
body{background:var(--admin-paper)}
.page-heading,.catalogue-heading{gap:18px}
.page-heading h1,.catalogue-heading h1{line-height:1.2}
.panel,.kpi,.circuit-card,.crm-list-panel,.crm-detail-panel{border-radius:var(--admin-radius)!important}
.panel{border-color:var(--admin-line)!important;box-shadow:0 5px 20px rgba(52,35,24,.045)!important}
button.button,button.btn,.button:not(.secondary){border-radius:9px}
input:not([type=checkbox]):not([type=radio]),select,textarea{border-radius:9px}
.tabs{gap:8px;flex-wrap:wrap}
@media(max-width:760px){
 .content{padding:18px 12px 36px!important}
 .page-heading{align-items:stretch;flex-direction:column;gap:12px;margin-bottom:18px}
 .page-heading h1{font-size:clamp(23px,6vw,29px)}
 .kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
 .panel{padding:16px!important}
 .catalogue-toolbar{gap:9px;flex-wrap:wrap}
 .circuit-grid{grid-template-columns:minmax(0,1fr)!important}
}
@media(max-width:390px){.kpi-grid{grid-template-columns:minmax(0,1fr)}}
</style>


<style id="miaradi-admin-redesign-v2">
/* MIARADI Admin — refonte visuelle globale, conserve les IDs et le JavaScript métier */
:root{
 --ink:#25211f;--muted:#817873;--line:#e9e1db;--paper:#f7f4f1;--surface:#fff;
 --brand:#922d20;--brand-dark:#762218;--brand-soft:#f8eae6;--lavender:#eee9ff;
 --shadow:0 12px 34px rgba(46,31,22,.055);--radius:18px;
}
html,body{min-height:100%;background:var(--paper)!important;color:var(--ink)}
body{font-family:Inter,"Segoe UI",system-ui,sans-serif!important;font-size:14px;line-height:1.55}
button,input,select,textarea{font:inherit}
button{cursor:pointer;transition:background .18s ease,border-color .18s ease,transform .18s ease,box-shadow .18s ease}
button:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid rgba(146,45,32,.22);outline-offset:2px}
.sidebar{box-shadow:8px 0 28px rgba(30,20,16,.045)!important}
.sidebar-rail{background:#211d1b!important;border-right:1px solid rgba(255,255,255,.08)}
.rail-toggle{border-radius:12px!important;margin:4px 7px!important;min-height:62px}
.rail-toggle.active{background:var(--brand)!important;box-shadow:0 6px 16px rgba(146,45,32,.25)}
.rail-icon{font-size:20px!important}
.sidebar-panel{background:#fff!important;border-right:1px solid var(--line)!important}
.side-brand{padding:23px 18px!important;border-bottom:1px solid var(--line)}
.side-logo{border-radius:12px!important;background:#fff;box-shadow:0 2px 9px rgba(0,0,0,.06)}
.side-brand-copy strong{font-size:15px;letter-spacing:.08em}
.side-panel-heading{padding:18px 16px 10px!important;color:#9a8b83!important;text-transform:uppercase;font-size:10px;letter-spacing:.12em;font-weight:800}
.side-nav{padding:6px 10px 14px!important;gap:5px!important}
.side-nav button,.side-nav a{border-radius:10px!important;padding:11px 12px!important;min-height:42px;transition:all .18s ease}
.side-nav button:hover,.side-nav a:hover{background:#f8f1ed!important;color:var(--brand)!important}
.side-nav button.active{background:var(--brand-soft)!important;color:var(--brand)!important;font-weight:750}
.nav-icon{width:22px;display:inline-flex;align-items:center;justify-content:center}
.side-bottom{border-top:1px solid var(--line)!important;color:#a1948c!important;padding:16px!important}
.workspace{min-width:0;background:var(--paper)!important}
.topbar{height:70px!important;min-height:70px;padding:0 clamp(18px,3vw,42px)!important;background:rgba(255,255,255,.94)!important;border-bottom:1px solid var(--line)!important;box-shadow:0 3px 12px rgba(35,24,18,.025)!important;backdrop-filter:blur(14px)}
.crumb{font-size:13px!important;color:var(--muted)!important}
.crumb strong{color:var(--ink)!important;font-weight:750}
.content{max-width:1700px;margin:0 auto;padding:30px clamp(16px,3vw,42px) 60px!important}
.page-heading{margin:0 0 26px!important;padding:0 0 23px;border-bottom:1px solid var(--line);align-items:flex-end!important}
.page-heading .eyebrow,.catalogue-heading .eyebrow{font-size:10px!important;letter-spacing:.19em!important;font-weight:850!important;color:var(--brand)!important;margin-bottom:8px}
.page-heading h1{font-size:clamp(28px,3vw,38px)!important;letter-spacing:-.045em!important;line-height:1.12!important;margin:0 0 8px!important;color:var(--ink)!important}
.page-heading .muted,.page-heading p{font-size:14px;color:var(--muted)!important;max-width:650px}
#admin-startup-status{margin:0 0 22px!important;border-radius:var(--radius)!important;box-shadow:var(--shadow);padding:22px 24px!important}
.kpi-grid{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:16px!important;margin:0 0 26px!important}
.kpi{position:relative!important;overflow:hidden!important;background:var(--surface)!important;border:1px solid var(--line)!important;border-radius:var(--radius)!important;padding:22px!important;box-shadow:var(--shadow)!important;min-width:0}
.kpi:after{content:"";position:absolute;right:-22px;top:-30px;width:96px;height:96px;border-radius:50%;background:var(--brand-soft);opacity:.8}
.kpi-mark{position:relative;z-index:1;display:flex!important;width:40px;height:40px;align-items:center;justify-content:center;border-radius:12px!important;background:var(--brand-soft)!important;color:var(--brand)!important;font-size:19px!important;margin-bottom:18px}
.kpi-label{color:var(--muted)!important;font-size:12px!important;font-weight:650!important}
.kpi-value{font-size:34px!important;line-height:1.1!important;letter-spacing:-.05em!important;font-weight:800!important;color:var(--ink)!important;margin:7px 0}
.kpi-note{font-size:11px!important;color:#a09690!important;line-height:1.45}
.tabs{display:flex!important;gap:8px!important;flex-wrap:wrap;margin:0 0 18px!important;padding:5px!important;background:#eee9e4!important;border-radius:13px!important;width:max-content;max-width:100%}
.tabs button{border:0!important;background:transparent!important;border-radius:9px!important;padding:11px 16px!important;color:#766c66!important;font-weight:700!important}
.tabs button.active{background:#fff!important;color:var(--brand)!important;box-shadow:0 2px 8px rgba(40,25,15,.07)!important}
.panel{background:var(--surface)!important;border:1px solid var(--line)!important;border-radius:var(--radius)!important;box-shadow:var(--shadow)!important;padding:24px!important;margin:0 0 22px!important;min-width:0}
.catalogue-heading{display:flex!important;align-items:flex-start!important;justify-content:space-between!important;gap:20px!important;margin-bottom:22px!important}
.catalogue-heading h2{font-size:clamp(22px,2.2vw,29px)!important;line-height:1.2!important;letter-spacing:-.035em!important;color:var(--ink)!important;margin:0 0 7px!important}
.catalogue-heading p,.muted{color:var(--muted)!important}
.actions{display:flex;align-items:center;gap:9px;flex-wrap:wrap}
.button,.btn{border-radius:10px!important;min-height:42px!important;padding:10px 16px!important;font-weight:750!important;box-shadow:none!important}
.button:not(.secondary),.btn:not(.secondary){background:var(--brand)!important;border-color:var(--brand)!important;color:white!important}
.button:not(.secondary):hover,.btn:not(.secondary):hover{background:var(--brand-dark)!important;transform:translateY(-1px);box-shadow:0 7px 18px rgba(146,45,32,.16)!important}
.button.secondary,.btn.secondary{background:#fff!important;color:#5e544f!important;border:1px solid var(--line)!important}
.button.secondary:hover,.btn.secondary:hover{background:#faf5f1!important;border-color:#d9c8bf!important}
.catalogue-toolbar{display:grid!important;grid-template-columns:minmax(180px,1fr) auto auto!important;gap:12px!important;align-items:center!important;margin-bottom:20px!important}
.catalogue-search,.catalogue-filter{min-height:46px!important;border:1px solid var(--line)!important;border-radius:12px!important;background:#fcfaf8!important}
.catalogue-search:focus-within,.catalogue-filter:focus-within{border-color:#cda59a!important;box-shadow:0 0 0 3px rgba(146,45,32,.07)}
.catalogue-search input,.catalogue-filter select{background:transparent!important;border:0!important;min-height:44px!important}
.catalogue-count{white-space:nowrap;color:var(--muted)!important;font-size:12px!important}
.circuit-grid{gap:18px!important}
.circuit-card{border:1px solid var(--line)!important;border-radius:17px!important;overflow:hidden!important;background:#fff!important;box-shadow:0 4px 18px rgba(40,25,15,.035)!important;transition:transform .2s ease,box-shadow .2s ease!important}
.circuit-card:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(40,25,15,.09)!important}
.circuit-card img{width:100%;object-fit:cover}
.circuit-card-body{padding:17px!important}
.circuit-card h3{font-size:16px!important;line-height:1.35!important;letter-spacing:-.02em!important}
.circuit-card-footer{padding:13px 16px!important;border-top:1px solid #f0eae5!important;gap:8px!important}
.circuit-card-footer button{min-height:34px!important;padding:7px 11px!important;border-radius:8px!important}
.field{gap:7px!important;color:#4a403b!important;font-size:12px!important;font-weight:700!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{border:1px solid #e5dcd6!important;border-radius:10px!important;background:#fdfbf9!important;color:var(--ink)!important;min-height:43px;padding:10px 12px!important;box-shadow:none!important}
textarea{min-height:100px}
input:focus,select:focus,textarea:focus{border-color:#cda59a!important;box-shadow:0 0 0 3px rgba(146,45,32,.07)!important;outline:0!important}
.notice{border-radius:12px!important}
.crm-list-panel,.crm-detail-panel{border:1px solid var(--line)!important;border-radius:var(--radius)!important;background:#fff!important}
.quote-list-item{border-radius:12px!important}
.quote-list-item:hover{background:#faf5f1!important}
.hidden{display:none!important}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.catalogue-toolbar{grid-template-columns:minmax(0,1fr) auto!important}.catalogue-count{grid-column:1/-1}}
@media(max-width:760px){
 .topbar{height:auto!important;min-height:58px;padding:12px 15px!important}
 .content{padding:22px 12px 42px!important}
 .page-heading{align-items:flex-start!important;padding-bottom:18px;margin-bottom:20px!important}
 .page-heading h1{font-size:28px!important}
 .kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important;margin-bottom:20px!important}
 .kpi{padding:15px!important;border-radius:14px!important}
 .kpi-mark{width:34px;height:34px;margin-bottom:12px}
 .kpi-value{font-size:28px!important}
 .kpi-note{font-size:10px!important}
 .tabs{width:100%;display:grid!important;grid-template-columns:1fr 1fr}
 .tabs button{padding:10px 7px!important;font-size:12px!important}
 .panel{padding:16px!important;border-radius:15px!important}
 .catalogue-heading{flex-direction:column!important;align-items:stretch!important;gap:14px!important}
 .catalogue-heading .actions,.catalogue-heading .button{width:100%}
 .catalogue-toolbar{display:flex!important;flex-direction:column!important;align-items:stretch!important}
 .catalogue-search,.catalogue-filter{width:100%;box-sizing:border-box}
 .catalogue-count{white-space:normal}
 .circuit-grid{grid-template-columns:minmax(0,1fr)!important;gap:13px!important}
 .circuit-card{border-radius:14px!important}
}
@media(max-width:390px){.kpi-grid{grid-template-columns:minmax(0,1fr)!important}.kpi{display:grid;grid-template-columns:40px 1fr;column-gap:12px}.kpi-mark{grid-row:1/4;margin:0}.kpi-label,.kpi-value,.kpi-note{grid-column:2}}
</style>


<style id="miaradi-zenith-inspired-v1">
/* Dashboard inspiration: clean SaaS admin layout, adapted to MIARADI and existing business workflows */
:root{--ink:#25232b;--muted:#85828f;--line:#e9e8ee;--paper:#f7f7fa;--surface:#fff;--brand:#922d20;--brand-soft:#f8ece8;--radius:14px;--shadow:0 1px 2px rgba(25,20,30,.035),0 5px 18px rgba(25,20,30,.035)}
html,body{background:var(--paper)!important;color:var(--ink)!important}
.app-shell{min-height:100vh;background:var(--paper)!important}
.sidebar{flex:0 0 238px!important;width:238px!important;background:#fff!important;border-right:1px solid var(--line)!important;box-shadow:none!important;overflow-y:auto!important;overflow-x:hidden!important}
.sidebar-rail{display:none!important}
.sidebar-panel{display:flex!important;flex:1 1 auto!important;width:100%!important;min-width:0!important;max-width:none!important;position:static!important;transform:none!important;visibility:visible!important;opacity:1!important;overflow:visible!important;background:#fff!important;border:0!important;box-shadow:none!important;flex-direction:column!important}
.side-brand{display:flex!important;align-items:center!important;gap:10px!important;padding:20px 17px!important;min-height:72px!important;border-bottom:1px solid #f0eff3!important}
.side-logo{width:34px!important;height:34px!important;object-fit:contain!important;border-radius:9px!important;box-shadow:none!important}
.side-brand-copy{display:flex!important;flex-direction:column!important;gap:1px!important}
.side-brand-copy strong{font-size:14px!important;letter-spacing:.08em!important;color:#28252d!important}
.side-brand-copy small{font-size:9px!important;letter-spacing:.12em!important;color:#9a97a2!important}
.side-panel-heading{padding:18px 16px 6px!important;border:0!important;color:#aaa7b0!important;font-size:9px!important;letter-spacing:.13em!important;text-transform:uppercase!important;font-weight:800!important}
#side-panel-collapse{display:none!important}
.side-group{display:block!important;margin:0!important}
.side-nav,.side-nav[hidden]{display:flex!important;flex-direction:column!important;gap:3px!important;padding:4px 10px 12px!important}
.side-nav button,.side-nav a{display:flex!important;align-items:center!important;gap:11px!important;width:100%!important;min-height:39px!important;padding:9px 10px!important;border:0!important;border-radius:8px!important;background:transparent!important;color:#605d67!important;text-decoration:none!important;text-align:left!important;font-size:12px!important;font-weight:550!important;white-space:normal!important}
.side-nav button:hover,.side-nav a:hover{background:#f7f6f8!important;color:var(--brand)!important}
.side-nav button.active{background:#f1f0f3!important;color:#27242c!important;font-weight:750!important}
.nav-icon{flex:0 0 18px!important;width:18px!important;color:#8b8793!important;font-size:15px!important}
.side-bottom{margin-top:auto!important;padding:16px!important;border-top:1px solid #f0eff3!important;background:#fff!important;color:#97939d!important;font-size:10px!important;line-height:1.6!important}
.workspace{min-width:0!important;background:var(--paper)!important}
.topbar{height:64px!important;min-height:64px!important;display:flex!important;align-items:center!important;justify-content:space-between!important;padding:0 28px!important;background:rgba(255,255,255,.96)!important;border-bottom:1px solid var(--line)!important;box-shadow:none!important}
.crumb{font-size:12px!important;color:#77737f!important}
.crumb strong{font-weight:700!important;color:#393641!important}
.topbar-actions:empty{display:block!important;min-width:1px}
.content{max-width:none!important;padding:27px 28px 48px!important}
.page-heading{padding:0!important;margin:0 0 22px!important;border:0!important;align-items:flex-start!important}
.page-heading .eyebrow{font-size:9px!important;letter-spacing:.14em!important;color:#a39eaa!important;font-weight:800!important;margin-bottom:5px!important}
.page-heading h1{font-size:27px!important;letter-spacing:-.04em!important;line-height:1.25!important;color:#292630!important;margin:0 0 5px!important}
.page-heading p{font-size:12px!important;color:#898592!important;margin:0!important}
#admin-startup-status{margin:0 0 20px!important;padding:17px 20px!important;border:1px solid var(--line)!important;border-radius:13px!important;box-shadow:var(--shadow)!important}
.kpi-grid{grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:13px!important;margin:0 0 22px!important}
.kpi{min-height:130px!important;padding:17px!important;border:1px solid #e9e8ed!important;border-radius:14px!important;box-shadow:var(--shadow)!important;background:#fff!important}
.kpi:after{display:none!important}
.kpi-mark{float:right!important;width:33px!important;height:33px!important;margin:0!important;border-radius:10px!important;background:#f8ece8!important;color:var(--brand)!important;font-size:16px!important}
.kpi:nth-child(2) .kpi-mark{background:#e8f5f4!important;color:#268f86!important}
.kpi:nth-child(3) .kpi-mark{background:#fff5df!important;color:#b77b19!important}
.kpi:nth-child(4) .kpi-mark{background:#edf1fb!important;color:#526fa9!important}
.kpi-label{font-size:11px!important;color:#77737f!important;font-weight:550!important;max-width:calc(100% - 40px)}
.kpi-value{font-size:29px!important;letter-spacing:-.04em!important;margin:8px 0 4px!important;color:#24212a!important}
.kpi-note{font-size:10px!important;color:#9894a0!important}
.tabs{width:max-content!important;max-width:100%!important;margin:0 0 16px!important;padding:4px!important;gap:3px!important;background:#efedf2!important;border-radius:10px!important}
.tabs button{min-height:34px!important;padding:8px 13px!important;border-radius:7px!important;font-size:11px!important;color:#77737f!important}
.tabs button.active{background:#fff!important;color:#302c36!important;box-shadow:0 1px 3px rgba(20,15,25,.08)!important}
.panel{padding:20px!important;margin:0 0 18px!important;background:#fff!important;border:1px solid #e9e8ed!important;border-radius:14px!important;box-shadow:var(--shadow)!important}
.catalogue-heading{align-items:center!important;margin-bottom:18px!important}
.catalogue-heading .eyebrow{font-size:9px!important;letter-spacing:.14em!important;color:#a39eaa!important;margin-bottom:5px!important}
.catalogue-heading h2{font-size:21px!important;letter-spacing:-.035em!important;color:#292630!important;margin:0 0 5px!important}
.catalogue-heading p{font-size:11px!important;color:#898592!important}
.button,.btn{min-height:37px!important;padding:9px 13px!important;border-radius:9px!important;font-size:11px!important;font-weight:700!important}
.button:not(.secondary),.btn:not(.secondary){background:var(--brand)!important;border-color:var(--brand)!important}
.catalogue-toolbar{grid-template-columns:minmax(160px,1fr) auto auto!important;gap:10px!important;margin-bottom:17px!important}
.catalogue-search,.catalogue-filter{min-height:42px!important;border:1px solid #e9e7ed!important;border-radius:10px!important;background:#fbfafc!important}
.catalogue-search input,.catalogue-filter select{min-height:40px!important;font-size:11px!important}
.catalogue-filter{padding:0 10px!important;gap:9px!important}
.catalogue-filter span,.catalogue-count{font-size:10px!important;color:#898592!important}
.circuit-grid{gap:14px!important}
.circuit-card{border:1px solid #e9e8ed!important;border-radius:13px!important;box-shadow:var(--shadow)!important}
.circuit-card:hover{transform:translateY(-2px)!important;box-shadow:0 8px 23px rgba(30,25,35,.075)!important}
.circuit-card-body{padding:14px!important}
.circuit-card h3{font-size:13px!important;line-height:1.4!important;color:#2c2932!important}
.circuit-card-footer{padding:11px 13px!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{border:1px solid #e7e5ec!important;border-radius:9px!important;background:#fcfbfd!important;color:#302c36!important;min-height:40px;padding:9px 11px!important;font-size:12px!important}
.field{font-size:11px!important;color:#4e4a55!important}
textarea{min-height:92px}
@media(min-width:761px){
 .app-shell{display:flex!important;align-items:stretch!important}
 .sidebar{position:sticky!important;top:0!important;height:100vh!important;align-self:flex-start!important}
 .sidebar-panel{height:100%!important}
 .side-panel-heading{padding-top:18px!important}
 .side-group[data-section="0"] .side-nav:before,
 .side-group[data-section="1"] .side-nav:before,
 .side-group[data-section="2"] .side-nav:before,
 .side-group[data-section="3"] .side-nav:before{display:block;color:#aaa7b0;font-size:9px;font-weight:800;letter-spacing:.13em;padding:10px 8px 5px;text-transform:uppercase}
 .side-group[data-section="0"] .side-nav:before{content:"CATALOGUE"}
 .side-group[data-section="1"] .side-nav:before{content:"RELATION CLIENT"}
 .side-group[data-section="2"] .side-nav:before{content:"CONTENU DU SITE"}
 .side-group[data-section="3"] .side-nav:before{content:"SYSTÈME"}
}
@media(max-width:760px){
 .sidebar{flex:0 0 0!important;width:0!important;max-width:none!important;overflow:visible!important}
 .sidebar-panel{display:none!important}
 .sidebar-rail{display:flex!important}
 .content{padding:20px 13px 36px!important}
 .topbar{height:58px!important;min-height:58px!important;padding:0 14px!important}
 .page-heading h1{font-size:25px!important}
 .kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important}
 .kpi{min-height:118px!important;padding:13px!important}
 .kpi-value{font-size:26px!important}
 .catalogue-heading{align-items:stretch!important;flex-direction:column!important}
 .catalogue-heading .actions,.catalogue-heading .button{width:100%!important}
 .catalogue-toolbar{display:flex!important;flex-direction:column!important;align-items:stretch!important}
 .catalogue-search,.catalogue-filter{width:100%!important;box-sizing:border-box!important}
 .circuit-grid{grid-template-columns:minmax(0,1fr)!important}
 .panel{padding:14px!important}
}
@media(max-width:390px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.kpi{padding:10px!important}.kpi-mark{width:28px!important;height:28px!important;font-size:13px!important}.kpi-value{font-size:23px!important}}
</style>


<style id="miaradi-dashboard-polish-v2">
/* Corrective pass after local visual review: prevent KPI icon/label collisions and tighten dashboard rhythm */
.kpi-grid{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:14px!important;margin:0 0 22px!important}
.kpi{position:relative!important;display:flex!important;flex-direction:column!important;align-items:flex-start!important;justify-content:flex-start!important;min-width:0!important;min-height:142px!important;padding:20px!important;overflow:hidden!important;background:#fff!important;color:#292630!important;border:1px solid #e8e6ed!important;border-radius:14px!important;box-shadow:0 3px 12px rgba(32,25,40,.035)!important}
.kpi-mark{position:static!important;float:none!important;display:flex!important;align-items:center!important;justify-content:center!important;order:0!important;width:36px!important;height:36px!important;flex:0 0 36px!important;margin:0 0 13px auto!important;border-radius:11px!important;opacity:1!important;background:#f8ece8!important;color:#922d20!important;font-size:16px!important}
.kpi-label{order:1!important;display:block!important;max-width:100%!important;margin:0 0 4px!important;color:#77737f!important;font-size:11px!important;line-height:1.4!important;opacity:1!important}
.kpi-value{order:2!important;margin:1px 0 5px!important;color:#24212a!important;font-size:29px!important;line-height:1.1!important;font-weight:800!important}
.kpi-note{order:3!important;color:#96919e!important;font-size:10px!important;line-height:1.45!important;opacity:1!important}
.kpi:nth-child(2) .kpi-mark{background:#e8f5f4!important;color:#268f86!important}
.kpi:nth-child(3) .kpi-mark{background:#fff5df!important;color:#b77b19!important}
.kpi:nth-child(4) .kpi-mark{background:#edf1fb!important;color:#526fa9!important}
#quote-error,.quote-error,.notice.error,[data-error="quotes"]{padding:10px 13px!important;margin:0 0 16px!important;border:1px solid #f1d5d0!important;border-radius:9px!important;background:#fff7f5!important;color:#a33326!important;font-size:12px!important}
.circuits-workspace{padding:20px!important;margin-top:0!important}
.catalogue-heading{margin-bottom:16px!important}
.catalogue-toolbar{gap:9px!important;margin-bottom:16px!important}
.catalogue-search{min-width:0!important;overflow:hidden!important}
.catalogue-search input{width:100%!important;min-width:0!important;box-sizing:border-box!important;border-radius:9px!important}
.circuit-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important;gap:14px!important}
.circuit-card{min-width:0!important;overflow:hidden!important;background:#fff!important}
.circuit-card img{display:block!important;width:100%!important;aspect-ratio:16/9!important;object-fit:cover!important}
.circuit-card-body{min-width:0!important}
.circuit-card h3{overflow-wrap:anywhere!important}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:760px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important}.kpi{min-height:128px!important;padding:14px!important}.kpi-mark{width:30px!important;height:30px!important;flex-basis:30px!important;margin-bottom:10px!important}.kpi-value{font-size:25px!important}.circuit-grid{grid-template-columns:minmax(0,1fr)!important}.circuits-workspace{padding:13px!important}}
</style>

<style id="miaradi-premium-admin-v3">
:root{--mp-ink:#29252a;--mp-muted:#837b79;--mp-paper:#f8f5f1;--mp-white:#fffdfa;--mp-line:#e9e0d9;--mp-red:#922d20;--mp-red-dark:#762419;--mp-red-soft:#f5e7e1;--mp-gold:#c29b72;--mp-shadow:0 8px 28px rgba(67,42,29,.045)}
html,body{background:var(--mp-paper)!important;color:var(--mp-ink)!important;font-family:Inter,"Segoe UI",system-ui,-apple-system,sans-serif!important;font-size:13px}
body{line-height:1.55}
h1,h2,h3,h4{color:var(--mp-ink)!important;letter-spacing:-.035em}
p{color:var(--mp-muted)}
/* Main administration shell */
.app-shell{background:var(--mp-paper)!important}
.sidebar{background:var(--mp-white)!important;border-right:1px solid var(--mp-line)!important;box-shadow:none!important}
.side-brand{border-bottom:1px solid var(--mp-line)!important}
.side-label,.eyebrow{color:var(--mp-red)!important;letter-spacing:.16em!important;font-size:10px!important;font-weight:800!important}
.side-nav a,.side-nav button{border-radius:10px!important;transition:background .18s,color .18s!important}
.side-nav a:hover,.side-nav button:hover{background:#f6eee8!important;color:var(--mp-red)!important}
.side-nav .active{background:var(--mp-red-soft)!important;color:var(--mp-red)!important;box-shadow:inset 3px 0 var(--mp-red)!important}
.workspace{background:var(--mp-paper)!important;min-width:0}
.topbar,.top{background:rgba(255,253,250,.94)!important;border-bottom:1px solid var(--mp-line)!important;box-shadow:none!important;backdrop-filter:blur(12px)}
.crumb,.breadcrumb{color:#6f6664!important;font-weight:700!important}
.content,.wrap{max-width:1680px!important;padding:28px clamp(14px,2.4vw,38px) 56px!important}
.page-heading,.heading{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;padding:4px 0 22px!important;margin:0 0 24px!important;border-bottom:1px solid var(--mp-line)!important}
.page-heading h1,.heading h1,h1{font-size:clamp(27px,2.5vw,36px)!important;line-height:1.12!important;font-weight:800!important}
.page-heading p,.heading p{max-width:680px;font-size:12px!important;line-height:1.7!important;color:var(--mp-muted)!important}
/* Consistent surfaces and form controls */
.panel,.kpi,.circuit-card,.page-item,.media-card,.image-card,.crm-list-panel,.crm-table,.table-wrap,.tablewrap{background:var(--mp-white)!important;border:1px solid var(--mp-line)!important;border-radius:15px!important;box-shadow:var(--mp-shadow)!important}
.panel{padding:22px!important}
.panel h2,.panel h3{margin-top:0!important}
button,.button,.btn{border-radius:9px!important;font-weight:750!important;box-shadow:none!important;transition:background .16s,border-color .16s,transform .16s!important}
button:not(.secondary):not(.soft),.button:not(.secondary),.btn:not(.secondary):not(.soft){background:var(--mp-red)!important;border-color:var(--mp-red)!important;color:#fff!important}
button:not(:disabled):hover,.button:hover,.btn:hover{transform:translateY(-1px)!important;background-color:var(--mp-red-dark)!important}
button.secondary,.button.secondary,.btn.secondary,.btn.soft{background:#fffdfa!important;color:#5c504c!important;border:1px solid var(--mp-line)!important}
input:not([type=checkbox]):not([type=radio]),select,textarea{width:100%;max-width:100%;box-sizing:border-box!important;border:1px solid #e5dcd5!important;border-radius:9px!important;background:#fffdfa!important;color:var(--mp-ink)!important;min-height:40px;padding:10px 12px!important;font:inherit!important}
textarea{line-height:1.6!important}
input:focus,select:focus,textarea:focus{outline:none!important;border-color:#c69c8c!important;box-shadow:0 0 0 3px rgba(146,45,32,.08)!important}
label,.field label{color:#554b47!important;font-weight:700!important}
.hint,.help,.muted,.kpi-note{color:var(--mp-muted)!important}
.notice{border-radius:10px!important}
/* Dashboard statistics: icon and text must never overlap */
.kpi-grid{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:14px!important;margin:0 0 22px!important}
.kpi{position:relative!important;display:flex!important;flex-direction:column!important;align-items:flex-start!important;min-width:0!important;min-height:148px!important;padding:18px 20px!important;overflow:hidden!important}
.kpi-mark,.kpi-icon{position:static!important;order:0!important;display:flex!important;align-items:center!important;justify-content:center!important;width:36px!important;height:36px!important;flex:0 0 36px!important;margin:0 0 12px auto!important;border-radius:11px!important;background:var(--mp-red-soft)!important;color:var(--mp-red)!important;opacity:1!important;font-size:16px!important}
.kpi-label{order:1!important;margin:0 0 3px!important;color:var(--mp-muted)!important;font-size:11px!important;line-height:1.4!important;opacity:1!important}
.kpi-value{order:2!important;margin:0 0 5px!important;color:var(--mp-ink)!important;font-size:29px!important;line-height:1.15!important;font-weight:850!important}
.kpi-note{order:3!important;font-size:10px!important;line-height:1.5!important;opacity:1!important}
.kpi:nth-child(2) .kpi-mark,.kpi-icon.green{background:#e5f2ed!important;color:#357e69!important}
.kpi:nth-child(3) .kpi-mark,.kpi-icon.warm{background:#fbf0dd!important;color:#a66b27!important}
.kpi:nth-child(4) .kpi-mark,.kpi-icon.purple{background:#eee9f9!important;color:#7860a9!important}
/* Circuit cards and media */
.circuits-workspace{padding:20px!important;border-radius:16px!important;background:var(--mp-white)!important;border:1px solid var(--mp-line)!important;box-shadow:var(--mp-shadow)!important}
.catalogue-heading{margin-bottom:18px!important}
.catalogue-toolbar{gap:10px!important;margin-bottom:18px!important}
.catalogue-search{min-width:0!important;overflow:hidden!important}
.catalogue-search input{min-width:0!important;border-radius:9px!important}
.circuit-grid{display:grid!important;grid-template-columns:repeat(3,minmax(0,1fr))!important;align-items:stretch!important;gap:16px!important}
.circuit-card{min-width:0!important;overflow:hidden!important;border-radius:14px!important;transition:transform .2s,box-shadow .2s!important}
.circuit-card:hover,.media-card:hover{transform:translateY(-2px)!important;box-shadow:0 12px 30px rgba(67,42,29,.09)!important}
.circuit-cover{aspect-ratio:16/9!important;overflow:hidden!important;background:#efe7e0!important}
.circuit-cover img,.circuit-cover>img{display:block!important;width:100%!important;height:100%!important;object-fit:cover!important}
.circuit-card-body{padding:16px!important}
.circuit-card h3{font-size:15px!important;line-height:1.4!important;overflow-wrap:anywhere!important}
.circuit-summary{line-height:1.65!important}
.circuit-card-footer{border-top:1px solid var(--mp-line)!important;padding-top:12px!important;margin-top:12px!important}
.circuit-chip{border-radius:6px!important}
.media-grid{gap:15px!important}
.media-card{overflow:hidden!important}
.media-card .preview-wrap{background:#f1e8e1!important}
.tabs,.quote-filter-tabs{border-radius:10px!important}
table{border-collapse:separate!important;border-spacing:0!important}
th{background:#f7f0eb!important;color:#71635d!important;font-size:11px!important;text-transform:uppercase;letter-spacing:.06em}
td,th{border-bottom:1px solid var(--mp-line)!important;padding:12px 13px!important}
@media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.circuit-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}}
@media(max-width:760px){.content,.wrap{padding:18px 12px 36px!important}.page-heading,.heading{align-items:flex-start!important;flex-direction:column!important;gap:12px!important;padding-bottom:17px!important;margin-bottom:18px!important}.page-heading h1,.heading h1,h1{font-size:27px!important}.panel{padding:15px!important}.kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important;gap:10px!important}.kpi{min-height:132px!important;padding:13px!important;border-radius:12px!important}.kpi-mark,.kpi-icon{width:30px!important;height:30px!important;flex-basis:30px!important;margin-bottom:9px!important}.kpi-value{font-size:25px!important}.circuit-grid,.media-grid{grid-template-columns:minmax(0,1fr)!important}.circuits-workspace{padding:12px!important}.catalogue-heading{align-items:flex-start!important;flex-direction:column!important}.catalogue-toolbar{align-items:stretch!important}.catalogue-search{flex-basis:100%!important}.form-actions,.actions,.sticky-save{flex-wrap:wrap!important}.topbar{min-height:54px!important}}
</style>
