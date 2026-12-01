<?php
$articles = [];
$blog_dir = __DIR__ . '/blog/';
foreach (glob($blog_dir . '*.html') as $filepath) {
    $filename = basename($filepath);
    if ($filename === '_TEMPLATE.html') continue;
    $content = file_get_contents($filepath);
    $title = '';
    if (preg_match('/<title>(.*?)<\/title>/s', $content, $m)) {
        $title = trim(explode('—', strip_tags($m[1]))[0]);
    }
    $date = '2025-01-01';
    if (preg_match('/<meta\s+name="article-date"\s+content="([^"]*)"/', $content, $m)) $date = $m[1];
    $cat = 'renovation';
    if (preg_match('/<meta\s+name="article-cat"\s+content="([^"]*)"/', $content, $m)) $cat = $m[1];
    $summary = '';
    if (preg_match('/<meta\s+name="article-summary"\s+content="([^"]*)"/', $content, $m)) $summary = $m[1];
    $image = 'https://images.unsplash.com/photo-1600566752355-35792bedcfea?w=500&q=80';
    if (preg_match('/<meta\s+name="article-image"\s+content="([^"]*)"/', $content, $m)) $image = $m[1];
    $articles[] = ['file'=>$filename,'title'=>$title,'date'=>$date,'ts'=>strtotime($date)?:0,'cat'=>$cat,'summary'=>$summary,'image'=>$image];
}
usort($articles, function($a,$b){return $b['ts']-$a['ts'];});
function fdate($d){$m=['January'=>'Janvier','February'=>'Février','March'=>'Mars','April'=>'Avril','May'=>'Mai','June'=>'Juin','July'=>'Juillet','August'=>'Août','September'=>'Septembre','October'=>'Octobre','November'=>'Novembre','December'=>'Décembre'];$t=strtotime($d);if(!$t)return $d;return date('d',$t).' '.($m[date('F',$t)]??date('F',$t)).' '.date('Y',$t);}
$cats=['renovation'=>'Rénovation','energie'=>'Énergie & aides','cuisine-sdb'=>'Cuisine & SDB','investissement'=>'Investissement'];
?><!DOCTYPE html>
<html lang="fr">
<head>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-5RPQHRD5');</script>
<!-- End Google Tag Manager -->
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-VQVNMTBHNY"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-VQVNMTBHNY');
</script>
<meta charset="UTF-8">
<link rel="icon" href="favicon.ico" type="image/x-icon">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Blog Rénovation Martinique — Conseils & Actualités | REVO TRAVAUX</title>
<meta name="description" content="Conseils travaux, actualités rénovation, aides financières en Martinique. Le blog REVO TRAVAUX.">
<link rel="canonical" href="https://revotravaux.fr/blog.php">
<meta property="og:title" content="Blog Rénovation Martinique — REVO TRAVAUX">
<meta property="og:type" content="website">
<meta property="og:locale" content="fr_FR">
<meta property="og:image" content="https://revotravaux.fr/og-image.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="geo.region" content="MQ">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%;font-size:16px}
body{font-family:'Plus Jakarta Sans','DM Sans',system-ui,-apple-system,sans-serif;color:var(--text);background:var(--white);line-height:1.7;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;overflow-x:hidden}
img{max-width:100%;display:block}a{color:inherit;text-decoration:none}button{cursor:pointer;border:none;background:none;font-family:inherit}ul,ol{list-style:none}input,textarea,select{font-family:inherit;font-size:inherit}
:root{
--gold:#CC9833;--gold-l:#E3BE66;--gold-d:#9C761F;
--dark:#000000;--dark-2:#171717;--white:#FFFFFF;
--cream:#FAF8F5;--cream-2:#F5F2ED;--warm:#EDE8E0;--sand:#F5EEDC;--sand-ink:#2B2417;
--text:#000000;--text-2:#5C544A;--muted:#9A9088;
--border:rgba(0,0,0,0.08);
--radius:10px;--radius-lg:16px;--radius-xl:24px;
--shadow:0 4px 20px rgba(0,0,0,0.06);--shadow-lg:0 12px 40px rgba(0,0,0,0.1);
--font-heading:'Plus Jakarta Sans','DM Sans',system-ui,sans-serif;
--font-body:'Plus Jakarta Sans','DM Sans',system-ui,sans-serif;
--container:1120px;--section-pad:104px;--section-pad-sm:72px;
}
/* ── SIGNATURE : identité visuelle (inspirée des créas Instagram) ─
   Mot-clé surligné en bloc plein, bandeau d'icônes séparées par
   des traits, cartes "feed" avec dégradé bas + titre sur l'image,
   pilule de contact pleine largeur. ────────────────────────────── */
.highlight{display:inline-block;background:rgba(204,152,51,0.75);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);color:#0A0906;padding:2px 12px;border-radius:6px;font-weight:800}
h1 .highlight,h2 .highlight{line-height:1.15}

.icon-strip{display:flex;align-items:stretch;justify-content:space-between;background:var(--white);border:1px solid var(--border);border-radius:var(--radius-xl);padding:22px 8px}
.icon-strip-item{flex:1;display:flex;flex-direction:column;align-items:center;text-align:center;gap:8px;padding:0 10px;position:relative}
.icon-strip-item:not(:last-child)::after{content:'';position:absolute;right:0;top:10%;bottom:10%;width:1px;background:var(--border)}
.icon-strip-item svg{width:24px;height:24px;stroke:var(--gold);fill:none;stroke-width:1.6}
.icon-strip-item span{font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:var(--text-2)}
@media(max-width:700px){.icon-strip{flex-wrap:wrap}.icon-strip-item{flex:1 1 40%;padding:10px}.icon-strip-item:not(:last-child)::after{display:none}}

