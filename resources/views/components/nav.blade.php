<nav class="bg-blue-800 text-white">
    <div class="container mx-auto flex gap-6 p-4">
        <a href="{{ route('accueil') }}" class="hover:underline {{ request()->routeIs('accueil') ? 'font-bold' : '' }}">
            Accueil
        </a>
        <a href="{{ route('presentation') }}" class="hover:underline {{ request()->routeIs('presentation') ? 'font-bold' : '' }}">
            Présentation
        </a>
        <a href="{{ route('contact') }}" class="hover:underline {{ request()->routeIs('contact') ? 'font-bold' : '' }}">
            Contact
        </a>
    </div>
</nav>
