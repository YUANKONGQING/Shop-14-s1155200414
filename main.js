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



// Get all "Add to Cart" buttons
const addToCartButtons = document.querySelectorAll('.btn-primary');

// Create an empty object to store the products in the shopping cart
var shoppingCart = {};
window.addEventListener('load', () => {
  const storedShoppingCart = localStorage.getItem('shoppingCart');
  if (storedShoppingCart) {
    shoppingCart = JSON.parse(storedShoppingCart);
    updateShoppingCart();
  }
});

// Add event listener to each "Add to Cart" button
addToCartButtons.forEach((button) => {
  button.addEventListener('click', (event) => {
    // Get the product name, price, and quantity from the product card
    const productName = event.target.parentElement.parentElement.parentElement.querySelector('.card-title').textContent;
    const productPrice = parseInt(event.target.dataset.price);
    const productQuantity = 1;

    // If the product is already in the shopping cart, increment its quantity and update the total price
    if (shoppingCart[productName]) {
      shoppingCart[productName].quantity += productQuantity;
      shoppingCart[productName].price += productPrice;
    } else {
      // If the product is not in the shopping cart, add it with a quantity of 1 and the product price
      shoppingCart[productName] = { quantity: productQuantity, price: productPrice };
    }

    // Make an AJAX request to the server-side script to update the shopping cart
    var xhr = new XMLHttpRequest();
    xhr.open('POST', './admin/update_cart.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4 && xhr.status === 200) {
        // Update the shopping list and actual variables
        updateShoppingCart();
      }
    };
    xhr.send('productName=' + encodeURIComponent(productName) + '&productPrice=' + productPrice + '&productQuantity=' + productQuantity);
  });
});

// Function to update the shopping list and actual variables
function updateShoppingCart() {
  // Clear the shopping list
  const shoppingList = document.querySelector('.list-group');
  shoppingList.innerHTML = "";

  // Clear the total price
  const totalPriceElement = document.querySelector('.total-price');
  totalPriceElement.textContent = "Total: $0";

  // Reset the actual variables
  var newTotalPrice = 0;

  // Add the products in the shopping cart to the shopping list and update the actual variables
  for (const productName in shoppingCart) {
    // Create a new list item for the product name and quantity
    const newListItem = document.createElement('li');
    newListItem.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center');

    // Create a div to hold the product name and quantity
    const nameQuantityDiv = document.createElement('div');
    nameQuantityDiv.classList.add('d-flex', 'align-items-center');

    // Create a span for the product name
    const nameSpan = document.createElement('span');
    nameSpan.textContent = productName;
    nameSpan.classList.add('mr-1', 'flex-grow-1', 'fw-semibold', 'fst-italic');

    // Create an input element for the product quantity
    const quantityInput = document.createElement('input');
    quantityInput.type = 'number';
    quantityInput.classList.add('offset-md-1', 'form-control');
    quantityInput.value = shoppingCart[productName].quantity;
    quantityInput.addEventListener('input', (event) => {
      // Update the quantity of the product in the shopping cart and actual variables when the input value changes
      const newQuantity = parseInt(event.target.value);
      if (!isNaN(newQuantity) && newQuantity > 0) {
        const pricePerUnit = shoppingCart[productName].price / shoppingCart[productName].quantity;
        shoppingCart[productName].quantity = newQuantity;
        shoppingCart[productName].price = newQuantity * pricePerUnit;
        updateShoppingCart();
      } else {
        // If the quantity is 0 or NaN, remove the product from the shopping cart
        const price = shoppingCart[productName].price;
        delete shoppingCart[productName];
        newTotalPrice -= price;
        updateShoppingCart();
      }
    });

    // Append the product name and quantity elements to the div
    nameQuantityDiv.appendChild(nameSpan);
    nameQuantityDiv.appendChild(quantityInput);

    // Create a span for the remove button
    const removeButtonSpan = document.createElement('span');
    removeButtonSpan.classList.add('badge', 'badge-danger', 'badge-pill');
    removeButtonSpan.innerHTML = '&times;';
    removeButtonSpan.addEventListener('click', () => {
      // Remove the product from the shopping cart and update the actual variables
      const price = shoppingCart[productName].price;
      delete shoppingCart[productName];
      newTotalPrice -= price;
      updateShoppingCart();
    });

    // Append the div and remove button span to the list item
    newListItem.appendChild(nameQuantityDiv);
    newListItem.appendChild(removeButtonSpan);

    // Append the list item to the shopping list
    shoppingList.appendChild(newListItem);

    // Update the total price
    const totalPrice = document.querySelector('.total-price');
    newTotalPrice += shoppingCart[productName].price;
    totalPrice.textContent = `Total: $${newTotalPrice}`;
  }
  // Make an AJAX request to the server-side script to get the updated shopping cart
  var xhr = new XMLHttpRequest();
  xhr.open('GET', './admin/get_cart.php', true);
  xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
      // Update the shopping list and actual variables
      const shoppingCart = JSON.parse(xhr.responseText);
      localStorage.setItem('shoppingCart', JSON.stringify(shoppingCart));
      if (window.parent && window.parent.updateShoppingCart) {
        window.parent.updateShoppingCart();
      }
    }
  };
  xhr.send();
}

// Add event listener to the "Clear Cart" button
const clearCartButton = document.querySelector('.btn-clear-cart');
clearCartButton.addEventListener('click', () => {
  // Clear the shopping cart
  shoppingCart = {};

  // Make an AJAX request to the server-side script to clear the shopping cart
  var xhr = new XMLHttpRequest();
  xhr.open('POST', './admin/clear_cart.php', true);
  xhr.onreadystatechange = function() {
    if (xhr.readyState === 4 && xhr.status === 200) {
      // Update the shopping list and actual variables
      updateShoppingCart();
    }
  };
  xhr.send();
});



window.addEventListener('load', function() {
  const urlParams = new URLSearchParams(window.location.search);
  const redirected = urlParams.get('redirected');
  if (redirected === 'true') {
    fil();
  }
});
function fil() {
  const filter = localStorage.getItem('filter'); // Retrieve the filter parameter from local storage
  // Filter the products based on the selected category
  const products = document.querySelectorAll('.card');
  products.forEach((product) => {
    const productCategory = product.dataset.category;
    if (productCategory === filter || filter === 'all') {
      product.classList.remove('d-none');
    } else {
      product.classList.add('d-none');
    }
  });
}
