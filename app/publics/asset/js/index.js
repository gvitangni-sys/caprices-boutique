// ===== MENU TOGGLE FUNCTION =====
const ShowMenu = (toggleId, navId) => {
  const toggle = document.getElementById(toggleId);
  const nav = document.getElementById(navId);

  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      nav.classList.toggle("show");
    });
  }
};

// ===== INITIALIZE MENUS =====
// Sidebar Menu
ShowMenu("header-toggle", "sidebar-menu");
ShowMenu("bars-close", "sidebar-menu");

// Cart Sidebar
ShowMenu("cart-toggle", "cart-sidebar");
ShowMenu("cart-close", "cart-sidebar");

// ===== CLOSE MENU WHEN CLICKING ON LINK =====
const navLinks = document.querySelectorAll(".nav__link");

navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    const sidebarMenu = document.getElementById("sidebar-menu");
    if (sidebarMenu && sidebarMenu.classList.contains("show")) {
      sidebarMenu.classList.remove("show");
    }
  });
});

// ===== REMOVE CART ITEM =====
const removeCartItem = () => {
  const removeButtons = document.querySelectorAll(".item__remove");

  removeButtons.forEach((button) => {
    button.addEventListener("click", function () {
      const cartItem = this.closest(".cart__item");
      if (cartItem) {
        cartItem.style.animation = "slideOut 0.3s ease";
        setTimeout(() => {
          cartItem.remove();
          updateCartTotal();
        }, 300);
      }
    });
  });
};

// Initialize remove buttons
removeCartItem();

// ===== UPDATE CART TOTAL =====
const updateCartTotal = () => {
  const cartItems = document.querySelectorAll(".cart__item");
  let total = 0;

  cartItems.forEach((item) => {
    const priceText = item.querySelector(".item__price").textContent;
    const price = parseInt(priceText.replace(/[^0-9]/g, ""));
    total += price;
  });

  const totalPriceElement = document.querySelector(".total__price");
  if (totalPriceElement) {
    totalPriceElement.textContent = `${total.toLocaleString()} FCFA`;
  }
};

// ===== CLOSE SIDEBARS WHEN CLICKING OUTSIDE =====
document.addEventListener("click", (e) => {
  const sidebar = document.getElementById("sidebar-menu");
  const cartSidebar = document.getElementById("cart-sidebar");
  const headerToggle = document.getElementById("header-toggle");
  const cartToggle = document.getElementById("cart-toggle");

  // Close menu sidebar
  if (
    sidebar &&
    sidebar.classList.contains("show") &&
    !sidebar.contains(e.target) &&
    !headerToggle.contains(e.target)
  ) {
    sidebar.classList.remove("show");
  }

  // Close cart sidebar
  if (
    cartSidebar &&
    cartSidebar.classList.contains("show") &&
    !cartSidebar.contains(e.target) &&
    !cartToggle.contains(e.target)
  ) {
    cartSidebar.classList.remove("show");
  }
});

// ===== SWIPER: HOME SLIDER =====
const homeSwiper = new Swiper(".home__swiper", {
  spaceBetween: 0,
  centeredSlides: true,
  loop: true,
  autoplay: {
    delay: 4000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  effect: "fade",
  fadeEffect: {
    crossFade: true,
  },
  speed: 1000,
});
// ===== SCROLL HEADER EFFECT =====
const scrollHeader = () => {
  const header = document.querySelector(".header");
  if (window.scrollY >= 50) {
    header.style.boxShadow = "0 4px 12px hsla(228, 95%, 4%, 0.15)";
  } else {
    header.style.boxShadow = "0 2px 4px hsla(228, 95%, 4%, 0.1)";
  }
};

window.addEventListener("scroll", scrollHeader);

// ===== SMOOTH SCROLL FOR ANCHOR LINKS =====
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    const href = this.getAttribute("href");
    if (href !== "#" && href !== "") {
      e.preventDefault();
      const target = document.querySelector(href);
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        });
      }
    }
  });
});

// ===== ADD TO CART ANIMATION (Example) =====
const addToCartButtons = document.querySelectorAll(".add-to-cart");

