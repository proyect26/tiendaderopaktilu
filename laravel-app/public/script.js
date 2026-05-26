const STORAGE_KEY = "katylu-cart-v1";

const fallbackProducts = [
  {
    id: 1,
    name: "Blusa Casual",
    category: "blusas",
    categoryLabel: "Blusas",
    color: "pink",
    size: "M",
    price: 25.0,
    stock: 20,
    image: "iloveimages/Catalogo-FRESH-2025_page-0001.jpg",
    description: "Blusa ligera para uso diario.",
    badge: "Nuevo"
  },
  {
    id: 2,
    name: "Vestido Elegante",
    category: "vestidos",
    categoryLabel: "Vestidos",
    color: "black",
    size: "S",
    price: 40.0,
    stock: 12,
    image: "iloveimages/Catalogo-FRESH-2025_page-0002.jpg",
    description: "Vestido ideal para eventos especiales.",
    badge: "Top ventas"
  },
  {
    id: 3,
    name: "Pantalon Jeans",
    category: "pantalones",
    categoryLabel: "Pantalones",
    color: "blue",
    size: "L",
    price: 30.0,
    stock: 15,
    image: "iloveimages/Catalogo-FRESH-2025_page-0003.jpg",
    description: "Jeans clasico de corte recto.",
    badge: "Oferta"
  },
  {
    id: 4,
    name: "Blusa de Oficina",
    category: "blusas",
    categoryLabel: "Blusas",
    color: "white",
    size: "M",
    price: 28.5,
    stock: 18,
    image: "iloveimages/Catalogo-FRESH-2025_page-0004.jpg",
    description: "Blusa formal para oficina o reuniones.",
    badge: "Elegante"
  },
  {
    id: 5,
    name: "Falda Midi",
    category: "faldas",
    categoryLabel: "Faldas",
    color: "gray",
    size: "S",
    price: 22.0,
    stock: 10,
    image: "iloveimages/Catalogo-FRESH-2025_page-0005.jpg",
    description: "Falda midi versatil y comoda.",
    badge: "Ligera"
  },
  {
    id: 6,
    name: "Camiseta Basica",
    category: "camisetas",
    categoryLabel: "Camisetas",
    color: "white",
    size: "L",
    price: 15.0,
    stock: 30,
    image: "iloveimages/Catalogo-FRESH-2025_page-0006.jpg",
    description: "Camiseta de algodon para uso diario.",
    badge: "Esencial"
  },
  {
    id: 7,
    name: "Chaqueta Urbana",
    category: "chaquetas",
    categoryLabel: "Chaquetas",
    color: "black",
    size: "XL",
    price: 55.0,
    stock: 8,
    image: "iloveimages/Catalogo-FRESH-2025_page-0007.jpg",
    description: "Chaqueta ligera para media estacion.",
    badge: "Premium"
  }
];

const serverProducts = Array.isArray(window.__KATYLU_PRODUCTS__)
  ? window.__KATYLU_PRODUCTS__
  : [];

function normalizeProducts(sourceProducts) {
  const categoryFallbacks = {
    1: { slug: "blusas", name: "Blusas" },
    2: { slug: "vestidos", name: "Vestidos" },
    3: { slug: "pantalones", name: "Pantalones" },
    4: { slug: "faldas", name: "Faldas" },
    5: { slug: "camisetas", name: "Camisetas" },
    6: { slug: "chaquetas", name: "Chaquetas" }
  };

  return sourceProducts.map((product) => {
    const fallback = categoryFallbacks[product.category_id] ?? {
      slug: "productos",
      name: "Productos"
    };

    return {
      id: Number(product.id),
      name: product.name,
      category: product.category_slug ?? fallback.slug,
      categoryLabel: product.category_name ?? fallback.name,
      color: product.color ?? "gray",
      size: product.size ?? "M",
      price: Number(product.price) || 0,
      stock: Number(product.stock) || 0,
      image: product.image_url || "iloveimages/Catalogo-FRESH-2025_page-0001.jpg",
      description: product.description ?? "",
      badge: product.is_active === 0 ? "Inactivo" : "Disponible"
    };
  });
}

const products = normalizeProducts(serverProducts.length ? serverProducts : fallbackProducts);

const state = {
  search: "",
  category: "",
  color: "",
  size: "",
  sort: "newest",
  cart: loadCart()
};

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? "";
const checkoutUrl = window.__KATYLU_CHECKOUT_URL__ || "/checkout";
const isAuthenticated = Boolean(window.__KATYLU_AUTHENTICATED__);

