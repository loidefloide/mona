<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mona Lisa - Restaurant & Bar</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Open+Sans&display=swap" rel="stylesheet">
  <style>
    :root {
      --vert: #074028;
      --dore: #c29e5f;
      --ivoire: #f1e5da;
      --blanc: #ffffff;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Open Sans', sans-serif;
      background-color: var(--ivoire);
      color: var(--vert);
      scroll-behavior: smooth;
    }

    header {
      position: relative;
      height: 100vh;
      background: url('https://images.unsplash.com/photo-1541544741938-0af808871cc0?auto=format&fit=crop&w=1950&q=80') no-repeat center center/cover;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    header .logo {
      background-color: rgba(255,255,255,0.7);
      padding: 1rem 2rem;
      border-radius: 12px;
      font-family: 'Playfair Display', serif;
      font-size: 2.5rem;
      color: var(--vert);
    }

    header .reservation-btn {
      margin-top: 1.5rem;
      padding: 0.8rem 1.5rem;
      background-color: var(--dore);
      color: var(--blanc);
      border: none;
      border-radius: 50px;
      font-size: 1rem;
      cursor: pointer;
      transition: background 0.3s;
    }

    header .reservation-btn:hover {
      background-color: var(--vert);
    }

    nav {
      background-color: var(--vert);
      color: var(--blanc);
      padding: 1rem;
      display: flex;
      justify-content: center;
      gap: 2rem;
      position: sticky;
      top: 0;
      z-index: 999;
    }

    nav a {
      color: var(--blanc);
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
    }

    nav a:hover {
      color: var(--dore);
    }

    section {
      padding: 4rem 2rem;
      max-width: 1200px;
      margin: auto;
    }

    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      margin-top: 2rem;
    }

    .service-card {
      background-color: var(--blanc);
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 1.5rem;
      transition: transform 0.3s;
    }

    .service-card:hover {
      transform: translateY(-5px);
    }

    .service-card h3 {
      color: var(--dore);
      margin-bottom: 1rem;
      font-family: 'Playfair Display', serif;
    }

    .video-section video {
      width: 100%;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    footer {
      background-color: var(--vert);
      color: var(--blanc);
      padding: 2rem;
      text-align: center;
    }

    @media (max-width: 768px) {
      nav {
        flex-direction: column;
        gap: 1rem;
      }

      header .logo {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <nav>
    <a href="#accueil">Accueil</a>
    <a href="#reservation">Réservation</a>
    <a href="#services">Services</a>
    <a href="#contact">Contact</a>
  </nav>

  <header id="accueil">
    <div class="logo">Mona Lisa</div>
    <button class="reservation-btn" onclick="document.getElementById('reservation').scrollIntoView({behavior: 'smooth'})">
      Réserver maintenant
    </button>
  </header>

  <section id="reservation">
    <h2>Réservez votre table</h2>
    <!-- Formulaire à intégrer ici -->
  </section>

  <section id="services">
    <h2>Nos Services</h2>
    <div class="services-grid">
      <div class="service-card">
        <h3>Plats raffinés</h3>
        <p>Découvrez une sélection gourmande : entrées savoureuses, plats chauds de la mer ou de la terre, accompagnements délicats et desserts maison.</p>
      </div>
      <div class="service-card">
        <h3>Cocktails Créatifs</h3>
        <p>Une carte variée de cocktails classiques et signatures préparés par nos mixologues, pour sublimer vos soirées festives.</p>
      </div>
      <div class="service-card">
        <h3>Vins & Spiritueux</h3>
        <p>Une cave élégante proposant des vins soigneusement choisis, champagnes raffinés et spiritueux de qualité pour les amateurs éclairés.</p>
      </div>
    </div>
  </section>

  <section class="video-section">
    <h2>Découvrez l'ambiance Mona Lisa</h2>
    <video controls muted>
      <source src="video.mp4" type="video/mp4">
      Votre navigateur ne supporte pas la lecture vidéo.
    </video>
  </section>

  <footer>
    <p>&copy; 2025 Mona Lisa. Tous droits réservés.</p>
  </footer>

  <script>
    // JavaScript de navigation fluide (déjà activé via CSS)
  </script>
</body>
</html>