addToCartButtons.forEach((button) => {
  button.addEventListener("click", function (e) {
    e.preventDefault();

    // Add animation class
    this.classList.add("added");

    // Remove animation class after animation ends
    setTimeout(() => {
      this.classList.remove("added");
    }, 1000);

    // Show notification (optional)
    showNotification("Produit ajouté au panier !");
  });
});

// ===== NOTIFICATION FUNCTION =====
const showNotification = (message) => {
  // Check if notification already exists
  let notification = document.querySelector(".notification");

  if (!notification) {
    notification = document.createElement("div");
    notification.className = "notification";
    document.body.appendChild(notification);
  }

  notification.textContent = message;
  notification.classList.add("show");

  setTimeout(() => {
    notification.classList.remove("show");
  }, 3000);
};

// ===== LAZY LOADING IMAGES =====
if ("IntersectionObserver" in window) {
  const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const img = entry.target;
        img.src = img.dataset.src;
        img.classList.add("loaded");
        observer.unobserve(img);
      }
    });
  });

  const images = document.querySelectorAll("img[data-src]");
  images.forEach((img) => imageObserver.observe(img));
}

// ===== PREVENT BODY SCROLL WHEN SIDEBAR IS OPEN =====
const toggleBodyScroll = (shouldLock) => {
  if (shouldLock) {
    document.body.style.overflow = "hidden";
  } else {
    document.body.style.overflow = "";
  }
};

// Monitor sidebar states
const observeSidebars = () => {
  const sidebar = document.getElementById("sidebar-menu");
  const cartSidebar = document.getElementById("cart-sidebar");

  const observer = new MutationObserver(() => {
    const anySidebarOpen =
      (sidebar && sidebar.classList.contains("show")) ||
      (cartSidebar && cartSidebar.classList.contains("show"));

    toggleBodyScroll(anySidebarOpen);
  });

  if (sidebar) {
    observer.observe(sidebar, { attributes: true, attributeFilter: ["class"] });
  }

  if (cartSidebar) {
    observer.observe(cartSidebar, {
      attributes: true,
      attributeFilter: ["class"],
    });
  }
};

// ===== PRODUCT FILTER SYSTEM =====
const productFilter = () => {
  const filterButtons = document.querySelectorAll(".product__link");
  const productCards = document.querySelectorAll(".card");

  if (filterButtons.length === 0 || productCards.length === 0) return;

  filterButtons.forEach((button) => {
    button.addEventListener("click", (e) => {
      e.preventDefault();

      // Retirer la classe active de tous les boutons
      filterButtons.forEach((btn) => btn.classList.remove("active"));

      // Ajouter la classe active au bouton cliqué
      button.classList.add("active");

      // Récupérer la catégorie filtrée
      const filterValue = button.getAttribute("data-filter");

      // Filtrer les cartes
      productCards.forEach((card) => {
        const cardCategory = card.getAttribute("data-category");

        if (filterValue === "all" || cardCategory === filterValue) {
          // Afficher la carte
          card.classList.remove("hide");
          card.style.animation = "fadeIn 1s ease-out";
        } else {
          // Cacher la carte
          card.style.animation = "fadeOut 0.3s ease";
          setTimeout(() => {
            card.classList.add("hide");
          }, 300);
        }
      });
    });
  });
};

// Initialiser le filtre de produits
productFilter();

var MainImg = document.getElementById("MainImg");
var smallImg = document.getElementsByClassName("small-img");

for (var i = 0; i < smallImg.length; i++) {
  smallImg[i].onclick = function () {
    // Récupérer l'image à l'intérieur de la div
    MainImg.querySelector("img").src = this.src;
  };
}