const elements = {
  searchInput: document.getElementById("search-input"),
  focusSearch: document.getElementById("focus-search"),
  sortSelect: document.getElementById("sort-select"),
  productGrid: document.getElementById("product-grid"),
  productCount: document.getElementById("product-count"),
  emptyState: document.getElementById("empty-state"),
  activeFilters: document.getElementById("active-filters"),
  clearFilters: document.getElementById("clear-filters"),
  cartToggle: document.getElementById("cart-toggle"),
  closeCart: document.getElementById("close-cart"),
  cartDrawer: document.getElementById("cart-drawer"),
  cartOverlay: document.getElementById("cart-overlay"),
  cartItems: document.getElementById("cart-items"),
  cartCount: document.getElementById("cart-count"),
  cartSubtotal: document.getElementById("cart-subtotal"),
  clearCart: document.getElementById("clear-cart"),
  checkoutButton: document.getElementById("checkout-button"),
  categoryList: document.getElementById("category-list")
};

function loadCart() {
  try {
    const saved = window.localStorage.getItem(STORAGE_KEY);
    return saved ? JSON.parse(saved) : [];
  } catch {
    return [];
  }
}

function saveCart() {
  window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state.cart));
}

function formatPrice(value) {
  return new Intl.NumberFormat("es-EC", {
    style: "currency",
    currency: "USD",
    minimumFractionDigits: 2
  }).format(value);
}

function colorLabel(color) {
  const labels = {
    black: "Negro",
    white: "Blanco",
    gray: "Gris",
    pink: "Rosa",
    blue: "Azul",
    green: "Verde",
    red: "Rojo",
    yellow: "Amarillo",
    brown: "Café"
  };
  return labels[color] ?? color;
}

function getFilteredProducts() {
  let list = products.filter((product) => {
    const matchesSearch =
      !state.search ||
      product.name.toLowerCase().includes(state.search) ||
      product.description.toLowerCase().includes(state.search);
    const matchesCategory = !state.category || product.category === state.category;
    const matchesColor = !state.color || product.color === state.color;
    const matchesSize = !state.size || product.size === state.size;
    return matchesSearch && matchesCategory && matchesColor && matchesSize;
  });

  const sorters = {
    newest: (a, b) => b.id - a.id,
    "price-asc": (a, b) => a.price - b.price,
    "price-desc": (a, b) => b.price - a.price,
    "name-asc": (a, b) => a.name.localeCompare(b.name, "es")
  };

  return list.sort(sorters[state.sort] ?? sorters.newest);
}

function renderCategoryCounts() {
  const counts = products.reduce((acc, product) => {
    acc[product.category] = (acc[product.category] ?? 0) + 1;
    return acc;
  }, {});

  document.querySelectorAll(".js-category-filter").forEach((button) => {
    const countEl = button.querySelector("span");
    if (countEl) {
      countEl.textContent = counts[button.dataset.category] ?? 0;
    }
  });
}

function renderActiveFilters() {
  const chips = [];

  if (state.search) {
    chips.push({ label: `Búsqueda: "${state.search}"`, key: "search" });
  }
  if (state.category) {
    const item = products.find((product) => product.category === state.category);
    chips.push({ label: `Categoría: ${item?.categoryLabel ?? state.category}`, key: "category" });
  }
  if (state.color) {
    chips.push({ label: `Color: ${colorLabel(state.color)}`, key: "color" });
  }
  if (state.size) {
    chips.push({ label: `Talla: ${state.size}`, key: "size" });
  }

  elements.activeFilters.innerHTML = chips
    .map(
      (chip) => `
        <span class="filter-pill">
          ${chip.label}
          <button type="button" data-remove-filter="${chip.key}" aria-label="Quitar filtro ${chip.key}">×</button>
        </span>
      `
    )
    .join("");
}

function renderProducts() {
  const filtered = getFilteredProducts();
  elements.productCount.textContent = filtered.length;
  elements.emptyState.hidden = filtered.length !== 0;
  renderActiveFilters();

  elements.productGrid.innerHTML = filtered
    .map(
      (product) => `
        <article class="product-card" data-product-id="${product.id}">
          <div class="product-media">
            <img src="${product.image}" alt="${product.name}">
            <span class="badge">${product.badge}</span>
          </div>
          <div class="product-body">
            <div class="product-meta">
              <div>
                <h3>${product.name}</h3>
                <p>${product.description}</p>
              </div>
              <div class="price">${formatPrice(product.price)}</div>
            </div>
            <div class="meta-row">
              <span class="meta-tag">${product.categoryLabel}</span>
              <span class="meta-tag">Color: ${colorLabel(product.color)}</span>
              <span class="meta-tag">Talla: ${product.size}</span>
              <span class="meta-tag">Stock: ${product.stock}</span>
            </div>
            <div class="product-actions">
              <button type="button" class="secondary-button js-details" data-product-id="${product.id}">Ver detalle</button>
              <button type="button" class="add-to-cart js-add-to-cart" data-product-id="${product.id}">Agregar</button>
            </div>
          </div>
        </article>
      `
    )
    .join("");
}