.feed-card{position:relative;border-radius:var(--radius-xl);overflow:hidden;aspect-ratio:4/5;display:block;background:var(--dark-2)}
.feed-card img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .5s}
.feed-card:hover img{transform:scale(1.06)}
.feed-card::before{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0.15) 0%,transparent 35%,rgba(0,0,0,0.94) 100%);z-index:1}
.feed-card-body{position:absolute;left:0;right:0;bottom:0;padding:20px;z-index:2}
.feed-card-label{display:inline-flex;font-size:0.65rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:rgba(255,255,255,0.95);margin-bottom:8px;padding:4px 10px;border-radius:50px;background:rgba(0,0,0,0.45);backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.15)}
.feed-card-title{font-family:var(--font-heading);font-size:1.15rem;font-weight:800;color:var(--white);line-height:1.25;text-shadow:0 2px 10px rgba(0,0,0,0.6)}

.pill-contact{display:flex;align-items:center;gap:0;background:var(--gold);border-radius:50px;overflow:hidden;max-width:460px;margin:0 auto}
.pill-contact-txt{flex:1;display:flex;align-items:center;gap:10px;padding:14px 20px;color:#0A0906;font-weight:700;font-size:0.9rem}
.pill-contact-num{background:var(--white);color:#0A0906;font-weight:800;padding:14px 22px;border-radius:50px;font-size:0.9rem;white-space:nowrap}
@media(max-width:500px){.pill-contact{flex-direction:column;border-radius:20px}.pill-contact-num{width:100%;text-align:center;border-radius:0}}
/* ── VERRE DÉPOLI (glassmorphism) ──────────────────────────────
   Badges, pastilles et panneaux translucides avec flou d'arrière-
   plan, pour laisser respirer les photos et fonds sombres. ────── */
.glass{background:rgba(255,255,255,0.10);backdrop-filter:blur(16px) saturate(160%);-webkit-backdrop-filter:blur(16px) saturate(160%);border:1px solid rgba(255,255,255,0.18)}
.glass-dark{background:rgba(0,0,0,0.30);backdrop-filter:blur(16px) saturate(140%);-webkit-backdrop-filter:blur(16px) saturate(140%);border:1px solid rgba(255,255,255,0.10)}
.glass-gold{background:rgba(204,152,51,0.16);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid rgba(204,152,51,0.35);color:var(--gold-l)}
.glass-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 18px;border-radius:50px;font-size:0.78rem;font-weight:700}


h1,h2,h3,h4,h5,h6{font-family:var(--font-heading);font-weight:700;line-height:1.2;letter-spacing:-0.02em;color:var(--text)}
h1{font-size:clamp(2rem,4.5vw,3.2rem)}h2{font-size:clamp(1.6rem,3vw,2.4rem)}h3{font-size:1.1rem}
p{line-height:1.75;color:var(--text-2)}
.container{max-width:var(--container);margin:0 auto;padding:0 24px}
.section{padding:var(--section-pad) 0}.section-sm{padding:var(--section-pad-sm) 0}
.sh{text-align:center;max-width:620px;margin:0 auto 64px}.sh h2{margin-bottom:12px}.sh p{font-size:0.95rem;color:var(--text-2)}
.badge{display:inline-flex;align-items:center;gap:6px;padding:6px 16px;border-radius:50px;font-size:0.72rem;font-weight:700;letter-spacing:0.06em;text-transform:uppercase}
.badge-bronze{background:rgba(204,152,51,0.1);color:var(--gold)}.badge-warm{background:var(--warm);color:var(--text-2)}
.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;border-radius:50px;font-size:0.875rem;font-weight:600;transition:all 0.25s ease;white-space:nowrap;border:1.5px solid transparent}
.btn-primary{background:var(--gold);color:var(--white);border-color:var(--gold)}.btn-primary:hover{background:var(--gold-d);transform:translateY(-1px);box-shadow:0 8px 24px rgba(204,152,51,0.25)}
.btn-outline{border-color:var(--border);color:var(--text);background:transparent}.btn-outline:hover{border-color:var(--gold);color:var(--gold)}
.btn-whatsapp{background:#25D366;color:var(--white);border-color:#25D366}.btn-whatsapp:hover{background:#1EBE5A;transform:translateY(-1px)}
.btn-dark{background:var(--dark);color:var(--white);border-color:var(--dark)}.btn-dark:hover{background:var(--dark-2);transform:translateY(-1px)}

/* ── ARTISAN BANNER ─────────────────────────────────────────── */
.artisan-banner{background:var(--gold);padding:10px 0;text-align:center;position:relative;z-index:1001}
.artisan-banner a{color:var(--white);font-size:0.82rem;font-weight:600;display:inline-flex;align-items:center;gap:8px;transition:opacity 0.2s}
.artisan-banner a:hover{opacity:0.85}
.artisan-banner a span{text-decoration:underline}

/* ── NAVIGATION ─────────────────────────────────────────────── */
.nav{position:fixed;top:0;left:0;right:0;z-index:1000;transition:all 0.3s ease}
.has-banner .nav{top:40px}
.nav-solid{background:rgba(255,255,255,0.72);backdrop-filter:blur(20px) saturate(160%);-webkit-backdrop-filter:blur(20px) saturate(160%);border-bottom:1px solid rgba(255,255,255,0.4);box-shadow:0 1px 8px rgba(0,0,0,0.04)}
.nav-dark{background:rgba(245,238,220,0.55);backdrop-filter:blur(20px) saturate(160%);-webkit-backdrop-filter:blur(20px) saturate(160%)}
.nav-inner{display:flex;align-items:center;justify-content:space-between;height:68px;max-width:var(--container);margin:0 auto;padding:0 24px}
.nav-logo{display:flex;align-items:center;gap:0}
.nav-logo img{height:38px;width:auto}
.nav-links{display:flex;align-items:center;gap:4px}
.nav-link{padding:8px 14px;font-size:0.84rem;font-weight:500;color:var(--text-2);border-radius:8px;transition:all 0.2s}
.nav-link:hover{color:var(--text);background:rgba(0,0,0,0.04)}
.nav-link.active{color:var(--gold);font-weight:600}
.nav-cta{margin-left:12px}
.nav-dark .nav-link{color:rgba(43,36,23,0.65)}.nav-dark .nav-link:hover{color:var(--sand-ink);background:rgba(0,0,0,0.05)}
.nav-dark .nav-logo{color:var(--sand-ink)}
.nav-toggle{display:none;width:40px;height:40px;border-radius:8px;align-items:center;justify-content:center;flex-direction:column}
.nav-toggle span{display:block;width:20px;height:2px;background:var(--text);border-radius:2px;transition:all 0.3s}.nav-toggle span:nth-child(2){margin:5px 0}
.nav-dark .nav-toggle span{background:var(--sand-ink)}
@media(max-width:900px){
.nav-toggle{display:flex}
.nav-links{position:fixed;top:0;right:-100%;width:280px;height:100vh;background:var(--white);flex-direction:column;align-items:stretch;padding:80px 24px 24px;gap:4px;transition:right 0.35s ease;box-shadow:-8px 0 40px rgba(0,0,0,0.1);z-index:999}
.nav-links.open{right:0}.nav-link{padding:14px 16px;font-size:1rem;border-radius:12px;color:var(--text)!important}
.nav-cta{margin-left:0;margin-top:12px}.nav-cta .btn{width:100%;justify-content:center}
.nav-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:998}.nav-overlay.open{display:block}
.artisan-banner{font-size:0.75rem;padding:8px 16px}
}

