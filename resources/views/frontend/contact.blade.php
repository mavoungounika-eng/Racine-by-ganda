@extends('layouts.frontend')

@section('title', $cmsPage?->seo_title ?? $cmsPage?->title ?? 'Contact - RACINE BY GANDA')

@push('styles')
<style nonce="{{ csp_nonce() }}">
    .contact-hero {
        background: linear-gradient(135deg, #160D0C 0%, #160D0C 100%);
        padding: 5rem 0;
        margin-top: -70px;
        padding-top: calc(5rem + 70px);
        text-align: center;
    }
    
    .contact-hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 3.5rem;
        color: white;
        margin-bottom: 1rem;
    }
    
    .contact-hero p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.15rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .contact-section {
        padding: 5rem 0;
        background: rgba(22,13,12,0.05);
    }
    
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 3rem;
    }
    
    /* INFO CARDS */
    .contact-info {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .info-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        display: flex;
        gap: 1.5rem;
        transition: all 0.3s;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
    }
    
    .info-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #FFB800 0%, #ED5F1E 100%);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        flex-shrink: 0;
    }
    
    .info-content h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        font-weight: 600;
        color: #160D0C;
        margin-bottom: 0.5rem;
    }
    
    .info-content p {
        color: rgba(22,13,12,0.5);
        font-size: 1rem;
        line-height: 1.6;
    }
    
    .info-content a {
        color: #160D0C;
        text-decoration: none;
        font-weight: 500;
    }
    
    .info-content a:hover {
        text-decoration: underline;
    }
    
    /* SOCIAL */
    .social-card {
        background: linear-gradient(135deg, #160D0C 0%, #160D0C 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
    }
    
    .social-card h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .social-card p {
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 1.5rem;
    }
    
    .social-links {
        display: flex;
        gap: 1rem;
    }
    
    .social-link {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .social-link:hover {
        background: #FFB800;
        transform: translateY(-3px);
    }
    
    /* FORM */
    .contact-form-wrapper {
        background: white;
        border-radius: 24px;
        padding: 2.5rem;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.08);
    }
    
    .form-header {
        margin-bottom: 2rem;
    }
    
    .form-header h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2rem;
        font-weight: 600;
        color: #160D0C;
        margin-bottom: 0.5rem;
    }
    
    .form-header p {
        color: rgba(22,13,12,0.5);
    }
    
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-group label {
        display: block;
        font-weight: 500;
        color: #160D0C;
        margin-bottom: 0.5rem;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 1.5px solid rgba(22,13,12,0.1);
        border-radius: 12px;
        font-size: 1rem;
        font-family: inherit;
        transition: all 0.3s;
        background: rgba(22,13,12,0.02);
    }
    
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #FFB800;
        background: white;
        box-shadow: 0 0 0 4px rgba(237, 95, 30, 0.08);
    }
    
    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }
    
    .btn-submit {
        width: 100%;
        padding: 1.1rem;
        background: linear-gradient(135deg, #160D0C 0%, #160D0C 100%);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 40px rgba(22,13,12, 0.3);
    }
    
    /* MAP */
    .map-section {
        padding: 0 0 5rem;
        background: rgba(22,13,12,0.05);
    }
    
    .map-wrapper {
        border-radius: 24px;
        overflow: hidden;
        height: 400px;
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.1);
    }
    
    .map-wrapper iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
    
    /* FAQ PREVIEW */
    .faq-section {
        padding: 5rem 0;
        background: white;
    }
    
    .faq-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .section-tag {
        display: inline-block;
        background: rgba(237, 95, 30, 0.08);
        color: #160D0C;
        padding: 0.5rem 1.5rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 1rem;
    }
    
    .section-title {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.5rem;
        font-weight: 600;
        color: #160D0C;
    }
    
    .faq-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
        max-width: 900px;
        margin: 0 auto;
    }
    
    .faq-item {
        background: rgba(22,13,12,0.05);
        border-radius: 16px;
        padding: 1.5rem;
    }
    
    .faq-item h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #160D0C;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .faq-item h4 i {
        color: #FFB800;
    }
    
    .faq-item p {
        color: rgba(22,13,12,0.5);
        font-size: 0.95rem;
        line-height: 1.6;
    }
    
    @media (max-width: 1024px) {
        .contact-grid { grid-template-columns: 1fr; }
    }
    
    @media (max-width: 768px) {
        .contact-hero h1 { font-size: 2.5rem; }
        .form-row { grid-template-columns: 1fr; }
        .faq-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<!-- HERO -->
<section class="contact-hero">
    <div class="container">
        @php
            $heroSection = $cmsPage?->section('hero');
            $heroData = $heroSection?->data ?? [];
        @endphp
        <h1>{{ $heroData['title'] ?? $cmsPage?->title ?? 'Contactez-nous' }}</h1>
        <p>{{ $heroData['description'] ?? 'Une question, une suggestion ou besoin d\'aide ? Notre équipe est là pour vous accompagner.' }}</p>
    </div>
</section>

<!-- CONTACT -->
<section class="contact-section">
    <div class="container">
        <div class="contact-grid">
            <!-- INFO -->
            <div class="contact-info">
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-content">
                        <h3>Email</h3>
                        <p>Pour toute question générale</p>
                        <a href="mailto:{{ config('company.email') }}">{{ config('company.email') }}</a>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div class="info-content">
                        <h3>Téléphone</h3>
                        <p>Du lundi au vendredi, 9h-18h</p>
                        <a href="tel:{{ str_replace(' ', '', config('company.phone')) }}">{{ config('company.phone') }}</a>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <h3>Showroom</h3>
                        <p>Sur rendez-vous uniquement</p>
                        <span>République du Congo, Pointe-Noire, Galerie NF</span>
                    </div>
                </div>
                
                <div class="social-card">
                    <h3>Suivez-nous</h3>
                    <p>Restez connecté pour découvrir nos dernières créations et actualités.</p>
                    <div class="social-links">
                        @if(config('company.instagram'))
                        <a href="{{ config('company.instagram') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if(config('company.facebook'))
                        <a href="{{ config('company.facebook') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        @endif
                        @if(config('company.pinterest'))
                        <a href="{{ config('company.pinterest') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
                        @endif
                        @if(config('company.tiktok'))
                        <a href="{{ config('company.tiktok') }}" class="social-link" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- FORM -->
            <div class="contact-form-wrapper">
                <div class="form-header">
                    <h2>Envoyez-nous un message</h2>
                    <p>Nous vous répondrons dans les 24 heures</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success contact-success-alert">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('frontend.contact.submit') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">Prénom</label>
                            <input type="text" id="first_name" name="first_name" placeholder="Votre prénom" required aria-required="true">
                        </div>
                        <div class="form-group">
                            <label for="last_name">Nom</label>
                            <input type="text" id="last_name" name="last_name" placeholder="Votre nom" required aria-required="true">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="votre@email.com" required aria-required="true">
                        </div>
                        <div class="form-group">
                            <label for="phone">Téléphone</label>
                            <input type="tel" id="phone" name="phone" placeholder="+33 6 12 34 56 78" aria-label="Numéro de téléphone optionnel">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">Sujet</label>
                        <select id="subject" name="subject" required aria-required="true">
                            <option value="">Choisir un sujet</option>
                            <option value="order">Question sur une commande</option>
                            <option value="product">Question sur un produit</option>
                            <option value="return">Retour ou échange</option>
                            <option value="partnership">Partenariat</option>
                            <option value="press">Presse</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Votre message</label>
                        <textarea id="message" name="message" placeholder="Décrivez votre demande en détail..." required aria-required="true"></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i>
                        Envoyer le message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- MAP -->
<section class="map-section">
    <div class="container">
        <div class="map-wrapper">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.226!2d11.8561539!3d-4.7865099!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1a62fb3b041bcf65%3A0x2e46b9444ce41326!2sGalerie%20NF%20(M%C3%A9tro%20Club)!5e0!3m2!1sfr!2scg!4v1715000000000" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section">
    <div class="container">
        <div class="faq-header">
            <span class="section-tag">FAQ</span>
            <h2 class="section-title">Questions fréquentes</h2>
        </div>
        
        <div class="faq-grid">
            <div class="faq-item">
                <h4><i class="fas fa-truck"></i> Quels sont les délais de livraison ?</h4>
                <p>La livraison est de 24 à 48 h à Pointe-Noire et Brazzaville, et de 3 à 7 jours dans la zone CEMAC.</p>
            </div>
            <div class="faq-item">
                <h4><i class="fas fa-rotate-left"></i> Comment effectuer un retour ?</h4>
                <p>Vous disposez de 30 jours pour retourner un article non porté dans son emballage d'origine.</p>
            </div>
            <div class="faq-item">
                <h4><i class="fas fa-credit-card"></i> Quels moyens de paiement acceptez-vous ?</h4>
                <p>Nous acceptons CB, Visa, Mastercard, Mobile Money (MTN, Airtel) et Stripe.</p>
            </div>
            <div class="faq-item">
                <h4><i class="fas fa-ruler"></i> Comment choisir ma taille ?</h4>
                <p>Consultez notre guide des tailles disponible sur chaque fiche produit.</p>
            </div>
        </div>
    </div>
</section>
@endsection