// ===== PRODUCT POPUP FUNCTIONALITY =====
const productPopup = () => {
  const popup = document.getElementById("product-popup");
  const popupClose = document.getElementById("popup-close");
  const popupOverlay = document.querySelector(".product-popup__overlay");
  const quickViewButtons = document.querySelectorAll(".bx-show");

  if (!popup) return;

  const openPopup = (productData) => {
    const mainImage = document.getElementById("popup-main-image");
    if (mainImage && productData.image) {
      mainImage.src = productData.image;
    }

    const thumbnails = popup.querySelectorAll(".thumbnail");
    if (productData.gallery && productData.gallery.length > 0) {
      thumbnails.forEach((thumb, index) => {
        if (productData.gallery[index]) {
          thumb.src = productData.gallery[index];
          thumb.style.display = "block";
          thumb.classList.remove("active");
          if (index === 0) {
            thumb.classList.add("active");
          }
        } else {
          thumb.style.display = "none";
        }
      });
    }

    const category = document.getElementById("popup-category");
    if (category && productData.brand) {
      category.textContent = productData.brand;
    }

    const title = document.getElementById("popup-title");
    if (title && productData.title) {
      title.textContent = productData.title;
    }

    const description = document.getElementById("popup-description");
    if (description && productData.description) {
      description.textContent = productData.description;
    }

    const oldPrice = document.getElementById("popup-old-price");
    if (oldPrice && productData.oldPrice) {
      oldPrice.textContent = productData.oldPrice;
    }

    const newPrice = document.getElementById("popup-new-price");
    if (newPrice && productData.newPrice) {
      const priceMatch = productData.newPrice.match(/[\d.]+/);
      if (priceMatch) {
        newPrice.innerHTML = `<span>${priceMatch[0]}</span> FCFA`;
      } else {
        newPrice.textContent = productData.newPrice;
      }
    }

    const starsContainer = document.getElementById("popup-stars");
    if (starsContainer && productData.stars) {
      starsContainer.innerHTML = productData.stars;
    }

    popup.classList.add("show");
    document.body.style.overflow = "hidden";
  };

  const closePopup = () => {
    popup.classList.remove("show");
    document.body.style.overflow = "";

    const quantityInput = popup.querySelector(".quantity-input");
    if (quantityInput) {
      quantityInput.value = 1;
    }
  };

  quickViewButtons.forEach((button) => {
    button.closest(".icon__link").addEventListener("click", (e) => {
      e.preventDefault();

      const card = button.closest(".card");
      if (!card) return;

      let galleryImages = [];
      try {
        galleryImages = JSON.parse(card.dataset.gallery || "[]");
      } catch (e) {
        console.error("Erreur de parsing gallery:", e);
        galleryImages = [card.querySelector(".card__image")?.src || ""];
      }

      if (galleryImages.length === 0) {
        galleryImages = [card.querySelector(".card__image")?.src || ""];
      }

      const productData = {
        image:
          galleryImages[0] || card.querySelector(".card__image")?.src || "",
        gallery: galleryImages,
        title:
          card.querySelector(".description p")?.textContent.trim() || "Produit",
        brand: card.querySelector(".brand")?.textContent.trim() || "",
        description:
          card.querySelector(".description p")?.textContent.trim() ||
          "Description non disponible",
        oldPrice: card.querySelector(".old__price")?.textContent.trim() || "",
        newPrice: card.querySelector(".new__price")?.textContent.trim() || "",
        stars: card.querySelector(".stars")?.innerHTML || "",
      };

      openPopup(productData);
    });
  });

  if (popupClose) {
    popupClose.addEventListener("click", closePopup);
  }

  if (popupOverlay) {
    popupOverlay.addEventListener("click", closePopup);
  }

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && popup.classList.contains("show")) {
      closePopup();
    }
  });
};

productPopup();

// ===== THUMBNAIL GALLERY FUNCTIONALITY =====
const thumbnailGallery = () => {
  const thumbnails = document.querySelectorAll(".thumbnail");
  const mainImage = document.querySelector(".main-image");

  if (!mainImage) return;

  thumbnails.forEach((thumbnail, index) => {
    if (index === 0) {
      thumbnail.classList.add("active");
    }

    thumbnail.addEventListener("click", () => {
      thumbnails.forEach((t) => t.classList.remove("active"));
      thumbnail.classList.add("active");

      mainImage.style.opacity = "0";
      mainImage.style.transform = "scale(0.95)";

      setTimeout(() => {
        mainImage.src = thumbnail.src;
        mainImage.style.opacity = "1";
        mainImage.style.transform = "scale(1)";
      }, 200);
    });
  });
};

