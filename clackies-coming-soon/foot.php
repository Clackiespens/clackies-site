<?php
/* Shared by every page: cookie choice, Google Analytics (only after a yes) and one-tap picks and votes. */
if ( ! defined( 'ABSPATH' ) ) exit; ?>
<section class="cookies" id="cookies" aria-label="Cookie choice" hidden><b>Cookies? Just to count visits.</b><p>They tell us which pages people like. The site works the same either way. <a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">Privacy</a></p><div><button type="button" data-ck="yes">Sure</button><button type="button" data-ck="no">No thanks</button></div></section>
<script>
var clackies=(function(){
var GA=<?php echo wp_json_encode( is_user_logged_in() ? '' : CLACKIES_GA ); ?>,TAP=<?php echo wp_json_encode( rest_url( 'clackies/v1/tap' ), JSON_HEX_TAG ); ?>;
var box=document.getElementById('cookies'),on=false,mem={};
function get(k){try{return localStorage.getItem(k)||mem[k]}catch(e){return mem[k]}}
function put(k,v){mem[k]=v;try{localStorage.setItem(k,v)}catch(e){}}
window.dataLayer=window.dataLayer||[];
function gtag(){dataLayer.push(arguments)}
function start(){
if(!GA)return;
window['ga-disable-'+GA]=false;
if(on)return;on=true;
gtag('consent','default',{ad_storage:'denied',ad_user_data:'denied',ad_personalization:'denied',analytics_storage:'granted'});
gtag('js',new Date());
gtag('config',GA,{allow_google_signals:false,allow_ad_personalization_signals:false});
var s=document.createElement('script');s.async=true;s.src='https://www.googletagmanager.com/gtag/js?id='+GA;document.head.appendChild(s);
}
function stop(){
if(GA)window['ga-disable-'+GA]=true;
var h=location.hostname.replace(/^www\./,'');
document.cookie.split(';').forEach(function(c){var n=c.split('=')[0].trim();if(/^_ga/.test(n))['','; domain='+location.hostname,'; domain=.'+h].forEach(function(d){document.cookie=n+'=; expires=Thu, 01 Jan 1970 00:00:00 GMT; path=/'+d})});
}
var c=get('clackies_cookies');
if(c==='yes')start();else if(c!=='no')box.hidden=false;
Array.prototype.forEach.call(box.querySelectorAll('[data-ck]'),function(b){b.onclick=function(){put('clackies_cookies',b.dataset.ck);box.hidden=true;b.dataset.ck==='yes'?start():stop()}});
Array.prototype.forEach.call(document.querySelectorAll('[data-cookies]'),function(b){b.onclick=function(){box.hidden=false;box.querySelector('button').focus()}});
function token(){var t=get('clackies_token');if(!/^[a-z0-9]{16,40}$/.test(t||'')){t='';while(t.length<24)t+=Math.random().toString(36).slice(2);t=t.slice(0,32);put('clackies_token',t)}return t}
return {tap:function(kind,choice,where,done){
var m=document.getElementById(where),n=(this.n=(this.n||0)+1);
m.textContent='Saving';
fetch(TAP,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({kind:kind,choice:choice,token:token()})})
.then(function(r){return r.json().then(function(d){if(!r.ok)throw d})})
.then(function(){m.textContent=done;if(on&&get('clackies_cookies')==='yes')gtag('event',kind==='pick'?'pick_set':'vote_mood',{choice:choice})})
.catch(function(d){m.textContent=d&&d.code==='slow_down'?d.message:'That didn’t save. Check your connection and tap it again.'});
}};
})();
</script>
