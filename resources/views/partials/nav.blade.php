<header class="bg-[#B48989] flex justify-between items-center px-6 py-4 rounded-b-lg fixed top-0 left-0 w-full z-50 shadow-md">
    <div class="flex items-center space-x-2">
        <img src="{{ asset('imagenes/logoflor.png') }}" alt="Logo" class="w-8 h-8 rounded-xl">
        <h1 class="text-white text-lg font-serif tracking-wide">HAPPY PLANNER</h1>
    </div>

    <nav class="space-x-6 text-white font-medium">
        <a href="{{ url('/') }}" class="hover:underline">HOME</a>
        <a href="{{ url('/registro') }}" class="hover:underline">REGÍSTRATE</a>
        <a href="{{ url('/contacto') }}" class="hover:underline">CONTACTO</a>

    </nav>
</header>
