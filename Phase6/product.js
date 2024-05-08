// Get the parent element of the dropdown items
const dropdown = document.querySelector('.dropdown-menu');

// Utility function to add URL parameters cleanly
function addURLParameter(url, key, value) {
  const urlObject = new URL(url);
  urlObject.searchParams.set(key, value);
  return urlObject.toString();
}

// Event listener using event delegation
dropdown.addEventListener('click', (event) => {
  const item = event.target.closest('.dropdown-item');
  if (item) {
    // Save the filter parameter in local storage
    const filter = item.dataset.filter;
    localStorage.setItem('filter', filter);

    // Redirect the user to the home page with a parameter indicating the redirection
    const newUrl = addURLParameter('../index.php', 'redirected', 'true');
    window.location.href = newUrl;
  }
});



// Get all "Add to Cart" buttons and attach event listeners
document.addEventListener('DOMContentLoaded', function() {
  const addToCartButtons = document.querySelectorAll('.btn-outline-secondary');
  const shoppingList = document.querySelector('.list-group');
  const clearCartButton = document.querySelector('.btn-clear-cart');
  let shoppingCart = {};

  // Load shopping cart from localStorage
  function loadShoppingCart() {
    const storedShoppingCart = localStorage.getItem('shoppingCart');
    if (storedShoppingCart) {
      shoppingCart = JSON.parse(storedShoppingCart);
      updateShoppingCartUI();
    }
  }

  // Update UI of the shopping cart
  function updateShoppingCartUI() {
    shoppingList.innerHTML = "";
    let newTotalPrice = 0;

    Object.keys(shoppingCart).forEach(productName => {
      const product = shoppingCart[productName];
      const listItem = createListItem(productName, product);
      shoppingList.appendChild(listItem);
      newTotalPrice += product.price * product.quantity;
    });

    document.querySelector('.total-price').textContent = `Total: $${newTotalPrice.toFixed(2)}`;
    localStorage.setItem('shoppingCart', JSON.stringify(shoppingCart));
  }

  // Create list item for each product
  function createListItem(productName, product) {
    const listItem = document.createElement('li');
    listItem.className = 'list-group-item d-flex justify-content-between align-items-center';

    const nameSpan = document.createElement('span');
    nameSpan.textContent = productName;
    nameSpan.className = 'mr-1 flex-grow-1 fw-semibold fst-italic';

    const quantityInput = document.createElement('input');
    quantityInput.type = 'number';
    quantityInput.className = 'form-control';
    quantityInput.value = product.quantity;
    quantityInput.min = 1;
    quantityInput.addEventListener('change', function() {
      updateProductQuantity(productName, quantityInput.value);
    });

    const priceSpan = document.createElement('span');
    priceSpan.textContent = `$${(product.price * product.quantity).toFixed(2)}`;

    const removeButton = document.createElement('button');
    removeButton.innerHTML = '&times;';
    removeButton.className = 'btn btn-danger btn-sm';
    removeButton.onclick = () => removeProduct(productName);

    listItem.appendChild(nameSpan);
    listItem.appendChild(quantityInput);
    listItem.appendChild(priceSpan);
    listItem.appendChild(removeButton);

    return listItem;
  }

  // Update product quantity
  function updateProductQuantity(productName, quantity) {
    if (quantity > 0) {
      shoppingCart[productName].quantity = parseInt(quantity, 10);
    } else {
      delete shoppingCart[productName];
    }
    updateShoppingCartUI();
  }

  // Remove product from cart
  function removeProduct(productName) {
    delete shoppingCart[productName];
    updateShoppingCartUI();
  }

  // Add to cart function
  function addToCart(productName, productPrice) {
    if (shoppingCart[productName]) {
      shoppingCart[productName].quantity++;
    } else {
      shoppingCart[productName] = { price: parseFloat(productPrice), quantity: 1 };
    }
    updateShoppingCartUI();
  }

  // Event listeners
  addToCartButtons.forEach(button => {
    button.addEventListener('click', () => {
      const productName = button.closest('.card').querySelector('h1').textContent;
      const productPrice = button.dataset.price;
      addToCart(productName, productPrice);
    });
  });

  clearCartButton.addEventListener('click', () => {
    shoppingCart = {};
    updateShoppingCartUI();
  });

  loadShoppingCart();
});

