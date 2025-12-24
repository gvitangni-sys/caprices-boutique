<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - Caprice Boutique</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" />
  <!-- style -->
  <link rel="stylesheet" href="../../publics/asset/css/panel.css" />
</head>
</head>

<body>
  <div class="profile-container">
    <aside class="profile-sidebar">
      <nav class="profile-navigation">
        <a href="profile.php" class="nav-link active">Profil</a>
        <a href="information.php" class="nav-link">Informations</a>
        <a href="address.php" class="nav-link">Adresse</a>
        <a href="orders.php" class="nav-link">Mes commandes</a>
        <a href="notifications.php" class="nav-link">Notifications</a>
        <a href="change-password.php" class="nav-link">Changer le mot de passe</a>
      </nav>
    </aside>

    <main class="profile-main-content">
      <div class="user-profile">
        <!-- En-tête utilisateur -->
        <div class="user-header">
          <div class="user-avatar">
            <img src="../../publics/asset/images/users/user-10.jpg" alt="Photo de profil" class="avatar-image">
            <input type="file" id="avatar-upload" name="avatar" class="avatar-input" accept="image/*">
            <label for="avatar-upload" class="avatar-upload-btn">
              <i class="bx bx-camera"></i>
            </label>
            <div class="user-info">
              <h2 class="user-welcome">Bienvenue M. Admin !</h2>
              <span class="user-notifications">
                Vous avez <span class="notification-count">08</span> notifications
              </span>
            </div>
          </div>


          <a href="logout.php" class="btn-logout">
            <i class="bx bx-log-out"></i>
            Déconnexion
          </a>
        </div>

        <!-- Cartes statistiques -->
        <div class="user-stats">
          <div class="stat-card">
            <i class="bx bx-download stat-icon"></i>
            <h3 class="stat-title">Téléchargements</h3>
            <p class="stat-count">0</p>
          </div>

          <div class="stat-card">
            <i class="bx bx-shopping-bag stat-icon"></i>
            <h3 class="stat-title">Commandes</h3>
            <p class="stat-count">0</p>
          </div>

          <div class="stat-card">
            <i class="bx bx-heart stat-icon"></i>
            <h3 class="stat-title">Liste de souhaits</h3>
            <p class="stat-count">0</p>
          </div>

          <div class="stat-card">
            <i class="bx bx-gift stat-icon"></i>
            <h3 class="stat-title">Coffrets cadeaux</h3>
            <p class="stat-count">0</p>
          </div>
        </div>
      </div>
    </main>
  </div>
</body>

</html>