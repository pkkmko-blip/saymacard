<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Saymacardshop – play card for fun</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700;800&family=Noto+Sans+Thai:wght@400;500&display=swap" rel="stylesheet">
<style>
:root{
  --navy:#0F1E45; --navy2:#172a5e; --blue:#1B4FD8; --cyan:#27B5E8; --orange:#FF9A1F;
  --paper:#F5F7FC; --ink:#1A2340; --muted:#5C6684; --line:#DDE3F2;
  --head:'Kanit','Noto Sans Thai',sans-serif; --body:'Noto Sans Thai','Kanit',sans-serif;
}
*{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
body{font-family:var(--body);color:var(--ink);background:var(--paper);line-height:1.7}
a{color:inherit;text-decoration:none}
:focus-visible{outline:3px solid var(--orange);outline-offset:3px}
.wrap{max-width:1120px;margin:0 auto;padding:0 24px}

/* header */
header{position:sticky;top:0;z-index:10;background:rgba(15,30,69,.92);backdrop-filter:blur(10px)}
.bar{display:flex;align-items:center;justify-content:space-between;height:68px}
.brand{display:flex;align-items:center;gap:10px;font:700 1.25rem var(--head);color:#fff}
.brand b{color:var(--cyan);font-weight:700}
nav{display:flex;gap:6px}
nav a{color:#C9D3F0;font:500 .95rem var(--head);padding:8px 14px;border-radius:99px;transition:.2s}
nav a:hover{background:rgba(255,255,255,.1);color:#fff}
nav a.cta{background:var(--orange);color:var(--navy);font-weight:700}

/* hero */
.hero{background:radial-gradient(900px 500px at 78% 40%,#24409a 0%,transparent 70%),var(--navy);color:#fff;overflow:hidden}
.hero .wrap{display:grid;grid-template-columns:1.1fr .9fr;align-items:center;gap:32px;min-height:600px;padding-top:56px;padding-bottom:56px}
.badge{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.18);padding:6px 14px;border-radius:99px;font-size:.9rem}
.dot{width:9px;height:9px;border-radius:50%;background:#8a93ad}
.badge.open .dot{background:#3DDC84;box-shadow:0 0 0 4px rgba(61,220,132,.25)}
h1{font:800 clamp(2.6rem,6vw,4.6rem)/1.08 var(--head);margin:22px 0 16px;letter-spacing:-.01em}
h1 span{display:block;font-weight:500;font-size:.42em;color:var(--cyan);margin-top:10px;letter-spacing:.02em}
.lead{color:#C9D3F0;max-width:46ch;font-size:1.08rem}
.btns{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}
.btn{font:700 1rem var(--head);padding:13px 26px;border-radius:12px;transition:transform .15s,box-shadow .15s}
.btn:hover{transform:translateY(-2px)}
.btn.p{background:var(--orange);color:var(--navy);box-shadow:0 8px 22px rgba(255,154,31,.35)}
.btn.g{border:1.5px solid rgba(255,255,255,.35);color:#fff}

/* card fan (the one memorable thing) */
.fan{position:relative;height:420px;perspective:900px}
.fan .c{position:absolute;left:50%;top:50%;width:210px;height:300px;margin:-150px 0 0 -105px;border-radius:18px;
  box-shadow:0 24px 50px rgba(0,0,0,.4);transition:transform .35s cubic-bezier(.2,.8,.2,1);overflow:hidden;
  border:3px solid rgba(255,255,255,.85)}
.fan .c::before{content:"";position:absolute;inset:10px;border-radius:10px;border:1.5px solid rgba(255,255,255,.55)}
.fan .c::after{content:"";position:absolute;inset:0;background:linear-gradient(115deg,transparent 30%,rgba(255,255,255,.45) 48%,transparent 62%);
  transform:translateX(-120%);transition:transform .7s}
.fan:hover .c::after{transform:translateX(120%)}
.c1{background:linear-gradient(160deg,#27B5E8,#1B4FD8);transform:translateX(-95px) rotate(-14deg)}
.c3{background:linear-gradient(160deg,#FFC24B,#FF7A1F);transform:translateX(95px) rotate(14deg)}
.c2{background:linear-gradient(160deg,#1B4FD8,#0F1E45);transform:translateY(-14px);z-index:2;display:grid;place-items:center}
.fan:hover .c1{transform:translateX(-130px) rotate(-20deg)}
.fan:hover .c3{transform:translateX(130px) rotate(20deg)}
.fan:hover .c2{transform:translateY(-30px) scale(1.04)}
.c2 svg{width:120px;height:120px}

/* info strip */
.strip{background:#fff;border-bottom:1px solid var(--line)}
.strip .wrap{display:grid;grid-template-columns:repeat(3,1fr);gap:0}
.strip div.i{padding:22px 24px;border-left:1px solid var(--line)}
.strip div.i:first-child{border-left:0;padding-left:0}
.strip strong{display:block;font:700 1.15rem var(--head);color:var(--navy)}
.strip span{color:var(--muted);font-size:.92rem}

/* sections */
section{padding:84px 0}
h2{font:700 clamp(1.8rem,3.4vw,2.4rem)/1.2 var(--head);color:var(--navy)}
.sub{color:var(--muted);margin-top:8px}
.filters{display:flex;flex-wrap:wrap;gap:8px;margin:28px 0}
.chip{font:500 .95rem var(--head);padding:8px 18px;border-radius:99px;border:1.5px solid var(--line);background:#fff;color:var(--ink);cursor:pointer;transition:.15s}
.chip:hover{border-color:var(--blue)}
.chip[aria-pressed=true]{background:var(--navy);border-color:var(--navy);color:#fff}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:20px}
.card{background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden;display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.card:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(15,30,69,.12)}
.thumb{aspect-ratio:4/5;display:grid;place-items:center;position:relative;color:#fff;font:800 1.5rem/1.1 var(--head);text-align:center;padding:16px}
.thumb img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;background:#fff}
.info{padding:14px 16px 18px;display:flex;justify-content:space-between;align-items:center;gap:8px}
.info h3{font:500 1rem var(--head);line-height:1.3}
.price{font:700 1.05rem var(--head);color:var(--blue);white-space:nowrap}
.price.ask{color:var(--muted);font-weight:500;font-size:.9rem}

/* about */
.about{background:var(--navy);color:#fff}
.about .wrap{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
.about h2{color:#fff}
.about p{color:#C9D3F0;margin-top:14px;max-width:52ch}
blockquote{border-left:4px solid var(--orange);padding:6px 0 6px 22px;font:500 1.35rem/1.5 var(--head)}
blockquote small{display:block;margin-top:10px;color:var(--cyan);font:400 .95rem var(--body)}

/* contact + footer */
.contact .row{display:flex;flex-wrap:wrap;gap:14px;margin-top:24px}
.contact a{background:#fff;border:1.5px solid var(--line);padding:14px 22px;border-radius:12px;font:500 1rem var(--head);transition:.15s}
.contact a:hover{border-color:var(--blue);color:var(--blue)}
footer{background:#0A1530;color:#8f9bc0;text-align:center;padding:26px 24px;font-size:.9rem}

@media(max-width:820px){
  .hero .wrap,.about .wrap{grid-template-columns:1fr}
  .hero .wrap{min-height:0}
  .fan{height:360px;order:-1}
  .strip .wrap{grid-template-columns:1fr}
  .strip div.i{border-left:0;border-top:1px solid var(--line);padding-left:0}
  .strip div.i:first-child{border-top:0}
  nav a:not(.cta){display:none}
  section{padding:60px 0}
}
@media(prefers-reduced-motion:reduce){*{transition:none!important;scroll-behavior:auto!important}}
</style>
</head>
<body>

<!-- โลโก้ SVG (ใช้ซ้ำได้) -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="logo" viewBox="0 0 64 64">
      <rect x="6" y="10" width="30" height="42" rx="6" transform="rotate(-12 21 31)" fill="#27B5E8"/>
      <rect x="26" y="10" width="30" height="42" rx="6" transform="rotate(12 41 31)" fill="#FF9A1F"/>
      <rect x="16" y="8" width="32" height="46" rx="7" fill="#1B4FD8" stroke="#fff" stroke-width="2.5"/>
      <path d="M38 22c-3-3-12-2-12 3 0 6 12 4 12 10 0 5-9 6-13 2" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round"/>
    </symbol>
  </defs>
</svg>

<header>
  <div class="wrap bar">
    <a class="brand" href="#top" aria-label="Saymacardshop">
      <svg width="40" height="40"><use href="#logo"/></svg>
      <span>sayma<b>card</b>shop</span>
    </a>
    <nav>
      <a href="#top">หน้าแรก</a>
      <a href="#products">สินค้า</a>
      <a href="#about">เกี่ยวกับร้าน</a>
      <a class="cta" href="#contact">ติดต่อเรา</a>
    </nav>
  </div>
</header>

<main id="top">
  <div class="hero">
    <div class="wrap">
      <div>
        <span class="badge" id="status"><i class="dot"></i><span id="statusText">เปิด 10:00–22:00</span></span>
        <h1>การ์ดเกมสนุกๆ<br>ที่ร้านเรา<span>play card for fun</span></h1>
        <p class="lead">รวมการ์ด Pokémon, Buddyfight, Vanguard และ Yu-Gi-Oh! ราคาเริ่มต้น 99 บาท แวะมาเลือกซื้อหรือนั่งเล่นกันได้เลย</p>
        <div class="btns">
          <a class="btn p" href="#products">ดูสินค้า</a>
          <a class="btn g" href="#contact">ติดต่อเรา</a>
        </div>
      </div>
      <div class="fan" aria-hidden="true">
        <div class="c c1"></div>
        <div class="c c3"></div>
        <div class="c c2"><svg><use href="#logo"/></svg></div>
      </div>
    </div>
  </div>

  <div class="strip">
    <div class="wrap">
      <div class="i"><strong>เปิดทุกวัน 10:00–22:00</strong><span>แวะมาได้ตลอดทั้งวัน</span></div>
      <div class="i"><strong>เริ่มต้น 99 บาท</strong><span>มีทั้งเด็คเริ่มต้นและกล่องสะสม</span></div>
      <div class="i"><strong>การ์ดหลายเกม</strong><span>Pokémon · Buddyfight · Vanguard · Yu-Gi-Oh!</span></div>
    </div>
  </div>

  <section id="products">
    <div class="wrap">
      <h2>การ์ดเกมสำหรับทุกคน</h2>
      <p class="sub">เลือกดูตามเกมที่ชอบ</p>
      <div class="filters" id="filters" role="group" aria-label="กรองตามเกม"></div>
      <div class="grid" id="grid"></div>
    </div>
  </section>

  <section class="about" id="about">
    <div class="wrap">
      <div>
        <h2>เล่นเพื่อความสนุก</h2>
        <p>Sayma Cardshop เปิดให้ทุกคนมาเล่นการ์ดเพื่อความสนุก ไม่ได้มีไว้เพื่อสร้างรายได้ ถ้าคิดจะรวยจากการ์ด ต้องยอมรับความเสี่ยงด้วยนะ</p>
      </div>
      <blockquote>“Open for play, play for fun.”
        <small>High risk, high return</small>
      </blockquote>
    </div>
  </section>

  <section class="contact" id="contact">
    <div class="wrap">
      <h2>แวะมาหาเราได้</h2>
      <p class="sub">เปิดทุกวัน 10:00–22:00</p>
      <div class="row">
        <!-- เปลี่ยนลิงก์ # เป็นลิงก์จริงของร้าน -->
        <a href="#">LINE</a>
        <a href="#">Facebook</a>
        <a href="#">แผนที่ร้าน</a>
        <a href="#">โทรหาเรา</a>
      </div>
    </div>
  </section>
</main>

<footer>© Saymacardshop · play card for fun</footer>

<script>
/* ===== แก้ไขสินค้าตรงนี้ =====
   img: ใส่ลิงก์รูปสินค้า (เช่น URL รูปที่อัปโหลดไว้) ถ้าเว้นว่างจะแสดงเป็นแผ่นสีแทน */
const PRODUCTS = [
  {name:"Buddyfight Trial Deck", game:"Buddyfight", price:"150 บาท", img:"", c:"#E0452B,#FF8A3D"},
  {name:"Vanguard Structure Deck D", game:"Vanguard", price:"99 บาท", img:"", c:"#5A2A9E,#1B1B4B"},
  {name:"Vanguard DZ Special Series", game:"Vanguard", price:"899 บาท", img:"", c:"#1B4FD8,#27B5E8"},
  {name:"Yu-Gi-Oh! Collector Box", game:"Yu-Gi-Oh!", price:"5,000 บาท / กล่อง", img:"", c:"#8E1B2E,#D8402F"},
  {name:"Pokémon Booster Pack", game:"Pokémon", price:"สอบถามราคา", img:"", c:"#F2B705,#FF8A00", ask:true}
];

const games = ["ทั้งหมด", ...new Set(PRODUCTS.map(p => p.game))];
const filters = document.getElementById("filters"), grid = document.getElementById("grid");

function render(game){
  grid.innerHTML = "";
  PRODUCTS.filter(p => game === "ทั้งหมด" || p.game === game).forEach(p => {
    const el = document.createElement("article");
    el.className = "card";
    const [a,b] = p.c.split(",");
    el.innerHTML =
      '<div class="thumb" style="background:linear-gradient(160deg,'+a+','+b+')">' +
      (p.img ? '<img src="'+p.img+'" alt="'+p.name+'">' : p.game) + '</div>' +
      '<div class="info"><h3>'+p.name+'</h3><span class="price'+(p.ask?' ask':'')+'">'+p.price+'</span></div>';
    grid.appendChild(el);
  });
}
games.forEach((g,i) => {
  const b = document.createElement("button");
  b.className = "chip"; b.textContent = g; b.setAttribute("aria-pressed", i === 0);
  b.onclick = () => {
    filters.querySelectorAll(".chip").forEach(x => x.setAttribute("aria-pressed", x === b));
    render(g);
  };
  filters.appendChild(b);
});
render("ทั้งหมด");

/* สถานะเปิด/ปิด ตามเวลาไทย */
(function(){
  const h = +new Intl.DateTimeFormat("en-GB",{hour:"numeric",hour12:false,timeZone:"Asia/Bangkok"}).format(new Date());
  const open = h >= 10 && h < 22;
  document.getElementById("status").classList.toggle("open", open);
  document.getElementById("statusText").textContent = open ? "เปิดอยู่ตอนนี้ · ถึง 22:00" : "ปิดอยู่ · เปิด 10:00";
})();
</script>
</body>
</html>