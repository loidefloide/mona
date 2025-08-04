<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services | Mona Lisa - Art Culinaire & Ambiance Festive</title>
  <!-- Polices et icônes -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;700&family=Open+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --vert: #074028;
      --dore: #c29e5f;
      --dore-clair: #e8d9b5;
      --ivoire: #f1e5da;
      --blanc: #ffffff;
      --noir: #1a1a1a;
      --transition: all 0.3s ease;
    }
    
    body {
      font-family: 'Open Sans', sans-serif;
      color: var(--noir);
      background: var(--ivoire);
      margin: 0;
      line-height: 1.6;
    }

    /* Navigation stylisée */
    nav {
      background-color: rgba(7, 64, 40, 0.95);
      color: var(--blanc);
      padding: 1.2rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 999;
      backdrop-filter: blur(5px);
      transition: var(--transition);
    }

    nav.scrolled {
      padding: 0.8rem 2rem;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .nav-links {
      display: flex;
      gap: 2.5rem;
    }

    .nav-links a {
      color: var(--blanc);
      text-decoration: none;
      font-weight: 500;
      font-size: 1.1rem;
      position: relative;
      padding: 0.5rem 0;
      transition: var(--transition);
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background-color: var(--dore);
      transition: var(--transition);
    }

    .nav-links a:hover {
      color: var(--dore-clair);
    }

    .nav-links a:hover::after {
      width: 100%;
    }

    .social-icons {
      display: flex;
      gap: 1.5rem;
    }

    .social-icons a {
      color: var(--blanc);
      font-size: 1.3rem;
      transition: var(--transition);
    }

    .social-icons a:hover {
      color: var(--dore);
      transform: translateY(-3px);
    }
    /* Nouveaux styles pour la structure améliorée */
.nav-right {
  display: flex;
  align-items: center;
  gap: 1.5rem;
}

/* Masquer les icônes mobiles sur desktop */
@media (min-width: 769px) {
  .mobile-social-icons {
    display: none !important;
  }
}

/* Masquer les icônes desktop sur mobile */
@media (max-width: 768px) {
  .nav-right .social-icons {
    display: none;
  }
  
  .nav-right {
    gap: 1rem;
  }
  
  .localisation-btn {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
  }
}

    /* Menu Hamburger */
    .hamburger {
      display: none;
      cursor: pointer;
      background: none;
      border: none;
      color: var(--blanc);
      font-size: 1.8rem;
      padding: 0.5rem;
    }

    /* Localisation */
    .localisation-btn {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      background-color: var(--dore);
      color: var(--blanc);
      border: none;
      border-radius: 50px;
      padding: 0.7rem 1.5rem;
      font-size: 1rem;
      cursor: pointer;
      transition: var(--transition);
    }

    .localisation-btn:hover {
      background-color: var(--vert);
    }
    
    @media (max-width: 768px) {
      header .logo {
        font-size: 2.5rem;
        padding: 1rem 2rem;
      }

      header .sous-titre {
        font-size: 1.2rem;
      }

      nav {
        padding: 1rem;
      }

      .nav-links {
        position: fixed;
        top: 70px;
        left: -100%;
        width: 100%;
        height: calc(100vh - 70px);
        background-color: rgba(7, 64, 40, 0.98);
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2rem;
        transition: var(--transition);
        z-index: 998;
      }

      .nav-links.active {
        left: 0;
      }

      .hamburger {
        display: block;
        z-index: 999;
      }

      .social-icons {
        display: none;
      }

      .mobile-social-icons {
        display: flex;
        justify-content: center;
        gap: 1.5rem;
        margin-top: 2rem;
      }

      .mobile-social-icons a {
        color: var(--blanc);
        font-size: 1.5rem;
      }
    }
    /* Header amélioré */
    .services-header {
      background: linear-gradient(rgba(1, 34, 5, 0.6), rgba(0,0,0,0.6)), 
                  url('images/header_mona.png') center/cover;
      height: 70vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      color: var(--blanc);
      position: relative;
    }

    .services-header::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100px;
      background: linear-gradient(to top, var(--ivoire), transparent);
    }

    .services-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 4.5rem;
      margin-bottom: 1rem;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
      animation: fadeInUp 1s ease-out;
    }

    .services-header p {
      font-size: 1.5rem;
      max-width: 700px;
      margin: 0 auto 2rem;
      text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
      animation: fadeInUp 1s ease-out 0.3s forwards;
      opacity: 0;
    }

    /* Sections menu améliorées */
    .menu-section {
      max-width: 1200px;
      margin: 5rem auto;
      padding: 0 2rem;
    }
    
    .section-title {
      font-family: 'Playfair Display', serif;
      color: var(--dore);
      font-size: 2.8rem;
      position: relative;
      padding-bottom: 1rem;
      margin-bottom: 2rem;
      text-align: center;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 3px;
      background: var(--dore);
    }
    
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 3rem;
    }
    
    .menu-item {
      background: var(--vert);
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      transition: var(--transition);
      position: relative;
    }
    
    .menu-item:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }

    .menu-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: var(--dore);
      transition: var(--transition);
    }

    .menu-item:hover::before {
      height: 8px;
    }
    
    .menu-item img {
      width: 100%;
      height: 300px;
      object-fit: cover;
      transition: transform 0.8s ease;
    }

    .menu-item:hover img {
      transform: scale(1.05);
    }
    
    .menu-item-content {
      padding: 2rem;
    }
    
    .menu-item-title {
      font-family: 'Playfair Display', serif;
      color: var(--vert);
      font-size: 1.6rem;
      margin-bottom: 0.8rem;
    }
    

    
    .menu-item-desc {
      color: var(--blanc);
      margin-bottom: 1rem;
      font-size: 1.05rem;
    }

    .menu-item-allergenes {
      font-size: 0.85rem;
      color: var(--dore);
      font-style: italic;
      margin-top: 1rem;
    }

    /* Section Bar améliorée */
    .bar-section {
      background: linear-gradient(135deg, var(--vert), #05281a);
      color: var(--blanc);
      padding: 6rem 2rem;
      position: relative;
      overflow: hidden;
    }

    .bar-section::before {
      content: '';
      position: absolute;
      top: -50px;
      right: -50px;
      width: 200px;
      height: 200px;
      background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="%23c29e5f" opacity="0.1"><path d="M50 0 L100 50 L50 100 L0 50 Z"/></svg>');
      background-size: contain;
    }

    .bar-container {
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }
    
    .bar-highlight {
      display: flex;
      align-items: center;
      background: rgba(255,255,255,0.08);
      border-radius: 15px;
      padding: 3rem;
      margin-top: 3rem;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255,255,255,0.1);
    }
    
    .bar-text {
      flex: 1;
      padding-right: 3rem;
    }
    
    .bar-text h3 {
      font-family: 'Playfair Display', serif;
      font-size: 2.2rem;
      color: var(--dore-clair);
      margin-bottom: 1.5rem;
    }

    .bar-text p {
      margin-bottom: 1.5rem;
      font-size: 1.1rem;
      line-height: 1.8;
    }

    .cocktail-list {
      margin: 2rem 0;
    }

    .cocktail-item {
      margin-bottom: 1.5rem;
    }

    .cocktail-name {
      font-weight: 600;
      color: var(--dore-clair);
      margin-bottom: 0.3rem;
    }

    .cocktail-desc {
      font-size: 0.95rem;
      opacity: 0.9;
    }
    
    .bar-image {
      flex: 1;
      position: relative;
    }
    
    .bar-image img {
      width: 100%;
      border-radius: 10px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.3);
      transition: var(--transition);
    }

    .bar-image:hover img {
      transform: scale(1.03);
    }

    .happy-hour {
      background: var(--dore);
      color: var(--vert);
      padding: 1rem 2rem;
      border-radius: 50px;
      display: inline-flex;
      align-items: center;
      margin-top: 1rem;
      font-weight: 600;
      transition: var(--transition);
    }

    .happy-hour i {
      margin-right: 0.8rem;
      font-size: 1.2rem;
    }

    .happy-hour:hover {
      background: var(--dore-clair);
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(194, 158, 95, 0.4);
    }

    /* Footer amélioré */
    footer {
      background: linear-gradient(to right, #05281a, var(--vert));
      color: var(--blanc);
      padding: 5rem 2rem 3rem;
      position: relative;
    }

    footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 10px;
      background: linear-gradient(to right, var(--dore), var(--vert));
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 3rem;
    }

    .footer-column h3 {
      font-family: 'Playfair Display', serif;
      font-size: 1.5rem;
      color: var(--dore-clair);
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 1rem;
    }

    .footer-column h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 2px;
      background: var(--dore);
    }

    .footer-column p, 
    .footer-column a {
      margin-bottom: 1rem;
      color: var(--dore-clair);
      text-decoration: none;
      transition: var(--transition);
      display: flex;
      align-items: center;
    }

    .footer-column a:hover {
      color: var(--blanc);
      transform: translateX(5px);
    }

    .footer-column i {
      margin-right: 0.8rem;
      width: 20px;
      text-align: center;
    }

    .social-links {
      display: flex;
      gap: 1.5rem;
      margin-top: 1rem;
    }

    .social-links a {
      color: var(--dore-clair);
      font-size: 1.3rem;
      transition: var(--transition);
    }

    .social-links a:hover {
      color: var(--blanc);
      transform: translateY(-3px);
    }

    .footer-bottom {
      margin-top: 4rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(255,255,255,0.1);
      text-align: center;
      font-size: 0.9rem;
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Responsive */
    @media (max-width: 992px) {
      .services-header h1 {
        font-size: 3.5rem;
      }

      .section-title {
        font-size: 2.4rem;
      }
    }

    @media (max-width: 768px) {
      .nav-container {
        flex-direction: column;
      }

      .nav-links {
        margin-top: 1.5rem;
      }

      .services-header h1 {
        font-size: 2.8rem;
      }

      .services-header p {
        font-size: 1.2rem;
      }
      
      .bar-highlight {
        flex-direction: column;
        padding: 2rem;
      }
      
      .bar-text {
        padding-right: 0;
        margin-bottom: 2rem;
      }

      .section-title {
        font-size: 2rem;
      }

      .menu-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 576px) {
      .services-header h1 {
        font-size: 2.2rem;
      }

      .section-title {
        font-size: 1.8rem;
      }

      .menu-item-content {
        padding: 1.5rem;
      }
    }
  </style>
</head>
<body>
<nav id="navbar">
  <!-- Bouton Hamburger (mobile seulement) -->
  <button class="hamburger" id="hamburger">
    <i class="fas fa-bars"></i>
  </button>
  
  <!-- Liens de navigation -->
  <div class="nav-links" id="navLinks">
    <a href="index4.php">Accueil</a>
    <a href="index4.php#reservation">Réservation</a>
    <a href="services.php">Services</a>
    <a href="index4.php#evenements">Événements</a>
    <a href="index4.php#contact">Contact</a>
    
    <!-- Icônes sociaux (version mobile seulement) -->
    <div class="mobile-social-icons">
      <a href="https://wa.me/VOTRENUMERO" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
      <a href="https://instagram.com/VOTREPAGE" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="https://facebook.com/VOTREPAGE" target="_blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
    </div>
  </div>
  
  <!-- Conteneur droit (desktop seulement) -->
  <div class="nav-right">
    <!-- Icônes sociaux (version desktop) -->
    <div class="social-icons">
      <a href="https://wa.me/VOTRENUMERO" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
      <a href="https://instagram.com/VOTREPAGE" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
      <a href="https://facebook.com/VOTREPAGE" target="_blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
    </div>
    
    <!-- Bouton Localisation -->
    <button class="localisation-btn" id="localisationBtn">
      <i class="fas fa-map-marker-alt"></i> Localisation
    </button>
  </div>
</nav>

  <!-- Header amélioré -->
  <header class="services-header">
    <h1>L'Art Culinaire du Mona Lisa</h1>
    <p>Découvrez une expérience gastronomique unique où chaque plat est une œuvre d'art</p>
  </header>

  <!-- Section Entrées améliorée -->
  <section class="menu-section reveal">
    <h2 class="section-title">Nos Entrées Raffinées</h2>
    <div class="menu-grid">
      <div class="menu-item">
        <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80" alt="Foie gras">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Foie Gras Mi-Cuit</h3>
          <p class="menu-item-desc">Foie gras de canard mi-cuit, chutney de figues maison, pain d'épices toasté et mesclun de jeunes pousses. Une entrée onctueuse qui fond en bouche.</p>
          <p class="menu-item-allergenes">Contient: gluten, fruits à coque</p>
        </div>
      </div>
      
      <div class="menu-item">
        <img src="https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=800&q=80" alt="Saint-Jacques">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Saint-Jacques Poêlées</h3>
          <p class="menu-item-desc">Noix de Saint-Jacques dorées à la perfection, purée de céleri-rave crémeuse, émulsion au citron yuzu et copeaux de truffe noire d'été.</p>
          <p class="menu-item-allergenes">Contient: crustacés, lait</p>
        </div>
      </div>

      <div class="menu-item">
        <img src="https://images.unsplash.com/photo-1603105037880-880cd4edfb0d?auto=format&fit=crop&w=800&q=80" alt="Tartare de boeuf">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Tartare de Boeuf Black Angus</h3>
          <p class="menu-item-desc">Tartare de boeuf Black Angus coupé au couteau, condiments maison, jaune d'œuf mollet et frites de patates douces croustillantes.</p>
          <p class="menu-item-allergenes">Contient: œuf, gluten</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section Plats Principaux améliorée -->
  <section class="menu-section reveal">
    <h2 class="section-title">Plats Signature</h2>
    <div class="menu-grid">
      <div class="menu-item">
        <img src="images/plat 1 (1).jpeg" alt="Boeuf Wagyu">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Filet de Boeuf Wagyu</h3>
          <p class="menu-item-desc">Filet de boeuf Wagyu A5 élevé en liberté, sauce au vin rouge réduit 48h, gratin dauphinois à la truffe et légumes de saison rôtis au miel.</p>
          <p class="menu-item-allergenes">Contient: lait, gluten</p>
        </div>
      </div>
      
      <div class="menu-item">
        <img src="images/plat 2.jpeg" alt="Bar de ligne">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Bar de Ligne Rôti</h3>
          <p class="menu-item-desc">Bar de ligne rôti à la peau croustillante, risotto aux champignons sauvages (cèpes, girolles), jus de crustacés réduit et émulsion au safran.</p>
          <p class="menu-item-allergenes">Contient: crustacés, gluten</p>
        </div>
      </div>

      <div class="menu-item">
        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=800&q=80" alt="Risotto">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Risotto aux Truffes</h3>
          <p class="menu-item-desc">Risotto crémeux au parmesan vieilli 24 mois, truffe noire d'hiver fraîche, copeaux de parmesan et huile de truffe maison. Option végétarienne.</p>
          <p class="menu-item-allergenes">Contient: lait</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section Desserts améliorée -->
  <section class="menu-section reveal">
    <h2 class="section-title">Pâtisseries Maison</h2>
    <div class="menu-grid">
      <div class="menu-item">
        <img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=800&q=80" alt="Dessert chocolat">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Sphère Chocolat</h3>
          <p class="menu-item-desc">Sphère de chocolat noir Guanaja 70% Valrhona, cœur coulant caramel beurre salé, glace vanille Bourbon de Madagascar et éclats de noisettes torréfiées.</p>
          <p class="menu-item-allergenes">Contient: lait, fruits à coque</p>
        </div>
      </div>
      
      <div class="menu-item">
        <img src="https://images.unsplash.com/photo-1571115177098-24ec42ed204d?auto=format&fit=crop&w=800&q=80" alt="Tarte aux pommes">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Tarte Fine aux Pommes</h3>
          <p class="menu-item-desc">Tarte fine aux pommes caramélisées, crème pâtissière à la vanille de Tahiti, glace caramel au beurre salé et tuile aux amandes.</p>
          <p class="menu-item-allergenes">Contient: gluten, lait, fruits à coque</p>
        </div>
      </div>

      <div class="menu-item">
        <img src="https://images.unsplash.com/photo-1551024506-0bccd828d307?auto=format&fit=crop&w=800&q=80" alt="Soufflé">
        <div class="menu-item-content">
          <h3 class="menu-item-title">Soufflé Grand Marnier</h3>
          <p class="menu-item-desc">Soufflé léger et aérien parfumé au Grand Marnier, servi avec sa crème anglaise à la vanille et zestes d'orange confits.</p>
          <p class="menu-item-allergenes">Contient: œuf, lait, alcool</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section Bar améliorée -->
  <section class="bar-section reveal">
    <div class="bar-container">
      <h2 class="section-title" style="color: var(--dore-clair); border-color: var(--dore);">L'Esprit Festif du Mona Lisa</h2>
      <p style="max-width: 800px; margin: 0 auto 2rem; font-size: 1.2rem; text-align: center;">
        Notre bar mixologue vous propose une expérience cocktail inédite dans une ambiance chaleureuse et sophistiquée, 
        avec des créations uniques et des classiques revisités.
      </p>
      
      <div class="bar-highlight">
        <div class="bar-text">
          <h3>Nos Créations Exclusives</h3>
          <p>Nos barmen expérimentés, lauréats de plusieurs compétitions internationales, maîtrisent l'art du flambage, 
          de la mixologie moléculaire et des infusions maison pour un spectacle unique.</p>
          
          <div class="cocktail-list">
            <div class="cocktail-item">
              <div class="cocktail-name">Sourire Enigmatique</div>
              <div class="cocktail-desc">Vodka infusée thé vert matcha, St-Germain, jus de poire frais, mousse de citron vert</div>
            </div>
            <div class="cocktail-item">
              <div class="cocktail-name">Joconde Nocturne</div>
              <div class="cocktail-desc">Rhum vieux premium, Campari, vermouth rouge, zestes d'orange flambés</div>
            </div>
            <div class="cocktail-item">
              <div class="cocktail-name">Mona Lisa Spritz</div>
              <div class="cocktail-desc">Prosecco, Aperol, liqueur de pamplemousse rose, soda artisanale, feuille d'or</div>
            </div>
          </div>

          <a href="#" class="happy-hour">
            <i class="fas fa-clock"></i> Happy Hour : Tous les jours de 18h à 20h (-20%)
          </a>
        </div>
        <div class="bar-image">
          <img src="images/DA-Monalisa-1.png" alt="Bar Mona Lisa">
        </div>
      </div>
    </div>
  </section>

<!-- Section Événements Spéciaux  -->
<section class="events-section">
  <h2 class="section-title">Soirées Thématiques</h2>
  
  <div class="events-gallery">
    <!-- Événement 1 -->
    <div class="event-full">
      <img src="images/soirée1 (3).jpeg" alt="Soirée Jazz" class="event-image-full" style="object-position: center 30%;">
      <div class="event-caption">
        <h3></h3>
        <p></p>
      </div>
    </div>
    
    <!-- Événement 2 -->
    <div class="event-full">
      <img src="images/soirée1 (1).jpeg" alt="Dégustation" class="event-image-full" style="object-position: center 20%;">
      <div class="event-caption">
        <h3></h3>
        <p></p>
      </div>
    </div>
    
    <!-- Événement 3 -->
    <div class="event-full">
      <img src="images/soirée1 (2).jpeg" alt="Atelier Mixologie" class="event-image-full">
      <div class="event-caption">
        <h3></h3>
        <p></p>
      </div>
    </div>
  </div>
</section>

<style>
  .events-section {
    padding: 4rem 2rem; /* Ajout de padding latéral */
    background: var(--ivoire);
  }
  
  .section-title {
    text-align: center;
    font-family: 'Playfair Display', serif;
    color: var(--vert);
    font-size: 2.5rem;
    margin-bottom: 3rem;
    padding: 0 1rem; /* Padding pour le titre */
  }
  
  .events-gallery {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem; /* Espacement entre les éléments */
    max-width: 1300px;
    margin: 0 auto;
    padding: 0 1rem; /* Padding pour la galerie */
  }
  
  .event-full {
    position: relative;
    overflow: hidden;
    height: 70vh;
    min-height: 500px;
    border-radius: 8px; /* Bords légèrement arrondis */
    box-shadow: 0 5px 15px rgba(0,0,0,0.1); /* Ombre subtile */
  }
  
  .event-image-full {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center; /* Centrage par défaut */
    transition: transform 0.8s ease;
  }
  
  .event-full:hover .event-image-full {
    transform: scale(1.03);
  }
  
  .event-caption {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(7, 64, 40, 0.9), transparent);
    color: white;
    padding: 2rem 1.5rem; /* Padding interne amélioré */
    text-align: center;
  }
  
  .event-caption h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
  }
  
  .event-caption p {
    font-size: 1.1rem;
    opacity: 0.9;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
    margin-bottom: 0.5rem;
  }
  
  @media (max-width: 768px) {
    .events-gallery {
      grid-template-columns: 1fr;
      gap: 1.5rem;
    }
    
    .event-full {
      height: 60vh;
      min-height: 400px;
    }
    
    .event-caption {
      padding: 1.5rem 1rem;
    }
    
    .event-caption h3 {
      font-size: 1.5rem;
    }
  }