/* ── PAGE HERO ──────────────────────────────────────────────── */
.page-hero{background:var(--dark);padding:140px 0 56px;position:relative;overflow:hidden}
.has-banner .page-hero{padding-top:160px}
.page-hero::after{content:'';position:absolute;inset:0;background:radial-gradient(ellipse at 50% 80%,rgba(204,152,51,0.12),transparent 60%);pointer-events:none}
.page-hero-inner{position:relative;z-index:1;max-width:640px}
.page-hero h1{color:var(--white);margin-bottom:14px}.page-hero p{color:rgba(255,255,255,0.55);font-size:1rem;line-height:1.75}
.breadcrumb{display:flex;align-items:center;gap:6px;font-size:0.78rem;color:rgba(255,255,255,0.35);margin-bottom:20px}
.breadcrumb a{color:rgba(255,255,255,0.5);transition:color 0.2s}.breadcrumb a:hover{color:var(--gold-l)}

/* ── FAQ ────────────────────────────────────────────────────── */
.faq-list{display:flex;flex-direction:column;gap:8px}
.faq-item{background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;transition:all 0.3s}.faq-item:hover{border-color:rgba(204,152,51,0.2)}
.faq-q{padding:18px 22px;display:flex;justify-content:space-between;align-items:center;cursor:pointer;font-size:0.95rem;font-weight:600;color:var(--text);gap:12px;transition:color 0.2s}.faq-q:hover{color:var(--gold)}
.faq-q-icon{font-size:1.3rem;color:var(--muted);transition:transform 0.3s;flex-shrink:0}
.faq-item.open .faq-q-icon{transform:rotate(45deg);color:var(--gold)}
.faq-a{display:none;padding:0 22px 18px;font-size:0.9rem;color:var(--text-2);line-height:1.75}.faq-item.open .faq-a{display:block}

/* ── FILTERS ────────────────────────────────────────────────── */
.filters{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:28px;justify-content:center}
.filter-btn{padding:9px 20px;border:1.5px solid var(--border);border-radius:50px;font-size:0.82rem;font-weight:600;color:var(--text-2);background:var(--white);transition:all 0.2s;cursor:pointer}
.filter-btn:hover,.filter-btn.active{border-color:var(--gold);color:var(--gold);background:rgba(204,152,51,0.05)}

/* ── ZONE CHIPS ─────────────────────────────────────────────── */
.zone-chips{display:flex;flex-wrap:wrap;gap:8px;justify-content:center}
.zone-chip{padding:9px 20px;border:1.5px solid var(--border);border-radius:50px;font-size:0.84rem;font-weight:500;color:var(--text-2);transition:all 0.2s;background:var(--white)}
.zone-chip:hover,.zone-chip.active{border-color:var(--gold);color:var(--gold);background:rgba(204,152,51,0.05)}

/* ── FIELDS ─────────────────────────────────────────────────── */
.field{margin-bottom:16px}.field label{display:block;font-size:0.8rem;font-weight:600;color:var(--text-2);margin-bottom:6px}
.field input,.field textarea,.field select{width:100%;padding:12px 16px;border:1.5px solid var(--border);border-radius:var(--radius);background:var(--cream);font-size:0.9rem;color:var(--text);transition:border-color 0.2s;outline:none}
.field input:focus,.field textarea:focus{border-color:var(--gold)}.field textarea{min-height:80px;resize:vertical}
.field-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:500px){.field-row{grid-template-columns:1fr}}

/* ── FOOTER ─────────────────────────────────────────────────── */
.footer{background:var(--sand);padding:64px 0 0;border-top:1px solid rgba(0,0,0,0.06)}
.footer-grid{display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr;gap:48px;padding-bottom:48px;border-bottom:1px solid rgba(0,0,0,0.08)}
.footer-brand{margin-bottom:14px}.footer-brand img{height:32px;width:auto}
.footer-desc{font-size:0.85rem;color:rgba(43,36,23,0.55);line-height:1.7;margin-bottom:20px;max-width:280px}
.footer h4{font-size:0.78rem;font-weight:700;color:rgba(43,36,23,0.4);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:14px}
.footer-link{display:block;font-size:0.875rem;color:rgba(43,36,23,0.7);padding:5px 0;transition:color 0.2s}.footer-link:hover{color:var(--gold-d)}
.footer-bottom{padding:24px 0;display:flex;align-items:center;justify-content:space-between;font-size:0.78rem;color:rgba(43,36,23,0.4)}
@media(max-width:768px){.footer-grid{grid-template-columns:1fr 1fr;gap:32px}}
@media(max-width:500px){.footer-grid{grid-template-columns:1fr;gap:28px}}

