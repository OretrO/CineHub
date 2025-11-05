# Design TEATV - CineHub

## 🎨 Description du Design

Le site CineHub a été redesigné avec un style inspiré de TEATV, offrant une expérience utilisateur moderne et immersive avec un thème sombre.

## 🌟 Caractéristiques principales

### Layout
- **Sidebar fixe** (256px de largeur) - Navigation principale avec logo et menu
- **Header sticky** - Barre de recherche et options utilisateur
- **Zone de contenu principale** - Affichage des films et séries en grille responsive

### Couleurs
- **Fond principal** : `bg-gray-900` (#111827)
- **Sidebar** : `bg-gray-950` (#030712)
- **Cards** : `bg-gray-800` (#1F2937)
- **Accent primaire** : `pink-600` (#DB2777)
- **Accent secondaire** : `purple-600` (#9333EA)
- **Texte principal** : `text-gray-100`
- **Texte secondaire** : `text-gray-400`

### Composants

#### Sidebar Navigation
- Logo avec icône
- Menu items avec icônes SVG
- États hover et actif
- Séparation visuelle entre sections

#### Header
- Barre de recherche avec icône
- Icônes de notification et paramètres
- Avatar utilisateur

#### Grilles de Films/Séries
- Responsive grid (2-6 colonnes selon la taille d'écran)
- Cards avec ratio 2:3
- Badges de note (pourcentage rouge)
- Badge de durée
- Effet hover avec overlay sombre
- Bouton play au hover
- Synopsis visible au hover

## 📁 Structure des Fichiers Modifiés

```
resources/views/
├── layouts/
│   └── app.blade.php           # Layout principal avec sidebar + header
├── components/
│   ├── nav.blade.php           # Sidebar navigation
│   ├── header.blade.php        # Top header avec recherche
│   └── film-card.blade.php     # Card de film stylisée
├── home.blade.php              # Page d'accueil (Discover)
├── films/
│   └── index.blade.php         # Catalogue de films
├── about.blade.php             # Page À propos
└── contact.blade.php           # Page Contact
```

## 🖼️ Images

Pour ajouter les images des films, placez-les dans :
```
public/images/films/
```

Puis modifiez les cards pour afficher les images au lieu des placeholders SVG.

## 🎯 Responsive Design

- **Mobile** : 2 colonnes
- **Tablet (md)** : 3 colonnes
- **Desktop (lg)** : 4 colonnes
- **Large Desktop (xl)** : 5 colonnes
- **Extra Large (2xl)** : 6 colonnes

## 🚀 Technologies Utilisées

- **Laravel Blade** - Templating
- **Tailwind CSS** - Styling (via CDN)
- **Google Fonts** - Inter font family
- **SVG Icons** - Icons intégrés

## 📝 Notes de Style

### Transitions
- Tous les hovers utilisent `transition-colors` ou `transition-all`
- Durée standard : 300ms
- Effet de transformation sur cards : `hover:-translate-y-0.5`

### Gradients
- Boutons CTA : `from-pink-600 to-purple-600`
- Stats cards : Différents gradients colorés
- Logo : `from-pink-500 to-red-600`

### Border Radius
- Cards : `rounded-xl` (12px)
- Boutons : `rounded-lg` (8px)
- Badges : `rounded` (4px)

## 🔄 Prochaines Étapes

1. Ajouter les vraies images de films
2. Implémenter le système de recherche fonctionnel
3. Ajouter les animations de chargement
4. Créer les pages de détails de films
5. Ajouter le mode responsive pour mobile avec sidebar collapsible
