// Initialize cart from localStorage
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Update cart count in navbar
function updateCartCount() {
    const countElement = document.getElementById('cart-count');
    if (countElement) {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        countElement.textContent = totalItems;
    }
}

// Add to cart
document.addEventListener('DOMContentLoaded', function() {
    // Update cart count on page load
    updateCartCount();
    
    // Add to cart buttons
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = parseInt(this.getAttribute('data-id'));
            const productName = this.getAttribute('data-name');
            const productPrice = parseFloat(this.getAttribute('data-price'));
            
            addToCart(productId, productName, productPrice);
        });
    });
});

function addToCart(id, name, price) {
    // Check if product already in cart
    const existingItem = cart.find(item => item.id === id);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: id,
            name: name,
            price: price,
            quantity: 1
        });
    }
    
    // Save to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));
    
    // Update UI
    updateCartCount();
    
    // Show feedback
    alert(name + ' added to cart!');
}

// Display cart items
function displayCart() {
    const cartItemsDiv = document.getElementById('cart-items');
    const totalItemsSpan = document.getElementById('total-items');
    const totalAmountSpan = document.getElementById('total-amount');
    
    if (!cartItemsDiv) return;
    
    // Clear current display
    cartItemsDiv.innerHTML = '';
    
    if (cart.length === 0) {
        cartItemsDiv.innerHTML = '<div class="empty-state"><p>Your cart is empty</p><a href="index.php" class="btn btn-primary">Start Shopping</a></div>';
        totalItemsSpan.textContent = '0';
        totalAmountSpan.textContent = '0.00';
        return;
    }
    
    let totalItems = 0;
    let totalAmount = 0;
    
    cart.forEach((item, index) => {
        const itemTotal = item.price * item.quantity;
        totalItems += item.quantity;
        totalAmount += itemTotal;
        
        const cartItem = document.createElement('div');
        cartItem.className = 'cart-item';
        cartItem.innerHTML = `
            <div class="cart-item-info">
                <h4>${item.name}</h4>
                <p>Price: ${item.price.toFixed(2)}</p>
                <p>Quantity: 
                    <button onclick="updateQuantity(${index}, -1)" class="btn btn-sm">-</button>
                    ${item.quantity}
                    <button onclick="updateQuantity(${index}, 1)" class="btn btn-sm">+</button>
                </p>
            </div>
            <div class="cart-item-actions">
                <p><strong>Subtotal: ₹${itemTotal.toFixed(2)}</strong></p>
                <button onclick="removeFromCart(${index})" class="btn btn-sm btn-danger">Remove</button>
            </div>
        `;
        cartItemsDiv.appendChild(cartItem);
    });
    
    totalItemsSpan.textContent = totalItems;
    totalAmountSpan.textContent = totalAmount.toFixed(2);
}

function updateQuantity(index, change) {
    cart[index].quantity += change;
    
    if (cart[index].quantity <= 0) {
        cart.splice(index, 1);
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    displayCart();
    updateCartCount();
}

function removeFromCart(index) {
    if (confirm('Remove this item from cart?')) {
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        displayCart();
        updateCartCount();
    }
}