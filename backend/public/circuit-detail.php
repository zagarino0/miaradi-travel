<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
function page_escape(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function page_image_src(mixed $value): string { $path=trim((string)$value); if ($path==='' || preg_match('~^(https?://|//|/)~i',$path)) return $path; if (str_starts_with($path,'assets/')) return '../../'.$path; return $path; }
$slug = trim((string)($_GET['slug'] ?? ''));
if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) { http_response_code(404); $slug=''; }
$page=null;
if ($slug !== '') {
    try {
        $stmt=database_connection()->prepare('SELECT c.id AS circuit_id,c.slug,c.title_fr,c.title_en,c.summary_fr,c.summary_en,c.region,c.duration_min,c.duration_max,p.hero_title_fr,p.hero_title_en,p.intro_fr,p.intro_en,p.hero_image,p.itinerary_json FROM miaradi_circuit_pages p INNER JOIN miaradi_circuits c ON c.id=p.circuit_id WHERE c.slug=:slug AND c.is_published=1 AND p.is_published=1 LIMIT 1');
        $stmt->execute(['slug'=>$slug]); $page=$stmt->fetch();
    } catch (Throwable $e) { error_log('[miaradi] Public circuit detail unavailable: '.$e->getMessage()); }
}
if (!$page) { http_response_code(404); }
$days = $page ? json_decode((string)$page['itinerary_json'], true) : [];
if (!is_array($days)) $days=[];

