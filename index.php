<?php
// ============================================================
// AquaSense DZ — Main Application
// ============================================================
require_once __DIR__ . '/includes/config.php';
startSecureSession();

$translations = require __DIR__ . '/includes/translations.php';
$lang = getLang();
$dir  = $lang === 'ar' ? 'rtl' : 'ltr';
$font = $lang === 'ar' ? '"Cairo", sans-serif' : '"Poppins", sans-serif';

// Helper: translate
function tr(string $key, array $translations, string $lang): string {
    return $translations[$key][$lang] ?? $translations[$key]['fr'] ?? $key;
}
function T(string $key) {
    global $translations, $lang;
    return tr($key, $translations, $lang);
}

$user = currentUser();

// Neighborhoods list
$neighborhoods = [
    "الحي الإداري العالية","Hai remaiche","Hai sidi barkat","Hai la gare","Hai dalia",
    "Hai en nasr","Hai el istiklal","Hai el izdihar","Hai ferhat","Hai dhalaa",
    "حي 100 مسكن تساهمي بير زعبوب العالية","حي 80 مسكن تساهمي","حي 96 مسكن تساهمي بير زعبوب",
    "العالية شمالية جديد","حي 222 العالية الشرقية بسكرة","Hai el fedjer","Hai es salam",
    "Hai el moudjahidine biskra","Hai star el melouk biskra","Hai el boukhari biskra",
    "حي حساني علي (الحوزة)","حي الحرية 89 (شعبة روبة)","حي 17 تعاونية الوداد",
    "حي 300 مسكن بسكرة","حي 400 مسكن بسكرة","حي 200 مسكن بسكرة","الحي الجامعي بسكرة",
    "حي بن طالب","حي قداشة","Hai el oued nord","Hai el oued sud","Hai el badr",
    "Hai djenan ben yakoub","Hai ras el karia","Hai madjniche","Hai el messala",
    "Hai el messid","Hai bab el derb","حي سيدي غزال بسكرة","Hai el amel","Hai bouaassid",
    "برج الترك","Hai ennour","El alia est","الحي الأولمبي بسكرة","حي 520 مسكن",
    "حي 350 مسكن تساهمي الكورس بسكرة","حي مرزوق","حي 140 مسكن بسكرة (دبلة)",
    "حي 302 تساهمي الشهيد علي حفناوي","حي 64 مسكن العالية","حي 1000 مسكن ليميل",
    "حي الهدى طريق سيدي عقبة","حي 2000 مسكن (الشناوة)","حي زكراوي",
    "32 سكن ترقوي الاخوة حرابي","سكنات الوكالة العقارية 176 مسكن",
    "حي زكراوي 156 مسكن طريق طولقة بسكرة","حي السعادة","حي الزيتونة بسكرة"
];

$problemTypes = [
    "النفايات","الصرف الصحي","المياه الصالحة للشرب","نظافة الشوارع",
    "الكهرباء","الغاز","الانترنت","الأمن","طرق وأرصفة","الإنارة العمومية",
    "تسرب مياه الشرب","انسداد قنوات الصرف الصحي","عطل في الضخ",
    "مياه ملوثة أو غير صالحة للشرب","انقطاع المياه","تلف أنبوب رئيسي",
    "فيضان من الصرف","تسرب في العداد","ضغط منخفض جداً","مشكلة أخرى"
];

