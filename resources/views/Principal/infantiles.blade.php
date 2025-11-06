@extends('layouts.app')

@section('title', 'Fiestas Infantiles - Happy Planner')
@section('body-class', 'bg-[#E8FAF9] text-gray-800 font-sans')

@section('content')
<main
      class="max-w-7xl mx-auto px-6 py-20  grid md:grid-cols-2 gap-12 items-center"
    >
      <div class="order-1 md:order-1 grid grid-cols-2 gap-4">
        <img
          src="Imagenes/infantil1.png"
          alt="Fiesta 1"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
        <img
          src="Imagenes/infantil4.png"
          alt="Fiesta 2"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
        <img
          src="Imagenes/infantil3.png"
          alt="Fiesta 3"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
        <img
          src="Imagenes/infantil2.png"
          alt="Fiesta 4"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
      </div>

      <div class="order-2 md:order-2 text-gray-700 leading-relaxed">
        <h2 class="text-4xl font-serif text-[#B48989] mb-6">
          Fiestas Infantiles
        </h2>
        <p class="mb-6">
          En Happy Planner hacemos que los sueños de los más pequeños se
          conviertan en aventuras llenas de diversión, colores y magia.
        </p>
        <p class="mb-6">
          Creamos ambientes temáticos, llenos de juegos, decoración creativa y
          actividades que harán que cada niño viva un día inolvidable.
        </p>
        <p class="mb-8">
          Cada fiesta es diseñada con amor y alegría, pensando en la sonrisa y
          felicidad de tu hijo.
        </p>
        <a
          href="registro"
          class="bg-[#B48989] text-white px-6 py-2 rounded-full font-medium hover:bg-[#] transition"
        >
          Planea la fiesta perfecta
        </a>
      </div>
    </main>

    <section class="relative left-1/2 right-1/2 -mx-[50vw] w-screen bg-[#E8D1D2]/40 py-12 text-center">
  <h3 class="text-2xl font-serif text-[#B48989] mb-4">
    ¡Momentos mágicos que se recuerdan para siempre!
  </h3>
  <p class="text-gray-700 max-w-3xl mx-auto leading-relaxed">
    Nuestro equipo acompaña cada paso: decoración, actividades, pasteles
    temáticos y entretenimiento.
    <br /><br />
    Con Happy Planner, cada fiesta infantil se convierte en una experiencia
    inolvidable llena de diversión, risas y alegría.
    <br /><br />
    ¡Porque cada niño merece una celebración mágica!
  </p>
</section>

@endsection
