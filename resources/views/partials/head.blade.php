<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Mekarjaya Coffee</title>


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">


<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Poppins',sans-serif;color:#333;scroll-behavior:smooth}
a{text-decoration:none}


header{position:fixed;top:0;left:0;width:100%;padding:22px 70px;z-index:1000;background:transparent;transition:.4s}
header.scrolled{background:rgba(120,20,20,.95);padding:14px 70px;box-shadow:0 6px 20px rgba(0,0,0,.15)}
nav{display:flex;justify-content:space-between;align-items:center}
.logo{display:flex;align-items:center;gap:10px;color:#fff;font-weight:600}
.logo img{height:36px}
nav a{color:#fff;margin-left:28px;font-size:14px}


.hero{min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;color:#fff;background:linear-gradient(to right,rgba(90,50,30,.95),rgba(90,50,30,.6)),url('{{ asset('images/coffee-bg.jpg') }}') right center/cover no-repeat}
.hero-content{max-width:900px;animation:fadeUp 1.2s ease}
.hero h1{font-size:72px;font-weight:400;margin-bottom:24px}
.hero p{max-width:600px;margin:0 auto 40px;line-height:1.8}
.btn{background:#e7dfd8;color:#5a1f14;padding:14px 38px;border-radius:30px;font-weight:500;display:inline-block}


section{padding:120px 70px}
.about{display:grid;grid-template-columns:1fr 1.2fr;gap:60px;align-items:center}
.about img{width:100%;border-radius:20px}


.vision{background:#fafafa;text-align:center}
.vision-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px}
.vision-card{background:#fff;padding:30px;border-radius:16px;box-shadow:0 8px 25px rgba(0,0,0,.08)}


.menu h2{text-align:center;color:#7a0d0d;margin-bottom:30px}
.tabs{display:flex;justify-content:center;gap:12px;margin-bottom:40px}
.tabs button{padding:10px 22px;border-radius:30px;border:none;background:#7a0d0d;color:#fff;cursor:pointer}
.menu-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:26px}
.card{background:#fff;padding:26px;border-radius:18px;text-align:center;box-shadow:0 10px 30px rgba(0,0,0,.08)}
.card img{width:90px;margin-bottom:14px}


.map iframe{width:100%;height:400px;border:none;border-radius:20px}
footer{background:#000;color:#fff;text-align:center;padding:40px}


@keyframes fadeUp{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:none}}


@media(max-width:768px){section{padding:90px 30px}.hero h1{font-size:44px}.about{grid-template-columns:1fr}}
</style>