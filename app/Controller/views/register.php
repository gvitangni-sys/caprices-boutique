<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription - Caprice Boutique</title>
  <link rel="stylesheet" href="../../publics/asset/css/register.css" />
</head>

<body>
  <header class="page-header">
    <h1 class="page-title">S'inscrire</h1>
    <nav class="breadcrumb-navigation">
      <a href="/" class="breadcrumb-link">Accueil</a>
      <span class="breadcrumb-separator">.</span>
      <span class="breadcrumb-current">Inscription</span>
    </nav>
  </header>

  <div class="page-container">
    <div class="form__blob">
      <img src="../../publics/asset/images/login/login-shape-1.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-3.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-2.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-4.png" alt="" class="blob__image">
    </div>
    <div class="register-wrapper">
      <h2 class="register-title">S'inscrire à Caprice Boutique</h2>
      <p class="register-subtitle">
        Vous avez déjà un compte ?
        <a href="login.php" class="login-link">Connectez-vous à votre compte</a>
      </p>

      <form class="register-form" method="POST" action="">
        <div class="form-group">
          <label for="username" class="form-label">Votre nom</label>
          <input type="text" id="username" name="username" class="form-input" placeholder="Entrez votre nom" required>
        </div>

        <div class="form-group">
          <label for="email" class="form-label">Votre e-mail</label>
          <input type="email" id="email" name="email" class="form-input" placeholder="Entrez votre adresse e-mail"
            required>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Votre mot de passe</label>
          <input type="password" id="password" name="password" class="form-input" placeholder="Min. 6 caractères"
            required>
        </div>

        <div class="form-terms">
          <input type="checkbox" id="terms" name="terms" class="form-checkbox" required>
          <label for="terms" class="checkbox-label">
            J'accepte les
            <a href="terms.php" class="terms-link">conditions d'utilisation</a>
            et la
            <a href="privacy.php" class="terms-link">politique de confidentialité</a>
          </label>
        </div>

        <button type="submit" class="btn-submit">S'inscrire</button>
      </form>
    </div>
  </div>
</body>

</html>