function cartQuantity() {
  return state.cart.reduce((sum, item) => sum + item.quantity, 0);
}

function cartSubtotal() {
  return state.cart.reduce((sum, item) => {
    const product = products.find((entry) => entry.id === item.productId);
    return sum + (product ? product.price * item.quantity : 0);
  }, 0);
}

function updateCartBadge() {
  const quantity = cartQuantity();
  if (quantity > 0) {
    elements.cartCount.hidden = false;
    elements.cartCount.textContent = quantity;
  } else {
    elements.cartCount.hidden = true;
  }
}

function renderCart() {
  if (state.cart.length === 0) {
    elements.cartItems.innerHTML = `
      <div class="cart-empty">
        Tu carrito está vacío. Agrega productos para verlos aquí.
      </div>
    `;
    elements.cartSubtotal.textContent = formatPrice(0);
    updateCartBadge();
    saveCart();
    return;
  }

  elements.cartItems.innerHTML = state.cart
    .map((item) => {
      const product = products.find((entry) => entry.id === item.productId);
      if (!product) {
        return "";
      }

      return `
        <article class="cart-item">
          <img src="${product.image}" alt="${product.name}">
          <div>
            <h4>${product.name}</h4>
            <p>${formatPrice(product.price)} · ${product.size} · ${colorLabel(product.color)}</p>
            <div class="cart-item-actions">
              <div class="qty-controls">
                <button type="button" class="js-qty-decrease" data-product-id="${product.id}" aria-label="Disminuir cantidad">−</button>
                <strong>${item.quantity}</strong>
                <button type="button" class="js-qty-increase" data-product-id="${product.id}" aria-label="Aumentar cantidad">+</button>
              </div>
              <button type="button" class="remove-item js-remove-item" data-product-id="${product.id}">Eliminar</button>
            </div>
          </div>
        </article>
      `;
    })
    .join("");

  elements.cartSubtotal.textContent = formatPrice(cartSubtotal());
  updateCartBadge();
  saveCart();
}

function openCart() {
  elements.cartDrawer.classList.add("is-open");
  elements.cartDrawer.setAttribute("aria-hidden", "false");
  elements.cartOverlay.hidden = false;
}

function closeCart() {
  elements.cartDrawer.classList.remove("is-open");
  elements.cartDrawer.setAttribute("aria-hidden", "true");
  elements.cartOverlay.hidden = true;
}

function addToCart(productId) {
  const found = state.cart.find((item) => item.productId === productId);
  if (found) {
    found.quantity += 1;
  } else {
    state.cart.push({ productId, quantity: 1 });
  }
  renderCart();
  openCart();
}

function updateQuantity(productId, delta) {
  const item = state.cart.find((entry) => entry.productId === productId);
  if (!item) return;

  item.quantity += delta;
  if (item.quantity <= 0) {
    state.cart = state.cart.filter((entry) => entry.productId !== productId);
  }
  renderCart();
}

function removeItem(productId) {
  state.cart = state.cart.filter((entry) => entry.productId !== productId);
  renderCart();
}

function clearCart() {
  state.cart = [];
  renderCart();
}

function setActiveChip(buttons, predicate) {
  buttons.forEach((button) => {
    button.classList.toggle("is-active", predicate(button));
  });
}

function syncFiltersUI() {
  setActiveChip(document.querySelectorAll(".js-color-filter"), (button) => button.dataset.color === state.color);
  setActiveChip(document.querySelectorAll(".js-size-filter"), (button) => button.dataset.size === state.size);
  setActiveChip(document.querySelectorAll(".js-category-filter"), (button) => button.dataset.category === state.category);
}

function resetFilters() {
  state.search = "";
  state.category = "";
  state.color = "";
  state.size = "";
  state.sort = "newest";
  elements.searchInput.value = "";
  elements.sortSelect.value = "newest";
  syncFiltersUI();
  renderProducts();
}

