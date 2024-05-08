// Get all links in the dropdown menu
const categoryLinks = document.querySelectorAll('.dropdown-item');

categoryLinks.forEach((link) => {
  link.addEventListener('click', (event) => {
    const category = event.target.dataset.category;

    // Filter the products based on the selected category
    const products = document.querySelectorAll('.card');
    products.forEach((product) => {
      const productCategory = product.dataset.category;
      if (productCategory === category || category === 'all') {
        product.classList.remove('d-none');
      } else {
        product.classList.add('d-none');
      }
    });
  });
});



// DOM Elements
const addToCartButtons = document.querySelectorAll('.btn-primary');
const shoppingList = document.querySelector('.list-group');
const totalPriceElement = document.querySelector('.total-price');
const clearCartButton = document.querySelector('.btn-clear-cart');

// Shopping Cart
var shoppingCart = {};

// Load shopping cart from localStorage
window.addEventListener('load', () => {
  const storedShoppingCart = localStorage.getItem('shoppingCart');
  if (storedShoppingCart) {
    shoppingCart = JSON.parse(storedShoppingCart);
    renderShoppingCart();
  }
});

// Add to Cart Event Listeners
addToCartButtons.forEach(button => {
  button.addEventListener('click', event => {
    const card = event.target.closest('.card');
    const productName = card.querySelector('.card-title').textContent;
    const productPrice = parseInt(event.target.dataset.price);
    addProductToCart(productName, productPrice);
    saveCart();
  });
});

// Function to add/update product in the cart
function addProductToCart(productName, productPrice) {
  if (shoppingCart[productName]) {
    shoppingCart[productName].quantity++;
    shoppingCart[productName].price += productPrice;
  } else {
    shoppingCart[productName] = { quantity: 1, price: productPrice };
  }
  renderShoppingCart();
}

// Render the shopping cart
function renderShoppingCart() {
  shoppingList.innerHTML = "";
  let newTotalPrice = 0;

  Object.keys(shoppingCart).forEach(productName => {
    const product = shoppingCart[productName];
    const listItem = createCartItem(productName, product);
    shoppingList.appendChild(listItem);
    newTotalPrice += product.price;
  });

  totalPriceElement.textContent = `Total: $${newTotalPrice}`;
}

// Create cart item element
function createCartItem(productName, product) {
  const listItem = document.createElement('li');
  listItem.className = 'list-group-item d-flex justify-content-between align-items-center';

  listItem.innerHTML = `
    <div class="d-flex align-items-center">
      <span class="mr-1 flex-grow-1 fw-semibold fst-italic">${productName}</span>
      <input type="number" class="offset-md-1 form-control" value="${product.quantity}">
    </div>
    <span class="badge badge-danger badge-pill">&times;</span>
  `;

  const quantityInput = listItem.querySelector('input[type="number"]');
  const removeButton = listItem.querySelector('span.badge');

  quantityInput.addEventListener('input', () => updateQuantity(productName, quantityInput.value));
  removeButton.addEventListener('click', () => removeProduct(productName));

  return listItem;
}

// Update product quantity
function updateQuantity(productName, newQuantity) {
  newQuantity = parseInt(newQuantity);
  if (newQuantity > 0) {
    const pricePerUnit = shoppingCart[productName].price / shoppingCart[productName].quantity;
    shoppingCart[productName].quantity = newQuantity;
    shoppingCart[productName].price = pricePerUnit * newQuantity;
  } else {
    removeProduct(productName);
  }
  renderShoppingCart();
  saveCart();
}

// Remove product from cart
function removeProduct(productName) {
  delete shoppingCart[productName];
  renderShoppingCart();
  saveCart();
}

// Save cart to localStorage
function saveCart() {
  localStorage.setItem('shoppingCart', JSON.stringify(shoppingCart));
}

// Clear Cart Button Event
clearCartButton.addEventListener('click', () => {
  shoppingCart = {};
  renderShoppingCart();
  saveCart();
});

// Load Filter Settings
window.addEventListener('load', function() {
  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('redirected') === 'true') {
    applyFilter();
  }
});

function applyFilter() {
  const filter = localStorage.getItem('filter');
  const products = document.querySelectorAll('.card');
  products.forEach(product => {
    const category = product.dataset.category;
    product.classList.toggle('d-none', !(category === filter || filter === 'all'));
  });
}