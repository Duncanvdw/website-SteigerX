'use strict';

// ─── PRODUCTCATALOGUS ──────────────────────────────────────────────────────────
const PRODUCTS = {
  1:  { naam:"Basic 75×190 — 6,2m Gevelsteiger",         prijs:159900, img:"https://cdn.webshopapp.com/shops/126280/files/439305933/400x400x2/rolsteiger-basic-75x190-62m-werkhoogte-tegen-de-ge.jpg" },
  2:  { naam:"Basic 90×190 — 6,2m Gevelsteiger",         prijs:165000, img:"https://cdn.webshopapp.com/shops/126280/files/439311412/400x400x2/rolsteiger-basic-90x190-62m-werkhoogte-tegen-de-ge.jpg" },
  3:  { naam:"Basic 75×250 — 6,2m Gevelsteiger",         prijs:169900, img:"https://cdn.webshopapp.com/shops/126280/files/439308062/400x400x2/rolsteiger-basic-75x250-62m-werkhoogte-tegen-de-ge.jpg" },
  4:  { naam:"Basic 90×250 — 6,2m Gevelsteiger",         prijs:175000, img:"https://cdn.webshopapp.com/shops/126280/files/439311686/400x400x2/rolsteiger-basic-90x250-62m-werkhoogte-tegen-de-ge.jpg" },
  5:  { naam:"Basic 75×190 — 8,2m Gevelsteiger",         prijs:209900, img:"https://cdn.webshopapp.com/shops/126280/files/439306005/400x400x2/rolsteiger-basic-75x190-82m-werkhoogte-tegen-de-ge.jpg" },
  6:  { naam:"Original 75×190 — 4,2m Gevelsteiger",      prijs:109900, img:"https://cdn.webshopapp.com/shops/126280/files/449279808/400x400x2/rolsteiger-original-75x190-42m-werkhoogte-tegen-de.jpg" },
  7:  { naam:"Original 90×190 — 4,2m Gevelsteiger",      prijs:115000, img:"https://cdn.webshopapp.com/shops/126280/files/449276496/400x400x2/rolsteiger-original-90x190-42m-werkhoogte-tegen-de.jpg" },
  8:  { naam:"Original 75×250 — 4,2m Gevelsteiger",      prijs:119900, img:"https://cdn.webshopapp.com/shops/126280/files/449279912/400x400x2/rolsteiger-original-75x250-42m-werkhoogte-tegen-de.jpg" },
  9:  { naam:"Original 90×250 — 6,2m Gevelsteiger",      prijs:195000, img:"https://cdn.webshopapp.com/shops/126280/files/449276991/400x400x2/rolsteiger-original-90x250-62m-werkhoogte-tegen-de.jpg" },
  10: { naam:"Original 90×305 — 6,2m Gevelsteiger",      prijs:205000, img:"https://cdn.webshopapp.com/shops/126280/files/449277068/400x400x2/rolsteiger-original-90x305-62m-werkhoogte-tegen-de.jpg" },
  11: { naam:"Professional 75×190 — 4,2m Gevelsteiger",  prijs:109900, img:"https://cdn.webshopapp.com/shops/126280/files/449305714/400x400x2/rolsteiger-professional-75x190-42m-werkhoogte-tege.jpg" },
  12: { naam:"Professional 90×190 — 4,2m Gevelsteiger",  prijs:115000, img:"https://cdn.webshopapp.com/shops/126280/files/449307213/400x400x2/rolsteiger-professional-90x190-42m-werkhoogte-tege.jpg" },
  13: { naam:"Professional 75×250 — 4,2m Gevelsteiger",  prijs:119900, img:"https://cdn.webshopapp.com/shops/126280/files/449305785/400x400x2/rolsteiger-professional-75x250-42m-werkhoogte-tege.jpg" },
  14: { naam:"Professional 90×250 — 5,2m Gevelsteiger",  prijs:165000, img:"https://cdn.webshopapp.com/shops/126280/files/449307266/400x400x2/rolsteiger-professional-90x250-52m-werkhoogte-tege.jpg" },
  15: { naam:"Professional 90×250 — 6,2m Gevelsteiger",  prijs:199900, img:"https://cdn.webshopapp.com/shops/126280/files/449307312/400x400x2/rolsteiger-professional-90x250-62m-werkhoogte-tege.jpg" },
  16: { naam:"Professional 135×250 — 6,2m Gevelsteiger", prijs:225000, img:"https://cdn.webshopapp.com/shops/126280/files/449305293/400x400x2/rolsteiger-professional-135x250-62m-werkhoogte-teg.jpg" },
  17: { naam:"Professional 135×305 — 5,2m Gevelsteiger", prijs:179900, img:"https://cdn.webshopapp.com/shops/126280/files/449305401/400x400x2/rolsteiger-professional-135x305-52m-werkhoogte-teg.jpg" },
  18: { naam:"Original 75×190 — 4,2m Vrijstaand",        prijs:125000, img:"https://cdn.webshopapp.com/shops/126280/files/449272121/400x400x2/rolsteiger-original-75x190-42m-werkhoogte-vrijstaa.jpg" },
  19: { naam:"Original 90×190 — 4,2m Vrijstaand",        prijs:129900, img:"https://cdn.webshopapp.com/shops/126280/files/449272657/400x400x2/rolsteiger-original-90x190-42m-werkhoogte-vrijstaa.jpg" },
  20: { naam:"Original 75×250 — 4,2m Vrijstaand",        prijs:135000, img:"https://cdn.webshopapp.com/shops/126280/files/449272213/400x400x2/rolsteiger-original-75x250-42m-werkhoogte-vrijstaa.jpg" },
  21: { naam:"Original 90×250 — 4,2m Vrijstaand",        prijs:139900, img:"https://cdn.webshopapp.com/shops/126280/files/449272731/400x400x2/rolsteiger-original-90x250-42m-werkhoogte-vrijstaa.jpg" },
  22: { naam:"Original 75×305 — 4,2m Vrijstaand",        prijs:145000, img:"https://cdn.webshopapp.com/shops/126280/files/449272311/400x400x2/rolsteiger-original-75x305-42m-werkhoogte-vrijstaa.jpg" },
  23: { naam:"Original 135×190 — 4,2m Vrijstaand",       prijs:155000, img:"https://cdn.webshopapp.com/shops/126280/files/449273314/400x400x2/rolsteiger-original-135x190-42m-werkhoogte-vrijsta.jpg" },
  24: { naam:"Original 75×190 — 5,2m Vrijstaand",        prijs:169900, img:"https://cdn.webshopapp.com/shops/126280/files/449272127/400x400x2/rolsteiger-original-75x190-52m-werkhoogte-vrijstaa.jpg" },
  25: { naam:"Original 90×305 — 5,2m Vrijstaand",        prijs:209900, img:"https://cdn.webshopapp.com/shops/126280/files/449272958/400x400x2/rolsteiger-original-90x305-52m-werkhoogte-vrijstaa.jpg" },
  26: { naam:"Professional 75×190 — 4,2m Vrijstaand",    prijs:125000, img:"https://cdn.webshopapp.com/shops/126280/files/449305507/400x400x2/rolsteiger-professional-75x190-42m-werkhoogte-vrij.jpg" },
  27: { naam:"Professional 90×190 — 4,2m Vrijstaand",    prijs:129900, img:"https://cdn.webshopapp.com/shops/126280/files/449306918/400x400x2/rolsteiger-professional-90x190-42m-werkhoogte-vrij.jpg" },
  28: { naam:"Professional 75×250 — 4,2m Vrijstaand",    prijs:135000, img:"https://cdn.webshopapp.com/shops/126280/files/449305586/400x400x2/rolsteiger-professional-75x250-42m-werkhoogte-vrij.jpg" },
  29: { naam:"Professional 90×250 — 4,2m Vrijstaand",    prijs:139900, img:"https://cdn.webshopapp.com/shops/126280/files/449306932/400x400x2/rolsteiger-professional-90x250-42m-werkhoogte-vrij.jpg" },
  30: { naam:"Professional 75×305 — 4,2m Vrijstaand",    prijs:145000, img:"https://cdn.webshopapp.com/shops/126280/files/449305642/400x400x2/rolsteiger-professional-75x305-42m-werkhoogte-vrij.jpg" },
  31: { naam:"Professional 75×190 — 5,2m Vrijstaand",    prijs:169900, img:"https://cdn.webshopapp.com/shops/126280/files/449305517/400x400x2/rolsteiger-professional-75x190-52m-werkhoogte-vrij.jpg" },
  32: { naam:"Professional 135×250 — 5,2m Vrijstaand",   prijs:195000, img:"https://cdn.webshopapp.com/shops/126280/files/449305003/400x400x2/rolsteiger-professional-135x250-52m-werkhoogte-vri.jpg" }
};