thumbnailGallery();

// ===== QUANTITY SELECTOR FUNCTIONALITY =====
const quantitySelector = () => {
  const minusButtons = document.querySelectorAll(".quantity-btn--minus");
  const plusButtons = document.querySelectorAll(".quantity-btn--plus");

  minusButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const input = btn.parentElement.querySelector(".quantity-input");
      let value = parseInt(input.value);
      if (value > 1) {
        input.value = value - 1;
      }
    });
  });

  plusButtons.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      const input = btn.parentElement.querySelector(".quantity-input");
      let value = parseInt(input.value);
      if (value < 99) {
        input.value = value + 1;
      }
    });
  });
};

quantitySelector();

// ===== SIZE SELECTOR FUNCTIONALITY =====
const sizeSelector = () => {
  const sizeOptions = document.querySelectorAll(".option__item");

  sizeOptions.forEach((option) => {
    option.addEventListener("click", (e) => {
      e.preventDefault();

      const container = option.closest(".options__list");
      container.querySelectorAll(".option__item").forEach((opt) => {
        opt.classList.remove("active");
      });

      option.classList.add("active");
    });
  });
};

sizeSelector();
// ===== SWIPER 2: OFFRES DU JOUR =====
const offersSwiper = new Swiper(".swiper-card", {
  slidesPerView: 1,
  spaceBetween: 20,
  loop: true,
  autoplay: {
    delay: 3000,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
  },
  breakpoints: {
    640: {
      slidesPerView: 2,
      spaceBetween: 20,
    },
    1024: {
      slidesPerView: 3,
      spaceBetween: 30,
    },
  },
});

// ===== SWIPER 3: PRODUCT SLIDER =====
const productSlider = new Swiper(".product-slider__swiper", {
  loop: true,
  speed: 800,
  autoplay: {
    delay: 5000,
    disableOnInteraction: false,
    pauseOnMouseEnter: true,
  },
  // Pagination
  pagination: {
    el: ".product-slider__pagination",
    clickable: true,
    dynamicBullets: false,
  },
  // Effet de transition
  effect: "fade",
  fadeEffect: {
    crossFade: true,
  },
});

// ===== SWIPER 4: ARTICLES =====
// Initialisation conditionnelle pour éviter les conflits
document.addEventListener("DOMContentLoaded", function () {
  const articlesSwiperElement = document.querySelector(".articles-swiper");

  if (articlesSwiperElement && typeof Swiper !== "undefined") {
    const articlesSwiper = new Swiper(".articles-swiper", {
      // Slides per view
      slidesPerView: 1,
      spaceBetween: 30,
      // Loop
      loop: true,
      // Autoplay
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      // Speed
      speed: 800,
      // Pagination
      pagination: {
        el: ".articles-swiper__pagination",
        clickable: true,
        dynamicBullets: true,
      },
      // Navigation
      navigation: {
        nextEl: ".articles-swiper__button--next",
        prevEl: ".articles-swiper__button--prev",
      },
      // Responsive breakpoints
      breakpoints: {
        // Mobile
        480: {
          slidesPerView: 1,
          spaceBetween: 20,
        },
        // Tablet
        768: {
          slidesPerView: 2,
          spaceBetween: 25,
        },
        // Desktop
        1024: {
          slidesPerView: 3,
          spaceBetween: 30,
        },
        1200: {
          slidesPerView: 3,
          spaceBetween: 30,
        },
      },
      // A11y
      a11y: {
        prevSlideMessage: "Article précédent",
        nextSlideMessage: "Article suivant",
        paginationBulletMessage: "Aller à l'article {{index}}",
      },
      // Callback pour vérifier que c'est bien initialisé
      on: {
        init: function () {
          console.log("Articles Swiper initialisé avec succès!");
        },
      },
    });

    // Test manuel de l'autoplay
  }
});
