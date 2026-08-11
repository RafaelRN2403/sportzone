<?php
define('IS_JSON_ENDPOINT', false);
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="csrf-token" content="<?= h(csrf_token()) ?>">
  <title>SportZone - Tu Tienda Deportiva</title>
  <link rel="stylesheet" href="css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet" />
</head>
<body>

  <!-- ===== HEADER ===== -->
  <header class="header" id="header" role="banner">
    <div class="container header__inner">
      <a href="#" class="header__logo" aria-label="SportZone - Ir al inicio" id="logoBtn">
        <span class="logo-text">
          <span class="logo-sport">SPORT</span><span class="logo-zone">ZONE</span>
        </span>
      </a>

      <nav class="header__nav" id="mainNav" role="navigation" aria-label="Navegación principal">
        <ul class="nav__list">
          <li><a href="#" class="nav__link active" data-page="home">Inicio</a></li>
          <li><a href="#" class="nav__link" data-page="catalog">Catálogo</a></li>
          <li><a href="#" class="nav__link" data-page="catalog" data-category="running">Running</a></li>
          <li><a href="#" class="nav__link" data-page="catalog" data-category="futbol">Fútbol</a></li>
          <li><a href="#" class="nav__link" data-page="catalog" data-category="fitness">Fitness</a></li>
          <li><a href="#" class="nav__link" data-page="catalog" data-category="outdoor">Outdoor</a></li>
        </ul>
      </nav>

      <div class="header__actions">
        <div class="search-bar" role="search">
          <input type="search" class="search-bar__input" placeholder="Buscar productos..." aria-label="Buscar productos" id="searchInput" />
          <button class="search-bar__btn" aria-label="Buscar"><i class="ri-search-line"></i></button>
        </div>
        <div class="account-menu" id="accountMenu">
          <button class="icon-btn" aria-label="Mi cuenta" id="loginBtn" aria-haspopup="true" aria-expanded="false">
            <i class="ri-user-line"></i>
          </button>
          <div class="account-menu__dropdown hidden" id="accountDropdown" role="menu">
            <div class="account-menu__user">
              <div class="account-menu__name" id="accountUserName"></div>
              <div class="account-menu__email" id="accountUserEmail"></div>
            </div>
            <button class="account-menu__item" id="myOrdersLink" role="menuitem">
              <i class="ri-file-list-3-line"></i> Mis pedidos
            </button>
            <button class="account-menu__item account-menu__item--switch" id="switchUserLink" role="menuitem">
              <i class="ri-user-shared-line"></i> Cambiar de usuario
            </button>
            <button class="account-menu__item account-menu__item--danger" id="logoutLink" role="menuitem">
              <i class="ri-logout-box-line"></i> Cerrar sesión
            </button>
          </div>
        </div>
        <button class="icon-btn cart-btn" aria-label="Carrito de compras" id="cartBtn">
          <i class="ri-shopping-cart-line"></i>
          <span class="cart-badge" id="cartBadge" aria-live="polite">0</span>
        </button>
        <button class="hamburger" id="hamburger" aria-label="Abrir menú" aria-expanded="false" aria-controls="mainNav">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <div class="mobile-overlay" id="mobileOverlay" aria-hidden="true"></div>
  <div class="toast" id="toast" role="alert" aria-live="assertive" aria-atomic="true"></div>

  <main id="mainContent">

    <!-- ==================== PAGE: HOME ==================== -->
    <section class="page" id="page-home">
      <section class="hero" aria-label="Banner principal">
        <div class="hero__slides" id="heroSlides">
          <div class="hero__slide active" style="background-image: url('https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=1400&q=80')">
            <div class="hero__overlay"></div>
            <div class="container hero__content">
              <span class="hero__tag">Nueva Colección 2026</span>
              <h1 class="hero__title">Supera tus<br><strong>Límites</strong></h1>
              <p class="hero__subtitle">Equipamiento deportivo de alto rendimiento para atletas centroamericanos que no se conforman con menos.</p>
              <div class="hero__actions">
                <button class="btn btn--primary btn--lg" data-page="catalog">Explorar Colección</button>
                <button class="btn btn--ghost btn--lg" data-page="catalog" data-category="running">Ver Running</button>
              </div>
            </div>
          </div>
          <div class="hero__slide" style="background-image: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1400&q=80')">
            <div class="hero__overlay"></div>
            <div class="container hero__content">
              <span class="hero__tag">Oferta Especial</span>
              <h1 class="hero__title">Hasta <strong>40% OFF</strong><br>en Fitness</h1>
              <p class="hero__subtitle">Equipamiento de gimnasio y entrenamiento funcional con los mejores precios de Centroamérica.</p>
              <div class="hero__actions">
                <button class="btn btn--primary btn--lg" data-page="catalog" data-category="fitness">Ver Ofertas</button>
              </div>
            </div>
          </div>
          <div class="hero__slide" style="background-image: url('https://images.unsplash.com/photo-1579952363873-27f3bade9f55?w=1400&q=80')">
            <div class="hero__overlay"></div>
            <div class="container hero__content">
              <span class="hero__tag">Temporada Fútbol</span>
              <h1 class="hero__title">Juega como<br><strong>un Campeón</strong></h1>
              <p class="hero__subtitle">Las mejores botas, balones y equipaciones para dominar la cancha.</p>
              <div class="hero__actions">
                <button class="btn btn--primary btn--lg" data-page="catalog" data-category="futbol">Ver Fútbol</button>
              </div>
            </div>
          </div>
        </div>
        <div class="hero__dots" aria-label="Navegación del slider">
          <button class="hero__dot active" aria-label="Slide 1" data-slide="0"></button>
          <button class="hero__dot" aria-label="Slide 2" data-slide="1"></button>
          <button class="hero__dot" aria-label="Slide 3" data-slide="2"></button>
        </div>
        <button class="hero__arrow hero__arrow--prev" aria-label="Slide anterior"><i class="ri-arrow-left-s-line"></i></button>
        <button class="hero__arrow hero__arrow--next" aria-label="Slide siguiente"><i class="ri-arrow-right-s-line"></i></button>
      </section>

      <section class="categories-section" aria-labelledby="categoriesTitle">
        <div class="container">
          <div class="section-header">
            <h2 class="section-title" id="categoriesTitle">Categorías</h2>
            <a href="#" class="section-link" data-page="catalog">Ver todas <i class="ri-arrow-right-line"></i></a>
          </div>
          <div class="categories-scroll" role="list" aria-label="Categorías de productos">
            <button class="category-chip active" role="listitem" data-page="catalog" data-category="all">
              <i class="ri-apps-line"></i> Todos
            </button>
            <button class="category-chip" role="listitem" data-page="catalog" data-category="running">
              <i class="ri-run-line"></i> Running
            </button>
            <button class="category-chip" role="listitem" data-page="catalog" data-category="futbol">
              <i class="ri-football-line"></i> Fútbol
            </button>
            <button class="category-chip" role="listitem" data-page="catalog" data-category="fitness">
              <i class="ri-heart-pulse-line"></i> Fitness
            </button>
            <button class="category-chip" role="listitem" data-page="catalog" data-category="basketball">
              <i class="ri-basketball-line"></i> Basketball
            </button>
            <button class="category-chip" role="listitem" data-page="catalog" data-category="outdoor">
              <i class="ri-mountain-line"></i> Outdoor
            </button>
            <button class="category-chip" role="listitem" data-page="catalog" data-category="natacion">
              <i class="ri-water-flash-line"></i> Natación
            </button>
            <button class="category-chip" role="listitem" data-page="catalog" data-category="ciclismo">
              <i class="ri-bike-line"></i> Ciclismo
            </button>
          </div>
        </div>
      </section>

      <section class="featured-section" aria-labelledby="featuredTitle">
        <div class="container">
          <div class="section-header">
            <h2 class="section-title" id="featuredTitle">Productos Destacados</h2>
            <a href="#" class="section-link" data-page="catalog">Ver todos <i class="ri-arrow-right-line"></i></a>
          </div>
          <div class="products-grid" id="featuredGrid" role="list" aria-label="Productos destacados"></div>
        </div>
      </section>

      <section class="promo-banner" aria-label="Promoción especial">
        <div class="container promo-banner__inner">
          <div class="promo-banner__content">
            <span class="promo-banner__tag">Envío Gratis</span>
            <h2 class="promo-banner__title">En pedidos superiores a <strong>₡30,000</strong></h2>
            <p class="promo-banner__text">Recibe tu pedido en 24-48h con nuestro servicio express a todo Costa Rica.</p>
            <button class="btn btn--primary" data-page="catalog">Comprar Ahora</button>
          </div>
          <div class="promo-banner__image">
            <img src="https://img.magnific.com/premium-vector/express-delivery-logo_1205884-18759.jpg?semt=ais_hybrid&w=740&q=80" alt="Zapatillas deportivas" loading="lazy" />
          </div>
        </div>
      </section>

      <section class="brands-section" aria-labelledby="brandsTitle">
        <div class="container">
          <h2 class="section-title text-center" id="brandsTitle">Nuestras Marcas</h2>
          <div class="brands-grid">
            <div class="brand-item">Nike</div>
            <div class="brand-item">Adidas</div>
            <div class="brand-item">Puma</div>
            <div class="brand-item">Under Armour</div>
            <div class="brand-item">New Balance</div>
            <div class="brand-item">Asics</div>
          </div>
        </div>
      </section>
    </section>

    <!-- ==================== PAGE: CATALOG ==================== -->
    <section class="page hidden" id="page-catalog">
      <div class="container">
        <div class="catalog-header">
          <div class="catalog-header__left">
            <h1 class="catalog-title" id="catalogTitle">Catálogo</h1>
            <span class="catalog-count" id="catalogCount">0 productos</span>
          </div>
          <div class="catalog-header__right">
            <div class="search-bar search-bar--catalog" role="search">
              <input type="search" class="search-bar__input" placeholder="Buscar en catálogo..." aria-label="Buscar en catálogo" id="catalogSearch" />
              <button class="search-bar__btn" aria-label="Buscar"><i class="ri-search-line"></i></button>
            </div>
            <select class="sort-select" id="sortSelect" aria-label="Ordenar productos">
              <option value="featured">Destacados</option>
              <option value="price-asc">Precio: Menor a Mayor</option>
              <option value="price-desc">Precio: Mayor a Menor</option>
              <option value="name-asc">Nombre A-Z</option>
              <option value="rating">Mejor Valorados</option>
            </select>
          </div>
        </div>

        <div class="active-filters" id="activeFilters" aria-label="Filtros activos"></div>

        <div class="catalog-layout">
          <aside class="sidebar" id="sidebar" aria-label="Filtros de productos">
            <div class="sidebar__header">
              <h2 class="sidebar__title">Filtros</h2>
              <button class="sidebar__clear" id="clearFilters">Limpiar todo</button>
              <button class="sidebar__close" id="sidebarClose" aria-label="Cerrar filtros"><i class="ri-close-line"></i></button>
            </div>

            <div class="filter-group">
              <button class="filter-group__header" aria-expanded="true" aria-controls="filterCategoryBody">
                <span>Categoría</span><i class="ri-arrow-down-s-line"></i>
              </button>
              <div class="filter-group__body" id="filterCategoryBody">
                <label class="checkbox-label"><input type="checkbox" value="running" name="category"> Running</label>
                <label class="checkbox-label"><input type="checkbox" value="futbol" name="category"> Fútbol</label>
                <label class="checkbox-label"><input type="checkbox" value="fitness" name="category"> Fitness</label>
                <label class="checkbox-label"><input type="checkbox" value="basketball" name="category"> Basketball</label>
                <label class="checkbox-label"><input type="checkbox" value="outdoor" name="category"> Outdoor</label>
                <label class="checkbox-label"><input type="checkbox" value="natacion" name="category"> Natación</label>
                <label class="checkbox-label"><input type="checkbox" value="ciclismo" name="category"> Ciclismo</label>
              </div>
            </div>

            <div class="filter-group">
              <button class="filter-group__header" aria-expanded="true" aria-controls="filterBrandBody">
                <span>Marca</span><i class="ri-arrow-down-s-line"></i>
              </button>
              <div class="filter-group__body" id="filterBrandBody">
                <label class="checkbox-label"><input type="checkbox" value="Nike" name="brand"> Nike</label>
                <label class="checkbox-label"><input type="checkbox" value="Adidas" name="brand"> Adidas</label>
                <label class="checkbox-label"><input type="checkbox" value="Puma" name="brand"> Puma</label>
                <label class="checkbox-label"><input type="checkbox" value="Under Armour" name="brand"> Under Armour</label>
                <label class="checkbox-label"><input type="checkbox" value="New Balance" name="brand"> New Balance</label>
                <label class="checkbox-label"><input type="checkbox" value="Asics" name="brand"> Asics</label>
              </div>
            </div>

            <div class="filter-group">
              <button class="filter-group__header" aria-expanded="true" aria-controls="filterPriceBody">
                <span>Precio (₡)</span><i class="ri-arrow-down-s-line"></i>
              </button>
              <div class="filter-group__body" id="filterPriceBody">
                <div class="price-range">
                  <div class="price-range__values">
                    <span id="priceMin">₡0</span>
                    <span id="priceMax">₡300,000</span>
                  </div>
                  <div class="range-slider">
                    <input type="range" min="0" max="300000" value="0" step="1000" class="range-input" id="rangeMin" aria-label="Precio mínimo" />
                    <input type="range" min="0" max="300000" value="300000" step="1000" class="range-input" id="rangeMax" aria-label="Precio máximo" />
                  </div>
                </div>
              </div>
            </div>

            <div class="filter-group">
              <button class="filter-group__header" aria-expanded="true" aria-controls="filterRatingBody">
                <span>Valoración</span><i class="ri-arrow-down-s-line"></i>
              </button>
              <div class="filter-group__body" id="filterRatingBody">
                <label class="checkbox-label"><input type="checkbox" value="4" name="rating"> ★★★★☆ y más</label>
                <label class="checkbox-label"><input type="checkbox" value="3" name="rating"> ★★★☆☆ y más</label>
              </div>
            </div>

            <button class="btn btn--primary btn--full" id="applyFilters">Aplicar Filtros</button>
          </aside>

          <div class="catalog-main">
            <button class="filter-toggle-btn" id="filterToggleBtn" aria-label="Mostrar filtros">
              <i class="ri-filter-line"></i> Filtros
            </button>
            <div class="products-grid products-grid--catalog" id="catalogGrid" role="list" aria-label="Lista de productos"></div>
            <div class="pagination" id="pagination" aria-label="Paginación"></div>
            <button class="btn btn--secondary btn--full load-more" id="loadMoreBtn">
              <i class="ri-refresh-line"></i> Cargar más productos
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- ==================== PAGE: PRODUCT DETAIL ==================== -->
    <section class="page hidden" id="page-pdp">
      <div class="container">
        <nav class="breadcrumb" aria-label="Ruta de navegación">
          <a href="#" data-page="home">Inicio</a>
          <i class="ri-arrow-right-s-line"></i>
          <a href="#" data-page="catalog" id="pdpBreadcrumbCat">Catálogo</a>
          <i class="ri-arrow-right-s-line"></i>
          <span id="pdpBreadcrumbName">Producto</span>
        </nav>

        <div class="pdp-layout">
          <div class="pdp-gallery">
            <div class="pdp-gallery__thumbnails" id="pdpThumbs" role="list" aria-label="Miniaturas del producto"></div>
            <div class="pdp-gallery__main">
              <div class="pdp-gallery__zoom-container" id="pdpZoomContainer">
                <img src="" alt="" class="pdp-gallery__main-img" id="pdpMainImg" />
                <div class="pdp-gallery__zoom-result" id="pdpZoomResult"></div>
              </div>
              <div class="pdp-gallery__nav">
                <button class="pdp-gallery__nav-btn" id="galleryPrev" aria-label="Imagen anterior"><i class="ri-arrow-left-s-line"></i></button>
                <button class="pdp-gallery__nav-btn" id="galleryNext" aria-label="Imagen siguiente"><i class="ri-arrow-right-s-line"></i></button>
              </div>
            </div>
          </div>

          <div class="pdp-info">
            <div class="pdp-info__badges" id="pdpBadges"></div>
            <h1 class="pdp-info__title" id="pdpTitle">Nombre del Producto</h1>
            <div class="pdp-info__meta">
              <span class="pdp-info__brand" id="pdpBrand">Marca</span>
              <div class="pdp-info__rating" id="pdpRating" aria-label="Valoración"></div>
              <span class="pdp-info__reviews" id="pdpReviews"></span>
            </div>
            <div class="pdp-info__price">
              <span class="pdp-info__price-current" id="pdpPrice">₡0</span>
              <span class="pdp-info__price-original hidden" id="pdpPriceOriginal"></span>
              <span class="pdp-info__price-discount hidden" id="pdpDiscount"></span>
            </div>
            <p class="pdp-info__description" id="pdpDescription"></p>

            <div class="pdp-selector" id="colorSelectorGroup">
              <label class="pdp-selector__label">Color: <strong id="selectedColorName"></strong></label>
              <div class="pdp-selector__colors" id="colorSelector" role="group" aria-label="Seleccionar color"></div>
            </div>

            <div class="pdp-selector" id="sizeSelectorGroup">
              <label class="pdp-selector__label">Talla: <strong id="selectedSizeName"></strong></label>
              <div class="pdp-selector__sizes" id="sizeSelector" role="group" aria-label="Seleccionar talla"></div>
              <span class="pdp-selector__error hidden" id="sizeError" role="alert">Por favor selecciona una talla</span>
            </div>

            <div class="pdp-quantity">
              <label class="pdp-selector__label">Cantidad:</label>
              <div class="quantity-stepper" role="group" aria-label="Cantidad">
                <button class="quantity-stepper__btn" id="qtyMinus" aria-label="Reducir cantidad"><i class="ri-subtract-line"></i></button>
                <input type="number" class="quantity-stepper__input" id="qtyInput" value="1" min="1" max="10" aria-label="Cantidad" />
                <button class="quantity-stepper__btn" id="qtyPlus" aria-label="Aumentar cantidad"><i class="ri-add-line"></i></button>
              </div>
            </div>

            <div class="pdp-actions">
              <button class="btn btn--primary btn--lg btn--full" id="addToCartBtn">
                <i class="ri-shopping-cart-add-line"></i> Añadir al Carrito
              </button>
              <button class="btn btn--secondary btn--lg" id="wishlistBtn" aria-label="Añadir a favoritos">
                <i class="ri-heart-line"></i>
              </button>
            </div>

            <div class="pdp-features">
              <div class="pdp-feature"><i class="ri-truck-line"></i><span>Envío gratis en pedidos +₡30,000</span></div>
              <div class="pdp-feature"><i class="ri-refresh-line"></i><span>Devolución gratuita 30 días</span></div>
              <div class="pdp-feature"><i class="ri-shield-check-line"></i><span>Garantía oficial del fabricante</span></div>
              <div class="pdp-feature"><i class="ri-map-pin-line"></i><span>Entrega a todo Centroamérica</span></div>
            </div>
          </div>
        </div>

        <section class="related-section" aria-labelledby="relatedTitle">
          <h2 class="section-title" id="relatedTitle">Productos Relacionados</h2>
          <div class="products-grid" id="relatedGrid" role="list" aria-label="Productos relacionados"></div>
        </section>
      </div>
    </section>

    <!-- ==================== PAGE: CART ==================== -->
    <section class="page hidden" id="page-cart">
      <div class="container">
        <h1 class="page-title">Carrito de Compras</h1>
        <div class="cart-layout" id="cartLayout">
          <div class="cart-items" id="cartItems"></div>
          <div class="cart-summary" id="cartSummary">
            <h2 class="cart-summary__title">Resumen del Pedido</h2>
            <div class="cart-summary__row">
              <span>Subtotal</span>
              <span id="cartSubtotal">₡0</span>
            </div>
            <div class="cart-summary__row">
              <span>Envío</span>
              <span id="cartShipping">₡2,500</span>
            </div>
            <div class="cart-summary__row cart-summary__row--discount hidden" id="discountRow">
              <span>Descuento</span>
              <span id="cartDiscount" class="text-success">-₡0</span>
            </div>
            <div class="cart-summary__row">
              <span>IVA (13%)</span>
              <span id="cartTax">₡0</span>
            </div>
            <div class="cart-summary__divider"></div>
            <div class="cart-summary__row cart-summary__row--total">
              <span>Total</span>
              <span id="cartTotal">₡0</span>
            </div>
            <div class="cart-coupon">
              <input type="text" class="form-input" placeholder="Código de descuento" id="couponInput" aria-label="Código de descuento" />
              <button class="btn btn--secondary" id="applyCoupon">Aplicar</button>
            </div>
            <button class="btn btn--primary btn--full btn--lg" id="checkoutBtn">
              <i class="ri-secure-payment-line"></i> Ir al Checkout
            </button>
            <button class="btn btn--ghost btn--dark btn--full" data-page="catalog">
              <i class="ri-arrow-left-line"></i> Seguir Comprando
            </button>
          </div>
        </div>
        <div class="cart-empty hidden" id="cartEmpty">
          <div class="cart-empty__icon"><i class="ri-shopping-cart-line"></i></div>
          <h2>Tu carrito está vacío</h2>
          <p>Añade productos para comenzar tu compra</p>
          <button class="btn btn--primary btn--lg" data-page="catalog">Explorar Productos</button>
        </div>
      </div>
    </section>

    <!-- ==================== PAGE: LOGIN ==================== -->
    <section class="page hidden" id="page-login">
      <div class="auth-container">
        <div class="auth-card">
          <div class="auth-tabs" role="tablist">
            <button class="auth-tab active" role="tab" aria-selected="true" aria-controls="loginForm" id="loginTab">Iniciar Sesión</button>
            <button class="auth-tab" role="tab" aria-selected="false" aria-controls="registerForm" id="registerTab">Registrarse</button>
          </div>

          <form class="auth-form" id="loginForm" novalidate aria-labelledby="loginTab">
            <h2 class="auth-form__title">Bienvenido de nuevo</h2>
            <div class="form-group">
              <label class="form-label" for="loginEmail">Correo Electrónico</label>
              <input type="email" class="form-input" id="loginEmail" placeholder="tucorreo@email.com" required aria-required="true" autocomplete="email" />
              <span class="form-error" id="loginEmailError" role="alert"></span>
            </div>
            <div class="form-group">
              <label class="form-label" for="loginPassword">Contraseña</label>
              <div class="input-password">
                <input type="password" class="form-input" id="loginPassword" placeholder="••••••••" required aria-required="true" autocomplete="current-password" />
                <button type="button" class="input-password__toggle" aria-label="Mostrar contraseña"><i class="ri-eye-line"></i></button>
              </div>
              <span class="form-error" id="loginPasswordError" role="alert"></span>
            </div>
            <div class="form-group form-group--row">
              <label class="checkbox-label"><input type="checkbox" id="rememberMe"> Recordarme</label>
              <a href="#" class="form-link" id="forgotPasswordLink">¿Olvidaste tu contraseña?</a>
            </div>
            <button type="submit" class="btn btn--primary btn--full btn--lg">Iniciar Sesión</button>
            <div class="auth-divider"><span>o continúa con</span></div>
            <div class="social-buttons">
              <button type="button" class="btn btn--social"><i class="ri-google-fill"></i> Google</button>
              <button type="button" class="btn btn--social"><i class="ri-facebook-fill"></i> Facebook</button>
            </div>
          </form>

          <form class="auth-form hidden" id="registerForm" novalidate aria-labelledby="registerTab">
            <h2 class="auth-form__title">Crear cuenta</h2>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label" for="regFirstName">Nombre</label>
                <input type="text" class="form-input" id="regFirstName" placeholder="Juan" required aria-required="true" autocomplete="given-name" />
                <span class="form-error" id="regFirstNameError" role="alert"></span>
              </div>
              <div class="form-group">
                <label class="form-label" for="regLastName">Apellido</label>
                <input type="text" class="form-input" id="regLastName" placeholder="Pérez" required aria-required="true" autocomplete="family-name" />
                <span class="form-error" id="regLastNameError" role="alert"></span>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label" for="regEmail">Correo Electrónico</label>
              <input type="email" class="form-input" id="regEmail" placeholder="tucorreo@email.com" required aria-required="true" autocomplete="email" />
              <span class="form-error" id="regEmailError" role="alert"></span>
            </div>
            <div class="form-group">
              <label class="form-label" for="regPhone">Teléfono</label>
              <input type="tel" class="form-input" id="regPhone" placeholder="8888-8888" required aria-required="true" autocomplete="tel" />
              <span class="form-error" id="regPhoneError" role="alert"></span>
            </div>
            <div class="form-group">
              <label class="form-label" for="regCountry">País</label>
              <select class="form-input form-select" id="regCountry" required autocomplete="country">
                <option value="">Seleccionar país</option>
                <option value="CR">Costa Rica</option>
                <option value="GT">Guatemala</option>
                <option value="HN">Honduras</option>
                <option value="SV">El Salvador</option>
                <option value="NI">Nicaragua</option>
                <option value="PA">Panamá</option>
                <option value="BZ">Belice</option>
              </select>
              <span class="form-error" id="regCountryError" role="alert"></span>
            </div>
            <div class="form-group">
              <label class="form-label" for="regPassword">Contraseña</label>
              <div class="input-password">
                <input type="password" class="form-input" id="regPassword" placeholder="Mínimo 8 caracteres" required aria-required="true" autocomplete="new-password" />
                <button type="button" class="input-password__toggle" aria-label="Mostrar contraseña"><i class="ri-eye-line"></i></button>
              </div>
              <div class="password-strength" id="passwordStrength">
                <div class="password-strength__bar"><div class="password-strength__fill" id="strengthFill"></div></div>
                <span class="password-strength__label" id="strengthLabel"></span>
              </div>
              <span class="form-error" id="regPasswordError" role="alert"></span>
            </div>
            <div class="form-group">
              <label class="form-label" for="regPasswordConfirm">Confirmar Contraseña</label>
              <div class="input-password">
                <input type="password" class="form-input" id="regPasswordConfirm" placeholder="Repite tu contraseña" required aria-required="true" autocomplete="new-password" />
                <button type="button" class="input-password__toggle" aria-label="Mostrar contraseña"><i class="ri-eye-line"></i></button>
              </div>
              <span class="form-error" id="regPasswordConfirmError" role="alert"></span>
            </div>
            <div class="form-group">
              <label class="checkbox-label"><input type="checkbox" id="acceptTerms" required> Acepto los <a href="#" class="form-link">Términos y Condiciones</a></label>
              <span class="form-error" id="acceptTermsError" role="alert"></span>
            </div>
            <button type="submit" class="btn btn--primary btn--full btn--lg">Crear Cuenta</button>
          </form>

          <form class="auth-form hidden" id="forgotForm" novalidate>
            <h2 class="auth-form__title">Recuperar Contraseña</h2>
            <p class="auth-form__subtitle">Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.</p>
            <div class="form-group">
              <label class="form-label" for="forgotEmail">Correo Electrónico</label>
              <input type="email" class="form-input" id="forgotEmail" placeholder="tucorreo@email.com" required aria-required="true" />
              <span class="form-error" id="forgotEmailError" role="alert"></span>
            </div>
            <button type="submit" class="btn btn--primary btn--full btn--lg">Enviar Enlace</button>
            <button type="button" class="btn btn--ghost btn--dark btn--full" id="backToLoginBtn">
              <i class="ri-arrow-left-line"></i> Volver al Login
            </button>
          </form>
        </div>
      </div>
    </section>

    <!-- ==================== PAGE: MIS PEDIDOS ==================== -->
    <section class="page hidden" id="page-orders">
      <div class="container">
        <h1 class="page-title">Mis Pedidos</h1>
        <div id="ordersList" class="orders-list"></div>
        <div class="cart-empty hidden" id="ordersEmpty">
          <div class="cart-empty__icon"><i class="ri-file-list-3-line"></i></div>
          <h2>Todavía no tienes pedidos</h2>
          <p>Cuando compres algo, aquí podrás ver el estado de tu pedido</p>
          <button class="btn btn--primary btn--lg" data-page="catalog">Explorar Productos</button>
        </div>
      </div>
    </section>

    <!-- ==================== PAGE: CHECKOUT ==================== -->
    <section class="page hidden" id="page-checkout">
      <div class="container">
        <h1 class="page-title">Checkout</h1>

        <div class="checkout-stepper" role="list" aria-label="Pasos del checkout">
          <div class="checkout-step active" role="listitem" data-step="1">
            <div class="checkout-step__circle">1</div>
            <span class="checkout-step__label">Envío</span>
          </div>
          <div class="checkout-step__line"></div>
          <div class="checkout-step" role="listitem" data-step="2">
            <div class="checkout-step__circle">2</div>
            <span class="checkout-step__label">Pago</span>
          </div>
          <div class="checkout-step__line"></div>
          <div class="checkout-step" role="listitem" data-step="3">
            <div class="checkout-step__circle">3</div>
            <span class="checkout-step__label">Resumen</span>
          </div>
          <div class="checkout-step__line"></div>
          <div class="checkout-step" role="listitem" data-step="4">
            <div class="checkout-step__circle">4</div>
            <span class="checkout-step__label">Confirmación</span>
          </div>
        </div>

        <div class="checkout-layout">
          <div class="checkout-forms">

            <div class="checkout-panel active" id="checkoutStep1">
              <h2 class="checkout-panel__title"><i class="ri-truck-line"></i> Datos de Envío</h2>
              <form id="shippingForm" novalidate>
                <div class="form-row">
                  <div class="form-group">
                    <label class="form-label" for="shipFirstName">Nombre *</label>
                    <input type="text" class="form-input" id="shipFirstName" required autocomplete="given-name" />
                    <span class="form-error" id="shipFirstNameError" role="alert"></span>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="shipLastName">Apellido *</label>
                    <input type="text" class="form-input" id="shipLastName" required autocomplete="family-name" />
                    <span class="form-error" id="shipLastNameError" role="alert"></span>
                  </div>
                </div>
                <div class="form-group">
                  <label class="form-label" for="shipEmail">Correo Electrónico *</label>
                  <input type="email" class="form-input" id="shipEmail" required autocomplete="email" />
                  <span class="form-error" id="shipEmailError" role="alert"></span>
                </div>
                <div class="form-group">
                  <label class="form-label" for="shipPhone">Teléfono *</label>
                  <input type="tel" class="form-input" id="shipPhone" placeholder="8888-8888" required autocomplete="tel" />
                  <span class="form-error" id="shipPhoneError" role="alert"></span>
                </div>
                <div class="form-group">
                  <label class="form-label" for="shipCountry">País *</label>
                  <select class="form-input form-select" id="shipCountry" required autocomplete="country">
                    <option value="">Seleccionar país</option>
                    <option value="CR" selected>Costa Rica</option>
                    <option value="GT">Guatemala</option>
                    <option value="HN">Honduras</option>
                    <option value="SV">El Salvador</option>
                    <option value="NI">Nicaragua</option>
                    <option value="PA">Panamá</option>
                    <option value="BZ">Belice</option>
                  </select>
                  <span class="form-error" id="shipCountryError" role="alert"></span>
                </div>
                <div class="form-group">
                  <label class="form-label" for="shipProvince">Provincia / Departamento *</label>
                  <select class="form-input form-select" id="shipProvince" required>
                    <option value="">Seleccionar provincia</option>
                    <option value="SJ">San José</option>
                    <option value="AL">Alajuela</option>
                    <option value="CA">Cartago</option>
                    <option value="HE">Heredia</option>
                    <option value="GU">Guanacaste</option>
                    <option value="PU">Puntarenas</option>
                    <option value="LI">Limón</option>
                  </select>
                  <span class="form-error" id="shipProvinceError" role="alert"></span>
                </div>
                <div class="form-group">
                  <label class="form-label" for="shipAddress">Dirección exacta *</label>
                  <input type="text" class="form-input" id="shipAddress" placeholder="Ej: 100m norte del parque central" required autocomplete="street-address" />
                  <span class="form-error" id="shipAddressError" role="alert"></span>
                </div>
                <div class="form-group">
                  <label class="form-label" for="shipNotes">Señas adicionales</label>
                  <input type="text" class="form-input" id="shipNotes" placeholder="Casa amarilla, portón negro..." />
                </div>

                <div class="shipping-methods">
                  <h3 class="shipping-methods__title">Método de Envío</h3>
                  <label class="shipping-method">
                    <input type="radio" name="shippingMethod" value="standard" checked />
                    <div class="shipping-method__info">
                      <span class="shipping-method__name">Envío Estándar</span>
                      <span class="shipping-method__time">3-5 días hábiles</span>
                    </div>
                    <span class="shipping-method__price">₡2,500</span>
                  </label>
                  <label class="shipping-method">
                    <input type="radio" name="shippingMethod" value="express" />
                    <div class="shipping-method__info">
                      <span class="shipping-method__name">Envío Express</span>
                      <span class="shipping-method__time">24-48 horas</span>
                    </div>
                    <span class="shipping-method__price">₡5,000</span>
                  </label>
                  <label class="shipping-method">
                    <input type="radio" name="shippingMethod" value="free" />
                    <div class="shipping-method__info">
                      <span class="shipping-method__name">Envío Gratis</span>
                      <span class="shipping-method__time">5-7 días hábiles · Pedidos +₡30,000</span>
                    </div>
                    <span class="shipping-method__price text-success">Gratis</span>
                  </label>
                </div>
                <button type="submit" class="btn btn--primary btn--full btn--lg">Continuar al Pago <i class="ri-arrow-right-line"></i></button>
              </form>
            </div>

            <div class="checkout-panel hidden" id="checkoutStep2">
              <h2 class="checkout-panel__title"><i class="ri-bank-card-line"></i> Método de Pago</h2>
              <div class="payment-methods">
                <label class="payment-method active" id="payCard">
                  <input type="radio" name="paymentMethod" value="card" checked />
                  <i class="ri-bank-card-line"></i> Tarjeta
                </label>
                <label class="payment-method" id="payPaypal">
                  <input type="radio" name="paymentMethod" value="paypal" />
                  <i class="ri-paypal-line"></i> PayPal
                </label>
                <label class="payment-method" id="paySinpe">
                  <input type="radio" name="paymentMethod" value="sinpe" />
                  <i class="ri-smartphone-line"></i> SINPE Móvil
                </label>
              </div>

              <form id="paymentForm" novalidate>
                <div class="card-form" id="cardForm">
                  <div class="form-group">
                    <label class="form-label" for="cardNumber">Número de Tarjeta *</label>
                    <div class="input-card">
                      <input type="text" class="form-input" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19" required autocomplete="cc-number" />
                      <div class="card-icons" id="cardIcons">
                        <i class="ri-visa-line"></i>
                        <i class="ri-mastercard-line"></i>
                      </div>
                    </div>
                    <span class="form-error" id="cardNumberError" role="alert"></span>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="cardName">Nombre en la Tarjeta *</label>
                    <input type="text" class="form-input" id="cardName" placeholder="JUAN PEREZ" required autocomplete="cc-name" />
                    <span class="form-error" id="cardNameError" role="alert"></span>
                  </div>
                  <div class="form-row">
                    <div class="form-group">
                      <label class="form-label" for="cardExpiry">Fecha de Expiración *</label>
                      <input type="text" class="form-input" id="cardExpiry" placeholder="MM/AA" maxlength="5" required autocomplete="cc-exp" />
                      <span class="form-error" id="cardExpiryError" role="alert"></span>
                    </div>
                    <div class="form-group">
                      <label class="form-label" for="cardCvv">CVV *</label>
                      <div class="input-cvv">
                        <input type="text" class="form-input" id="cardCvv" placeholder="123" maxlength="4" required autocomplete="cc-csc" />
                        <button type="button" class="cvv-help" aria-label="¿Qué es el CVV?"><i class="ri-question-line"></i></button>
                      </div>
                      <span class="form-error" id="cardCvvError" role="alert"></span>
                    </div>
                  </div>
                </div>

                <div class="paypal-form hidden" id="paypalForm">
                  <div class="paypal-info">
                    <i class="ri-paypal-line"></i>
                    <p>Serás redirigido a PayPal para completar el pago de forma segura.</p>
                  </div>
                </div>

                <div class="sinpe-form hidden" id="sinpeForm">
                  <div class="sinpe-info">
                    <div class="sinpe-info__header">
                      <i class="ri-smartphone-line"></i>
                      <h3>SINPE Móvil</h3>
                    </div>
                    <p>Realiza tu pago mediante SINPE Móvil al siguiente número:</p>
                    <div class="sinpe-number">
                      <span class="sinpe-number__label">Número SINPE</span>
                      <span class="sinpe-number__value" id="sinpeNumberDisplay">8888-8888</span>
                      <button type="button" class="sinpe-copy-btn" id="sinpeCopyBtn" aria-label="Copiar número SINPE">
                        <i class="ri-file-copy-line"></i> Copiar
                      </button>
                    </div>
                    <div class="sinpe-steps">
                      <div class="sinpe-step"><span class="sinpe-step__num">1</span><span>Abre tu app bancaria</span></div>
                      <div class="sinpe-step"><span class="sinpe-step__num">2</span><span>Selecciona SINPE Móvil</span></div>
                      <div class="sinpe-step"><span class="sinpe-step__num">3</span><span>Ingresa el número y el monto</span></div>
                      <div class="sinpe-step"><span class="sinpe-step__num">4</span><span>En el mensaje escribe tu nombre</span></div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="sinpePhone">Tu número de teléfono (para confirmar) *</label>
                    <input type="tel" class="form-input" id="sinpePhone" placeholder="8888-8888" />
                    <span class="form-error" id="sinpePhoneError" role="alert"></span>
                  </div>
                  <div class="form-group">
                    <label class="form-label" for="sinpeRef">Número de referencia SINPE *</label>
                    <input type="text" class="form-input" id="sinpeRef" placeholder="Ej: 123456789" />
                    <span class="form-error" id="sinpeRefError" role="alert"></span>
                  </div>
                </div>

                <div class="secure-badge">
                  <i class="ri-shield-check-line"></i>
                  <span>Pago 100% seguro con cifrado SSL</span>
                </div>
                <div class="checkout-nav">
                  <button type="button" class="btn btn--secondary" id="backToShipping"><i class="ri-arrow-left-line"></i> Volver</button>
                  <button type="submit" class="btn btn--primary btn--lg">Revisar Pedido <i class="ri-arrow-right-line"></i></button>
                </div>
              </form>
            </div>

            <div class="checkout-panel hidden" id="checkoutStep3">
              <h2 class="checkout-panel__title"><i class="ri-file-list-line"></i> Resumen del Pedido</h2>
              <div id="orderReview"></div>
              <div class="checkout-nav">
                <button type="button" class="btn btn--secondary" id="backToPayment"><i class="ri-arrow-left-line"></i> Volver</button>
                <button type="button" class="btn btn--primary btn--lg" id="confirmOrderBtn">
                  <i class="ri-secure-payment-line"></i> Confirmar Pedido
                </button>
              </div>
            </div>

            <div class="checkout-panel hidden" id="checkoutStep4">
              <div class="order-confirmation">
                <div class="order-confirmation__icon"><i class="ri-checkbox-circle-line"></i></div>
                <h2 class="order-confirmation__title">¡Pedido Confirmado!</h2>
                <p class="order-confirmation__subtitle">Gracias por tu compra. Recibirás un correo de confirmación en breve.</p>
                <div class="order-confirmation__number">
                  Número de Pedido: <strong id="orderNumber"></strong>
                </div>
                <div class="order-confirmation__actions">
                  <button class="btn btn--primary btn--lg" data-page="home">Volver al Inicio</button>
                  <button class="btn btn--secondary btn--lg" data-page="catalog">Seguir Comprando</button>
                </div>
              </div>
            </div>

          </div>

          <div class="checkout-summary" id="checkoutSummary">
            <h2 class="checkout-summary__title">Tu Pedido</h2>
            <div class="checkout-summary__items" id="checkoutItems"></div>
            <div class="checkout-summary__divider"></div>
            <div class="checkout-summary__row">
              <span>Subtotal</span><span id="checkoutSubtotal">₡0</span>
            </div>
            <div class="checkout-summary__row">
              <span>Envío</span><span id="checkoutShipping">₡2,500</span>
            </div>
            <div class="checkout-summary__row">
              <span>IVA (13%)</span><span id="checkoutTax">₡0</span>
            </div>
            <div class="checkout-summary__divider"></div>
            <div class="checkout-summary__row checkout-summary__row--total">
              <span>Total</span><span id="checkoutTotal">₡0</span>
            </div>
          </div>
        </div>
      </div>
    </section>

  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="footer" role="contentinfo">
    <div class="container footer__inner">
      <div class="footer__brand">
        <a href="#" class="header__logo footer__logo" data-page="home" aria-label="SportZone">
          <span class="logo-text">
            <span class="logo-sport">SPORT</span><span class="logo-zone">ZONE</span>
          </span>
        </a>
        <p class="footer__tagline">Tu tienda deportiva de confianza en Centroamérica. Equipamiento de alto rendimiento para todos los deportes.</p>
        <div class="footer__social" aria-label="Redes sociales">
          <a href="#" class="social-link" aria-label="Instagram"><i class="ri-instagram-line"></i></a>
          <a href="#" class="social-link" aria-label="Facebook"><i class="ri-facebook-line"></i></a>
          <a href="#" class="social-link" aria-label="Twitter/X"><i class="ri-twitter-x-line"></i></a>
          <a href="#" class="social-link" aria-label="YouTube"><i class="ri-youtube-line"></i></a>
          <a href="#" class="social-link" aria-label="TikTok"><i class="ri-tiktok-line"></i></a>
          <a href="#" class="social-link" aria-label="WhatsApp"><i class="ri-whatsapp-line"></i></a>
        </div>
      </div>

      <div class="footer__links">
        <div class="footer__col">
          <h3 class="footer__col-title">Deportes</h3>
          <ul>
            <li><a href="#" data-page="catalog" data-category="running">Running</a></li>
            <li><a href="#" data-page="catalog" data-category="futbol">Fútbol</a></li>
            <li><a href="#" data-page="catalog" data-category="fitness">Fitness</a></li>
            <li><a href="#" data-page="catalog" data-category="basketball">Basketball</a></li>
            <li><a href="#" data-page="catalog" data-category="outdoor">Outdoor</a></li>
            <li><a href="#" data-page="catalog" data-category="natacion">Natación</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h3 class="footer__col-title">Ayuda</h3>
          <ul>
            <li><a href="#">Centro de Ayuda</a></li>
            <li><a href="#" data-page="orders">Rastreo de Pedido</a></li>
            <li><a href="#">Devoluciones</a></li>
            <li><a href="#">Guía de Tallas</a></li>
            <li><a href="#">Contáctenos</a></li>
            <li><a href="#">WhatsApp</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h3 class="footer__col-title">Empresa</h3>
          <ul>
            <li><a href="#">Sobre Nosotros</a></li>
            <li><a href="#">Blog Deportivo</a></li>
            <li><a href="#">Trabaja con Nosotros</a></li>
            <li><a href="#">Distribuidores</a></li>
            <li><a href="#">Prensa</a></li>
          </ul>
        </div>
        <div class="footer__col">
          <h3 class="footer__col-title">Newsletter</h3>
          <p class="footer__newsletter-text">Suscríbete y recibe un 10% de descuento en tu primera compra.</p>
          <form class="footer__newsletter" id="newsletterForm" novalidate>
            <input type="email" class="form-input" placeholder="tucorreo@email.com" aria-label="Correo para newsletter" id="newsletterEmail" required />
            <button type="submit" class="btn btn--primary">Suscribirse</button>
          </form>
          <div class="footer__payments" aria-label="Métodos de pago aceptados">
            <i class="ri-visa-line" title="Visa"></i>
            <i class="ri-mastercard-line" title="Mastercard"></i>
            <i class="ri-paypal-line" title="PayPal"></i>
            <i class="ri-smartphone-line" title="SINPE Móvil"></i>
          </div>
          <p class="footer__sinpe-note"><i class="ri-smartphone-line"></i> Aceptamos SINPE Móvil</p>
        </div>
      </div>
    </div>
    <div class="footer__bottom">
      <div class="container footer__bottom-inner">
        <p>&copy; 2026 SportZone Centroamérica. Todos los derechos reservados.</p>
        <div class="footer__legal">
          <a href="#">Política de Privacidad</a>
          <a href="#">Términos de Uso</a>
          <a href="#">Cookies</a>
        </div>
      </div>
    </div>
  </footer>

  <div class="processing-loader hidden" id="processingLoader" role="status" aria-live="polite">
    <div class="processing-loader__inner">
      <div class="spinner"></div>
      <p id="loaderText">Procesando tu pedido...</p>
    </div>
  </div>

  <script src="js/script.js"></script>
</body>
</html>
