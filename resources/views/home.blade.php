@extends('layouts.app')


@section('content')
<section class="hero" id="home">
<div class="hero-content">
<h1>Mekarjaya,<br>Just for you!</h1>
<p>Mekar Jaya Coffee menyajikan kopi berkualitas dengan suasana nyaman dan minimalis.</p>
<a href="#menu" class="btn">Order Now</a>
</div>
</section>


<section class="about" id="about">
<img src="{{ asset('images/about.jpg') }}">
<div>
<h2>About Us</h2>
<p>Mekar Jaya Coffee adalah UMKM coffee shop yang menghadirkan kopi berkualitas dengan cita rasa khas Indonesia.</p>
</div>
</section>


<section class="vision" id="vision">
<h2>Vision & Mission</h2>
<div class="vision-grid">
<div class="vision-card"><h4>Vision</h4><p>Menjadi coffee shop UMKM pilihan utama.</p></div>
<div class="vision-card"><h4>Mission</h4><p>Menyajikan kopi terbaik dengan pelayanan ramah.</p></div>
</div>
</section>


<section class="menu" id="menu">
<h2>Our Menu</h2>
<div class="tabs">
<button onclick="filterMenu('all')">All</button>
<button onclick="filterMenu('susu')">Kopi Susu</button>
<button onclick="filterMenu('hitam')">Kopi Hitam</button>
</div>
<div class="menu-grid">
<div class="card susu"><img src="{{ asset('images/coffee.png') }}"><h4>Es Kopi Susu</h4></div>
<div class="card hitam"><img src="{{ asset('images/coffee.png') }}"><h4>Americano</h4></div>
</div>
</section>


<section class="map" id="contact">
<iframe src="https://www.google.com/maps?q=Jakarta&output=embed"></iframe>
</section>


<script>
function filterMenu(type){document.querySelectorAll('.card').forEach(c=>{c.style.display=(type==='all'||c.classList.contains(type))?'block':'none'})}
</script>
@endsection