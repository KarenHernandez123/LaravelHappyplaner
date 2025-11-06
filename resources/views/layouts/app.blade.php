<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Happy Planner')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('Imagenes/icono.png') }}" type="image/png">
    <style>
        .lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 100;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .lightbox.active {
            visibility: visible;
            opacity: 1;
        }
        .lightbox img {
            max-width: 90%;
            max-height: 80%;
            border-radius: 1rem;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.4);
        }
        .lightbox-close {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            font-size: 2rem;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }
        .lightbox-close:hover {
            color: #e8d1d2;
        }
    </style>
</head>

<body class="@yield('body-class', 'bg-white text-gray-800 font-sans')">

    {{-- Navbar --}}
    @include('partials.nav')

    {{-- Contenido dinámico --}}
    <main class="max-w-6xl mx-auto px-6 py-16 mt-28">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-[#B48989] text-center py-6 text-white mt-16">
        <p>2025 Happy Planner. Todos los derechos reservados.</p>
    </footer>

    <div class="lightbox" id="lightbox">
        <span class="lightbox-close" id="lightboxClose">&times;</span>
        <img src="" alt="Vista ampliada" id="lightboxImg">
    </div>

    <script>
        const images = document.querySelectorAll(".lightbox-image");
        const lightbox = document.getElementById("lightbox");
        const lightboxImg = document.getElementById("lightboxImg");
        const lightboxClose = document.getElementById("lightboxClose");

        images.forEach((img) => {
            img.addEventListener("click", () => {
                lightbox.classList.add("active");
                lightboxImg.src = img.src;
            });
        });

        lightboxClose.addEventListener("click", () => {
            lightbox.classList.remove("active");
        });

        lightbox.addEventListener("click", (e) => {
            if (e.target === lightbox) {
                lightbox.classList.remove("active");
            }
        });
    </script>
</body>
</html>
