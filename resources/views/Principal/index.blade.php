@extends('layouts.app')

@section('title', 'Inicio - Happy Planner')
@section('body-class', 'bg-[#E8D1D2] text-gray-800 font-sans')


@section('content')
 <main class="flex flex-col items-center text-center  mb-20 px-4">
      <h2 class="text-4xl md:text-5xl font-serif mb-6 text-[#B48989]">
        Todo lo que buscas para tu evento lo encontrarás aquí...
      </h2>
      <p class="text-gray-700 mb-12 max-w-xl">
        Bodas, XV años y fiestas infantiles planeadas con amor, estilo y
        atención a cada detalle.
      </p>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="flex flex-col items-center">
          <img
            src="imagenes/boda.png"
            alt="Boda"
            class="rounded-2xl shadow-lg hover:scale-105 transition w-72 h-56 object-cover"
          />
          <p class="mt-4 text-[#B48989] font-semibold">Bodas</p>
          <a
            href="bodas"
            class="mt-2 text-[#B48989] hover:text-gray-700 transition text-sm flex items-center gap-1"
          >
            Ver más <span>➜</span>
          </a>
        </div>

        <!-- XV -->
        <div class="flex flex-col items-center">
          <img
            src="imagenes/XV.png"
            alt="XV Años"
            class="rounded-2xl shadow-lg hover:scale-105 transition w-72 h-56 object-cover"
          />
          <p class="mt-4 text-[#B48989] font-semibold">XV Años</p>
          <a
            href="xv"
            class="mt-2 text-[#B48989] hover:text-gray-700 transition text-sm flex items-center gap-1"
          >
            Ver más <span>➜</span>
          </a>
        </div>

        <div class="flex flex-col items-center">
          <img
            src="imagenes/Infan.png"
            alt="Fiestas Infantiles"
            class="rounded-2xl shadow-lg hover:scale-105 transition w-72 h-56 object-cover"
          />
          <p class="mt-4 text-[#B48989] font-semibold">Fiestas Infantiles</p>
          <a
            href="infantiles"
            class="mt-2 text-[#B48989] hover:text-gray-700 transition text-sm flex items-center gap-1"
          >
            Ver más <span>➜</span>
          </a>
        </div>
      </div>
    </main>

@endsection
