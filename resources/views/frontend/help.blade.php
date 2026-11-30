@extends('layouts.frontend')

@section('title', $cmsPage?->seo_title ?? $cmsPage?->title ?? 'Centre d\'aide - RACINE BY GANDA')

@push('styles')
<style nonce="{{ csp_nonce() }}">
    .help-hero {
        background: linear-gradient(135deg, #160D0C 0%, #160D0C 100%);
        padding: 5rem 0;
        margin-top: -70px;
        padding-top: calc(5rem + 70px);
        text-align: center;
    }
    
    .help-hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 3rem;
        color: white;
        margin-bottom: 1rem;
    }
    
    .help-hero p {
        color: rgba(255, 255, 255, 0.7);
        font-size: 1.15rem;
        max-width: 600px;
        margin: 0 auto 2rem;
    }
    
    .search-box {
        max-width: 600px;
        margin: 0 auto;
        position: relative;
    }
    
    .search-box input {
        width: 100%;
        padding: 1.25rem 1.5rem 1.25rem 3.5rem;
        border: none;
        border-radius: 50px;
        font-size: 1rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }
    
    .search-box input:focus {
        outline: none;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }
    
    .search-box i {
        position: absolute;
        left: 1.5rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(22,13,12,0.5);
    }
    
    /* QUICK LINKS */
    .quick-links {
        padding: 4rem 0;
        background: rgba(22,13,12,0.05);
    }
    
    .links-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
    }
    
    .link-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        text-align: center;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .link-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
    }
    
    .link-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, rgba(237, 95, 30, 0.08) 0%, rgba(237, 95, 30, 0.08) 100%);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.25rem;
        font-size: 1.75rem;
        color: #FFB800;
    }
    
    .link-card h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: #160D0C;
        margin-bottom: 0.5rem;
    }
    
    .link-card p {
        color: rgba(22,13,12,0.5);
        font-size: 0.9rem;
    }
    
    /* FAQ SECTION */
    .faq-section {
        padding: 5rem 0;
        background: white;
    }
    
    .section-header {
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
    
    .faq-tabs {
        display: flex;
        justify-content: center;
        gap: 1rem;
        margin-bottom: 3rem;
        flex-wrap: wrap;
    }
    
    .faq-tab {
        padding: 0.75rem 1.5rem;
        border: 2px solid rgba(22,13,12,0.1);
        background: white;
        border-radius: 30px;
        color: rgba(22,13,12,0.6);
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .faq-tab:hover, .faq-tab.active {
        background: #160D0C;
        border-color: #160D0C;
        color: white;
    }
    
    .faq-content {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .faq-item {
        background: rgba(22,13,12,0.05);
        border-radius: 16px;
        margin-bottom: 1rem;
        overflow: hidden;
    }
    
    .faq-question {
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: background 0.3s;
    }
    
    .faq-question:hover {
        background: rgba(237, 95, 30, 0.08);
    }
    
    .faq-question h4 {
        font-size: 1.05rem;
        font-weight: 600;
        color: #160D0C;
        margin: 0;
    }
    
    .faq-question i {
        color: #FFB800;
        transition: transform 0.3s;
    }
    
    .faq-answer {
        padding: 0 1.5rem 1.5rem;
        color: rgba(22,13,12,0.6);
        line-height: 1.8;
        display: none;
    }
    
    .faq-item.active .faq-answer {
        display: block;
    }
    
    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }
    
    /* GUIDES */
    .guides-section {
        padding: 5rem 0;
        background: rgba(22,13,12,0.05);
    }
    
    .guides-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 2rem;
    }
    
    .guide-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .guide-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
    }
    
    .guide-image {
        height: 180px;
        overflow: hidden;
    }
    
    .guide-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s;
    }
    
    .guide-card:hover .guide-image img {
        transform: scale(1.1);
    }
    
    .guide-content {
        padding: 1.5rem;
    }
    
    .guide-tag {
        display: inline-block;
        background: rgba(237, 95, 30, 0.08);
        color: #160D0C;
        padding: 0.3rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }
    
    .guide-content h3 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 1.35rem;
        font-weight: 600;
        color: #160D0C;
        margin-bottom: 0.5rem;
    }
    
    .guide-content p {
        color: rgba(22,13,12,0.5);
        font-size: 0.95rem;
        line-height: 1.6;
    }
    
    /* CONTACT CTA */
    .contact-cta {
        padding: 5rem 0;
        background: linear-gradient(135deg, #FFB800 0%, #ED5F1E 100%);
    }
    
    .cta-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }
    
    .cta-text h2 {
        font-family: 'Cormorant Garamond', serif;
        font-size: 2.5rem;
        color: white;
        margin-bottom: 1rem;
    }
    
    .cta-text p {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }
    
    .btn-cta {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 2rem;
        background: white;
        color: #160D0C;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-cta:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        color: #160D0C;
    }
    
    .contact-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    
    .contact-option {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        color: white;
    }
    
    .contact-option i {
        font-size: 2rem;
        margin-bottom: 0.75rem;
    }
    
    .contact-option h4 {
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    
    .contact-option span {
        opacity: 0.8;
        font-size: 0.9rem;
    }
    
    @media (max-width: 1024px) {
        .links-grid { grid-template-columns: repeat(2, 1fr); }
        .guides-grid { grid-template-columns: 1fr; }
        .cta-content { grid-template-columns: 1fr; }
    }
    
    @media (max-width: 768px) {
        .links-grid { grid-template-columns: 1fr; }
        .help-hero h1 { font-size: 2.5rem; }
        .contact-options { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<!-- HERO -->
<section class="help-hero">
    <div class="container">
        @php
            $heroSection = $cmsPage?->section('hero');
            $heroData = $heroSection?->data ?? [];
        @endphp
        <h1>{{ $heroData['title'] ?? $cmsPage?->title ?? 'Comment pouvons-nous vous aider ?' }}</h1>
        <p>{{ $heroData['description'] ?? 'Trouvez rapidement les réponses à vos questions ou contactez notre équipe.' }}</p>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="faq-search" placeholder="Rechercher une question..." autocomplete="off" aria-label="Rechercher dans la FAQ">
        </div>
    </div>
</section>

<!-- QUICK LINKS -->
<section class="quick-links">
    <div class="container">
        <div class="links-grid">
            <a href="#commandes" class="link-card">
                <div class="link-icon"><i class="fas fa-shopping-bag"></i></div>
                <h3>Commandes</h3>
                <p>Suivi, modification, annulation</p>
            </a>
            <a href="#livraison" class="link-card">
                <div class="link-icon"><i class="fas fa-truck"></i></div>
                <h3>Livraison</h3>
                <p>Délais, zones, tarifs</p>
            </a>
            <a href="#retours" class="link-card">
                <div class="link-icon"><i class="fas fa-rotate-left"></i></div>
                <h3>Retours</h3>
                <p>Échanges, remboursements</p>
            </a>
            <a href="#paiement" class="link-card">
                <div class="link-icon"><i class="fas fa-credit-card"></i></div>
                <h3>Paiement</h3>
                <p>Moyens, sécurité, facilités</p>
            </a>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="faq-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">FAQ</span>
            <h2 class="section-title">Questions fréquentes</h2>
        </div>
        
        <div class="faq-tabs">
            <button class="faq-tab active" data-category="all">Tout</button>
            <button class="faq-tab" data-category="commandes">Commandes</button>
            <button class="faq-tab" data-category="livraison">Livraison</button>
            <button class="faq-tab" data-category="retours">Retours</button>
            <button class="faq-tab" data-category="produits">Produits</button>
        </div>
        
        <div class="faq-content">
            <div class="faq-item active" data-category="commandes">
                <div class="faq-question">
                    <h4>Comment suivre ma commande ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Vous pouvez suivre votre commande depuis votre espace client ou en cliquant sur le lien de suivi envoyé par email. Vous recevrez des notifications à chaque étape : préparation, expédition et livraison.
                </div>
            </div>
            
            <div class="faq-item" data-category="commandes">
                <div class="faq-question">
                    <h4>Puis-je modifier ma commande après validation ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Les modifications sont possibles tant que la commande n'est pas en préparation. Contactez-nous rapidement par email ou téléphone pour toute demande de modification.
                </div>
            </div>
            
            <div class="faq-item" data-category="livraison">
                <div class="faq-question">
                    <h4>Quels sont les délais de livraison ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Pointe-Noire et Brazzaville : 24 à 48 h. Zone CEMAC : 3 à 7 jours. Reste de l'Afrique : 5 à 14 jours. Europe : 7 à 14 jours. International : 10 à 21 jours selon la destination. Les délais sont indicatifs et peuvent varier pendant les périodes de forte activité.
                </div>
            </div>
            
            <div class="faq-item" data-category="livraison">
                <div class="faq-question">
                    <h4>La livraison est-elle gratuite ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Oui, la livraison est offerte à Pointe-Noire et Brazzaville dès 50 000 FCFA d'achat. En dessous, les frais de livraison sont de 2 000 FCFA. Pour les autres destinations (zone CEMAC, reste de l'Afrique, Europe, international), les frais et seuils de gratuité varient selon la zone.
                </div>
            </div>
            
            <div class="faq-item" data-category="retours">
                <div class="faq-question">
                    <h4>Comment effectuer un retour ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Vous disposez de 30 jours après réception pour retourner un article. Connectez-vous à votre espace client, sélectionnez la commande concernée et suivez les instructions. Une étiquette de retour prépayée vous sera envoyée.
                </div>
            </div>
            
            <div class="faq-item" data-category="retours">
                <div class="faq-question">
                    <h4>Dans quel délai serai-je remboursé ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Le remboursement est effectué sous 5-7 jours ouvrés après réception et vérification de l'article retourné. Vous recevrez un email de confirmation dès que le remboursement sera traité.
                </div>
            </div>
            
            <div class="faq-item" data-category="produits">
                <div class="faq-question">
                    <h4>Comment choisir ma taille ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Consultez notre guide des tailles disponible sur chaque fiche produit. Mesurez-vous selon les instructions et comparez avec nos tableaux. En cas de doute, n'hésitez pas à nous contacter, nous vous conseillerons.
                </div>
            </div>
            
            <div class="faq-item" data-category="produits">
                <div class="faq-question">
                    <h4>Comment entretenir mes vêtements en wax ?</h4>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    Lavez vos vêtements en wax à 30°C maximum, à l'envers, avec des couleurs similaires. Évitez le sèche-linge et repassez sur l'envers. Ces précautions préservent l'éclat des couleurs.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GUIDES -->
<section class="guides-section">
    <div class="container">
        <div class="section-header">
            <span class="section-tag">Guides</span>
            <h2 class="section-title">Nos tutoriels</h2>
        </div>
        
        <div class="guides-grid">
            <a href="{{ route('frontend.contact') }}" class="guide-card">
                <div class="guide-image">
                    <img src="{{ asset('storage/catalogue/vetements/soiree-01.jpeg') }}" alt="Guide tailles">
                </div>
                <div class="guide-content">
                    <span class="guide-tag">Guide</span>
                    <h3>Comment prendre ses mesures</h3>
                    <p>Toutes les astuces pour choisir la bonne taille.</p>
                </div>
            </a>
            <a href="{{ route('frontend.contact') }}" class="guide-card">
                <div class="guide-image">
                    <img src="{{ asset('storage/catalogue/vetements/bazin-01.jpeg') }}" alt="Entretien wax">
                </div>
                <div class="guide-content">
                    <span class="guide-tag">Entretien</span>
                    <h3>Prendre soin de ses vêtements wax</h3>
                    <p>Conseils pour préserver vos pièces africaines.</p>
                </div>
            </a>
            <a href="{{ route('frontend.contact') }}" class="guide-card">
                <div class="guide-image">
                    <img src="{{ asset('storage/catalogue/vetements/pagne-01.jpeg') }}" alt="Style">
                </div>
                <div class="guide-content">
                    <span class="guide-tag">Style</span>
                    <h3>Associer le wax au quotidien</h3>
                    <p>Idées de looks pour toutes les occasions.</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- CONTACT CTA -->
<section class="contact-cta">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <h2>Besoin d'aide supplémentaire ?</h2>
                <p>Notre équipe est disponible pour répondre à toutes vos questions.</p>
                <a href="{{ route('frontend.contact') }}" class="btn-cta">
                    <i class="fas fa-envelope"></i> Nous contacter
                </a>
            </div>
            <div class="contact-options">
                <div class="contact-option">
                    <i class="fas fa-envelope"></i>
                    <h4>Email</h4>
                    <span>{{ config('company.support_email') }}</span>
                </div>
                <div class="contact-option">
                    <i class="fas fa-phone"></i>
                    <h4>Téléphone</h4>
                    <span>
                    @if(config('company.phone'))
                        {{ config('company.phone') }}
                    @else
                        <!-- TODO PROD BLOQUANT: Renseigner téléphone support avant mise en ligne -->
                        <span class="todo-prod" style="display:none">[TELEPHONE_A_RENSEIGNER]</span><em>(à renseigner)</em>
                    @endif
                    </span>
                </div>
                <div class="contact-option">
                    <i class="fas fa-comments"></i>
                    <h4>Chat</h4>
                    <span>En direct sur le site</span>
                </div>
                <div class="contact-option">
                    <i class="fas fa-clock"></i>
                    <h4>Horaires</h4>
                    <span>Lun-Ven, 9h-18h</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script nonce="{{ csp_nonce() }}">
// FAQ accordion
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', function() {
        const item = this.parentElement;
        const wasActive = item.classList.contains('active');
        
        document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('active'));
        
        if (!wasActive) {
            item.classList.add('active');
        }
    });
});

// FAQ tabs filter
document.querySelectorAll('.faq-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.faq-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
        
        const category = this.dataset.category;
        
        document.querySelectorAll('.faq-item').forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
        document.getElementById('faq-search').value = '';
    });
});

// FAQ live search
document.getElementById('faq-search')?.addEventListener('input', function () {
    const query = this.value.trim().toLowerCase();
    const items = document.querySelectorAll('.faq-item');

    // Reset tab active state
    document.querySelectorAll('.faq-tab').forEach(t => t.classList.remove('active'));
    document.querySelector('.faq-tab[data-category="all"]')?.classList.add('active');

    items.forEach(item => {
        const text = item.querySelector('h4')?.textContent.toLowerCase() ?? '';
        const answer = item.querySelector('.faq-answer')?.textContent.toLowerCase() ?? '';
        item.style.display = (query === '' || text.includes(query) || answer.includes(query)) ? 'block' : 'none';
    });
});
</script>
@endpush
