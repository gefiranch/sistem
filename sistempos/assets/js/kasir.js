// Data storage for cart
let cart = [];
let currentPage = 1;
let itemsPerPage = 4;
let currentCategory = 'Makanan';
let allMenus = [];

// Format currency
function formatCurrency(amount) {
    return 'Rp ' + amount.toLocaleString('id-ID');
}

// Filter and paginate menus
function filterAndPaginateMenus() {
    // Filter by category
    const filteredMenus = allMenus.filter(menu => menu.category === currentCategory);
    
    // Calculate pagination
    const totalPages = Math.ceil(filteredMenus.length / itemsPerPage);
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const menusToShow = filteredMenus.slice(startIndex, endIndex);
    
    // Display menus
    displayMenus(menusToShow);
    
    // Update pagination
    updatePaginationInfo(currentPage, totalPages);
}

// Display menus
function displayMenus(menus) {
    const menuGrid = document.getElementById('menuGrid');
    menuGrid.innerHTML = '';
    
    if (menus.length === 0) {
        menuGrid.innerHTML = '<div class="no-data">Belum ada menu tersedia</div>';
        return;
    }
    
    menus.forEach(menu => {
        const card = document.createElement('div');
        card.className = 'menu-card';
        card.setAttribute('data-id', menu.id);
        card.setAttribute('data-name', menu.name);
        card.setAttribute('data-price', menu.price);
        card.setAttribute('data-category', menu.category);
        
        card.innerHTML = `
            <div class="menu-image">
                <div class="menu-placeholder">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <path d="M21 15l-5-5L5 21"></path>
                    </svg>
                </div>
            </div>
            <div class="menu-info">
                <h3 class="menu-name">${menu.name}</h3>
                <p class="menu-price">${formatCurrency(menu.price)}</p>
            </div>
            <div class="menu-actions">
                <button class="btn-minus" onclick="decreaseQuantity(${menu.id})">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
                <span class="quantity" id="qty-${menu.id}">0</span>
                <button class="btn-plus" onclick="increaseQuantity(${menu.id})">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </button>
            </div>
        `;
        
        menuGrid.appendChild(card);
    });
    
    // Update quantities from cart
    cart.forEach(item => {
        const qtyElement = document.getElementById(`qty-${item.id}`);
        if (qtyElement) {
            qtyElement.textContent = item.quantity;
        }
    });
}

// Update pagination info
function updatePaginationInfo(current, total) {
    document.getElementById('pageInfo').textContent = `${current} / ${total}`;
    
    const prevBtn = document.getElementById('prevPage');
    const nextBtn = document.getElementById('nextPage');
    
    prevBtn.disabled = current === 1;
    nextBtn.disabled = current === total;
    
    if (current === total) {
        nextBtn.classList.remove('active');
    } else {
        nextBtn.classList.add('active');
    }
}

// Previous page
function previousPage() {
    if (currentPage > 1) {
        currentPage--;
        filterAndPaginateMenus();
    }
}

// Next page
function nextPage() {
    const filteredMenus = allMenus.filter(menu => menu.category === currentCategory);
    const totalPages = Math.ceil(filteredMenus.length / itemsPerPage);
    
    if (currentPage < totalPages) {
        currentPage++;
        filterAndPaginateMenus();
    }
}

// Increase quantity
function increaseQuantity(menuId) {
    const menu = allMenus.find(m => m.id === menuId);
    if (!menu) return;
    
    const existingItem = cart.find(item => item.id === menuId);
    if (existingItem) {
        existingItem.quantity++;
    } else {
        cart.push({
            id: menu.id,
            name: menu.name,
            price: menu.price,
            quantity: 1,
            category: menu.category
        });
    }
    
    const qtyElement = document.getElementById(`qty-${menuId}`);
    if (qtyElement) {
        qtyElement.textContent = existingItem ? existingItem.quantity : 1;
    }
    
    updateOrderSidebar();
}

