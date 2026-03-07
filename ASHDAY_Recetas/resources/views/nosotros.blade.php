@extends('layouts.app')

@section('title', 'Nosotros')

@section('content')

<h2 class="text-center mb-4">👩‍🍳 Sobre ASHDAY Recetas</h2>

<p class="text-center fs-5">
En <strong>ASHDAY Recetas</strong> compartimos deliciosas ideas de cocina,
recetas fáciles y consejos gastronómicos para que cualquier persona pueda
disfrutar preparando platos increíbles desde casa.
</p>

<p class="text-center">
Nuestra página busca inspirar a los amantes de la cocina con contenido
didáctico, creativo y lleno de sabor.
</p>

<hr class="my-5">

<h3 class="text-center mb-4">📩 Formulario de PQRS</h3>

<div class="row justify-content-center">
    <div class="col-md-8">

```
    <div class="card shadow-lg p-4">

        <form>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombres</label>
                    <input type="text" class="form-control" placeholder="Ingresa tu nombre">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Apellidos</label>
                    <input type="text" class="form-control" placeholder="Ingresa tu apellido">
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Correo electrónico</label>
                <input type="email" class="form-control" placeholder="ejemplo@email.com">
            </div>

            <div class="mb-3">
                <label class="form-label">Tipo de solicitud</label>
                <select class="form-select">
                    <option>Petición</option>
                    <option>Queja</option>
                    <option>Reclamo</option>
                    <option>Sugerencia</option>
                    <option>Felicitación</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Mensaje</label>
                <textarea class="form-control" rows="4" placeholder="Escribe aquí tu mensaje"></textarea>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox">
                <label class="form-check-label">
                    Acepto los términos y condiciones
                </label>
            </div>

            <button type="submit" class="btn btn-success w-100">
                📤 Enviar mensaje
            </button>

        </form>

        <small class="text-muted mt-3 d-block text-center">
            Tu opinión es muy importante para mejorar nuestras recetas y contenido.
        </small>

    </div>
</div>
```

</div>

<hr class="mt-5">

<div class="text-center">
<h5>👩‍💻 Proyecto creado por</h5>
<p><strong>Ashlley Alejandra Castro</strong></p>
<p><strong>Dayana Liseth Cuaran</strong></p>
</div>

@endsection