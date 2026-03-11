let storeCart = JSON.parse(localStorage.getItem('pharma_cart')) || [];

function addToCart(id, name, price) {
    let item = storeCart.find(i => i.id === id);
    if (item) {
        item.qty++;
    } else {
        storeCart.push({ id: id, name: name, price: price, qty: 1 });
    }
    localStorage.setItem('pharma_cart', JSON.stringify(storeCart));

    // Create animated notification
    const popup = document.createElement('div');
    popup.style.position = 'fixed';
    popup.style.bottom = '20px';
    popup.style.right = '20px';
    popup.style.backgroundColor = 'var(--success)';
    popup.style.color = 'white';
    popup.style.padding = '1rem 1.5rem';
    popup.style.borderRadius = '8px';
    popup.style.boxShadow = '0 10px 15px -3px rgba(0,0,0,0.1)';
    popup.style.zIndex = '9999';
    popup.style.transition = 'opacity 0.3s';
    popup.innerHTML = `<i class="fas fa-check-circle" style="margin-right:0.5rem"></i> <strong>${name}</strong> added to cart!`;
    document.body.appendChild(popup);

    updateCartIcon();

    setTimeout(() => { popup.style.opacity = '0'; setTimeout(() => popup.remove(), 300); }, 3000);
}

function updateCartIcon() {
    let count = storeCart.reduce((total, i) => total + i.qty, 0);
    const badge = document.querySelector('.fa-shopping-basket + span');
    if (badge) badge.innerText = count;
}

// Run on load to set the initial badge number
document.addEventListener('DOMContentLoaded', () => {
    updateCartIcon();

    // Wire up mock location dropdown if present
    const locationSelector = document.querySelector('.location-selector');
    if (locationSelector) {
        locationSelector.style.cursor = 'pointer';
        locationSelector.addEventListener('click', () => {
            const current = locationSelector.querySelector('span:last-child').innerText.trim();
            const newLoc = prompt("Enter a new delivery location:", current.replace(' \uf078', ''));
            if (newLoc) {
                locationSelector.querySelector('span:last-child').innerHTML = `${newLoc} <i class="fas fa-chevron-down" style="font-size: 0.75rem;"></i>`;
            }
        });
    }
});
