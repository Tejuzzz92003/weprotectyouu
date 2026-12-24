<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>$secure]);
    session_start();
}
define('ROOT', dirname(__DIR__));
define('DATA_FILE', ROOT . '/data/database.json');
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function db_read(): array {
    if (!is_file(DATA_FILE)) return [];
    $fp=fopen(DATA_FILE,'rb'); if(!$fp) return [];
    flock($fp, LOCK_SH); $raw=stream_get_contents($fp); flock($fp,LOCK_UN); fclose($fp);
    $data=json_decode($raw ?: '{}',true); return is_array($data)?$data:[];
}
function db_write(array $data): bool {
    $fp=fopen(DATA_FILE,'c+'); if(!$fp) return false;
    if(!flock($fp,LOCK_EX)){fclose($fp);return false;}
    ftruncate($fp,0); rewind($fp);
    $ok=fwrite($fp,json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE))!==false;
    fflush($fp); flock($fp,LOCK_UN); fclose($fp); return $ok;
}
function setting(string $key,string $default=''): string { $d=db_read(); return (string)($d['settings'][$key]??$default); }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Session expired. Please go back and try again.');} }
function base_url(): string {
    $https=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off');
    $host=$_SERVER['HTTP_HOST']??'localhost';
    $path=rtrim(str_replace('\\','/',dirname($_SERVER['SCRIPT_NAME']??'/')),'/');
    if(str_ends_with($path,'/admin')) $path=substr($path,0,-6);
    return ($https?'https':'http').'://'.$host.($path?($path[0]==='/'?$path:'/'.$path):'');
}
function wa_url(string $message='Hello Protect It Solutions, I would like to enquire about your services.'): string { return 'https://wa.me/'.preg_replace('/\D/','',setting('whatsapp','919028803309')).'?text='.rawurlencode($message); }
function active_services(?string $category=null): array { $d=db_read(); return array_values(array_filter($d['services']??[],fn($s)=>!empty($s['active'])&&(!$category||($s['category']??'')===$category))); }
function service_by_slug(string $slug): ?array { foreach(db_read()['services']??[] as $s) if(($s['slug']??'')===$slug&&!empty($s['active'])) return $s; return null; }
function page_head(string $title,string $description,string $path=''): void {
 $url=base_url().$path; $name=setting('business_name','Protect It Solutions');
 echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
 echo '<base href="'.h(base_url()).'/"><title>'.h($title).'</title><meta name="description" content="'.h($description).'"><link rel="canonical" href="'.h($url).'">';
 echo '<meta property="og:type" content="website"><meta property="og:site_name" content="'.h($name).'"><meta property="og:title" content="'.h($title).'"><meta property="og:description" content="'.h($description).'"><meta property="og:url" content="'.h($url).'"><meta name="twitter:card" content="summary_large_image">';
 echo '<meta name="theme-color" content="#071a33"><link rel="icon" href="assets/images/logo.webp"><link rel="stylesheet" href="assets/css/style.css"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">';
 echo '</head><body>';
}
function header_nav(): void { ?>
<div class="topline"><div class="wrap topline-in"><span><i class="fa-solid fa-location-dot"></i> Badlapur, Maharashtra</span><div><a href="tel:+919028803309"><i class="fa-solid fa-phone"></i> +91 9028803309</a><a href="mailto:<?=h(setting('email','enterpratik@gmail.com'))?>"><i class="fa-regular fa-envelope"></i> <?=h(setting('email','enterpratik@gmail.com'))?></a></div></div></div>
<header class="site-header"><div class="wrap nav-in"><a class="brand" href="index.php"><img src="assets/images/logo.webp" alt="Protect It Solutions logo"><span>PROTECT IT <b>SOLUTIONS</b><small>TECHNOLOGY • REPAIR • DIGITAL</small></span></a><button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation"><i class="fa-solid fa-bars"></i></button><nav id="mainNav"><a href="index.php">Home</a><a href="about.php">About</a><a href="services.php">Services</a><a href="process.php">Our Process</a><a href="gallery.php">Gallery</a><a href="reviews.php">Reviews</a><a href="contact.php">Contact</a><a class="nav-cta" href="contact.php">Book a Service <i class="fa-solid fa-arrow-right"></i></a></nav></div></header>
<?php }
function footer_nav(): void { ?>
<footer class="footer"><div class="wrap footer-grid"><div><a class="brand footer-brand" href="index.php"><img src="assets/images/logo.webp" alt=""><span>PROTECT IT <b>SOLUTIONS</b><small>TECHNOLOGY • REPAIR • DIGITAL</small></span></a><p>Reliable laptop, computer and digital solutions for homes and businesses in Badlapur.</p><a class="footer-wa" href="<?=h(wa_url())?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chat on WhatsApp</a></div><div><h3>Explore</h3><a href="about.php">About us</a><a href="services.php">Repair & digital services</a><a href="process.php">Our process</a><a href="gallery.php">Gallery</a><a href="reviews.php">Reviews</a><a href="privacy.php">Privacy policy</a></div><div><h3>Contact</h3><p><i class="fa-solid fa-location-dot"></i> <?=h(setting('shop_address'))?></p><a href="tel:+919028803309"><i class="fa-solid fa-phone"></i> <?=h(setting('phone','+91 9028803309'))?></a><a href="mailto:<?=h(setting('email'))?>"><?=h(setting('email'))?></a></div></div><div class="wrap copyright">© <?=date('Y')?> Protect It Solutions. All rights reserved. <span>Built for dependable technology support.</span></div></footer>
<a class="floating-wa" href="<?=h(wa_url())?>" target="_blank" rel="noopener" aria-label="Chat with Protect It Solutions on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a><script src="assets/js/app.js" defer></script></body></html>
<?php }
function json_ld(array $data): void { echo '<script type="application/ld+json">'.json_encode($data,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE).'</script>'; }
