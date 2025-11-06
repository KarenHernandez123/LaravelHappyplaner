@extends('layouts.app')

@section('title', 'XV Años - Happy Planner')
@section('body-class', 'bg-[#F3E5F5] text-gray-800 font-sans')

@section('content')

    <main
      class="max-w-7xl mx-auto px-6 py-20  grid md:grid-cols-2 gap-12 items-center"
    >
      <div class="text-gray-700 leading-relaxed">
        <h2 class="text-4xl font-serif text-[#B48989] mb-6">
          XV Años de Ensueño
        </h2>
        <p class="mb-6">
          En Happy Planner convertimos tu sueño en una noche mágica llena de
          luces, música y glamour. Tus XV son una celebración única y queremos
          que vivas una experiencia digna de una princesa moderna.
        </p>
        <p class="mb-6">
          Creamos ambientes elegantes con toques de fantasía, flores, brillos y
          colores que reflejan tu personalidad. Nos encargamos de todo para que
          tú solo disfrutes tu gran momento.
        </p>
        <p class="mb-8">
          Cada evento es diseñado con amor, creatividad y dedicación. Nos
          inspiran tus sueños y nos emociona hacerlos realidad.
        </p>
        <a
          href="registro"
          class="bg-[#B48989] text-white px-6 py-2 rounded-full font-medium hover:bg-[#a06d6d] transition"
        >
          Planea tus XV con nosotros
        </a>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <img
          src="Imagenes/xv4.png"
          alt="XV 1"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
        <img
          src="Imagenes/xv2.png"
          alt="XV 2"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
        <img
          src="Imagenes/xv1.png"
          alt="XV 3"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
        <img
          src="Imagenes/xv3.png"
          alt="XV 4"
          class="rounded-xl shadow-lg hover:scale-105 transition cursor-pointer lightbox-image"
        />
      </div>
    </main>

 <section class="relative left-1/2 right-1/2 -mx-[50vw] w-screen bg-[#E8D1D2]/40 py-12 text-center">
  <h3 class="text-2xl font-serif text-[#B48989] mb-4">
    ¡Haz que tu historia brille con estilo y elegancia!
  </h3>
  <p class="text-gray-700 max-w-3xl mx-auto leading-relaxed">
    Nuestro equipo te acompaña en cada paso: diseño del evento, maquillaje,
    fotografía, decoración y coreografía.
    <br /><br />
    Con Happy Planner, tu fiesta será recordada por su belleza, su magia y
    la sonrisa que tú llevarás ese día. <br /><br />
    ¡Porque cada princesa merece un cuento hecho realidad!
  </p>
</section>

@endsection
