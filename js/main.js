/*
 * Tanisha Enterprise JavaScript
 *
 * This module powers the interactive behaviour of the Tanisha Enterprise
 * eCommerce website. It handles product loading, rendering, cart logic,
 * checkout flow and simple form interactions. Products and cart state
 * persist via localStorage.
 */

let products = [];
let cart = [];

/**
 * Initialise the application. Load products from localStorage or fetch
 * default data, then load the cart and update the cart counter.
 */
async function init() {
  // Load products from localStorage or fetch JSON
  const stored = localStorage.getItem('tanisha_products');
  if (stored) {
    try {
      products = JSON.parse(stored);
    } catch (e) {
      console.error('Error parsing stored products', e);
    }
  }
  if (!products || products.length === 0) {
    try {
      const resp = await fetch('data/products.json');
      products = await resp.json();
      localStorage.setItem('tanisha_products', JSON.stringify(products));
    } catch (err) {
      console.error('Failed to load product data:', err);
      products = [];
    }
  }
  // Load cart
  try {
    cart = JSON.parse(localStorage.getItem('tanisha_cart') || '[]');
  } catch (e) {
    cart = [];
  }
  updateCartCount();
}

/** Persist cart state to localStorage. */
function saveCart() {
  localStorage.setItem('tanisha_cart', JSON.stringify(cart));
}

/** Update cart count displayed in navigation bar. */
function updateCartCount() {
  const countElem = document.querySelector('.cart-count');
  if (!countElem) return;
  const total = cart.reduce((sum, item) => sum + item.quantity, 0);
  countElem.textContent = total;
}

/** Render best selling products on the home page. */
function renderBestSelling() {
  const container = document.querySelector('.best-selling-grid');
  if (!container) return;
  container.innerHTML = '';
  // predetermined best selling IDs
  const bestIds = [1, 15, 23, 29];
  const bestProducts = products.filter(p => bestIds.includes(p.id));
  bestProducts.forEach(product => {
    const card = document.createElement('div');
    card.className = 'product-card';
    card.innerHTML = `
      <img src="${product.image}" alt="${product.name}" onerror="this.src='images/products/product-placeholder.png'">
      <div class="product-info">
        <h4>${product.name}</h4>
        <div class="price"><span class="old-price">৳${product.oldPrice}</span>৳${product.price}</div>
        <a href="product-details.html?id=${product.id}" class="btn btn-accent">View Details</a>
      </div>
    `;
    container.appendChild(card);
  });
}

/** Render all products for products page, filtering by selected category if specified. */
function renderProductsPage() {
  const grid = document.querySelector('.listing-grid') || document.querySelector('.product-grid');
  if (!grid) return;
  grid.innerHTML = '';
  // Show skeletons
  const skeletonCount = Math.min(6, products.length);
  for (let i = 0; i < skeletonCount; i++) {
    const skel = document.createElement('div');
    skel.className = 'product-card skeleton';
    skel.style.height = '280px';
    grid.appendChild(skel);
  }
  setTimeout(() => {
    grid.innerHTML = '';
    // Determine category filter
    let category = 'all';
    const select = document.getElementById('category-filter');
    if (select) {
      category = select.value;
    }
    // If category is all, show all; else filter
    let filtered = products;
    if (category && category !== 'all') {
      filtered = products.filter(p => p.category === category);
    }
    // Also handle URL hash (#category)
    const hash = decodeURIComponent(window.location.hash.replace('#', ''));
    if (hash && hash.length > 0) {
      filtered = products.filter(p => p.category.toLowerCase() === hash.toLowerCase());
      if (select) select.value = hash;
    }
    filtered.forEach(prod => {
      const card = document.createElement('div');
      card.className = 'product-card';
      card.innerHTML = `
        <img src="${prod.image}" alt="${prod.name}" onerror="this.src='images/products/product-placeholder.png'">
        <div class="product-info">
          <h4>${prod.name}</h4>
          <div class="price"><span class="old-price">৳${prod.oldPrice}</span>৳${prod.price}</div>
          <a href="product-details.html?id=${prod.id}" class="btn btn-accent">View Details</a>
        </div>
      `;
      grid.appendChild(card);
    });
  }, 500);
}

/** Get query parameters from current URL. */
function getQueryParams() {
  const params = {};
  const qs = window.location.search.substring(1);
  const pairs = qs.split('&');
  for (const pair of pairs) {
    if (!pair) continue;
    const [key, value] = pair.split('=');
    params[decodeURIComponent(key)] = decodeURIComponent(value || '');
  }
  return params;
}

/** Render product details page. */
function renderProductDetails() {
  const params = getQueryParams();
  const id = parseInt(params.id);
  const container = document.querySelector('.product-details');
  if (!container) return;
  const product = products.find(p => p.id === id);
  if (!product) {
    container.innerHTML = '<p>Product not found.</p>';
    return;
  }
  let quantity = 1;
    container.innerHTML = `
    <div class="product-details-image">
      <img src="${product.image}" alt="${product.name}" onerror="this.src='images/products/product-placeholder.png'">
    </div>
    <div class="product-details-info">
      <h2>${product.name}</h2>
      <div class="price"><span class="old-price">৳${product.oldPrice}</span>৳${product.price}</div>
      <p>${product.description}</p>
      <div class="quantity-input">
        <button type="button" id="decrease-qty">-</button>
        <span id="product-qty">1</span>
        <button type="button" id="increase-qty">+</button>
      </div>
      <button id="add-to-cart" class="btn btn-primary" style="margin-top:1.5rem;">Add to Cart</button>
    </div>
  `;
  const qtySpan = document.getElementById('product-qty');
  document.getElementById('increase-qty').addEventListener('click', () => {
    quantity++;
    qtySpan.textContent = quantity;
  });
  document.getElementById('decrease-qty').addEventListener('click', () => {
    if (quantity > 1) {
      quantity--;
      qtySpan.textContent = quantity;
    }
  });
  document.getElementById('add-to-cart').addEventListener('click', () => {
    addToCart(product.id, quantity);
    alert('Added to cart!');
  });
}