// ─── CART STORAGE ─────────────────────────────────────────────────────────────
function getCart() {
  try { return JSON.parse(localStorage.getItem('sx_cart') || '{}'); }
  catch { return {}; }
}
function saveCart(cart) {
  localStorage.setItem('sx_cart', JSON.stringify(cart));
}
function addToCart(id) {
  id = String(id);
  const cart = getCart();
  cart[id] = (cart[id] || 0) + 1;
  saveCart(cart);
  updateCartUI();
  openCartDrawer();
  showAddedFeedback(id);
}
function removeFromCart(id) {
  id = String(id);
  const cart = getCart();
  delete cart[id];
  saveCart(cart);
  updateCartUI();
}
function setQty(id, qty) {
  id = String(id);
  const cart = getCart();
  if (qty <= 0) delete cart[id];
  else cart[id] = qty;
  saveCart(cart);
  updateCartUI();
}
function clearCart() {
  localStorage.removeItem('sx_cart');
  updateCartUI();
}

// ─── BEREKENINGEN ─────────────────────────────────────────────────────────────
function getCartTotal() {
  const cart = getCart();
  return Object.entries(cart).reduce((sum, [id, qty]) => {
    const p = PRODUCTS[id];
    return sum + (p ? p.prijs * qty : 0);
  }, 0);
}
function getCartCount() {
  const cart = getCart();
  return Object.values(cart).reduce((sum, qty) => sum + qty, 0);
}