$title = $page ? ((string)($page['hero_title_fr'] ?: $page['title_fr'])) : 'Circuit introuvable';
$intro = $page ? ((string)($page['intro_fr'] ?: $page['summary_fr'])) : 'Cette page de circuit est introuvable ou n’est pas encore publiée.';
?><!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="<?=page_escape($intro)?>"><title><?=page_escape($title)?> — MIARADI-TRAVEL</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
:root{--red:#922D20;--paper:#FBF8F5;--ink:#24211f;--muted:#746d68;--line:#ded7d1;--peach:#eab5a3}*{box-sizing:border-box}
.skip-link{position:absolute;left:-10000px;top:10px;z-index:2000;padding:10px 14px;background:#fff;color:var(--red)}.skip-link:focus{left:10px}
.site-header{position:sticky;top:0;z-index:500;background:#FBF8F5;border-bottom:1px solid #ded7d1}
.container{width:min(1440px,calc(100% - 64px));margin-inline:auto}
.header-inner{min-height:88px;display:flex;align-items:center;justify-content:space-between;gap:30px}
.brand{display:inline-flex;align-items:center;flex-shrink:0;text-decoration:none}
.brand-logo{width:min(250px,25vw);height:auto;max-height:68px;object-fit:contain;object-position:left center}
.brand-travel{display:inline-block;margin-left:3px;color:var(--red);font-size:clamp(11px,1.05vw,15px);font-weight:800;letter-spacing:.035em;line-height:1;white-space:nowrap;align-self:center}
.primary-nav{display:flex;align-items:center;gap:clamp(16px,2.7vw,34px);font-size:13px;font-weight:600}
.primary-nav>a:not(.nav-cta),.nav-dropdown-trigger{color:var(--ink);text-decoration:none}
.primary-nav>a:not(.nav-cta):hover,.nav-dropdown-trigger:hover{color:var(--red)}
.nav-cta{display:inline-flex;align-items:center;justify-content:space-between;gap:14px;min-height:50px;padding:13px 18px;border:1px solid transparent;border-radius:30px;background:var(--red);color:#fff!important;text-decoration:none;font-size:12px;font-weight:700;transition:background .2s,color .2s,transform .2s;white-space:nowrap}
.nav-cta:hover{background:#742319;transform:translateY(-1px)}
.nav-cta .icon{width:14px;height:14px;fill:none;stroke:currentColor;stroke-width:1.8}
.menu-toggle{display:none;border:0;background:transparent;padding:10px;cursor:pointer}
.menu-toggle span{display:block;width:25px;height:2px;margin:5px;background:var(--ink)}
.nav-dropdown{position:relative}
.nav-dropdown-trigger{display:flex;align-items:center;gap:6px;white-space:nowrap}
.nav-chevron{font-size:15px}
.nav-dropdown-menu{position:absolute;top:calc(100% + 8px);left:0;display:block;min-width:180px;padding:8px;background:#fff;border:1px solid #eee4dc;border-radius:10px;box-shadow:0 12px 32px #211e1b24;opacity:0;visibility:hidden;pointer-events:none;transform:translateY(5px);transition:opacity .18s,transform .18s,visibility .18s;z-index:600}
.nav-dropdown:hover .nav-dropdown-menu,.nav-dropdown:focus-within .nav-dropdown-menu,.nav-dropdown.is-open .nav-dropdown-menu{opacity:1;visibility:visible;pointer-events:auto;transform:translateY(0)}
.nav-dropdown-menu a{display:block;padding:11px 13px;color:var(--ink);text-decoration:none;font-size:13px}
.nav-dropdown-menu a:hover{color:var(--red);background:#fbf8f5}
@media(max-width:900px){.container{width:calc(100% - 40px)}.header-inner{min-height:74px}.brand-logo{width:180px;max-height:58px}.menu-toggle{display:block}.primary-nav{position:fixed;inset:74px 0 auto;display:none;align-items:stretch;gap:0;padding:12px 20px 24px;background:var(--paper);border-bottom:1px solid var(--line);box-shadow:0 20px 25px #14100e14;z-index:550}.primary-nav.is-open{display:flex;flex-direction:column}.primary-nav>a,.primary-nav>.nav-dropdown{padding:14px 4px;border-bottom:1px solid var(--line)}.primary-nav .nav-cta{margin-top:12px;padding:14px}.nav-dropdown{display:block;width:100%}.nav-dropdown-trigger{display:flex;width:100%;justify-content:space-between}.nav-dropdown-menu{position:static;display:none;min-width:0;opacity:1;visibility:visible;pointer-events:auto;transform:none;box-shadow:none;border:0;border-radius:0;background:transparent;padding:0 0 8px 12px}.nav-dropdown:hover .nav-dropdown-menu,.nav-dropdown:focus-within .nav-dropdown-menu,.nav-dropdown.is-open .nav-dropdown-menu{display:block}.nav-dropdown-menu a{white-space:normal}}
@media(max-width:380px){.container{width:calc(100% - 28px)}.brand-logo{width:145px}.brand-travel{font-size:10px}}
html{scroll-behavior:smooth;scrollbar-width:none!important;-ms-overflow-style:none!important}html::-webkit-scrollbar,body::-webkit-scrollbar{display:none!important;width:0!important;height:0!important}body{margin:0;background:var(--paper);color:var(--ink);font:16px/1.7 "DM Sans",Inter,system-ui,sans-serif}.nav{height:82px;background:#fffaf8;border-bottom:1px solid #eee5e0;display:flex;align-items:center;justify-content:space-between;padding:0 clamp(20px,5vw,82px);gap:20px}.nav-brand{display:inline-flex;align-items:center;gap:3px;flex-shrink:0}.logo{width:125px;max-height:55px;object-fit:contain}.nav-brand-travel{color:var(--red);font-size:14px;font-weight:800;letter-spacing:.035em;white-space:nowrap}.nav-links{display:flex;align-items:center;gap:clamp(15px,3vw,38px)}.nav a{color:var(--ink);text-decoration:none;font-size:14px;font-weight:650}.cta{background:var(--red)!important;color:#fff!important;padding:13px 21px;border-radius:30px}.hero{min-height:590px;display:flex;align-items:center;position:relative;background:#30251f;color:#fff;overflow:hidden}.hero-bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}.hero:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(20,16,15,.78),rgba(20,16,15,.2)),linear-gradient(0deg,rgba(20,16,15,.34),transparent 65%)}.hero-content{position:relative;z-index:1;max-width:1200px;width:100%;margin:auto;padding:80px 7vw}.eyebrow{font-size:12px;text-transform:uppercase;letter-spacing:.16em;color:#f1c6b8;font-weight:800}.hero h1{font-size:clamp(46px,7vw,94px);line-height:.99;letter-spacing:-.055em;max-width:1000px;margin:20px 0}.hero h1 em{font-family:Georgia,serif;font-weight:400;color:var(--peach)}.hero p{font-size:clamp(17px,1.7vw,22px);max-width:700px;color:#f4eeeb}.chips{display:flex;gap:9px;flex-wrap:wrap;margin:22px 0}.chip{border:1px solid #ffffff80;border-radius:30px;padding:7px 14px;font-size:13px}.intro{max-width:1400px;margin:auto;padding:42px 4vw 8px;font-size:18px;color:#655d58}.intro p{max-width:900px;margin-bottom:0}
.itinerary-top{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(28px,3.2vw,54px);align-items:start;margin-bottom:12px}
.itinerary-top .section-head{margin:0;align-self:start;display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-start;gap:0;width:100%;min-width:0;padding-top:0}
.itinerary-intro{width:100%;margin:0 0 34px;position:relative;top:24px}
.itinerary-intro .eyebrow,.itinerary-heading .eyebrow{margin:0 0 14px}
.itinerary-intro p{width:100%;max-width:100%;margin:0;line-height:1.7;color:#655d58;font-size:clamp(15px,1.1vw,18px)}
.itinerary-heading{width:100%;margin:0;position:relative;top:24px}
.itinerary-top .section-head h2{white-space:normal;max-width:100%;font-size:clamp(25px,2.35vw,34px);line-height:1.2;margin:0}
.itinerary-top .section-head .itinerary-description{width:100%;max-width:620px;margin:18px 0 0;align-self:flex-start;position:relative;top:24px}
.circuit-map-card{display:block;min-width:0;width:100%;height:100%;overflow:hidden;border:0;border-radius:0;background:transparent;box-shadow:none}
.circuit-map{height:620px;min-width:0;width:100%;background:transparent;position:relative;overflow:hidden}
.circuit-map .map-layout{display:grid;grid-template-columns:minmax(88px,.23fr) minmax(0,1fr);align-items:stretch;gap:10px;width:100%;height:100%}
.circuit-map .map-zoom-wrap{position:relative;min-width:0;min-height:0;overflow:hidden;isolation:isolate;background:#dcecf0;border:1px solid #d6e2e3}.circuit-map .map-zoom{background:#dcecf0}.circuit-map .map-zoom .map-land{fill:#f8f3e9}.map-fixed-label{display:none!important}.map-fixed-label{position:absolute;z-index:3;top:8px;left:50%;transform:translateX(-50%);max-width:calc(100% - 92px);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;pointer-events:none;font:800 11px/1.3 Inter,system-ui,sans-serif;letter-spacing:.1em;text-transform:uppercase;color:#7f2b1e;text-align:center}
.circuit-map .map-zoom{width:100%;height:100%}
.map-zoom-controls{display:none!important}
.map-zoom-controls button{width:34px;height:34px;border:1px solid #d8c8b7;border-radius:50%;background:#FBF8F5;color:#922D20;font-size:23px;line-height:1;cursor:pointer;box-shadow:0 2px 8px #5b392018}
.map-zoom-controls button:hover,.map-zoom-controls button:focus-visible{background:#922D20;color:#fff;outline:2px solid #922D20;outline-offset:2px}.map-zoom-wrap:has([data-map-zoom="pan"][aria-pressed="true"]) .map-zoom{cursor:grab;touch-action:none}.map-zoom-wrap:has([data-map-zoom="pan"][aria-pressed="true"]) .map-zoom:active{cursor:grabbing}.map-zoom-controls button[data-map-zoom="pan"]{font-size:17px}
.circuit-map svg{display:block;width:100%;height:100%;overflow:hidden;font-family:Georgia,"Times New Roman",serif}
.circuit-map .map-overview,.circuit-map .map-zoom{min-width:0;min-height:0}
.circuit-map-info{display:none}
.map-region-label{font-family:Inter,system-ui,sans-serif;font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;fill:#7f2b1e}
.map-city-label{font-size:12px;font-style:italic;fill:#653021;paint-order:stroke;stroke:#FBF8F5;stroke-width:3px;stroke-linejoin:round}
.map-city-label-outside{font-size:10px!important;font-style:normal!important;font-weight:650;letter-spacing:0}
.map-city-label.major{font-size:12px;font-style:normal;font-weight:700;letter-spacing:0}
.map-route-line{fill:none;stroke:#e99a1d;stroke-width:3.5;stroke-linecap:round;stroke-linejoin:round;stroke-dasharray:7 7}
.map-day-number{font:800 8px/1 Inter,system-ui,sans-serif;fill:#fff;pointer-events:none}\n.map-route-point{fill:#8f2c1d;stroke:#fff3d4;stroke-width:2}
.map-route-point.start{fill:#922d20;stroke:#fff;stroke-width:3}
.map-route-halo{fill:#922d20;fill-opacity:.12;stroke:#922d20;stroke-opacity:.55;stroke-width:1.5}
.map-zoom-ring{fill:none;stroke:#a87930;stroke-width:1.2;opacity:.45}
.map-ocean{fill:#f3d8a6;fill-opacity:.12}
@media(max-width:1000px){.itinerary-top{grid-template-columns:minmax(0,1fr);gap:26px}.itinerary-top .section-head{display:block}.section-head h2{white-space:normal;font-size:clamp(30px,4vw,42px)}.circuit-map{height:660px}.circuit-map .map-layout{grid-template-columns:minmax(84px,.22fr) minmax(0,1fr);gap:8px}}
@media(max-width:600px){.itinerary-top .section-head{display:block}.circuit-map{height:560px}.circuit-map .map-layout{grid-template-columns:minmax(72px,.22fr) minmax(0,1fr);gap:6px}.map-region-label{font-size:10px}.map-city-label{font-size:10px}.map-city-label.major{font-size:9px}}
@media(max-width:390px){.circuit-map{height:520px}.circuit-map .map-layout{grid-template-columns:minmax(66px,.21fr) minmax(0,1fr);gap:5px}.map-city-label{font-size:9px}.map-city-label.major{font-size:10px}}
.itinerary{max-width:1400px;margin:0 auto;padding:8px 4vw 70px}.section-head{display:flex;align-items:end;justify-content:space-between;gap:20px;margin-bottom:28px}.section-head h2{font-size:clamp(27px,2.5vw,36px);line-height:1.08;letter-spacing:-.045em;margin:0;white-space:nowrap}.section-head p{color:var(--muted);max-width:620px;margin:14px 0 0}.day{position:relative;border-top:1px solid var(--line);padding:22px 0 34px 78px}.day:last-child{border-bottom:1px solid var(--line)}.day::before{content:"";position:absolute;left:27px;top:0;bottom:0;width:2px;background:#dfc5bb;z-index:0}.day-heading{position:relative;z-index:1;display:grid;grid-template-columns:minmax(0,1fr);gap:8px;padding:0 0 18px;min-height:76px;align-content:center}.day-num{position:absolute;left:-78px;top:0;display:grid;place-items:center;width:48px;height:48px;border:1px solid #d8b2a6;border-radius:50%;color:#fff;font-size:14px;font-weight:800;background:var(--red);z-index:2;box-shadow:0 0 0 5px var(--paper);transition:transform .25s,box-shadow .25s,background .25s}.day.is-map-active .day-num{background:#172f25;transform:scale(1.08);box-shadow:0 0 0 5px var(--paper),0 0 0 8px #6c9657}.map-route-point{transition:r .25s,fill .25s,stroke-width .25s}.map-route-point.is-active{fill:#6c9657;stroke:#fff;stroke-width:3.5}.map-route-point.is-muted{fill:#9ca99a;opacity:.72}.map-route-point.is-active-halo{fill:#6c9657;fill-opacity:.18;stroke:#6c9657;stroke-opacity:.85;stroke-width:1.5}.day-title{font-size:clamp(20px,2vw,27px);font-weight:750;line-height:1.3;color:#18253a}.day-subtitle{font-size:15px;color:var(--muted)}.day-content{display:grid;grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);gap:clamp(28px,4vw,64px);align-items:center;padding:0 0 8px;animation:day-reveal .25s ease-out}.day .gallery{grid-column:1;grid-row:1}.day .day-copy{grid-column:2;grid-row:1}.day.image-right .gallery{grid-column:2}.day.image-right .day-copy{grid-column:1}.day-copy{color:#625b56;font-size:clamp(16px,1.3vw,19px);line-height:1.85}.day-copy p:first-child{margin-top:0}.day-copy p{max-width:58ch}.day-copy .overnight{padding:12px 15px;border-left:3px solid var(--red);background:#f4ece6;font-size:14px}.gallery{min-width:0;width:100%}@keyframes day-reveal{from{opacity:.45;transform:translateY(5px)}to{opacity:1;transform:translateY(0)}}.overnight{font-size:14px}.gallery{min-width:0}.gallery-main{position:relative;width:100%;aspect-ratio:1.42/1;min-height:320px;max-height:520px;overflow:hidden;background:#eee3dc;border-radius:5px}.gallery-main img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity .35s}.gallery-main img.active{opacity:1}.gallery-arrow{position:absolute;z-index:1;top:50%;transform:translateY(-50%);width:44px;height:44px;border:1px solid #ffffffa8;border-radius:50%;background:#201c1bd9;color:#fff;font-size:25px;cursor:pointer}.gallery-arrow.prev{left:14px}.gallery-arrow.next{right:14px}.gallery-arrow:disabled{opacity:.45;cursor:default}.gallery-count{position:absolute;right:14px;top:14px;border-radius:20px;background:#201c1bd9;color:#fff;padding:5px 11px;font-size:12px}.gallery-caption{background:#f3e7e1;padding:10px 13px;color:#786c67;font-size:11px;letter-spacing:.08em;text-transform:uppercase}.no-image{display:grid;place-items:center;height:100%;color:#9b8e85}.bottom-cta{background:#eee4dd;padding:55px 6vw;text-align:center}.bottom-cta h2{font-size:clamp(30px,4vw,48px);margin:0 0 12px}.bottom-cta p{color:var(--muted)}.bottom-cta a{display:inline-block;margin-top:15px;background:var(--red);color:white;padding:13px 24px;border-radius:30px;text-decoration:none;font-weight:700}.footer{padding:28px 6vw;background:#292320;color:#f7eee9;display:flex;justify-content:space-between;gap:18px;flex-wrap:wrap;font-size:12px}.not-found{min-height:70vh;display:grid;place-content:center;text-align:center;padding:30px}.not-found a{color:var(--red)}@media(max-width:900px){.itinerary-top{grid-template-columns:minmax(0,1fr);gap:20px}.itinerary-intro{margin-bottom:26px}.circuit-map{height:660px}}
@media(max-width:760px){.nav{height:68px}.logo{width:100px}.nav-links a:not(.cta){display:none}.hero{min-height:560px}.hero-content{padding:65px 24px}.day::before{left:17px}.day{padding:20px 0 28px 50px}.day-heading{padding-bottom:16px}.day-num{left:-50px;width:36px;height:36px;font-size:12px}.day-title{font-size:19px}.day-subtitle{font-size:13px}.day-content{grid-template-columns:1fr;gap:18px}.day .gallery,.day.image-right .gallery{grid-column:1;grid-row:1}.day .day-copy,.day.image-right .day-copy{grid-column:1;grid-row:2}.gallery-main{aspect-ratio:1.3/1;min-height:240px;max-height:420px}.section-head{display:block}.section-head p{margin-top:12px}.intro{padding:42px 24px 20px}.itinerary{padding-left:22px;padding-right:22px}.circuit-map .map-layout{grid-template-columns:minmax(66px,.21fr) minmax(0,1fr);gap:5px}}@media(max-width:420px){.day::before{left:13px}.day{padding-left:38px}.day-num{left:-38px;width:28px;height:28px;font-size:10px}.day-title{font-size:17px}.gallery-main{min-height:210px}.hero h1{font-size:clamp(40px,12vw,58px)}.gallery-arrow{width:40px;height:40px}.itinerary{padding-left:17px;padding-right:17px}.circuit-map .map-layout{grid-template-columns:minmax(58px,.2fr) minmax(0,1fr);gap:4px}}@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;animation:none!important;transition:none!important}}

/* Footer fluide sur ordinateur, tablette et mobile */
.footer{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px 24px;padding:24px clamp(18px,5vw,72px);background:#211e1b;color:#FBF8F5;font-size:13px;}
.footer span{min-width:0;overflow-wrap:anywhere}
@media(max-width:640px){.footer{flex-direction:column;align-items:flex-start;gap:8px;padding:22px 20px;font-size:12px}}

/* Identité commune du pied de page MIARADI-TRAVEL */
.site-footer{background:#172033;color:#f6e8df;padding:44px clamp(20px,5vw,80px) 22px;width:100%;box-sizing:border-box}.site-footer .container{width:100%;max-width:1600px;margin:0 auto}.site-footer .footer-editorial{display:grid;grid-template-columns:minmax(220px,1.4fr) minmax(140px,.8fr) minmax(180px,1fr);gap:clamp(24px,5vw,80px);padding-bottom:34px}.site-footer .footer-brand-block p{max-width:350px;line-height:1.6;color:#e8d7ce;font-size:14px}.site-footer .brand-logo-footer{width:135px;max-height:60px;object-fit:contain}.site-footer .footer-link-group{display:flex;flex-direction:column;align-items:flex-start;gap:10px}.site-footer .footer-link-group h2{font-size:15px;font-weight:700;margin:0 0 5px;color:#fff}.site-footer a{color:inherit;text-decoration:none}.site-footer a:hover{text-decoration:underline;text-underline-offset:4px}.site-footer .footer-bottom{border-top:1px solid #ffffff2b;padding-top:22px;display:flex;align-items:center;justify-content:space-between;gap:18px;flex-wrap:wrap;font-size:12px}.site-footer .footer-credit{display:flex;align-items:center;gap:18px}.site-footer .footer-developer img{width:130px;max-height:48px;object-fit:contain}.site-footer .footer-legal a{color:#e8d7ce}.site-footer .copyright-admin-access{display:inline-flex;vertical-align:middle;margin-left:8px;opacity:.6}.site-footer .copyright-admin-access svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.5}.site-footer .footer-year{display:inline}
@media(max-width:760px){.site-footer{padding:32px 20px 20px}.site-footer .footer-editorial{grid-template-columns:repeat(2,minmax(0,1fr));gap:26px 18px;padding-bottom:24px}.site-footer .footer-brand-block{grid-column:1/-1}.site-footer .footer-link-group{min-width:0}.site-footer .footer-link-group h2{font-size:13px}.site-footer .footer-link-group a{font-size:13px;overflow-wrap:anywhere}.site-footer .footer-bottom{align-items:flex-start;flex-direction:column;gap:16px}.site-footer .footer-credit{flex-wrap:wrap;gap:12px}.site-footer .footer-developer img{width:112px}}

/* Demande de devis contextualisée au circuit affiché */
.cta.quote-open,.quote-bottom-button{font:inherit;font-weight:750;border:0;cursor:pointer}
.quote-bottom-button{display:inline-block;margin-top:15px;background:var(--red);color:#fff;padding:13px 24px;border-radius:30px;text-decoration:none;font-weight:750}
.quote-modal[hidden]{display:none!important}.quote-modal{position:fixed;inset:0;z-index:1000;display:grid;place-items:center;padding:20px;background:rgba(24,20,18,.68);backdrop-filter:blur(5px);overflow-y:auto}
.quote-dialog{position:relative;width:min(100%,600px);max-height:min(84vh,780px);overflow:auto;scrollbar-width:none;-ms-overflow-style:none;background:var(--paper);color:var(--ink);border:1px solid #e5d9d0;border-radius:18px;padding:clamp(18px,2.5vw,26px);box-shadow:0 24px 80px #0004}.quote-dialog::-webkit-scrollbar{display:none;width:0;height:0}
.quote-close{position:absolute;right:16px;top:16px;width:42px;height:42px;border:1px solid var(--line);border-radius:50%;background:#fff;color:var(--ink);font-size:27px;line-height:1;cursor:pointer}
.quote-dialog .eyebrow{color:var(--red);padding-right:48px;font-size:10px}.quote-dialog h2{font-size:clamp(23px,3vw,31px);line-height:1.12;letter-spacing:-.035em;margin:8px 50px 7px 0}.quote-dialog-intro{font-size:14px;line-height:1.55;color:var(--muted);margin:0 0 16px}
.quote-selected-circuit{padding:10px 12px;margin:0 0 16px;background:#f2e7df;border-left:3px solid var(--red);font-size:14px;line-height:1.45;font-weight:750}
.quote-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}.quote-field{display:flex;flex-direction:column;gap:5px;min-width:0}.quote-field.full{grid-column:1/-1}.quote-field label{font-size:12px;font-weight:750;color:#453b36}.quote-field input,.quote-field textarea{width:100%;min-width:0;border:1px solid #d8ccc3;border-radius:8px;background:#fff;padding:10px 11px;color:var(--ink);font:inherit;font-size:13px}.quote-field input:focus,.quote-field textarea:focus{outline:2px solid #922d2045;border-color:var(--red)}.quote-field textarea{min-height:88px;resize:vertical}.quote-consent{display:flex;align-items:flex-start;gap:9px;margin:13px 0;font-size:11px;color:var(--muted);line-height:1.45}.quote-consent input{margin-top:3px;accent-color:var(--red)}.quote-submit{display:inline-flex;align-items:center;justify-content:center;gap:8px;width:100%;min-height:43px;border:0;border-radius:30px;background:var(--red);color:#fff;font-size:14px;font-weight:800;cursor:pointer}.quote-submit:disabled{opacity:.65;cursor:wait}.quote-feedback{margin:12px 0 0;padding:10px 12px;border-radius:8px;font-size:12px}.quote-feedback:empty{display:none}.quote-feedback.error{background:#fff0eb;color:#922d20}.quote-feedback.success{background:#eaf4e9;color:#20552a}.quote-body-lock{overflow:hidden}
@media(max-width:560px){.quote-modal{padding:10px;align-items:center}.quote-dialog{max-height:90vh;border-radius:16px;padding:20px 16px}.quote-form-grid{grid-template-columns:1fr;gap:12px}.quote-field.full{grid-column:auto}.quote-close{right:12px;top:12px;width:38px;height:38px}.quote-dialog h2{font-size:25px}}

/* Carte latérale persistante, synchronisée avec le défilement des journées. */
.itinerary{max-width:1600px;margin:0 auto;padding:28px clamp(20px,4vw,64px) 70px}
.itinerary-shell{display:grid;grid-template-columns:minmax(0,1.28fr) minmax(320px,.82fr);gap:clamp(28px,4vw,64px);align-items:start}
.itinerary-main{min-width:0}.itinerary-top{display:block;margin:0 0 26px}.itinerary-top .section-head{display:block;margin:0 0 24px;align-items:initial}
.itinerary-intro,.itinerary-heading,.itinerary-top .section-head .itinerary-description{position:static;top:auto}.itinerary-intro{margin:0 0 28px}.itinerary-heading{margin:0}.itinerary-top .section-head .itinerary-description{margin:16px 0 0;max-width:620px}
.circuit-map-sidebar{position:sticky;top:18px;align-self:start;min-width:0}.circuit-map-card{height:auto;overflow:visible}.circuit-map{height:min(76vh,620px);min-height:460px;width:100%;overflow:hidden;border:1px solid #dce3e1;border-radius:14px;background:#dcecf0}.circuit-map.leaflet-circuit-map{isolation:isolate}.circuit-map .leaflet-container{height:100%;width:100%;font:12px/1.5 Inter,system-ui,sans-serif;background:#dcecf0}.circuit-map .leaflet-control-attribution{font-size:10px}.map-error{padding:20px;color:#922D20;font-size:14px}.itinerary-main .day{scroll-margin-top:28px}
@media(max-width:1000px){.itinerary-shell{grid-template-columns:minmax(0,1fr);gap:24px}.circuit-map-sidebar{position:relative;top:auto;grid-row:1}.itinerary-main{grid-row:2}.circuit-map{height:min(62vh,620px);min-height:420px}.itinerary{padding-top:22px}}
@media(max-width:600px){.itinerary{padding:20px 18px 48px}.circuit-map{height:440px;min-height:0}}
</style></head><body>
<a class="skip-link" href="#main">Aller au contenu</a>
<header class="site-header" id="top"><div class="container header-inner">
<a class="brand" href="../../index.html#top" aria-label="MIARADI-TRAVEL, accueil"><img class="brand-logo" src="../../assets/miaradi-logo.png" alt="MIARADI — Tour Operator Madagascar"><span class="brand-travel">-TRAVEL</span></a>
<button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="Ouvrir le menu"><span></span><span></span></button>
<nav class="primary-nav" id="primary-nav" aria-label="Navigation principale">
<a href="../../circuits.html">Nos circuits</a>
<div class="nav-dropdown"><a href="../../a-propos.html#about-story" class="nav-dropdown-trigger" aria-haspopup="true">Esprit MIARADI <span class="nav-chevron" aria-hidden="true">⌄</span></a><div class="nav-dropdown-menu"><a href="../../a-propos.html#faq">FAQ</a></div></div>
<a href="../../galerie.html">Galerie</a>
<a href="../../index.html#contact">Contactez-nous</a>
<a class="nav-cta" href="../../index.html#contact">Préparer mon voyage <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M7 17 17 7M7 7h10v10"/></svg></a>
</nav></div></header>
<?php if (!$page): ?><main class="not-found"><h1>Cette page de circuit n’est pas disponible.</h1><p>Elle n’existe pas ou n’a pas encore été publiée.</p><a href="../../index.html#circuits">Retour aux circuits</a></main>
<?php else: ?><main><section class="hero"><?php if(!empty($page['hero_image'])): ?><img class="hero-bg" src="<?=page_escape(page_image_src($page['hero_image']))?>" alt=""><?php endif; ?><div class="hero-content"><div class="eyebrow">Voyage signature · Madagascar</div><h1><?=page_escape($title)?></h1><p><?=nl2br(page_escape($intro))?></p><div class="chips"><?php if($page['duration_min']): ?><span class="chip"><?=page_escape($page['duration_min'])?><?=($page['duration_max'] && (int)$page['duration_max']!==(int)$page['duration_min'])?'–'.page_escape($page['duration_max']):''?> jours</span><?php endif; ?><span class="chip">Tarif sur devis</span><span class="chip"><?=count($days)?> étapes</span></div><button class="cta quote-open" type="button" data-open-quote>Imaginons votre voyage ↗</button></div></section>
<?php
$regionName = trim((string)($page['region'] ?? 'Madagascar'));
$regionKey = mb_strtolower($regionName, 'UTF-8');
$mapZones = [
  'haute' => ['label' => 'Hautes Terres', 'lat' => -19.0, 'lng' => 47.2, 'zoom' => 5.4, 'note' => 'Les Hautes Terres centrales, autour d’Antananarivo et des hauts plateaux.'],
  'antananarivo' => ['label' => 'Hautes Terres', 'lat' => -19.0, 'lng' => 47.2, 'zoom' => 5.4, 'note' => 'Les Hautes Terres centrales, autour d’Antananarivo et des hauts plateaux.'],
  'nord-ouest' => ['label' => 'Nord-Ouest', 'lat' => -15.7, 'lng' => 46.3, 'zoom' => 5.2, 'note' => 'Le Nord-Ouest de Madagascar, entre le littoral et les territoires de l’intérieur.'],
  'nord ouest' => ['label' => 'Nord-Ouest', 'lat' => -15.7, 'lng' => 46.3, 'zoom' => 5.2, 'note' => 'Le Nord-Ouest de Madagascar, entre le littoral et les territoires de l’intérieur.'],
  'boeny' => ['label' => 'Boeny', 'lat' => -15.7, 'lng' => 46.3, 'zoom' => 6, 'note' => 'La région Boeny, autour de Mahajanga et de la côte nord-ouest.'],
  'sud' => ['label' => 'Sud de Madagascar', 'lat' => -23.4, 'lng' => 44.4, 'zoom' => 5.3, 'note' => 'Le Sud de Madagascar, aux paysages ouverts et aux reliefs contrastés.'],
  'nord' => ['label' => 'Nord de Madagascar', 'lat' => -13.5, 'lng' => 48.0, 'zoom' => 5.2, 'note' => 'Le Nord de Madagascar et ses paysages tropicaux.'],
  'nosy be' => ['label' => 'Nosy Be et le Nord', 'lat' => -13.3, 'lng' => 48.3, 'zoom' => 6, 'note' => 'Nosy Be et les îles du nord-ouest de Madagascar.'],
  'est' => ['label' => 'Côte Est', 'lat' => -18.2, 'lng' => 49.4, 'zoom' => 5.3, 'note' => 'La côte Est de Madagascar, entre forêts tropicales et littoral.'],
  'ouest' => ['label' => 'Ouest de Madagascar', 'lat' => -19.0, 'lng' => 45.0, 'zoom' => 5.2, 'note' => 'Les paysages de l’Ouest de Madagascar.'],
];
$mapZone = ['label' => $regionName ?: 'Madagascar', 'lat' => -19.0, 'lng' => 46.7, 'zoom' => 5.1, 'note' => 'La zone indicative de ce circuit à Madagascar.'];
foreach ($mapZones as $needle => $zone) { if (str_contains($regionKey, $needle)) { $mapZone = $zone; break; } }
?>
<section class="itinerary"><div class="itinerary-shell"><div class="itinerary-main"><div class="itinerary-top"><div class="section-head"><div class="itinerary-intro"><div class="eyebrow">L’itinéraire</div><p><?=nl2br(page_escape($intro))?></p></div><div class="itinerary-heading"><div class="eyebrow">Votre itinéraire</div><h2>Votre voyage, <em style="font-family:Georgia,serif;font-weight:400;color:var(--red)">jour après jour.</em></h2></div><p class="itinerary-description">Suivez les principales étapes du voyage sur la carte. Le programme détaillé reste adaptable selon les conditions et l’organisation confirmée.</p></div></div><?php foreach($days as $i=>$day): $images=is_array($day['images']??null)?$day['images']:[]; ?><?php $dayNumber=(int)($day['day']??$day['dayNumber']??($i+1)); ?><article class="day <?=($i%2===0?'image-left':'image-right')?>" data-day="<?=$dayNumber?>"><div class="day-heading"><span class="day-num"><?=str_pad((string)($i+1),2,'0',STR_PAD_LEFT)?></span><span class="day-title"><?=page_escape($day['title']??'Étape du voyage')?></span><span class="day-subtitle"><?=page_escape($day['subtitle']??'')?></span></div><div class="day-content"><div class="day-copy"><p><?=nl2br(page_escape($day['description']??''))?></p><?php if(!empty($day['overnight'])): ?><p class="overnight"><strong>Nuitée :</strong> <?=page_escape($day['overnight'])?></p><?php endif; ?></div><div class="gallery"><div class="gallery-main" data-gallery><?php if($images): foreach($images as $j=>$img): ?><img class="<?= $j===0?'active':'' ?>" src="<?=page_escape(page_image_src($img['url']??''))?>" alt="<?=page_escape($img['alt']??$day['title']??'Photo du circuit')?>" loading="lazy" decoding="async"><?php endforeach; ?><button type="button" class="gallery-arrow prev" aria-label="Photo précédente">‹</button><button type="button" class="gallery-arrow next" aria-label="Photo suivante">›</button><span class="gallery-count">1 / <?=count($images)?></span><?php else: ?><div class="no-image">Ajoutez des photos depuis l’administration</div><?php endif; ?></div><div class="gallery-caption">Jour <?=str_pad((string)($i+1),2,'0',STR_PAD_LEFT)?> · <?=page_escape($day['title']??'Étape du voyage')?></div></div></div></article><?php endforeach; ?></div><aside class="circuit-map-sidebar" aria-label="Carte du circuit"><div class="circuit-map-card" aria-label="Carte de Madagascar et itinéraire du circuit"><div id="circuit-madagascar-map" class="circuit-map" aria-label="Carte OpenStreetMap du circuit, synchronisée avec les étapes"></div><div class="circuit-map-info"><span class="circuit-map-kicker">Région du circuit</span><h3><?=page_escape($mapZone['label'])?></h3><div class="map-legend"><span class="map-legend-dot" aria-hidden="true"></span>Itinéraire en pointillés</div><p><?=page_escape($mapZone['note'])?></p></div></div></aside></div></section><section class="bottom-cta"><h2>Prêts à imaginer votre voyage ?</h2><p>Parlons de vos envies et construisons ensemble un itinéraire qui vous ressemble.</p><button class="quote-bottom-button" type="button" data-open-quote>Imaginons votre voyage ↗</button></section></main><footer class="site-footer">
  <div class="container footer-editorial">
    <div class="footer-brand-block"><a class="brand brand-footer" href="../../index.html#top"><img class="brand-logo brand-logo-footer" src="../../assets/miaradi-logo.png" alt="MIARADI-TRAVEL — Tour Operator Madagascar"></a><p>Madagascar se découvre mieux quand le voyage a du sens.</p></div>
    <div class="footer-link-group"><h2>Explorer</h2><a href="../../a-propos.html">Esprit MIARADI</a><a href="../../circuits.html">Nos circuits</a><a href="../../galerie.html">Galerie de voyage</a><a href="../../index.html#contact">Contact</a></div>
    <div class="footer-link-group"><h2>Préparer son voyage</h2><a href="../../index.html#contact">Voyage sur mesure</a><a href="../../index.html#contact">Demande de devis</a><a href="../../a-propos.html#faq">Questions fréquentes</a></div>
  </div>
  <div class="container footer-bottom"><span>© <?=date('Y')?> MIARADI-TRAVEL <a class="copyright-admin-access" href="admin/login.php" aria-label="Accès administrateur" title="Accès administrateur"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path></svg></a></span><span class="footer-credit"><span class="footer-developer-label">Développé par :</span><a class="footer-developer" href="https://zagarino0.github.io/site-digital-work/" target="_blank" rel="noopener noreferrer" aria-label="Site développé par Digital Work"><img src="../../assets/digital-work-logo-horizontal-dark.svg" alt="Digital Work — Des solutions digitales pour un avenir plus grand"></a></span><span class="footer-legal">Mentions légales · Politique de confidentialité</span><a href="../../index.html#top">Retour en haut ↑</a></div>
</footer>

<div class="quote-modal" id="quote-modal" hidden>
  <section class="quote-dialog" role="dialog" aria-modal="true" aria-labelledby="quote-modal-title" aria-describedby="quote-modal-description">
    <button class="quote-close" type="button" data-close-quote aria-label="Fermer la fenêtre">×</button>
    <p class="eyebrow">Votre projet de voyage</p>
    <h2 id="quote-modal-title">Imaginons votre voyage.</h2>
    <p class="quote-dialog-intro" id="quote-modal-description">Parlez-nous de vos envies. Nous reviendrons vers vous pour préparer votre séjour.</p>
    <p class="quote-selected-circuit">Circuit choisi : <span id="quote-circuit-title"><?=page_escape($title)?></span></p>
    <form id="quote-request-form" novalidate>
      <input type="hidden" name="circuitId" value="<?= (int)$page['circuit_id'] ?>">
      <input type="hidden" name="language" value="fr">
      <div class="quote-form-grid">
        <div class="quote-field"><label for="quote-full-name">Nom complet *</label><input id="quote-full-name" name="fullName" autocomplete="name" maxlength="180" required></div>
        <div class="quote-field"><label for="quote-email">Adresse e-mail *</label><input id="quote-email" name="email" type="email" autocomplete="email" maxlength="254" required></div>
        <div class="quote-field"><label for="quote-departure">Date de départ souhaitée</label><input id="quote-departure" name="departureDate" type="date"></div>
        <div class="quote-field"><label for="quote-return">Date de retour souhaitée</label><input id="quote-return" name="returnDate" type="date"></div>
        <div class="quote-field full"><label for="quote-travelers">Nombre de voyageurs</label><input id="quote-travelers" name="travelerCount" type="number" min="1" max="100" step="1" inputmode="numeric" placeholder="Ex. : 2"></div>
        <div class="quote-field full"><label for="quote-message">Parlez-nous de votre projet *</label><textarea id="quote-message" name="message" maxlength="5000" required placeholder="Vos envies, les activités souhaitées, votre rythme de voyage…"></textarea></div>
      </div>
      <label class="quote-consent"><input type="checkbox" name="privacyConsent" required><span>J’accepte que mes informations soient utilisées pour traiter ma demande de voyage. *</span></label>
      <button class="quote-submit" type="submit">Envoyer ma demande ↗</button>
      <p class="quote-feedback" id="quote-feedback" role="status" aria-live="polite"></p>
    </form>
  </section>
</div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
(() => {
  const node = document.getElementById('circuit-madagascar-map');
  if (!node) return;
  const zone = <?=json_encode(['label' => $mapZone['label'], 'lat' => $mapZone['lat'], 'lng' => $mapZone['lng'], 'zoom' => $mapZone['zoom']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)?>;
  const routeStops = <?=json_encode((function () use ($days, $mapZone) {
    $geoRegistry = require dirname(__DIR__) . '/src/geo-registry.php';
    $places = $geoRegistry['destinations'] ?? [];
    $regions = $geoRegistry['regions'] ?? [];
    $normalize = static function ($value): string {
      $value = mb_strtolower(trim((string)$value), 'UTF-8');
      $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $value);
      return preg_replace('/[^a-z0-9]+/', ' ', $ascii === false ? $value : $ascii) ?? $value;
    };
    $aliases = [];
    foreach ($places as $place) {
      foreach (array_merge([$place['name']], $place['keys'] ?? []) as $alias) {
        $key = trim($normalize($alias));
        if ($key !== '') $aliases[$key] = $place;
      }
    }
    // Les régions sont aussi reconnues, mais leur repère est le chef-lieu officiel du registre.
    foreach ($regions as $region) {
      $capital = trim((string)($region['capital'] ?? ''));
      $lat = null; $lng = null;
      foreach ($places as $place) {
        if ($capital !== '' && $normalize($place['name']) === $normalize($capital)) {
          $lat = (float)$place['lat']; $lng = (float)$place['lng']; break;
        }
      }
      if ($lat === null && isset($region['lat'], $region['lng'])) {
        $lat = (float)$region['lat']; $lng = (float)$region['lng'];
      }
      if ($lat !== null && $lng !== null) {
        $aliases[trim($normalize($region['name']))] = [
          'name' => $capital !== '' ? $capital : $region['name'],
          'lat' => $lat, 'lng' => $lng, 'keys' => []
        ];
      }
    }
    // Longer aliases first avoids a short name masking a more precise destination.
    uksort($aliases, static fn($a, $b) => strlen($b) <=> strlen($a));
    $found = [];
    // Une destination n'apparaît qu'une fois sur la carte, à sa première journée.
    // Le programme journalier reste inchangé ; seul l'affichage cartographique déduplique.
    $seen = [];
    foreach ($days as $dayIndex => $day) {
      $dayNumber = (int)($day['day'] ?? $day['dayNumber'] ?? ($dayIndex + 1));
      $location = trim((string)($day['location'] ?? ''));
      $lat = $day['lat'] ?? null; $lng = $day['lng'] ?? null;
      if ($location !== '' && $lat !== null && $lng !== null && is_numeric($lat) && is_numeric($lng)) {
        $key = $normalize($location);
        if ($key !== '' && !isset($seen[$key])) {
          $found[] = ['name'=>$location,'lat'=>(float)$lat,'lng'=>(float)$lng,'day'=>$dayNumber];
          $seen[$key] = true;
        }
      }
      // Chercher les lieux dans tous les champs textuels du jour, pas seulement location/title.
      $parts = [];
      foreach (['location','title','subtitle','description','overnight'] as $field) {
        if (isset($day[$field]) && is_scalar($day[$field])) $parts[] = (string)$day[$field];
      }
      $text = $normalize(implode(' ', $parts));
      if ($text === '') continue;
      $matches = [];
      foreach ($aliases as $alias => $place) {
        $pattern = '/(?<![a-z0-9])' . preg_quote($alias, '/') . '(?![a-z0-9])/';
        if (preg_match($pattern, $text, $match, PREG_OFFSET_CAPTURE) === 1) {
          $matches[] = ['position'=>$match[0][1], 'alias'=>$alias, 'place'=>$place];
        }
      }
      usort($matches, static fn($a, $b) => $a['position'] <=> $b['position'] ?: strlen($b['alias']) <=> strlen($a['alias']));
      foreach ($matches as $match) {
        $place = $match['place'];
        $key = $normalize($place['name']);
        if ($key === '' || isset($seen[$key])) continue;
        $found[] = ['name'=>$place['name'],'lat'=>(float)$place['lat'],'lng'=>(float)$place['lng'],'day'=>$dayNumber];
        $seen[$key] = true;
      }
    }
    // Aucun point n'est ajouté sans coordonnées vérifiées dans le registre ou dans le jour structuré.
    return $found;
  })(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)?>;
  // OpenStreetMap via Leaflet. Les coordonnées restent celles du registre existant.
  if (!window.L) {
    node.innerHTML = '<p class="map-error">La carte n’a pas pu être chargée. Actualisez la page après avoir vérifié votre connexion.</p>';
    return;
  }
  node.classList.add('leaflet-circuit-map');
  const map = L.map(node, {zoomControl:true,scrollWheelZoom:false,dragging:false,doubleClickZoom:false,touchZoom:false,boxZoom:false,keyboard:false,attributionControl:true});
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom:18,
    attribution:'&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>'
  }).addTo(map);
  const stops = (Array.isArray(routeStops) ? routeStops : [])
    .filter(stop => Number.isFinite(Number(stop.lat)) && Number.isFinite(Number(stop.lng)))
    .map((stop,index) => ({...stop,index,lat:Number(stop.lat),lng:Number(stop.lng),day:Number(stop.day)}));
  const markers = [];
  const bounds = [];
  const dayCards = [...document.querySelectorAll('.day[data-day]')];
  stops.forEach(stop => {
    const makeStopIcon = active => L.divIcon({
      className:'circuit-stop-dot-wrap',
      html:'<span style="display:block;width:'+(active? '16px':'12px')+';height:'+(active? '16px':'12px')+';border-radius:50%;background:#a63827;border:'+(active?'3px':'2px')+' solid #fff;box-shadow:0 0 0 2px rgba(166,56,39,.35),0 2px 6px rgba(0,0,0,.4);"></span>',
      iconSize:[active?22:18,active?22:18],
      iconAnchor:[active?11:9,active?11:9]
    });
    const marker = L.marker([stop.lat,stop.lng], {
      icon:makeStopIcon(false),
      zIndexOffset:1000,
      keyboard:false
    }).addTo(map);
    marker.bindTooltip(String(stop.name || ''), {
      permanent:true,
      direction:'right',
      offset:[10,0],
      opacity:1,
      className:'circuit-stop-label'
    });
    marker.on('click', () => {
      const card = dayCards.find(item => Number(item.dataset.day) === stop.day);
      if (card) card.scrollIntoView({behavior:'smooth',block:'center'});
    });
    markers.push({stop,marker});
    bounds.push([stop.lat,stop.lng]);
  });
  if (bounds.length > 1) L.polyline(bounds,{color:'#9c3b2b',weight:2.5,opacity:.8,dashArray:'5 7'}).addTo(map);
  const defaultBounds = bounds.length ? L.latLngBounds(bounds) : L.latLngBounds([[-25.7,43.2],[-12,50.6]]);
  const fitDefault = () => {
    if (defaultBounds.isValid()) map.fitBounds(defaultBounds.pad(.22),{animate:false,maxZoom:7});
    else map.setView([zone.lat || -19,zone.lng || 46.7],5);
    markers.forEach(({marker}) => marker.setIcon(L.divIcon({className:'circuit-stop-dot-wrap',html:'<span style="display:block;width:12px;height:12px;border-radius:50%;background:#a63827;border:2px solid #fff;box-shadow:0 0 0 2px rgba(166,56,39,.35),0 2px 6px rgba(0,0,0,.4);"></span>',iconSize:[18,18],iconAnchor:[9,9]})));
  };
  let activeDay = null, scrollFrame = 0;
  const resetOverview = () => {
    activeDay = null;
    dayCards.forEach(card => card.classList.remove('is-map-active'));
    fitDefault();
  };
  const activateDay = card => {
    if (!card) return resetOverview();
    const day = Number(card.dataset.day);
    if (activeDay === day) return;
    activeDay = day;
    dayCards.forEach(item => item.classList.toggle('is-map-active',item === card));
    if (!markers.length) return fitDefault();
    const exact = markers.filter(({stop}) => stop.day === day);
    const available = exact.length ? exact : markers.filter(({stop}) => Number.isFinite(stop.day));
    if (!available.length) return fitDefault();
    const nearestDay = available.reduce((best,item) => Math.abs(item.stop.day-day) < Math.abs(best-day) ? item.stop.day : best,available[0].stop.day);
    const selected = available.filter(({stop}) => stop.day === nearestDay);
    const active = new Set(selected.map(({stop}) => stop.index));
    markers.forEach(({stop,marker}) => marker.setIcon(L.divIcon({
      className:'circuit-stop-dot-wrap',
      html:'<span style="display:block;width:'+(active.has(stop.index)?'16px':'12px')+';height:'+(active.has(stop.index)?'16px':'12px')+';border-radius:50%;background:'+(active.has(stop.index)?'#d92f20':'#a63827')+';border:'+(active.has(stop.index)?'3px':'2px')+' solid #fff;box-shadow:0 0 0 2px rgba(166,56,39,.35),0 2px 6px rgba(0,0,0,.4);"></span>',
      iconSize:active.has(stop.index)?[22,22]:[18,18],
      iconAnchor:active.has(stop.index)?[11,11]:[9,9]
    })));
    const target = selected[0].stop;
    map.flyTo([target.lat,target.lng],Math.max(map.getZoom(),8),{duration:.55});
    selected.forEach(({marker}) => marker.openTooltip());
  };
  const updateFromScroll = () => {
    cancelAnimationFrame(scrollFrame);
    scrollFrame = requestAnimationFrame(() => {
      if (!dayCards.length) return;
      const targetY = window.innerHeight*.46;
      let nearest = null, distance = Infinity;
      dayCards.forEach(card => {
        const rect = card.getBoundingClientRect();
        const center = Math.max(rect.top,Math.min(targetY,rect.bottom));
        const d = Math.abs(center-targetY);
        if (rect.bottom>0 && rect.top<window.innerHeight && d<distance) {nearest=card;distance=d;}
      });
      const first=dayCards[0], last=dayCards[dayCards.length-1];
      if (window.scrollY+window.innerHeight < first.getBoundingClientRect().top+window.scrollY-100 ||
          last.getBoundingClientRect().bottom < window.innerHeight*.35) resetOverview();
      else if (nearest) activateDay(nearest);
    });
  };
  fitDefault();
  window.addEventListener('scroll',updateFromScroll,{passive:true});
  window.addEventListener('resize',() => {map.invalidateSize({pan:false});fitDefault();updateFromScroll();});
  setTimeout(() => map.invalidateSize({pan:false}),120);

})();
</script>
<script>
document.querySelectorAll('[data-gallery]').forEach((gallery, galleryIndex) => {
  const imgs = [...gallery.querySelectorAll('img')];
  if (!imgs.length) return;
  const prev = gallery.querySelector('.prev');
  const next = gallery.querySelector('.next');
  const count = gallery.querySelector('.gallery-count');
  let index = Math.max(0, imgs.findIndex(img => img.classList.contains('active')));
  gallery.setAttribute('role', 'group');
  gallery.setAttribute('aria-label', 'Galerie photo de l’étape ' + (galleryIndex + 1));
  if (count) count.setAttribute('aria-live', 'polite');
  if (imgs.length < 2) {
    if (prev) prev.hidden = true;
    if (next) next.hidden = true;
  }
  function show(n) {
    index = (n + imgs.length) % imgs.length;
    imgs.forEach((img, i) => {
      img.classList.toggle('active', i === index);
      img.setAttribute('aria-hidden', i === index ? 'false' : 'true');
    });
    if (count) count.textContent = (index + 1) + ' / ' + imgs.length;
  }
  prev?.addEventListener('click', () => show(index - 1));
  next?.addEventListener('click', () => show(index + 1));
  show(index);
});

</script>
<script>
(() => {
  const modal = document.getElementById('quote-modal');
  const form = document.getElementById('quote-request-form');
  if (!modal || !form) return;
  const closeButton = modal.querySelector('[data-close-quote]');
  const feedback = document.getElementById('quote-feedback');
  const submitButton = form.querySelector('[type="submit"]');
  const departure = form.elements.departureDate;
  const returnDate = form.elements.returnDate;
  let previousFocus = null;
  const setFeedback = (message, type = '') => {
    feedback.textContent = message;
    feedback.className = 'quote-feedback' + (type ? ' ' + type : '');
  };
  function openModal() {
    previousFocus = document.activeElement;
    if (submitButton.hidden) {
      form.querySelector('.quote-form-grid').hidden = false;
      form.querySelector('.quote-consent').hidden = false;
      submitButton.hidden = false;
      submitButton.textContent = 'Envoyer ma demande ↗';
      form.reset();
      form.elements.circuitId.value = String(<?= (int)$page['circuit_id'] ?>);
      form.elements.language.value = 'fr';
      returnDate.min = '';
    }
    modal.hidden = false;
    document.body.classList.add('quote-body-lock');
    setFeedback('');
    window.setTimeout(() => form.elements.fullName.focus(), 20);
  }
  function closeModal() {
    modal.hidden = true;
    document.body.classList.remove('quote-body-lock');
    if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
  }
  document.querySelectorAll('[data-open-quote]').forEach(button => button.addEventListener('click', openModal));
  closeButton.addEventListener('click', closeModal);
  modal.addEventListener('click', event => { if (event.target === modal) closeModal(); });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !modal.hidden) closeModal();
  });
  departure.addEventListener('change', () => {
    returnDate.min = departure.value || '';
    if (returnDate.value && departure.value && returnDate.value < departure.value) returnDate.value = '';
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    setFeedback('');
    if (!form.reportValidity()) return;
    if (returnDate.value && departure.value && returnDate.value < departure.value) {
      setFeedback('La date de retour doit être égale ou postérieure à la date de départ.', 'error');
      returnDate.focus();
      return;
    }
    const travelersValue = form.elements.travelerCount.value.trim();
    const payload = {
      fullName: form.elements.fullName.value.trim(),
      email: form.elements.email.value.trim(),
      departureDate: departure.value || null,
      returnDate: returnDate.value || null,
      travelerCount: travelersValue ? Number(travelersValue) : null,
      circuitId: Number(form.elements.circuitId.value),
      message: form.elements.message.value.trim(),
      language: document.documentElement.lang.toLowerCase().startsWith('en') ? 'en' : 'fr',
      privacyConsent: form.elements.privacyConsent.checked
    };
    submitButton.disabled = true;
    submitButton.textContent = 'Envoi en cours…';
    try {
      const response = await fetch('api/quotes.php', {
        method: 'POST',
        headers: {'Content-Type':'application/json','Accept':'application/json'},
        body: JSON.stringify(payload)
      });
      const result = await response.json().catch(() => ({}));
      if (!response.ok) {
        const messages = {
          invalid_email: 'Vérifiez votre adresse e-mail.',
          consent_required: 'Veuillez accepter l’utilisation de vos informations pour envoyer la demande.',
          invalid_departure_date: 'La date de départ n’est pas valide.',
          invalid_return_date: 'La date de retour n’est pas valide.',
          return_before_departure: 'La date de retour doit être égale ou postérieure à la date de départ.',
          invalid_traveler_count: 'Le nombre de voyageurs doit être compris entre 1 et 100.',
          circuit_not_found: 'Ce circuit n’est plus disponible. Actualisez la page puis réessayez.',
          rate_limited: 'Trop de demandes ont été envoyées. Réessayez un peu plus tard.'
        };
        const code = result?.error?.code;
        throw new Error(messages[code] || result?.error?.message || 'Votre demande n’a pas pu être enregistrée. Réessayez.');
      }
      const reference = result?.data?.id;
      form.reset();
      form.elements.circuitId.value = String(payload.circuitId);
      form.elements.language.value = payload.language;
      returnDate.min = '';
      form.querySelector('.quote-form-grid').hidden = true;
      form.querySelector('.quote-consent').hidden = true;
      submitButton.hidden = true;
      setFeedback('Merci pour votre confiance ! ' + payload.fullName + ', votre demande pour « ' + document.getElementById('quote-circuit-title').textContent.trim() + ' » a bien été enregistrée.' + (reference ? ' Référence #' + reference + '.' : ''), 'success');
    } catch (error) {
      setFeedback(error.message || 'Une erreur est survenue. Veuillez réessayer.', 'error');
    } finally {
      submitButton.disabled = false;
      if (!submitButton.hidden) submitButton.textContent = 'Envoyer ma demande ↗';
    }
  });
  modal.addEventListener('transitionend', () => {});
})();
</script>
<?php endif; ?><script src="../../auto-translate.js?v=20261201" defer data-auto-translate data-endpoint="api/translate.php"></script>
<script data-global-nav-toggle>
document.addEventListener("DOMContentLoaded",function(){
 const toggle=document.querySelector(".menu-toggle"),nav=document.querySelector("#primary-nav");
 if(!toggle||!nav)return;
 toggle.addEventListener("click",function(){
  const open=toggle.getAttribute("aria-expanded")!=="true";
  toggle.setAttribute("aria-expanded",String(open));
  nav.classList.toggle("is-open",open);
  toggle.setAttribute("aria-label",open?"Fermer le menu":"Ouvrir le menu");
 });
 nav.querySelectorAll("a").forEach(function(link){link.addEventListener("click",function(){toggle.setAttribute("aria-expanded","false");nav.classList.remove("is-open");});});
});
</script>
</body></html>