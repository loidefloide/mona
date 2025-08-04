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
      font-display: swap;
    }

    :root {
      --vert: #074028;
      --vert-fonce: #05281c;
      --dore: #c29e5f;
      --dore-fonce: #a8844d;
      --dore-clair: #e8d9b5;
      --ivoire: #f1e5da;
      --blanc: #ffffff;
      --noir: #1a1a1a;
      --transition: all 0.3s ease;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 80px;
    }

    body {
      font-family: 'Open Sans', sans-serif;
      background-color: var(--ivoire);
      color: var(--vert);
      line-height: 1.7;
      overflow-x: hidden;
    }

    h1, h2, h3, h4 {
      font-family: 'Hirarki-italic', serif;
      font-weight: 200;
      line-height: 1.5;
    }

    /* Particules festives en arrière-plan */
    .particles-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -1;
      overflow: hidden;
    }

    .particle {
      position: absolute;
      background: var(--dore);
      border-radius: 50%;
      opacity: 0.4;
      animation: float 18s infinite linear;
      box-shadow: 0 0 10px rgba(194, 158, 95, 0.3);
    }

    @keyframes float {
      0% {
        transform: translateY(100vh) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 0.4;
      }
      90% {
        opacity: 0.4;
      }
      100% {
        transform: translateY(-100px) rotate(360deg);
        opacity: 0;
      }
    }

    /* Étoiles festives */
    .stars {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1;
    }

    .star {
      position: absolute;
      background: #fff;
      clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
      animation: twinkle 4s infinite;
      box-shadow: 0 0 8px rgba(255, 255, 255, 0.6);
    }

    @keyframes twinkle {
      0%, 100% { opacity: 0; transform: scale(0.3); }
      50% { opacity: 0.8; transform: scale(1); }
    }

    /* Feux d'artifice élégants */
    .fireworks-container {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 1000;
      overflow: hidden;
    }

    .firework {
      position: absolute;
      width: 3px;
      height: 3px;
      border-radius: 50%;
      animation: firework 1.5s ease-out forwards;
      box-shadow: 0 0 6px currentColor;
    }

    @keyframes firework {
      0% {
        transform: scale(0);
        opacity: 1;
      }
      50% {
        transform: scale(1);
        opacity: 1;
      }
      100% {
        transform: scale(1.8);
        opacity: 0;
      }
    }

     /* Header avec effet subtil */
    header {
      position: relative;
      height: 100vh;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.3), rgba(7, 64, 40, 0.2)), 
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
      height: 80px;
      background: linear-gradient(to top, var(--ivoire), transparent);
      z-index: 1;
    }

    .logo-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 2;
      position: relative;
    }

    /* Titre élégant avec effet festif subtil */
    header h1 {
      font-family: 'Hirarki-italic';
      color: #ffffff;
      font-size: 70px;
      text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3), 0 0 30px rgba(194, 158, 95, 0.4);
      position: relative;
      background: linear-gradient(45deg, #fff, var(--dore), #fff);
      background-size: 200% 200%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shimmer 4s ease-in-out infinite;
    }

    @keyframes shimmer {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    header .sous-titre {
      color: var(--blanc);
      font-size: 1.8rem;
      margin-bottom: 2rem;
      max-width: 700px;
      text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
      z-index: 2;
      position: relative;
      padding-top: 60px;
    }

    /* Bouton de réservation festif mais élégant */
    header .reservation-btn {
      margin-top: 1.5rem;
      padding: 1.2rem 3rem;
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      border-radius: 50px;
      font-size: 1.2rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(194, 158, 95, 0.3);
      z-index: 2;
      position: relative;
      overflow: hidden;
    }

    header .reservation-btn::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
      transform: rotate(45deg);
      transition: all 0.6s;
      opacity: 0;
    }

    header .reservation-btn:hover::before {
      animation: shine 0.6s ease-in-out;
    }

    @keyframes shine {
      0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); opacity: 0; }
      50% { opacity: 1; }
      100% { transform: translateX(100%) translateY(100%) rotate(45deg); opacity: 0; }
    }

    header .reservation-btn:hover {
      background: linear-gradient(135deg, var(--vert), var(--vert-fonce));
      transform: translateY(-3px) scale(1.02);
      box-shadow: 0 8px 25px rgba(7, 64, 40, 0.4);
    }

    /* Navigation épurée avec espacement réduit */
    nav {
      background: rgba(7, 64, 40, 0.95);
      backdrop-filter: blur(15px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      color: var(--blanc);
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 999;
      transition: var(--transition);
      height: 70px;
    }

    nav.scrolled {
      padding: 0.8rem 2rem;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      height: 65px;
    }

    .nav-links {
      display: flex;
      gap: 1.5rem;
    }

    .nav-links a {
      color: var(--blanc);
      text-decoration: none;
      font-weight: 500;
      font-size: 1.1rem;
      position: relative;
      padding: 0.5rem 1rem;
      transition: var(--transition);
      border-radius: 8px;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: var(--dore);
      transition: width 0.3s ease;
    }

    .nav-links a:hover {
      color: var(--dore-clair);
    }

    .nav-links a:hover::after {
      width: 80%;
    }

    .nav-links a.active {
      color: var(--dore);
      background: rgba(194, 158, 95, 0.1);
    }

    .nav-links a.active::after {
      width: 80%;
    }

    .nav-right {
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .social-icons {
      display: flex;
      gap: 1rem;
    }

    .social-icons a {
      color: var(--blanc);
      font-size: 1.2rem;
      transition: var(--transition);
    }

    .social-icons a:hover {
      color: var(--dore);
      transform: translateY(-2px);
    }

    /* Menu Hamburger */
    .hamburger {
      display: none;
      cursor: pointer;
      background: none;
      border: none;
      color: var(--blanc);
      font-size: 1.5rem;
      padding: 0.5rem;
      transition: var(--transition);
    }

    .hamburger:hover {
      color: var(--dore);
    }

    .localisation-btn {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      border-radius: 25px;
      padding: 0.7rem 1.5rem;
      font-size: 0.95rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 2px 8px rgba(194, 158, 95, 0.3);
    }

    .localisation-btn:hover {
      background: linear-gradient(135deg, var(--vert), var(--vert-fonce));
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(7, 64, 40, 0.4);
    }

    /* Sections générales */
    section {
      padding: 5rem 2rem;
      max-width: 1200px;
      margin: auto;
      position: relative;
    }

    section h2 {
      font-size: 3rem;
      color: var(--dore);
      margin-bottom: 3rem;
      text-align: center;
      position: relative;
    }

    section h2::after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 80px;
      height: 3px;
      background: var(--dore);
      border-radius: 2px;
    }

    /* Section Réservation */
    #reservation {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(5, 40, 28, 0.98));
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: var(--blanc);
      border-radius: 15px;
      margin: 2rem;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
      background: rgba(255, 255, 255, 0.1);
      color: var(--blanc);
    }

    .reservation-form input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .reservation-form input:focus,
    .reservation-form select:focus {
      outline: none;
      border-color: var(--dore);
      box-shadow: 0 0 0 2px rgba(194, 158, 95, 0.3);
      background: rgba(255, 255, 255, 0.15);
    }

    .reservation-form button {
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      cursor: pointer;
      font-weight: 600;
    }

    .reservation-form button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(194, 158, 95, 0.4);
    }

    /* Services avec effets festifs subtils */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin-top: 3rem;
    }

    .service-card {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(5, 40, 28, 0.98));
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      padding: 1rem;
      transition: all 0.4s ease;
      color: var(--blanc);
      position: relative;
      overflow: hidden;
    }

    .service-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(194, 158, 95, 0.1), transparent);
      opacity: 0;
      transition: opacity 0.4s;
    }

    .service-card:hover {
      transform: translateY(-8px) scale(1.02);
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .service-card:hover::before {
      opacity: 1;
    }

    .service-card h3 {
      color: var(--dore);
      margin-bottom: 1.5rem;
      font-size: 1.8rem;
      text-shadow: 0 2px 8px rgba(194, 158, 95, 0.3);
    }

    /* Images de service intégrées */
    .service-image {
      width: 100%;
      height: 350px;
      border-radius: 10px;
      margin-bottom: 1.5rem;
      overflow: hidden;
      position: relative;
    }

    .service-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .service-card:hover .service-image img {
      transform: scale(1.05);
    }

    .pdf-button {
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      padding: 0.8rem 1.5rem;
      border-radius: 25px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      transition: var(--transition);
      font-weight: 500;
      position: relative;
      overflow: hidden;
    }

    .pdf-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
      transition: left 0.5s;
    }

    .pdf-button:hover::before {
      left: 100%;
    }

    .pdf-button:hover {
      transform: translateY(-2px) scale(1.05);
      box-shadow: 0 6px 20px rgba(194, 158, 95, 0.4);
    }

    /* Galerie cocktails élégante */
    .cocktails-showcase {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
      margin: 3rem 0;
    }

    .cocktail-card {
      position: relative;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      transition: all 0.3s ease;
      background: var(--blanc);
    }

    .cocktail-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .cocktail-image {
      width: 100%;
      height: 500px;
      position: relative;
      overflow: hidden;
    }

    .cocktail-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .cocktail-card:hover .cocktail-image img {
      transform: scale(1.05);
    }

    .cocktail-info {
      padding: 1.5rem;
      text-align: center;
    }

    .cocktail-info h4 {
      font-size: 1.3rem;
      color: var(--vert);
      margin-bottom: 0.5rem;
    }

    .cocktail-info p {
      color: var(--vert);
      opacity: 0.8;
      font-size: 0.95rem;
    }

    /* Événements */
    .events-gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin-top: 3rem;
      justify-items: center;
    }

    .event-card {
      transition: var(--transition);
      position: relative;
    }

    .event-card:hover {
      transform: translateY(-3px);
    }

    .event-image {
      width: 100%;
      position: relative;
      overflow: hidden;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }

    .event-image img {
      width: 100%;
      height: auto;
      display: block;
      object-fit: contain;
      object-position: center;
      transition: var(--transition);
    }

    .event-card:hover .event-image img {
      transform: scale(1.02);
    }

    /* Section Gastronomie avec plat intégré */
    .gastronomy-section {
      background: var(--blanc);
      border-radius: 20px;
      padding: 4rem 3rem;
      margin: 3rem 0;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .gastronomy-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
    }

    .gastronomy-text h3 {
      font-size: 2.5rem;
      color: var(--vert);
      margin-bottom: 1.5rem;
    }

    .gastronomy-text p {
      font-size: 1.1rem;
      line-height: 1.8;
      color: var(--vert);
      opacity: 0.9;
      margin-bottom: 1rem;
    }

    .gastronomy-image {
      position: relative;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .gastronomy-image img {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.3s ease;
    }

    .gastronomy-section:hover .gastronomy-image img {
      transform: scale(1.02);
    }

    /* Section Vidéo */
    .video-section {
      position: relative;
      padding: 6rem 2rem;
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(0, 0, 0, 0.8));
      color: var(--blanc);
      text-align: center;
    }

    .video-section h2 {
      color: var(--dore-clair);
      margin-bottom: 3rem;
      font-size: 3rem;
    }

    .video-section video {
      width: 85%;
      max-width: 1000px;
      border-radius: 15px;
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
      transition: var(--transition);
    }

    .video-section video:hover {
      transform: scale(1.02);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
    }

    /* Section Contact */
    .contact-section {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(5, 40, 28, 0.98));
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      padding: 3rem;
      margin: 2rem auto 0;
      max-width: 900px;
      transition: var(--transition);
      color: var(--blanc);
    }

    .contact-section:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.15);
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
      background: rgba(255, 255, 255, 0.1);
      color: var(--blanc);
    }

    .contact-section input:focus,
    .contact-section textarea:focus {
      outline: none;
      border-color: var(--dore);
      box-shadow: 0 0 0 2px rgba(194, 158, 95, 0.3);
      background: rgba(255, 255, 255, 0.15);
    }

    .contact-section button {
      padding: 1rem;
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      border-radius: 25px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
    }

    .contact-section button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(194, 158, 95, 0.4);
    }

    /* Footer */
    footer {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.98), rgba(0, 0, 0, 0.9));
      color: var(--blanc);
      padding: 4rem 2rem 2rem;
      text-align: center;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 3rem;
      text-align: left;
    }

    .footer-column h3 {
      font-size: 1.6rem;
      margin-bottom: 1.5rem;
      color: var(--dore-clair);
      position: relative;
      padding-bottom: 0.5rem;
    }

    .footer-column h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 2px;
      background: var(--dore);
      border-radius: 2px;
    }

    .footer-column p, 
    .footer-column a {
      margin-bottom: 0.8rem;
      display: block;
      color: var(--dore-clair);
      text-decoration: none;
      transition: var(--transition);
      opacity: 0.9;
    }

    .footer-column a:hover {
      color: var(--blanc);
      opacity: 1;
    }

    .footer-bottom {
      margin-top: 3rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Animations simples */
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

    /* Effets de révélation au scroll */
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.8s ease;
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      section {
        padding: 4rem 2rem;
      }

      section h2 {
        font-size: 2.5rem;
      }

      header h1 {
        font-size: 50px;
      }

      .video-section video {
        width: 90%;
      }

      .contact-section {
        padding: 2.5rem 2rem;
      }

      .gastronomy-content {
        grid-template-columns: 1fr;
        text-align: center;
      }

      .cocktails-showcase {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      }
    }

    @media (max-width: 768px) {
      header h1 {
        font-size: 40px;
      }

      header .sous-titre {
        font-size: 1.4rem;
        padding-top: 40px;
      }

      nav {
        padding: 1rem;
      }

      .nav-links {
        position: fixed;
        top: 65px;
        left: -100%;
        width: 100%;
        height: calc(100vh - 65px);
        background: linear-gradient(135deg, rgba(7, 64, 40, 0.98), rgba(0, 0, 0, 0.95));
        backdrop-filter: blur(20px);
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2rem;
        transition: all 0.3s ease;
        z-index: 998;
      }

      .nav-links.active {
        left: 0;
      }

      .nav-links a {
        font-size: 1.3rem;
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
        transition: var(--transition);
      }

      .mobile-social-icons a:hover {
        color: var(--dore);
        transform: scale(1.1);
      }

      section h2 {
        font-size: 2.2rem;
      }

      .services-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .events-gallery {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .cocktails-showcase {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .video-section {
        padding: 4rem 1rem;
      }

      .video-section h2 {
        font-size: 2.2rem;
      }

      .video-section video {
        width: 95%;
      }

      .contact-section {
        margin: 1rem;
        padding: 2rem;
      }

      #reservation {
        margin: 1rem;
        border-radius: 12px;
      }

      .gastronomy-section {
        padding: 3rem 2rem;
        margin: 2rem 1rem;
      }
    }

    @media (max-width: 576px) {
      section {
        padding: 3rem 1.5rem;
      }

      header h1 {
        font-size: 35px;
      }

      header .sous-titre {
        font-size: 1.2rem;
        padding-top: 30px;
      }

      .service-card {
        padding: 2rem 1.5rem;
      }

      .contact-section {
        padding: 2rem 1.5rem;
      }

      .reservation-form input,
      .reservation-form select,
      .reservation-form button {
        flex: 1 1 100%;
      }

      .gastronomy-section {
        padding: 2.5rem 1.5rem;
      }
    }

    @media (min-width: 769px) {
      .mobile-social-icons {
        display: none !important;
      }
    }
  </style>
</head>
<body>
  <!-- Particules festives en arrière-plan -->
  <div class="particles-bg" id="particles-bg"></div>
  
  <!-- Étoiles festives -->
  <div class="stars" id="stars"></div>
  
  <!-- Conteneur pour les feux d'artifice -->
  <div class="fireworks-container" id="fireworks-container"></div>

  <nav id="navbar">
    <!-- Bouton Hamburger (mobile seulement) -->
    <button class="hamburger" id="hamburger">
      <i class="fas fa-bars"></i>
    </button>
    
    <!-- Liens de navigation -->
    <div class="nav-links" id="navLinks">
      <a href="#accueil" style="font-family: Hirarki-italic; font-size:20px">Accueil</a>
      <a href="#reservation" style="font-family: Hirarki-italic; font-size:20px">Reservation</a>
      <a href="#services" style="font-family: Hirarki-italic; font-size:20px">Services</a>
      <a href="#evenements" style="font-family: Hirarki-italic; font-size:20px">Evenements</a>
      <a href="#contact" style="font-family: Hirarki-italic; font-size:20px">Contact</a>
      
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
      <h1>Monalisa</h1>
    </div>
    
    <p class="sous-titre">Où l'art de la table rencontre le raffinement</p>
    
    <button class="reservation-btn" onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})">
      Reserver maintenant <i class="fas fa-arrow-right"></i>
    </button>
  </header>

  <!-- Réservation -->
  <section id="reservation" class="reveal">
    <div class="container">
      <h2 class="section-title">Reservez votre table</h2>
      <form class="reservation-form" method="POST" action="traitement/reservation.php">
        <input type="text" name="nom_prenoms" placeholder="Nom et prénoms" required>
        <input type="tel" name="telephone" pattern="[0-9]{10}" placeholder="07 14 17 17 88" required>
        <input type="date" name="date" required>
        <input type="time" name="heure" required>
        <select name="personnes" style="background-color: #05281c;" required>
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

  <!-- Section Gastronomie -->
  <section class="gastronomy-section reveal" >
    <div class="gastronomy-content">
      <div class="gastronomy-text">
        <h3>L'Art Culinaire</h3>
        <p>Découvrez notre cuisine raffinée où chaque plat est une œuvre d'art. Notre chef étoilé sublime les saveurs avec une présentation exceptionnelle.</p>
        <p>Des ingrédients soigneusement sélectionnés, une technique irréprochable et une créativité sans limites pour une expérience gastronomique inoubliable.</p>
      </div>
      <div class="gastronomy-image">
        <img src="../mona/images/header_mona.png">
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="reveal">
    <h2>Nos Services</h2>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-image">
          <img src="../mona/images/plat rafine 1.jpeg">
        </div>
        <h3>Plats raffines</h3>
        <p>Découvrez notre sélection de plats gastronomiques inspirés de la cuisine française avec une touche contemporaine.</p>
        <a href="pdf/Menu Monalisa - Plat.pdf (1).pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
      
      <div class="service-card">
        <div class="service-image">
          <img src="../mona/images/DA-Monalisa-1.png" alt="Cocktail créatif" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <h3>Cocktails Creatifs</h3>
        <p>Nos mixologues ont créé une carte de cocktails uniques, mêlant saveurs classiques et innovations audacieuses.</p>
        <a href="pdf/Cocktails.pdf (1).pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
      
      <div class="service-card">
        <div class="service-image">
          <img src="../mona/images/vin.jpeg" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
        <h3>Vins & Spiritueux</h3>
        <p>Notre cave à vin sélectionne les meilleurs crus français et internationaux pour accompagner votre repas.</p>
        <a href="pdf/Vins et spiritueux  (1).pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Section Cocktails Showcase -->
  <section class="reveal">
    <h2>Nos Creations</h2>
    <div class="cocktails-showcase" >
      <div class="cocktail-card" style="background-color: #05281c;">
        <div class="cocktail-image">
          <img src="../mona/images/DA-Monalisa-4.png">
        </div>
        <div class="cocktail-info">
          <h4 style="color:#ffffff;">Signature Tropical</h4>
          <p style="color:#ffffff;">Un mélange exotique aux notes d'agrumes et d'herbes fraîches</p>
        </div>
      </div>
      
      <div class="cocktail-card" style="background-color: #05281c;">
        <div class="cocktail-image">
          <img src="../mona/images/cocktail rouge.jpeg">
        </div>
        <div class="cocktail-info">
          <h4 style="color:#ffffff;">Rouge Passion</h4>
          <p style="color:#ffffff;">Une création audacieuse aux fruits rouges et épices subtiles</p>
        </div>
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
    <div class="events-gallery">
      <!-- Événement 1 - Rumba Live -->
      <div class="event-card">
        <div class="event-image">
          <img src="images/veni.jpeg" alt="Soirée Rumba Live">
        </div>
      </div>
      
      <!-- Événement 2 - Soirée Festive -->
      <div class="event-card">
        <div class="event-image">
          <img src="images/summer.jpeg" alt="Soirée Festive">
        </div>
      </div>
      
    </div>
  </section>

  <!-- Vidéo -->
  <section class="video-section reveal">
    <h2>Une Experience Unique</h2>
    <video controls poster="images/DA-Monalisa-12-1.png">
      <source src="video/video soirée vidi vini vici.mp4" type="video/mp4">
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
        <p>Où l'art de la table rencontre le raffinement et l'ambiance</p>
      </div>
      
      <div class="footer-column">
        <h3>Horaires</h3>
        <p>Lundi : fermé</p>
        <p>Mardi-Dimanche: 19h-03h </p>
       
      </div>
      
      <div class="footer-column">
        <h3>Contact</h3>
        <p><i class="fas fa-map-marker-alt"></i> Riviera 3 Boulevard Arsène Usher Assouan, Abidjan</p>
        <p><i class="fas fa-phone"></i> +225 07 14 17 17 88</p>
        <p><i class="fas fa-envelope"></i> contact@monalisa-abidjan.com</p>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>&copy; 2023 Mona Lisa - Tous droits réservés</p>
    </div>
  </footer>

  <script>
    // Variables globales
    let particlesCount = 0;
    const maxParticles = 20;
    
    // Création des particules festives
    function createParticle() {
      if (particlesCount >= maxParticles) return;
      
      const particle = document.createElement('div');
      particle.className = 'particle';
      
      const size = Math.random() * 5 + 3;
      particle.style.width = size + 'px';
      particle.style.height = size + 'px';
      particle.style.left = Math.random() * 100 + '%';
      particle.style.animationDelay = Math.random() * 18 + 's';
      particle.style.animationDuration = (Math.random() * 8 + 18) + 's';
      
      document.getElementById('particles-bg').appendChild(particle);
      particlesCount++;
      
      setTimeout(() => {
        if (particle.parentNode) {
          particle.parentNode.removeChild(particle);
          particlesCount--;
        }
      }, 22000);
    }
    
    // Création des étoiles festives
    function createStars() {
      const starsContainer = document.getElementById('stars');
      const numStars = 25;
      
      for (let i = 0; i < numStars; i++) {
        const star = document.createElement('div');
        star.className = 'star';
        
        const size = Math.random() * 3 + 2;
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        star.style.left = Math.random() * 100 + '%';
        star.style.top = Math.random() * 100 + '%';
        star.style.animationDelay = Math.random() * 4 + 's';
        star.style.animationDuration = (Math.random() * 2 + 3) + 's';
        
        starsContainer.appendChild(star);
      }
    }
    
    // Feux d'artifice élégants
    function createFirework(x, y) {
      const colors = ['#c29e5f', '#e8d9b5', '#ffffff', '#f1e5da'];
      const fireworksContainer = document.getElementById('fireworks-container');
      
      for (let i = 0; i < 8; i++) {
        const firework = document.createElement('div');
        firework.className = 'firework';
        firework.style.background = colors[Math.floor(Math.random() * colors.length)];
        firework.style.left = x + 'px';
        firework.style.top = y + 'px';
        
        const angle = (i / 8) * 2 * Math.PI;
        const distance = Math.random() * 60 + 40;
        
        firework.style.transform = `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px)`;
        
        fireworksContainer.appendChild(firework);
        
        setTimeout(() => {
          if (firework.parentNode) {
            firework.parentNode.removeChild(firework);
          }
        }, 1500);
      }
    }
    
    // Gestion du menu hamburger simple
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      
      // Animation simple de l'icône hamburger
      if (navLinks.classList.contains('active')) {
        hamburger.innerHTML = '<i class="fas fa-times"></i>';
      } else {
        hamburger.innerHTML = '<i class="fas fa-bars"></i>';
      }
    });
    
    // Navigation fluide
    function smoothScrollTo(targetId) {
      const target = document.getElementById(targetId);
      if (target) {
        const navHeight = document.getElementById('navbar').offsetHeight;
        const targetPosition = target.offsetTop - navHeight - 20;
        
        window.scrollTo({
          top: targetPosition,
          behavior: 'smooth'
        });
      }
    }
    
    // Gestion des liens de navigation
    document.querySelectorAll('.nav-links a[href^="#"]').forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const targetId = link.getAttribute('href').substring(1);
        
        // Fermer le menu mobile si ouvert
        if (navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
          hamburger.innerHTML = '<i class="fas fa-bars"></i>';
        }
        
        // Scroll fluide vers la section
        smoothScrollTo(targetId);
      });
    });
    
    // Surlignage de la section active
    function highlightActiveSection() {
      const sections = document.querySelectorAll('section[id], header[id]');
      const navLinks = document.querySelectorAll('.nav-links a[href^="#"]');
      const navHeight = document.getElementById('navbar').offsetHeight;
      
      let currentSection = '';
      
      sections.forEach(section => {
        const sectionTop = section.offsetTop - navHeight - 50;
        const sectionHeight = section.offsetHeight;
        
        if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
          currentSection = section.getAttribute('id');
        }
      });
      
      navLinks.forEach(link => {
        link.classList.remove('active');
        const href = link.getAttribute('href').substring(1);
        if (href === currentSection) {
          link.classList.add('active');
        }
      });
    }
    
    // Effet de navbar au scroll
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
      
      // Mise à jour de la section active
      highlightActiveSection();
    });
    
    // Animation au scroll simple
    function reveal() {
      const reveals = document.querySelectorAll('.reveal');
      
      for (let i = 0; i < reveals.length; i++) {
        const windowHeight = window.innerHeight;
        const elementTop = reveals[i].getBoundingClientRect().top;
        const elementVisible = 100;
        
        if (elementTop < windowHeight - elementVisible) {
          reveals[i].classList.add('active');
        }
      }
    }
    
    window.addEventListener('scroll', reveal);
    reveal(); // Pour déclencher au chargement
    
    // Gestion du bouton de localisation avec effet festif
    const localisationBtn = document.getElementById('localisationBtn');
    localisationBtn.addEventListener('click', () => {
      // Petit feu d'artifice au clic
      const rect = localisationBtn.getBoundingClientRect();
      createFirework(rect.left + rect.width / 2, rect.top + rect.height / 2);
      
      setTimeout(() => {
        window.open('https://maps.app.goo.gl/d7qZcJJUXxvs5Qc9A', '_blank');
      }, 200);
    });
    
    // Feux d'artifice lors de la soumission des formulaires
    document.querySelectorAll('form').forEach(form => {
      form.addEventListener('submit', (e) => {
        const rect = form.getBoundingClientRect();
        createFirework(rect.left + rect.width / 2, rect.top + rect.height / 2);
        
        // Mini série festive
        setTimeout(() => createFirework(Math.random() * window.innerWidth, Math.random() * 200 + 100), 300);
      });
    });
    
    // Animation au scroll avec petits effets festifs
    function reveal() {
      const reveals = document.querySelectorAll('.reveal');
      
      for (let i = 0; i < reveals.length; i++) {
        const windowHeight = window.innerHeight;
        const elementTop = reveals[i].getBoundingClientRect().top;
        const elementVisible = 100;
        
        if (elementTop < windowHeight - elementVisible) {
          reveals[i].classList.add('active');
          
          // Petit effet festif lors de la révélation des sections importantes
          if ((reveals[i].id === 'evenements' || reveals[i].id === 'services') && !reveals[i].classList.contains('revealed')) {
            reveals[i].classList.add('revealed');
            setTimeout(() => {
              const rect = reveals[i].getBoundingClientRect();
              createFirework(rect.left + rect.width / 2, rect.top + 150);
            }, 600);
          }
        }
      }
    }
    
    window.addEventListener('scroll', reveal);
    reveal(); // Pour déclencher au chargement
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', () => {
      // Création des étoiles festives
      createStars();
      
      // Création périodique de particules festives
      setInterval(createParticle, 2000);
      
      // Highlighting initial de la section active
      highlightActiveSection();
      
      // Effet d'accueil festif mais élégant
      setTimeout(() => {
        createFirework(window.innerWidth / 2, window.innerHeight / 3);
      }, 1500);
    });

    // Effet de parallaxe subtil sur le header
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      const header = document.getElementById('accueil');
      if (header && scrolled < window.innerHeight) {
        header.style.transform = `translateY(${scrolled * 0.3}px)`;
      }
    });
    
    // Feux d'artifice périodiques pour maintenir l'ambiance festive
    setInterval(() => {
      if (Math.random() < 0.2) { // 20% de chance toutes les 15 secondes
        createFirework(
          Math.random() * window.innerWidth,
          Math.random() * window.innerHeight * 0.4
        );
      }
    }, 15000);
  </script>
</body>
</html>