// Decrease quantity
function decreaseQuantity(menuId) {
    const existingItem = cart.find(item => item.id === menuId);
    
    if (existingItem) {
        existingItem.quantity--;
        
        if (existingItem.quantity === 0) {
            cart = cart.filter(item => item.id !== menuId);
        }
        
        const qtyElement = document.getElementById(`qty-${menuId}`);
        if (qtyElement) {
            qtyElement.textContent = existingItem.quantity;
        }
        
        updateOrderSidebar();
    }
}

// Update order sidebar
function updateOrderSidebar() {
    const foodItems = document.getElementById('foodItems');
    const drinkItems = document.getElementById('drinkItems');
    
    foodItems.innerHTML = '';
    drinkItems.innerHTML = '';
    
    const foodCart = cart.filter(item => item.category === 'Makanan');
    const drinkCart = cart.filter(item => item.category === 'Minuman');
    
    if (foodCart.length === 0) {
        foodItems.innerHTML = '<div class="empty-state">Belum ada pesanan</div>';
    } else {
        foodCart.forEach(item => {
            const itemElement = document.createElement('div');
            itemElement.className = 'order-item';
            itemElement.innerHTML = `
                <span class="order-item-name">${item.name} x${item.quantity}</span>
                <span class="order-item-price">${formatCurrency(item.price * item.quantity)}</span>
            `;
            foodItems.appendChild(itemElement);
        });
    }
    
    if (drinkCart.length === 0) {
        drinkItems.innerHTML = '<div class="empty-state">Belum ada pesanan</div>';
    } else {
        drinkCart.forEach(item => {
            const itemElement = document.createElement('div');
            itemElement.className = 'order-item';
            itemElement.innerHTML = `
                <span class="order-item-name">${item.name} x${item.quantity}</span>
                <span class="order-item-price">${formatCurrency(item.price * item.quantity)}</span>
            `;
            drinkItems.appendChild(itemElement);
        });
    }
    
    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const tax = subtotal * 0.1;
    const total = subtotal + tax;
    
    document.getElementById('subtotal').textContent = formatCurrency(subtotal);
    document.getElementById('tax').textContent = formatCurrency(tax);
    document.getElementById('total').textContent = formatCurrency(total);
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    
    if (searchTerm === '') {
        filterAndPaginateMenus();
        return;
    }
    
    const filteredMenus = allMenus.filter(menu => 
        menu.category === currentCategory && 
        menu.name.toLowerCase().includes(searchTerm)
    );
    
    displayMenus(filteredMenus);
    document.getElementById('pageInfo').textContent = `1 / 1`;
    document.getElementById('prevPage').disabled = true;
    document.getElementById('nextPage').disabled = true;
});

// Category filter
document.querySelectorAll('.nav-item[data-category]').forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        
        document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
        this.classList.add('active');
        
        currentCategory = this.getAttribute('data-category');
        currentPage = 1;
        document.getElementById('searchInput').value = '';
        filterAndPaginateMenus();
    });
});

// Pagination buttons
document.getElementById('prevPage').addEventListener('click', previousPage);
document.getElementById('nextPage').addEventListener('click', nextPage);

// Complete order
document.getElementById('completeOrder').addEventListener('click', function() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return;
    }
    
    const orderData = {
        items: cart,
        subtotal: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
        tax: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * 0.1,
        total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * 1.1
    };
    
    fetch('../../index.php?url=pos/createTransaction', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(orderData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Pesanan berhasil diproses!');
            cart = [];
            filterAndPaginateMenus();
            updateOrderSidebar();
        } else {
            alert('Gagal memproses pesanan: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat memproses pesanan');
    });
});

// Initialize - Load menus from PHP
document.addEventListener('DOMContentLoaded', function() {
    // Get menus from PHP
    const menuCards = document.querySelectorAll('.menu-card');
    menuCards.forEach(card => {
        allMenus.push({
            id: parseInt(card.getAttribute('data-id')),
            name: card.getAttribute('data-name'),
            price: parseFloat(card.getAttribute('data-price')),
            category: card.getAttribute('data-category')
        });
    });
    
    // Initial display
    currentCategory = 'Makanan';
    currentPage = 1;
    filterAndPaginateMenus();
    updateOrderSidebar();
});