</style>

<footer>
  <div class="footer-content">
    <div class="footer-column">
      <h3>Mona Lisa</h3>
      <p>Restaurant & Bar Gastronomique</p>
      <p>Où l'art de la table rencontre le raffinement</p>
    </div>
    
    <div class="footer-column">
      <h3>Horaires</h3>
      <p>Lundi - Vendredi: 12h - 15h / 19h - 23h</p>
      <p>Samedi: 12h - 16h / 19h - Minuit</p>
      <p>Dimanche: 12h - 16h</p>
    </div>
    
    <div class="footer-column">
      <h3>Contact</h3>
      <p><i class="fas fa-map-marker-alt"></i> 12 Avenue des Champs-Élysées, Paris</p>
      <p><i class="fas fa-phone"></i> +225 07 79 22 10 20</p>
      <p><i class="fas fa-envelope"></i> contact@monalisa-restaurant.com</p>
    </div>
  </div>
  
  <div class="footer-bottom">
    <p>&copy; 2023 Mona Lisa - Tous droits réservés</p>
  </div>
</footer>

  <script>
    // Gestion du menu hamburger
  const hamburger = document.getElementById('hamburger');
  const navLinks = document.getElementById('navLinks');
  
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    hamburger.innerHTML = navLinks.classList.contains('active') 
      ? '<i class="fas fa-times"></i>' 
      : '<i class="fas fa-bars"></i>';
  });
  
  // Fermer le menu mobile quand un lien est cliqué
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      if (navLinks.classList.contains('active')) {
        navLinks.classList.remove('active');
        hamburger.innerHTML = '<i class="fas fa-bars"></i>';
      }
    });
  });
  
  // Effet de navbar au scroll
  window.addEventListener('scroll', () => {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  });
    // Animation au scroll
    function reveal() {
      const reveals = document.querySelectorAll('.reveal');
      const windowHeight = window.innerHeight;
      const elementVisible = 150;

      reveals.forEach((element) => {
        const elementTop = element.getBoundingClientRect().top;
        if (elementTop < windowHeight - elementVisible) {
          element.classList.add('active');
        }
      });
    }

    window.addEventListener('scroll', reveal);
    window.addEventListener('load', reveal);

    // Effet de navbar au scroll
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 100) {
        navbar.style.background = "var(--vert)";
        navbar.style.boxShadow = "0 5px 20px rgba(0,0,0,0.2)";
      } else {
        navbar.style.background = "rgba(7, 64, 40, 0.98)";
        navbar.style.boxShadow = "none";
      }
    });

    // Smooth scrolling pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
          behavior: 'smooth'
        });
      });
    });

  // Gestion du bouton de localisation
  const localisationBtn = document.getElementById('localisationBtn');
  localisationBtn.addEventListener('click', () => {
    window.open('https://maps.app.goo.gl/WdRk9HLV1NJsVPr3A', '_blank');
  });
  </script>
</body>
</html>