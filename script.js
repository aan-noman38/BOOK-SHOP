let books = [];
let cart = {};
let couponApplied = false;
const $ = (selector) => document.querySelector(selector);

async function loadBooks() {
  try {
    const response = await fetch('books.json');
    books = await response.json();
    renderBooks();
  } catch (error) {
    $('#book-list').innerHTML = '<p>Could not load book list. Please run through a local server.</p>';
  }
}

function renderBooks() {
  $('#book-list').innerHTML = books.map(book => `
    <article class="book-card">
      <div class="cover ${book.cover}">${book.title}</div>
      <h3>${book.title}</h3><p class="author">by ${book.author}</p>
      <p class="description">${book.description}</p>
      <div class="card-bottom"><span class="price">৳${book.price}</span>
      <button class="add-btn" onclick="addToCart(${book.id})">Add to order</button></div>
    </article>`).join('');
}

function addToCart(id) {
  cart[id] = (cart[id] || 0) + 1;
  renderCart();
}

function changeQty(id, delta) {
  cart[id] = (cart[id] || 0) + delta;
  if (cart[id] <= 0) delete cart[id];
  renderCart();
}

function removeItem(id) {
  delete cart[id];
  renderCart();
}

function calculate() {
  const subtotal = books.reduce((sum, book) => sum + book.price * (cart[book.id] || 0), 0);
  const discount = couponApplied ? Math.round(subtotal * 0.05) : 0;
  return {subtotal, discount, total: subtotal - discount};
}

function renderCart() {
  const selected = books.filter(book => cart[book.id]);
  if (!selected.length) {
    $('#cart-items').innerHTML = '<p class="muted">Your cart is empty. Add a book above.</p>';
  } else {
    $('#cart-items').innerHTML = selected.map(book => `
      <div class="cart-line"><div><strong>${book.title}</strong><small>৳${book.price} each</small></div>
      <div class="quantity"><button onclick="changeQty(${book.id},-1)" aria-label="Decrease">−</button><span>${cart[book.id]}</span><button onclick="changeQty(${book.id},1)" aria-label="Increase">+</button><button class="remove" onclick="removeItem(${book.id})">×</button></div></div>`).join('');
  }
  const {subtotal,discount,total} = calculate();
  $('#subtotal').textContent = `৳${subtotal}`;
  $('#discount').textContent = `−৳${discount}`;
  $('#total').textContent = `৳${total}`;
}

$('#apply-coupon').addEventListener('click', () => {
  const code = $('#coupon').value.trim().toUpperCase();
  couponApplied = code === 'DREAM5';
  $('#coupon-msg').textContent = couponApplied ? 'Coupon applied! You got 5% discount.' : 'Invalid coupon. Try DREAM5.';
  $('#coupon-msg').style.color = couponApplied ? 'var(--green)' : '#b34332';
  renderCart();
});

$('#order-form').addEventListener('submit', async (event) => {
  event.preventDefault();
  const message = $('#order-message');
  if (!Object.keys(cart).length) {
    message.textContent = 'Please add at least one book to your order.';
    message.style.color = '#b34332';
    return;
  }
  const formData = new FormData(event.target);
  const customer = Object.fromEntries(formData.entries());
  const totals = calculate();
  const order = {
    customer,
    items: books.filter(book => cart[book.id]).map(book => ({id:book.id,title:book.title,price:book.price,quantity:cart[book.id]})),
    coupon: couponApplied ? 'DREAM5' : '',
    subtotal: totals.subtotal,
    discount: totals.discount,
    total: totals.total
  };
  try {
    const response = await fetch('order.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(order)
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || 'Order could not be saved');
    message.style.color = 'var(--green)';
    message.textContent = `Order confirmed! Your order ID is ${result.orderId}.`;
    cart = {}; couponApplied = false; $('#coupon').value = ''; $('#coupon-msg').textContent = '';
    renderCart(); event.target.reset();
  } catch (error) {
    message.style.color = '#b34332';
    message.textContent = error.message + ' (Run this project using PHP/XAMPP.)';
  }
});

loadBooks();
renderCart();
