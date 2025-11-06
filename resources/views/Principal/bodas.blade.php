@extends('layouts.app')

@section('title', 'Bodas - Happy Planner')

@section('content')
<h2 class="text-4xl font-serif text-center text-[#B48989] mb-6">
    Nuestras Bodas
</h2>

<p class="text-gray-700 text-center max-w-3xl mx-auto mb-12 leading-relaxed">
    En Happy Planner creemos que una boda no es solo un evento: es un momento único que marca el inicio de una nueva etapa.
    <br><br>
    Nos encargamos de que cada boda sea tan especial como las personas que la protagonizan.
</p>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
    <img src="{{ asset('imagenes/boda1.png') }}" class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image">
    <img src="{{ asset('imagenes/boda2.png') }}" class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image">
    <img src="{{ asset('imagenes/boda3.png') }}" class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image">
    <img src="{{ asset('imagenes/boda4.png') }}" class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image">
    <img src="{{ asset('imagenes/boda5.png') }}" class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image">
    <img src="{{ asset('imagenes/boda6.png') }}" class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image">
</div>

<div class="text-center mt-12 max-w-3xl mx-auto text-gray-700 leading-relaxed">
    <h3 class="text-2xl font-serif text-[#B48989] mb-4">
        Creamos momentos que duran toda la vida
    </h3>
    <p>
        Nuestro equipo de expertos trabaja contigo para diseñar la boda de tus sueños.
        <br><br>
        Nos apasiona crear ambientes mágicos donde cada pareja pueda disfrutar de su gran día sin preocupaciones.
    </p>

    <p class="mt-8 text-[#B48989] font-semibold text-lg">
        ¿Lista para hacer realidad tu historia de amor?<br>
        <a href="{{ url('/registro') }}" class="underline hover:text-gray-700">
            Contáctanos y empieza a planear tu boda perfecta.
        </a>
    </p>
</div>
@endsection
