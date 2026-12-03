/* =====================================================
   ไฟล์นี้คือที่เดียวที่ต้องแก้ ไม่ต้องแตะ index.html
   - รูป: อัปโหลดเข้าโฟลเดอร์ images ใน GitHub แล้วใส่ชื่อไฟล์ เช่น "images/dec-auction.jpg"
   - เว้นรูปว่าง "" ได้ จะแสดงเป็นแผ่นสีแทน
   - ทุกเดือน: คัดลอกบล็อกเดือนล่าสุดใน MONTHS ไปวางต่อ แล้วเปลี่ยนรูปกับข้อความ
     เว็บจะสลับไปใช้ข้อมูลเดือนใหม่ให้เอง (ดูจากเดือนปัจจุบัน เวลาไทย)
   ===================================================== */

const SHOP = {
  name: "Saymacardshop",
  hours: "เปิดทุกวัน 10:00–22:00",
  place: "บิ๊กซี ศรีมหาโพธิ",
  mapUrl: "",                       // ใส่ลิงก์ Google Maps ของร้าน
  contacts: [
    {label: "Email",  text: "saymacardshop@gmail.com", url: "mailto:saymacardshop@gmail.com"},
    {label: "IG",     text: "saymaaraicardshop",       url: "https://instagram.com/saymaaraicardshop"},
    {label: "FB",     text: "saypaihaicard game",      url: ""},   // ใส่ลิงก์เพจ Facebook
    {label: "TikTok", text: "saymalew card shop",      url: ""}    // ใส่ลิงก์ TikTok
  ]
};

/* สินค้าหน้าแรก */
const PRODUCTS = [
  {name:"Buddyfight Trial Deck",     game:"Buddyfight", price:"150 บาท",           img:"", c:"#E0452B,#FF8A3D"},
  {name:"Vanguard Structure Deck D", game:"Vanguard",   price:"99 บาท",            img:"", c:"#5A2A9E,#1B1B4B"},
  {name:"Vanguard DZ Special Series",game:"Vanguard",   price:"899 บาท",           img:"", c:"#1B4FD8,#27B5E8"},
  {name:"Yu-Gi-Oh! Collector Box",   game:"Yu-Gi-Oh!",  price:"5,000 บาท / กล่อง", img:"", c:"#8E1B2E,#D8402F"},
  {name:"Pokémon Booster Pack",      game:"Pokémon",    price:"สอบถามราคา",        img:"", c:"#F2B705,#FF8A00", ask:true}
];

/* รับซื้อการ์ด: ร้านรับซื้อต่ำกว่าราคาตลาดกี่ % และขายสูงกว่ากี่ % */
const BUY = {below: 15, above: 10};

/* ตารางแข่งขัน (ค่าสมัครต่อรายการ) ตรวจเวลาและวันอีกครั้ง */
const EVENTS = {
  fee: 100,
  note: "ค่าสมัคร 100 บาท ต่อชื่อรายการ",
  schedule: [
    {day: "วันจันทร์", game: "Vanguard",   time: "12:00–17:00", img: "images/ev-vanguard.jpg",   c: "#5A2A9E,#E0452B"},
    {day: "วันพุธ",    game: "Pokémon",    time: "12:00–15:00", img: "images/ev-pokemon.jpg",    c: "#2E9E5A,#8FD16B"},
    {day: "วันศุกร์",  game: "Buddyfight", time: "13:00–20:00", img: "images/ev-buddyfight.jpg", c: "#E0452B,#FF8A3D"}
  ]
};

/* ข้อมูลรายเดือน: คีย์คือ "ปี-เดือน" (ปี ค.ศ.) */
const MONTHS = {
  "2026-12": {
    auction: {
      title: "Dragon Master Magia",
      img: "images/dec-auction.jpg",
      start: 100000,            // ราคาเปิด (บาท)
      current: 160000,          // ราคานำตอนนี้ (บาท)
      endsAt: "",               // เวลาจบ เช่น "2026-12-31T22:00:00+07:00" เว้นว่างได้
      rules: [
        "บิดครั้งละเท่าไหร่ก็ได้ แต่ต้องลงท้ายด้วยเลข 0",
        "จ่ายหลังจบประมูลไม่เกิน 24 ชั่วโมง"
      ]
    },
    prizes: [
      {game: "Vanguard",   title: "รางวัลที่ 1", text: "รางวัล Vanguard ของเดือนนี้",   img: "images/dec-prize-vanguard.jpg",   c: "#5A2A9E,#E0452B"},
      {game: "Pokémon",    title: "รางวัลที่ 1", text: "รางวัล Pokémon ของเดือนนี้",    img: "images/dec-prize-pokemon.jpg",    c: "#2E9E5A,#8FD16B"},
      {game: "Buddyfight", title: "รางวัลที่ 1", text: "รางวัล Buddyfight ของเดือนนี้", img: "images/dec-prize-buddyfight.jpg", c: "#E0452B,#FF8A3D"}
    ]
  }
  /* เดือนหน้า: คัดลอกบล็อกด้านบนมาวางต่อ (อย่าลืมใส่ , คั่น) แล้วเปลี่ยนเป็น "2027-01": { ... } */
};