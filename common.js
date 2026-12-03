/* ส่วนที่ใช้ร่วมกันทุกหน้า: เมนู โลโก้ ส่วนติดต่อ ท้ายเว็บ (แก้เมนูที่ NAV ที่เดียว) */
const NAV = [["index.html","หน้าแรก","home"],["auction.html","ประมูล","auction"],["buy.html","รับซื้อการ์ด","buy"],["events.html","แข่งขัน","events"]];
const $ = id => document.getElementById(id);
const fmt = n => Number(n).toLocaleString("th-TH");
const esc = s => String(s ?? "").replace(/[&<>"]/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;"}[c]));

/* แผ่นรูป: ถ้าไม่มีรูปหรือรูปโหลดไม่ได้ จะเห็นแผ่นสีพร้อมชื่อแทน */
function thumb(img, label, c){
  const [a,b] = (c || "#1B4FD8,#27B5E8").split(",");
  return '<div class="thumb" style="background:linear-gradient(160deg,'+a+','+b+')">'+esc(label)+
    (img ? '<img src="'+esc(img)+'" alt="'+esc(label)+'" onerror="this.remove()">' : '')+'</div>';
}

/* เดือนปัจจุบัน (เวลาไทย) ถ้ายังไม่มีข้อมูลเดือนนั้น ใช้เดือนล่าสุดที่มี */
const keys = Object.keys(MONTHS).sort();
const _p = Object.fromEntries(new Intl.DateTimeFormat("en-US",{timeZone:"Asia/Bangkok",year:"numeric",month:"2-digit"}).formatToParts(new Date()).map(x=>[x.type,x.value]));
const nowKey = _p.year + "-" + _p.month;
const curKey = MONTHS[nowKey] ? nowKey : (keys.filter(k => k <= nowKey).pop() || keys[keys.length-1]);
const monthName = k => new Date(k+"-01T00:00:00Z").toLocaleDateString("th-TH",{month:"long",year:"numeric",timeZone:"UTC"});

/* ใส่เมนูด้านบนและส่วนติดต่อ/ท้ายเว็บ active = "home" | "auction" | "buy" | "events" */
function chrome(active){
  document.body.insertAdjacentHTML("afterbegin",
    '<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs><symbol id="logo" viewBox="0 0 64 64">'+
    '<rect x="6" y="10" width="30" height="42" rx="6" transform="rotate(-12 21 31)" fill="#27B5E8"/>'+
    '<rect x="26" y="10" width="30" height="42" rx="6" transform="rotate(12 41 31)" fill="#FF9A1F"/>'+
    '<rect x="16" y="8" width="32" height="46" rx="7" fill="#1B4FD8" stroke="#fff" stroke-width="2.5"/>'+
    '<path d="M38 22c-3-3-12-2-12 3 0 6 12 4 12 10 0 5-9 6-13 2" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round"/></symbol></defs></svg>'+
    '<header><div class="wrap bar"><a class="brand" href="index.html" aria-label="'+esc(SHOP.name)+'"><svg width="40" height="40"><use href="#logo"/></svg><span>sayma<b>card</b>shop</span></a>'+
    '<nav>'+NAV.map(n => '<a href="'+n[0]+'"'+(n[2]===active?' class="on" aria-current="page"':'')+'>'+n[1]+'</a>').join("")+'</nav></div></header>');
  const links = (SHOP.mapUrl ? '<a href="'+esc(SHOP.mapUrl)+'" target="_blank" rel="noopener">แผนที่ร้าน</a>' : "") +
    SHOP.contacts.map(c => { const t = '<small>'+esc(c.label)+'</small>'+esc(c.text);
      return c.url ? '<a href="'+esc(c.url)+'" target="_blank" rel="noopener">'+t+'</a>' : '<span>'+t+'</span>'; }).join("");
  document.body.insertAdjacentHTML("beforeend",
    '<section class="contact s"><div class="wrap"><h2>แวะมาหาเราได้</h2><p class="sub">'+esc(SHOP.place)+' · '+esc(SHOP.hours)+'</p><div class="crow">'+links+'</div></div></section>'+
    '<footer>© Saymacardshop · play card for fun</footer>');
}