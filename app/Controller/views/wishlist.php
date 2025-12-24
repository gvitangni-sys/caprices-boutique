<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste de souhaits - Caprice Boutique</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" />
  <link rel="stylesheet" href="../../publics/asset/css/wishlist.css" />
</head>

<body>
  <div class="page-container">
    <header class="page-header">
      <h1 class="page-title">Liste de souhaits</h1>
      <nav class="breadcrumb-navigation">
        <a href="/" class="breadcrumb-link">Accueil</a>
        <span class="breadcrumb-separator">.</span>
        <span class="breadcrumb-current">Liste de souhaits</span>
      </nav>
    </header>

    <section class="page-content">
      <div class="wishlist-wrapper">
        <table class="wishlist-table">
          <thead>
            <tr>
              <th>Retirer</th>
              <th>Image</th>
              <th>Article</th>
              <th>Prix unitaire</th>
              <th>Quantité</th>
              <th>Total</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <a href="#" class="remove-btn" aria-label="Retirer">
                  <i class='bx bx-x-circle'></i>
                </a>
              </td>
              <td>
                <img src="../../publics/asset/images/Plate2.png" alt="Chaussure plate" class="product-image">
              </td>
              <td class="product-name">Chaussures plates élégantes</td>
              <td class="product-price">13.000 FCFA</td>
              <td>
                <input type="number" value="1" min="1" class="quantity-input">
              </td>
              <td class="product-total">13.000 FCFA</td>
              <td>
                <button class="add-to-cart-btn">
                  <i class='bx bx-cart-add'></i> Ajouter
                </button>
              </td>
            </tr>
            <tr>
              <td>
                <a href="#" class="remove-btn" aria-label="Retirer">
                  <i class='bx bx-x-circle'></i>
                </a>
              </td>
              <td>
                <img src="../../publics/asset/images/Escarpin1.png" alt="Escarpins" class="product-image">
              </td>
              <td class="product-name">Escarpins rouges classiques</td>
              <td class="product-price">10.500 FCFA</td>
              <td>
                <input type="number" value="2" min="1" class="quantity-input">
              </td>
              <td class="product-total">21.000 FCFA</td>
              <td>
                <button class="add-to-cart-btn">
                  <i class='bx bx-cart-add'></i> Ajouter
                </button>
              </td>
            </tr>
            <tr>
              <td>
                <a href="#" class="remove-btn" aria-label="Retirer">
                  <i class='bx bx-x-circle'></i>
                </a>
              </td>
              <td>
                <img src="../../publics/asset/images/Sac_Main1.png" alt="Sac à main" class="product-image">
              </td>
              <td class="product-name">Sac à main rouge élégant</td>
              <td class="product-price">15.000 FCFA</td>
              <td>
                <input type="number" value="1" min="1" class="quantity-input">
              </td>
              <td class="product-total">15.000 FCFA</td>
              <td>
                <button class="add-to-cart-btn">
                  <i class='bx bx-cart-add'></i> Ajouter
                </button>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Actions globales -->
        <div class="wishlist-actions">
          <button class="btn-clear-wishlist">Vider la liste</button>
          <div class="wishlist-summary">
            <p class="total-items">Total : <strong>3 articles</strong></p>
            <button class="btn-add-all-to-cart">Tout ajouter au panier</button>
          </div>
        </div>
      </div>
    </section>
  </div>
</body>

</html>