document.addEventListener('DOMContentLoaded', function () {
    // Navbar scroll effect
    const navbar = document.querySelector('.navbar-blog');
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
            } else {
                navbar.style.boxShadow = '0 2px 4px rgba(0,0,0,0.08)';
            }
        });
    }

    // Auto close alerts
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function () {
                alert.remove();
            }, 500);
        }, 5000);
    });

    // Smooth scroll
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#') {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });

    // Tooltip init
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    if (tooltips.length) {
        tooltips.forEach(t => new bootstrap.Tooltip(t));
    }

    // Confirm deletes
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm || 'Are you sure?')) {
                e.preventDefault();
            }
        });
    });

    // AJAX Search
    const searchForm = document.getElementById('ajax-search-form');
    const searchInput = document.getElementById('ajax-search-input');
    const searchResults = document.getElementById('search-results');

    if (searchForm && searchInput && searchResults) {
        let searchTimeout;

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const keyword = this.value.trim();

            if (keyword.length < 2) {
                searchResults.innerHTML = '';
                searchResults.classList.remove('show');
                return;
            }

            searchTimeout = setTimeout(function () {
                fetch('/search?q=' + encodeURIComponent(keyword), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data.results && data.results.length > 0) {
                            var html = '';
                            data.results.forEach(function (blog) {
                                html += '<a href="/blog/' + blog.slug + '" class="ajax-search-item">';
                                html += '<img src="' + (blog.featured_image_url || 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=50&h=50&fit=crop') + '" alt="' + blog.title + '">';
                                html += '<div class="ajax-search-info">';
                                html += '<strong>' + blog.title + '</strong>';
                                html += '<small>' + blog.category_name + ' &middot; ' + blog.published_at + '</small>';
                                html += '</div>';
                                html += '</a>';
                            });
                            searchResults.innerHTML = html;
                            searchResults.classList.add('show');
                        } else {
                            searchResults.innerHTML = '<div class="ajax-search-empty">No results found</div>';
                            searchResults.classList.add('show');
                        }
                    });
            }, 400);
        });

        document.addEventListener('click', function (e) {
            if (!searchForm.contains(e.target)) {
                searchResults.classList.remove('show');
            }
        });
    }
});
