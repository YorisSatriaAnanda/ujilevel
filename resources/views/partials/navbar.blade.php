<header id="navbar">
<nav>
<div class="logo">
<img src="{{ asset('images/logo.png') }}" alt="Mekarjaya Logo">MEKARJAYA
</div>
<div>
<a href="#home">Home</a>
<a href="#about">About</a>
<a href="#vision">Vision</a>
<a href="#menu">Menu</a>
<a href="#contact">Contact</a>
</div>
</nav>
</header>
<script>
const navbar=document.getElementById('navbar');
window.addEventListener('scroll',()=>{navbar.classList.toggle('scrolled',window.scrollY>60)});
</script>