/** Add a product to the cart. If it exists, increment quantity. */
function addToCart(productId, qty) {
  const existing = cart.find(item => item.id === productId);
  if (existing) {
    existing.quantity += qty;
  } else {
    cart.push({ id: productId, quantity: qty });
  }
  saveCart();
  updateCartCount();
}

/** Render the cart page. */
function renderCartPage() {
  const tbody = document.querySelector('.cart-items');
  const totalElem = document.querySelector('.total-price');
  if (!tbody || !totalElem) return;
  tbody.innerHTML = '';
  let total = 0;
  cart.forEach(item => {
    const prod = products.find(p => p.id === item.id);
    if (!prod) return;
    const subtotal = prod.price * item.quantity;
    total += subtotal;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>
        <div class="cart-item">
          <img src="${prod.image}" alt="${prod.name}" onerror="this.src='images/products/product-placeholder.png'">
          <span>${prod.name}</span>
        </div>
      </td>
      <td>৳${prod.price}</td>
      <td>
        <div class="quantity-input">
          <button type="button" class="decrease-qty" data-id="${prod.id}">-</button>
          <span>${item.quantity}</span>
          <button type="button" class="increase-qty" data-id="${prod.id}">+</button>
        </div>
      </td>
      <td>৳${subtotal}</td>
      <td><button type="button" class="remove-item" data-id="${prod.id}">Remove</button></td>
    `;
    tbody.appendChild(tr);
  });
  totalElem.textContent = `৳${total}`;
  // attach listeners
  tbody.querySelectorAll('.increase-qty').forEach(btn => {
    btn.addEventListener('click', e => {
      const id = parseInt(e.currentTarget.dataset.id);
      changeCartQuantity(id, 1);
    });
  });
  tbody.querySelectorAll('.decrease-qty').forEach(btn => {
    btn.addEventListener('click', e => {
      const id = parseInt(e.currentTarget.dataset.id);
      changeCartQuantity(id, -1);
    });
  });
  tbody.querySelectorAll('.remove-item').forEach(btn => {
    btn.addEventListener('click', e => {
      const id = parseInt(e.currentTarget.dataset.id);
      removeFromCart(id);
    });
  });
}

/** Change quantity for a cart item. If quantity falls to zero, remove it. */
function changeCartQuantity(productId, delta) {
  const item = cart.find(ci => ci.id === productId);
  if (!item) return;
  item.quantity += delta;
  if (item.quantity <= 0) {
    cart = cart.filter(ci => ci.id !== productId);
  }
  saveCart();
  renderCartPage();
  updateCartCount();
}

/** Remove item from cart completely. */
function removeFromCart(productId) {
  cart = cart.filter(ci => ci.id !== productId);
  saveCart();
  renderCartPage();
  updateCartCount();
}

/** Render the checkout page summary and handle order submission. */
function renderCheckoutPage() {
  const orderItemsElem = document.querySelector('.order-items');
  const totalElem = document.querySelector('.order-total');
  const form = document.getElementById('checkout-form');
  if (!orderItemsElem || !totalElem || !form) return;
  orderItemsElem.innerHTML = '';
  let total = 0;
  cart.forEach(item => {
    const prod = products.find(p => p.id === item.id);
    if (!prod) return;
    const li = document.createElement('li');
    li.textContent = `${prod.name} x ${item.quantity} – ৳${prod.price * item.quantity}`;
    orderItemsElem.appendChild(li);
    total += prod.price * item.quantity;
  });
  totalElem.textContent = `৳${total}`;
  form.addEventListener('submit', e => {
    e.preventDefault();
    // we could send order to server here
    alert('Thank you! Your order has been placed.');
    cart = [];
    saveCart();
    updateCartCount();
    window.location.href = 'index.html';
  });
}

/** Handle newsletter form submission. */
function handleNewsletter() {
  const form = document.getElementById('newsletter-form');
  if (!form) return;
  form.addEventListener('submit', e => {
    e.preventDefault();
    alert('Thank you for subscribing to our newsletter!');
    form.reset();
  });
}

/** Handle contact form submission on contact page. */
function handleContactForm() {
  const form = document.getElementById('contact-form');
  if (!form) return;
  form.addEventListener('submit', e => {
    e.preventDefault();
    alert('Thank you for your message. We will get back to you soon.');
    form.reset();
  });
}

/** Main entry point after DOM is ready. */
document.addEventListener('DOMContentLoaded', async () => {
  await init();
  const pageId = document.body.id;
  handleNewsletter();
  switch (pageId) {
    case 'homePage':
      renderBestSelling();
      break;
    case 'productsPage':
      // populate listing
      renderProductsPage();
      // filter change
      const select = document.getElementById('category-filter');
      if (select) {
        select.addEventListener('change', () => {
          // remove hash to avoid overriding selection
          history.replaceState(null, '', window.location.pathname);
          renderProductsPage();
        });
      }
      // filter by hash on load
      window.addEventListener('hashchange', renderProductsPage);
      break;
    case 'productDetailsPage':
      renderProductDetails();
      break;
    case 'cartPage':
      renderCartPage();
      break;
    case 'checkoutPage':
      renderCheckoutPage();
      break;
    case 'contactPage':
      handleContactForm();
      break;
    default:
      break;
  }
});