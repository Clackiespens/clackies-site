<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>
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
.glinks{display:flex;flex-wrap:wrap;gap:4px 24px;flex-basis:100%}
.glinks a,.glinks button{padding:10px 0}
.glinks button{border:0;background:none;text-decoration:underline;cursor:pointer}
.go{display:flex;flex-direction:column;align-items:flex-start;gap:14px;font-weight:700}
.said{font-size:20px;min-height:30px}.said:empty{display:block}
.cookies{position:fixed;z-index:20;right:16px;bottom:16px;width:min(400px,calc(100% - 32px));background:#fff;border:3px solid #35203f;border-radius:24px;padding:18px 20px}
.cookies[hidden]{display:none}
.cookies b{font:400 25px/1.1 Bagel,system-ui,sans-serif;display:block;margin-bottom:6px}
.cookies p{font-size:16px;line-height:1.45}
.cookies div{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:14px}
.cookies button{cursor:pointer;font-weight:700;min-height:48px;border-radius:99px;border:2px solid #35203f;background:#fff;color:#35203f}
.cookies button:hover{background:#f6f0f9}
.guide-hero .in{padding:56px 24px;display:flex;flex-wrap:wrap;align-items:center;gap:32px 56px}
.guide-hero h1{font-size:clamp(44px,6.6vw,84px)}
.guide-hero .txt{flex:1 1 420px;min-width:0}
.guide-hero .pic{flex:1 1 340px;min-width:0;max-width:520px}
.guide-hero .pic>img{width:100%;border-radius:28px}
.pens{display:flex;justify-content:center;gap:clamp(20px,4vw,44px)}.pens .pen{width:clamp(66px,8vw,92px)}
.trio{display:flex;gap:8px}.trio .keys{flex-wrap:nowrap;width:100%}
.trio .keys li{flex:1 1 0}
.prose{max-width:720px;margin:0 auto;padding:64px 24px 72px;font-size:18px;line-height:1.6}
.prose h2{font-size:clamp(30px,4vw,42px);margin:56px 0 14px}
.prose h3{font-size:25px;margin:30px 0 6px}
.prose p,.prose ul,.prose ol{margin:0 0 16px}
.prose ul,.prose ol{padding-left:24px}.prose li{margin-bottom:8px}
.prose a{font-weight:700;text-underline-offset:3px}
.short{background:#f6f0f9;border-radius:28px;padding:26px 28px}.short p:last-child{margin:0}
.prose table{width:100%;border-collapse:collapse;margin:8px 0 20px;font-size:17px;line-height:1.4}
.prose th{text-align:left;font-weight:700;border-bottom:3px solid #35203f;padding:10px 12px 10px 0;vertical-align:bottom}
.prose td{border-bottom:1px solid #d9cde0;padding:12px 12px 12px 0;vertical-align:top}
.prose td:first-child{font-weight:700}
.mood{display:grid;grid-template-columns:92px minmax(0,1fr);gap:4px 20px;margin:30px 0}
.mood img{width:92px}.mood h3{margin-top:4px}.mood p:last-child{margin:0}
@media(max-width:600px){.guide-hero .in{padding:36px 24px 40px}.prose{padding:40px 24px 56px}.prose table{font-size:15px}.mood{grid-template-columns:64px minmax(0,1fr);gap:4px 14px}.mood img{width:64px}.short{padding:22px}}
@media(max-width:960px){.js .menu{display:block}.bar{gap:6px;padding:8px 20px;min-height:64px}.bar .logo{font-size:29px;gap:8px}.bar .logo img{width:38px;height:38px}.cta{min-height:46px;padding:8px 16px;font-size:16px}
.bar nav{position:absolute;left:0;right:0;top:100%;background:#fff;flex-direction:column;gap:0;padding:0 20px 12px;border-bottom:3px solid #35203f}.js .bar nav{display:none}.js .open nav{display:flex}.bar nav a{font-size:20px;padding:12px 0;border-top:2px solid #eee6f1}[id]{scroll-margin-top:64px}}
@media(max-width:350px){.bar .logo img{display:none}.strip{font-size:14px;padding:9px 12px}}
@media(max-width:600px){.keys{gap:26px 6px}.keys li{flex:0 0 calc((100% - 12px)/3)}.keys h3{font-size:16px;margin-top:6px}.in{padding:64px 24px}.show{height:520px}}
@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}*{transition:none!important}}
</style>