/* ── WA FLOAT ───────────────────────────────────────────────── */
.wa-float{position:fixed;bottom:24px;right:24px;z-index:900;width:56px;height:56px;border-radius:50%;background:#25D366;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(37,211,102,0.35);transition:all 0.3s;animation:waPulse 3s infinite}
.wa-float:hover{transform:scale(1.1)}.wa-float svg{width:28px;height:28px;fill:white}
@keyframes waPulse{0%,100%{box-shadow:0 4px 20px rgba(37,211,102,0.35)}50%{box-shadow:0 4px 30px rgba(37,211,102,0.55)}}

/* ── REVEAL ─────────────────────────────────────────────────── */
.reveal{opacity:0;transform:translateY(24px);transition:opacity 0.6s ease,transform 0.6s ease}
.reveal.visible{opacity:1;transform:none}.reveal-2{transition-delay:0.12s}.reveal-3{transition-delay:0.24s}.reveal-4{transition-delay:0.36s}
.fade-up{opacity:0;transform:translateY(20px);animation:fadeUp 0.7s ease forwards}.fade-up-2{animation-delay:0.1s}.fade-up-3{animation-delay:0.2s}.fade-up-4{animation-delay:0.3s}
@keyframes fadeUp{to{opacity:1;transform:none}}

/* ── BLOG CARDS ─────────────────────────────────────────────── */
.blog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:24px}
.blog-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius-xl);overflow:hidden;transition:all 0.3s;display:flex;flex-direction:column}
.blog-card:hover{box-shadow:var(--shadow-lg);transform:translateY(-3px)}
.blog-card-img{height:200px;overflow:hidden;background:var(--warm)}.blog-card-img img{width:100%;height:100%;object-fit:cover;transition:transform 0.5s}.blog-card:hover .blog-card-img img{transform:scale(1.05)}
.blog-card-body{padding:24px;flex:1;display:flex;flex-direction:column}
.blog-card-date{font-size:0.72rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:8px}
.blog-card-body h3{font-size:1rem;font-weight:700;margin-bottom:8px;line-height:1.4}
.blog-card-body p{font-size:0.875rem;color:var(--text-2);line-height:1.65;margin-bottom:16px;flex:1}
.blog-card-link{font-size:0.82rem;font-weight:700;color:var(--gold);display:inline-flex;align-items:center;gap:5px}

/* ── SVC CARDS ──────────────────────────────────────────────── */
.services-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.svc-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius-xl);padding:32px 28px;transition:all 0.3s;display:block}
.svc-card:hover{box-shadow:var(--shadow-lg);transform:translateY(-4px);border-color:rgba(204,152,51,0.2)}
.svc-num{font-family:var(--font-heading);font-size:2rem;font-weight:800;color:rgba(204,152,51,0.1);line-height:1;margin-bottom:16px}.svc-card:hover .svc-num{color:rgba(204,152,51,0.25)}
.svc-icon{width:48px;height:48px;border-radius:14px;background:rgba(204,152,51,0.07);display:flex;align-items:center;justify-content:center;margin-bottom:18px}
.svc-icon svg{width:22px;height:22px;stroke:var(--gold);fill:none;stroke-width:1.6}
.svc-card h3{font-size:1rem;font-weight:700;margin-bottom:8px}.svc-card p{font-size:0.875rem;color:var(--text-2);line-height:1.7;margin-bottom:18px}
.svc-link{font-size:0.82rem;font-weight:700;color:var(--gold);display:inline-flex;align-items:center;gap:5px;transition:gap 0.2s}.svc-card:hover .svc-link{gap:9px}

/* ── REAL CARDS ──────────────────────────────────────────────── */
.real-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius-xl);overflow:hidden;display:grid;grid-template-columns:1fr 1fr;transition:all 0.3s;cursor:pointer}
.real-card:hover{box-shadow:var(--shadow-lg);transform:translateY(-3px)}
.real-img{overflow:hidden;min-height:200px}.real-img img{width:100%;height:100%;object-fit:cover;transition:transform 0.5s}.real-card:hover .real-img img{transform:scale(1.05)}
.real-body{padding:28px;display:flex;flex-direction:column;justify-content:center}
.real-tag{display:inline-block;padding:4px 14px;background:rgba(204,152,51,0.08);color:var(--gold);border-radius:50px;font-size:0.72rem;font-weight:700;margin-bottom:12px;width:fit-content}
.real-body h3{font-size:1rem;font-weight:700;margin-bottom:10px;line-height:1.35}

/* ── MOBILE ─────────────────────────────────────────────────── */
@media(max-width:900px){.services-grid{grid-template-columns:1fr 1fr}.blog-grid{grid-template-columns:1fr 1fr}}
@media(max-width:600px){
:root{--section-pad:56px;--section-pad-sm:40px}.container{padding:0 16px}
h1{font-size:1.8rem}h2{font-size:1.5rem}
.page-hero{padding:110px 0 36px}.has-banner .page-hero{padding-top:130px}
.sh{margin-bottom:32px}.services-grid,.blog-grid{grid-template-columns:1fr}
.real-card{grid-template-columns:1fr}.real-img{height:200px}
}


