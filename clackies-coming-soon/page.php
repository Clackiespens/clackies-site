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
<?php include __DIR__ . '/style.php'; ?>
</head>
<body>
<script>document.documentElement.className='js'</script>
<p class="strip"><?php echo CLACKIES_SIGNUP ? 'Coming soon. The email list hears first.' : 'Coming soon. We’re making them now.'; ?></p>
<header id="bar"><div class="bar">
<a class="logo" href="<?php echo esc_url( $home ); ?>"><img src="<?php echo $img( 'icon-512.png' ); ?>" alt="" width="512" height="512">clackies</a>
<nav id="nav" aria-label="Main"><a href="#pen">The pen</a><a href="#moods">Moods</a><a href="#pocket">Keychains</a><a href="#sets">Sets</a><a href="#vote">Vote</a><a href="#questions">Questions</a></nav>
<?php if ( CLACKIES_SIGNUP ) : ?><a class="btn cta" href="#email-top" data-join>Join the list</a><?php else : ?><a class="btn cta" href="#sets">Pick a set</a><?php endif; ?>
<button type="button" class="menu" id="menu" aria-controls="nav" aria-expanded="false" aria-label="Menu"><svg width="26" height="26" viewBox="0 0 26 26" fill="none" stroke="#35203f" stroke-width="3" stroke-linecap="round" aria-hidden="true"><path d="M3 7h20M3 13h20M3 19h20"/></svg></button>
</div></header>
<div class="hero" id="hero">
<main class="in">
<div class="say">
<h1>Which one are you today?</h1>
<div class="moods" role="group" aria-label="Pick a mood"><?php foreach ( $moods as $id => $m ) : ?><button type="button" data-mood="<?php echo $id; ?>" aria-label="<?php echo esc_attr( $m[0] ); ?>" aria-pressed="<?php echo 'fine' === $id ? 'true' : 'false'; ?>"><img src="<?php echo $img( "top-$id.webp" ); ?>" alt="" width="639" height="630"></button><?php endforeach; ?></div>
<div aria-live="polite"><p class="mood-name" id="mood-name"><?php echo esc_html( $moods['fine'][0] ); ?></p><p class="quote" id="quote"><?php echo esc_html( $moods['fine'][1] ); ?></p></div>
<?php if ( CLACKIES_SIGNUP ) $form( 'email-top', 'Fidget pens and keychains with moods. Be first to get one.' ); else echo '<div class="go"><p>Fidget pens and keychains with moods.</p><a class="btn cta" href="#sets">Which would you get?</a></div>'; ?>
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
<?php if ( CLACKIES_SIGNUP ) $form( 'email-set', 'Pick one, then add your email to count it.' ); else echo '<p class="msg said" id="said-pick" role="status"></p>'; ?>
<p class="fine" style="margin-top:10px">Planned prices in US dollars. They may change before launch.</p></div></section>
<section class="yellow" id="vote"><div class="in cols">
<div style="flex:1 1 320px;min-width:0"><h2>You pick the next one.</h2><p class="lead" style="margin-top:16px">Vote for the mood you’re in most. The winner gets made.</p></div>
<div style="flex:1 1 420px;min-width:0"><div class="votes" role="group" aria-label="Vote for the next mood"><?php foreach ( clackies_votes() as $v ) echo '<button type="button" aria-pressed="false" data-vote="' . esc_attr( $v ) . '">' . esc_html( $v ) . '</button>'; ?></div>
<?php if ( CLACKIES_SIGNUP ) $form( 'email-vote', 'Pick one, then add your email to count your vote.' ); else echo '<p class="msg said" id="said-vote" role="status"></p>'; ?></div>
</div></section>
<section id="questions"><div class="in cols"><h2 style="flex:1 1 260px;min-width:0">Fair questions.</h2><div style="flex:2 1 460px;min-width:0">
<details open><summary>When can I get one?</summary><p><?php echo CLACKIES_SIGNUP ? 'We’re still making them. People on the email list find out first.' : 'We’re still making them. They’ll show up right here when they’re ready.'; ?></p></details>
<details><summary>Will my coworkers hate me?</summary><p>The big click is loud. The twist is quieter and the slide is the quiet one. Choose wisely.</p></details>
<details><summary>Is this for kids?</summary><p>No. The toppers are small parts, so keep them away from little ones. Clackies are for adults with inboxes.</p></details>
</div></div></section>
<footer class="dark"><div class="in"><p class="logo" style="color:#fff">clackies</p><p>Pictures show the design. Finished products may look a little different.<?php if ( $contact ) echo '<br>' . esc_html( $contact ); ?></p><?php echo clackies_guide_links(); ?></div></footer>
<?php include __DIR__ . '/foot.php'; ?>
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
if(id('said-pick')){clackies.tap('pick',pick,'said-pick',pickName+'. Good pick. We counted it.');return}
var l=document.querySelector('label[for=email-set]'),q=l.getBoundingClientRect();
l.textContent=pickName+'. Good pick. Add your email to count it.';
if(q.top<90||q.bottom>innerHeight-120)l.scrollIntoView({block:'center'});
}});
var vote='';
$('[data-vote]').forEach(function(b){b.onclick=function(){vote=b.dataset.vote;$('[data-vote]').forEach(function(x){x.setAttribute('aria-pressed',x===b)});if(id('said-vote')){clackies.tap('vote',vote,'said-vote',vote+'. Same. We counted your vote.');return}document.querySelector('label[for=email-vote]').textContent=vote+'. Same. Add your email to count your vote.'}});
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
