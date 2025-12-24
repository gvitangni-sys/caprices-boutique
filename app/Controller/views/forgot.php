<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mot de passe oublié - Caprice Boutique</title>
  <link rel="stylesheet" href="../../publics/asset/css/forgot.css" />
</head>

<body>
  <header class="page-header">
    <h1 class="page-title">Mot de passe oublié</h1>
    <nav class="breadcrumb-navigation">
      <a href="/" class="breadcrumb-link">Accueil</a>
      <span class="breadcrumb-separator">.</span>
      <span class="breadcrumb-current">Réinitialisation</span>
    </nav>
  </header>

  <div class="page-container">
    <div class="form__blob">
      <img src="../../publics/asset/images/login/login-shape-1.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-3.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-2.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-4.png" alt="" class="blob__image">
    </div>
    <div class="reset-password-wrapper">
      <h2 class="reset-title">Réinitialiser votre mot de passe</h2>
      <p class="reset-subtitle">
        Entrez votre adresse e-mail pour demander la réinitialisation de votre mot de passe
      </p>

      <form class="reset-password-form" method="POST" action="">
        <div class="form-group">
          <label for="email" class="form-label">Votre e-mail</label>
          <input type="email" id="email" name="email" class="form-input" placeholder="exemple@caprice.com" required>
        </div>

        <button type="submit" class="btn-submit">Envoyer</button>

        <div class="form-footer">
          <p class="back-to-login">
            Je me souviens de mon mot de passe
            <a href="login.php" class="login-link">Se connecter</a>
          </p>
        </div>
      </form>
    </div>
  </div>
</body>

</html>