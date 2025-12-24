<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shop - Boutique en ligne</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@latest/css/boxicons.min.css" />
  <!-- CSS -->
  <link rel="stylesheet" href="../../publics/asset/css/shop.css" />
</head>


<body>
  <div class="page__container">
    <!-- En-tête de page -->
    <header class="page-header">
      <h1 class="page-title">Shop</h1>
      <nav class="breadcrumb-navigation">
        <a href="/" class="breadcrumb-link">Accueil</a>
        <span class="breadcrumb-separator">.</span>
        <span class="breadcrumb-current">Shop</span>
      </nav>
    </header>

    <section class="page__content">
      <div class="filter__sec">
        <h3>Price Filter</h3>
        <input type="range" class="price-slider price-slider-min" min="0" max="70000" value="0" step="1000" />
        <div class="price-range-values">
          <span class="price-min">0fc</span>
          <span class="price-separator">-</span>
          <span class="price-max">70.000fc</span>
          <button class="filter-button">Filtrer</button>
        </div>
      </div>

      <div class="results-info">
        <div class="view-toggles">
          <button class="view-toggle-btn active" data-view="grid">
            <i class="bx bx-grid-alt"></i>
          </button>
          <button class="view-toggle-btn" data-view="list">
            <i class="bx bx-menu"></i>
          </button>
        </div>
        <p class="results-count">Affichage de 1 à 9 sur 9 résultats</p>
        <div class="navfilter">
          <button class="filter-button">Filtrer</button>
        </div>
      </div>
    </section>

    <div class="shop-content-wrapper">
      <aside class="sidebar-filters grid-left">
        <!-- Filtre par statut -->
        <section class="filter-section filter-status">
          <h3 class="filter-title">Statut</h3>
          <div class="filter-options">
            <label class="filter-option">
              <input type="checkbox" class="filter-checkbox" name="status" value="sale" />
              <span class="filter-label-text">En solde</span>
            </label>
            <label class="filter-option">
              <input type="checkbox" class="filter-checkbox" name="status" value="stock" />
              <span class="filter-label-text">En stock</span>
            </label>
          </div>
        </section>

        <!-- Filtre par catégories -->
        <section class="filter-section filter-categories">
          <h3 class="filter-title">Catégories</h3>
          <ul class="category-list">
            <li class="category-item">
              <a href="#" class="category-link">Chaussures</a>
            </li>
            <li class="category-item">
              <a href="#" class="category-link">Sacs à main</a>
            </li>
            <li class="category-item">
              <a href="#" class="category-link">Accessoires</a>
            </li>
          </ul>
        </section>
        <!-- Produits les mieux notés -->
        <section class="filter-section top-rated-products">
          <h3 class="filter-title">Produits les mieux notés</h3>
          <div class="top-rated-item">
            <img src="asset/images/Escarpin1.png" alt="Escarpins Rouge Élégants" class="top-rated-image" />
            <div class="top-rated-info">
              <div class="rating-stars">
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star"></i>
                <i class="bx bxs-star-half"></i>
                <span class="rating-count">(13 avis)</span>
              </div>
              <h4 class="top-rated-name">
                Escarpins Rouge
              </h4>
              <p class="top-rated-price"><span>8.000</span> FCFA</p>
            </div>
          </div>
        </section>
        <!-- Marques populaires -->
        <section class="filter-section popular-brands">
          <h3 class="filter-title">Marques populaires</h3>
          <div class="brands-list">
            <a href="#" class="brand-link">Nike</a>
            <a href="#" class="brand-link">Adidas</a>
            <a href="#" class="brand-link">Puma</a>
            <a href="#" class="brand-link">Gucci</a>
          </div>
        </section>
      </aside>

      <!-- Grille de produits (grid-right - 70%) -->
      <main class="products-main-content grid-right">
        <!-- Products Grid -->
        <div class="products-grid">
          <!-- Product Item 1 -->
          <article class="product-card" data-category="discount">
            <div class="product-card__image-wrapper">
              <img src="asset/images/pop_img/ballerine1.jpg" alt="Ballerines rouges" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Chaussures</span>
              <h3 class="product-card__title">Ballerines Rouges Élégantes</h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                </div>
                <span class="rating-count">(12 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">9.500</span> FCFA
              </p>
            </div>
          </article>

          <!-- Product Item 2 -->
          <article class="product-card" data-category="featured">
            <div class="product-card__image-wrapper">
              <img src="asset/images/pop_img/ballerine2.jpg" alt="Ballerines noires" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Chaussures</span>
              <h3 class="product-card__title">
                Ballerines Noires Classiques
              </h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star-half"></i>
                </div>
                <span class="rating-count">(8 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">11.000</span> FCFA
              </p>
            </div>
          </article>

          <!-- Product Item 3 -->
          <article class="product-card" data-category="selling">
            <div class="product-card__image-wrapper">
              <img src="asset/images/pop_img/ballerine3.jpg" alt="Ballerines blanches" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Chaussures</span>
              <h3 class="product-card__title">
                Ballerines Blanches Confortables
              </h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                </div>
                <span class="rating-count">(20 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">12.500</span> FCFA
              </p>
            </div>
          </article>

          <!-- Product Item 4 -->
          <article class="product-card" data-category="discount">
            <div class="product-card__image-wrapper">
              <img src="asset/images/banner/bannerS1.png" alt="Sac bandoulière" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Sacs</span>
              <h3 class="product-card__title">Sac Bandoulière Moderne</h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bx-star"></i>
                </div>
                <span class="rating-count">(15 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">18.500</span> FCFA
              </p>
            </div>
          </article>

          <!-- Product Item 5 -->
          <article class="product-card" data-category="featured">
            <div class="product-card__image-wrapper">
              <img src="asset/images/banner/bannerS2.png" alt="Escarpins élégants" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Chaussures</span>
              <h3 class="product-card__title">
                Escarpins Talon Haut Premium
              </h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                </div>
                <span class="rating-count">(25 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">21.000</span> FCFA
              </p>
            </div>
          </article>

          <!-- Product Item 6 -->
          <article class="product-card" data-category="selling">
            <div class="product-card__image-wrapper">
              <img src="asset/images/Sac_Main1.png" alt="Sac à main rouge" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Sacs</span>
              <h3 class="product-card__title">Sac à Main Rouge Élégant</h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star-half"></i>
                </div>
                <span class="rating-count">(18 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">15.000</span> FCFA
              </p>
            </div>
          </article>

          <!-- Product Item 7 -->
          <article class="product-card" data-category="discount">
            <div class="product-card__image-wrapper">
              <img src="asset/images/Escarpin1.png" alt="Escarpins rouges" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Chaussures</span>
              <h3 class="product-card__title">Escarpins Rouges Classiques</h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bx-star"></i>
                </div>
                <span class="rating-count">(10 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">10.500</span> FCFA
              </p>
            </div>
          </article>
          <!-- Product Item 8 -->
          <article class="product-card" data-category="discount">
            <div class="product-card__image-wrapper">
              <img src="asset/images/Escarpin1.png" alt="Escarpins rouges" class="product-card__image" />
              <div class="product-card__overlay">
                <button class="quick-view-btn">
                  <i class="bx bx-show"></i>
                </button>
                <button class="add-to-cart-btn">
                  <i class="bx bx-cart-add"></i>
                </button>
                <button class="add-to-wishlist-btn">
                  <i class="bx bx-heart"></i>
                </button>
              </div>
            </div>
            <div class="product-card__content">
              <span class="product-card__category">Chaussures</span>
              <h3 class="product-card__title">Escarpins Rouges Classiques</h3>
              <div class="product-card__rating">
                <div class="rating-stars">
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bxs-star"></i>
                  <i class="bx bx-star"></i>
                </div>
                <span class="rating-count">(10 avis)</span>
              </div>
              <p class="product-card__price">
                <span class="price-amount">10.500</span> FCFA
              </p>
            </div>
          </article>
        </div>
      </main>
    </div>
  </div>
</body>

</html>