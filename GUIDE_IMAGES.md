# Guide d'ajout des images pour CineHub

## 📁 Structure des dossiers d'images

Les images doivent être placées dans le dossier `public/images/` :

```
public/images/
├── films/          # Images principales des films
├── posters/        # Affiches de films (format portrait 2:3)
└── banners/        # Bannières (format paysage 16:9)
```

## 🖼️ Formats recommandés

### Affiches de films (posters)
- **Format** : Portrait (2:3)
- **Dimensions recommandées** : 600x900px ou 800x1200px
- **Format de fichier** : JPG, WebP ou PNG
- **Nom de fichier** : `{id_film}.jpg` (exemple: `1.jpg`, `2.jpg`)

### Bannières
- **Format** : Paysage (16:9)
- **Dimensions recommandées** : 1920x1080px
- **Format de fichier** : JPG ou WebP
- **Nom de fichier** : `{id_film}-banner.jpg`

## 🔧 Modification des vues pour afficher les images

### 1. Modifier `film-card.blade.php`

Remplacer la section du placeholder SVG par :

```blade
<!-- Dans resources/views/components/film-card.blade.php -->
@if($film->poster_path)
    <img src="{{ asset('images/posters/' . $film->poster_path) }}" 
         alt="{{ $film->titre }}"
         class="absolute inset-0 w-full h-full object-cover">
@else
    <!-- Placeholder SVG actuel -->
    <div class="absolute inset-0 bg-gradient-to-br from-gray-700 to-gray-900 flex items-center justify-center">
        <svg class="w-16 h-16 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"/>
        </svg>
    </div>
@endif
```

### 2. Ajouter une colonne à la table films

Si vous voulez stocker le chemin des images en base de données :

```bash
php artisan make:migration add_poster_path_to_films_table
```

Dans la migration :

```php
public function up()
{
    Schema::table('films', function (Blueprint $table) {
        $table->string('poster_path')->nullable();
        $table->string('banner_path')->nullable();
    });
}
```

Puis exécuter :

```bash
php artisan migrate
```

### 3. Mise à jour du modèle Film

Ajouter les champs dans `app/Models/Film.php` :

```php
protected $fillable = [
    'titre',
    'synopsis',
    'date_sortie',
    'duree',
    'note',
    'poster_path',
    'banner_path',
];
```

## 📥 Sources d'images

### Options gratuites :
- **Unsplash** : https://unsplash.com/s/photos/movie-poster
- **Pexels** : https://www.pexels.com/search/cinema/
- **Pixabay** : https://pixabay.com/images/search/movie/

### APIs de films (nécessite une clé API) :
- **TMDB (The Movie Database)** : https://www.themoviedb.org/settings/api
  - Images haute qualité
  - Base de données complète
  - API gratuite

- **OMDb API** : http://www.omdbapi.com/
  - Simple à utiliser
  - Données IMDb

## 🚀 Exemple d'utilisation avec TMDB

```php
// Dans votre controller ou seeder
$tmdbImageBase = 'https://image.tmdb.org/t/p/w500';
$posterPath = '/path/from/tmdb.jpg';
$fullImageUrl = $tmdbImageBase . $posterPath;

// Télécharger et sauvegarder localement
$imageContent = file_get_contents($fullImageUrl);
file_put_contents(public_path('images/posters/1.jpg'), $imageContent);
```

## 📝 Exemple de seeder avec images

```php
// database/seeders/FilmSeeder.php
public function run()
{
    $films = [
        [
            'titre' => 'Solo: A Star Wars Story',
            'synopsis' => '...',
            'date_sortie' => '2018-05-10',
            'duree' => 135,
            'note' => 3.5,
            'poster_path' => 'solo.jpg',
        ],
        // ... autres films
    ];

    foreach ($films as $film) {
        Film::create($film);
    }
}
```

## 🎨 Optimisation des images

Pour de meilleures performances :

```bash
# Installer un package d'optimisation d'images
composer require intervention/image

# Ou utiliser des outils en ligne de commande
# ImageMagick
convert input.jpg -resize 600x900 -quality 85 output.jpg

# WebP (format moderne, plus léger)
cwebp -q 80 input.jpg -o output.webp
```

## ✅ Checklist

- [ ] Créer les dossiers d'images
- [ ] Télécharger ou générer les images
- [ ] Ajouter les colonnes en base de données (optionnel)
- [ ] Modifier les vues pour afficher les images
- [ ] Optimiser les images pour le web
- [ ] Tester l'affichage sur différents écrans
