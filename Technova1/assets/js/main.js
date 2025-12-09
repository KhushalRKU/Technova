/**
 * TECHNOVA - Main JavaScript File
 * Electronics E-Commerce Website
 */

// ===================================
// Utility Functions
// ===================================

// Show toast notification
function showToast(message, type = 'info') {
    const alertClass = type === 'error' ? 'alert-danger' : 'alert-' + type;
    const toastHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3" role="alert" style="z-index: 9999; max-width: 400px;">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    const toastElement = document.createElement('div');
    toastElement.innerHTML = toastHTML;
    document.body.appendChild(toastElement);
    
    // Auto-remove after 4 seconds
    setTimeout(() => {
        toastElement.remove();
    }, 4000);
}

// Validate email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Validate password
function validatePassword(password) {
    return password.length >= 6;
}

// Format currency
function formatCurrency(value) {
    return '$' + parseFloat(value).toFixed(2);
}

// Format date
function formatDate(date) {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// ===================================
// Cart Functions
// ===================================

// Add to cart AJAX
function addToCart(productId, quantity = 1) {
    if (quantity < 1) {
        showToast('Please enter a valid quantity', 'warning');
        return;
    }
    
    $.ajax({
        url: '/php/Technova1/api/add_to_cart.php',
        method: 'POST',
        data: {
            product_id: productId,
            quantity: quantity
        },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                showToast('Product added to cart successfully!', 'success');
                updateCartCount();
            } else {
                showToast(response.message || 'Error adding product to cart', 'error');
            }
        },
        error: function() {
            showToast('Error adding product to cart', 'error');
        }
    });
}

// Remove from cart
function removeFromCart(cartItemId) {
    if (!confirm('Are you sure you want to remove this item?')) {
        return;
    }
    
    $.ajax({
        url: '/php/Technova1/api/remove_from_cart.php',
        method: 'POST',
        data: { cart_item_id: cartItemId },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                showToast('Item removed from cart', 'success');
                location.reload();
            } else {
                showToast(response.message || 'Error removing item', 'error');
            }
        },
        error: function() {
            showToast('Error removing item', 'error');
        }
    });
}

// Update cart quantity
function updateCartQuantity(cartItemId, quantity) {
    if (quantity < 1) {
        removeFromCart(cartItemId);
        return;
    }
    
    $.ajax({
        url: '/php/Technova1/api/update_cart_quantity.php',
        method: 'POST',
        data: {
            cart_item_id: cartItemId,
            quantity: quantity
        },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                location.reload();
            } else {
                showToast(response.message || 'Error updating quantity', 'error');
            }
        },
        error: function() {
            showToast('Error updating quantity', 'error');
        }
    });
}

// Update cart count in header
function updateCartCount() {
    $.ajax({
        url: '/php/Technova1/api/get_cart_count.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            const cartBadge = document.querySelector('a[title="Cart"] .badge');
            if (cartBadge) {
                if (response.count > 0) {
                    cartBadge.textContent = response.count;
                    cartBadge.parentElement.classList.remove('d-none');
                } else {
                    cartBadge.parentElement.classList.add('d-none');
                }
            }
        }
    });
}

// ===================================
// Wishlist Functions
// ===================================

// Add to wishlist
function addToWishlist(productId) {
    $.ajax({
        url: '/php/Technova1/api/add_to_wishlist.php',
        method: 'POST',
        data: { product_id: productId },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                showToast('Added to wishlist!', 'success');
                updateWishlistCount();
                // Update button icon if exists
                const btn = document.querySelector(`[data-product-id="${productId}"][data-action="wishlist"]`);
                if (btn) {
                    btn.classList.add('active');
                }
            } else {
                showToast(response.message || 'Error adding to wishlist', 'error');
            }
        },
        error: function() {
            showToast('Error adding to wishlist', 'error');
        }
    });
}

// Remove from wishlist
function removeFromWishlist(productId) {
    $.ajax({
        url: '/php/Technova1/api/remove_from_wishlist.php',
        method: 'POST',
        data: { product_id: productId },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                showToast('Removed from wishlist', 'success');
                updateWishlistCount();
                location.reload();
            } else {
                showToast(response.message || 'Error removing from wishlist', 'error');
            }
        },
        error: function() {
            showToast('Error removing from wishlist', 'error');
        }
    });
}

// Toggle wishlist
function toggleWishlist(productId) {
    const btn = event.target.closest('[data-action="wishlist"]');
    if (btn && btn.classList.contains('active')) {
        removeFromWishlist(productId);
    } else {
        addToWishlist(productId);
    }
}

// Update wishlist count
function updateWishlistCount() {
    $.ajax({
        url: '/php/Technova1/api/get_wishlist_count.php',
        method: 'GET',
        dataType: 'json',
        success: function(response) {
            const wishlistBadge = document.querySelector('a[title="Wishlist"] .badge');
            if (wishlistBadge) {
                if (response.count > 0) {
                    wishlistBadge.textContent = response.count;
                    wishlistBadge.parentElement.classList.remove('d-none');
                } else {
                    wishlistBadge.parentElement.classList.add('d-none');
                }
            }
        }
    });
}

// ===================================
// Product Functions
// ===================================

// Change main image
function changeMainImage(imageSrc) {
    const mainImage = document.querySelector('.gallery-main img');
    if (mainImage) {
        mainImage.src = imageSrc;
    }
    
    // Update active thumbnail
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.classList.remove('active');
        if (thumb.querySelector('img').src === imageSrc) {
            thumb.classList.add('active');
        }
    });
}

