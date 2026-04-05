@extends('layouts.app') 

@section('title', 'Mensaje')

@section('content')

<div class="container">
    <h1>ASHDAY_Recetas 🍽️</h1>
    <h4>Creadoras: Ashlley Alejandra Castro y Dayana Lizeth Cuaran</h4>

    <hr>

    {{-- Mensaje de éxito --}}
    @if(session('success'))
        <div style="color: rgb(233, 156, 207);">
            {{ session('success') }}
        </div>
    @endif

    {{-- Formulario --}}
    <h2>Enviar Mensaje 📩</h2>

    <form action="{{ url('/mensajes') }}" method="POST">
        @csrf

        <div>
            <label>Nombre:</label><br>
            <input type="text" name="nombre" required>
        </div>

        <br>

        <div>
            <label>Correo:</label><br>
            <input type="email" name="correo" required>
        </div>

        <br>

        <div>
            <label>Mensaje:</label><br>
            <textarea name="mensaje" rows="4" required></textarea>
        </div>

        <br>

        <button type="submit">Enviar</button>
    </form>

    <hr>

    {{-- Lista de mensajes --}}
    <h2>Mensajes Recibidos 📨</h2>

    @forelse($mensajes as $mensaje)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <strong>{{ $mensaje->nombre }}</strong> ({{ $mensaje->correo }})
            <p>{{ $mensaje->mensaje }}</p>
        </div>
    @empty
        <p>No hay mensajes aún.</p>
    @endforelse

</div>

@endsection