document.addEventListener('DOMContentLoaded', function() {
    console.log('Property Hub - Website Loaded Successfully');

    const alerts = document.querySelectorAll('.alert-dismissible');
    if (alerts.length > 0) {
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    }

    const searchForm = document.querySelector('form[action*="search"]');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = this.querySelector('input[name="search"]');
            if (searchInput && !searchInput.value.trim()) {
                e.preventDefault();
                alert('Please enter a search term');
                searchInput.focus();
            }
        });
    }

    const priceInputs = document.querySelectorAll('input[name="min_price"], input[name="max_price"]');
    priceInputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value < 0) {
                this.value = 0;
            }
        });
    });

    const filterCards = document.querySelectorAll('.card .card-header');
    filterCards.forEach(header => {
        if (header.textContent.includes('Filter Properties')) {
            console.log('Filter functionality active');
        }
    });

    const propertyCards = document.querySelectorAll('.property-card');
    propertyCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.cursor = 'pointer';
        });
    });

    const contactForm = document.querySelector('form[method="POST"]');
    if (contactForm && contactForm.querySelector('textarea[name="message"]')) {
        contactForm.addEventListener('submit', function(e) {
            const messageField = this.querySelector('textarea[name="message"]');
            if (messageField && messageField.value.trim().length < 10) {
                e.preventDefault();
                alert('Please enter a message with at least 10 characters');
                messageField.focus();
            }
        });
    }

    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            const files = this.files;
            if (files.length > 0) {
                console.log(`${files.length} file(s) selected`);
            }
        });
    });

    const navLinks = document.querySelectorAll('.nav-link');
    const currentPath = window.location.pathname;
    navLinks.forEach(link => {
        if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    console.log('Property Hub initialized');
});

function formatCurrency(amount) {
    return '$' + amount.toLocaleString('en-US');
}

function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

window.addEventListener('load', function() {
    const images = document.querySelectorAll('img');
    images.forEach(img => {
        if (!img.complete) {
            img.style.opacity = '0';
            img.style.transition = 'opacity 0.3s';
            img.addEventListener('load', function() {
                this.style.opacity = '1';
            });
        }
    });
});