// Filter products
function filterProducts(filterType, filterValue) {
    const url = new URL(window.location);
    const params = new URLSearchParams(url.search);
    
    if (filterValue === '') {
        params.delete(filterType);
    } else {
        params.set(filterType, filterValue);
        params.delete('page'); // Reset to page 1 when filtering
    }
    
    url.search = params.toString();
    window.location.href = url.toString();
}

// Sort products
function sortProducts(sortBy) {
    const url = new URL(window.location);
    const params = new URLSearchParams(url.search);
    
    params.set('sort', sortBy);
    params.delete('page'); // Reset to page 1 when sorting
    
    url.search = params.toString();
    window.location.href = url.toString();
}

// Quantity selector
document.addEventListener('DOMContentLoaded', function() {
    // Quantity decrease
    document.querySelectorAll('[data-action="decrease"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.nextElementSibling;
            let quantity = parseInt(input.value) || 1;
            if (quantity > 1) {
                input.value = quantity - 1;
            }
        });
    });
    
    // Quantity increase
    document.querySelectorAll('[data-action="increase"]').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.previousElementSibling;
            let quantity = parseInt(input.value) || 1;
            input.value = quantity + 1;
        });
    });
    
    // Gallery thumbnails
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.addEventListener('click', function() {
            const imageSrc = this.querySelector('img').src;
            changeMainImage(imageSrc);
        });
    });
    
    // Update cart on page load if needed
    updateCartCount();
    updateWishlistCount();
});

// ===================================
// Review Functions
// ===================================

// Submit review
function submitReview(productId) {
    const rating = document.querySelector('[name="rating"]')?.value || 0;
    const title = document.querySelector('[name="review_title"]')?.value || '';
    const comment = document.querySelector('[name="review_comment"]')?.value || '';
    
    if (!rating || !title || !comment) {
        showToast('Please fill in all fields', 'warning');
        return;
    }
    
    $.ajax({
        url: '/php/Technova1/api/submit_review.php',
        method: 'POST',
        data: {
            product_id: productId,
            rating: rating,
            title: title,
            comment: comment
        },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                showToast('Review submitted successfully!', 'success');
                setTimeout(() => {
                    location.reload();
                }, 1500);
            } else {
                showToast(response.message || 'Error submitting review', 'error');
            }
        },
        error: function() {
            showToast('Error submitting review', 'error');
        }
    });
}

// ===================================
// Form Validation
// ===================================

// Validate registration form
function validateRegistrationForm() {
    const firstName = document.querySelector('[name="first_name"]')?.value.trim() || '';
    const lastName = document.querySelector('[name="last_name"]')?.value.trim() || '';
    const email = document.querySelector('[name="email"]')?.value.trim() || '';
    const password = document.querySelector('[name="password"]')?.value || '';
    const confirmPassword = document.querySelector('[name="confirm_password"]')?.value || '';
    
    if (!firstName || !lastName) {
        showToast('Please enter your name', 'warning');
        return false;
    }
    
    if (!validateEmail(email)) {
        showToast('Please enter a valid email', 'warning');
        return false;
    }
    
    if (!validatePassword(password)) {
        showToast('Password must be at least 6 characters', 'warning');
        return false;
    }
    
    if (password !== confirmPassword) {
        showToast('Passwords do not match', 'warning');
        return false;
    }
    
    return true;
}

// Validate login form
function validateLoginForm() {
    const email = document.querySelector('[name="email"]')?.value.trim() || '';
    const password = document.querySelector('[name="password"]')?.value || '';
    
    if (!validateEmail(email)) {
        showToast('Please enter a valid email', 'warning');
        return false;
    }
    
    if (!password) {
        showToast('Please enter your password', 'warning');
        return false;
    }
    
    return true;
}

// ===================================
// Admin Functions
// ===================================

// Delete item with confirmation
function deleteItem(itemId, itemType = 'item') {
    if (confirm(`Are you sure you want to delete this ${itemType}?`)) {
        document.querySelector(`#deleteForm${itemId}`)?.submit();
    }
}

// Change item status
function changeStatus(itemId, newStatus, redirectUrl) {
    $.ajax({
        url: '/php/Technova1/api/change_status.php',
        method: 'POST',
        data: {
            item_id: itemId,
            item_type: document.querySelector('[data-item-type]')?.dataset.itemType || 'product',
            new_status: newStatus
        },
        dataType: 'json',
        success: function(response) {
            if (response.status) {
                showToast('Status updated successfully!', 'success');
                if (redirectUrl) {
                    setTimeout(() => {
                        window.location.href = redirectUrl;
                    }, 1500);
                } else {
                    location.reload();
                }
            } else {
                showToast(response.message || 'Error updating status', 'error');
            }
        },
        error: function() {
            showToast('Error updating status', 'error');
        }
    });
}

// ===================================
// Price Range Slider
// ===================================

document.addEventListener('DOMContentLoaded', function() {
    const minPriceInput = document.querySelector('[data-filter="min_price"]');
    const maxPriceInput = document.querySelector('[data-filter="max_price"]');
    
    if (minPriceInput && maxPriceInput) {
        minPriceInput.addEventListener('change', function() {
            filterProducts('min_price', this.value);
        });
        
        maxPriceInput.addEventListener('change', function() {
            filterProducts('max_price', this.value);
        });
    }
});

// ===================================
// Keyboard Shortcuts
// ===================================

document.addEventListener('keydown', function(event) {
    // Esc to close modals
    if (event.key === 'Escape') {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => {
            bootstrap.Modal.getInstance(modal)?.hide();
        });
    }
});

// ===================================
// Smooth Scroll
// ===================================

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// ===================================
// Additional Utilities
// ===================================

// Format date inputs
document.addEventListener('DOMContentLoaded', function() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.value) {
            input.value = new Date().toISOString().split('T')[0];
        }
    });
});
