// Pagination variables
let currentPage = 1;
const rowsPerPage = 3; // 3 rows per page untuk testing (bisa diganti 10)
let allRows = [];
let filteredRows = [];

// Initialize saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    initPagination();
    setupEventListeners();
});

// Inisialisasi pagination
function initPagination() {
    const tbody = document.getElementById('tableBody');
    if (!tbody) return;
    
    // Ambil semua row kecuali yang ada class 'no-data'
    allRows = Array.from(tbody.querySelectorAll('tr')).filter(row => 
        !row.querySelector('.no-data')
    );
    
    filteredRows = [...allRows];
    
    if (allRows.length > 0) {
        showPage(1);
    }
}

// Tampilkan halaman tertentu
function showPage(page) {
    currentPage = page;
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;
    
    // Sembunyikan semua rows
    allRows.forEach(row => row.style.display = 'none');
    
    // Tampilkan rows untuk halaman ini
    filteredRows.slice(start, end).forEach(row => {
        row.style.display = 'table-row';
    });
    
    updatePaginationInfo();
}

// Update info pagination
function updatePaginationInfo() {
    const totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;
    const pageInfo = document.querySelector('.pagination-info');
    const buttons = document.querySelectorAll('.pagination-btn');
    
    if (!pageInfo || buttons.length < 2) return;
    
    const prevBtn = buttons[0];
    const nextBtn = buttons[1];
    
    // Update angka halaman
    pageInfo.textContent = `${currentPage} / ${totalPages}`;
    
    // Previous button state
    if (currentPage === 1) {
        prevBtn.disabled = true;
        prevBtn.style.opacity = '0.4';
        prevBtn.style.cursor = 'not-allowed';
    } else {
        prevBtn.disabled = false;
        prevBtn.style.opacity = '1';
        prevBtn.style.cursor = 'pointer';
    }
    
    // Next button state
    if (currentPage >= totalPages) {
        nextBtn.disabled = true;
        nextBtn.style.opacity = '0.4';
        nextBtn.style.cursor = 'not-allowed';
        nextBtn.classList.remove('active');
    } else {
        nextBtn.disabled = false;
        nextBtn.style.opacity = '1';
        nextBtn.style.cursor = 'pointer';
        nextBtn.classList.add('active');
    }
}

// Setup event listeners
function setupEventListeners() {
    const buttons = document.querySelectorAll('.pagination-btn');
    
    // Previous button
    if (buttons[0]) {
        buttons[0].addEventListener('click', function() {
            if (currentPage > 1) {
                showPage(currentPage - 1);
            }
        });
    }
    
    // Next button
    if (buttons[1]) {
        buttons[1].addEventListener('click', function() {
            const totalPages = Math.ceil(filteredRows.length / rowsPerPage);
            if (currentPage < totalPages) {
                showPage(currentPage + 1);
            }
        });
    }
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchText = this.value.toLowerCase();
            
            if (searchText === '') {
                // Reset ke semua data
                filteredRows = [...allRows];
            } else {
                // Filter berdasarkan search
                filteredRows = allRows.filter(row => {
                    const text = row.textContent.toLowerCase();
                    return text.includes(searchText);
                });
            }
            
            // Kembali ke halaman 1 setelah search
            showPage(1);
        });
    }
}