.hero{background:var(--sand);position:relative;overflow:hidden;padding:0}
.hero-glow{position:absolute;inset:0;background:radial-gradient(ellipse at 65% 40%,rgba(204,152,51,0.15) 0%,transparent 55%),radial-gradient(ellipse at 10% 80%,rgba(227,190,102,0.05) 0%,transparent 40%);pointer-events:none}
.hero-grid-bg{position:absolute;inset:0;opacity:0.02;background-image:linear-gradient(rgba(227,190,102,1) 1px,transparent 1px),linear-gradient(90deg,rgba(227,190,102,1) 1px,transparent 1px);background-size:56px 56px;pointer-events:none}
.hero-inner{position:relative;z-index:1;display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;min-height:85vh;padding:160px 0 80px}
.hero-eyebrow{display:flex;align-items:center;gap:10px;margin-bottom:24px}
.hero-eyebrow-line{width:36px;height:2px;background:var(--gold);border-radius:1px}
.hero-eyebrow span{font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--gold-d);font-weight:600}
.hero h1{font-size:clamp(2.2rem,4.5vw,3.6rem);font-weight:800;color:var(--sand-ink);margin-bottom:20px;line-height:1.08;letter-spacing:-0.03em}
.hero h1 em{font-style:normal;color:var(--gold-l)}
.hero-sub{font-size:1rem;color:rgba(43,36,23,0.7);line-height:1.8;margin-bottom:36px;max-width:460px}
.hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:48px}
.hero-stats{display:flex;gap:32px;padding-top:32px;border-top:1px solid rgba(0,0,0,0.08);flex-wrap:wrap}
.hero-stat-num{font-family:var(--font-heading);font-size:1.8rem;font-weight:800;color:var(--sand-ink);line-height:1}
.hero-stat-num em{color:var(--gold-l);font-style:normal}
.hero-stat-label{font-size:0.75rem;color:rgba(43,36,23,0.5);margin-top:4px}
.hero-right{position:relative}
.hero-photos{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.hero-photo{border-radius:16px;overflow:hidden;aspect-ratio:4/3;background:var(--dark-2)}
.hero-photo:nth-child(2){margin-top:32px}
.hero-photo img{width:100%;height:100%;object-fit:cover}
.hero-badge{position:absolute;bottom:20px;left:-20px;background:var(--white);border-radius:16px;padding:16px 20px;display:flex;align-items:center;gap:12px;box-shadow:0 20px 50px rgba(0,0,0,0.35)}
.hero-badge-icon{width:40px;height:40px;background:rgba(204,152,51,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0}
.hero-badge-num{font-family:var(--font-heading);font-size:1.3rem;font-weight:800;color:var(--text);line-height:1}
.hero-badge-txt{font-size:0.72rem;color:var(--muted);margin-top:2px}
.promesses{background:var(--white);border-bottom:1px solid var(--border);padding:28px 0}
.promesses-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px}
.promesse{display:flex;align-items:center;gap:14px}
.promesse-icon{width:44px;height:44px;border-radius:12px;background:rgba(204,152,51,0.07);display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0}
.promesse h3{font-size:0.875rem;font-weight:700;color:var(--text);margin-bottom:2px}
.promesse p{font-size:0.78rem;color:var(--muted);line-height:1.4}
.steps-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:0;position:relative}
.steps-grid::before{content:'';position:absolute;top:28px;left:8%;right:8%;height:1px;background:var(--border)}
.step-item{display:flex;flex-direction:column;align-items:center;text-align:center;padding:0 8px;position:relative;z-index:1}
.step-num{width:56px;height:56px;border-radius:50%;background:var(--white);border:1.5px solid var(--border);display:flex;align-items:center;justify-content:center;font-family:var(--font-heading);font-size:1.15rem;font-weight:700;color:var(--text);margin-bottom:16px;transition:all 0.3s}
.step-item:hover .step-num{background:var(--gold);border-color:var(--gold);color:var(--white)}
.step-item h3{font-size:0.84rem;font-weight:700;margin-bottom:6px}.step-item p{font-size:0.78rem;color:var(--muted);line-height:1.55}
.team-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.team-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius-xl);overflow:hidden;text-align:center;transition:all 0.3s}.team-card:hover{box-shadow:var(--shadow-lg);transform:translateY(-3px)}
.team-photo{aspect-ratio:3/4;background:var(--warm);display:flex;align-items:center;justify-content:center;font-size:3rem;overflow:hidden}
.team-body{padding:18px}.team-name{font-family:var(--font-heading);font-size:0.95rem;font-weight:700;margin-bottom:3px}.team-role{font-size:0.78rem;color:var(--muted)}
.avis-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.avis-card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius-xl);padding:28px;transition:all 0.3s}.avis-card:hover{box-shadow:var(--shadow);transform:translateY(-2px)}
.avis-stars{color:#F59E0B;font-size:0.9rem;letter-spacing:2px;margin-bottom:14px}
.avis-text{font-size:0.9rem;font-style:italic;color:var(--text);line-height:1.7;margin-bottom:18px}
.avis-author{display:flex;align-items:center;gap:10px}
.avis-av{width:38px;height:38px;border-radius:50%;background:var(--gold);color:white;font-family:var(--font-heading);font-weight:700;font-size:0.82rem;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.avis-name{font-size:0.84rem;font-weight:700}.avis-loc{font-size:0.75rem;color:var(--muted)}
.energie{background:var(--dark-2);padding:80px 0;position:relative;overflow:hidden}
.energie::after{content:'';position:absolute;right:-100px;top:-50px;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(204,152,51,0.12),transparent 70%);pointer-events:none}
.energie-grid{display:grid;grid-template-columns:1fr 1fr;gap:64px;align-items:center;position:relative;z-index:1}
.energie-cards{display:grid;gap:12px}
.energie-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.07);border-radius:var(--radius-lg);padding:20px 22px;display:flex;gap:14px;align-items:flex-start;transition:all 0.3s}
.energie-card:hover{background:rgba(204,152,51,0.08);border-color:rgba(204,152,51,0.2)}
.energie-card-icon{font-size:1.5rem;flex-shrink:0}.energie-card h3{font-size:0.9rem;font-weight:700;color:var(--white);margin-bottom:4px}
.energie-card p{font-size:0.82rem;color:rgba(255,255,255,0.4);line-height:1.55}
.cta-final{background:var(--dark);padding:96px 0;position:relative;overflow:hidden;text-align:center}
.cta-final::before{content:'';position:absolute;top:-100px;left:50%;transform:translateX(-50%);width:600px;height:300px;border-radius:50%;background:radial-gradient(circle,rgba(204,152,51,0.15),transparent 70%)}
.cta-final h2{font-size:clamp(2rem,4vw,3rem);font-weight:700;color:var(--white);margin-bottom:14px;position:relative}
.cta-final p{font-size:1rem;color:rgba(255,255,255,0.45);max-width:480px;margin:0 auto 36px;position:relative}
.cta-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;position:relative}
@media(max-width:900px){
.hero-inner{grid-template-columns:1fr;gap:32px;min-height:auto;padding:160px 0 48px}.hero-right{display:none}
.promesses-grid{grid-template-columns:1fr 1fr;gap:16px}
.steps-grid{grid-template-columns:1fr;gap:20px}.steps-grid::before{display:none}
.team-grid{grid-template-columns:1fr 1fr}.avis-grid{grid-template-columns:1fr}
.energie-grid{grid-template-columns:1fr;gap:36px}}
@media(max-width:600px){.hero-inner{padding:130px 0 40px}.hero h1{font-size:2rem}.hero-actions{flex-direction:column}.hero-actions .btn{width:100%;justify-content:center}
.hero-stats{gap:20px}.promesses-grid{grid-template-columns:1fr}
.cta-btns{flex-direction:column;align-items:stretch}.cta-btns .btn{justify-content:center}}

