document.addEventListener('DOMContentLoaded', () => {
    // Theme Toggle Logic
    const themeToggle = document.getElementById('theme-toggle');
    if(themeToggle) {
        themeToggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('mazen_theme', isDark ? 'dark' : 'light');
            
            // Icon animation
            const icon = themeToggle.querySelector('i:not(.hidden)');
            if(icon) {
                icon.style.transform = 'rotate(360deg) scale(1.2)';
                setTimeout(() => {
                    icon.style.transform = '';
                }, 500);
            }
        });
    }

    // Scroll Reveal Reveal (Legacy support if any elements still use .reveal)
    const reveals = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        const elementVisible = 100;
        reveals.forEach((reveal) => {
            const elementTop = reveal.getBoundingClientRect().top;
            if (elementTop < windowHeight - elementVisible) {
                reveal.classList.add('active');
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll();

    // Page Loader
    const loader = document.getElementById('loader');
    window.addEventListener('load', () => {
        setTimeout(() => {
            if(loader) loader.classList.add('fade-out');
        }, 500);
    });

    // Hero Parallax
    const heroParallax = document.getElementById('hero-parallax');
    if(heroParallax) {
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            heroParallax.style.transform = `translate3d(0, ${scrolled * 0.4}px, 0)`;
        });
    }

    // Custom Cursor
    const cursor = document.getElementById('custom-cursor');
    const cursorDot = document.getElementById('custom-cursor-dot');
    if(cursor && cursorDot) {
        document.addEventListener('mousemove', (e) => {
            cursor.style.transform = `translate3d(${e.clientX}px, ${e.clientY}px, 0) translate(-50%, -50%)`;
            cursorDot.style.transform = `translate3d(${e.clientX}px, ${e.clientY}px, 0) translate(-50%, -50%)`;
        });
        const interactables = document.querySelectorAll('a, button, .cursor-pointer');
        interactables.forEach(el => {
            el.addEventListener('mouseenter', () => cursor.classList.add('hovered'));
            el.addEventListener('mouseleave', () => cursor.classList.remove('hovered'));
        });
    }

    // Intersection Observer for Scroll Reveal (.reveal-on-scroll)
    const revealElements = document.querySelectorAll('.reveal-on-scroll');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.15 });
    revealElements.forEach(el => revealObserver.observe(el));

    // Navbar Scroll Effect
    const navbar = document.querySelector('nav');
    if(navbar) {
        window.addEventListener('scroll', () => {
            if(window.scrollY > 20) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Live Search
    updateCartCount();
    const searchInput = document.getElementById('live-search');
    const searchResults = document.getElementById('search-results');
    if (searchInput && searchResults) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            if (query.length > 1) {
                searchResults.style.display = 'block';
                searchResults.innerHTML = '<div class="p-4 text-center text-gray-500">Searching...</div>';
                fetch(`pages/ajax_search.php?q=${encodeURIComponent(query)}`)
                    .then(res => res.text())
                    .then(data => { searchResults.innerHTML = data; })
                    .catch(() => { searchResults.innerHTML = '<div class="p-4 text-center text-red-500">Error</div>'; });
            } else {
                searchResults.style.display = 'none';
            }
        });
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.style.display = 'none';
            }
        });
    }

    // Scroll to Top
    const scrollTopBtn = document.getElementById('scroll-top-btn');
    if(scrollTopBtn) {
        window.addEventListener('scroll', () => {
            if(window.scrollY > 300) {
                scrollTopBtn.classList.add('visible');
            } else {
                scrollTopBtn.classList.remove('visible');
            }
        });
        scrollTopBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('mazen_cart')) || [];
    const count = cart.reduce((total, item) => total + item.quantity, 0);
    const countEl = document.getElementById('cart-count');
    if (countEl) countEl.innerText = count;
}

function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if(!container) return;
    const toast = document.createElement('div');
    toast.className = 'toast';
    let icon = type === 'success' ? '<i class="fas fa-check-circle text-neonBlue text-xl"></i>' : '<i class="fas fa-info-circle text-neonPurple text-xl"></i>';
    toast.innerHTML = `${icon} <div class="font-medium text-sm">${message}</div>`;
    container.appendChild(toast);
    setTimeout(() => { toast.classList.add('show'); }, 10);
    setTimeout(() => {
        toast.classList.remove('show');
        toast.classList.add('hide');
        setTimeout(() => toast.remove(), 400);
    }, 3000);
}

function addToCart(id, name, price, image) {
    let cart = JSON.parse(localStorage.getItem('mazen_cart')) || [];
    const existing = cart.find(item => item.id === id);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({id, name, price: parseFloat(price), image, quantity: 1});
    }
    localStorage.setItem('mazen_cart', JSON.stringify(cart));
    updateCartCount();
    showToast('Product added to cart!', 'success');
}

function trackRecentlyViewed(id, name, price, image) {
    let viewed = JSON.parse(localStorage.getItem('mazen_recent')) || [];
    const existingIndex = viewed.findIndex(item => item.id == id);
    if(existingIndex > -1) { viewed.splice(existingIndex, 1); }
    viewed.unshift({id, name, price: parseFloat(price), image});
    if(viewed.length > 8) { viewed.pop(); }
    localStorage.setItem('mazen_recent', JSON.stringify(viewed));
}
