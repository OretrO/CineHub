@extends('layouts.layout')

@section('title', 'Contact')

@push('styles')
    <style>
        .contact-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 3rem;
        }

        .contact-header h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .contact-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 3rem;
        }

        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
        }

        .contact-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .contact-form h3 {
            color: #667eea;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            transition: transform 0.3s;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
        }

        .contact-info {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .contact-info h3 {
            color: #667eea;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .info-item {
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .info-item h4 {
            color: #667eea;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-item p {
            color: #666;
            line-height: 1.6;
        }

        .faq {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 2rem;
        }

        .faq h3 {
            color: #667eea;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .faq-item {
            margin-bottom: 1.5rem;
        }

        .faq-item h4 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .faq-item p {
            color: #666;
            line-height: 1.6;
        }
    </style>
@endpush

@section('content')
    <div class="contact-header">
        <h2>Contactez-nous</h2>
        <p>Nous sommes à votre écoute</p>
    </div>

    <div class="contact-container">
        <div class="contact-form">
            <h3>Envoyez-nous un message</h3>
            <form action="#" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Nom complet *</label>
                    <input type="text" id="name" name="name" required placeholder="Votre nom">
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" required placeholder="votre.email@exemple.com">
                </div>

                <div class="form-group">
                    <label for="subject">Sujet *</label>
                    <select id="subject" name="subject" required>
                        <option value="">Choisissez un sujet</option>
                        <option value="question">Question générale</option>
                        <option value="suggestion">Suggestion</option>
                        <option value="bug">Signaler un bug</option>
                        <option value="partnership">Partenariat</option>
                        <option value="other">Autre</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" required placeholder="Votre message..."></textarea>
                </div>

                <button type="submit" class="submit-btn">Envoyer le message</button>
            </form>
        </div>

        <div class="contact-info">
            <h3>Informations de contact</h3>

            <div class="info-item">
                <h4>📧 Email</h4>
                <p>contact@cinehub.fr</p>
                <p style="font-size: 0.9rem; margin-top: 0.5rem;">
                    Nous répondons généralement sous 24-48 heures
                </p>
            </div>

            <div class="info-item">
                <h4>📍 Adresse</h4>
                <p>123 Avenue du Cinéma<br>
                    75001 Paris, France</p>
            </div>

            <div class="info-item">
                <h4>🕐 Horaires</h4>
                <p>Lundi - Vendredi : 9h00 - 18h00<br>
                    Weekend : Fermé</p>
            </div>

            <div class="info-item">
                <h4>💬 Réseaux sociaux</h4>
                <p>Suivez-nous sur nos réseaux pour rester informé de nos actualités et nouveautés !</p>
                <p style="margin-top: 0.5rem;">
                    Facebook | Twitter | Instagram | LinkedIn
                </p>
            </div>
        </div>
    </div>

    <div class="faq">
        <h3>Questions fréquentes</h3>

        <div class="faq-item">
            <h4>❓ Comment créer un compte sur CinéHub ?</h4>
            <p>L'inscription est simple et rapide. Cliquez sur le bouton "S'inscrire" en haut de la page et suivez les instructions.</p>
        </div>

        <div class="faq-item">
            <h4>❓ CinéHub est-il gratuit ?</h4>
            <p>Oui, l'accès à CinéHub est entièrement gratuit. Vous pouvez consulter les films, lire les critiques et participer à la communauté sans frais.</p>
        </div>

        <div class="faq-item">
            <h4>❓ Comment puis-je signaler un contenu inapproprié ?</h4>
            <p>Utilisez le bouton "Signaler" présent sur chaque contenu, ou contactez-nous directement via ce formulaire en sélectionnant "Signaler un bug" comme sujet.</p>
        </div>

        <div class="faq-item">
            <h4>❓ Puis-je suggérer de nouveaux films à ajouter ?</h4>
            <p>Absolument ! Nous accueillons toutes les suggestions. Utilisez le formulaire ci-dessus avec le sujet "Suggestion" pour nous faire part de vos idées.</p>
        </div>
    </div>
@endsection