// ─── FORMATTERING ─────────────────────────────────────────────────────────────
function formatEur(cents) {
  return '€\u202f' + (cents / 100).toLocaleString('nl-NL', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
}

// ─── UI UPDATES ───────────────────────────────────────────────────────────────
function updateCartUI() {
  const count = getCartCount();
  document.querySelectorAll('.cart-badge').forEach(b => {
    b.textContent = count;
    b.style.display = count > 0 ? 'flex' : 'none';
  });
  renderCartDrawer();
}

function renderCartDrawer() {
  const list    = document.getElementById('cart-items-list');
  const footer  = document.getElementById('cart-footer');
  const empty   = document.getElementById('cart-empty');
  if (!list) return;

  const cart    = getCart();
  const entries = Object.entries(cart).filter(([id]) => PRODUCTS[id]);

  if (entries.length === 0) {
    list.innerHTML = '';
    if (empty)  empty.style.display  = 'flex';
    if (footer) footer.style.display = 'none';
    return;
  }

  if (empty)  empty.style.display  = 'none';
  if (footer) footer.style.display = 'block';

  list.innerHTML = entries.map(([id, qty]) => {
    const p         = PRODUCTS[id];
    const lineTotal = p.prijs * qty;
    return `
      <div class="cart-item" data-id="${id}">
        <img src="${p.img}" alt="${p.naam}" class="cart-item-img" loading="lazy" />
        <div class="cart-item-info">
          <div class="cart-item-name">Euroscaffold ${p.naam}</div>
          <div class="cart-item-price">${formatEur(p.prijs)} <span class="cart-excl">excl. btw</span></div>
          <div class="cart-item-qty-row">
            <button class="qty-btn" onclick="setQty(${id},${qty - 1})" aria-label="Minder">−</button>
            <span class="qty-val">${qty}</span>
            <button class="qty-btn" onclick="setQty(${id},${qty + 1})" aria-label="Meer">+</button>
            <button class="cart-remove-btn" onclick="removeFromCart(${id})">Verwijderen</button>
          </div>
        </div>
        <div class="cart-item-linetotal">${formatEur(lineTotal)}</div>
      </div>`;
  }).join('');

  const exclBtw  = getCartTotal();
  const btw      = Math.round(exclBtw * 0.21);
  const inclBtw  = exclBtw + btw;

  const totaalEl = document.getElementById('cart-totaal');
  if (totaalEl) {
    totaalEl.innerHTML = `
      <div class="cart-row-sub"><span>Subtotaal excl. btw</span><span>${formatEur(exclBtw)}</span></div>
      <div class="cart-row-sub"><span>BTW 21%</span><span>${formatEur(btw)}</span></div>
      <div class="cart-row-total"><span>Totaal incl. btw</span><span>${formatEur(inclBtw)}</span></div>`;
  }
}

// ─── DRAWER ───────────────────────────────────────────────────────────────────
function openCartDrawer() {
  document.getElementById('cart-drawer')?.classList.add('open');
  document.getElementById('cart-overlay')?.classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeCartDrawer() {
  document.getElementById('cart-drawer')?.classList.remove('open');
  document.getElementById('cart-overlay')?.classList.remove('open');
  document.body.style.overflow = '';
}

// ─── FEEDBACK BUTTON ──────────────────────────────────────────────────────────
function showAddedFeedback(id) {
  const btn = document.querySelector(`.pc[data-id="${id}"] .pc-btn`);
  if (!btn) return;
  const orig = btn.innerHTML;
  btn.innerHTML = 'Toegevoegd ✓';
  btn.classList.add('pc-btn--added');
  setTimeout(() => { btn.innerHTML = orig; btn.classList.remove('pc-btn--added'); }, 1600);
}

// ─── INITIALISATIE ────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  updateCartUI();

  // Product knoppen overnemen (event delegation)
  document.addEventListener('click', e => {
    const btn = e.target.closest('.pc-btn');
    if (!btn) return;
    const pc = btn.closest('.pc');
    if (!pc || !pc.dataset.id) return;
    addToCart(parseInt(pc.dataset.id));
  });

  // Drawer sluiten
  document.getElementById('cart-overlay')?.addEventListener('click', closeCartDrawer);
  document.getElementById('cart-close-btn')?.addEventListener('click', closeCartDrawer);
  document.getElementById('cart-nav-btn')?.addEventListener('click', openCartDrawer);

  // ESC sluit drawer
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCartDrawer(); });
});
