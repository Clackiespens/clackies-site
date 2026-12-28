<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$moods   = clackies_moods();
$a       = plugins_url( 'assets/', __FILE__ );
$home    = home_url( '/' );
$contact = get_option( 'clackies_contact', '' );
$title   = 'Clackies | Clicky fidget pens and keychains with moods';
$desc    = 'Cute fidget pens and clicky keychains with five moods, from Sleepy to Fine (Not Fine). For people who click pens. Coming soon.';
$img     = function ( $f ) use ( $a ) { return esc_url( $a . $f . '?v=' . CLACKIES_VERSION ); };
$privacy = get_privacy_policy_url();
$pen     = function ( $class, $press = false ) use ( $img ) {
	return '<span class="pen ' . $class . '"><img class="top" data-top src="' . $img( 'top-fine.webp' ) . '" alt="" width="639" height="630"><img class="body" data-body src="' . $img( 'pen-fine.webp' ) . '" alt="" width="390" height="1600"></span>';
};
$form    = function ( $id, $label ) use ( $contact, $privacy ) { ?>
<form class="signup" data-signup novalidate>
<label for="<?php echo $id; ?>" data-label><?php echo esc_html( $label ); ?></label>
<div class="row"><input id="<?php echo $id; ?>" name="email" type="email" required autocomplete="email" placeholder="you@work.com" aria-describedby="<?php echo $id; ?>-msg <?php echo $id; ?>-fine"><button class="btn" type="submit">Tell me first</button></div>
<div class="hp" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
<p class="msg" id="<?php echo $id; ?>-msg" role="status"></p>
<p class="fine" id="<?php echo $id; ?>-fine">You’ll get emails from Clackies about the launch and new moods. Unsubscribe any time.<?php if ( $contact ) echo ' ' . esc_html( $contact ); ?><?php if ( $privacy ) echo ' <a href="' . esc_url( $privacy ) . '">Privacy policy</a>'; ?></p>
</form>
<?php };
?><!doctype html>
<html lang="en-CA">
<head>
<meta charset="utf-8">
<meta name="google-site-verification" content="Aunwx7OwEnt6PtQcxabylEdHgGhFlF4qCabyFB_zsF0">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo esc_html( $title ); ?></title>
<meta name="description" content="<?php echo esc_attr( $desc ); ?>">
<?php if ( ! get_option( 'blog_public' ) ) echo '<meta name="robots" content="noindex">' . "\n"; ?>
<link rel="canonical" href="<?php echo esc_url( $home ); ?>">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Clackies">
<meta property="og:title" content="Which one are you today?">
<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
<meta property="og:url" content="<?php echo esc_url( $home ); ?>">
<meta property="og:image" content="<?php echo $img( 'share.jpg' ); ?>">
<meta property="og:image:width" content="1200"><meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#35203f">
<link rel="icon" href="<?php echo esc_url( get_site_icon_url( 64 ) ); ?>">
<link rel="apple-touch-icon" href="<?php echo esc_url( get_site_icon_url( 180 ) ); ?>">
<link rel="preload" as="font" type="font/woff2" crossorigin href="<?php echo esc_url( $a . 'bagel.woff2' ); ?>">
<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => 'Clackies', 'url' => $home ) ); ?></script>
<style>
@font-face{font-family:Bagel;src:url(<?php echo esc_url( $a . 'bagel.woff2' ); ?>) format("woff2");font-display:swap}
@font-face{font-family:Onest;src:url(<?php echo esc_url( $a . 'onest.woff2' ); ?>) format("woff2");font-weight:100 900;font-display:swap}
*{box-sizing:border-box}
html{scroll-behavior:smooth;-webkit-text-size-adjust:100%}
body{margin:0;font:400 17px/1.5 Onest,system-ui,sans-serif;color:#35203f;background:#fff;overflow-x:clip}
h1,h2,h3,p{margin:0}
h1,h2,h3,.logo,.mood-name{font-family:Bagel,system-ui,sans-serif;font-weight:400;line-height:1.03;text-wrap:balance}
h2{font-size:clamp(36px,5vw,62px)}
a{color:inherit}
img{display:block;height:auto}
button,input{font:inherit;color:inherit}
:focus-visible{outline:3px solid #35203f;outline-offset:3px}
.dark :focus-visible{outline-color:#fff}
.in{max-width:1200px;margin:0 auto;padding:88px 24px}
.cols{display:flex;flex-wrap:wrap;gap:40px 56px;align-items:flex-start}
.lead{font-size:20px;max-width:26em}
.btn{cursor:pointer;border:0;background:#35203f;color:#fff;font-weight:700;padding:14px 26px;border-radius:99px;min-height:52px}
.btn:hover{background:#54336a}.btn[disabled]{opacity:.65;cursor:default}
.hero{background:#cbbaff;transition:background .35s;overflow:hidden}
.strip{background:#35203f;color:#fff;text-align:center;font-weight:600;font-size:15px;line-height:1.4;padding:9px 24px}
header{position:sticky;top:0;z-index:10;background:#fff}
.bar{max-width:1200px;margin:0 auto;padding:10px 24px;min-height:72px;display:flex;align-items:center;gap:12px 28px}
.bar .logo{display:flex;align-items:center;gap:10px;margin-right:auto}
.bar .logo img{width:42px;height:42px}
.bar nav{display:flex;gap:clamp(16px,2.4vw,32px)}
.bar nav a{font-weight:600;text-decoration:none;padding:12px 0}
.bar nav a:hover{text-decoration:underline;text-decoration-thickness:3px;text-underline-offset:6px}
.cta{display:inline-flex;align-items:center;text-decoration:none;min-height:48px;padding:10px 22px;white-space:nowrap}
.menu{display:none;border:0;background:none;cursor:pointer;width:48px;height:48px;padding:0;border-radius:14px;margin-right:-10px}
.menu svg{display:block;margin:auto}
[id]{scroll-margin-top:72px}
.logo{font-size:34px;line-height:1;text-decoration:none}
.hero .in{padding:32px 24px 0;display:flex;flex-wrap:wrap;gap:24px 40px}
.say{flex:1 1 340px;min-width:0;display:flex;flex-direction:column;align-items:flex-start;gap:24px;padding:clamp(4px,3vw,40px) 0 clamp(0px,5vw,72px)}
h1{font-size:clamp(50px,7.4vw,100px);line-height:.94;padding-bottom:.12em}
.moods{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;width:100%;max-width:480px}
.moods button{border:0;cursor:pointer;padding:8px 4px 0;height:84px;overflow:hidden;border-radius:18px;background:rgba(255,255,255,.55)}
.moods button[aria-pressed=true]{box-shadow:0 0 0 3px #35203f}
.moods img{width:100%}
.mood-name{font-size:34px;line-height:1.1}
.quote{font-size:21px}
.show{flex:1 1 380px;min-width:0;display:flex;flex-direction:column;align-items:center;height:clamp(500px,58vw,760px);position:relative}
.clicker{border:0;background:none;padding:0;cursor:pointer;width:clamp(250px,28vw,350px);touch-action:manipulation;-webkit-tap-highlight-color:transparent;transform:rotate(9deg);transform-origin:50% 10%}
.pen{position:relative;display:block;width:100%;aspect-ratio:1/4.66}
.pen img{position:absolute;left:0;top:0;width:100%}
.pen .body{margin-top:70.4%}
.pen .top{transition:transform .07s}
.down .top{transform:translateY(6%)}
.count{position:absolute;left:0;bottom:34px;background:#fff;padding:10px 18px;border-radius:99px;font-weight:700}
.signup{width:100%;max-width:520px;display:flex;flex-direction:column;gap:10px}
.signup label{font-weight:700}
.row{display:flex;flex-wrap:wrap;gap:10px}
.row input{flex:1 1 220px;min-width:0;padding:12px 20px;border:2px solid #35203f;border-radius:99px;background:#fff;min-height:52px}
.row input::placeholder{color:#75647d}
.msg{font-weight:700}.msg:empty{display:none}
.fine{font-size:14px;line-height:1.45}
.hp{position:absolute;left:-9999px}
.dark{background:#35203f;color:#fff}
.dark .lead,.call p{color:#e6d9ea}
.in.how{padding-bottom:0}
.fid{flex:1 1 420px;min-width:0;--w:clamp(180px,24vw,290px);display:grid;grid-template-columns:var(--w) minmax(0,1fr);gap:4px;height:calc(var(--w)*2.2);overflow:hidden}
.fid .pen{height:calc(var(--w)*4.66)}
.calls{position:relative}
.call{position:absolute;left:0;right:0;transform:translateY(-50%)}
.call h3{font-size:clamp(24px,3vw,38px);margin-bottom:4px}
.call p{font-size:clamp(16px,1.5vw,19px);line-height:1.35}
.head{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px 40px;margin-bottom:36px}
.cards{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;gap:12px}
.cards li{flex:1 1 150px;min-width:0;border-radius:28px;overflow:hidden}
.cards div{height:clamp(168px,17vw,212px);overflow:hidden;padding:22px 10px 0;display:flex;justify-content:center;align-items:flex-start}
.cards img{width:100%;max-width:195px}
.cards h3{font-size:clamp(20px,2vw,26px);padding:16px 14px 8px}
.cards p{padding:0 14px 20px;line-height:1.4}
.blue{background:#a6daf4}
.keys{list-style:none;margin:0;padding:0;display:flex;flex-wrap:wrap;justify-content:center;gap:28px 8px}
.keys li{flex:0 1 214px;min-width:0;text-align:center}
.keys button{position:relative;display:block;width:100%;aspect-ratio:42/74;border:0;background:none;padding:0;cursor:pointer;touch-action:manipulation;-webkit-tap-highlight-color:transparent;transform-origin:50% 4%;transition:transform .25s ease}
.keys button:hover{transform:rotate(-3deg)}
.keys button::before{content:"";position:absolute;z-index:2;left:50%;top:0;width:18px;height:18px;margin-left:-9px;border-radius:50%;background:#35203f}
.keys button img{position:absolute;left:0;top:0;width:100%}
.keys .h{transition:transform .07s}
.keys .down .h{transform:translateY(3.2%)}
.keys h3{font-size:clamp(19px,2vw,26px);margin-top:10px}
.yellow{background:#ffd763}
.votes{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px}
.votes button{font-weight:700;font-size:18px;cursor:pointer;border:2px solid #35203f;background:none;border-radius:99px;min-height:50px;padding:10px 20px}
.votes button[aria-pressed=true]{background:#35203f;color:#fff}
.sets{list-style:none;margin:0 0 44px;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.sets li{display:flex;flex-direction:column;border-radius:28px;overflow:hidden;background:#f6f0f9}
.sets li.on{box-shadow:0 0 0 4px #35203f}
.sets img{width:100%;aspect-ratio:4/3;object-fit:cover}
.sets h3{font-size:clamp(22px,2.1vw,28px);padding:18px 18px 4px}
.sets .price{padding:0 18px;font-weight:700;font-size:20px}
.sets .what{padding:8px 18px 18px;line-height:1.4;flex:1}
.sets button{margin:0 18px 18px;font-weight:700;cursor:pointer;border:2px solid #35203f;background:none;border-radius:99px;min-height:48px;padding:8px 14px}
.sets button:hover{background:#fff}
.sets button[aria-pressed=true]{background:#35203f;color:#fff}
@media(max-width:1000px){.sets{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:560px){.sets{grid-template-columns:minmax(0,1fr)}}
details{border-bottom:2px solid #35203f}
summary{cursor:pointer;font-weight:700;font-size:21px;line-height:1.35;padding:18px 0}
details p{padding:0 0 22px;font-size:18px;max-width:36em}
footer .in{padding:40px 24px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px 32px}
footer p{color:#e6d9ea;max-width:36em}
@media(max-width:960px){.js .menu{display:block}.bar{gap:6px;padding:8px 20px;min-height:64px}.bar .logo{font-size:29px;gap:8px}.bar .logo img{width:38px;height:38px}.cta{min-height:46px;padding:8px 16px;font-size:16px}
.bar nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;gap:0;padding:0 20px 12px;border-bottom:3px solid #35203f}.js .bar nav{display:none}.js .open nav{display:flex}.bar nav a{font-size:20px;padding:12px 0;border-top:2px solid #eee6f1}[id]{scroll-margin-top:64px}}
@media(max-width:350px){.bar .logo img{display:none}.strip{font-size:14px;padding:9px 12px}}
@media(max-width:600px){.keys{gap:26px 6px}.keys li{flex:0 0 calc((100% - 12px)/3)}.keys h3{font-size:16px;margin-top:6px}.in{padding:64px 24px}.show{height:520px}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*{transition:none!important}}
</style>
</head>
<body>
<script>document.documentElement.className='js'</script>
<p class="strip">Coming soon. The email list hears first.</p>
<header id="bar"><div class="bar">
<a class="logo" href="<?php echo esc_url( $home ); ?>"><img src="<?php echo $img( 'icon-512.png' ); ?>" alt="" width="512" height="512">clackies</a>
<nav id="nav" aria-label="Main"><a href="#pen">The pen</a><a href="#moods">Moods</a><a href="#pocket">Keychains</a><a href="#sets">Sets</a><a href="#vote">Vote</a><a href="#questions">Questions</a></nav>
<a class="btn cta" href="#email-top" data-join>Join the list</a>
<button type="button" class="menu" id="menu" aria-controls="nav" aria-expanded="false" aria-label="Menu"><svg width="26" height="26" viewBox="0 0 26 26" fill="none" stroke="#35203f" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M3 7h20M3 13h20M3 19h20"/></svg></button>
</div></header>
<div class="hero" id="hero">
<main class="in">
<div class="say">
<h1>Which one are you today?</h1>
<div class="moods" role="group" aria-label="Pick a mood"><?php foreach ( $moods as $id => $m ) : ?><button type="button" data-mood="<?php echo $id; ?>" aria-label="<?php echo esc_attr( $m[0] ); ?>" aria-pressed="<?php echo 'fine' === $id ? 'true' : 'false'; ?>"><img src="<?php echo $img( "top-$id.webp" ); ?>" alt="" width="639" height="630"></button><?php endforeach; ?></div>
<div aria-live="polite"><p class="mood-name" id="mood-name"><?php echo esc_html( $moods['fine'][0] ); ?></p><p class="quote" id="quote"><?php echo esc_html( $moods['fine'][1] ); ?></p></div>
<?php $form( 'email-top', 'Fidget pens and keychains with moods. Be first to get one.' ); ?>
</div>
<div class="show"><button type="button" class="clicker" id="clicker" aria-label="Click the pen"><?php echo $pen( '' ); ?></button><p class="count" id="count" aria-live="polite">Go on, click it</p></div>
</main>
</div>
<section class="dark" id="pen"><div class="in how cols">
<div style="flex:1 1 300px;min-width:0"><h2>A pen for people who click pens.</h2><p class="lead" style="margin-top:20px">Three fidgets, one of them loud. It also writes, so nobody can say anything.</p></div>
<div class="fid"><?php echo $pen( '' ); ?><div class="calls">
<div class="call" style="top:calc(var(--w)*.4)"><h3>Push</h3><p>The big click.</p></div>
<div class="call" style="top:calc(var(--w)*1.176)"><h3>Twist</h3><p>Tick, tick, tick.</p></div>
<div class="call" style="top:calc(var(--w)*1.8)"><h3>Slide</h3><p>For meetings.</p></div></div></div>
</div></section>
<section id="moods"><div class="in"><div class="head"><h2>Swap your mood.</h2><p class="lead">Toppers pull off and push on, so one pen covers the whole week.</p></div>
<ul class="cards"><?php foreach ( $moods as $id => $m ) : ?><li style="background:<?php echo $m[2]; ?>"><div><img loading="lazy" src="<?php echo $img( "top-$id.webp" ); ?>" alt="<?php echo esc_attr( $m[0] . ' pen topper' ); ?>" width="639" height="630"></div><h3><?php echo esc_html( $m[0] ); ?></h3><p><?php echo esc_html( $m[3] ); ?></p></li><?php endforeach; ?></ul></div></section>
<section class="blue" id="pocket"><div class="in"><div class="head"><h2>Same moods. Now with legs.</h2><p class="lead">Pocket Clackies hang off your keys. Press a head and it clicks. Try one.</p></div>
<ul class="keys"><?php foreach ( $moods as $id => $m ) : ?><li><button type="button" data-key aria-label="<?php echo esc_attr( 'Click the ' . $m[0] . ' keychain' ); ?>"><img loading="lazy" src="<?php echo $img( "key-body-$id.webp" ); ?>" alt="" width="420" height="740"><img class="h" loading="lazy" src="<?php echo $img( "key-head-$id.webp" ); ?>" alt="" width="420" height="740"></button><h3><?php echo esc_html( $m[0] ); ?></h3></li><?php endforeach; ?></ul></div></section>
<section id="sets"><div class="in"><div class="head"><h2>Which one would you get?</h2><p class="lead">Nothing’s for sale yet. Pick your favourite so we know what to make first.</p></div>
<ul class="sets"><?php foreach ( clackies_sets() as $id => $x ) : ?><li><img loading="lazy" src="<?php echo $img( "set-$id.webp" ); ?>" alt="" width="1000" height="750"><h3><?php echo esc_html( $x[0] ); ?></h3><p class="price"><?php echo esc_html( $x[1] ); ?></p><p class="what"><?php echo esc_html( $x[2] ); ?></p><button type="button" aria-pressed="false" data-pick="<?php echo $id; ?>" data-name="<?php echo esc_attr( $x[0] ); ?>" aria-label="<?php echo esc_attr( "I’d get this: $x[0]" ); ?>">I’d get this</button></li><?php endforeach; ?></ul>
<?php $form( 'email-set', 'Pick one, then add your email to count it.' ); ?>
<p class="fine" style="margin-top:10px">Planned prices in US dollars. They may change before launch.</p></div></section>
<section class="yellow" id="vote"><div class="in cols">
<div style="flex:1 1 320px;min-width:0"><h2>You pick the next one.</h2><p class="lead" style="margin-top:16px">Vote for the mood you’re in most. The winner gets made.</p></div>
<div style="flex:1 1 420px;min-width:0"><div class="votes" role="group" aria-label="Vote for the next mood"><?php foreach ( clackies_votes() as $v ) echo '<button type="button" aria-pressed="false" data-vote="' . esc_attr( $v ) . '">' . esc_html( $v ) . '</button>'; ?></div>
<?php $form( 'email-vote', 'Pick one, then add your email to count your vote.' ); ?></div>
</div></section>
<section id="questions"><div class="in cols"><h2 style="flex:1 1 260px;min-width:0">Fair questions.</h2><div style="flex:2 1 460px;min-width:0">
<details open><summary>When can I get one?</summary><p>We’re still making them. People on the email list find out first.</p></details>
<details><summary>Will my coworkers hate me?</summary><p>The big click is loud. The twist is quieter and the slide is the quiet one. Choose wisely.</p></details>
<details><summary>Is this for kids?</summary><p>No. The toppers are small parts, so keep them away from little ones. Clackies are for adults with inboxes.</p></details>
</div></div></section>
<footer class="dark"><div class="in"><p class="logo" style="color:#fff">clackies</p><p>Pictures show the design. Finished products may look a little different.<?php if ( $contact ) echo '<br>' . esc_html( $contact ); ?></p></div></footer>
<script>
(function(){
var M=<?php $j = array(); foreach ( $moods as $id => $m ) $j[ $id ] = array( 'n' => $m[0], 'q' => $m[1], 'c' => $m[2], 't' => html_entity_decode( $img( "top-$id.webp" ) ), 'b' => html_entity_decode( $img( "pen-$id.webp" ) ) ); echo wp_json_encode( $j, JSON_HEX_TAG | JSON_HEX_AMP ); ?>;
var API=<?php echo wp_json_encode( rest_url( 'clackies/v1/signup' ), JSON_HEX_TAG ); ?>;
var $=function(s){return Array.prototype.slice.call(document.querySelectorAll(s))},id=function(i){return document.getElementById(i)};
window.addEventListener('load',function(){for(var k in M){new Image().src=M[k].b}});
$('[data-mood]').forEach(function(b){b.onclick=function(){
var m=M[b.dataset.mood];
$('[data-mood]').forEach(function(x){x.setAttribute('aria-pressed',x===b)});
$('[data-top]').forEach(function(x){x.src=m.t});$('[data-body]').forEach(function(x){x.src=m.b});
id('hero').style.background=m.c;id('mood-name').textContent=m.n;id('quote').textContent=m.q;
}});
var bar=id('bar'),mb=id('menu');
function menu(o){bar.classList.toggle('open',o);mb.setAttribute('aria-expanded',o)}
mb.onclick=function(){menu(!bar.classList.contains('open'))};
$('#nav a').forEach(function(a){a.addEventListener('click',function(){menu(false)})});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&bar.classList.contains('open')){menu(false);mb.focus()}});
$('[data-join]').forEach(function(a){a.addEventListener('click',function(e){e.preventDefault();menu(false);var i=id('email-top');i.scrollIntoView({block:'center'});i.focus({preventScroll:true})})});
var ac,n=0,c=id('clicker');
function tick(hz){try{ac=ac||new (window.AudioContext||window.webkitAudioContext)();if(ac.state==='suspended')ac.resume();var t=ac.currentTime,o=ac.createOscillator(),g=ac.createGain();o.type='square';o.frequency.setValueAtTime(hz,t);o.frequency.exponentialRampToValueAtTime(hz/6,t+.03);g.gain.setValueAtTime(.12,t);g.gain.exponentialRampToValueAtTime(.0001,t+.05);o.connect(g);g.connect(ac.destination);o.start(t);o.stop(t+.06)}catch(e){}}
function up(){if(c.classList.contains('down')){c.classList.remove('down');tick(1000)}}
c.addEventListener('pointerdown',function(){c.classList.add('down');tick(1500)});
['pointerup','pointerleave','pointercancel'].forEach(function(e){c.addEventListener(e,up)});
c.addEventListener('click',function(e){if(e.detail===0)tick(1500);n++;id('count').textContent=n<10?n+(n===1?' click':' clicks'):n<25?n+' clicks. Rough day?':n+' clicks. We get it.'});
$('[data-key]').forEach(function(k){
function off(){if(k.classList.contains('down')){k.classList.remove('down');tick(1100)}}
k.addEventListener('pointerdown',function(){k.classList.add('down');tick(1700)});
['pointerup','pointerleave','pointercancel'].forEach(function(e){k.addEventListener(e,off)});
k.addEventListener('click',function(e){if(e.detail===0)tick(1700)});
});
var pick='',pickName='';
$('[data-pick]').forEach(function(b){b.onclick=function(){
pick=b.dataset.pick;pickName=b.dataset.name;
$('[data-pick]').forEach(function(x){x.setAttribute('aria-pressed',x===b);x.textContent=x===b?'Picked':'I’d get this';x.parentNode.classList.toggle('on',x===b)});
var l=document.querySelector('label[for=email-set]'),q=l.getBoundingClientRect();
l.textContent=pickName+'. Good pick. Add your email to count it.';
if(q.top<90||q.bottom>innerHeight-120)l.scrollIntoView({block:'center'});
}});
var vote='';
$('[data-vote]').forEach(function(b){b.onclick=function(){vote=b.dataset.vote;$('[data-vote]').forEach(function(x){x.setAttribute('aria-pressed',x===b)});document.querySelector('label[for=email-vote]').textContent=vote+'. Same. Add your email to count your vote.'}});
$('[data-signup]').forEach(function(f){f.addEventListener('submit',function(e){
e.preventDefault();var i=f.elements.email,m=f.querySelector('.msg'),b=f.querySelector('button');
i.value=i.value.trim();m.textContent='';
if(!i.value||!i.checkValidity()){m.textContent='Add a full email, like you@work.com.';i.focus();return}
b.disabled=true;b.textContent='Saving';
fetch(API,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email:i.value,vote:vote,pick:pick,website:f.elements.website.value})})
.then(function(r){return r.json().then(function(d){if(!r.ok)throw d})})
.then(function(){var got=[];if(pick)got.push('your pick ('+pickName+')');if(vote)got.push('your vote for '+vote);m.textContent=got.length?'You’re on the list, and '+got.join(' and ')+(got.length>1?' count.':' counts.'):'You’re on the list. Back to pretending to work.';i.value=''})
.catch(function(d){m.textContent=d&&d.code&&d.message&&/^(slow_down|bad_email|not_saved)$/.test(d.code)?d.message:'That didn’t save. Check your connection and try again.'})
.then(function(){b.disabled=false;b.textContent='Tell me first'});
})});
})();
</script>
</body>
</html>