// Pass data to JS
$jsConfig = json_encode([
    'lang'         => $lang,
    'dir'          => $dir,
    'user'         => $user ? array_diff_key($user, ['password_hash' => '']) : null,
    'neighborhoods'=> $neighborhoods,
    'problemTypes' => $problemTypes,
    'apiUrl'       => 'api/index.php',
    'appEmail'     => APP_EMAIL,
    'appPhone'     => APP_PHONE,
], JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= T('app_name') ?> — <?= T('tagline') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root {
      --primary:#0EA5E9;--primary-dark:#0284C7;--primary-light:#E0F2FE;
      --secondary:#38BDF8;--accent:#F59E0B;--success:#10B981;--danger:#EF4444;
      --bg-body:#F8FAFC;--bg-surface:#FFFFFF;
      --text-main:#0F172A;--text-muted:#64748B;--text-light:#94A3B8;
      --border-color:#E2E8F0;
      --radius-sm:8px;--radius-md:12px;--radius-lg:20px;--radius-xl:32px;--radius-full:9999px;
      --shadow-sm:0 1px 2px rgba(0,0,0,.05);
      --shadow-md:0 4px 6px -1px rgba(0,0,0,.07),0 2px 4px -1px rgba(0,0,0,.04);
      --shadow-lg:0 10px 25px -3px rgba(0,0,0,.07),0 4px 6px -2px rgba(0,0,0,.03);
      --font-main:<?= $font ?>;--font-en:"Poppins",sans-serif;--font-ar:"Cairo",sans-serif;
      --transition:all .2s ease;
    }
    *{margin:0;padding:0;box-sizing:border-box}
    html{scroll-behavior:smooth;background:#0F172A}
    body{font-family:var(--font-main);background:var(--bg-body);color:var(--text-main);line-height:1.6;overflow-x:hidden}
    a{text-decoration:none;color:inherit}ul{list-style:none}
    button{font-family:inherit;cursor:pointer;border:none;outline:none;background:none}
    .container{max-width:1280px;margin:0 auto;padding:0 24px}
    .flex{display:flex}.items-center{align-items:center}.justify-between{justify-content:space-between}
    .justify-center{justify-content:center}.flex-col{flex-direction:column}
    .gap-2{gap:8px}.gap-3{gap:12px}.gap-4{gap:16px}.gap-6{gap:24px}
    .text-center{text-align:center}.font-bold{font-weight:700}
    .text-primary{color:var(--primary)}.text-muted{color:var(--text-muted)}
    .w-full{width:100%}.hidden{display:none!important}
    h1,h2,h3,h4,h5{font-weight:700;line-height:1.2;color:var(--text-main)}

    /* BUTTONS */
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:12px 28px;border-radius:var(--radius-full);font-weight:700;font-size:15px;transition:var(--transition);gap:8px;font-family:inherit}
    .btn-primary{background:var(--primary);color:#fff;box-shadow:0 4px 14px rgba(14,165,233,.3)}
    .btn-primary:hover{background:var(--primary-dark);transform:translateY(-2px);box-shadow:0 6px 20px rgba(14,165,233,.4)}
    .btn-outline{border:2px solid var(--border-color);color:var(--text-main);background:transparent}
    .btn-outline:hover{border-color:var(--primary);color:var(--primary);background:var(--primary-light)}
    .btn-white{background:#fff;color:var(--primary);box-shadow:var(--shadow-md)}
    .btn-white:hover{transform:translateY(-2px);box-shadow:var(--shadow-lg)}
    .btn-success{background:#10B981;color:#fff}.btn-danger{background:#EF4444;color:#fff}
    .btn-sm{padding:8px 16px;font-size:13px}
    .btn-xs{padding:5px 12px;font-size:12px}
    .btn:disabled{opacity:.5;cursor:not-allowed;transform:none!important}

    /* HEADER */
    .header{background:var(--bg-surface);position:sticky;top:0;z-index:50;box-shadow:var(--shadow-sm);border-bottom:1px solid var(--border-color)}
    .header-inner{display:flex;justify-content:space-between;align-items:center;height:72px}
    .logo{display:flex;align-items:center;gap:10px;font-size:20px;font-weight:800;color:var(--primary-dark);cursor:pointer;font-family:var(--font-en)}
    .logo-icon{width:40px;height:40px;background:linear-gradient(135deg,var(--primary),var(--secondary));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px}
    .nav-links{display:flex;gap:28px;align-items:center}
    .nav-link{font-weight:600;color:var(--text-muted);transition:var(--transition);font-size:14px;position:relative;cursor:pointer;font-family:inherit}
    .nav-link:hover,.nav-link.active{color:var(--primary)}
    .nav-link.active::after{content:"";position:absolute;bottom:-6px;left:0;right:0;height:3px;background:var(--primary);border-radius:4px}
    .header-actions{display:flex;align-items:center;gap:10px}
    .lang-btn{font-weight:600;color:var(--text-muted);cursor:pointer;padding:6px 14px;border-radius:var(--radius-full);background:var(--bg-body);border:1px solid var(--border-color);transition:var(--transition);font-size:13px;font-family:var(--font-en)}
    .lang-btn:hover,.lang-btn.active{background:var(--primary-light);color:var(--primary);border-color:var(--primary)}
    .lang-separator{color:var(--border-color);font-size:12px}

    /* HERO */
    .hero{position:relative;padding:80px 0 120px;background:linear-gradient(135deg,var(--bg-body) 0%,#E0F2FE 100%);overflow:hidden}
    .hero::before{content:"";position:absolute;top:-20%;right:-10%;width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(14,165,233,.15) 0%,transparent 70%);pointer-events:none}
    .hero::after{content:"";position:absolute;bottom:-10%;left:-5%;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(56,189,248,.1) 0%,transparent 70%);pointer-events:none}
    .hero-content{position:relative;z-index:1;max-width:780px;margin:0 auto;text-align:center}
    .hero-badge{display:inline-flex;align-items:center;gap:8px;padding:8px 18px;background:rgba(14,165,233,.12);color:var(--primary-dark);border-radius:var(--radius-full);font-weight:700;font-size:14px;margin-bottom:28px;border:1px solid rgba(14,165,233,.2)}
    .hero-title{font-size:48px;margin-bottom:20px;line-height:1.25}
    .hero-title span{color:var(--primary)}
    .hero-desc{font-size:17px;color:var(--text-muted);margin-bottom:36px;max-width:580px;margin-left:auto;margin-right:auto}
    .hero-actions{display:flex;justify-content:center;gap:14px;flex-wrap:wrap}

    /* QUICK ACTIONS */
    .quick-actions-wrapper{margin-top:-60px;position:relative;z-index:10;padding-bottom:60px}
    .quick-actions{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
    .action-card{background:var(--bg-surface);border-radius:var(--radius-lg);padding:28px;box-shadow:var(--shadow-lg);text-align:center;transition:var(--transition);border:1px solid rgba(255,255,255,.5);position:relative;overflow:hidden;cursor:pointer}
    .action-card::before{content:"";position:absolute;top:0;left:0;right:0;height:3px;background:var(--primary);transform:scaleX(0);transition:var(--transition);transform-origin:center}
    .action-card:hover{transform:translateY(-6px);box-shadow:0 20px 40px rgba(14,165,233,.12)}.action-card:hover::before{transform:scaleX(1)}
    .action-icon{width:72px;height:72px;margin:0 auto 20px;background:var(--primary-light);color:var(--primary);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:32px;transition:var(--transition)}
    .action-card:hover .action-icon{background:var(--primary);color:#fff;transform:scale(1.1)}
    .action-title{font-size:18px;margin-bottom:10px}.action-desc{color:var(--text-muted);font-size:13px;line-height:1.6}

    /* SECTIONS */
    .section{padding:80px 0}.section-alt{background:var(--bg-surface)}
    .section-header{text-align:center;margin-bottom:56px}
    .section-badge{display:inline-flex;align-items:center;gap:8px;padding:6px 16px;background:var(--primary-light);color:var(--primary-dark);border-radius:var(--radius-full);font-weight:700;font-size:13px;margin-bottom:16px}
    .section-title{font-size:34px;margin-bottom:14px}
    .section-desc{color:var(--text-muted);font-size:16px;max-width:580px;margin:0 auto}

    /* STEPS */
    .steps-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:28px;position:relative}
    .steps-grid::before{content:"";position:absolute;top:40px;left:10%;right:10%;height:2px;background:linear-gradient(90deg,var(--primary),var(--secondary));z-index:0}
    [dir="rtl"] .steps-grid::before{background:linear-gradient(270deg,var(--primary),var(--secondary))}
    .step-card{text-align:center;position:relative;z-index:1}
    .step-num{width:80px;height:80px;background:var(--primary);color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;margin:0 auto 18px;font-family:var(--font-en);box-shadow:0 4px 20px rgba(14,165,233,.35)}
    .step-title{font-size:15px;font-weight:700;margin-bottom:8px}.step-desc{font-size:13px;color:var(--text-muted);line-height:1.6}

    /* SERVICES */
    .services-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
    .service-card{background:var(--bg-surface);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:28px;transition:var(--transition)}
    .service-card:hover{border-color:var(--primary);box-shadow:var(--shadow-lg);transform:translateY(-4px)}
    .service-icon{width:56px;height:56px;background:var(--primary-light);color:var(--primary);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:26px;margin-bottom:18px}
    .service-title{font-size:16px;margin-bottom:8px}.service-desc{color:var(--text-muted);font-size:13px;line-height:1.7}

    /* ABOUT */
    .about-grid{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center}
    .about-visual{background:linear-gradient(135deg,var(--primary-light),#BAE6FD);border-radius:var(--radius-xl);padding:48px;text-align:center}
    .about-visual-icon{font-size:80px;color:var(--primary);margin-bottom:16px;display:block}
    .about-stats{display:grid;grid-template-columns:repeat(2,1fr);gap:20px;margin-top:36px}
    .about-stat{background:var(--bg-surface);border-radius:var(--radius-lg);padding:20px;text-align:center;box-shadow:var(--shadow-sm)}
    .about-stat-val{font-size:32px;font-weight:800;color:var(--primary);font-family:var(--font-en)}
    .about-stat-label{font-size:12px;color:var(--text-muted);margin-top:4px}

    /* CONTACT */
    .contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:start}
    .contact-info-item{display:flex;gap:14px;align-items:flex-start;margin-bottom:28px}
    .contact-icon{width:48px;height:48px;background:var(--primary-light);color:var(--primary);border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
    .contact-link{color:var(--primary);font-weight:600;word-break:break-all}
    .contact-link:hover{text-decoration:underline}

    /* FOOTER */
    .footer{background:#0F172A;color:#94A3B8;padding:56px 0 28px}
    .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:40px;margin-bottom:40px}
    .footer-brand p{font-size:13px;line-height:1.8;max-width:260px;margin-top:12px}
    .footer-col h4{color:#fff;font-size:15px;margin-bottom:18px}
    .footer-col ul li{margin-bottom:10px}
    .footer-col ul li a{color:#94A3B8;font-size:13px;transition:var(--transition);cursor:pointer}
    .footer-col ul li a:hover{color:var(--primary)}
    .footer-bottom{border-top:1px solid rgba(255,255,255,.08);padding-top:28px;display:flex;justify-content:space-between;align-items:center;font-size:13px}
    .footer-logo-text{color:#fff;font-size:18px;font-weight:800;font-family:var(--font-en)}

    /* APP VIEWS */
    .app-view{display:none;padding:36px 0 72px;animation:fadeIn .35s ease}
    .app-view.active{display:block}
    @keyframes fadeIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}

    /* DASHBOARD */
    .dashboard-layout{display:grid;grid-template-columns:260px 1fr;gap:28px}
    .sidebar{background:var(--bg-surface);border-radius:var(--radius-lg);padding:20px;box-shadow:var(--shadow-md);height:fit-content;position:sticky;top:88px;border:1px solid var(--border-color)}
    .user-profile{text-align:center;padding-bottom:20px;border-bottom:1px solid var(--border-color);margin-bottom:20px}
    .avatar{width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:bold;margin:0 auto 12px}
    .user-name{font-size:16px;font-weight:700;margin-bottom:4px}
    .user-role-badge{font-size:12px;color:var(--text-muted);background:var(--bg-body);padding:3px 10px;border-radius:var(--radius-full);display:inline-block;border:1px solid var(--border-color)}
    .sidebar-menu{display:flex;flex-direction:column;gap:4px}
    .menu-item{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:var(--radius-md);color:var(--text-muted);font-weight:600;transition:var(--transition);cursor:pointer;font-size:13px}
    .menu-item:hover,.menu-item.active{background:var(--primary-light);color:var(--primary)}
    .menu-item i{font-size:18px;flex-shrink:0}
    .menu-separator{height:1px;background:var(--border-color);margin:8px 0}
    .dash-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:28px}
    .dash-title{font-size:24px}

    /* STATS */
    .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:24px}
    .stat-box{background:var(--bg-surface);border-radius:var(--radius-lg);padding:18px;box-shadow:var(--shadow-sm);border:1px solid var(--border-color);display:flex;align-items:center;gap:14px;transition:var(--transition)}
    .stat-box:hover{box-shadow:var(--shadow-md);border-color:var(--primary-light);transform:translateY(-2px)}
    .stat-icon{width:48px;height:48px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0}
    .s-blue{background:#E0F2FE;color:#0EA5E9}.s-green{background:#d1fae5;color:#059669}
    .s-orange{background:#ffedd5;color:#ea580c}.s-red{background:#fee2e2;color:#dc2626}.s-purple{background:#f3e8ff;color:#9333ea}
    .stat-val{font-size:26px;font-weight:800;font-family:var(--font-en);line-height:1;margin-bottom:2px}
    .stat-label{font-size:12px;color:var(--text-muted);font-weight:600}

    /* CARDS */
    .content-card{background:var(--bg-surface);border-radius:var(--radius-lg);padding:24px;box-shadow:var(--shadow-sm);border:1px solid var(--border-color);margin-bottom:20px}
    .card-header{margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px}
    .card-title{font-size:16px;display:flex;align-items:center;gap:8px}

    /* FORMS */
    .form-group{margin-bottom:18px}
    .form-label{display:block;margin-bottom:6px;font-weight:600;color:var(--text-main);font-size:13px}
    .form-control{width:100%;padding:11px 14px;border-radius:var(--radius-md);border:1.5px solid var(--border-color);background:var(--bg-body);font-family:inherit;font-size:14px;transition:var(--transition);color:var(--text-main)}
    .form-control:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(14,165,233,.12);background:var(--bg-surface);outline:none}
    select.form-control{appearance:none;cursor:pointer}
    textarea.form-control{resize:vertical;min-height:100px}
    .file-upload{border:2px dashed var(--border-color);padding:18px 14px;border-radius:var(--radius-md);text-align:center;cursor:pointer;transition:var(--transition);background:var(--bg-body);display:flex;align-items:center;gap:12px;justify-content:center;min-height:64px;max-width:100%;box-sizing:border-box}
    .file-upload:hover{border-color:var(--primary);background:var(--primary-light)}
    .file-upload i{font-size:26px;color:var(--primary);flex-shrink:0}
    .file-upload p{color:var(--text-muted);font-size:13px;margin:0;text-align:start}

    /* TABLE */
    .table-wrap{overflow-x:auto}
    .data-table{width:100%;border-collapse:collapse;font-size:13px;min-width:600px}
    .data-table th{padding:11px 14px;background:var(--bg-body);color:var(--text-muted);font-weight:600;border-bottom:2px solid var(--border-color)}
    [dir="rtl"] .data-table th{text-align:right}
    [dir="ltr"] .data-table th{text-align:left}
    .data-table td{padding:12px 14px;border-bottom:1px solid var(--border-color);vertical-align:middle}
    .data-table tr:last-child td{border-bottom:none}
    .data-table tr:hover td{background:var(--bg-body)}

    /* REPORT ITEMS */
    .report-item{display:flex;justify-content:space-between;align-items:center;padding:14px 18px;border:1.5px solid var(--border-color);border-radius:var(--radius-md);margin-bottom:10px;transition:var(--transition);cursor:pointer;gap:12px;flex-wrap:wrap}
    .report-item:hover{border-color:var(--primary-light);background:var(--bg-body);transform:translateX(2px)}
    .report-info h4{font-size:14px;margin-bottom:3px;font-weight:700}
    .report-meta{font-size:12px;color:var(--text-muted);display:flex;gap:10px;flex-wrap:wrap;margin-top:3px}

    /* BADGES */
    .badge{padding:4px 10px;border-radius:var(--radius-full);font-size:11px;font-weight:700;display:inline-flex;align-items:center;gap:4px;white-space:nowrap}
    .badge-new{background:#E0F2FE;color:#0EA5E9}
    .badge-progress{background:#ffedd5;color:#ea580c}
    .badge-done{background:#d1fae5;color:#059669}
    .badge-deferred{background:#f1f5f9;color:#64748B}

    /* STARS */
    .star{font-size:20px;color:#D1D5DB;cursor:pointer;transition:var(--transition)}
    .star.filled,.star:hover{color:#F59E0B}

    /* NOTIFICATIONS */
    .notif-item{padding:14px;border:1px solid var(--border-color);border-radius:var(--radius-md);margin-bottom:8px;display:flex;gap:14px;align-items:flex-start;transition:var(--transition)}
    .notif-item:hover{border-color:var(--primary-light);background:var(--bg-body)}
    .notif-icon{width:40px;height:40px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0}

    /* SEARCH BAR */
    .search-bar{display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap}
    .search-bar input,.search-bar select{padding:9px 14px;border:1.5px solid var(--border-color);border-radius:var(--radius-md);font-family:inherit;font-size:13px;background:var(--bg-body);outline:none;transition:var(--transition)}
    .search-bar input:focus,.search-bar select:focus{border-color:var(--primary)}
    .search-bar input{flex:1;min-width:180px}

    /* PROGRESS */
    .progress-bar{background:#E2E8F0;border-radius:4px;height:8px;overflow:hidden}
    .progress-fill{height:100%;background:var(--primary);border-radius:4px;transition:width .6s ease}

    /* CHARTS */
    .charts-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    .chart-wrap{position:relative;height:260px}

    /* MODAL */
    .modal-overlay{position:fixed;inset:0;background:rgba(15,23,42,.6);backdrop-filter:blur(5px);z-index:100;display:none;align-items:center;justify-content:center;padding:20px}
    .modal-overlay.active{display:flex;animation:fadeIn .2s ease}
    .modal-content{background:var(--bg-surface);border-radius:var(--radius-xl);width:100%;max-width:460px;padding:36px;box-shadow:0 25px 60px rgba(0,0,0,.2);position:relative;max-height:90vh;overflow-y:auto}
    .modal-lg{max-width:600px}
    .close-btn{position:absolute;top:18px;font-size:22px;color:var(--text-muted);cursor:pointer;line-height:1;padding:4px;border-radius:6px;transition:var(--transition)}
    .close-btn:hover{color:var(--danger);background:var(--bg-body)}
    [dir="rtl"] .close-btn{left:18px}[dir="ltr"] .close-btn{right:18px}

    /* TABS */
    .tabs{display:flex;gap:0;border-bottom:2px solid var(--border-color);margin-bottom:24px;overflow-x:auto}
    .tab-btn{padding:10px 18px;font-weight:600;color:var(--text-muted);font-family:inherit;cursor:pointer;border:none;background:none;border-bottom:3px solid transparent;margin-bottom:-2px;transition:var(--transition);white-space:nowrap;font-size:13px}
    .tab-btn.active{color:var(--primary);border-bottom-color:var(--primary)}
    .tab-content{display:none}.tab-content.active{display:block}

    /* OTP */
    .otp-inputs{display:flex;gap:10px;justify-content:center;margin:20px 0}
    .otp-input{width:52px;height:60px;text-align:center;font-size:22px;font-weight:700;border:2px solid var(--border-color);border-radius:var(--radius-md);font-family:var(--font-en);transition:var(--transition)}
    .otp-input:focus{border-color:var(--primary);outline:none;box-shadow:0 0 0 4px rgba(14,165,233,.15)}

    /* ROLE CARDS */
    .role-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px}
    .role-card{border:2px solid var(--border-color);border-radius:var(--radius-md);padding:14px 10px;text-align:center;cursor:pointer;transition:var(--transition)}
    .role-card:hover{border-color:var(--primary);background:var(--primary-light)}
    .role-card.selected{border-color:var(--primary);background:var(--primary-light)}
    .role-card i{font-size:26px;color:var(--text-muted);margin-bottom:6px;display:block}
    .role-card.selected i,.role-card:hover i{color:var(--primary)}
    .role-card span{font-size:12px;font-weight:600;color:var(--text-muted);display:block}
    .role-card.selected span,.role-card:hover span{color:var(--primary-dark)}

    /* TOAST */
    .toast{position:fixed;bottom:28px;z-index:9999;background:#0F172A;color:#fff;padding:14px 24px;border-radius:var(--radius-lg);font-size:14px;font-weight:600;display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(0,0,0,.2);opacity:0;transform:translateY(20px);transition:all .35s cubic-bezier(.4,0,.2,1);pointer-events:none;max-width:380px}
    [dir="rtl"] .toast{right:28px}[dir="ltr"] .toast{left:28px}
    .toast.show{opacity:1;transform:translateY(0)}

    /* INDICATOR CARD */
    .indicator-card{background:var(--bg-surface);border:1px solid var(--border-color);border-radius:var(--radius-md);padding:18px;margin-bottom:10px}
    .indicator-label{font-size:12px;color:var(--text-muted);font-weight:600;margin-bottom:6px}
    .indicator-value{font-size:22px;font-weight:800;font-family:var(--font-en);color:var(--text-main)}
    .indicator-unit{font-size:13px;color:var(--text-muted);font-weight:400;margin-right:4px}

    /* RESPONSIVENESS */
    @media(max-width:900px){
      .dashboard-layout{grid-template-columns:1fr}
      .sidebar{position:static;display:flex;gap:6px;flex-wrap:wrap;padding:12px}
      .user-profile{display:none}
      .menu-separator{display:none}
      .sidebar-menu{flex-direction:row;flex-wrap:wrap}
      .quick-actions{grid-template-columns:1fr}
      .about-grid,.contact-grid{grid-template-columns:1fr}
      .steps-grid{grid-template-columns:repeat(2,1fr)}
      .charts-grid,.services-grid{grid-template-columns:1fr}
      .hero-title{font-size:32px}
      .footer-grid{grid-template-columns:1fr 1fr}
    }
    @media(max-width:600px){
      .nav-links{display:none}
      .hero{padding:56px 0 100px}
      .role-grid{grid-template-columns:repeat(2,1fr)}
      .stats-grid{grid-template-columns:repeat(2,1fr)}
    }
  </style>
</head>
<body>

<!-- TOAST -->
<div class="toast" id="toast">
  <i class="ri-checkbox-circle-line" id="toast-icon"></i>
  <span id="toast-msg"></span>
</div>

<!-- HEADER -->
<header class="header">
  <div class="container header-inner">
    <div class="logo" onclick="gotoLanding()">
      <img src="assets/logo.jpg" alt="AquaSense DZ" style="height:68px;width:auto;object-fit:contain;">
    </div>
    <nav class="nav-links" id="landing-nav">
      <span class="nav-link" onclick="goSection('how')"><?= T('nav_how') ?></span>
      <span class="nav-link" onclick="goSection('services')"><?= T('nav_services') ?></span>
      <span class="nav-link" onclick="goSection('about')"><?= T('nav_about') ?></span>
      <span class="nav-link" onclick="goSection('contact')"><?= T('nav_contact') ?></span>
    </nav>
    <div class="header-actions">
      <!-- Language selector -->
      <div style="display:flex;align-items:center;gap:4px">
        <button class="lang-btn <?= $lang==='ar'?'active':'' ?>" onclick="setLang('ar')">ع</button>
        <span class="lang-separator">|</span>
        <button class="lang-btn <?= $lang==='fr'?'active':'' ?>" onclick="setLang('fr')">FR</button>
        <span class="lang-separator">|</span>
        <button class="lang-btn <?= $lang==='en'?'active':'' ?>" onclick="setLang('en')">EN</button>
      </div>
      <button id="btn-login-trigger" class="btn btn-primary btn-sm" onclick="openLogin()" <?= $user?'style="display:none"':'' ?>>
        <i class="ri-login-box-line"></i> <?= T('btn_login') ?>
      </button>
      <button id="btn-logout" class="btn btn-outline btn-sm" onclick="doLogout()" <?= !$user?'style="display:none"':'' ?>>
        <i class="ri-logout-box-r-line"></i> <?= T('btn_logout') ?>
      </button>
    </div>
  </div>
</header>

<!-- =================== LANDING VIEW =================== -->
<div id="view-landing" class="app-view active">

  <!-- HERO -->
  <section class="hero">
    <div class="container">
      <div class="hero-content">
        <div class="hero-badge">
          <i class="ri-water-flash-line"></i>
          <span><?= T('hero_badge') ?></span>
        </div>
        <h1 class="hero-title">
          <?= T('hero_title_1') ?> <span><?= T('hero_title_2') ?></span>
        </h1>
        <p class="hero-desc"><?= T('hero_desc') ?></p>
        <div class="hero-actions">
          <button class="btn btn-primary" onclick="openLogin('citizen')">
            <i class="ri-send-plane-fill"></i> <?= T('hero_cta_1') ?>
          </button>
          <button class="btn btn-outline" onclick="goSection('how')">
            <i class="ri-arrow-down-line"></i> <?= T('hero_cta_2') ?>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- QUICK ACTIONS -->
  <div class="quick-actions-wrapper">
    <div class="container">
      <div class="quick-actions">
        <div class="action-card" onclick="openLogin('citizen')">
          <div class="action-icon"><i class="ri-send-plane-line"></i></div>
          <h3 class="action-title"><?= T('qa_report_title') ?></h3>
          <p class="action-desc"><?= T('qa_report_desc') ?></p>
        </div>
        <div class="action-card" onclick="openLogin('citizen')">
          <div class="action-icon"><i class="ri-map-pin-line"></i></div>
          <h3 class="action-title"><?= T('qa_track_title') ?></h3>
          <p class="action-desc"><?= T('qa_track_desc') ?></p>
        </div>
        <div class="action-card" onclick="openLogin('citizen')">
          <div class="action-icon"><i class="ri-notification-3-line"></i></div>
          <h3 class="action-title"><?= T('qa_notif_title') ?></h3>
          <p class="action-desc"><?= T('qa_notif_desc') ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- HOW IT WORKS -->
  <section class="section" id="how">
    <div class="container">
      <div class="section-header">
        <div class="section-badge"><i class="ri-flow-chart"></i> <?= T('how_badge') ?></div>
        <h2 class="section-title"><?= T('how_title') ?></h2>
      </div>
      <div class="steps-grid">
        <div class="step-card"><div class="step-num">1</div><h4 class="step-title"><?= T('step1_title') ?></h4><p class="step-desc"><?= T('step1_desc') ?></p></div>
        <div class="step-card"><div class="step-num">2</div><h4 class="step-title"><?= T('step2_title') ?></h4><p class="step-desc"><?= T('step2_desc') ?></p></div>
        <div class="step-card"><div class="step-num">3</div><h4 class="step-title"><?= T('step3_title') ?></h4><p class="step-desc"><?= T('step3_desc') ?></p></div>
        <div class="step-card"><div class="step-num">4</div><h4 class="step-title"><?= T('step4_title') ?></h4><p class="step-desc"><?= T('step4_desc') ?></p></div>
      </div>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="section section-alt" id="services">
    <div class="container">
      <div class="section-header">
        <div class="section-badge"><i class="ri-apps-2-line"></i> <?= T('srv_badge') ?></div>
        <h2 class="section-title"><?= T('srv_title') ?></h2>
      </div>
      <div class="services-grid">
        <?php
        $services = [
          ['ri-file-list-3-line', 'srv1_title', 'srv1_desc'],
          ['ri-bar-chart-2-line', 'srv2_title', 'srv2_desc'],
          ['ri-notification-3-line', 'srv3_title', 'srv3_desc'],
          ['ri-user-settings-line', 'srv4_title', 'srv4_desc'],
          ['ri-drop-line', 'srv5_title', 'srv5_desc'],
          ['ri-leaf-line', 'srv6_title', 'srv6_desc'],
        ];
        foreach ($services as [$icon, $tKey, $dKey]): ?>
        <div class="service-card">
          <div class="service-icon"><i class="<?= $icon ?>"></i></div>
          <h4 class="service-title"><?= T($tKey) ?></h4>
          <p class="service-desc"><?= T($dKey) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ABOUT -->
  <section class="section" id="about">
    <div class="container">
      <div class="about-grid">
        <div>
          <div class="section-badge"><i class="ri-information-line"></i> <?= T('about_badge') ?></div>
          <h2 class="section-title" style="margin-top:14px"><?= T('about_title') ?></h2>
          <p style="color:var(--text-muted);font-size:16px;line-height:1.8;margin-bottom:24px"><?= T('about_desc') ?></p>
          <button class="btn btn-primary" onclick="openLogin()">
            <i class="ri-arrow-right-line"></i> <?= T('btn_login') ?>
          </button>
        </div>
        <div class="about-visual">
          <img src="assets/logo.jpg" alt="AquaSense DZ" style="height:90px;width:auto;object-fit:contain;margin-bottom:12px;display:block;margin-left:auto;margin-right:auto;">
          <h3 style="font-size:20px;color:var(--primary-dark);margin-bottom:8px">AquaSense DZ</h3>
          <p style="color:var(--text-muted);font-size:14px"><?= T('tagline_sub') ?></p>
          <div class="about-stats">
            <div class="about-stat"><div class="about-stat-val">1200+</div><div class="about-stat-label"><?= T('stat_users') ?></div></div>
            <div class="about-stat"><div class="about-stat-val">850+</div><div class="about-stat-label"><?= T('stat_reports') ?></div></div>
            <div class="about-stat"><div class="about-stat-val">60+</div><div class="about-stat-label"><?= T('stat_neighborhoods') ?></div></div>
            <div class="about-stat"><div class="about-stat-val">78%</div><div class="about-stat-label"><?= T('stat_resolution') ?></div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section class="section section-alt" id="contact">
    <div class="container">
      <div class="section-header">
        <div class="section-badge"><i class="ri-mail-line"></i> <?= T('contact_badge') ?></div>
        <h2 class="section-title"><?= T('contact_title') ?></h2>
      </div>
      <div class="contact-grid">
        <div>
          <div class="contact-info-item">
            <div class="contact-icon"><i class="ri-mail-line"></i></div>
            <div>
              <div style="font-weight:700;margin-bottom:4px"><?= T('contact_email_lbl') ?></div>
              <a href="mailto:<?= APP_EMAIL ?>" class="contact-link"><?= APP_EMAIL ?></a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon"><i class="ri-phone-line"></i></div>
            <div>
              <div style="font-weight:700;margin-bottom:4px"><?= T('contact_phone_lbl') ?></div>
              <a href="tel:<?= APP_PHONE ?>" class="contact-link"><?= APP_PHONE ?></a>
            </div>
          </div>
          <div class="contact-info-item">
            <div class="contact-icon"><i class="ri-map-pin-line"></i></div>
            <div>
              <div style="font-weight:700;margin-bottom:4px"><?= T('contact_addr_lbl') ?></div>
              <div style="color:var(--text-muted)"><?= T('contact_addr_val') ?></div>
            </div>
          </div>
        </div>
        <div class="content-card" style="margin-bottom:0">
          <div class="form-group">
            <label class="form-label"><?= T('contact_form_name') ?></label>
            <input type="text" class="form-control" id="cf-name" placeholder="<?= T('contact_form_name') ?>">
          </div>
          <div class="form-group">
            <label class="form-label"><?= T('contact_form_email') ?></label>
            <input type="email" class="form-control" id="cf-email" placeholder="<?= T('contact_form_email') ?>">
          </div>
          <div class="form-group">
            <label class="form-label"><?= T('contact_form_msg') ?></label>
            <textarea class="form-control" id="cf-msg" rows="4" placeholder="<?= T('contact_form_msg') ?>"></textarea>
          </div>
          <button class="btn btn-primary w-full" onclick="sendContact()">
            <i class="ri-send-plane-fill"></i> <?= T('contact_form_send') ?>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <img src="assets/logo.jpg" alt="AquaSense DZ" style="height:52px;width:auto;object-fit:contain;border-radius:10px;background:#fff;padding:4px 8px;">
          <p><?= T('tagline') ?></p>
          <p style="margin-top:8px"><?= T('tagline_sub') ?></p>
        </div>
        <div class="footer-col">
          <h4><?= T('footer_links') ?></h4>
          <ul>
            <li><a onclick="goSection('how')"><?= T('nav_how') ?></a></li>
            <li><a onclick="goSection('services')"><?= T('nav_services') ?></a></li>
            <li><a onclick="goSection('about')"><?= T('nav_about') ?></a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4><?= T('footer_services') ?></h4>
          <ul>
            <li><a onclick="openLogin('citizen')"><?= T('qa_report_title') ?></a></li>
            <li><a onclick="openLogin('citizen')"><?= T('qa_track_title') ?></a></li>
            <li><a onclick="openLogin('citizen')"><?= T('qa_notif_title') ?></a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h4><?= T('footer_contact') ?></h4>
          <ul>
            <li><a href="mailto:<?= APP_EMAIL ?>"><?= APP_EMAIL ?></a></li>
            <li><a href="tel:<?= APP_PHONE ?>"><?= APP_PHONE ?></a></li>
            <li><a><?= T('contact_addr_val') ?></a></li>
          </ul>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© <?= date('Y') ?> AquaSense DZ — <?= T('footer_rights') ?></span>
        <span><?= T('tagline_sub') ?></span>
      </div>
    </div>
  </footer>
</div>

<!-- =================== DASHBOARD VIEW =================== -->
<div id="view-dashboard" class="app-view">
  <div class="container dashboard-layout">
    <aside class="sidebar">
      <div class="user-profile">
        <div class="avatar" id="dash-avatar">?</div>
        <h3 class="user-name" id="dash-name">—</h3>
        <span class="user-role-badge" id="dash-role-badge">—</span>
      </div>
      <div class="sidebar-menu" id="dash-menu"></div>
    </aside>
    <main>
      <div class="dash-header">
        <div>
          <h2 class="dash-title" id="dash-welcome"><?= T('dash_welcome') ?></h2>
          <p class="text-muted" id="dash-date"></p>
        </div>
        <div id="dash-top-action"></div>
      </div>
      <div id="dash-view-container"></div>
    </main>
  </div>
</div>

<!-- =================== LOGIN MODAL =================== -->
<div class="modal-overlay" id="login-modal">
  <div class="modal-content">
    <i class="ri-close-line close-btn" onclick="closeModal('login-modal')"></i>
    <div class="text-center" style="margin-bottom:20px">
      <img src="assets/logo.jpg" alt="AquaSense DZ" style="height:60px;width:auto;object-fit:contain;display:block;margin:0 auto 12px;">
      <h2 style="font-size:20px;margin-bottom:4px" id="login-modal-title"><?= T('login_title') ?></h2>
      <p class="text-muted" style="font-size:13px"><?= T('login_subtitle') ?></p>
    </div>

    <!-- STEP: Role Selection -->
    <div id="login-role-step">
      <div class="role-grid">
        <div class="role-card" onclick="selectRole('citizen')"><i class="ri-user-smile-line"></i><span id="rl-citizen"><?= T('role_citizen') ?></span></div>
        <div class="role-card" onclick="selectRole('employee')"><i class="ri-tools-line"></i><span id="rl-employee"><?= T('role_employee') ?></span></div>
        <div class="role-card" onclick="selectRole('director')"><i class="ri-bar-chart-2-line"></i><span id="rl-director"><?= T('role_director') ?></span></div>
        <div class="role-card" onclick="selectRole('admin')"><i class="ri-admin-line"></i><span id="rl-admin"><?= T('role_admin') ?></span></div>
        <div class="role-card" onclick="selectRole('analyst')"><i class="ri-flask-line"></i><span id="rl-analyst"><?= T('role_analyst') ?></span></div>
        <div class="role-card" style="opacity:.4;cursor:default"><i class="ri-more-line"></i><span><?= T('coming_soon') ?></span></div>
      </div>
      <!-- Citizen form (email + password) -->
      <div id="login-citizen-form" style="display:none">
        <div class="form-group">
          <label class="form-label"><?= T('lbl_email') ?></label>
          <input type="email" class="form-control" id="login-citizen-email" placeholder="exemple@email.com">
        </div>
        <div class="form-group">
          <label class="form-label"><?= T('lbl_password') ?></label>
          <input type="password" class="form-control" id="login-citizen-pass" placeholder="••••••••">
        </div>
        <button class="btn btn-primary w-full" onclick="loginCitizen()" id="btn-citizen-login">
          <i class="ri-login-box-line"></i> <span><?= T('btn_login') ?></span>
        </button>
      </div>
      <!-- Staff form: register first time OR login if already registered -->
      <div id="login-staff-form" style="display:none">
        <!-- REGISTER PANEL (shown when role has no account yet) -->
        <div id="staff-register-panel">
          <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;text-align:center">
            <i class="ri-user-add-line"></i> Créez votre compte pour accéder à la plateforme
          </p>
          <div class="form-group">
            <label class="form-label"><?= T('lbl_full_name') ?></label>
            <input type="text" class="form-control" id="staff-reg-name" placeholder="Nom complet">
          </div>
          <div class="form-group">
            <label class="form-label"><?= T('lbl_email') ?></label>
            <input type="email" class="form-control" id="staff-reg-email" placeholder="email@commune.dz">
          </div>
          <div class="form-group">
            <label class="form-label"><?= T('lbl_password') ?></label>
            <input type="password" class="form-control" id="staff-reg-pass" placeholder="••••••••">
          </div>
          <button class="btn btn-primary w-full" onclick="registerStaff()" id="btn-staff-register">
            <i class="ri-user-add-line"></i> Créer mon compte
          </button>
        </div>
        <!-- LOGIN PANEL (shown when role already has an account) -->
        <div id="staff-login-panel" style="display:none">
          <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;text-align:center">
            <i class="ri-login-box-line"></i> Connectez-vous à votre compte
          </p>
          <div class="form-group">
            <label class="form-label"><?= T('lbl_email') ?></label>
            <input type="email" class="form-control" id="staff-login-email" placeholder="email@commune.dz">
          </div>
          <div class="form-group">
            <label class="form-label"><?= T('lbl_password') ?></label>
            <input type="password" class="form-control" id="staff-login-pass" placeholder="••••••••">
          </div>
          <button class="btn btn-primary w-full" onclick="loginStaffNew()" id="btn-staff-login">
            <i class="ri-login-box-line"></i> Se connecter
          </button>
        </div>
      </div>
      <div style="text-align:center;margin-top:14px" id="register-link">
        <p style="font-size:13px;color:var(--text-muted)"><?= T('no_account') ?> <a onclick="showLoginStep('register')" style="color:var(--primary);cursor:pointer;font-weight:600"><?= T('create_account') ?></a></p>
      </div>
    </div>

    <!-- STEP: OTP Verification -->
    <div id="login-otp-step" style="display:none">
      <div class="text-center">
        <div style="width:56px;height:56px;background:var(--primary-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:24px;color:var(--primary)"><i class="ri-mail-line"></i></div>
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:4px" id="otp-sent-txt"><?= T('otp_sent') ?></p>
        <p style="font-weight:700;font-family:var(--font-en);font-size:15px;word-break:break-all" id="otp-phone-display"></p>
      </div>
      <div class="otp-inputs">
        <input class="otp-input" maxlength="1" oninput="otpNext(this,0)" type="text" inputmode="numeric">
        <input class="otp-input" maxlength="1" oninput="otpNext(this,1)" type="text" inputmode="numeric">
        <input class="otp-input" maxlength="1" oninput="otpNext(this,2)" type="text" inputmode="numeric">
        <input class="otp-input" maxlength="1" oninput="otpNext(this,3)" type="text" inputmode="numeric">
        <input class="otp-input" maxlength="1" oninput="otpNext(this,4)" type="text" inputmode="numeric">
        <input class="otp-input" maxlength="1" oninput="otpNext(this,5)" type="text" inputmode="numeric">
      </div>
      <button class="btn btn-primary w-full" onclick="verifyOTP()"><?= T('btn_verify') ?></button>
      <p style="text-align:center;margin-top:12px;font-size:12px;color:var(--text-muted)">
        <a onclick="sendOTP()" style="color:var(--primary);cursor:pointer;font-weight:600"><?= T('btn_send_otp') ?></a>
      </p>
      <button onclick="showLoginStep('role')" style="color:var(--text-muted);font-size:12px;margin-top:8px;width:100%;text-align:center"><?= T('btn_back') ?></button>
    </div>

    <!-- STEP: Register -->
    <div id="login-register-step" style="display:none">
      <h3 style="font-size:15px;margin-bottom:14px"><i class="ri-user-add-line"></i> <?= T('register_title') ?></h3>
      <div class="form-group">
        <label class="form-label"><?= T('lbl_full_name') ?></label>
        <input type="text" class="form-control" id="reg-name" placeholder="Mohammed Benali">
      </div>
      <div class="form-group">
        <label class="form-label"><?= T('lbl_neighborhood') ?></label>
        <select class="form-control" id="reg-neighborhood">
          <?php foreach ($neighborhoods as $n): ?>
          <option value="<?= htmlspecialchars($n) ?>"><?= htmlspecialchars($n) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label"><?= T('lbl_email') ?></label>
        <input type="email" class="form-control" id="reg-email" placeholder="exemple@email.com">
      </div>
      <div class="form-group">
        <label class="form-label"><?= T('lbl_password') ?></label>
        <input type="password" class="form-control" id="reg-password" placeholder="••••••••">
      </div>
      <div style="display:flex;gap:10px">
        <button class="btn btn-primary" style="flex:1" onclick="registerCitizen()"><i class="ri-user-add-line"></i> <?= T('btn_register') ?></button>
        <button class="btn btn-outline" onclick="showLoginStep('role')"><?= T('btn_back') ?></button>
      </div>
    </div>
  </div>
</div>

<!-- REPORT DETAIL MODAL -->
<div class="modal-overlay" id="report-modal">
  <div class="modal-content modal-lg">
    <i class="ri-close-line close-btn" onclick="closeModal('report-modal')"></i>
    <div id="report-modal-body"></div>
  </div>
</div>

<!-- CONFIRM MODAL -->
<div class="modal-overlay" id="confirm-modal">
  <div class="modal-content" style="max-width:380px">
    <i class="ri-close-line close-btn" onclick="closeModal('confirm-modal')"></i>
    <div class="text-center" style="margin-bottom:20px">
      <div style="width:56px;height:56px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:24px;color:#dc2626"><i class="ri-alert-line"></i></div>
      <h3 id="confirm-title" style="font-size:16px;margin-bottom:6px"></h3>
      <div id="confirm-msg" style="color:var(--text-muted);font-size:13px"></div>
    </div>
    <div style="display:flex;gap:10px">
      <button class="btn btn-danger" style="flex:1" id="confirm-ok-btn">OK</button>
      <button class="btn btn-outline" style="flex:1" onclick="closeModal('confirm-modal')"><?= T('btn_back') ?></button>
    </div>
  </div>
</div>

<!-- =================== JAVASCRIPT =================== -->
<script>
// CONFIG injected from PHP
const CFG = <?= $jsConfig ?>;
const LANG = CFG.lang;
const DIR  = CFG.dir;
const NEIGHBORHOODS = CFG.neighborhoods;
const PROBLEM_TYPES = CFG.problemTypes;
const API = CFG.apiUrl;

// ============================================================
// TRANSLATIONS (client-side copy for dynamic content)
// ============================================================
const TR = {
  status_new:      {ar:'جديد',fr:'Nouveau',en:'New'},
  status_progress: {ar:'قيد المعالجة',fr:'En traitement',en:'In Progress'},
  status_done:     {ar:'تم الحل',fr:'Résolu',en:'Resolved'},
  status_deferred: {ar:'مؤجل',fr:'Différé',en:'Deferred'},
  toast_report_sent:{ar:'تم إرسال بلاغك بنجاح!',fr:'Signalement envoyé avec succès !',en:'Report sent successfully!'},
  toast_login_ok:  {ar:'تم تسجيل الدخول!',fr:'Connexion réussie !',en:'Logged in!'},
  toast_logout_ok: {ar:'تم تسجيل الخروج',fr:'Déconnexion effectuée',en:'Logged out'},
  toast_error:     {ar:'حدث خطأ',fr:'Une erreur s\'est produite',en:'An error occurred'},
  toast_fill_all:  {ar:'يرجى ملء جميع الحقول',fr:'Veuillez remplir tous les champs',en:'Please fill all fields'},
  toast_rated:     {ar:'شكراً على تقييمك!',fr:'Merci pour votre évaluation !',en:'Thank you for your rating!'},
  toast_updated:   {ar:'تم التحديث!',fr:'Mis à jour !',en:'Updated!'},
  toast_saved:     {ar:'تم الحفظ!',fr:'Sauvegardé !',en:'Saved!'},
  toast_deleted:   {ar:'تم الحذف!',fr:'Supprimé !',en:'Deleted!'},
  toast_suggestion:{ar:'شكراً على اقتراحك!',fr:'Merci pour votre suggestion !',en:'Thank you for your suggestion!'},
  toast_msg_sent:  {ar:'تم إرسال رسالتك!',fr:'Message envoyé !',en:'Message sent!'},
  menu_home:       {ar:'الرئيسية',fr:'Accueil',en:'Home'},
  menu_new_report: {ar:'إرسال بلاغ',fr:'Nouveau signalement',en:'New Report'},
  menu_my_reports: {ar:'بلاغاتي',fr:'Mes signalements',en:'My Reports'},
  menu_notifs:     {ar:'الإشعارات',fr:'Notifications',en:'Notifications'},
  menu_suggestions:{ar:'اقتراحات',fr:'Suggestions',en:'Suggestions'},
  menu_overview:   {ar:'نظرة عامة',fr:'Vue d\'ensemble',en:'Overview'},
  menu_reports:    {ar:'البلاغات',fr:'Signalements',en:'Reports'},
  menu_analysis:   {ar:'تحليل المشاكل',fr:'Analyse des problèmes',en:'Problem Analysis'},
  menu_hoods:      {ar:'الأحياء',fr:'Quartiers',en:'Neighborhoods'},
  menu_timeline:   {ar:'تطور البلدية',fr:'Évolution',en:'Timeline'},
  menu_sustain:    {ar:'الاستدامة',fr:'Durabilité',en:'Sustainability'},
  menu_staff:      {ar:'إدارة الموظفين',fr:'Gestion du personnel',en:'Staff Management'},
  menu_addstaff:   {ar:'إضافة موظف',fr:'Ajouter un agent',en:'Add Staff'},
  menu_data:       {ar:'بيانات الحي',fr:'Données quartier',en:'Neighborhood Data'},
  menu_smart:      {ar:'التحليل الذكي',fr:'Analyse intelligente',en:'Smart Analysis'},
  menu_forecast:   {ar:'التوقع المستقبلي',fr:'Prévision future',en:'Future Forecast'},
  menu_logout:     {ar:'خروج',fr:'Déconnexion',en:'Logout'},
  role_citizen:    {ar:'مواطن',fr:'Citoyen',en:'Citizen'},
  role_employee:   {ar:'موظف',fr:'Agent',en:'Employee'},
  role_director:   {ar:'مدير البلدية',fr:'Directeur municipal',en:'Municipal Director'},
  role_admin:      {ar:'مسؤول النظام',fr:'Administrateur système',en:'System Admin'},
  role_analyst:    {ar:'محلل مائي',fr:'Analyste eau',en:'Water Analyst'},
  no_reports:      {ar:'لا توجد بلاغات',fr:'Aucun signalement',en:'No reports found'},
  total_reports:   {ar:'إجمالي البلاغات',fr:'Total signalements',en:'Total Reports'},
  resolved:        {ar:'تم حلها',fr:'Résolus',en:'Resolved'},
  in_progress:     {ar:'قيد المعالجة',fr:'En cours',en:'In Progress'},
  deferred:        {ar:'مؤجلة',fr:'Différés',en:'Deferred'},
  res_rate:        {ar:'نسبة الحل',fr:'Taux de résolution',en:'Resolution Rate'},
  problem_type:    {ar:'نوع المشكلة',fr:'Type de problème',en:'Problem Type'},
  neighborhood:    {ar:'الحي',fr:'Quartier',en:'Neighborhood'},
  description:     {ar:'وصف المشكلة',fr:'Description',en:'Description'},
  photo:           {ar:'صورة (اختياري)',fr:'Photo (optionnelle)',en:'Photo (optional)'},
  submit_report:   {ar:'إرسال البلاغ',fr:'Envoyer le signalement',en:'Submit Report'},
  report_details:  {ar:'تفاصيل البلاغ',fr:'Détails du signalement',en:'Report Details'},
  update_status:   {ar:'تحديث الحالة',fr:'Mettre à jour le statut',en:'Update Status'},
  notes_lbl:       {ar:'ملاحظات',fr:'Notes',en:'Notes'},
  date_lbl:        {ar:'التاريخ',fr:'Date',en:'Date'},
  actions_lbl:     {ar:'الإجراءات',fr:'Actions',en:'Actions'},
  rate_service:    {ar:'قيّم الخدمة',fr:'Évaluez le service',en:'Rate the Service'},
  your_rating:     {ar:'تقييمك',fr:'Votre note',en:'Your Rating'},
  new_notif:       {ar:'إشعار جديد',fr:'Nouvelle notification',en:'New Notification'},
  title_ar_lbl:    {ar:'عنوان (عربي)',fr:'Titre (arabe)',en:'Title (Arabic)'},
  title_fr_lbl:    {ar:'عنوان (فرنسي)',fr:'Titre (français)',en:'Title (French)'},
  msg_ar_lbl:      {ar:'الرسالة (عربي)',fr:'Message (arabe)',en:'Message (Arabic)'},
  msg_fr_lbl:      {ar:'الرسالة (فرنسي)',fr:'Message (français)',en:'Message (French)'},
  notif_type_lbl:  {ar:'النوع',fr:'Type',en:'Type'},
  send_notif_btn:  {ar:'إرسال الإشعار',fr:'Envoyer la notification',en:'Send Notification'},
  suggestion_lbl:  {ar:'اقتراحك',fr:'Votre suggestion',en:'Your suggestion'},
  category_lbl:    {ar:'الفئة',fr:'Catégorie',en:'Category'},
  send_suggestion: {ar:'إرسال الاقتراح',fr:'Envoyer la suggestion',en:'Send Suggestion'},
  welcome_back:    {ar:'مرحباً مجدداً',fr:'Bienvenue',en:'Welcome'},
  add_staff:       {ar:'إضافة موظف',fr:'Ajouter un agent',en:'Add Staff'},
  full_name_lbl:   {ar:'الاسم الكامل',fr:'Nom complet',en:'Full Name'},
  email_lbl:       {ar:'البريد الإلكتروني',fr:'E-mail',en:'Email'},
  phone_lbl:       {ar:'الهاتف',fr:'Téléphone',en:'Phone'},
  role_lbl:        {ar:'الدور',fr:'Rôle',en:'Role'},
  password_lbl:    {ar:'كلمة المرور',fr:'Mot de passe',en:'Password'},
  save_btn:        {ar:'حفظ',fr:'Sauvegarder',en:'Save'},
  delete_btn:      {ar:'حذف',fr:'Supprimer',en:'Delete'},
  activate_btn:    {ar:'تفعيل',fr:'Activer',en:'Activate'},
  deactivate_btn:  {ar:'تعطيل',fr:'Désactiver',en:'Deactivate'},
  confirm_delete:  {ar:'هل أنت متأكد من الحذف؟',fr:'Voulez-vous vraiment supprimer ?',en:'Are you sure you want to delete?'},
  sustainable_lbl: {ar:'مستدام',fr:'Durable',en:'Sustainable'},
  average_lbl:     {ar:'متوسط',fr:'Moyen',en:'Average'},
  danger_lbl:      {ar:'خطر',fr:'Danger',en:'Danger'},
  indicator_ph:    {ar:'الحموضة pH',fr:'pH',en:'pH'},
  indicator_turb:  {ar:'العكورة (NTU)',fr:'Turbidité (NTU)',en:'Turbidity (NTU)'},
  indicator_chl:   {ar:'الكلور (mg/L)',fr:'Chlore (mg/L)',en:'Chlorine (mg/L)'},
  indicator_pres:  {ar:'الضغط (bar)',fr:'Pression (bar)',en:'Pressure (bar)'},
  indicator_flow:  {ar:'التدفق (m³/h)',fr:'Débit (m³/h)',en:'Flow (m³/h)'},
  sample_date:     {ar:'تاريخ العينة',fr:'Date d\'échantillon',en:'Sample Date'},
  save_data:       {ar:'حفظ البيانات',fr:'Sauvegarder les données',en:'Save Data'},
};

function t(key) {
  return (TR[key] && TR[key][LANG]) || (TR[key] && TR[key]['fr']) || key;
}

// ============================================================
// STATE
// ============================================================
let currentUser = CFG.user;
let currentRole = currentUser ? currentUser.role : null;
let selectedLoginRole = null;

let tlChart = null;
let chartInstances = {};

// ============================================================
// UTILS
// ============================================================
function showToast(msg, type='success') {
  const t = document.getElementById('toast');
  const icon = document.getElementById('toast-icon');
  document.getElementById('toast-msg').textContent = msg;
  t.style.background = type === 'error' ? '#EF4444' : type === 'warning' ? '#F59E0B' : '#0F172A';
  icon.className = type === 'error' ? 'ri-error-warning-line' : type === 'warning' ? 'ri-alert-line' : 'ri-checkbox-circle-line';
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3000);
}

function closeModal(id) { document.getElementById(id).classList.remove('active'); }

function openModal(id) { document.getElementById(id).classList.add('active'); }

function goSection(id) {
  if (currentRole) return;
  const el = document.getElementById(id);
  if (el) el.scrollIntoView({ behavior: 'smooth' });
}

function gotoLanding() {
  if (!currentRole) showView('landing');
}

function fmtDate(d) {
  if (!d) return '—';
  const locale = LANG === 'ar' ? 'ar-DZ' : LANG === 'fr' ? 'fr-FR' : 'en-GB';
  return new Date(d).toLocaleDateString(locale, { day:'numeric', month:'short', year:'numeric' });
}

function statusBadge(s) {
  const map = {
    new: `<span class="badge badge-new"><i class="ri-flag-line"></i> ${t('status_new')}</span>`,
    progress: `<span class="badge badge-progress"><i class="ri-time-line"></i> ${t('status_progress')}</span>`,
    done: `<span class="badge badge-done"><i class="ri-check-line"></i> ${t('status_done')}</span>`,
    deferred: `<span class="badge badge-deferred"><i class="ri-pause-line"></i> ${t('status_deferred')}</span>`,
  };
  return map[s] || s;
}

async function api(action, data = {}, isFile = false) {
  let body;
  if (isFile) {
    body = data; // FormData
    body.append('action', action);
  } else {
    body = new FormData();
    body.append('action', action);
    for (const [k, v] of Object.entries(data)) body.append(k, v);
  }
  const res = await fetch(API, { method: 'POST', body });
  return res.json();
}

function setLang(lang) {
  api('set_lang', { lang }).then(() => location.reload());
}

// ============================================================
// AUTH
// ============================================================
function openLogin(role = null) {
  selectedLoginRole = role;
  showLoginStep('role');
  openModal('login-modal');
  if (role) selectRole(role);
}

function showLoginStep(step) {
  ['login-role-step','login-otp-step','login-register-step'].forEach(id => {
    document.getElementById(id).style.display = 'none';
  });
  document.getElementById('login-' + step + '-step').style.display = 'block';
  const rl = document.getElementById('register-link');
  if (rl) rl.style.display = step === 'role' ? 'block' : 'none';
}

async function selectRole(role) {
  selectedLoginRole = role;
  document.querySelectorAll('.role-card').forEach(c => c.classList.remove('selected'));
  const roles = ['citizen', 'employee', 'director', 'admin', 'analyst'];
  const idx = roles.indexOf(role);
  if (idx >= 0) document.querySelectorAll('.role-card')[idx]?.classList.add('selected');
  const cf = document.getElementById('login-citizen-form');
  const sf = document.getElementById('login-staff-form');
  const rl = document.getElementById('register-link');
  if (cf) cf.style.display = role === 'citizen' ? 'block' : 'none';
  if (rl) rl.style.display = role === 'citizen' ? 'block' : 'none';
  if (sf) {
    if (role !== 'citizen') {
      sf.style.display = 'block';
      // Check if this role already has a registered account
      const res = await api('check_role_registered', { role });
      const regPanel  = document.getElementById('staff-register-panel');
      const takenPanel = document.getElementById('staff-taken-panel');
      const loginPanel = document.getElementById('staff-login-panel');
      if (res.registered) {
        regPanel.style.display   = 'none';
        loginPanel.style.display = 'block';
      } else {
        regPanel.style.display   = 'block';
        loginPanel.style.display = 'none';
      }
    } else {
      sf.style.display = 'none';
    }
  }
}

let cachedEmail = '';

async function loginCitizen() {
  const email = document.getElementById('login-citizen-email').value.trim();
  const pass  = document.getElementById('login-citizen-pass').value;
  if (!email || !pass) { showToast(t('toast_fill_all'), 'error'); return; }
  const btn = document.getElementById('btn-citizen-login');
  btn.disabled = true;
  try {
    const res = await api('login_citizen', { email, password: pass });
    if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
    finishLogin(res.user);
  } catch (e) { showToast(t('toast_error'), 'error'); }
  finally { btn.disabled = false; }
}

async function sendOTP() {
  const email = document.getElementById('login-citizen-email')?.value?.trim();
  if (!email || !email.includes('@')) { showToast(t('toast_fill_all'), 'error'); return; }
  const btn = document.getElementById('btn-send-otp');
  if (btn) btn.disabled = true;
  try {
    const res = await api('send_otp', { email });
    if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
    cachedEmail = email;
    document.getElementById('otp-phone-display').textContent = email;
    showLoginStep('otp');
  } catch (e) { showToast(t('toast_error'), 'error'); }
  finally { if (btn) btn.disabled = false; }
}

function otpNext(el, idx) {
  if (el.value.length === 1) {
    const ins = document.querySelectorAll('.otp-input');
    if (idx < 5) ins[idx + 1].focus();
  }
}

async function verifyOTP() {
  const code = Array.from(document.querySelectorAll('.otp-input')).map(i => i.value).join('');
  if (code.length < 6) { showToast(t('toast_fill_all'), 'error'); return; }
  const res = await api('verify_otp', { email: cachedEmail, token: code });
  if (res.need_register) { showLoginStep('register'); document.getElementById('reg-email').value = cachedEmail; return; }
  if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
  finishLogin(res.user);
}

async function registerStaff() {
  const name  = document.getElementById('staff-reg-name').value.trim();
  const email = document.getElementById('staff-reg-email').value.trim();
  const pass  = document.getElementById('staff-reg-pass').value;
  if (!name || !email || !pass) { showToast(t('toast_fill_all'), 'error'); return; }
  if (pass.length < 6) { showToast('Mot de passe min 6 caractères', 'error'); return; }
  const btn = document.getElementById('btn-staff-register');
  btn.disabled = true;
  try {
    const res = await api('register_staff', { name, email, password: pass, role: selectedLoginRole });
    if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
    finishLogin(res.user);
  } catch(e) { showToast(t('toast_error'), 'error'); }
  finally { btn.disabled = false; }
}

async function loginStaffNew() {
  const email = document.getElementById('staff-login-email').value.trim();
  const pass  = document.getElementById('staff-login-pass').value;
  if (!email || !pass) { showToast(t('toast_fill_all'), 'error'); return; }
  const btn = document.getElementById('btn-staff-login');
  btn.disabled = true;
  try {
    const res = await api('login_staff', { email, password: pass });
    if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
    finishLogin(res.user);
  } catch(e) { showToast(t('toast_error'), 'error'); }
  finally { btn.disabled = false; }
}

async function loginStaff() {
  // legacy - not used
}

async function registerCitizen() {
  const name     = document.getElementById('reg-name').value.trim();
  const hood     = document.getElementById('reg-neighborhood').value;
  const email    = document.getElementById('reg-email').value.trim();
  const password = document.getElementById('reg-password').value;
  if (!name || !email || !hood || !password) { showToast(t('toast_fill_all'), 'error'); return; }
  if (password.length < 6) { showToast('Le mot de passe doit avoir au moins 6 caractères', 'error'); return; }
  const res = await api('register_citizen', { name, neighborhood: hood, email, password });
  if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
  finishLogin(res.user);
}

function finishLogin(user) {
  currentUser = user;
  currentRole = user.role;
  closeModal('login-modal');
  document.getElementById('btn-login-trigger').style.display = 'none';
  document.getElementById('btn-logout').style.display = 'inline-flex';
  document.getElementById('landing-nav').style.display = 'none';

  const colors = {
    citizen:'#0EA5E9', employee:'#059669', director:'#9333ea',
    admin:'#ea580c', analyst:'#0891b2'
  };
  const color = colors[currentRole] || '#0EA5E9';
  const initial = (user.avatar_initial || user.full_name?.charAt(0) || '?').toUpperCase();

  const av = document.getElementById('dash-avatar');
  av.textContent = initial;
  av.style.cssText = `background:${color}20;color:${color};width:72px;height:72px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:bold;margin:0 auto 12px`;

  document.getElementById('dash-name').textContent = user.full_name;
  document.getElementById('dash-role-badge').textContent = t('role_' + currentRole);

  const locale = LANG === 'ar' ? 'ar-DZ' : LANG === 'fr' ? 'fr-FR' : 'en-GB';
  document.getElementById('dash-date').textContent = new Date().toLocaleDateString(locale, { weekday:'long', year:'numeric', month:'long', day:'numeric' });
  document.getElementById('dash-welcome').textContent = t('welcome_back') + ', ' + user.full_name;

  showToast(t('toast_login_ok'));
  showView('dashboard');
  renderMenu();
  loadView('home');
}

async function doLogout() {
  await api('logout');
  currentUser = null; currentRole = null;
  document.getElementById('btn-login-trigger').style.display = 'inline-flex';
  document.getElementById('btn-logout').style.display = 'none';
  document.getElementById('landing-nav').style.display = 'flex';
  showToast(t('toast_logout_ok'));
  showView('landing');
}

// ============================================================
// NAVIGATION
// ============================================================
function showView(v) {
  document.querySelectorAll('.app-view').forEach(el => el.classList.remove('active'));
  document.getElementById('view-' + v).classList.add('active');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderMenu() {
  const menus = {
    citizen: [
      { icon:'ri-home-4-line', label: t('menu_home'), v:'home' },
      { icon:'ri-send-plane-line', label: t('menu_new_report'), v:'new-report' },
      { icon:'ri-file-list-3-line', label: t('menu_my_reports'), v:'my-reports' },
      { icon:'ri-notification-3-line', label: t('menu_notifs'), v:'notifications' },
      { icon:'ri-lightbulb-line', label: t('menu_suggestions'), v:'suggestions' },
    ],
    employee: [
      { icon:'ri-dashboard-line', label: t('menu_overview'), v:'home' },
      { icon:'ri-file-list-3-line', label: t('menu_reports'), v:'emp-reports' },
      { icon:'ri-notification-3-line', label: t('menu_notifs'), v:'emp-notif' },
    ],
    director: [
      { icon:'ri-dashboard-line', label: t('menu_overview'), v:'home' },
      { icon:'ri-pie-chart-line', label: t('menu_analysis'), v:'dir-analysis' },
      { icon:'ri-map-pin-line', label: t('menu_hoods'), v:'dir-neighborhoods' },
      { icon:'ri-line-chart-line', label: t('menu_timeline'), v:'dir-timeline' },
      { icon:'ri-leaf-line', label: t('menu_sustain'), v:'dir-sustainability' },
    ],
    admin: [
      { icon:'ri-user-settings-line', label: t('menu_staff'), v:'home' },
      { icon:'ri-user-add-line', label: t('menu_addstaff'), v:'admin-add' },
    ],
    analyst: [
      { icon:'ri-home-4-line', label: t('menu_home'), v:'home' },
      { icon:'ri-map-pin-line', label: t('menu_data'), v:'analyst-data' },
      { icon:'ri-flask-line', label: t('menu_smart'), v:'analyst-smart' },
      { icon:'ri-leaf-line', label: t('menu_sustain'), v:'analyst-sustain' },
      { icon:'ri-time-line', label: t('menu_forecast'), v:'analyst-forecast' },
    ],
  };
  const items = menus[currentRole] || [];
  document.getElementById('dash-menu').innerHTML =
    items.map((item, i) =>
      `<div class="menu-item${i===0?' active':''}" onclick="loadView('${item.v}');setActive(this)">
        <i class="${item.icon}"></i><span>${item.label}</span>
      </div>`
    ).join('') +
    `<div class="menu-separator"></div>
     <div class="menu-item" onclick="doLogout()"><i class="ri-logout-box-r-line"></i><span>${t('menu_logout')}</span></div>`;
}

function setActive(el) {
  document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
  el.classList.add('active');
}

function loadView(v) {
  const c = document.getElementById('dash-view-container');
  document.getElementById('dash-top-action').innerHTML = '';
  // Destroy old charts
  Object.values(chartInstances).forEach(ch => ch.destroy());
  chartInstances = {};
  if (tlChart) { tlChart.destroy(); tlChart = null; }

  const views = {
    citizen: { home: vCitizenHome, 'new-report': vNewReport, 'my-reports': vMyReports, notifications: vNotifications, suggestions: vSuggestions },
    employee: { home: vEmpHome, 'emp-reports': vEmpReports, 'emp-notif': vEmpNotif },
    director: { home: vDirHome, 'dir-analysis': vDirAnalysis, 'dir-neighborhoods': vDirNeighborhoods, 'dir-timeline': vDirTimeline, 'dir-sustainability': vDirSustainability },
    admin: { home: vAdminHome, 'admin-add': vAdminAdd },
    analyst: { home: vAnalystHome, 'analyst-data': vAnalystData, 'analyst-smart': vAnalystSmart, 'analyst-sustain': vAnalystSustain, 'analyst-forecast': vAnalystForecast },
  };
  const fn = views[currentRole]?.[v];
  if (fn) fn(c);
}

// ============================================================
// CITIZEN VIEWS
// ============================================================
async function vCitizenHome(c) {
  c.innerHTML = '<div style="text-align:center;padding:40px"><i class="ri-loader-4-line" style="font-size:32px;color:var(--primary);animation:spin 1s linear infinite"></i></div>';
  const [statsRes, notifsRes] = await Promise.all([api('get_report_stats'), api('get_notifications')]);
  const s = statsRes.stats || {};
  const rate = s.total > 0 ? Math.round((s.done / s.total) * 100) : 0;
  c.innerHTML = `
    <div class="stats-grid">
      <div class="stat-box"><div class="stat-icon s-blue"><i class="ri-file-list-3-line"></i></div><div><div class="stat-val">${s.total||0}</div><div class="stat-label">${t('total_reports')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-green"><i class="ri-check-double-line"></i></div><div><div class="stat-val">${s.done||0}</div><div class="stat-label">${t('resolved')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-orange"><i class="ri-time-line"></i></div><div><div class="stat-val">${s.progress||0}</div><div class="stat-label">${t('in_progress')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-purple"><i class="ri-percent-line"></i></div><div><div class="stat-val">${rate}%</div><div class="stat-label">${t('res_rate')}</div></div></div>
    </div>
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-notification-3-line" style="color:var(--primary)"></i> ${t('menu_notifs')}</h3></div>
      <div id="home-notifs">
        ${(notifsRes.data||[]).slice(0,3).map(n => `
          <div class="notif-item">
            <div class="notif-icon"><i class="ri-${n.type==='maintenance'?'tools':'information'}-line"></i></div>
            <div>
              <div style="font-weight:700;font-size:14px">${LANG==='ar'?n.title_ar:n.title_fr||n.title_ar}</div>
              <div style="font-size:13px;color:var(--text-muted);margin-top:2px">${LANG==='ar'?n.message_ar:n.message_fr||n.message_ar}</div>
              <div style="font-size:11px;color:var(--text-light);margin-top:4px">${fmtDate(n.created_at)}</div>
            </div>
          </div>`).join('') || `<p class="text-muted text-center" style="padding:20px">${t('no_reports')}</p>`}
      </div>
    </div>`;
}

async function vNewReport(c) {
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-send-plane-line" style="color:var(--primary)"></i> ${t('menu_new_report')}</h3></div>
      <div class="form-group">
        <label class="form-label">${t('problem_type')}</label>
        <select class="form-control" id="rpt-type">
          ${PROBLEM_TYPES.map(p => `<option value="${p}">${p}</option>`).join('')}
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">${t('neighborhood')}</label>
        <select class="form-control" id="rpt-hood">
          ${NEIGHBORHOODS.map(n => `<option value="${n}">${n}</option>`).join('')}
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">${t('description')}</label>
        <textarea class="form-control" id="rpt-desc" rows="4" placeholder="${t('description')}..."></textarea>
      </div>
      <div class="form-group">
        <label class="form-label">${t('photo')}</label>
        <label class="file-upload" for="rpt-photo">
          <i class="ri-image-add-line"></i>
          <p>${t('photo')}</p>
          <input type="file" id="rpt-photo" accept="image/*" style="display:none" onchange="previewPhoto(this)">
        </label>
        <img id="photo-preview" style="margin-top:10px;max-height:180px;border-radius:10px;display:none;max-width:100%">
      </div>
      <button class="btn btn-primary" onclick="submitReport()" id="btn-submit-rpt">
        <i class="ri-send-plane-fill"></i> ${t('submit_report')}
      </button>
    </div>`;
}

function previewPhoto(input) {
  const preview = document.getElementById('photo-preview');
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; preview.style.display = 'block'; };
    reader.readAsDataURL(input.files[0]);
  }
}

async function submitReport() {
  const type = document.getElementById('rpt-type')?.value;
  const hood = document.getElementById('rpt-hood')?.value;
  const desc = document.getElementById('rpt-desc')?.value?.trim();
  if (!type || !hood || !desc) { showToast(t('toast_fill_all'), 'error'); return; }
  const btn = document.getElementById('btn-submit-rpt');
  btn.disabled = true;
  const fd = new FormData();
  fd.append('problem_type', type);
  fd.append('neighborhood', hood);
  fd.append('description', desc);
  const photoInput = document.getElementById('rpt-photo');
  if (photoInput?.files[0]) fd.append('photo', photoInput.files[0]);
  try {
    const res = await api('submit_report', fd, true);
    if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
    showToast(t('toast_report_sent'));
    loadView('my-reports');
    setActive(document.querySelectorAll('.menu-item')[2]);
  } catch(e) { showToast(t('toast_error'), 'error'); }
  finally { btn.disabled = false; }
}

async function vMyReports(c) {
  c.innerHTML = '<div style="text-align:center;padding:40px"><i class="ri-loader-4-line" style="font-size:32px;color:var(--primary);animation:spin 1s linear infinite"></i></div>';
  const res = await api('get_reports');
  const reports = res.data || [];
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-file-list-3-line" style="color:var(--primary)"></i> ${t('menu_my_reports')}</h3></div>
      <div class="search-bar">
        <input type="text" placeholder="🔍 ..." oninput="filterReports(this.value)" id="rpt-search">
        <select onchange="filterReports('','status',this.value)">
          <option value="">— Status —</option>
          <option value="new">${t('status_new')}</option>
          <option value="progress">${t('status_progress')}</option>
          <option value="done">${t('status_done')}</option>
          <option value="deferred">${t('status_deferred')}</option>
        </select>
      </div>
      <div id="reports-list">
        ${reports.length ? reports.map(r => reportItem(r)).join('') : `<p class="text-muted text-center" style="padding:24px">${t('no_reports')}</p>`}
      </div>
    </div>`;
  window._reports = reports;
}

function reportItem(r, showActions = false) {
  return `
    <div class="report-item" onclick="openReportModal(${r.id})" data-type="${r.problem_type}" data-status="${r.status}">
      <div class="report-info" style="flex:1">
        <h4>${r.problem_type}</h4>
        <div class="report-meta">
          <span><i class="ri-map-pin-line"></i> ${r.neighborhood}</span>
          <span><i class="ri-calendar-line"></i> ${fmtDate(r.created_at)}</span>
          ${r.user_name ? `<span><i class="ri-user-line"></i> ${r.user_name}</span>` : ''}
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:8px;flex-shrink:0">
        ${statusBadge(r.status)}
        ${r.rating ? '⭐'.repeat(r.rating) : ''}
      </div>
    </div>`;
}

function filterReports(query, field = 'text', val = '') {
  const items = document.querySelectorAll('#reports-list .report-item');
  items.forEach(el => {
    const type = el.dataset.type?.toLowerCase() || '';
    const status = el.dataset.status || '';
    const text = el.textContent.toLowerCase();
    const matchText = !query || text.includes(query.toLowerCase());
    const matchStatus = !val || status === val;
    el.style.display = matchText && matchStatus ? 'flex' : 'none';
  });
}

async function openReportModal(id) {
  openModal('report-modal');
  document.getElementById('report-modal-body').innerHTML = '<div style="text-align:center;padding:40px"><i class="ri-loader-4-line" style="font-size:32px;color:var(--primary);animation:spin 1s linear infinite"></i></div>';
  const res = await api('get_reports');
  const r = (res.data || []).find(x => x.id == id);
  if (!r) return;

  const canUpdate = ['employee','director','admin'].includes(currentRole);
  const canRate   = currentRole === 'citizen' && r.status === 'done' && !r.rating;

  document.getElementById('report-modal-body').innerHTML = `
    <h2 style="font-size:18px;margin-bottom:16px">${t('report_details')}</h2>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;font-size:13px">
      <div><div style="font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;margin-bottom:4px">${t('problem_type')}</div><div style="font-weight:600">${r.problem_type}</div></div>
      <div><div style="font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;margin-bottom:4px">${t('neighborhood')}</div><div style="font-weight:600">${r.neighborhood}</div></div>
      <div><div style="font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;margin-bottom:4px">Status</div><div>${statusBadge(r.status)}</div></div>
      <div><div style="font-weight:700;color:var(--text-muted);font-size:11px;text-transform:uppercase;margin-bottom:4px">${t('date_lbl')}</div><div>${fmtDate(r.created_at)}</div></div>
    </div>
    <div style="background:var(--bg-body);border-radius:10px;padding:14px;margin-bottom:14px;font-size:13px;line-height:1.7">${r.description}</div>
    ${r.photo_path ? `<img src="${r.photo_path}" style="max-width:100%;border-radius:10px;margin-bottom:14px">` : ''}
    ${r.notes ? `<div style="background:#fef3c7;border-radius:10px;padding:12px;font-size:13px;margin-bottom:14px"><b>${t('notes_lbl')}:</b> ${r.notes}</div>` : ''}
    ${canRate ? `
      <div style="border-top:1px solid var(--border-color);padding-top:14px;margin-top:6px">
        <div style="font-weight:700;margin-bottom:8px">${t('rate_service')}</div>
        <div style="display:flex;gap:6px" id="star-row">
          ${[1,2,3,4,5].map(i=>`<span class="star" onclick="rateReport(${r.id},${i})" onmouseover="highlightStars(${i})" onmouseout="resetStars()">★</span>`).join('')}
        </div>
      </div>` : ''}
    ${r.rating ? `<div style="margin-top:8px"><b>${t('your_rating')}:</b> ${'★'.repeat(r.rating)}${'☆'.repeat(5-r.rating)}</div>` : ''}
    ${canUpdate ? `
      <div style="border-top:1px solid var(--border-color);padding-top:14px;margin-top:14px">
        <div style="font-weight:700;margin-bottom:10px">${t('update_status')}</div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-control" id="modal-status">
            ${['new','progress','done','deferred'].map(s=>`<option value="${s}"${r.status===s?' selected':''}>${t('status_'+s)}</option>`).join('')}
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">${t('notes_lbl')}</label>
          <textarea class="form-control" id="modal-notes" rows="2">${r.notes||''}</textarea>
        </div>
        <button class="btn btn-primary btn-sm" onclick="updateStatus(${r.id})">
          <i class="ri-save-line"></i> ${t('save_btn')}
        </button>
      </div>` : ''}`;
}

function highlightStars(n) {
  document.querySelectorAll('#star-row .star').forEach((s,i) => {
    s.style.color = i < n ? '#F59E0B' : '';
  });
}
function resetStars() {
  document.querySelectorAll('#star-row .star').forEach(s => s.style.color = '');
}

async function rateReport(id, rating) {
  const res = await api('rate_report', { id, rating });
  if (!res.ok) { showToast(t('toast_error'), 'error'); return; }
  showToast(t('toast_rated'));
  closeModal('report-modal');
  loadView('my-reports');
}

async function updateStatus(id) {
  const status = document.getElementById('modal-status')?.value;
  const notes  = document.getElementById('modal-notes')?.value || '';
  const res = await api('update_report_status', { id, status, notes });
  if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
  showToast(t('toast_updated'));
  closeModal('report-modal');
  loadView(currentRole === 'employee' ? 'emp-reports' : (currentRole === 'director' ? 'home' : 'home'));
}

async function vNotifications(c) {
  const res = await api('get_notifications');
  const notifs = res.data || [];
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-notification-3-line" style="color:var(--primary)"></i> ${t('menu_notifs')}</h3></div>
      ${notifs.map(n => `
        <div class="notif-item">
          <div class="notif-icon" style="background:${n.type==='maintenance'?'#ffedd5':'#E0F2FE'};color:${n.type==='maintenance'?'#ea580c':'#0EA5E9'}">
            <i class="ri-${n.type==='maintenance'?'tools':'information'}-line"></i>
          </div>
          <div style="flex:1">
            <div style="font-weight:700;font-size:14px">${LANG==='ar'?n.title_ar:n.title_fr||n.title_ar}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:3px">${LANG==='ar'?n.message_ar:n.message_fr||n.message_ar}</div>
            <div style="font-size:11px;color:var(--text-light);margin-top:5px">${fmtDate(n.created_at)}</div>
          </div>
        </div>`).join('') || `<p class="text-muted text-center" style="padding:24px">${t('no_reports')}</p>`}
    </div>`;
}

async function vSuggestions(c) {
  const res = await api('get_suggestions');
  const sgs = res.data || [];
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-lightbulb-line" style="color:var(--primary)"></i> ${t('menu_suggestions')}</h3></div>
      <div class="form-group">
        <label class="form-label">${t('category_lbl')}</label>
        <select class="form-control" id="sg-cat">
          <option value="infrastructure">Infrastructure</option>
          <option value="quality">${LANG==='ar'?'جودة المياه':LANG==='fr'?'Qualité de l\'eau':'Water Quality'}</option>
          <option value="service">${LANG==='ar'?'الخدمة':LANG==='fr'?'Service':'Service'}</option>
          <option value="other">${LANG==='ar'?'أخرى':LANG==='fr'?'Autre':'Other'}</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">${t('suggestion_lbl')}</label>
        <textarea class="form-control" id="sg-content" rows="4" placeholder="${t('suggestion_lbl')}..."></textarea>
      </div>
      <button class="btn btn-primary btn-sm" onclick="submitSuggestion()">
        <i class="ri-send-plane-fill"></i> ${t('send_suggestion')}
      </button>
    </div>
    <div class="content-card">
      <div class="card-header"><h3 class="card-title">${t('menu_suggestions')}</h3></div>
      ${sgs.map(s => `
        <div class="indicator-card">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px">
            <span class="badge badge-new">${s.category||'—'}</span>
            <span style="font-size:11px;color:var(--text-light)">${fmtDate(s.created_at)}</span>
          </div>
          <div style="font-size:13px;line-height:1.7">${s.content}</div>
        </div>`).join('') || `<p class="text-muted text-center" style="padding:20px">${t('no_reports')}</p>`}
    </div>`;
}

async function submitSuggestion() {
  const content  = document.getElementById('sg-content')?.value?.trim();
  const category = document.getElementById('sg-cat')?.value;
  if (!content) { showToast(t('toast_fill_all'), 'error'); return; }
  const res = await api('submit_suggestion', { content, category });
  if (!res.ok) { showToast(t('toast_error'), 'error'); return; }
  showToast(t('toast_suggestion'));
  loadView('suggestions');
}

// ============================================================
// EMPLOYEE VIEWS
// ============================================================
async function vEmpHome(c) {
  const res = await api('get_report_stats');
  const s = res.stats || {};
  const rate = s.total > 0 ? Math.round((s.done / s.total) * 100) : 0;
  c.innerHTML = `
    <div class="stats-grid">
      <div class="stat-box"><div class="stat-icon s-blue"><i class="ri-file-list-3-line"></i></div><div><div class="stat-val">${s.total||0}</div><div class="stat-label">${t('total_reports')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-green"><i class="ri-check-double-line"></i></div><div><div class="stat-val">${s.done||0}</div><div class="stat-label">${t('resolved')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-orange"><i class="ri-time-line"></i></div><div><div class="stat-val">${s.progress||0}</div><div class="stat-label">${t('in_progress')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-red"><i class="ri-pause-line"></i></div><div><div class="stat-val">${s.deferred||0}</div><div class="stat-label">${t('deferred')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-purple"><i class="ri-percent-line"></i></div><div><div class="stat-val">${rate}%</div><div class="stat-label">${t('res_rate')}</div></div></div>
    </div>
    <div class="content-card">
      <div style="display:flex;align-items:center;gap:14px">
        <div class="progress-bar" style="flex:1;height:12px;border-radius:8px"><div class="progress-fill" style="width:${rate}%;height:100%;border-radius:8px"></div></div>
        <span style="font-weight:800;font-size:16px;color:var(--primary)">${rate}%</span>
      </div>
    </div>`;
}

async function vEmpReports(c) {
  const res = await api('get_reports');
  const reports = res.data || [];
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-file-list-3-line" style="color:var(--primary)"></i> ${t('menu_reports')}</h3></div>
      <div class="search-bar">
        <input type="text" placeholder="🔍 ..." oninput="filterReports(this.value)" id="rpt-search">
        <select onchange="filterReports('','status',this.value)">
          <option value="">— Status —</option>
          <option value="new">${t('status_new')}</option>
          <option value="progress">${t('status_progress')}</option>
          <option value="done">${t('status_done')}</option>
          <option value="deferred">${t('status_deferred')}</option>
        </select>
      </div>
      <div id="reports-list">
        ${reports.map(r => reportItem(r, true)).join('') || `<p class="text-muted text-center" style="padding:24px">${t('no_reports')}</p>`}
      </div>
    </div>`;
}

async function vEmpNotif(c) {
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header">
        <h3 class="card-title"><i class="ri-notification-3-line" style="color:var(--primary)"></i> ${t('menu_notifs')}</h3>
        <button class="btn btn-primary btn-sm" onclick="showNewNotifForm()"><i class="ri-add-line"></i> ${t('new_notif')}</button>
      </div>
      <div id="notif-form" style="display:none;margin-bottom:20px">
        <div class="form-group"><label class="form-label">${t('title_ar_lbl')}</label><input type="text" class="form-control" id="nf-title-ar"></div>
        <div class="form-group"><label class="form-label">${t('title_fr_lbl')}</label><input type="text" class="form-control" id="nf-title-fr"></div>
        <div class="form-group"><label class="form-label">${t('msg_ar_lbl')}</label><textarea class="form-control" id="nf-msg-ar" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">${t('msg_fr_lbl')}</label><textarea class="form-control" id="nf-msg-fr" rows="2"></textarea></div>
        <div class="form-group"><label class="form-label">${t('notif_type_lbl')}</label>
          <select class="form-control" id="nf-type">
            <option value="info">Info</option><option value="maintenance">Maintenance</option><option value="alert">Alert</option><option value="emergency">Emergency</option>
          </select>
        </div>
        <button class="btn btn-primary btn-sm" onclick="sendNotif()"><i class="ri-send-plane-fill"></i> ${t('send_notif_btn')}</button>
        <button class="btn btn-outline btn-sm" onclick="document.getElementById('notif-form').style.display='none'">${t('btn_back')}</button>
      </div>
      <div id="notif-list"></div>
    </div>`;
  loadNotifs();
}

function showNewNotifForm() {
  document.getElementById('notif-form').style.display = 'block';
}

async function loadNotifs() {
  const res = await api('get_notifications');
  const notifs = res.data || [];
  const canDelete = ['director','admin'].includes(currentRole);
  document.getElementById('notif-list').innerHTML = notifs.map(n => `
    <div class="notif-item">
      <div class="notif-icon"><i class="ri-notification-line"></i></div>
      <div style="flex:1">
        <div style="font-weight:700;font-size:14px">${LANG==='ar'?n.title_ar:n.title_fr||n.title_ar}</div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:3px">${LANG==='ar'?n.message_ar:n.message_fr||n.message_ar}</div>
        <div style="font-size:11px;color:var(--text-light);margin-top:4px">${fmtDate(n.created_at)}</div>
      </div>
      ${canDelete ? `<button class="btn btn-xs" style="background:#fee2e2;color:#dc2626;flex-shrink:0" onclick="deleteNotif(${n.id})"><i class="ri-delete-bin-line"></i></button>` : ''}
    </div>`).join('') || `<p class="text-muted text-center" style="padding:20px">${t('no_reports')}</p>`;
}

async function sendNotif() {
  const d = {
    title_ar: document.getElementById('nf-title-ar')?.value?.trim(),
    title_fr: document.getElementById('nf-title-fr')?.value?.trim(),
    message_ar: document.getElementById('nf-msg-ar')?.value?.trim(),
    message_fr: document.getElementById('nf-msg-fr')?.value?.trim(),
    type: document.getElementById('nf-type')?.value,
    neighborhoods: '[]'
  };
  if (!d.title_ar || !d.message_ar) { showToast(t('toast_fill_all'), 'error'); return; }
  const res = await api('create_notification', d);
  if (!res.ok) { showToast(t('toast_error'), 'error'); return; }
  showToast(t('toast_saved'));
  document.getElementById('notif-form').style.display = 'none';
  loadNotifs();
}

async function deleteNotif(id) {
  const res = await api('delete_notification', { id });
  if (!res.ok) return;
  showToast(t('toast_deleted'));
  loadNotifs();
}

// ============================================================
// DIRECTOR VIEWS
// ============================================================
async function vDirHome(c) {
  const res = await api('get_report_stats');
  const s = res.stats || {};
  const byType = res.byType || [];
  const byHood = res.byHood || [];
  const rate = s.total > 0 ? Math.round((s.done / s.total) * 100) : 0;
  const avgHrs = s.avg_resolution_hours ? parseFloat(s.avg_resolution_hours) : null;
  const avgDisplay = avgHrs != null ? (avgHrs < 24 ? avgHrs+'h' : Math.round(avgHrs/24)+'j') : '—';
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;
  c.innerHTML = `
    <div class="stats-grid">
      <div class="stat-box"><div class="stat-icon s-blue"><i class="ri-file-list-3-line"></i></div><div><div class="stat-val">${s.total||0}</div><div class="stat-label">${t('total_reports')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-green"><i class="ri-check-double-line"></i></div><div><div class="stat-val">${s.done||0}</div><div class="stat-label">${t('resolved')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-orange"><i class="ri-time-line"></i></div><div><div class="stat-val">${s.progress||0}</div><div class="stat-label">${t('in_progress')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-red"><i class="ri-pause-line"></i></div><div><div class="stat-val">${s.deferred||0}</div><div class="stat-label">${t('deferred')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-purple"><i class="ri-percent-line"></i></div><div><div class="stat-val">${rate}%</div><div class="stat-label">${t('res_rate')}</div></div></div>
      <div class="stat-box"><div class="stat-icon" style="background:#f0f9ff;color:#0369a1"><i class="ri-timer-line"></i></div><div><div class="stat-val">${avgDisplay}</div><div class="stat-label">${lb('متوسط وقت الحل','Temps moyen résol.','Avg. Resolution Time')}</div></div></div>
    </div>
    <div class="content-card">
      <div style="display:flex;align-items:center;gap:14px">
        <div class="progress-bar" style="flex:1;height:12px;border-radius:8px"><div class="progress-fill" style="width:${rate}%;height:100%;border-radius:8px"></div></div>
        <span style="font-weight:800;font-size:18px;color:var(--primary)">${rate}% ${lb('نسبة الحل','Taux de résolution','Resolution rate')}</span>
      </div>
    </div>
    <div class="charts-grid">
      <div class="content-card"><h3 class="card-title" style="margin-bottom:14px"><i class="ri-pie-chart-line"></i> ${t('problem_type')}</h3><div class="chart-wrap"><canvas id="ch-pie"></canvas></div></div>
      <div class="content-card"><h3 class="card-title" style="margin-bottom:14px"><i class="ri-bar-chart-2-line"></i> ${lb('أكثر الأحياء مشاكل','Quartiers + problématiques','Most Problematic Areas')}</h3><div class="chart-wrap"><canvas id="ch-bar"></canvas></div></div>
    </div>`;
  setTimeout(() => {
    const cols = ['#0EA5E9','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#06B6D4','#84CC16','#F97316','#64748B'];
    chartInstances.pie = new Chart(document.getElementById('ch-pie'), {
      type:'doughnut',
      data:{ labels: byType.map(x=>x.problem_type.substring(0,18)), datasets:[{ data: byType.map(x=>x.cnt), backgroundColor: cols, borderWidth:2, borderColor:'#fff' }] },
      options:{ plugins:{ legend:{ position:'right', labels:{ font:{ size:11 } } } }, cutout:'55%' }
    });
    chartInstances.bar = new Chart(document.getElementById('ch-bar'), {
      type:'bar',
      data:{ labels: byHood.map(x=>x.neighborhood.replace('حي ','')), datasets:[{ data: byHood.map(x=>x.cnt), backgroundColor:'rgba(239,68,68,.75)', borderRadius:6, label:t('total_reports') }] },
      options:{ plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } } }
    });
  }, 100);
}

async function vDirAnalysis(c) {
  const res = await api('get_report_stats');
  const byType = res.byType || [];
  const statsRes = await api('get_reports');
  const reports = statsRes.data || [];
  const analysis = {};
  reports.forEach(r => {
    if (!analysis[r.problem_type]) analysis[r.problem_type] = { total:0, done:0, progress:0, deferred:0 };
    analysis[r.problem_type].total++;
    if (r.status === 'done') analysis[r.problem_type].done++;
    else if (r.status === 'progress') analysis[r.problem_type].progress++;
    else if (r.status === 'deferred') analysis[r.problem_type].deferred++;
  });
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-pie-chart-line" style="color:var(--primary)"></i> ${t('menu_analysis')}</h3></div>
      <div class="table-wrap"><table class="data-table">
        <thead><tr>
          <th>${t('problem_type')}</th><th>${t('total_reports')}</th>
          <th>${t('resolved')}</th><th>${t('in_progress')}</th><th>${t('deferred')}</th><th>${t('res_rate')}</th>
        </tr></thead>
        <tbody>
          ${Object.entries(analysis).map(([type, d]) => {
            const rate = Math.round((d.done / d.total) * 100);
            return `<tr>
              <td><strong>${type}</strong></td>
              <td><span class="badge badge-new">${d.total}</span></td>
              <td><span class="badge badge-done">${d.done}</span></td>
              <td><span class="badge badge-progress">${d.progress}</span></td>
              <td><span class="badge badge-deferred">${d.deferred}</span></td>
              <td><div style="display:flex;align-items:center;gap:8px">
                <div class="progress-bar" style="flex:1"><div class="progress-fill" style="width:${rate}%"></div></div>
                <span style="font-size:12px;font-weight:700;min-width:32px">${rate}%</span>
              </div></td>
            </tr>`;
          }).join('')}
        </tbody>
      </table></div>
    </div>`;
}

async function vDirNeighborhoods(c) {
  const res = await api('get_reports');
  const reports = res.data || [];
  const hd = {};
  reports.forEach(r => {
    if (!hd[r.neighborhood]) hd[r.neighborhood] = { total:0, done:0 };
    hd[r.neighborhood].total++;
    if (r.status === 'done') hd[r.neighborhood].done++;
  });
  const sorted = Object.entries(hd).sort((a,b) => b[1].total - a[1].total);
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-map-pin-line" style="color:var(--primary)"></i> ${t('menu_hoods')}</h3></div>
      ${sorted.map(([h, d], i) => {
        const rate = Math.round((d.done / d.total) * 100);
        const col = i < 3 ? '#dc2626' : i < 6 ? '#d97706' : '#059669';
        return `<div style="display:flex;align-items:center;gap:14px;padding:12px 0;border-bottom:1px solid var(--border-color)">
          <div style="width:30px;height:30px;border-radius:50%;background:${col};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;flex-shrink:0">${i+1}</div>
          <div style="flex:1;min-width:0">
            <div style="font-weight:700;font-size:14px">${h}</div>
            <div style="font-size:12px;color:var(--text-muted)">${d.total} ${t('total_reports')}</div>
          </div>
          <div style="min-width:110px">
            <div style="display:flex;align-items:center;gap:6px">
              <div class="progress-bar" style="flex:1"><div class="progress-fill" style="width:${rate}%;background:${rate>70?'#10B981':'#F59E0B'}"></div></div>
              <span style="font-size:12px;font-weight:700;min-width:30px">${rate}%</span>
            </div>
          </div>
        </div>`;
      }).join('')}
    </div>`;
}

async function vDirTimeline(c) {
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header">
        <h3 class="card-title"><i class="ri-line-chart-line" style="color:var(--primary)"></i> ${t('menu_timeline')}</h3>
        <div style="display:flex;gap:6px">
          <button class="btn btn-sm btn-primary" id="tl-week" onclick="switchTL('week')">${LANG==='ar'?'أسبوعي':LANG==='fr'?'Semaine':'Week'}</button>
          <button class="btn btn-sm btn-outline" id="tl-month" onclick="switchTL('month')">${LANG==='ar'?'شهري':LANG==='fr'?'Mois':'Month'}</button>
          <button class="btn btn-sm btn-outline" id="tl-year" onclick="switchTL('year')">${LANG==='ar'?'سنوي':LANG==='fr'?'Année':'Year'}</button>
        </div>
      </div>
      <div class="chart-wrap" style="height:320px"><canvas id="tl-chart"></canvas></div>
    </div>`;
  setTimeout(() => switchTL('week'), 100);
}

function switchTL(p) {
  ['week','month','year'].forEach(x => {
    document.getElementById('tl-'+x)?.classList.toggle('btn-primary', x===p);
    document.getElementById('tl-'+x)?.classList.toggle('btn-outline', x!==p);
  });
  const data = {
    week: {
      labels: LANG==='ar' ? ['الإثنين','الثلاثاء','الأربعاء','الخميس','الجمعة','السبت','الأحد'] : LANG==='fr' ? ['Lun','Mar','Mer','Jeu','Ven','Sam','Dim'] : ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
      d1:[3,5,2,7,4,6,3], d2:[2,3,2,4,3,5,2]
    },
    month: {
      labels: LANG==='ar' ? ['يناير','فبراير','مارس','أبريل','مايو','يونيو'] : LANG==='fr' ? ['Jan','Fév','Mar','Avr','Mai','Jun'] : ['Jan','Feb','Mar','Apr','May','Jun'],
      d1:[12,18,15,22,19,25], d2:[8,14,12,18,16,20]
    },
    year: { labels:['2023','2024','2025','2026'], d1:[85,120,140,8], d2:[60,95,115,3] }
  };
  const { labels, d1, d2 } = data[p];
  if (tlChart) tlChart.destroy();
  const ctx = document.getElementById('tl-chart');
  if (!ctx) return;
  tlChart = new Chart(ctx, {
    type:'line',
    data: { labels, datasets: [
      { label: t('total_reports'), data:d1, borderColor:'#0EA5E9', backgroundColor:'rgba(14,165,233,.1)', fill:true, tension:.4, pointRadius:5 },
      { label: t('resolved'), data:d2, borderColor:'#10B981', backgroundColor:'rgba(16,185,129,.1)', fill:true, tension:.4, pointRadius:5 },
    ]},
    options:{ plugins:{ legend:{ position:'top' } }, scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } } }
  });
}

async function vDirSustainability(c) {
  const srRes = await api('get_sustainability');
  const srData = srRes.data || [];
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;

  // If no analyst data, fall back to reports-based view
  if (srData.length === 0) {
    const res = await api('get_reports');
    const reports = res.data || [];
    const hd = {};
    reports.forEach(r => {
      if (!hd[r.neighborhood]) hd[r.neighborhood] = { total:0, done:0 };
      hd[r.neighborhood].total++;
      if (r.status === 'done') hd[r.neighborhood].done++;
    });
    const sorted = Object.entries(hd).sort((a,b) => (b[1].done/b[1].total) - (a[1].done/a[1].total));
    c.innerHTML = `
      <div class="content-card">
        <div class="card-header"><h3 class="card-title"><i class="ri-leaf-line" style="color:#059669"></i> ${t('menu_sustain')}</h3></div>
        <div style="padding:14px;background:#fef3c7;border-radius:10px;margin-bottom:16px;font-size:13px;color:#92400e">
          <i class="ri-information-line"></i> ${lb('لم يتم حساب الاستدامة بعد. يجب على المحلل إدخال البيانات وحساب الاستدامة أولاً. تظهر هنا نسبة حل البلاغات مؤقتاً.','Aucune donnée de durabilité. L\'analyste doit saisir les données d\'abord.','No sustainability data yet. Analyst must enter data and calculate sustainability first.')}
        </div>
        <div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap">
          <span class="badge" style="background:#d1fae5;color:#059669;padding:6px 14px">🟢 ${t('sustainable_lbl')} > 70%</span>
          <span class="badge" style="background:#fef3c7;color:#d97706;padding:6px 14px">🟡 ${t('average_lbl')} 40-70%</span>
          <span class="badge" style="background:#fee2e2;color:#dc2626;padding:6px 14px">🔴 ${t('danger_lbl')} < 40%</span>
        </div>
        ${sorted.map(([h, d]) => {
          const rate = Math.round((d.done / d.total) * 100);
          const col = rate>70?'#059669':rate>40?'#d97706':'#dc2626';
          const bg  = rate>70?'#d1fae5':rate>40?'#fef3c7':'#fee2e2';
          const lbl = rate>70?t('sustainable_lbl'):rate>40?t('average_lbl'):t('danger_lbl');
          return `<div style="display:flex;align-items:center;gap:12px;padding:11px 0;border-bottom:1px solid var(--border-color)">
            <div style="flex:1;font-weight:600;font-size:13px">${h}</div>
            <div style="font-size:12px;color:var(--text-muted);min-width:90px">${d.total} / ${d.done}</div>
            <div class="progress-bar" style="min-width:90px"><div class="progress-fill" style="width:${rate}%;background:${col}"></div></div>
            <span style="font-weight:700;min-width:36px;font-size:13px">${rate}%</span>
            <span class="badge" style="background:${bg};color:${col};min-width:70px;justify-content:center">${lbl}</span>
          </div>`;
        }).join('')}
      </div>`;
    return;
  }

  // Use real sustainability data from analyst
  const sorted = [...srData].sort((a,b) => parseFloat(b.sustainability_score) - parseFloat(a.sustainability_score));
  const sustCount = { sustainable:0, semi:0, unsustainable:0 };
  sorted.forEach(s => { if(sustCount[s.sustainability_class]!==undefined) sustCount[s.sustainability_class]++; });

  c.innerHTML = `
    <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px">
      <div class="stat-box"><div class="stat-icon" style="background:#d1fae5;color:#059669"><i class="ri-leaf-line"></i></div><div><div class="stat-val">${sustCount.sustainable}</div><div class="stat-label">${lb('أحياء مستدامة','Quartiers durables','Sustainable')}</div></div></div>
      <div class="stat-box"><div class="stat-icon" style="background:#fef3c7;color:#d97706"><i class="ri-alert-line"></i></div><div><div class="stat-val">${sustCount.semi}</div><div class="stat-label">${lb('شبه مستدامة','Semi-durables','Semi-sustainable')}</div></div></div>
      <div class="stat-box"><div class="stat-icon" style="background:#fee2e2;color:#dc2626"><i class="ri-close-circle-line"></i></div><div><div class="stat-val">${sustCount.unsustainable}</div><div class="stat-label">${lb('غير مستدامة','Non durables','Unsustainable')}</div></div></div>
    </div>
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-leaf-line" style="color:#059669"></i> ${lb('ترتيب الأحياء حسب الاستدامة','Classement par durabilité','Neighborhoods by Sustainability')}</h3></div>
      <div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap">
        <span class="badge" style="background:#d1fae5;color:#059669;padding:6px 14px">🟢 ${lb('مستدام','Durable','Sustainable')} ≥ 80%</span>
        <span class="badge" style="background:#fef3c7;color:#d97706;padding:6px 14px">🟡 ${lb('شبه مستدام','Semi-durable','Semi')} 50-80%</span>
        <span class="badge" style="background:#fee2e2;color:#dc2626;padding:6px 14px">🔴 ${lb('غير مستدام','Non durable','Unsustainable')} < 50%</span>
      </div>
      ${sorted.map((s, idx) => {
        const sc = parseFloat(s.sustainability_score)||0;
        const col = sc>=80?'#059669':sc>=50?'#d97706':'#dc2626';
        const bg  = sc>=80?'#d1fae5':sc>=50?'#fef3c7':'#fee2e2';
        const lbl = s.sustainability_class==='sustainable'?lb('مستدام','Durable','Sustainable'):s.sustainability_class==='semi'?lb('شبه مستدام','Semi','Semi'):lb('غير مستدام','Non durable','Unsustainable');
        const rankCol = idx<3?'#dc2626':idx<6?'#d97706':'#059669';
        return `<div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:1px solid var(--border-color)">
          <div style="width:28px;height:28px;border-radius:50%;background:${rankCol};color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;flex-shrink:0">${idx+1}</div>
          <div style="flex:1;min-width:0">
            <div style="font-weight:700;font-size:14px">${s.neighborhood}</div>
            <div style="font-size:11px;color:var(--text-muted)">
              ${s.pressure!=null?`${lb('ضغط','Press.','P.')}:${s.pressure}bar `:''} 
              ${s.waste_index!=null?`${lb('هدر','Gaspil.','Waste')}:${Math.round(s.waste_index)}% `:''}
              ${s.coverage!=null?`${lb('تغطية','Couv.','Cov.')}:${Math.round(s.coverage*100)/100}`:''}
            </div>
          </div>
          <div style="min-width:120px">
            <div style="display:flex;align-items:center;gap:6px">
              <div class="progress-bar" style="flex:1"><div class="progress-fill" style="width:${sc}%;background:${col}"></div></div>
              <span style="font-weight:800;font-size:13px;color:${col};min-width:34px">${sc}%</span>
            </div>
          </div>
          <span class="badge" style="background:${bg};color:${col};min-width:80px;justify-content:center">${lbl}</span>
          ${s.water_quality==='polluted'?`<span class="badge badge-deferred">${lb('ملوثة','Polluée','Polluted')}</span>`:''}
        </div>`;
      }).join('')}
    </div>`;
}

// ============================================================
// ADMIN VIEWS
// ============================================================
async function vAdminHome(c) {
  const res = await api('get_staff');
  const staff = res.data || [];
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header">
        <h3 class="card-title"><i class="ri-user-settings-line" style="color:var(--primary)"></i> ${t('menu_staff')}</h3>
        <button class="btn btn-primary btn-sm" onclick="loadView('admin-add');setActive(document.querySelectorAll('.menu-item')[1])">
          <i class="ri-user-add-line"></i> ${t('menu_addstaff')}
        </button>
      </div>
      <div class="table-wrap"><table class="data-table">
        <thead><tr>
          <th>#</th><th>${t('full_name_lbl')}</th><th>${t('email_lbl')}</th>
          <th>${t('role_lbl')}</th><th>${t('phone_lbl')}</th><th>Status</th><th>${t('actions_lbl')}</th>
        </tr></thead>
        <tbody id="staff-tbody">
          ${staff.map(e => `
            <tr>
              <td style="font-family:var(--font-en);color:var(--text-muted)">${e.id}</td>
              <td><strong>${e.full_name}</strong></td>
              <td style="font-family:var(--font-en);font-size:12px">${e.email||'—'}</td>
              <td>${statusBadgeRole(e.role)}</td>
              <td style="font-family:var(--font-en);font-size:12px">${e.phone||'—'}</td>
              <td><span class="badge" style="background:${e.is_active?'#d1fae5':'#fee2e2'};color:${e.is_active?'#059669':'#dc2626'}">${e.is_active?'Active':'Inactive'}</span></td>
              <td>
                <div style="display:flex;gap:5px">
                  <button class="btn btn-xs btn-outline" onclick="toggleStaff(${e.id},this)">${e.is_active?t('deactivate_btn'):t('activate_btn')}</button>
                  <button class="btn btn-xs" style="background:#fee2e2;color:#dc2626" onclick="deleteStaff(${e.id})"><i class="ri-delete-bin-line"></i></button>
                </div>
              </td>
            </tr>`).join('')}
        </tbody>
      </table></div>
    </div>`;
}

function statusBadgeRole(role) {
  const map = { employee:'badge-progress', analyst:'badge-new', director:'badge-done', admin:'badge-deferred' };
  return `<span class="badge ${map[role]||'badge-new'}">${t('role_'+role)}</span>`;
}

async function toggleStaff(id, btn) {
  const res = await api('toggle_staff_status', { id });
  if (!res.ok) return;
  showToast(t('toast_updated'));
  loadView('home');
}

async function deleteStaff(id) {
  if (!confirm(t('confirm_delete'))) return;
  const res = await api('delete_staff', { id });
  if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
  showToast(t('toast_deleted'));
  loadView('home');
}

function vAdminAdd(c) {
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-user-add-line" style="color:var(--primary)"></i> ${t('menu_addstaff')}</h3></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <div class="form-group">
          <label class="form-label">${t('full_name_lbl')}</label>
          <input type="text" class="form-control" id="st-name" placeholder="Nom complet">
        </div>
        <div class="form-group">
          <label class="form-label">${t('email_lbl')}</label>
          <input type="email" class="form-control" id="st-email" placeholder="email@commune.dz">
        </div>
        <div class="form-group">
          <label class="form-label">${t('phone_lbl')}</label>
          <input type="tel" class="form-control" id="st-phone" placeholder="0555 000 000">
        </div>
        <div class="form-group">
          <label class="form-label">${t('role_lbl')}</label>
          <select class="form-control" id="st-role">
            <option value="employee">${t('role_employee')}</option>
            <option value="analyst">${t('role_analyst')}</option>
            <option value="director">${t('role_director')}</option>
          </select>
        </div>
        <div class="form-group" style="grid-column:1/-1">
          <label class="form-label">${t('password_lbl')}</label>
          <input type="password" class="form-control" id="st-pass" placeholder="Mot de passe sécurisé">
        </div>
      </div>
      <button class="btn btn-primary" onclick="addStaff()">
        <i class="ri-user-add-line"></i> ${t('save_btn')}
      </button>
    </div>`;
}

async function addStaff() {
  const d = {
    full_name: document.getElementById('st-name')?.value?.trim(),
    email: document.getElementById('st-email')?.value?.trim(),
    phone: document.getElementById('st-phone')?.value?.trim(),
    role: document.getElementById('st-role')?.value,
    password: document.getElementById('st-pass')?.value,
  };
  if (!d.full_name || !d.email || !d.password) { showToast(t('toast_fill_all'), 'error'); return; }
  const res = await api('add_staff', d);
  if (!res.ok) { showToast(res.msg || t('toast_error'), 'error'); return; }
  showToast(t('toast_saved'));
  loadView('home');
  setActive(document.querySelectorAll('.menu-item')[0]);
}

// ============================================================
// ANALYST VIEWS
// ============================================================
async function vAnalystHome(c) {
  const res = await api('get_report_stats');
  const s = res.stats || {};
  const rate = s.total > 0 ? Math.round((s.done / s.total) * 100) : 0;
  const sr = await api('get_sustainability');
  const sustData = sr.data || [];
  const sc = { sustainable:0, semi:0, unsustainable:0 };
  sustData.forEach(d => { if(sc[d.sustainability_class]!==undefined) sc[d.sustainability_class]++; });
  c.innerHTML = `
    <div class="stats-grid">
      <div class="stat-box"><div class="stat-icon s-blue"><i class="ri-file-list-3-line"></i></div><div><div class="stat-val">${s.total||0}</div><div class="stat-label">${t('total_reports')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-green"><i class="ri-check-double-line"></i></div><div><div class="stat-val">${s.done||0}</div><div class="stat-label">${t('resolved')}</div></div></div>
      <div class="stat-box"><div class="stat-icon s-orange"><i class="ri-time-line"></i></div><div><div class="stat-val">${s.progress||0}</div><div class="stat-label">${t('in_progress')}</div></div></div>
    </div>
    <div class="stats-grid" style="grid-template-columns:repeat(3,1fr)">
      <div class="stat-box"><div class="stat-icon" style="background:#d1fae5;color:#059669"><i class="ri-leaf-line"></i></div><div><div class="stat-val">${sc.sustainable}</div><div class="stat-label">${LANG==='ar'?'أحياء مستدامة':LANG==='fr'?'Durables':'Sustainable'}</div></div></div>
      <div class="stat-box"><div class="stat-icon" style="background:#fef3c7;color:#d97706"><i class="ri-alert-line"></i></div><div><div class="stat-val">${sc.semi}</div><div class="stat-label">${LANG==='ar'?'شبه مستدامة':LANG==='fr'?'Semi-durable':'Semi-sustainable'}</div></div></div>
      <div class="stat-box"><div class="stat-icon" style="background:#fee2e2;color:#dc2626"><i class="ri-close-circle-line"></i></div><div><div class="stat-val">${sc.unsustainable}</div><div class="stat-label">${LANG==='ar'?'غير مستدامة':LANG==='fr'?'Non durable':'Unsustainable'}</div></div></div>
    </div>
    <div class="content-card">
      <div style="display:flex;align-items:center;gap:14px">
        <div class="progress-bar" style="flex:1;height:12px;border-radius:8px"><div class="progress-fill" style="width:${rate}%;height:100%;border-radius:8px"></div></div>
        <span style="font-weight:800;font-size:16px;color:var(--primary)">${rate}% ${LANG==='ar'?'نسبة حل البلاغات':LANG==='fr'?'Taux de résolution':'Resolution rate'}</span>
      </div>
    </div>`;
}

async function vAnalystData(c) {
  const res = await api('get_analyst_data');
  const data = res.data || [];
  const lb = (ar, fr, en) => LANG==='ar'?ar:LANG==='fr'?fr:en;
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-map-pin-line" style="color:var(--primary)"></i> ${lb('ادخال بيانات الحي','Saisie données quartier','Neighborhood Data Input')}</h3></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div class="form-group">
          <label class="form-label">${lb('اسم الحي','Quartier','Neighborhood')}</label>
          <select class="form-control" id="nd-hood">${NEIGHBORHOODS.map(n=>`<option value="${n}">${n}</option>`).join('')}</select>
        </div>
        <div class="form-group">
          <label class="form-label">${lb('نوع الحي','Type de quartier','Neighborhood Type')}</label>
          <select class="form-control" id="nd-type">
            <option value="new">${lb('جديد','Nouveau','New')}</option>
            <option value="old">${lb('قديم','Ancien','Old')}</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">${lb('عدد السكان (اختياري)','Population (optionnel)','Population (optional)')}</label><input type="number" class="form-control" id="nd-pop" placeholder="0"></div>
        <div class="form-group"><label class="form-label">${lb('معامل الذروة k (1.2-1.5)','Coeff. pointe k','Peak Factor k')}</label><input type="number" step="0.01" min="1.2" max="1.5" class="form-control" id="nd-k" placeholder="1.35" value="1.35"></div>
      </div>
      <div style="background:var(--primary-light);border-radius:10px;padding:14px 16px;margin-bottom:16px">
        <div style="font-weight:700;color:var(--primary-dark);margin-bottom:10px"><i class="ri-speed-line"></i> ${lb('بيانات العدادات','Données compteurs','Meter Readings')}</div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div class="form-group"><label class="form-label">${lb('القراءة الحالية (م³)','Lecture actuelle (m³)','Current Reading (m³)')}</label><input type="number" step="0.01" class="form-control" id="nd-rcurr" placeholder="0.00"></div>
          <div class="form-group"><label class="form-label">${lb('القراءة السابقة (م³)','Lecture précédente (m³)','Previous Reading (m³)')}</label><input type="number" step="0.01" class="form-control" id="nd-rprev" placeholder="0.00"></div>
          <div class="form-group"><label class="form-label">${lb('تاريخ القراءة الأولى','Date 1ère lecture','Date Reading 1')}</label><input type="date" class="form-control" id="nd-date1"></div>
          <div class="form-group"><label class="form-label">${lb('تاريخ القراءة الثانية','Date 2ème lecture','Date Reading 2')}</label><input type="date" class="form-control" id="nd-date2" value="${new Date().toISOString().split('T')[0]}"></div>
        </div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div class="form-group"><label class="form-label">${lb('الطلب (م³/يوم)','Demande (m³/j)','Demand (m³/day)')}</label><input type="number" step="0.01" class="form-control" id="nd-demand" placeholder="0.00"></div>
        <div class="form-group"><label class="form-label">${lb('الكمية الموزعة (م³)','Distribué (m³)','Distributed (m³)')}</label><input type="number" step="0.01" class="form-control" id="nd-distrib" placeholder="0.00"></div>
        <div class="form-group"><label class="form-label">${lb('كمية المدخل - خزان (م³)','Volume entrant (m³)','Input Qty (m³)')}</label><input type="number" step="0.01" class="form-control" id="nd-input" placeholder="0.00"></div>
        <div class="form-group"><label class="form-label">${lb('الضغط (بار)','Pression (bar)','Pressure (bar)')}</label><input type="number" step="0.1" class="form-control" id="nd-pres" placeholder="3.5"></div>
        <div class="form-group"><label class="form-label">${lb('التدفق (م³/يوم)','Débit (m³/j)','Flow (m³/day)')}</label><input type="number" step="0.1" class="form-control" id="nd-flow" placeholder="0.0"></div>
        <div class="form-group"><label class="form-label">${lb('سعة الأنبوب (م³/يوم)','Capacité (m³/j)','Pipe Capacity (m³/day)')}</label><input type="number" step="0.1" class="form-control" id="nd-pipe" placeholder="0.0"></div>
        <div class="form-group">
          <label class="form-label">${lb('متصل بالشبكة','Connecté réseau','Connected')}</label>
          <select class="form-control" id="nd-conn"><option value="1">${lb('نعم','Oui','Yes')}</option><option value="0">${lb('لا','Non','No')}</option></select>
        </div>
        <div class="form-group">
          <label class="form-label">${lb('جودة المياه','Qualité eau','Water Quality')}</label>
          <select class="form-control" id="nd-wq">
            <option value="good">${lb('جيدة — صالحة للشرب','Bonne — potable','Good — Potable')}</option>
            <option value="medium">${lb('متوسطة','Moyenne','Average')}</option>
            <option value="polluted">${lb('ملوثة — غير صالحة','Polluée','Polluted')}</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">${lb('إحداثيات GPS (اختياري)','GPS (optionnel)','GPS (optional)')}</label><input type="text" class="form-control" id="nd-gps" placeholder="36.72, 3.09"></div>
        <div class="form-group"><label class="form-label">${lb('ملاحظات','Notes','Notes')}</label><input type="text" class="form-control" id="nd-notes"></div>
      </div>
      <button class="btn btn-primary" onclick="saveAnalystData()"><i class="ri-save-line"></i> ${lb('حفظ البيانات','Enregistrer','Save Data')}</button>
    </div>
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-history-line"></i> ${lb('آخر البيانات المدخلة','Dernières saisies','Recent Entries')}</h3></div>
      <div class="table-wrap" style="overflow-x:auto"><table class="data-table">
        <thead><tr>
          <th>${lb('الحي','Quartier','Neighborhood')}</th><th>${lb('النوع','Type','Type')}</th>
          <th>${lb('الضغط','Press.','Press.')}</th><th>${lb('التدفق','Débit','Flow')}</th>
          <th>${lb('الطلب','Dem.','Demand')}</th><th>${lb('الموزع','Distr.','Distrib.')}</th>
          <th>${lb('المدخل','Entrant','Input')}</th><th>${lb('متصل','Conn.','Conn.')}</th>
          <th>${lb('جودة','Qual.','Quality')}</th><th>${lb('التاريخ','Date','Date')}</th>
        </tr></thead>
        <tbody>
          ${data.map(d => `
            <tr>
              <td><strong>${d.neighborhood}</strong></td>
              <td><span class="badge ${d.hood_type==='new'?'badge-new':'badge-done'}">${d.hood_type==='new'?lb('جديد','Nv','New'):lb('قديم','Anc','Old')}</span></td>
              <td>${d.pressure!=null?d.pressure+'bar':'—'}</td>
              <td>${d.flow_rate!=null?d.flow_rate:'—'}</td>
              <td>${d.demand!=null?d.demand:'—'}</td>
              <td>${d.distributed!=null?d.distributed:'—'}</td>
              <td>${d.input_quantity!=null?d.input_quantity:'—'}</td>
              <td><span class="badge ${d.is_connected?'badge-done':'badge-deferred'}">${d.is_connected?lb('نعم','Oui','Yes'):lb('لا','Non','No')}</span></td>
              <td><span class="badge ${d.water_quality==='good'?'badge-done':d.water_quality==='medium'?'badge-progress':'badge-deferred'}">${d.water_quality==='good'?'✓':d.water_quality==='medium'?'~':'✗'}</span></td>
              <td style="font-size:11px">${fmtDate(d.sample_date||d.created_at)}</td>
            </tr>`).join('') || `<tr><td colspan="10" style="text-align:center;color:var(--text-muted);padding:20px">${t('no_reports')}</td></tr>`}
        </tbody>
      </table></div>
    </div>`;
}

async function saveAnalystData() {
  const d = {
    neighborhood:    document.getElementById('nd-hood')?.value,
    hood_type:       document.getElementById('nd-type')?.value,
    population:      document.getElementById('nd-pop')?.value||0,
    reading_current: document.getElementById('nd-rcurr')?.value,
    reading_previous:document.getElementById('nd-rprev')?.value,
    reading_date1:   document.getElementById('nd-date1')?.value,
    reading_date2:   document.getElementById('nd-date2')?.value,
    demand:          document.getElementById('nd-demand')?.value,
    distributed:     document.getElementById('nd-distrib')?.value,
    input_quantity:  document.getElementById('nd-input')?.value,
    pressure:        document.getElementById('nd-pres')?.value,
    flow_rate:       document.getElementById('nd-flow')?.value,
    pipe_capacity:   document.getElementById('nd-pipe')?.value,
    is_connected:    document.getElementById('nd-conn')?.value,
    k_factor:        document.getElementById('nd-k')?.value||1.35,
    water_quality:   document.getElementById('nd-wq')?.value,
    gps_coordinates: document.getElementById('nd-gps')?.value,
    notes:           document.getElementById('nd-notes')?.value,
  };
  if (!d.neighborhood) { showToast(t('toast_fill_all'),'error'); return; }
  const res = await api('save_analyst_data', d);
  if (!res.ok) { showToast(res.msg||t('toast_error'),'error'); return; }
  showToast(t('toast_saved'));
  loadView('analyst-data');
}

// ============================================================
// ANALYST SMART ANALYSIS
// ============================================================
function calcIndicators(d) {
  const rc = parseFloat(d.reading_current)||0;
  const rp = parseFloat(d.reading_previous)||0;
  const pop = parseFloat(d.population)||0;
  const k   = parseFloat(d.k_factor)||1.35;
  const dem = parseFloat(d.demand)||0;
  const dis = parseFloat(d.distributed)||0;
  const inp = parseFloat(d.input_quantity)||0;
  const pres= parseFloat(d.pressure)||0;
  const flow= parseFloat(d.flow_rate)||0;
  const pipe= parseFloat(d.pipe_capacity)||0;
  const conn= d.is_connected===1||d.is_connected==='1'||d.is_connected===true;
  const ht  = d.hood_type||'new';

  const actual_consumption = rc - rp;
  const expected_consumption = pop > 0 ? pop * 0.16 * k : dem;
  const deviation = expected_consumption > 0 ? Math.abs(actual_consumption - expected_consumption) / expected_consumption * 100 : 0;
  const dist_loss = inp > 0 ? (inp - dis) / inp * 100 : 0;
  const coverage  = dem > 0 ? dis / dem : 0;
  const waste_idx = (dist_loss + deviation) / 2;
  const efficiency = dem > 0 ? actual_consumption / dem : 0;
  const justice   = dem > 0 ? dis / dem : 0;
  const service_continuity = conn && flow > 0;
  const loss_threshold = ht === 'new' ? 20 : 30;

  return { rc, rp, pop, k, dem, dis, inp, pres, flow, pipe, conn, ht,
    actual_consumption, expected_consumption, deviation, dist_loss,
    coverage, waste_idx, efficiency, justice, service_continuity, loss_threshold };
}

function runSmartAnalysis(d) {
  const i = calcIndicators(d);
  const results = [];

  // Rule 1: Normal
  if (i.coverage>=0.95 && i.coverage<=1.05
    && i.dist_loss<=i.loss_threshold
    && i.pres>=2 && i.pres<=5
    && (i.pipe<=0||i.flow<=i.pipe)
    && i.service_continuity
    && i.actual_consumption>0
    && i.deviation<=10) {
    results.push({ label: LANG==='ar'?'الحالة الطبيعية':'État normal', state:'طبيعية', diag:'شبكة مستقرة ومتوازنة', cause:'توازن بين الطلب والتوزيع', suggest:'متابعة وصيانة دورية', severity:'low' });
  }

  // Rule: Reading error
  if (i.actual_consumption < 0) {
    results.push({ label:LANG==='ar'?'خطأ قراءة العداد':'Erreur lecture', state:'خطأ في قراءة العداد', diag:'بيانات غير منطقية في قراءة العداد', cause:'خطأ في الإدخال أو خلل في العداد', suggest:'إعادة إدخال القراءة وفحص العداد', severity:'high' });
  }

  // Rule: Fixed reading
  if (i.actual_consumption===0 && i.dem>0) {
    results.push({ label:LANG==='ar'?'قراءة ثابتة':'Lecture fixe', state:'قراءة ثابتة', diag:'عدم تسجيل أي استهلاك رغم وجود طلب', cause:'تعطل في العداد أو توقف آلية القياس', suggest:'صيانة أو استبدال العداد', severity:'medium' });
  }

  // Rule: Critical
  if (i.flow===0 || !i.conn || i.pres<0.5) {
    const s = !i.conn ? 'حي غير مربوط بالشبكة' : i.flow===0?'انقطاع كامل للمياه':'انقطاع المياه';
    const ca = !i.conn?'عدم إنجاز أو اكتمال الربط بالشبكة الرئيسية':'كسر في الشبكة أو عطل في محطة الضخ';
    results.push({ label:LANG==='ar'?'الحالة الحرجة':'Critique', state:s, diag:'توقف تام في التزويد بالمياه', cause:ca, suggest:'إصلاح الشبكة وإعادة تشغيل التزويد فوراً', severity:'critical' });
  }

  // Rule: Leak
  if (i.dist_loss>i.loss_threshold && i.pres<2) {
    results.push({ label:LANG==='ar'?'تسرب مياه':'Fuite', state:'تسرب مياه', diag:'تسرب مؤكد في الشبكة', cause:'تهالك الشبكة أو وجود تسرب خفي', suggest:'كشف التسرب وصيانة الشبكة', severity:'high' });
  }

  // Rule: Low coverage
  if (i.coverage<0.95 && i.coverage>0) {
    results.push({ label:LANG==='ar'?'نقص التغطية':'Couverture insuffisante', state:'نقص التغطية', diag:'عجز في تزويد المياه', cause:'الطلب أكبر من الكمية الموزعة', suggest:'زيادة التوزيع أو توسيع الشبكة', severity:'medium' });
  }

  // Rule: Surplus
  if (i.coverage>1.05) {
    results.push({ label:LANG==='ar'?'فائض التوزيع':'Surplus', state:'فائض في التوزيع', diag:'توزيع مياه أكبر من الحاجة', cause:'سوء تقدير الطلب أو ضعف في تسيير التوزيع', suggest:'إعادة توازن التوزيع وتحسين التخطيط', severity:'low' });
  }

  // Rule: Low pressure
  if (i.pres>0 && i.pres<2) {
    results.push({ label:LANG==='ar'?'ضعف الضغط':'Pression faible', state:'ضعف الضغط', diag:'ضغط غير كافٍ لتزويد طبيعي', cause:'ضعف في الضخ أو انسداد في الشبكة', suggest:'تقوية المضخات وصيانة الشبكة', severity:'medium' });
  }

  // Rule: High pressure
  if (i.pres>5) {
    results.push({ label:LANG==='ar'?'ضغط مرتفع':'Surpression', state:'ضغط مرتفع', diag:'خطر على سلامة الشبكة', cause:'غياب أو خلل في تنظيم الضغط', suggest:'تركيب أو ضبط صمامات تنظيم الضغط', severity:'high' });
  }

  // Rule: Pipe capacity exceeded
  if (i.pipe>0 && i.flow>i.pipe) {
    results.push({ label:LANG==='ar'?'سعة أنبوب غير كافية':'Capacité insuffisante', state:'سعة أنبوب غير كافية', diag:'الشبكة غير قادرة على استيعاب التدفق الحالي', cause:'تصميم غير مناسب أو زيادة في الطلب فوق القدرة الاستيعابية', suggest:'توسيع قطر الأنابيب أو إعادة تصميم الشبكة', severity:'high' });
  }

  // Rule: Abnormal consumption
  if (i.deviation>25 && i.dist_loss>i.loss_threshold && i.pres>=2 && i.pres<=5 && i.conn) {
    results.push({ label:LANG==='ar'?'استهلاك غير طبيعي':'Consommation anormale', state:'استهلاك غير طبيعي', diag:'اختلال بين الاستهلاك الفعلي والمتوقع', cause:'سرقة مياه أو استعمال غير قانوني', suggest:'إجراء جرد ميداني للعدادات واتخاذ إجراءات قانونية', severity:'medium' });
  }

  // Rule: Large meter error
  if (i.deviation>25 && i.dist_loss<=i.loss_threshold) {
    results.push({ label:LANG==='ar'?'خطأ كبير في القراءة':'Erreur compteur', state:'خطأ كبير في قراءة العدادات', diag:'انحراف غير منطقي في القياس', cause:'خلل في العداد أو خطأ في المعايرة أو القراءة', suggest:'فحص العدادات وإعادة أخذ القياسات', severity:'high' });
  }

  // Rule: Inaccurate reading
  if (i.deviation>10 && i.deviation<=25) {
    results.push({ label:LANG==='ar'?'قراءة غير دقيقة':'Lecture imprécise', state:'قراءة غير دقيقة', diag:'اختلاف متوسط بين الاستهلاك الفعلي والمتوقع', cause:'خطأ بسيط في قراءة العداد أو تغيير عادي في نمط الاستهلاك', suggest:'إعادة التحقق من القراءة ومراقبة الاستهلاك', severity:'medium' });
  }

  if (results.length === 0) {
    results.push({ label:LANG==='ar'?'بيانات غير كاملة':'Données incomplètes', state:'بيانات غير كافية للتحليل', diag:'لم يتم إدخال جميع البيانات اللازمة', cause:'—', suggest:'أدخل جميع بيانات الحي في اللافتة الأولى', severity:'low' });
  }
  return { indicators: i, results };
}

function severityColor(s) {
  return s==='critical'?'#dc2626':s==='high'?'#ea580c':s==='medium'?'#d97706':'#059669';
}
function severityBg(s) {
  return s==='critical'?'#fee2e2':s==='high'?'#ffedd5':s==='medium'?'#fef3c7':'#d1fae5';
}
function severityLabel(s) {
  const m = { critical: {ar:'حرج',fr:'Critique',en:'Critical'}, high:{ar:'عالي',fr:'Élevé',en:'High'}, medium:{ar:'متوسط',fr:'Moyen',en:'Medium'}, low:{ar:'منخفض',fr:'Faible',en:'Low'} };
  const o = m[s]||m.low;
  return LANG==='ar'?o.ar:LANG==='fr'?o.fr:o.en;
}

async function vAnalystSmart(c) {
  const res = await api('get_analyst_data');
  const allData = res.data || [];
  const wqRes = await api('get_water_quality_reports');
  const wqReports = wqRes.data || [];
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;

  const hoods = [...new Set(allData.map(d=>d.neighborhood))];
  const latestByHood = {};
  allData.forEach(d => { if(!latestByHood[d.neighborhood]) latestByHood[d.neighborhood]=d; });

  c.innerHTML = `
    <div class="content-card">
      <div class="card-header">
        <h3 class="card-title"><i class="ri-flask-line" style="color:var(--primary)"></i> ${lb('التحليل الذكي','Analyse intelligente','Smart Analysis')}</h3>
      </div>
      <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;margin-bottom:20px">
        <div class="form-group" style="flex:1;min-width:200px;margin:0">
          <label class="form-label">${lb('اختر الحي للتحليل','Sélectionner le quartier','Select neighborhood')}</label>
          <select class="form-control" id="smart-hood" onchange="runAnalysisForHood()">
            <option value="">${lb('-- اختر --','-- Choisir --','-- Select --')}</option>
            ${hoods.map(h=>`<option value="${h}">${h}</option>`).join('')}
          </select>
        </div>
        <button class="btn btn-primary" onclick="runAnalysisForHood()"><i class="ri-flask-line"></i> ${lb('إجراء التحليل','Analyser','Run Analysis')}</button>
      </div>
      <div id="smart-indicators" style="display:none">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px;margin-bottom:20px" id="indicators-grid"></div>
        <h4 style="margin-bottom:12px;color:var(--text-muted);font-size:13px;text-transform:uppercase;letter-spacing:.5px">${lb('نتائج التشخيص','Résultats de diagnostic','Diagnosis Results')}</h4>
        <div id="diagnosis-cards"></div>
      </div>
      ${allData.length===0?`<div style="text-align:center;padding:30px;color:var(--text-muted)"><i class="ri-information-line" style="font-size:40px;display:block;margin-bottom:8px"></i>${lb('لا توجد بيانات. أدخل بيانات الحي أولاً في اللافتة الأولى','Aucune donnée. Saisir d\'abord dans l\'onglet 1','No data. Enter neighborhood data in tab 1 first.')}</div>`:''}
    </div>
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-drop-line" style="color:#0EA5E9"></i> ${lb('بلاغات المياه الصالحة للشرب','Signalements qualité eau','Drinking Water Reports')}</h3></div>
      ${wqReports.map(r => `
        <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid var(--border-color)">
          <div style="width:38px;height:38px;border-radius:50%;background:${r.status==='done'?'#d1fae5':r.status==='progress'?'#fff7ed':'#fee2e2'};color:${r.status==='done'?'#059669':r.status==='progress'?'#ea580c':'#dc2626'};display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="ri-drop-line"></i></div>
          <div style="flex:1">
            <div style="font-weight:700;font-size:14px">${r.problem_type}</div>
            <div style="font-size:12px;color:var(--text-muted);margin:2px 0">${r.neighborhood} — ${r.user_name||'—'}</div>
            <div style="font-size:12px;color:var(--text-muted)">${r.description?.substring(0,100)||''}…</div>
            <div style="font-size:11px;color:var(--text-light);margin-top:4px">${fmtDate(r.created_at)}</div>
          </div>
          ${statusBadge(r.status)}
        </div>`).join('') || `<p style="text-align:center;color:var(--text-muted);padding:20px">${lb('لا توجد بلاغات مياه صالحة للشرب','Aucun signalement','No water quality reports')}</p>`}
    </div>`;
}

function runAnalysisForHood() {
  const hood = document.getElementById('smart-hood')?.value;
  if (!hood) return;
  const res2 = api('get_analyst_data');
  api('get_analyst_data').then(res => {
    const allData = res.data || [];
    const d = allData.find(x=>x.neighborhood===hood);
    if (!d) { showToast(LANG==='ar'?'لا توجد بيانات لهذا الحي':'Pas de données pour ce quartier','error'); return; }
    const { indicators:i, results } = runSmartAnalysis(d);
    const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;
    const fmt = v => v!=null&&v!==undefined ? (Math.round(v*100)/100).toString() : '—';

    // Render indicator cards
    const indCards = [
      { icon:'ri-calculator-line', label:lb('الاستهلاك الفعلي','Conso. réelle','Actual Consump.'), val:fmt(i.actual_consumption)+'m³', color:'#0EA5E9' },
      { icon:'ri-test-tube-line', label:lb('الاستهلاك المتوقع','Conso. prévue','Expected Consump.'), val:fmt(i.expected_consumption)+'m³', color:'#8B5CF6' },
      { icon:'ri-percent-line', label:lb('نسبة الانحراف','Taux d\'écart','Deviation'), val:fmt(i.deviation)+'%', color: i.deviation>25?'#dc2626':i.deviation>10?'#d97706':'#059669' },
      { icon:'ri-drop-line', label:lb('فاقد التوزيع','Pertes réseau','Network Loss'), val:fmt(i.dist_loss)+'%', color: i.dist_loss>i.loss_threshold?'#dc2626':'#059669' },
      { icon:'ri-donut-chart-line', label:lb('التغطية','Couverture','Coverage'), val:fmt(i.coverage), color: i.coverage>=0.95&&i.coverage<=1.05?'#059669':i.coverage<0.95?'#dc2626':'#d97706' },
      { icon:'ri-recycle-line', label:lb('مؤشر الهدر','Indice gaspillage','Waste Index'), val:fmt(i.waste_idx)+'%', color: i.waste_idx<15?'#059669':i.waste_idx<30?'#d97706':'#dc2626' },
      { icon:'ri-signal-wifi-line', label:lb('الضغط','Pression','Pressure'), val:i.pres+'bar', color: i.pres>=2&&i.pres<=5?'#059669':'#dc2626' },
      { icon:'ri-water-flash-line', label:lb('التدفق','Débit','Flow Rate'), val:i.flow+'m³/j', color: i.flow>0?'#059669':'#dc2626' },
      { icon:'ri-links-line', label:lb('الاتصال','Connexion','Connection'), val:i.conn?lb('نعم','Oui','Yes'):lb('لا','Non','No'), color: i.conn?'#059669':'#dc2626' },
    ];

    document.getElementById('indicators-grid').innerHTML = indCards.map(c => `
      <div style="background:var(--bg-surface);border:1px solid var(--border-color);border-radius:12px;padding:14px;text-align:center">
        <i class="${c.icon}" style="font-size:22px;color:${c.color};margin-bottom:6px;display:block"></i>
        <div style="font-size:18px;font-weight:800;color:${c.color}">${c.val}</div>
        <div style="font-size:11px;color:var(--text-muted);margin-top:2px">${c.label}</div>
      </div>`).join('');

    document.getElementById('diagnosis-cards').innerHTML = results.map(r => `
      <div style="border:2px solid ${severityColor(r.severity)};border-radius:14px;padding:16px;margin-bottom:12px;background:${severityBg(r.severity)}">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px">
          <div style="font-weight:800;font-size:15px;color:${severityColor(r.severity)}">${r.state}</div>
          <span style="background:${severityColor(r.severity)};color:#fff;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:700">${severityLabel(r.severity)}</span>
        </div>
        <div style="display:grid;grid-template-columns:auto 1fr;gap:4px 12px;font-size:13px">
          <span style="color:var(--text-muted);font-weight:600">${lb('التشخيص','Diagnostic','Diagnosis')}:</span><span>${r.diag}</span>
          <span style="color:var(--text-muted);font-weight:600">${lb('السبب','Cause','Cause')}:</span><span>${r.cause}</span>
          <span style="color:var(--text-muted);font-weight:600">${lb('الاقتراح','Suggestion','Suggestion')}:</span><span>${r.suggest}</span>
        </div>
      </div>`).join('');

    document.getElementById('smart-indicators').style.display = 'block';
  });
}

// ============================================================
// ANALYST SUSTAINABILITY VIEW
// ============================================================
async function vAnalystSustain(c) {
  const srRes = await api('get_sustainability');
  const srData = srRes.data || [];
  const adRes = await api('get_analyst_data');
  const adData = adRes.data || [];
  const hoods = [...new Set(adData.map(d=>d.neighborhood))];
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;

  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-leaf-line" style="color:#059669"></i> ${lb('تقييم الاستدامة','Évaluation durabilité','Sustainability Assessment')}</h3></div>
      <div style="display:flex;gap:10px;align-items:flex-end;flex-wrap:wrap;margin-bottom:20px">
        <div class="form-group" style="flex:1;min-width:200px;margin:0">
          <label class="form-label">${lb('اختر الحي','Choisir quartier','Select neighborhood')}</label>
          <select class="form-control" id="sust-hood">
            <option value="">${lb('-- اختر --','-- Choisir --','-- Select --')}</option>
            ${hoods.map(h=>`<option value="${h}">${h}</option>`).join('')}
          </select>
        </div>
        <button class="btn btn-primary" onclick="calcSustainability()"><i class="ri-calculator-line"></i> ${lb('حساب نسبة الاستدامة','Calculer','Calculate Score')}</button>
        <button class="btn btn-outline" onclick="classifySustainability()"><i class="ri-award-line"></i> ${lb('تصنيف النتيجة','Classifier','Classify')}</button>
      </div>
      <div id="sust-result" style="display:none;margin-bottom:20px"></div>
    </div>
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-bar-chart-2-line"></i> ${lb('جدول الاستدامة','Tableau durabilité','Sustainability Table')}</h3></div>
      <div style="display:flex;gap:10px;margin-bottom:16px;flex-wrap:wrap">
        <span class="badge" style="background:#d1fae5;color:#059669;padding:6px 14px">🟢 ${lb('مستدام','Durable','Sustainable')} ≥ 80%</span>
        <span class="badge" style="background:#fef3c7;color:#d97706;padding:6px 14px">🟡 ${lb('شبه مستدام','Semi-durable','Semi-sustainable')} 50-80%</span>
        <span class="badge" style="background:#fee2e2;color:#dc2626;padding:6px 14px">🔴 ${lb('غير مستدام','Non durable','Unsustainable')} < 50%</span>
      </div>
      <div class="table-wrap" style="overflow-x:auto"><table class="data-table">
        <thead><tr>
          <th>${lb('الحي','Quartier','Neighborhood')}</th>
          <th>${lb('الحالة','État','Status')}</th>
          <th>${lb('الضغط','Press.','Pressure')}</th>
          <th>${lb('مؤشر الهدر','Gaspillage','Waste Index')}</th>
          <th>${lb('الانحراف','Écart','Deviation')}</th>
          <th>${lb('التغطية','Couverture','Coverage')}</th>
          <th>${lb('نسبة الاستدامة','Score','Score')}</th>
          <th>${lb('التصنيف','Classe','Class')}</th>
        </tr></thead>
        <tbody>
          ${srData.length>0 ? srData.map(s => {
            const sc = parseFloat(s.sustainability_score)||0;
            const col = sc>=80?'#059669':sc>=50?'#d97706':'#dc2626';
            const bg  = sc>=80?'#d1fae5':sc>=50?'#fef3c7':'#fee2e2';
            const lbl = s.sustainability_class==='sustainable'?lb('مستدام','Durable','Sustainable'):s.sustainability_class==='semi'?lb('شبه مستدام','Semi','Semi'):lb('غير مستدام','Non durable','Unsustainable');
            return `<tr>
              <td><strong>${s.neighborhood}</strong></td>
              <td><span class="badge ${s.water_quality==='polluted'?'badge-deferred':'badge-done'}">${s.water_quality==='polluted'?lb('ملوثة','Polluée','Polluted'):lb('جيدة','Bonne','Good')}</span></td>
              <td>${s.pressure!=null?s.pressure+'bar':'—'}</td>
              <td>${s.waste_index!=null?Math.round(s.waste_index*10)/10+'%':'—'}</td>
              <td>${s.deviation_rate!=null?Math.round(s.deviation_rate*10)/10+'%':'—'}</td>
              <td>${s.coverage!=null?Math.round(s.coverage*100)/100:'—'}</td>
              <td>
                <div style="display:flex;align-items:center;gap:6px">
                  <div class="progress-bar" style="flex:1"><div class="progress-fill" style="width:${sc}%;background:${col}"></div></div>
                  <span style="font-weight:800;font-size:13px;color:${col}">${sc}%</span>
                </div>
              </td>
              <td><span class="badge" style="background:${bg};color:${col}">${lbl}</span></td>
            </tr>`;
          }).join('') : `<tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:20px">${lb('لا توجد نتائج استدامة بعد. احسب الاستدامة لكل حي.','Aucun résultat. Calculer la durabilité par quartier.','No results yet. Calculate sustainability per neighborhood.')}</td></tr>`}
        </tbody>
      </table></div>
    </div>`;
}

function calcSustainabilityScore(d) {
  const i = calcIndicators(d);
  let met = 0;
  const total = 6;
  if (i.pres>=2 && i.pres<=5) met++;
  if (i.conn) met++;
  if (i.flow>0) met++;
  if (i.coverage>=0.95 && i.coverage<=1.05) met++;
  if (i.waste_idx<15) met++;
  if (i.deviation<=10) met++;
  // Water quality override
  if (d.water_quality==='polluted') return { score: 0, class:'unsustainable', conditions_met:0, total, indicators:i };
  const score = Math.round((met/total)*100);
  const cls = score>=80?'sustainable':score>=50?'semi':'unsustainable';
  return { score, class:cls, conditions_met:met, total, indicators:i };
}

async function calcSustainability() {
  const hood = document.getElementById('sust-hood')?.value;
  if (!hood) { showToast(LANG==='ar'?'اختر الحي أولاً':'Choisir un quartier d\'abord','error'); return; }
  const res = await api('get_analyst_data');
  const d = (res.data||[]).find(x=>x.neighborhood===hood);
  if (!d) { showToast(LANG==='ar'?'لا توجد بيانات لهذا الحي':'Pas de données','error'); return; }
  const { score, conditions_met, total, indicators:i } = calcSustainabilityScore(d);
  const col = score>=80?'#059669':score>=50?'#d97706':'#dc2626';
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;
  document.getElementById('sust-result').style.display = 'block';
  document.getElementById('sust-result').innerHTML = `
    <div style="border:2px solid ${col};border-radius:14px;padding:20px;background:${score>=80?'#d1fae5':score>=50?'#fef3c7':'#fee2e2'}">
      <div style="font-size:18px;font-weight:800;color:${col};margin-bottom:6px">${hood}</div>
      <div style="font-size:36px;font-weight:900;color:${col}">${score}%</div>
      <div style="font-size:14px;color:var(--text-muted);margin-top:6px">${lb('الشروط المحققة','Conditions remplies','Conditions met')}: ${conditions_met}/${total}</div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-top:12px;font-size:12px">
        ${[
          [lb('الضغط 2-5 bar','Pression 2-5 bar','Pressure 2-5 bar'), i.pres>=2&&i.pres<=5],
          [lb('متصل بالشبكة','Connecté','Connected'), i.conn],
          [lb('التدفق > 0','Débit > 0','Flow > 0'), i.flow>0],
          [lb('التغطية 0.95-1.05','Couverture 0.95-1.05','Coverage 0.95-1.05'), i.coverage>=0.95&&i.coverage<=1.05],
          [lb('مؤشر الهدر < 15%','Gaspillage < 15%','Waste < 15%'), i.waste_idx<15],
          [lb('الانحراف ≤ 10%','Écart ≤ 10%','Deviation ≤ 10%'), i.deviation<=10],
        ].map(([name,ok]) => `<div style="display:flex;gap:6px;align-items:center"><span style="color:${ok?'#059669':'#dc2626'};font-size:16px">${ok?'✓':'✗'}</span><span>${name}</span></div>`).join('')}
      </div>
    </div>`;
}

async function classifySustainability() {
  const hood = document.getElementById('sust-hood')?.value;
  if (!hood) { showToast(LANG==='ar'?'اختر الحي أولاً':'Choisir un quartier','error'); return; }
  const res = await api('get_analyst_data');
  const d = (res.data||[]).find(x=>x.neighborhood===hood);
  if (!d) { showToast(LANG==='ar'?'لا توجد بيانات':'Pas de données','error'); return; }
  const { score, class: cls, indicators:i } = calcSustainabilityScore(d);
  // Save to DB
  const saveRes = await api('save_sustainability', {
    neighborhood: hood,
    hood_type: d.hood_type||'new',
    score, class: cls,
    waste_index: i.waste_idx,
    coverage: i.coverage,
    pressure: i.pres,
    flow_rate: i.flow,
    deviation_rate: i.deviation,
    is_connected: i.conn?1:0,
    water_quality: d.water_quality||'good',
    analysis_data: JSON.stringify(i),
  });
  if (!saveRes.ok) { showToast(t('toast_error'),'error'); return; }
  showToast(t('toast_saved'));
  loadView('analyst-sustain');
}

// ============================================================
// ANALYST FORECAST VIEW
// ============================================================
function vAnalystForecast(c) {
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;
  const currentYear = new Date().getFullYear();
  c.innerHTML = `
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-time-line" style="color:var(--primary)"></i> ${lb('التوقع المستقبلي للسكان والمياه','Prévision future','Future Forecast')}</h3></div>
      <div style="background:#EFF6FF;border-radius:10px;padding:14px;margin-bottom:16px;font-size:13px;color:#1e40af">
        <strong>P = P₀ × (1 + R)ⁿ</strong><br>
        <span style="color:var(--text-muted)">${lb('عدد السكان المستقبلي = السكان الحاليين × (1 + معدل النمو) ^ عدد السنوات','Population future = P₀ × (1 + R)^n','Future population = P₀ × (1 + R)^n')}</span>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
        <div class="form-group">
          <label class="form-label">P₀ — ${lb('عدد السكان الحاليين','Population actuelle','Current Population')}</label>
          <input type="number" class="form-control" id="fc-p0" placeholder="10000">
        </div>
        <div class="form-group">
          <label class="form-label">R — ${lb('معدل النمو السكاني (%)','Taux de croissance (%)','Growth Rate (%)')}</label>
          <input type="number" step="0.01" class="form-control" id="fc-r" placeholder="1.4" value="1.4">
          <small style="color:var(--text-muted);font-size:11px">${lb('آخر تقدير: 1.4% لسنة 2023','Dernière estimation: 1.4% (2023)','Last estimate: 1.4% (2023)')}</small>
        </div>
        <div class="form-group">
          <label class="form-label">${lb('السنة الحالية','Année actuelle','Current Year')}</label>
          <input type="number" class="form-control" id="fc-y1" value="${currentYear}">
        </div>
        <div class="form-group">
          <label class="form-label">${lb('السنة المراد التوقع لها','Année cible','Target Year')}</label>
          <input type="number" class="form-control" id="fc-y2" value="${currentYear+20}">
        </div>
        <div class="form-group">
          <label class="form-label">k — ${lb('معامل الذروة (1.2-1.5)','Coefficient de pointe k','Peak Factor k')}</label>
          <input type="number" step="0.01" min="1.2" max="1.5" class="form-control" id="fc-k" placeholder="1.35" value="1.35">
        </div>
        <div class="form-group">
          <label class="form-label">${lb('سعة الأنبوب الحالية (م³/يوم)','Capacité conduite actuelle (m³/j)','Current Pipe Capacity (m³/day)')}</label>
          <input type="number" step="0.1" class="form-control" id="fc-pipe" placeholder="0">
        </div>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px">
        <button class="btn btn-primary" onclick="calcFuturePop()"><i class="ri-group-line"></i> ${lb('حساب عدد السكان المستقبلي','Calculer population','Calculate Population')}</button>
        <button class="btn btn-outline" onclick="calcWaterDemand()"><i class="ri-drop-line"></i> ${lb('حساب الطلب على المياه','Calculer demande eau','Calculate Water Demand')}</button>
      </div>
      <div id="fc-pop-result" style="display:none;margin-bottom:12px"></div>
      <div id="fc-water-result" style="display:none;margin-bottom:20px"></div>
    </div>
    <div class="content-card">
      <div class="card-header"><h3 class="card-title"><i class="ri-line-chart-line"></i> ${lb('منحنى النمو السكاني','Courbe de croissance','Population Growth Curve')}</h3></div>
      <div class="chart-wrap" style="height:300px"><canvas id="fc-chart"></canvas></div>
    </div>`;
}

function calcFuturePop() {
  const p0  = parseFloat(document.getElementById('fc-p0')?.value)||0;
  const r   = parseFloat(document.getElementById('fc-r')?.value)/100||0.014;
  const y1  = parseInt(document.getElementById('fc-y1')?.value)||new Date().getFullYear();
  const y2  = parseInt(document.getElementById('fc-y2')?.value)||(y1+20);
  if (!p0) { showToast(LANG==='ar'?'أدخل عدد السكان الحاليين':'Entrer la population actuelle','error'); return; }
  const n = y2 - y1;
  if (n <= 0) { showToast(LANG==='ar'?'السنة المراد التوقع لها يجب أن تكون أكبر من السنة الحالية':'Année cible doit être supérieure','error'); return; }
  const p = Math.round(p0 * Math.pow(1+r, n));
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;
  document.getElementById('fc-pop-result').style.display = 'block';
  document.getElementById('fc-pop-result').innerHTML = `
    <div style="background:#EFF6FF;border:2px solid #0EA5E9;border-radius:12px;padding:16px">
      <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">${lb('عدد السكان المتوقع لسنة','Population prévue en','Projected population for')} ${y2}:</div>
      <div style="font-size:28px;font-weight:900;color:#0EA5E9">${p.toLocaleString()} ${lb('نسمة','habitants','people')}</div>
      <div style="font-size:12px;color:var(--text-muted);margin-top:6px">P₀=${p0.toLocaleString()} | R=${(r*100).toFixed(2)}% | n=${n} ${lb('سنة','ans','years')}</div>
    </div>`;
  // Draw chart
  renderForecastChart(p0, r, y1, y2);
}

function calcWaterDemand() {
  const p0  = parseFloat(document.getElementById('fc-p0')?.value)||0;
  const r   = parseFloat(document.getElementById('fc-r')?.value)/100||0.014;
  const y1  = parseInt(document.getElementById('fc-y1')?.value)||new Date().getFullYear();
  const y2  = parseInt(document.getElementById('fc-y2')?.value)||(y1+20);
  const k   = parseFloat(document.getElementById('fc-k')?.value)||1.35;
  const pipeCapacity = parseFloat(document.getElementById('fc-pipe')?.value)||0;
  if (!p0) { showToast(LANG==='ar'?'أدخل عدد السكان الحاليين':'Entrer la population actuelle','error'); return; }
  const n = y2 - y1;
  const p = Math.round(p0 * Math.pow(1+(r),n));
  // Q = P × 0.16 × k  (m³/person/day)
  const Q = Math.round(p * 0.16 * k * 100) / 100;
  const lb = (ar,fr,en) => LANG==='ar'?ar:LANG==='fr'?fr:en;
  const pipeOK = pipeCapacity > 0 ? Q <= pipeCapacity : null;
  document.getElementById('fc-water-result').style.display = 'block';
  const pipeBlock = pipeCapacity > 0
    ? '<div style="margin-top:12px;padding:10px;border-radius:8px;background:' + (pipeOK ? '#d1fae5' : '#fee2e2') + ';color:' + (pipeOK ? '#059669' : '#dc2626') + ';font-size:13px;font-weight:600">'
      + (pipeOK
          ? lb('✓ الأنبوب الحالي (' + pipeCapacity + ' م³/يوم) يستوعب الكمية المستقبلية', '✓ La conduite (' + pipeCapacity + ' m³/j) est suffisante', '✓ Current pipe (' + pipeCapacity + ' m³/day) is sufficient')
          : lb('✗ الأنبوب لا يستوعب الكمية المستقبلية (' + Q + ' م³/يوم) — يجب التوسيع', '✗ Conduite insuffisante (' + pipeCapacity + ' < ' + Q + ' m³/j) — agrandissement requis', '✗ Pipe (' + pipeCapacity + ' m³/day) insufficient (' + Q + ' m³/day needed) — expand'))
      + '</div>'
    : '';
  document.getElementById('fc-water-result').innerHTML = `
    <div style="background:#F0FDF4;border:2px solid #10B981;border-radius:12px;padding:16px">
      <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">${lb('الطلب على المياه لسنة','Demande en eau pour','Water demand for')} ${y2}:</div>
      <div style="font-size:28px;font-weight:900;color:#10B981">${Q.toLocaleString()} m³/j</div>
      <div style="font-size:12px;color:var(--text-muted);margin-top:6px">Q = ${p.toLocaleString()} × 0.16 × ${k} = ${Q} m³/j</div>
      ${pipeBlock}
      <div style="margin-top:10px;font-size:12px;color:var(--text-muted)">${lb('هذه الكمية يجب توفيرها للمستقبل المحدد','Cette quantité doit être disponible dans le futur','This quantity must be available for the target year')}</div>
    </div>`;
}

function renderForecastChart(p0, r, y1, y2) {
  const ctx = document.getElementById('fc-chart');
  if (!ctx) return;
  if (chartInstances.fc) chartInstances.fc.destroy();
  const labels = [], data = [];
  for (let y = y1; y <= y2; y++) {
    labels.push(y.toString());
    data.push(Math.round(p0 * Math.pow(1+r, y-y1)));
  }
  chartInstances.fc = new Chart(ctx, {
    type:'line',
    data:{ labels, datasets:[{
      label: LANG==='ar'?'عدد السكان':LANG==='fr'?'Population':'Population',
      data, borderColor:'#0EA5E9', backgroundColor:'rgba(14,165,233,.1)',
      fill:true, tension:.4, pointRadius: labels.length>20?0:4,
    }]},
    options:{ plugins:{ legend:{ position:'top' } }, scales:{ y:{ beginAtZero:false, ticks:{ precision:0 } } } }
  });
}

// ============================================================
// CONTACT FORM
// ============================================================
async function sendContact() {
  const name    = document.getElementById('cf-name')?.value?.trim();
  const email   = document.getElementById('cf-email')?.value?.trim();
  const message = document.getElementById('cf-msg')?.value?.trim();
  if (!name || !email || !message) { showToast(t('toast_fill_all'), 'error'); return; }
  const res = await api('send_contact', { name, email, message });
  if (!res.ok) { showToast(t('toast_error'), 'error'); return; }
  showToast(t('toast_msg_sent'));
  document.getElementById('cf-name').value = '';
  document.getElementById('cf-email').value = '';
  document.getElementById('cf-msg').value = '';
}

// ============================================================
// INIT
// ============================================================
document.addEventListener('DOMContentLoaded', () => {
  // Spinner animation
  const style = document.createElement('style');
  style.textContent = '@keyframes spin{from{transform:rotate(0deg)}to{transform:rotate(360deg)}}';
  document.head.appendChild(style);

  // If user is already logged in (session from PHP)
  <?php if ($user): ?>
  finishLogin(<?= json_encode(array_diff_key($user, ['password_hash'=>'']), JSON_UNESCAPED_UNICODE) ?>);
  <?php endif; ?>
});

// Close modals when clicking overlay
document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', e => {
    if (e.target === overlay) overlay.classList.remove('active');
  });
});
</script>
</body>
</html>
