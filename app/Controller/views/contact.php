<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact - Caprice Boutique</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" />
  <link rel="stylesheet" href="../../publics/asset/css/contact.css" />
</head>

<body>
  <div class="page-container">
    <header class="page-header">
      <h1 class="page-title">Restez en contact avec nous</h1>
      <nav class="breadcrumb-navigation">
        <a href="/" class="breadcrumb-link">Accueil</a>
        <span class="breadcrumb-separator">.</span>
        <span class="breadcrumb-current">Contact</span>
      </nav>
    </header>

    <div class="contact-wrapper">
      <!-- CARTE BLANCHE UNIQUE contenant formulaire + infos -->
      <div class="contact-form-container">

        <!-- FORMULAIRE À GAUCHE -->
        <form class="contact-form" method="POST" action="">
          <h2 class="form-title">Envoyer un message</h2>

          <div class="form-group">
            <label for="name" class="form-label">Votre nom</label>
            <input type="text" id="name" name="name" class="form-input" placeholder="Entrez votre nom" required>
          </div>

          <div class="form-group">
            <label for="email" class="form-label">Votre e-mail</label>
            <input type="email" id="email" name="email" class="form-input" placeholder="Votre adresse e-mail" required>
          </div>

          <div class="form-group">
            <label for="subject" class="form-label">Objet</label>
            <input type="text" id="subject" name="subject" class="form-input" placeholder="Écrivez votre objet"
              required>
          </div>

          <div class="form-group">
            <label for="message" class="form-label">Votre message</label>
            <textarea id="message" name="message" rows="12" class="form-textarea" placeholder="Écrivez votre message"
              required></textarea>
          </div>

          <div class="form-save-info">
            <input type="checkbox" id="save-info" name="save-info" class="form-checkbox">
            <label for="save-info" class="checkbox-label">
              Enregistrer mon nom et mon e-mail pour la prochaine fois
            </label>
          </div>

          <button type="submit" class="btn-submit">Envoyer le message</button>
        </form>

        <!-- INFORMATIONS DE CONTACT À DROITE -->
        <div class="contact-info-container">
          <div class="contact-info-card">
            <div class="info-img">
              <img src="../../publics/asset/images/contact/contact-icon-1.png" alt="Téléphone">
            </div>
            <h3 class="info-title">Téléphone</h3>
            <p class="info-text">+225 07 XX XX XX XX</p>
          </div>

          <div class="contact-info-card">
            <div class="info-img">
              <img src="../../publics/asset/images/contact/contact-icon-2.png" alt="Adresse">
            </div>
            <h3 class="info-title">Adresse</h3>
            <p class="info-text">
              Université de Daloa<br>
              Daloa, Côte d'Ivoire
            </p>
          </div>

          <div class="contact-info-card">
            <div class="info-img">
              <img src="../../publics/asset/images/contact/contact-icon-3.png" alt="Email">
            </div>
            <h3 class="info-title">E-mail</h3>
            <p class="info-text">contact@caprice-boutique.com</p>
          </div>

          <div class="contact-info-card">
            <div class="info-img">
              <i class="bx bx-share-alt" style="font-size: 40px; color: #3498db;"></i>
            </div>
            <h3 class="info-title">Suivez-nous</h3>
            <div class="social-links">
              <a href="https://facebook.com" class="social-link" aria-label="Facebook" target="_blank" rel="noopener">
                <i class="bx bxl-facebook"></i>
              </a>
              <a href="https://twitter.com" class="social-link" aria-label="Twitter" target="_blank" rel="noopener">
                <i class="bx bxl-twitter"></i>
              </a>
              <a href="https://instagram.com" class="social-link" aria-label="Instagram" target="_blank" rel="noopener">
                <i class="bx bxl-instagram"></i>
              </a>
              <a href="https://linkedin.com" class="social-link" aria-label="LinkedIn" target="_blank" rel="noopener">
                <i class="bx bxl-linkedin"></i>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</body>

</html>