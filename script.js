/**
 * ==========================================================================
 * UTILITY FUNCTIONS
 * ==========================================================================
 */

// Format number to Rupiah (e.g. 150000 -> Rp. 150.000)
function formatRupiah(angka, prefix = 'Rp ') {
    if (!angka && angka !== 0) return '';
    
    // Convert to string and keep only numbers
    var number_string = angka.toString().replace(/[^0-9]/g, '');
    var split = number_string.split(',');
    var sisa = split[0].length % 3;
    var rupiah = split[0].substr(0, sisa);
    var ribuan = split[0].substr(sisa).match(/\d{3}/gi);
    
    if (ribuan) {
        var separator = sisa ? '.' : '';
        rupiah += separator + ribuan.join('.');
    }

    rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
    return prefix + rupiah;
}

// Remove Rupiah formatting (e.g. Rp 150.000 -> 150000)
function removeRupiahFormat(value) {
    return value.toString().replace(/[^0-9]/g, '');
}

/**
 * ==========================================================================
 * TOAST NOTIFICATIONS (MAGIC TOASTS)
 * ==========================================================================
 */
function showToast(message, type = 'success') {
    // Create container if not exists
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    // Create toast element
    const toast = document.createElement('div');
    toast.className = `magic-toast magic-toast-${type}`;
    
    // Choose icon based on type
    const icon = type === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation';
    
    toast.innerHTML = `
        <div class="magic-toast-icon">
            <i class="fa-solid ${icon}"></i>
        </div>
        <div class="magic-toast-body">${message}</div>
        <button class="magic-toast-close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    `;

    // Add to container
    container.appendChild(toast);

    // Trigger slide-in animation
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);

    // Auto close function
    const closeToast = () => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 400); // Wait for transition to finish
    };

    // Close on button click
    toast.querySelector('.magic-toast-close').addEventListener('click', closeToast);

    // Auto close after 4 seconds
    setTimeout(closeToast, 4000);
}

/**
 * ==========================================================================
 * DOM CONTENT LOADED INITIALIZATIONS
 * ==========================================================================
 */
document.addEventListener('DOMContentLoaded', function() {
    
    /* ----------------------------------------------------
     * 1. PRICE INPUT AUTO-FORMATTING (.input-harga)
     * ---------------------------------------------------- */
    var hargaInputs = document.querySelectorAll('.input-harga');
    hargaInputs.forEach(function(input) {
        // Format initial value if exists
        if (input.value) {
            input.value = formatRupiah(input.value);
        }

        // Event listener for typing
        input.addEventListener('input', function(e) {
            var rawValue = e.target.value.replace(/[^0-9]/g, '');
            e.target.value = formatRupiah(rawValue);
        });
    });

    // Before form submit, strip Rupiah formatting so DB gets a clean integer
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            var formHargaInputs = form.querySelectorAll('.input-harga');
            formHargaInputs.forEach(function(input) {
                input.value = removeRupiahFormat(input.value);
            });
        });
    });

    /* ----------------------------------------------------
     * 2. REAL-TIME TABLE SEARCH (#tableSearch)
     * ---------------------------------------------------- */
    var searchInput = document.getElementById('tableSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            var filter = e.target.value.toLowerCase().trim();
            var tables = document.querySelectorAll('table');
            
            tables.forEach(function(table) {
                var tbody = table.querySelector('tbody');
                if (!tbody) return;
                var rows = tbody.querySelectorAll('tr');
                
                rows.forEach(function(row) {
                    var cells = row.querySelectorAll('td');
                    var match = false;
                    
                    // Check all cells (skip columns like 'Actions' for cleaner match)
                    for (var i = 0; i < cells.length; i++) {
                        // Skip the last cell if it contains action buttons
                        if (i === cells.length - 1 && (cells[i].querySelector('a') || cells[i].querySelector('button'))) {
                            continue;
                        }
                        if (cells[i].innerText.toLowerCase().indexOf(filter) > -1) {
                            match = true;
                            break;
                        }
                    }
                    
                    if (match) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    }

    /* ----------------------------------------------------
     * 3. DISMISS FLASH SESSIONS AS TOASTS
     * ---------------------------------------------------- */
    var flashMessageEl = document.getElementById('flash-message');
    if (flashMessageEl) {
        var message = flashMessageEl.getAttribute('data-message');
        var type = flashMessageEl.getAttribute('data-type'); // success or error
        if (message) {
            showToast(message, type);
        }
    }
});
