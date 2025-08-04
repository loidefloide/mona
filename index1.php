<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mona Lisa - Restaurant & Bar Gastronomique</title>
  <link rel="preload" href="fonts/ma-police.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/police/Hirait55@natureDemo.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="/police/Hirait55@natureDemo-halle.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Open+Sans:wght@300;400;500&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <style>
    /* Déclaration pour la police standard */
    @font-face {
      font-family: 'Hirarki-regular';
      src: url('../mona/police/HirarkiSignatureDemo.woff2') format('woff2'),
          url('../mona/police/HirarkiSignatureDemo.woff') format('woff');
      font-weight: normal;
      font-style: normal;
      font-display: swap;
    }

    /* Déclaration pour la variante "halle" */
    @font-face {
      font-family: 'Hirarki-italic';
      src: url('../mona/police/HirarkiSignatureDemo-Italic.woff2') format('woff2'),
          url('../mona/police/HirarkiSignatureDemo-Italic.woff') format('woff');

      font-style: normal;
      font-display: swap;}

    :root {
      --vert: #074028;
      --vert-fonce: #05281c;
      --dore: #c29e5f;
      --dore-fonce: #a8844d;
      --dore-clair: #e8d9b5;
      --ivoire: #f1e5da;
      --blanc: #ffffff;
      --noir: #1a1a1a;
      --transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Open Sans', sans-serif;
      background-color: var(--ivoire);
      color: var(--vert);
      line-height: 1.7;
      overflow-x: hidden;
    }

    h1, h2, h3, h4 {
      font-family: 'hirarki-italic', serif;
      font-weight: 200;
      line-height: 1.5;
    }

    /* Header avec effet parallaxe */
    header {
      position: relative;
      height: 100vh;
      background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                  url('images/DA-Monalisa-7.png') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      overflow: hidden;
    }

    header::before {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 100px;
      background: linear-gradient(to top, var(--ivoire), transparent);
      z-index: 1;
    }

    .logo-container {
      display: flex;
      flex-direction: column;
      align-items: center;
    }




    header .sous-titre {
      color: var(--blanc);
      font-size: 1.5rem;
      margin-bottom: 2rem;
      max-width: 700px;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 1s 0.5s forwards;
    }

    header .reservation-btn {
      margin-top: 1.5rem;
      padding: 1rem 2.5rem;
      background-color: var(--dore);
      color: var(--blanc);
      border: none;
      border-radius: 50px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(194, 158, 95, 0.4);
      position: relative;
      overflow: hidden;
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 1s 0.7s forwards;
    }

    header .reservation-btn:hover {
      background-color: var(--vert);
      box-shadow: 0 6px 20px rgba(7, 64, 40, 0.4);
      transform: translateY(-3px);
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

    .nav-right {
      display: flex;
      align-items: center;
      gap: 1.5rem;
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

    /* Sections générales */
    section {
      padding: 6rem 2rem;
      max-width: 1200px;
      margin: auto;
    }

    section h2 {
      font-size: 2.8rem;
      color: var(--dore);
      margin-bottom: 3rem;
      text-align: center;
      position: relative;
    }

    section h2::after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background-color: var(--dore);
    }

    /* Section Réservation */
    #reservation {
      background-color: var(--vert);
      color: var(--blanc);
      position: relative;
      z-index: 2;
      box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.05);
    }

    .reservation-form {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      margin-top: 2rem;
      justify-content: center;
    }

    .reservation-form input,
    .reservation-form select,
    .reservation-form button {
      flex: 1 1 220px;
      padding: 1rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 8px;
      font-size: 1rem;
      transition: var(--transition);
      background-color: rgba(255, 255, 255, 0.1);
      color: var(--blanc);
    }

    .reservation-form input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .reservation-form input:focus,
    .reservation-form select:focus {
      outline: none;
      border-color: var(--dore);
      box-shadow: 0 0 0 3px rgba(179, 139, 89, 0.2);
      background-color: rgba(255, 255, 255, 0.15);
    }

    .reservation-form button {
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      cursor: pointer;
      font-weight: 500;
      letter-spacing: 0.5px;
    }

    .reservation-form button:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(10, 46, 29, 0.3);
    }

    /* Section Services */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 3rem;
      margin-top: 3rem;
    }

    .service-card {
      background-color: var(--vert);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      padding: 2.5rem;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
      z-index: 1;
      color: var(--blanc);
    }

    .service-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background-color: var(--dore);
      transition: var(--transition);
    }

    .service-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .service-card:hover::before {
      height: 10px;
    }

    .service-card h3 {
      color: var(--dore);
      margin-bottom: 1.5rem;
      font-size: 1.8rem;
      position: relative;
      padding-bottom: 1rem;
    }

    .service-card h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 2px;
      background-color: var(--vert);
    }

    .service-card p {
      margin-bottom: 2rem;
    }

    .pdf-button {
      background: var(--dore);
      color: var(--blanc);
      padding: 0.8rem 1.5rem;
      border-radius: 8px;
      text-decoration: none;
      display: inline-block;
      transition: var(--transition);
      font-weight: 500;
    }

    .pdf-button:hover {
      background: var(--dore-fonce);
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .pdf-button i {
      margin-left: 8px;
    }

/* Nouveaux styles pour les événements */
    .events-gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin-top: 3rem;
    }

    .event-card {
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      transition: var(--transition);
      position: relative;
    }

    .event-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
    }

    .event-image {
      width: 100%;
      height: 600px;
      position: relative;
      overflow: hidden;
    }

    .event-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      transition: transform 0.8s ease;
    }

    .event-card:hover .event-image img {
      transform: scale(1.05);
    }

    .event-actions {
      position: absolute;
      bottom: 0;
      left: 0;
      right: 0;

      padding: 1.5rem;
      display: flex;
      justify-content: center;
    }

    .event-btn {
      background: var(--dore);
      color: var(--blanc);
      border: none;
      border-radius: 50px;
      padding: 0.8rem 2rem;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      display: flex;
      align-items: center;
      gap: 0.5rem;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .event-btn:hover {
      background: var(--dore-fonce);
      transform: translateY(-3px);
    }

    @media (max-width: 768px) {
      .events-gallery {
        grid-template-columns: 1fr;
      }
      
      .event-image {
        height: 350px;
      }
    }

    @media (max-width: 480px) {
      .event-image {
        height: 300px;
      }
    }

    /* Section Vidéo */
    .video-section {
      position: relative;
      padding: 6rem 0;
      background-color: var(--vert);
      color: var(--blanc);
      text-align: center;
    }

    .video-section h2 {
      color: var(--dore-clair);
      margin-bottom: 3rem;
    }

    .video-section h2::after {
      background-color: var(--dore-clair);
    }

    .video-section video {
      height: 20%;
      width: 80%;
      max-width: 900px;
      border-radius: 16px;
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
      transition: var(--transition);
    }

    .video-section video:hover {
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
    }

    /* Section Contact */
    .contact-section {
      background-color: var(--vert);
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      padding: 3rem;
      margin: 2rem auto 0;
      max-width: 800px;
      transition: var(--transition);
      color: var(--blanc);
    }

    .contact-section:hover {
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .contact-section form {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .contact-section input,
    .contact-section textarea {
      width: 100%;
      padding: 1rem;
      font-size: 1rem;
      border-radius: 8px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: var(--transition);
      background-color: rgba(255, 255, 255, 0.1);
      color: var(--blanc);
    }

    .contact-section textarea {
      min-height: 150px;
      resize: vertical;
    }

    .contact-section input::placeholder,
    .contact-section textarea::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .contact-section input:focus,
    .contact-section textarea:focus {
      outline: none;
      border-color: var(--dore);
      box-shadow: 0 0 0 3px rgba(179, 139, 89, 0.2);
      background-color: rgba(255, 255, 255, 0.15);
    }

    .contact-section button {
      padding: 1rem;
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      border-radius: 8px;
      font-size: 1.1rem;
      font-weight: 500;
      cursor: pointer;
      transition: var(--transition);
      margin-top: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .contact-section button:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(10, 46, 29, 0.3);
    }

    /* Footer */
    footer {
      background-color: var(--vert);
      color: var(--blanc);
      padding: 4rem 2rem;
      text-align: center;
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
      text-align: left;
    }

    .footer-column h3 {
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
      color: var(--dore-clair);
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
      background-color: var(--dore);
    }

    .footer-column p, 
    .footer-column a {
      margin-bottom: 1rem;
      display: block;
      color: var(--dore-clair);
      text-decoration: none;
      transition: var(--transition);
    }

    .footer-column a:hover {
      color: var(--blanc);
      transform: translateX(5px);
    }

    .footer-bottom {
      margin-top: 3rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Animations personnalisées */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes ripple {
      0% {
        transform: scale(0, 0);
        opacity: 1;
      }
      20% {
        transform: scale(25, 25);
        opacity: 1;
      }
      100% {
        opacity: 0;
        transform: scale(40, 40);
      }
    }

    /* Effets de révélation au scroll */
    .reveal {
      position: relative;
      opacity: 0;
      transition: 1s all ease;
    }

    .reveal.active {
      opacity: 1;
    }

    .reveal.active.fade-left {
      animation: fade-left 1s ease-in;
    }

    .reveal.active.fade-right {
      animation: fade-right 1s ease-in;
    }

    @keyframes fade-left {
      0% {
        transform: translateX(-100px);
        opacity: 0;
      }
      100% {
        transform: translateX(0);
        opacity: 1;
      }
    }

    @keyframes fade-right {
      0% {
        transform: translateX(100px);
        opacity: 0;
      }
      100% {
        transform: translateX(0);
        opacity: 1;
      }
    }

    /* Responsive */
    @media (max-width: 992px) {
      section {
        padding: 4rem 2rem;
      }

      .video-section video {
        width: 90%;
        height: 60%;
      }
    }

    @media (max-width: 768px) {
      .logo {
        width: 200px;
        height: 200px;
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

      .nav-right .social-icons {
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

      section h2 {
        font-size: 2.2rem;
      }

      .event-image img {
        height: 250px;
        width: 100%;
      }

      .event-details {
        padding: 2rem;
      }

      .video-section video {
        width: 95%;
      }
    }

    @media (max-width: 576px) {
      section {
        padding: 3rem 1.5rem;
      }

      .service-card {
        padding: 1.5rem;
      }

      .contact-section {
        padding: 2rem 1.5rem;
      }
    }
    @media (max-width: 768px) {
  /* ... vos autres règles mobiles existantes ... */
  
  .nav-right .social-icons {
    display: none; /* Cache les icônes desktop en mobile */
  }
  
  .mobile-social-icons {
    display: flex; /* Affiche les icônes mobiles */
    justify-content: center;
    gap: 1.5rem;
    margin-top: 2rem;
  }
}

@media (min-width: 769px) {
  .mobile-social-icons {
    display: none !important; /* Cache les icônes mobiles en desktop */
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
      <a href="#accueil" style="font-family: Hirarki-italic; font-size:22px">Accueil</a>
      <a href="#reservation" style="font-family: Hirarki-italic; font-size:22px" >Reservation</a>
      <a href="#services" style="font-family: Hirarki-italic; font-size:22px">Services</a>
      <a href="#evenements" style="font-family: Hirarki-italic; font-size:22px">Evenements</a>
      <a href="#contact" style="font-family: Hirarki-italic; font-size:22px">Contact</a>
      
      <!-- Icônes sociaux (version mobile seulement) -->
      <div class="mobile-social-icons">
        <a href="https://wa.me/2250704855555" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        <a href="https://instagram.com/monalisa_abidjan" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://facebook.com/monalisaabidjan" target="_blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
      </div>
    </div>
    
    <!-- Conteneur droit (desktop seulement) -->
    <div class="nav-right">
      <!-- Icônes sociaux (version desktop) -->
      <div class="social-icons">
        <a href="https://wa.me/2250704855555" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
        <a href="https://instagram.com/monalisa_abidjan" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="https://facebook.com/monalisaabidjan" target="_blank" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
      </div>
      
      <!-- Bouton Localisation -->
      <button class="localisation-btn" id="localisationBtn">
        <i class="fas fa-map-marker-alt"></i> Localisation
      </button>
    </div>
  </nav>

  <header id="accueil">
    <div class="logo-container">
      
      <h1 class="animate__animated animate__fadeIn" style="font-family: Hirarki-italic; color:#ffffff;font-size:50px">Mona Lisa</h1>
    </div>
    
    <p class="sous-titre" style="padding-top:60px;" >Ou l'art de la table rencontre le raffinement</p>
    
    <button class="reservation-btn" onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})">
      Réserver maintenant <i class="fas fa-arrow-right"></i>
    </button>
  </header>

  <!-- Réservation -->
  <section id="reservation" class="reveal">
    <div class="container">
      <h2 class="section-title">Reservez votre table</h2>
      <form class="reservation-form" method="POST" action="traitement/reservation.php">
        <input type="text" name="nom_prenoms" placeholder="Nom et prénoms" required>
        <input type="tel" name="telephone" pattern="[0-9]{10}" placeholder="07 04 85 55 55" required>
        <input type="date" name="date" required>
        <input type="time" name="heure" required>
        <select name="personnes" required>
          <option value="" disabled selected>Nombre de personnes</option>
          <option value="1">1 personne</option>
          <option value="2">2 personnes</option>
          <option value="3-4">3-4 personnes</option>
          <option value="5-6">5-6 personnes</option>
          <option value="7+">7+ personnes</option>
        </select>
        <button type="submit">Valider la réservation <i class="fas fa-check"></i></button>
      </form>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="reveal">
    <h2>Nos Services</h2>
    <div class="services-grid">
      <div class="service-card">
        <h3>Plats raffinés</h3>
        <p>Découvrez notre sélection de plats gastronomiques inspirés de la cuisine française avec une touche contemporaine.</p>
        <a href="pdf/Menu Monalisa - Plat (2).pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
      <div class="service-card">
        <h3>Cocktails Créatifs</h3>
        <p>Nos mixologues ont créé une carte de cocktails uniques, mêlant saveurs classiques et innovations audacieuses.</p>
        <a href="pdf/menu cocktails.pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
      <div class="service-card">
        <h3>Vins & Spiritueux</h3>
        <p>Notre cave à vin sélectionne les meilleurs crus français et internationaux pour accompagner votre repas.</p>
        <a href="chemin/vers/menu_plats.pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
    </div>
  </section>


    
 <!-- Événements -->
  <section id="evenements" class="reveal">
    <h2>Nos Evenements</h2>
    
    <div class="events-gallery">
      <!-- Événement 1 - Rumba Live -->
      <div class="event-card">
        <div class="event-image">
          <img src="images/visuel soirée rumba 3.png" alt="Soirée Rumba Live">
        </div>
      </div>
      
      <!-- Événement 2 - Soirée Festive -->
      <div class="event-card">
        <div class="event-image">
          <img src="images/soirée1 (2).jpeg" alt="Soirée Festive">
        </div>
      </div>
      
      <!-- Événement 3 - Ladies Night -->
      <div class="event-card">
        <div class="event-image">
          <img src="images/soirée1 (3).jpeg" alt="Ladies Night">
        </div>
      </div>
    </div>
  </section>


  <!-- Vidéo -->
  <section class="video-section reveal">
    <h2>Une Experience Unique</h2>
    <video controls poster="images/DA-Monalisa-12-1.png">
      <source src="images/presen (2).mp4" type="video/mp4">
      Votre navigateur ne supporte pas la vidéo.
    </video>
  </section>

  <!-- Contact -->
  <section id="contact" class="reveal">
    <div class="container">
      <h2 class="section-title">Contactez-nous</h2>
      
      <div class="contact-section">
        <form method="POST" action="traitement/contact.php">
          <input type="text" name="nom" placeholder="Votre nom" required>
          <input type="email" name="email" placeholder="Votre email" required>
          <input type="tel" name="telephone" placeholder="Votre téléphone">
          <textarea name="message" placeholder="Votre message" required></textarea>
          <button type="submit">Envoyer <i class="fas fa-paper-plane"></i></button>
        </form>
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-content">
      <div class="footer-column">
        <h3>Monalisa</h3>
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
        <p><i class="fas fa-map-marker-alt"></i> Riviera 3 Boulevard Arsène Usher Assouan, Abidjan</p>
        <p><i class="fas fa-phone"></i> +225 07 04 85 55 55</p>
        <p><i class="fas fa-envelope"></i> contact@monalisa-abidjan.com</p>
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
      
      for (let i = 0; i < reveals.length; i++) {
        const windowHeight = window.innerHeight;
        const elementTop = reveals[i].getBoundingClientRect().top;
        const elementVisible = 150;
        
        if (elementTop < windowHeight - elementVisible) {
          reveals[i].classList.add('active');
        }
      }
    }
    
    window.addEventListener('scroll', reveal);
    reveal(); // Pour déclencher au chargement
    
    // Gestion du bouton de localisation
    const localisationBtn = document.getElementById('localisationBtn');
    localisationBtn.addEventListener('click', () => {
      window.open('https://goo.gl/maps/WdRk9HLV1NJsVPr3A', '_blank');
    });
  </script>
</body>
</html>