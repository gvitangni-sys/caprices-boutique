<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - Caprice Boutique</title>
  <link rel="stylesheet" href="../../publics/asset/css/login.css" />
</head>

<body>
  <header class="page-header">
    <h1 class="page-title">Mon compte</h1>
    <nav class="breadcrumb-navigation">
      <a href="/" class="breadcrumb-link">Accueil</a>
      <span class="breadcrumb-separator">.</span>
      <span class="breadcrumb-current">Mon compte</span>
    </nav>
  </header>

  <div class="page-container">
    <div class="form__blob">
      <img src="../../publics/asset/images/login/login-shape-1.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-3.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-2.png" alt="" class="blob__image">
      <img src="../../publics/asset/images/login/login-shape-4.png" alt="" class="blob__image">
    </div>
    <div class="login-wrapper">
      <h2 class="login-title">Se connecter à Caprice Boutique</h2>
      <p class="login-subtitle">
        Vous n'avez pas de compte ?
        <a href="register.php" class="register-link">Créer gratuitement votre compte</a>
      </p>

      <form class="login-form" method="POST" action="">
        <div class="form-group">
          <label for="username" class="form-label">Votre nom</label>
          <input type="text" id="username" name="username" class="form-input" placeholder="Entrez votre nom" required>
        </div>

        <div class="form-group">
          <label for="password" class="form-label">Votre mot de passe</label>
          <input type="password" id="password" name="password" class="form-input" placeholder="Min. 6 caractères"
            required>
        </div>

        <div class="form-options">
          <div class="remember-me">
            <input type="checkbox" id="remember" name="remember" class="form-checkbox">
            <label for="remember" class="checkbox-label">Se souvenir de moi</label>
          </div>
          <a href="forgot.php" class="forgot-password-link">Mot de passe oublié ?</a>
        </div>

        <button type="submit" class="btn-submit">Se connecter</button>
      </form>
    </div>
  </div>
</body>

</html>