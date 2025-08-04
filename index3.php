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
      --transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 80px; /* Compense la hauteur de la navbar fixe */
    }

    body {
      font-family: 'Open Sans', sans-serif;
      background-color: var(--ivoire);
      color: var(--vert);
      line-height: 1.7;
      overflow-x: hidden;
      position: relative;
    }

    h1, h2, h3, h4 {
      font-family: 'Hirarki-italic', serif;
      font-weight: 200;
      line-height: 1.5;
    }

    /* Particules en arrière-plan */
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
      opacity: 0.6;
      animation: float 15s infinite linear;
    }

    @keyframes float {
      0% {
        transform: translateY(100vh) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 0.6;
      }
      90% {
        opacity: 0.6;
      }
      100% {
        transform: translateY(-100px) rotate(360deg);
        opacity: 0;
      }
    }

    /* Feux d'artifice */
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
      width: 4px;
      height: 4px;
      border-radius: 50%;
      animation: firework 2s ease-out forwards;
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
        transform: scale(2);
        opacity: 0;
      }
    }

    /* Étoiles scintillantes */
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
      animation: twinkle 3s infinite;
    }

    @keyframes twinkle {
      0%, 100% { opacity: 0; transform: scale(0.5); }
      50% { opacity: 1; transform: scale(1); }
    }

    /* Header avec effet parallaxe amélioré */
    header {
      position: relative;
      height: 100vh;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.4), rgba(7, 64, 40, 0.3)), 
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

    /* Effet de lumière magique */
    header::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 300px;
      height: 300px;
      background: radial-gradient(circle, rgba(194, 158, 95, 0.3) 0%, transparent 70%);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      animation: pulse 4s ease-in-out infinite;
      z-index: 0;
    }

    @keyframes pulse {
      0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 0.3; }
      50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.6; }
    }

    .logo-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      z-index: 2;
      position: relative;
    }

    /* Titre avec effet de brillance */
    header h1 {
      font-family: 'Hirarki-italic';
      color: #ffffff;
      font-size: 70px;
      text-shadow: 0 0 20px rgba(194, 158, 95, 0.8), 0 0 40px rgba(194, 158, 95, 0.6);
      background: linear-gradient(45deg, #fff, var(--dore), #fff);
      background-size: 200% 200%;
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: shimmer 3s ease-in-out infinite;
      position: relative;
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
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 1s 0.5s forwards;
      z-index: 2;
      position: relative;
    }

    /* Bouton de réservation avec effets festifs */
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
      box-shadow: 0 8px 25px rgba(194, 158, 95, 0.4);
      position: relative;
      overflow: hidden;
      transform: translateY(20px);
      opacity: 0;
      animation: fadeInUp 1s 0.7s forwards;
      z-index: 2;
    }

    header .reservation-btn::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
      transform: rotate(45deg);
      transition: all 0.5s;
      opacity: 0;
    }

    header .reservation-btn:hover::before {
      animation: shine 0.5s ease-in-out;
    }

    @keyframes shine {
      0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); opacity: 0; }
      50% { opacity: 1; }
      100% { transform: translateX(100%) translateY(100%) rotate(45deg); opacity: 0; }
    }

    header .reservation-btn:hover {
      background: linear-gradient(135deg, var(--vert), var(--vert-fonce));
      box-shadow: 0 12px 35px rgba(7, 64, 40, 0.6);
      transform: translateY(-5px) scale(1.05);
    }

    /* Navigation stylisée avec navigation fluide améliorée */
    nav {
      background: rgba(7, 64, 40, 0.9);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      color: var(--blanc);
      padding: 1.2rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 999;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      height: 80px;
    }

    nav.scrolled {
      padding: 0.8rem 2rem;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
      background: rgba(7, 64, 40, 0.95);
      height: 70px;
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
      padding: 0.8rem 1.2rem;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border-radius: 25px;
      overflow: hidden;
    }

    /* Effet de fond au survol */
    .nav-links a::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(194, 158, 95, 0.2), rgba(194, 158, 95, 0.1));
      opacity: 0;
      transition: opacity 0.3s ease;
      border-radius: 25px;
      z-index: -1;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: 5px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--dore), var(--dore-clair));
      transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      border-radius: 1px;
    }

    .nav-links a:hover::before {
      opacity: 1;
    }

    .nav-links a:hover {
      color: var(--dore-clair);
      text-shadow: 0 0 10px rgba(194, 158, 95, 0.5);
      transform: translateY(-2px);
    }

    .nav-links a:hover::after {
      width: 60%;
    }

    /* Indicateur de section active */
    .nav-links a.active {
      color: var(--dore);
      background: rgba(194, 158, 95, 0.15);
      backdrop-filter: blur(10px);
    }

    .nav-links a.active::after {
      width: 60%;
      background: var(--dore);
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
      position: relative;
    }

    .social-icons a:hover {
      color: var(--dore);
      transform: translateY(-3px) scale(1.2);
      text-shadow: 0 0 15px rgba(194, 158, 95, 0.8);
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
      transition: var(--transition);
    }

    .hamburger:hover {
      transform: scale(1.1);
      color: var(--dore);
    }

    /* Localisation avec effet néon */
    .localisation-btn {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      border-radius: 50px;
      padding: 0.8rem 1.8rem;
      font-size: 1rem;
      cursor: pointer;
      transition: var(--transition);
      box-shadow: 0 4px 15px rgba(194, 158, 95, 0.3);
      position: relative;
      overflow: hidden;
    }

    .localisation-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .localisation-btn:hover::before {
      left: 100%;
    }

    .localisation-btn:hover {
      background: linear-gradient(135deg, var(--vert), var(--vert-fonce));
      transform: scale(1.05);
      box-shadow: 0 6px 20px rgba(7, 64, 40, 0.4);
    }

    /* Sections générales avec animations */
    section {
      padding: 6rem 2rem;
      max-width: 1200px;
      margin: auto;
      position: relative;
    }

    section h2 {
      font-size: 3.2rem;
      color: var(--dore);
      margin-bottom: 3rem;
      text-align: center;
      position: relative;
      text-shadow: 0 2px 10px rgba(194, 158, 95, 0.3);
    }

    section h2::after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 4px;
      background: linear-gradient(90deg, transparent, var(--dore), transparent);
      border-radius: 2px;
    }

    /* Section Réservation avec glassmorphism */
    #reservation {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(5, 40, 28, 0.98));
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      color: var(--blanc);
      position: relative;
      z-index: 2;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      border-radius: 20px;
      margin: 2rem;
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
      padding: 1.2rem;
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      font-size: 1rem;
      transition: var(--transition);
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(5px);
      color: var(--blanc);
    }

    .reservation-form input::placeholder {
      color: rgba(255, 255, 255, 0.7);
    }

    .reservation-form input:focus,
    .reservation-form select:focus {
      outline: none;
      border-color: var(--dore);
      box-shadow: 0 0 0 3px rgba(194, 158, 95, 0.3), 0 0 20px rgba(194, 158, 95, 0.2);
      background: rgba(255, 255, 255, 0.15);
      transform: scale(1.02);
    }

    .reservation-form button {
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      cursor: pointer;
      font-weight: 600;
      letter-spacing: 0.5px;
      position: relative;
      overflow: hidden;
    }

    .reservation-form button::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: all 0.5s ease;
    }

    .reservation-form button:hover::before {
      width: 300px;
      height: 300px;
    }

    .reservation-form button:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 10px 25px rgba(194, 158, 95, 0.4);
    }

    /* Services avec effets 3D */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 3rem;
      margin-top: 3rem;
      perspective: 1000px;
    }

    .service-card {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(5, 40, 28, 0.98));
      backdrop-filter: blur(15px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      padding: 2.5rem;
      transition: all 0.6s cubic-bezier(0.23, 1, 0.320, 1);
      position: relative;
      overflow: hidden;
      color: var(--blanc);
      transform-style: preserve-3d;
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
      transition: opacity 0.5s;
    }

    .service-card:hover {
      transform: translateY(-15px) rotateX(5deg) rotateY(5deg);
      box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .service-card:hover::before {
      opacity: 1;
    }

    .service-card h3 {
      color: var(--dore);
      margin-bottom: 1.5rem;
      font-size: 2rem;
      text-shadow: 0 2px 10px rgba(194, 158, 95, 0.3);
    }

    .pdf-button {
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      padding: 1rem 2rem;
      border-radius: 50px;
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
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 10px 25px rgba(194, 158, 95, 0.4);
    }

    /* Événements avec grid simple pour voir les visuels complets */
    .events-gallery {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin-top: 3rem;
      justify-items: center;
    }

    .event-card {
      transition: all 0.3s ease;
      position: relative;
    }

    .event-card:hover {
      transform: translateY(-5px);
    }

    .event-image {
      width: 100%;
      position: relative;
      overflow: hidden;
      border-radius: 15px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .event-image img {
      width: 100%;
      height: auto;
      display: block;
      object-fit: contain;
      object-position: center;
      transition: transform 0.3s ease;
    }

    .event-card:hover .event-image img {
      transform: scale(1.02);
    }

    /* Section Vidéo avec ambiance cinématique */
    .video-section {
      position: relative;
      padding: 8rem 2rem;
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(0, 0, 0, 0.8));
      color: var(--blanc);
      text-align: center;
      overflow: hidden;
    }

    .video-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 20% 20%, rgba(194, 158, 95, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(194, 158, 95, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 40% 60%, rgba(194, 158, 95, 0.05) 0%, transparent 50%);
    }

    .video-section h2 {
      color: var(--dore-clair);
      margin-bottom: 3rem;
      font-size: 3.5rem;
      text-shadow: 0 4px 20px rgba(194, 158, 95, 0.5);
      position: relative;
      z-index: 2;
    }

    .video-section video {
      width: 85%;
      max-width: 1000px;
      border-radius: 20px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
      transition: var(--transition);
      position: relative;
      z-index: 2;
    }

    .video-section video:hover {
      box-shadow: 0 35px 80px rgba(0, 0, 0, 0.5);
      transform: scale(1.02);
    }

    /* Section Contact avec design futuriste */
    .contact-section {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.95), rgba(5, 40, 28, 0.98));
      backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 25px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
      padding: 4rem;
      margin: 2rem auto 0;
      max-width: 900px;
      transition: var(--transition);
      color: var(--blanc);
      position: relative;
      overflow: hidden;
    }

    .contact-section::before {
      content: '';
      position: absolute;
      top: -2px;
      left: -2px;
      width: calc(100% + 4px);
      height: calc(100% + 4px);
      background: linear-gradient(45deg, var(--dore), var(--vert), var(--dore));
      background-size: 400% 400%;
      border-radius: 25px;
      z-index: -1;
      animation: borderGlow 4s ease infinite;
    }

    @keyframes borderGlow {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    .contact-section:hover {
      transform: translateY(-5px);
      box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
    }

    .contact-section form {
      display: flex;
      flex-direction: column;
      gap: 2rem;
      position: relative;
      z-index: 1;
    }

    .contact-section input,
    .contact-section textarea {
      width: 100%;
      padding: 1.2rem;
      font-size: 1rem;
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: var(--transition);
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(5px);
      color: var(--blanc);
    }

    .contact-section input:focus,
    .contact-section textarea:focus {
      outline: none;
      border-color: var(--dore);
      box-shadow: 0 0 0 3px rgba(194, 158, 95, 0.3), 0 0 20px rgba(194, 158, 95, 0.2);
      background: rgba(255, 255, 255, 0.15);
      transform: scale(1.02);
    }

    .contact-section button {
      padding: 1.2rem;
      background: linear-gradient(135deg, var(--dore), var(--dore-fonce));
      color: var(--blanc);
      border: none;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      cursor: pointer;
      transition: var(--transition);
      position: relative;
      overflow: hidden;
    }

    .contact-section button::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: all 0.5s ease;
    }

    .contact-section button:hover::before {
      width: 300px;
      height: 300px;
    }

    .contact-section button:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 15px 30px rgba(194, 158, 95, 0.4);
    }

    /* Footer avec design premium */
    footer {
      background: linear-gradient(135deg, rgba(7, 64, 40, 0.98), rgba(0, 0, 0, 0.9));
      color: var(--blanc);
      padding: 5rem 2rem 2rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    footer::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 5px;
      background: linear-gradient(90deg, var(--dore), var(--vert), var(--dore));
      background-size: 200% 200%;
      animation: gradientMove 3s ease infinite;
    }

    @keyframes gradientMove {
      0%, 100% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 3rem;
      text-align: left;
      position: relative;
      z-index: 2;
    }

    .footer-column h3 {
      font-size: 1.8rem;
      margin-bottom: 2rem;
      color: var(--dore-clair);
      position: relative;
      padding-bottom: 1rem;
      text-shadow: 0 2px 10px rgba(194, 158, 95, 0.3);
    }

    .footer-column h3::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background: linear-gradient(90deg, var(--dore), transparent);
      border-radius: 2px;
    }

    .footer-column p, 
    .footer-column a {
      margin-bottom: 1rem;
      display: block;
      color: var(--dore-clair);
      text-decoration: none;
      transition: var(--transition);
      opacity: 0.9;
    }

    .footer-column a:hover {
      color: var(--blanc);
      transform: translateX(5px);
      opacity: 1;
      text-shadow: 0 0 10px rgba(194, 158, 95, 0.5);
    }

    .footer-bottom {
      margin-top: 4rem;
      padding-top: 2rem;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      position: relative;
      z-index: 2;
    }

    /* Animations personnalisées */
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

    @keyframes ripple {
      0% {
        transform: scale(0);
        opacity: 1;
      }
      20% {
        transform: scale(25);
        opacity: 1;
      }
      100% {
        opacity: 0;
        transform: scale(40);
      }
    }

    /* Effets de révélation au scroll améliorés */
    .reveal {
      position: relative;
      opacity: 0;
      transform: translateY(50px);
      transition: all 1s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .reveal.active {
      opacity: 1;
      transform: translateY(0);
    }

    .reveal.active.fade-left {
      animation: fade-left 1s ease-out;
    }

    .reveal.active.fade-right {
      animation: fade-right 1s ease-out;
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

    /* Effets de curseur personnalisés */
    .interactive-cursor {
      position: fixed;
      width: 20px;
      height: 20px;
      background: rgba(194, 158, 95, 0.8);
      border-radius: 50%;
      pointer-events: none;
      z-index: 9999;
      transition: all 0.3s ease;
      transform: translate(-50%, -50%);
    }

    .interactive-cursor.hover {
      width: 40px;
      height: 40px;
      background: rgba(194, 158, 95, 0.3);
      border: 2px solid var(--dore);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      section {
        padding: 4rem 2rem;
      }

      section h2 {
        font-size: 2.8rem;
      }

      header h1 {
        font-size: 50px;
      }

      .video-section video {
        width: 90%;
      }

      .contact-section {
        padding: 3rem 2rem;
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
        top: 70px;
        left: -100%;
        width: 100%;
        height: calc(100vh - 70px);
        background: linear-gradient(135deg, rgba(7, 64, 40, 0.98), rgba(0, 0, 0, 0.95));
        backdrop-filter: blur(20px);
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3rem;
        transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
        z-index: 998;
      }

      .nav-links.active {
        left: 0;
      }

      .nav-links a {
        font-size: 1.5rem;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
      }

      .nav-links.active a {
        opacity: 1;
        transform: translateY(0);
      }

      .nav-links.active a:nth-child(1) { transition-delay: 0.1s; }
      .nav-links.active a:nth-child(2) { transition-delay: 0.2s; }
      .nav-links.active a:nth-child(3) { transition-delay: 0.3s; }
      .nav-links.active a:nth-child(4) { transition-delay: 0.4s; }
      .nav-links.active a:nth-child(5) { transition-delay: 0.5s; }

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
        gap: 2rem;
        margin-top: 3rem;
      }

      .mobile-social-icons a {
        color: var(--blanc);
        font-size: 1.8rem;
        transition: var(--transition);
      }

      .mobile-social-icons a:hover {
        color: var(--dore);
        transform: scale(1.2);
        text-shadow: 0 0 15px rgba(194, 158, 95, 0.8);
      }

      section h2 {
        font-size: 2.4rem;
      }

      .services-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
      }

      .events-gallery {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .event-image {
        border-radius: 10px;
      }

      .video-section {
        padding: 5rem 1rem;
      }

      .video-section h2 {
        font-size: 2.5rem;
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
        border-radius: 15px;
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

      .event-image {
        border-radius: 8px;
      }

      .reservation-form input,
      .reservation-form select,
      .reservation-form button {
        flex: 1 1 100%;
      }
    }

    @media (min-width: 769px) {
      .mobile-social-icons {
        display: none !important;
      }
    }

    /* Animations d'entrée au chargement */
    .fade-in-sequence > * {
      opacity: 0;
      transform: translateY(30px);
      animation: fadeInUp 0.8s ease forwards;
    }

    .fade-in-sequence > *:nth-child(1) { animation-delay: 0.1s; }
    .fade-in-sequence > *:nth-child(2) { animation-delay: 0.2s; }
    .fade-in-sequence > *:nth-child(3) { animation-delay: 0.3s; }
    .fade-in-sequence > *:nth-child(4) { animation-delay: 0.4s; }
    .fade-in-sequence > *:nth-child(5) { animation-delay: 0.5s; }

    /* Effets de survol pour les éléments interactifs */
    .hover-glow {
      transition: all 0.3s ease;
    }

    .hover-glow:hover {
      filter: drop-shadow(0 0 20px rgba(194, 158, 95, 0.6));
    }
  </style>
</head>
<body>
  <!-- Particules en arrière-plan -->
  <div class="particles-bg" id="particles-bg"></div>
  
  <!-- Étoiles scintillantes -->
  <div class="stars" id="stars"></div>
  
  <!-- Conteneur pour les feux d'artifice -->
  <div class="fireworks-container" id="fireworks-container"></div>
  
  <!-- Curseur interactif -->
  <div class="interactive-cursor" id="cursor"></div>

  <nav id="navbar">
    <!-- Bouton Hamburger (mobile seulement) -->
    <button class="hamburger" id="hamburger">
      <i class="fas fa-bars"></i>
    </button>
    
    <!-- Liens de navigation -->
    <div class="nav-links" id="navLinks">
      <a href="#accueil" style="font-family: Hirarki-italic; font-size:22px">Accueil</a>
      <a href="#reservation" style="font-family: Hirarki-italic; font-size:22px">Reservation</a>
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
      <button class="localisation-btn hover-glow" id="localisationBtn">
        <i class="fas fa-map-marker-alt"></i> Localisation
      </button>
    </div>
  </nav>

  <header id="accueil">
    <div class="logo-container">
      <h1 class="animate__animated animate__fadeIn">Mona Lisa</h1>
    </div>
    
    <p class="sous-titre" style="padding-top:60px;">Où l'art de la table rencontre le raffinement</p>
    
    <button class="reservation-btn hover-glow" onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})">
      Réserver maintenant <i class="fas fa-arrow-right"></i>
    </button>
  </header>

  <!-- Réservation -->
  <section id="reservation" class="reveal">
    <div class="container">
      <h2 class="section-title">Réservez votre table</h2>
      <form class="reservation-form fade-in-sequence" method="POST" action="traitement/reservation.php">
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
        <button type="submit" class="hover-glow">Valider la réservation <i class="fas fa-check"></i></button>
      </form>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="reveal">
    <h2>Nos Services</h2>
    <div class="services-grid fade-in-sequence">
      <div class="service-card hover-glow">
        <h3>Plats raffinés</h3>
        <p>Découvrez notre sélection de plats gastronomiques inspirés de la cuisine française avec une touche contemporaine.</p>
        <a href="pdf/Menu Monalisa - Plat (2).pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
      <div class="service-card hover-glow">
        <h3>Cocktails Créatifs</h3>
        <p>Nos mixologues ont créé une carte de cocktails uniques, mêlant saveurs classiques et innovations audacieuses.</p>
        <a href="pdf/menu cocktails.pdf" target="_blank" class="pdf-button">
          Voir le menu PDF <i class="fas fa-file-pdf"></i>
        </a>
      </div>
      <div class="service-card hover-glow">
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
    <h2>Nos Événements</h2>
    
    <div class="events-gallery fade-in-sequence">
      <!-- Événement 1 - Rumba Live -->
      <div class="event-card hover-glow">
        <div class="event-image">
          <img src="images/visuel soirée rumba 3.png" alt="Soirée Rumba Live">
        </div>
      </div>
      
      <!-- Événement 2 - Soirée Festive -->
      <div class="event-card hover-glow">
        <div class="event-image">
          <img src="images/soirée1 (2).jpeg" alt="Soirée Festive">
        </div>
      </div>
      
      <!-- Événement 3 - Ladies Night -->
      <div class="event-card hover-glow">
        <div class="event-image">
          <img src="images/soirée1 (3).jpeg" alt="Ladies Night">
        </div>
      </div>
    </div>
  </section>

  <!-- Vidéo -->
  <section class="video-section reveal">
    <h2>Une Expérience Unique</h2>
    <video controls poster="images/DA-Monalisa-12-1.png" class="hover-glow">
      <source src="images/presen (2).mp4" type="video/mp4">
      Votre navigateur ne supporte pas la vidéo.
    </video>
  </section>

  <!-- Contact -->
  <section id="contact" class="reveal">
    <div class="container">
      <h2 class="section-title">Contactez-nous</h2>
      
      <div class="contact-section hover-glow">
        <form method="POST" action="traitement/contact.php" class="fade-in-sequence">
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
    <div class="footer-content fade-in-sequence">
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
    // Variables globales
    let fireworksActive = false;
    let particlesCount = 0;
    const maxParticles = 30;
    
    // Création des particules flottantes
    function createParticle() {
      if (particlesCount >= maxParticles) return;
      
      const particle = document.createElement('div');
      particle.className = 'particle';
      
      const size = Math.random() * 6 + 2;
      particle.style.width = size + 'px';
      particle.style.height = size + 'px';
      particle.style.left = Math.random() * 100 + '%';
      particle.style.animationDelay = Math.random() * 15 + 's';
      particle.style.animationDuration = (Math.random() * 10 + 15) + 's';
      
      document.getElementById('particles-bg').appendChild(particle);
      particlesCount++;
      
      setTimeout(() => {
        if (particle.parentNode) {
          particle.parentNode.removeChild(particle);
          particlesCount--;
        }
      }, 20000);
    }
    
    // Création des étoiles scintillantes
    function createStars() {
      const starsContainer = document.getElementById('stars');
      const numStars = 50;
      
      for (let i = 0; i < numStars; i++) {
        const star = document.createElement('div');
        star.className = 'star';
        
        const size = Math.random() * 3 + 1;
        star.style.width = size + 'px';
        star.style.height = size + 'px';
        star.style.left = Math.random() * 100 + '%';
        star.style.top = Math.random() * 100 + '%';
        star.style.animationDelay = Math.random() * 3 + 's';
        star.style.animationDuration = (Math.random() * 2 + 2) + 's';
        
        starsContainer.appendChild(star);
      }
    }
    
    // Feux d'artifice
    function createFirework(x, y) {
      const colors = ['#c29e5f', '#e8d9b5', '#ffffff', '#074028', '#f1e5da'];
      const fireworksContainer = document.getElementById('fireworks-container');
      
      for (let i = 0; i < 12; i++) {
        const firework = document.createElement('div');
        firework.className = 'firework';
        firework.style.background = colors[Math.floor(Math.random() * colors.length)];
        firework.style.left = x + 'px';
        firework.style.top = y + 'px';
        
        const angle = (i / 12) * 2 * Math.PI;
        const distance = Math.random() * 100 + 50;
        
        firework.style.transform = `translate(${Math.cos(angle) * distance}px, ${Math.sin(angle) * distance}px)`;
        
        fireworksContainer.appendChild(firework);
        
        setTimeout(() => {
          if (firework.parentNode) {
            firework.parentNode.removeChild(firework);
          }
        }, 2000);
      }
    }
    
    // Curseur interactif
    function initInteractiveCursor() {
      const cursor = document.getElementById('cursor');
      const hoverElements = document.querySelectorAll('.hover-glow, button, a, .service-card, .event-card');
      
      document.addEventListener('mousemove', (e) => {
        cursor.style.left = e.clientX + 'px';
        cursor.style.top = e.clientY + 'px';
      });
      
      hoverElements.forEach(element => {
        element.addEventListener('mouseenter', () => {
          cursor.classList.add('hover');
        });
        
        element.addEventListener('mouseleave', () => {
          cursor.classList.remove('hover');
        });
      });
    }
    
    // Gestion du menu hamburger avec animations fluides
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    hamburger.addEventListener('click', () => {
      navLinks.classList.toggle('active');
      
      // Animation de l'icône hamburger
      if (navLinks.classList.contains('active')) {
        hamburger.innerHTML = '<i class="fas fa-times"></i>';
        hamburger.style.transform = 'rotate(180deg)';
      } else {
        hamburger.innerHTML = '<i class="fas fa-bars"></i>';
        hamburger.style.transform = 'rotate(0deg)';
      }
      
      // Effet de feux d'artifice lors de l'ouverture du menu
      if (navLinks.classList.contains('active')) {
        setTimeout(() => {
          createFirework(window.innerWidth / 2, 200);
        }, 300);
      }
    });
    
    // Navigation fluide améliorée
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
    
    // Gestion des liens de navigation avec scroll fluide
    document.querySelectorAll('.nav-links a[href^="#"]').forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const targetId = link.getAttribute('href').substring(1);
        
        // Fermer le menu mobile si ouvert
        if (navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
          hamburger.innerHTML = '<i class="fas fa-bars"></i>';
          hamburger.style.transform = 'rotate(0deg)';
        }
        
        // Scroll fluide vers la section
        smoothScrollTo(targetId);
        
        // Effet visuel sur le lien cliqué
        link.style.transform = 'scale(0.95)';
        setTimeout(() => {
          link.style.transform = 'scale(1)';
        }, 150);
      });
    });
    
    // Surlignage de la section active dans la navigation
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
    
    // Fermer le menu mobile quand un lien est cliqué (fonction mise à jour)
    document.querySelectorAll('.nav-links a').forEach(link => {
      link.addEventListener('click', () => {
        if (navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
          hamburger.innerHTML = '<i class="fas fa-bars"></i>';
          hamburger.style.transform = 'rotate(0deg)';
        }
      });
    });
    
    // Effet de navbar au scroll avec highlighting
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
    
    // Animation au scroll améliorée
    function reveal() {
      const reveals = document.querySelectorAll('.reveal');
      
      for (let i = 0; i < reveals.length; i++) {
        const windowHeight = window.innerHeight;
        const elementTop = reveals[i].getBoundingClientRect().top;
        const elementVisible = 100;
        
        if (elementTop < windowHeight - elementVisible) {
          reveals[i].classList.add('active');
          
          // Feux d'artifice lors de la révélation des sections importantes
          if (reveals[i].id === 'evenements' || reveals[i].id === 'services') {
            setTimeout(() => {
              const rect = reveals[i].getBoundingClientRect();
              createFirework(rect.left + rect.width / 2, rect.top + 100);
            }, 500);
          }
        }
      }
    }
    
    window.addEventListener('scroll', reveal);
    reveal(); // Pour déclencher au chargement
    
    // Gestion du bouton de localisation avec effet
    const localisationBtn = document.getElementById('localisationBtn');
    localisationBtn.addEventListener('click', () => {
      // Feux d'artifice au clic
      const rect = localisationBtn.getBoundingClientRect();
      createFirework(rect.left + rect.width / 2, rect.top + rect.height / 2);
      
      setTimeout(() => {
        window.open('https://goo.gl/maps/WdRk9HLV1NJsVPr3A', '_blank');
      }, 300);
    });
    
    // Feux d'artifice lors de la soumission des formulaires
    document.querySelectorAll('form').forEach(form => {
      form.addEventListener('submit', (e) => {
        const rect = form.getBoundingClientRect();
        createFirework(rect.left + rect.width / 2, rect.top + rect.height / 2);
        
        // Série de feux d'artifice
        setTimeout(() => createFirework(Math.random() * window.innerWidth, Math.random() * 300 + 100), 200);
        setTimeout(() => createFirework(Math.random() * window.innerWidth, Math.random() * 300 + 100), 400);
        setTimeout(() => createFirework(Math.random() * window.innerWidth, Math.random() * 300 + 100), 600);
      });
    });
    
    // Feux d'artifice aléatoires toutes les 10 secondes
    setInterval(() => {
      if (Math.random() < 0.3) { // 30% de chance
        createFirework(
          Math.random() * window.innerWidth,
          Math.random() * window.innerHeight * 0.6
        );
      }
    }, 10000);
    
    // Initialisation
    document.addEventListener('DOMContentLoaded', () => {
      // Création des étoiles
      createStars();
      
      // Curseur interactif (seulement sur desktop)
      if (window.innerWidth > 768) {
        initInteractiveCursor();
      }
      
      // Création périodique de particules
      setInterval(createParticle, 1000);
      
      // Highlighting initial de la section active
      highlightActiveSection();
      
      // Effet d'accueil avec feux d'artifice
      setTimeout(() => {
        createFirework(window.innerWidth / 2, window.innerHeight / 3);
        setTimeout(() => {
          createFirework(window.innerWidth / 4, window.innerHeight / 2);
        }, 300);
        setTimeout(() => {
          createFirework(window.innerWidth * 3/4, window.innerHeight / 2);
        }, 600);
      }, 2000);
    });
    
    // Gestion du redimensionnement
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768) {
        if (!document.getElementById('cursor').style.display) {
          initInteractiveCursor();
        }
      }
    });

    // Effet de parallaxe sur le header
    window.addEventListener('scroll', () => {
      const scrolled = window.pageYOffset;
      const header = document.getElementById('accueil');
      if (header) {
        header.style.transform = `translateY(${scrolled * 0.5}px)`;
      }
    });

    // Animation des cards au survol
    document.querySelectorAll('.service-card, .event-card').forEach(card => {
      card.addEventListener('mouseenter', () => {
        card.style.transform = 'translateY(-15px) scale(1.05)';
      });
      
      card.addEventListener('mouseleave', () => {
        card.style.transform = 'translateY(0) scale(1)';
      });
    });
  </script>
</body>
</html>