<!DOCTYPE html>

<html lang="es">
<head>
<meta charset="UTF-8">
<title>@yield('title') | ASHDAY Recetas</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Fuente moderna -->

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

/* ----------- ESTILO GENERAL ----------- */

body{
background:#fafafa;
font-family:'Poppins', sans-serif;
color:#444;
}

/* ----------- NAVBAR ----------- */

.navbar{
background:white;
box-shadow:0px 2px 10px rgba(0,0,0,0.05);
padding:12px 0;
}

.navbar-brand{
font-weight:700;
font-size:22px;
color:#E60023 !important;
letter-spacing:1px;
}

/* Links del menú */

.nav-link{
font-weight:500;
margin-left:15px;
color:#555 !important;
transition:all .3s ease;
}

/* efecto tipo pinterest */

.nav-link:hover{
color:#E60023 !important;
transform:scale(1.05);
}

/* ----------- CONTENEDOR ----------- */

.container{
max-width:1200px;
}

/* ----------- TARJETAS ----------- */

.card{
border:none;
border-radius:20px;
overflow:hidden;
background:white;
box-shadow:0px 8px 20px rgba(0,0,0,0.08);
transition:all .3s ease;
}

/* animación al pasar el mouse */

.card:hover{
transform:translateY(-8px);
box-shadow:0px 12px 25px rgba(0,0,0,0.15);
}

/* ----------- BOTONES ----------- */

.btn-receta{
background:#E60023;
color:white;
border:none;
border-radius:25px;
padding:8px 18px;
transition:.3s;
}

.btn-receta:hover{
background:#c4001d;
}

/* ----------- FOOTER ----------- */

footer{
background:white;
border-top:1px solid #eee;
margin-top:60px;
padding:25px;
font-size:14px;
}

footer p{
margin:3px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg">
<div class="container">

<a class="navbar-brand" href="{{ route('inicio') }}">
🍓 ASHDAY Recetas
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link" href="{{ route('inicio') }}">Inicio</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('menu') }}">Recetas</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('videos') }}">Videos</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('nosotros') }}">Nosotros</a>
</li>

<li class="nav-item">
<a class="nav-link" href="{{ route('contacto') }}">Contacto</a>
</li>

</ul>

</div>

</div>
</nav>

<!-- CONTENIDO -->

<div class="container py-5">

@yield('content')

</div>

<!-- FOOTER -->

<footer class="text-center">

<p><strong>🍰 ASHDAY Recetas</strong></p>
<p>Proyecto académico - Programación Avanzada 2026</p>
<p>Creado por Ashlley Alejandra Castro y Dayana Liseth Cuaran</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>