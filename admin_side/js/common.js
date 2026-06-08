// Live Search functionality
function initLiveSearch(tableId) {
    const searchBox = document.getElementById('searchBox');
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    searchBox.addEventListener('input', function() {
        const searchText = this.value.toLowerCase();
        
        Array.from(rows).forEach(row => {
            let text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchText) ? '' : 'none';
        });
        
        updatePagination(); // Recalculate pagination after search
    });
}

// Pagination functionality
let currentPage = 1;
let rowsPerPage = 10;
let totalPages = 1;

function initPagination(tableId) {
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    const rowsSelect = document.getElementById('rowsPerPage');
    
    rowsSelect.addEventListener('change', function() {
        rowsPerPage = parseInt(this.value);
        currentPage = 1;
        updatePagination();
    });
    
    updatePagination();
}

function updatePagination() {
    const table = document.getElementById('applicationsTable');
    const rows = Array.from(table.getElementsByTagName('tbody')[0].getElementsByTagName('tr'))
                     .filter(row => row.style.display !== 'none');
    
    totalPages = Math.ceil(rows.length / rowsPerPage);
    
    // Show/hide rows based on current page
    rows.forEach((row, index) => {
        const shouldShow = index >= (currentPage - 1) * rowsPerPage && 
                          index < currentPage * rowsPerPage;
        row.style.display = shouldShow ? '' : 'none';
    });
    
    // Update pagination buttons
    updatePaginationButtons();
}

function updatePaginationButtons() {
    const paginationDiv = document.getElementById('pagination');
    let html = '';
    
    // Previous button
    html += `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>
                Previous
            </button>`;
    
    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        html += `<button onclick="changePage(${i})" class="${currentPage === i ? 'active' : ''}">
                    ${i}
                </button>`;
    }
    
    // Next button
    html += `<button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}>
                Next
            </button>`;
    
    paginationDiv.innerHTML = html;
}

function changePage(page) {
    if (page >= 1 && page <= totalPages) {
        currentPage = page;
        updatePagination();
    }
}

// PDF Viewer Modal
function showPdfModal(pdfUrl) {
    const modal = document.getElementById('pdfModal');
    const iframe = document.getElementById('pdfViewer');
    
    iframe.src = pdfUrl;
    modal.style.display = 'block';
}

function closePdfModal() {
    const modal = document.getElementById('pdfModal');
    const iframe = document.getElementById('pdfViewer');
    
    iframe.src = '';
    modal.style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('pdfModal');
    if (event.target === modal) {
        closePdfModal();
    }
}