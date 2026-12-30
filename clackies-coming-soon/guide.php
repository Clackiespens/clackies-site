<?php
/* One guide page. $slug and $guide come from clackies-coming-soon.php. */
if ( ! defined( 'ABSPATH' ) ) exit;
$moods   = clackies_moods();
$a       = plugins_url( 'assets/', __FILE__ );
$home    = home_url( '/' );
$url     = home_url( "/$slug/" );
$contact = get_option( 'clackies_contact', '' );
$privacy = get_privacy_policy_url();
$img     = function ( $f ) use ( $a ) { return esc_url( $a . $f . '?v=' . CLACKIES_VERSION ); };
$keys    = function ( $ids ) use ( $img, $moods ) {
	echo '<div class="trio"><ul class="keys">';
	foreach ( $ids as $id ) echo '<li><button type="button" data-key aria-label="' . esc_attr( 'Click the ' . $moods[ $id ][0] . ' keychain' ) . '"><img src="' . $img( "key-body-$id.webp" ) . '" alt="" width="420" height="740"><img class="h" src="' . $img( "key-head-$id.webp" ) . '" alt="" width="420" height="740"></button></li>';
	echo '</ul></div>';
};
ob_start();
include __DIR__ . "/guides/$slug.php"; // Sets $hero and prints the words.
$body = ob_get_clean();
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html( $guide['title'] ); ?></title>
<meta name="description" content="<?php echo esc_attr( $guide['desc'] ); ?>">
<?php if ( ! get_option( 'blog_public' ) ) echo '<meta name="robots" content="noindex">' . "\n"; ?>
<link rel="canonical" href="<?php echo esc_url( $url ); ?>">
<meta property="og:type" content="article">
<meta property="og:site_name" content="Clackies">
<meta property="og:title" content="<?php echo esc_attr( $guide['h1'] ); ?>">
<meta property="og:description" content="<?php echo esc_attr( $guide['desc'] ); ?>">
<meta property="og:url" content="<?php echo esc_url( $url ); ?>">
<meta property="og:image" content="<?php echo $img( 'share.jpg' ); ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#35203f">
<link rel="icon" href="<?php echo esc_url( get_site_icon_url( 64 ) ); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url( get_site_icon_url( 180 ) ); ?>">
<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $guide['h1'], 'description' => $guide['desc'], 'datePublished' => $guide['date'], 'dateModified' => $guide['date'], 'mainEntityOfPage' => $url, 'image' => $a . 'share.jpg', 'author' => array( '@type' => 'Organization', 'name' => 'Clackies', 'url' => $home ), 'publisher' => array( '@type' => 'Organization', 'name' => 'Clackies', 'url' => $home ) ), JSON_HEX_TAG ); ?></script>
<?php include __DIR__ . '/style.php'; ?>
</head>
<body>
<script>document.documentElement.className='js'</script>
<p class="strip"><?php echo CLACKIES_SIGNUP ? 'Coming soon. The email list hears first.' : 'Coming soon. We’re making them now.'; ?></p>
<header id="bar"><div class="bar">
<a class="logo" href="<?php echo esc_url( $home ); ?>"><img src="<?php echo $img( 'icon-512.png' ); ?>" alt="" width="512" height="512">clackies</a>
<nav id="nav" aria-label="Main"><?php foreach ( array( 'pen' => 'The pen', 'moods' => 'Moods', 'pocket' => 'Keychains', 'sets' => 'Sets', 'vote' => 'Vote', 'questions' => 'Questions' ) as $h => $t ) echo '<a href="' . esc_url( $home . '#' . $h ) . '">' . $t . '</a>'; ?></nav>
<?php if ( CLACKIES_SIGNUP ) : ?><a class="btn cta" href="#email-guide" data-join>Join the list</a><?php else : ?><a class="btn cta" href="<?php echo esc_url( $home . '#sets' ); ?>">Pick a set</a><?php endif; ?>
<button type="button" class="menu" id="menu" aria-controls="nav" aria-expanded="false" aria-label="Menu"><svg width="26" height="26" viewBox="0 0 26 26" fill="none" stroke="#35203f" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M3 7h20M3 13h20M3 19h20"/></svg></button>
</div></header>
<main>
<div class="guide-hero" style="background:<?php echo $guide['bg']; ?>"><div class="in"><div class="txt"><h1><?php echo esc_html( $guide['h1'] ); ?></h1><p class="lead" style="margin-top:14px"><?php echo esc_html( $guide['lead'] ); ?></p></div><?php if ( $hero ) { echo '<div class="pic">'; $hero(); echo '</div>'; } ?></div></div>
<article class="prose"><?php echo $body; ?></article>
<?php if ( 'privacy' !== $slug ) : ?><section class="yellow"><div class="in cols">
<div style="flex:1 1 320px;min-width:0"><h2>Which one are you today?</h2><p class="lead" style="margin-top:16px">Five moods that click, on a keychain or a pen. We’re still making them. <?php if ( ! CLACKIES_SIGNUP ) echo 'Tell us which one to make first.'; ?></p></div>
<div style="flex:1 1 420px;min-width:0"><?php if ( ! CLACKIES_SIGNUP ) : ?><a class="btn cta" href="<?php echo esc_url( $home . '#sets' ); ?>">Pick your favorite</a><?php else : ?><form class="signup" data-signup novalidate>
<label for="email-guide">Get one email when they’re ready, and a few about new moods.</label>
<div class="row"><input id="email-guide" name="email" type="email" required autocomplete="email" placeholder="you@work.com" aria-describedby="g-msg g-fine"><button class="btn" type="submit">Tell me first</button></div>
<div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
<p class="msg" id="g-msg" role="status"></p>
<p class="fine" id="g-fine">Unsubscribe any time.<?php if ( $contact ) echo ' ' . esc_html( $contact ); ?><?php if ( $privacy ) echo ' <a href="' . esc_url( $privacy ) . '">Privacy policy</a>'; ?></p>
</form><?php endif; ?></div>
</div></section>
<?php endif; ?>
</main>
<footer class="dark"><div class="in"><a class="logo" style="color:#fff" href="<?php echo esc_url( $home ); ?>">clackies</a><p>Pictures show the design. Finished products may look a little different.<?php if ( $contact ) echo '<br>' . esc_html( $contact ); ?></p><?php echo clackies_guide_links( $slug ); ?></div></footer>
<?php include __DIR__ . '/foot.php'; ?>
<script>
(function(){
var API=<?php echo wp_json_encode( rest_url( 'clackies/v1/signup' ), JSON_HEX_TAG ); ?>;
var id=function(i){return document.getElementById(i)},bar=id('bar'),mb=id('menu'),ac;
function menu(o){bar.classList.toggle('open',o);mb.setAttribute('aria-expanded',o)}
mb.onclick=function(){menu(!bar.classList.contains('open'))};
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&bar.classList.contains('open')){menu(false);mb.focus()}});
var jo=document.querySelector('[data-join]');if(jo)jo.addEventListener('click',function(e){e.preventDefault();menu(false);var i=id('email-guide');i.scrollIntoView({block:'center'});i.focus({preventScroll:true})});
function tick(hz){try{ac=ac||new (window.AudioContext||window.webkitAudioContext)();if(ac.state==='suspended')ac.resume();var t=ac.currentTime,o=ac.createOscillator(),g=ac.createGain();o.type='square';o.frequency.setValueAtTime(hz,t);o.frequency.exponentialRampToValueAtTime(hz/6,t+.03);g.gain.setValueAtTime(.12,t);g.gain.exponentialRampToValueAtTime(.0001,t+.05);o.connect(g);g.connect(ac.destination);o.start(t);o.stop(t+.06)}catch(e){}}
Array.prototype.forEach.call(document.querySelectorAll('[data-key]'),function(k){
function off(){if(k.classList.contains('down')){k.classList.remove('down');tick(1100)}}
k.addEventListener('pointerdown',function(){k.classList.add('down');tick(1700)});
['pointerup','pointerleave','pointercancel'].forEach(function(e){k.addEventListener(e,off)});
k.addEventListener('click',function(e){if(e.detail===0)tick(1700)});
});
var f=document.querySelector('[data-signup]');if(f)f.addEventListener('submit',function(e){
e.preventDefault();var i=f.elements.email,m=id('g-msg'),b=f.querySelector('button');
i.value=i.value.trim();m.textContent='';
if(!i.value||!i.checkValidity()){m.textContent='Add a full email, like you@work.com.';i.focus();return}
b.disabled=true;b.textContent='Saving';
fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email:i.value,website:f.elements.website.value})})
.then(function(r){return r.json().then(function(d){if(!r.ok)throw d})})
.then(function(){m.textContent='You’re on the list. Back to pretending to work.';i.value=''})
.catch(function(d){m.textContent=d&&d.code&&d.message&&/^(slow_down|bad_email|not_saved)$/.test(d.code)?d.message:'That didn’t save. Check your connection and try again.'})
.then(function(){b.disabled=false;b.textContent='Tell me first'});
});
})();
</script>
</body>
</html>