elements.searchInput.addEventListener("input", (event) => {
  state.search = event.target.value.trim().toLowerCase();
  renderProducts();
});

elements.focusSearch.addEventListener("click", () => {
  elements.searchInput.focus();
});

elements.sortSelect.addEventListener("change", (event) => {
  state.sort = event.target.value;
  renderProducts();
});

document.addEventListener("click", (event) => {
  const target = event.target;

  if (target.closest(".js-add-to-cart")) {
    const button = target.closest(".js-add-to-cart");
    addToCart(Number(button.dataset.productId));
    return;
  }

  if (target.closest(".js-qty-increase")) {
    const button = target.closest(".js-qty-increase");
    updateQuantity(Number(button.dataset.productId), 1);
    return;
  }

  if (target.closest(".js-qty-decrease")) {
    const button = target.closest(".js-qty-decrease");
    updateQuantity(Number(button.dataset.productId), -1);
    return;
  }

  if (target.closest(".js-remove-item")) {
    const button = target.closest(".js-remove-item");
    removeItem(Number(button.dataset.productId));
    return;
  }

  if (target.closest(".js-color-filter")) {
    const button = target.closest(".js-color-filter");
    state.color = state.color === button.dataset.color ? "" : button.dataset.color;
    syncFiltersUI();
    renderProducts();
    return;
  }

  if (target.closest(".js-size-filter")) {
    const button = target.closest(".js-size-filter");
    state.size = state.size === button.dataset.size ? "" : button.dataset.size;
    syncFiltersUI();
    renderProducts();
    return;
  }

  if (target.closest(".js-category-filter")) {
    const button = target.closest(".js-category-filter");
    state.category = state.category === button.dataset.category ? "" : button.dataset.category;
    syncFiltersUI();
    renderProducts();
    document.getElementById("catalog-section").scrollIntoView({ behavior: "smooth", block: "start" });
    return;
  }

  if (target.closest("[data-remove-filter]")) {
    const button = target.closest("[data-remove-filter]");
    const key = button.dataset.removeFilter;
    state[key] = "";
    syncFiltersUI();
    renderProducts();
    return;
  }

  if (target.closest(".js-details")) {
    const button = target.closest(".js-details");
    const product = products.find((entry) => entry.id === Number(button.dataset.productId));
    if (!product) return;
    window.alert(
      `${product.name}\n${product.description}\nPrecio: ${formatPrice(product.price)}\nStock: ${product.stock}\n\nListo para conectarlo a Laravel.`
    );
  }
});

elements.clearFilters.addEventListener("click", resetFilters);
elements.cartToggle.addEventListener("click", openCart);
elements.closeCart.addEventListener("click", closeCart);
elements.cartOverlay.addEventListener("click", closeCart);
elements.clearCart.addEventListener("click", clearCart);

elements.checkoutButton.addEventListener("click", () => {
  if (state.cart.length === 0) {
    window.alert("Tu carrito está vacío.");
    return;
  }

  if (!isAuthenticated) {
    const loginUrl = window.__KATYLU_LOGIN_URL__ || "/login";
    window.location.href = `${loginUrl}?redirect=${encodeURIComponent(window.location.href)}`;
    return;
  }

  const shippingAddress = window.prompt("Dirección de envío (opcional):", "");
  const summary = state.cart.map((item) => ({
    product_id: item.productId,
    quantity: item.quantity
  }));

  elements.checkoutButton.disabled = true;
  elements.checkoutButton.textContent = "Procesando...";

  fetch(checkoutUrl, {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "Accept": "application/json",
      "X-CSRF-TOKEN": csrfToken
    },
    body: JSON.stringify({
      items: summary,
      shipping_address: shippingAddress || null,
      payment_method: "web"
    })
  })
    .then(async (response) => {
      const payload = await response.json().catch(() => ({}));
      if (!response.ok) {
        throw new Error(payload.message || "No se pudo registrar el pedido.");
      }
      return payload;
    })
    .then((payload) => {
      window.alert(`${payload.message}\nPedido #${payload.order_id}\nComprador: ${payload.buyer}\nTotal: ${formatPrice(payload.total)}`);
      clearCart();
      closeCart();
    })
    .catch((error) => {
      window.alert(error.message);
    })
    .finally(() => {
      elements.checkoutButton.disabled = false;
      elements.checkoutButton.textContent = "Finalizar pedido";
    });
});

renderCategoryCounts();
syncFiltersUI();
renderProducts();
renderCart();
