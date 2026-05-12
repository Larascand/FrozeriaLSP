/**
 * SCRIPT UNTUK FROZERIA
 * Aplikasi Sistem Stok Opname Frozen Food
 * 
 * File ini berisi JavaScript custom untuk meningkatkan functionality aplikasi
 */

// ========================================
// 1. Inisialisasi Saat DOM Loaded
// ========================================
document.addEventListener('DOMContentLoaded', function () {
    console.log('🎉 Frozeria aplikasi berhasil dimuat');

    // Initialize tooltips
    initializeTooltips();

    // Initialize popovers
    initializePopovers();

    // Setup auto-hide alerts
    setupAutoHideAlerts();

    // Setup form validations
    setupFormValidations();

    // Setup number formatting
    setupNumberFormatting();
});

// ========================================
// 2. Bootstrap Tooltips
// ========================================
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// ========================================
// 3. Bootstrap Popovers
// ========================================
function initializePopovers() {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}

// ========================================
// 4. Auto-hide Alert Messages
// ========================================
function setupAutoHideAlerts() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        // Auto-dismiss alert setelah 5 detik
        setTimeout(function () {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

// ========================================
// 5. Form Validations
// ========================================
function setupFormValidations() {
    const forms = document.querySelectorAll('form');
    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}

// ========================================
// 6. Format Number sebagai Rupiah
// ========================================
function setupNumberFormatting() {
    // Format semua elemen dengan class .format-currency
    const currencyElements = document.querySelectorAll('.format-currency');
    currencyElements.forEach(function (element) {
        const value = parseFloat(element.textContent);
        if (!isNaN(value)) {
            element.textContent = 'Rp ' + formatNumber(value);
        }
    });
}

/**
 * Format number dengan separator ribuan
 * @param {number} num - Angka yang akan diformat
 * @returns {string} - Angka yang sudah diformat
 */
function formatNumber(num) {
    return num.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

// ========================================
// 7. Format Currency Input Real-time
// ========================================
function setupCurrencyInput() {
    const currencyInputs = document.querySelectorAll('input[type="number"][data-format="currency"]');
    currencyInputs.forEach(function (input) {
        input.addEventListener('change', function () {
            this.value = formatNumber(parseFloat(this.value || 0));
        });
    });
}

// ========================================
// 8. Konfirmasi Delete dengan SweetAlert2
// ========================================
function confirmDelete(url, itemName = 'Item') {
    Swal.fire({
        title: 'Hapus ' + itemName + '?',
        text: 'Tindakan ini tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        customClass: {
            confirmButton: 'btn btn-danger',
            cancelButton: 'btn btn-secondary'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirect atau submit form
            window.location.href = url;
        }
    });
}

// ========================================
// 9. Show Success Alert
// ========================================
function showSuccessAlert(message = 'Berhasil!', title = 'Sukses') {
    Swal.fire({
        icon: 'success',
        title: title,
        text: message,
        confirmButtonColor: '#28a745',
        confirmButtonText: 'OK'
    });
}

// ========================================
// 10. Show Error Alert
// ========================================
function showErrorAlert(message = 'Terjadi kesalahan!', title = 'Error') {
    Swal.fire({
        icon: 'error',
        title: title,
        text: message,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'OK'
    });
}

// ========================================
// 11. Show Info Alert
// ========================================
function showInfoAlert(message = 'Informasi', title = 'Info') {
    Swal.fire({
        icon: 'info',
        title: title,
        text: message,
        confirmButtonColor: '#17a2b8',
        confirmButtonText: 'OK'
    });
}

// ========================================
// 12. Show Warning Alert
// ========================================
function showWarningAlert(message = 'Peringatan', title = 'Warning') {
    Swal.fire({
        icon: 'warning',
        title: title,
        text: message,
        confirmButtonColor: '#ffc107',
        confirmButtonText: 'OK'
    });
}

// ========================================
// 13. Loading Spinner
// ========================================
function showLoadingSpinner() {
    Swal.fire({
        title: 'Loading...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: (modal) => {
            Swal.showLoading();
        }
    });
}

function hideLoadingSpinner() {
    Swal.close();
}

// ========================================
// 14. Table Column Search
// ========================================
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);

    if (!input || !table) return;

    input.addEventListener('keyup', function () {
        const filter = this.value.toLowerCase();
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const text = rows[i].textContent.toLowerCase();
            rows[i].style.display = text.includes(filter) ? '' : 'none';
        }
    });
}