/* Dropdown Nav */
.nav-dropdown{position:relative}
.nav-dropdown-menu{display:none;position:absolute;top:100%;left:0;background:#fff;border:1px solid rgba(0,0,0,0.08);border-radius:16px;padding:16px 20px;min-width:220px;box-shadow:0 12px 40px rgba(0,0,0,0.1);z-index:100}
.nav-dropdown:hover .nav-dropdown-menu{display:block}
.dropdown-label{font-size:.68rem;font-weight:700;color:#9A9088;text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px;padding:4px 0}
.dropdown-link{display:block;padding:7px 0;font-size:.875rem;color:#5C544A;transition:color .2s}.dropdown-link:hover{color:#CC9833}
.nav-toggle.is-open span:nth-child(1){transform:rotate(45deg) translate(5px,5px)}
.nav-toggle.is-open span:nth-child(2){opacity:0}
.nav-toggle.is-open span:nth-child(3){transform:rotate(-45deg) translate(5px,-5px)}
@media(max-width:900px){
.nav-dropdown-menu{position:static;display:none;box-shadow:none;border:none;padding:0 0 0 16px;min-width:auto;background:transparent}
.nav-dropdown.open .nav-dropdown-menu{display:block}
.dropdown-label{margin-top:4px}.dropdown-link{padding:6px 0;font-size:.9rem}
}


</style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5RPQHRD5"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div id="main-nav"></div>

<section class="page-hero"><div class="container page-hero-inner">
<div class="breadcrumb"><a href="index.html">Accueil</a><span>/</span><span>Blog</span></div>
<span class="badge badge-bronze" style="margin-bottom:14px">📝 Blog</span>
<h1>Conseils & actualités<br>rénovation Martinique</h1>
<p>Guides pratiques, aides financières, tendances et conseils d'experts pour réussir vos travaux.</p>
</div></section>

<section class="section" style="background:var(--cream-2)"><div class="container">

<div class="filters">
<button class="filter-btn active" onclick="filterBlog('all',this)">Tous (<?= count($articles) ?>)</button>
<?php foreach($cats as $k=>$v):$c=count(array_filter($articles,fn($a)=>$a['cat']===$k));if($c>0):?>
<button class="filter-btn" onclick="filterBlog('<?=$k?>',this)"><?=$v?> (<?=$c?>)</button>
<?php endif;endforeach;?>
</div>

<div class="blog-grid" id="blogGrid">
<?php foreach($articles as $a):?>
<a href="blog/<?=htmlspecialchars($a['file'])?>" class="blog-card reveal" data-cat="<?=htmlspecialchars($a['cat'])?>" style="text-decoration:none;color:inherit">
<div class="blog-card-img"><img src="<?=htmlspecialchars($a['image'])?>" alt="<?=htmlspecialchars($a['title'])?>" loading="lazy"></div>
<div class="blog-card-body">
<div class="blog-card-date"><?=fdate($a['date'])?></div>
<h3><?=htmlspecialchars($a['title'])?></h3>
<p><?=htmlspecialchars($a['summary'])?></p>
<span class="blog-card-link">Lire l'article →</span>
</div></a>
<?php endforeach;?>
<?php if(empty($articles)):?>
<p style="text-align:center;color:var(--muted);grid-column:1/-1;padding:40px">Aucun article pour le moment.</p>
<?php endif;?>
</div>

</div></section>

<div id="main-footer"></div>
<script>

/* ═══════════════════════════════════════════════════════════════
   REVO TRAVAUX — shared.js v6
   ═══════════════════════════════════════════════════════════════ */

const WA_NUMBER = '596696381215';
const WA_DEFAULT_MSG = 'Bonjour REVO TRAVAUX, je souhaite une étude de devis pour mes travaux en Martinique.';
const WA_ARTISAN_MSG = 'Bonjour, je suis artisan ou entreprise BTP en Martinique et je souhaite rejoindre le réseau de sous-traitance REVO TRAVAUX.';
// Liens vers REVO Pilotage : le formulaire de devis et la candidature partenaire savent de quelle page vient le visiteur
const PILOTAGE = 'https://pilotage.revotravaux.fr';
const PAGE_SRC = location.pathname.replace(/^\/+|\/+$/g, '').replace(/\.(html|php)$/, '') || 'accueil';
const DEVIS_URL = PILOTAGE + '/devis?src=' + encodeURIComponent(PAGE_SRC);
const PARTENAIRE_URL = PILOTAGE + '/partenaire?src=' + encodeURIComponent(PAGE_SRC);
let LOGO_COLOR = 'images/site/web/logo-couleur.png';
let LOGO_WHITE = 'images/site/web/logo-blanc.png';

/* ── NAVIGATION ─────────────────────────────────────────────── */
function buildNav(activeSlug) {
  const isHome = activeSlug === '' || activeSlug === 'index';
  const navClass = isHome ? 'nav nav-dark' : 'nav nav-solid';
  const realActive = activeSlug === 'realisations' || activeSlug === 'equipe';

  document.getElementById('main-nav').innerHTML = `
    <div class="artisan-banner">
      <a href="${PARTENAIRE_URL}" target="_blank" rel="noopener">
        🔨 Entreprises &amp; artisans BTP Martinique ? <span>Devenez partenaire sous-traitant →</span>
      </a>
    </div>
    <nav class="${navClass}" id="mainNav">
      <div class="nav-inner">
        <a href="index.html" class="nav-logo"><img id="navLogoImg" src="${LOGO_COLOR}" alt="REVO TRAVAUX" height="34"></a>
        <div class="nav-links" id="navLinks">
          <a href="index.html" class="nav-link${activeSlug === '' ? ' active' : ''}">Accueil</a>
          <div class="nav-dropdown">
            <a href="services.html" class="nav-link${activeSlug === 'services' ? ' active' : ''}">Services ▾</a>
            <div class="nav-dropdown-menu">
              <div class="dropdown-label">RÉALISÉ PAR NOS ÉQUIPES</div>
              <a href="service-renovation-complete.html" class="dropdown-link">Rénovation complète</a>
              <a href="service-cuisine.html" class="dropdown-link">Cuisine</a>
              <a href="service-salle-de-bain.html" class="dropdown-link">Salle de bain</a>
              <a href="service-electricite.html" class="dropdown-link">Électricité</a>
              <a href="service-plomberie.html" class="dropdown-link">Plomberie</a>
              <div class="dropdown-label" style="margin-top:8px">ÉNERGIE</div>
              <a href="service-renovation-energetique.html" class="dropdown-link">Rénovation énergétique</a>
              <div class="dropdown-label" style="margin-top:8px">AMO / COURTAGE</div>
              <a href="services.html#amo" class="dropdown-link">Coordination de chantier</a>
              <div class="dropdown-label" style="margin-top:8px">REVO COVER</div>
              <a href="/revocover-catalogue/" class="dropdown-link">Catalogue Revo Cover</a>
            </div>
          </div>
          <div class="nav-dropdown">
            <a href="realisations.php" class="nav-link${realActive ? ' active' : ''}">Réalisations ▾</a>
            <div class="nav-dropdown-menu">
              <a href="realisations.php" class="dropdown-link">Nos chantiers</a>
              <a href="equipe.html" class="dropdown-link">Notre équipe</a>
            </div>
          </div>
          <a href="blog.php" class="nav-link${activeSlug === 'blog' ? ' active' : ''}">Blog</a>
          <div class="nav-dropdown">
            <a href="zones.html" class="nav-link${activeSlug === 'zones' ? ' active' : ''}">Zones ▾</a>
            <div class="nav-dropdown-menu">
              <a href="zone-fort-de-france.html" class="dropdown-link">Fort-de-France</a>
              <a href="zone-le-lamentin.html" class="dropdown-link">Le Lamentin</a>
              <a href="zone-schoelcher.html" class="dropdown-link">Schoelcher</a>
              <a href="zone-les-trois-ilets.html" class="dropdown-link">Les Trois-Îlets</a>
              <a href="zone-le-robert.html" class="dropdown-link">Le Robert</a>
              <a href="zone-le-marin.html" class="dropdown-link">Le Marin</a>
              <a href="zones.html" class="dropdown-link" style="color:var(--gold);font-weight:700;margin-top:6px">Voir toutes →</a>
            </div>
          </div>
          <a href="faq.html" class="nav-link${activeSlug === 'faq' ? ' active' : ''}">FAQ</a>
          <a href="devis-ia.html" class="nav-link${activeSlug === 'devis-ia' ? ' active' : ''}">🤖 Devis</a>
          <div class="nav-dropdown">
            <a href="/suivi-chantier/" class="nav-link" style="white-space:nowrap">Clients ▾</a>
            <div class="nav-dropdown-menu">
              <a href="/suivi-chantier/" class="dropdown-link">Suivi de chantier</a>
              <a href="/revocover-catalogue/" class="dropdown-link">Catalogue Revo Cover</a>
            </div>
          </div>
          <div class="nav-cta">
            <a href="${DEVIS_URL}" target="_blank" rel="noopener" class="btn btn-primary" style="padding:10px 20px;font-size:0.82rem">Étude de devis gratuite</a>
          </div>
        </div>
        <div class="nav-overlay" id="navOverlay" onclick="closeNav()"></div>
        <button class="nav-toggle" id="navToggle" onclick="toggleNav()" aria-label="Menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </nav>`;

  document.body.classList.add('has-banner');

  if (isHome) {
    window.addEventListener('scroll', () => {
      const nav = document.getElementById('mainNav');
      if (!nav) return;
      if (window.scrollY > 80) {
        nav.classList.remove('nav-dark');
        nav.classList.add('nav-solid');
      } else {
        nav.classList.remove('nav-solid');
        nav.classList.add('nav-dark');
      }
    });
  }
}

function toggleNav() {
  const nl = document.getElementById('navLinks');
  const ov = document.getElementById('navOverlay');
  const tb = document.getElementById('navToggle');
  nl.classList.toggle('open');
  ov.classList.toggle('open');
  const isOpen = nl.classList.contains('open');
  document.body.style.overflow = isOpen ? 'hidden' : '';
  if (tb) tb.classList.toggle('is-open', isOpen);
}
function closeNav() {
  document.getElementById('navLinks').classList.remove('open');
  document.getElementById('navOverlay').classList.remove('open');
  document.body.style.overflow = '';
  const tb = document.getElementById('navToggle');
  if (tb) tb.classList.remove('is-open');
}

/* ── FOOTER ─────────────────────────────────────────────────── */
function buildFooter() {
  document.getElementById('main-footer').innerHTML = `
    <footer class="footer"><div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand"><img src="${LOGO_COLOR}" alt="REVO TRAVAUX" height="30"></div>
          <p class="footer-desc">Entreprise de rénovation en Martinique. Nos équipes réalisent vos travaux, nous pilotons la sous-traitance quand c'est utile, et coordonnons votre chantier de A à Z. Étude de devis gratuite sous 24h.</p>
        </div>
        <div><h4>Services</h4>
          <a href="service-renovation-complete.html" class="footer-link">Rénovation complète</a>
          <a href="service-cuisine.html" class="footer-link">Cuisine & salle de bain</a>
          <a href="service-renovation-energetique.html" class="footer-link">Rénovation énergétique</a>
          <a href="service-electricite.html" class="footer-link">Électricité & plomberie</a>
          <a href="/revocover-catalogue/" class="footer-link">Catalogue Revo Cover</a>
          <a href="services.html" class="footer-link">Tous les services</a>
        </div>
        <div><h4>Ressources</h4>
          <a href="realisations.php" class="footer-link">Réalisations</a>
          <a href="equipe.html" class="footer-link">Notre équipe</a>
          <a href="devis-ia.html" class="footer-link">🤖 Étude de devis</a>
          <a href="/suivi-chantier/" class="footer-link">Suivre mon chantier</a>
          <a href="blog.php" class="footer-link">Blog</a>
          <a href="faq.html" class="footer-link">FAQ</a>
          <a href="mentions-legales.html" class="footer-link">Mentions légales</a>
        </div>
        <div><h4>Contact</h4>
          <a href="tel:+596696381215" class="footer-link">0696 38 12 15</a>
          <a href="mailto:contact@revotravaux.fr" class="footer-link">contact@revotravaux.fr</a>
          <a href="https://wa.me/${WA_NUMBER}" target="_blank" class="footer-link">WhatsApp →</a>
          <p style="font-size:0.78rem;color:rgba(43,36,23,0.45);margin-top:12px;line-height:1.5">Habitation Case Navire<br>97233 Schoelcher, Martinique</p>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© ${new Date().getFullYear()} REVO TRAVAUX</span>
        <span>Martinique · French Caribbean</span>
      </div>
    </div></footer>`;
}

/* ── WHATSAPP FLOAT ─────────────────────────────────────────── */
function addWA(msg) {
  const text = msg || WA_DEFAULT_MSG;
  document.body.insertAdjacentHTML('beforeend', `
    <a href="https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(text)}" target="_blank" class="wa-float" aria-label="WhatsApp">
      <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>`);
}

/* ── LOCAL SEO SCHEMA (JSON-LD) ────────────────────────────────
   Injecté sur chaque page pour le référencement local :
   rénovation Martinique, courtage travaux Martinique, étude de devis. */
function injectSchema() {
  if (document.getElementById('revo-schema')) return;
  const schema = {
    "@context": "https://schema.org",
    "@type": "HomeAndConstructionBusiness",
    "@id": "https://revotravaux.fr/#organization",
    "name": "REVO TRAVAUX",
    "alternateName": "Revo Travaux Martinique",
    "url": "https://revotravaux.fr/",
    "logo": "https://revotravaux.fr/images/site/web/logo-couleur.png",
    "image": "https://revotravaux.fr/og-image.jpg",
    "description": "REVO TRAVAUX réalise vos travaux de rénovation en Martinique avec ses propres équipes, pilote la sous-traitance d'artisans certifiés et coordonne votre chantier de A à Z (AMO). Étude de devis gratuite sous 24h.",
    "telephone": "+596696381215",
    "email": "contact@revotravaux.fr",
    "priceRange": "€€",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "Habitation Case Navire",
      "addressLocality": "Schoelcher",
      "postalCode": "97233",
      "addressRegion": "Martinique",
      "addressCountry": "FR"
    },
    "areaServed": ["Fort-de-France","Le Lamentin","Schoelcher","Saint-Joseph","Le Robert","Le François","Sainte-Marie","Le Marin","Les Trois-Îlets","Le Diamant","Sainte-Anne","Le Vauclin","La Trinité","Rivière-Pilote","Ducos"],
    "sameAs": []
  };
  const s = document.createElement('script');
  s.type = 'application/ld+json';
  s.id = 'revo-schema';
  s.textContent = JSON.stringify(schema);
  document.head.appendChild(s);
}

/* ── REVEAL ON SCROLL ───────────────────────────────────────── */
function initReveals() {
  const obs = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add('visible');
    });
  }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
}
document.addEventListener('DOMContentLoaded', initReveals);
if (document.readyState !== 'loading') initReveals();

/* ── FAQ ACCORDION ──────────────────────────────────────────── */
document.addEventListener('click', e => {
  const q = e.target.closest('.faq-q');
  if (!q) return;
  const item = q.closest('.faq-item');
  const wasOpen = item.classList.contains('open');
  item.closest('.faq-list')?.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
  if (!wasOpen) item.classList.add('open');
});

/* ── FILTERS ────────────────────────────────────────────────── */
function initFilters(btnClass, dataAttr) {
  document.querySelectorAll('.' + btnClass).forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.' + btnClass).forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter || btn.getAttribute('data-filter');
      document.querySelectorAll('[' + dataAttr + ']').forEach(card => {
        card.style.display = (filter === 'all' || card.getAttribute(dataAttr) === filter) ? '' : 'none';
      });
    });
  });
}
</script>
<script>buildNav('blog');buildFooter();addWA();injectSchema();
function filterBlog(cat,btn){
document.querySelectorAll('.filter-btn').forEach(function(b){b.classList.remove('active')});
btn.classList.add('active');
document.querySelectorAll('#blogGrid .blog-card').forEach(function(card){
card.style.display=(cat==='all'||card.getAttribute('data-cat')===cat)?'':'none';
});
}
</script>
</body>
</html>