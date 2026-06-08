// Live search functionality
function initLiveSearch(tableId, searchInputId) {
    const searchInput = document.getElementById(searchInputId);
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    searchInput.addEventListener('input', function() {
        const searchText = this.value.toLowerCase();
        
        Array.from(rows).forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchText) ? '' : 'none';
        });
    });
}

// Pagination functionality
function initPagination(tableId, paginationContainerId) {
    const table = document.getElementById(tableId);
    const tbody = table.getElementsByTagName('tbody')[0];
    const rows = tbody.getElementsByTagName('tr');
    const container = document.getElementById(paginationContainerId);
    let currentPage = 1;
    let rowsPerPage = 10;

    function updateTable() {
        const start = (currentPage - 1) * rowsPerPage;
        const end = start + rowsPerPage;

        Array.from(rows).forEach((row, index) => {
            row.style.display = (index >= start && index < end) ? '' : 'none';
        });

        updatePaginationControls();
    }

    function updatePaginationControls() {
        const totalPages = Math.ceil(rows.length / rowsPerPage);
        container.innerHTML = `
            <div class="pagination-controls">
                <div class="rows-per-page">
                    <label>Rows per page:</label>
                    <select class="form-select form-select-sm" id="rowsPerPageSelect">
                        <option value="10" ${rowsPerPage === 10 ? 'selected' : ''}>10</option>
                        <option value="25" ${rowsPerPage === 25 ? 'selected' : ''}>25</option>
                        <option value="50" ${rowsPerPage === 50 ? 'selected' : ''}>50</option>
                    </select>
                </div>
                <nav>
                    <ul class="pagination mb-0">
                        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                            <a class="page-link" href="#" data-page="prev">Previous</a>
                        </li>
                        <li class="page-item">
                            <span class="page-link">Page ${currentPage} of ${totalPages}</span>
                        </li>
                        <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                            <a class="page-link" href="#" data-page="next">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        `;

        // Event listeners
        document.getElementById('rowsPerPageSelect').addEventListener('change', function() {
            rowsPerPage = parseInt(this.value);
            currentPage = 1;
            updateTable();
        });

        container.querySelectorAll('.page-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const action = this.dataset.page;
                if (action === 'prev' && currentPage > 1) currentPage--;
                if (action === 'next' && currentPage < totalPages) currentPage++;
                updateTable();
            });
        });
    }

    updateTable();
}

// CSV Export functionality
function exportTableToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    const rows = table.getElementsByTagName('tr');
    let csv = [];
    
    for (let i = 0; i < rows.length; i++) {
        const row = rows[i];
        const cols = row.querySelectorAll('td, th');
        const rowArray = [];
        
        cols.forEach(col => {
            // Remove HTML and clean up the text
            let text = col.textContent.replace(/"/g, '""');
            rowArray.push(`"${text}"`);
        });
        
        csv.push(rowArray.join(','));
    }

    const csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
    const encodedUri = encodeURI(csvContent);
    const link = document.createElement('a');
    link.setAttribute('href', encodedUri);
    link.setAttribute('download', `${filename}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Toast notifications
function showToast(message, type = 'success') {
    const toastContainer = document.querySelector('.toast-container') || createToastContainer();
    const toast = document.createElement('div');
    toast.className = `toast ${type} show`;
    toast.innerHTML = `
        <div class="toast-header">
            <strong class="me-auto">${type === 'success' ? 'Success' : 'Error'}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>
        <div class="toast-body">${message}</div>
    `;
    toastContainer.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 5000);
}

function createToastContainer() {
    const container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
    return container;
}

// Handle file uploads
function handleFileUpload(inputId, previewId, allowedTypes, maxSize) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    
    input.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;

        // Validate file type
        if (!allowedTypes.includes(file.type)) {
            showToast(`Invalid file type. Allowed types: ${allowedTypes.join(', ')}`, 'error');
            this.value = '';
            return;
        }

        // Validate file size (in bytes)
        if (file.size > maxSize) {
            showToast(`File size must be less than ${Math.round(maxSize/1024/1024)}MB`, 'error');
            this.value = '';
            return;
        }

        // Show preview
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = e => preview.src = e.target.result;
            reader.readAsDataURL(file);
            preview.style.display = 'block';
        }
    });
}