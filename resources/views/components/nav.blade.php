<nav class="bg-blue-800 text-white">
    <div class="container mx-auto flex gap-6 p-4">
        <a href="{{ route('home') }}" class="hover:underline {{ request()->routeIs('home') ? 'font-bold' : '' }}">
            Accueil
        </a>
        <a href="{{ route('about') }}" class="hover:underline {{ request()->routeIs('about') ? 'font-bold' : '' }}">
            Présentation
        </a>
        <a href="{{ route('contact') }}" class="hover:underline {{ request()->routeIs('contact') ? 'font-bold' : '' }}">
            Contact
        </a>
        <a href="{{ route('films.index') }}" class="hover:underline {{ request()->routeIs('index') ? 'font-bold' : '' }}">
            Films
        </a>
    </div>
</nav>