// ========================================
// 15. Export Table to CSV
// ========================================
function exportTableToCSV(tableId, filename = 'data.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;

    const csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(function (row) {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];

        cols.forEach(function (col) {
            csvRow.push('"' + col.textContent.trim() + '"');
        });

        csv.push(csvRow.join(','));
    });

    downloadCSV(csv.join('\n'), filename);
}

/**
 * Download CSV file
 * @param {string} csv - CSV content
 * @param {string} filename - Filename
 */
function downloadCSV(csv, filename) {
    const link = document.createElement('a');
    link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    link.download = filename;
    link.click();
}

// ========================================
// 16. Export Table to Excel
// ========================================
function exportTableToExcel(tableId, filename = 'data.xlsx') {
    const table = document.getElementById(tableId);
    if (!table) return;

    const html = table.outerHTML
        .replace(/<img[^>]*>/g, '') // Remove images
        .replace(/<button[^>]*>.*?<\/button>/g, ''); // Remove buttons

    const link = document.createElement('a');
    link.href = 'data:application/vnd.ms-excel,' + encodeURIComponent(html);
    link.download = filename;
    link.click();
}

// ========================================
// 17. Print Table
// ========================================
function printTable(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const printWindow = window.open('', '', 'width=900,height=600');
    printWindow.document.write('<html><head><title>Print</title>');
    printWindow.document.write('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">');
    printWindow.document.write('</head><body>');
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}

// ========================================
// 18. Copy to Clipboard
// ========================================
function copyToClipboard(text, message = 'Copied to clipboard!') {
    navigator.clipboard.writeText(text).then(function () {
        showInfoAlert(message);
    }).catch(function (err) {
        showErrorAlert('Failed to copy: ' + err);
    });
}

// ========================================
// 19. Debounce Function
// ========================================
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ========================================
// 20. Throttle Function
// ========================================
function throttle(func, limit) {
    let inThrottle;
    return function (...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// ========================================
// 21. Handle AJAX Request
// ========================================
async function makeAjaxRequest(url, method = 'GET', data = null) {
    try {
        showLoadingSpinner();

        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        };

        if (data) {
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);
        const result = await response.json();

        hideLoadingSpinner();

        if (response.ok) {
            showSuccessAlert(result.message || 'Success');
            return result;
        } else {
            showErrorAlert(result.message || 'Error occurred');
            return null;
        }
    } catch (error) {
        hideLoadingSpinner();
        showErrorAlert('Error: ' + error.message);
        return null;
    }
}

// ========================================
// 22. Scroll to Element
// ========================================
function scrollToElement(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// ========================================
// 23. Get URL Parameters
// ========================================
function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    const results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

// ========================================
// 24. Animate Counter
// ========================================
function animateCounter(element, target, duration = 2000) {
    const increment = target / (duration / 16);
    let current = 0;

    const updateCounter = () => {
        current += increment;
        if (current < target) {
            element.textContent = Math.floor(current);
            requestAnimationFrame(updateCounter);
        } else {
            element.textContent = target;
        }
    };

    updateCounter();
}

// ========================================
// 25. Smooth Scroll Navbar
// ========================================
function setupSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

// ========================================
// 26. Detect Dark/Light Mode
// ========================================
function prefersDarkMode() {
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
}

// ========================================
// 27. Set Theme
// ========================================
function setTheme(theme) {
    localStorage.setItem('theme', theme);
    document.documentElement.setAttribute('data-theme', theme);
}

// ========================================
// 28. Get Theme
// ========================================
function getTheme() {
    return localStorage.getItem('theme') || (prefersDarkMode() ? 'dark' : 'light');
}

// ========================================
// 29. Toggle Theme
// ========================================
function toggleTheme() {
    const currentTheme = getTheme();
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    setTheme(newTheme);
}

console.log('✅ Frozeria JavaScript loaded successfully');
