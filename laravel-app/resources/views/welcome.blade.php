<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katylu | Ropa online</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="app-shell">
    <script>
        window.__KATYLU_PRODUCTS__ = @json($products);
        window.__KATYLU_AUTHENTICATED__ = @json(auth()->check());
        window.__KATYLU_CHECKOUT_URL__ = @json(route('checkout.store'));
        window.__KATYLU_LOGIN_URL__ = @json(route('login'));
    </script>

    <header class="site-header">
        <nav class="container mx-auto px-4 py-4 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center justify-between gap-4">
                <a href="#top" class="brand">
                    <span class="brand-mark">K</span>
                    <span>
                        Katylu
                        <small>ropa online</small>
                    </span>
                </a>
            </div>

            <div class="nav-links">
                <a href="#catalog-section">Catálogo</a>
                <a href="#filters-panel">Filtros</a>
                <a href="#featured">Destacados</a>
                <a href="#cart-drawer">Carrito</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Panel</a>
                    @endif
                @endauth
            </div>

            <div class="header-actions">
                <div class="auth-actions">
                    @auth
                        <span class="user-pill">Hola, {{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary-button">Salir</button>
                        </form>
                    @else
                        <a class="secondary-button" href="{{ route('login') }}">Ingresar</a>
                        <a class="primary-button" href="{{ route('register') }}">Crear cuenta</a>
                    @endauth
                </div>
                <label class="search-bar" aria-label="Buscar producto">
                    <input id="search-input" type="search" placeholder="Busca tu producto" autocomplete="off">
                    <button type="button" class="search-button" id="focus-search" aria-label="Enfocar búsqueda">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 21l-6-6"></path>
                            <circle cx="11" cy="11" r="7"></circle>
                        </svg>
                    </button>
                </label>
                <button type="button" class="cart-button" id="cart-toggle" aria-label="Abrir carrito">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3A1 1 0 0 0 5 15h12"></path>
                        <circle cx="10" cy="20" r="1.5"></circle>
                        <circle cx="18" cy="20" r="1.5"></circle>
                    </svg>
                    <span id="cart-count" class="cart-count" hidden>0</span>
                </button>
            </div>
        </nav>
    </header>

    <main id="top" class="container mx-auto px-4 py-6 lg:py-8">
        <section class="hero-shell">
            <div class="hero-copy">
                <p class="eyebrow">Colección 2025</p>
                <h1>Moda pensada para moverse contigo, en pantalla pequeña y grande.</h1>
                <p>
                    Un catálogo responsive con filtros funcionales, carrito persistente y una base lista para conectar luego con Laravel.
                </p>
            </div>
            <div class="hero-stats">
                <div>
                    <strong>{{ $products->count() }}</strong>
                    <span>Productos base</span>
                </div>
                <div>
                    <strong>100%</strong>
                    <span>Responsive</span>
                </div>
                <div>
                    <strong>SQLite</strong>
                    <span>Datos listos</span>
                </div>
            </div>
        </section>

        <section id="catalog-section" class="catalog-layout">
            <aside id="filters-panel" class="filters-panel">
                <div class="panel-head">
                    <h2>Filtrar por</h2>
                    <button type="button" class="clear-filters" id="clear-filters">Borrar filtros</button>
                </div>

                <div class="filter-block">
                    <h3>Precio</h3>
                    <div class="price-row">
                        <span>Desde</span>
                        <strong>$0,00</strong>
                    </div>
                    <div class="price-range">
                        <div class="price-fill"></div>
                    </div>
                    <div class="price-row">
                        <span>Hasta</span>
                        <strong>$100,00</strong>
                    </div>
                </div>

                <div class="filter-block">
                    <h3>Color</h3>
                    <div class="chip-grid color-grid">
                        <button type="button" class="color-chip js-color-filter" data-color="black" data-label="Negro" style="background:#111827"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="white" data-label="Blanco" style="background:#fff; border-color:#cbd5e1"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="gray" data-label="Gris" style="background:#6b7280"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="pink" data-label="Rosa" style="background:#ec4899"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="blue" data-label="Azul" style="background:#2563eb"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="green" data-label="Verde" style="background:#16a34a"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="red" data-label="Rojo" style="background:#ef4444"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="yellow" data-label="Amarillo" style="background:#facc15"></button>
                        <button type="button" class="color-chip js-color-filter" data-color="brown" data-label="Café" style="background:#92400e"></button>
                    </div>
                </div>

                <div class="filter-block">
                    <h3>Talla</h3>
                    <div class="chip-grid size-grid">
                        <button type="button" class="size-chip js-size-filter" data-size="S">S</button>
                        <button type="button" class="size-chip js-size-filter" data-size="M">M</button>
                        <button type="button" class="size-chip js-size-filter" data-size="L">L</button>
                        <button type="button" class="size-chip js-size-filter" data-size="XL">XL</button>
                    </div>
                </div>

                <div class="filter-block">
                    <h3>Categoría</h3>
                    <ul class="category-list" id="category-list">
                        <li><button type="button" class="category-link js-category-filter" data-category="blusas">Blusas <span>0</span></button></li>
                        <li><button type="button" class="category-link js-category-filter" data-category="vestidos">Vestidos <span>0</span></button></li>
                        <li><button type="button" class="category-link js-category-filter" data-category="pantalones">Pantalones <span>0</span></button></li>
                        <li><button type="button" class="category-link js-category-filter" data-category="faldas">Faldas <span>0</span></button></li>
                        <li><button type="button" class="category-link js-category-filter" data-category="camisetas">Camisetas <span>0</span></button></li>
                        <li><button type="button" class="category-link js-category-filter" data-category="chaquetas">Chaquetas <span>0</span></button></li>
                    </ul>
                </div>
            </aside>

            <section class="products-panel" id="featured">
                <div class="toolbar">
                    <div>
                        <p class="toolbar-label">Catálogo</p>
                        <h2 class="product-title"><span id="product-count">0</span> productos</h2>
                    </div>
                    <div class="toolbar-controls">
                        <label>
                            <span>Ordenar por</span>
                            <select id="sort-select" class="sort-select">
                                <option value="newest">Novedades</option>
                                <option value="price-asc">Precio: menor a mayor</option>
                                <option value="price-desc">Precio: mayor a menor</option>
                                <option value="name-asc">Nombre: A-Z</option>
                            </select>
                        </label>
                    </div>
                </div>

                <div id="active-filters" class="active-filters" aria-live="polite"></div>
                <div id="product-grid" class="product-grid" aria-live="polite"></div>
                <div id="empty-state" class="empty-state" hidden>
                    No encontramos productos con esos filtros. Prueba quitar algún filtro o cambiar la búsqueda.
                </div>
            </section>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container mx-auto px-4">
            <p>&copy; 2025 Katylu. Todos los derechos reservados.</p>
        </div>
    </footer>

    <div id="cart-overlay" class="cart-overlay" hidden></div>
    <aside id="cart-drawer" class="cart-drawer" aria-label="Carrito de compras" aria-hidden="true">
        <div class="cart-head">
            <div>
                <p class="toolbar-label">Tu compra</p>
                <h2>Carrito</h2>
            </div>
            <button type="button" class="icon-button" id="close-cart" aria-label="Cerrar carrito">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6 6 18"></path>
                    <path d="m6 6 12 12"></path>
                </svg>
            </button>
        </div>

        <div id="cart-items" class="cart-items"></div>

        <div class="cart-summary">
            <div>
                <span>Subtotal</span>
                <strong id="cart-subtotal">$0,00</strong>
            </div>
            <p class="cart-note">El carrito se guarda en este navegador para no perder lo que agregues.</p>
            <div class="cart-actions">
                <button type="button" class="secondary-button" id="clear-cart">Vaciar carrito</button>
                <button type="button" class="primary-button" id="checkout-button">Finalizar pedido</button>
            </div>
        </div>
    </aside>

    <script type="module" src="{{ asset('script.js') }}"></script>
</body>
</html>
