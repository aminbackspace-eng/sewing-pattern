// DOM Elements
const searchInput = document.getElementById('main-search');
const searchResults = document.getElementById('search-results');
const searchSuggestions = document.getElementById('search-suggestions');
const productGrid = document.getElementById('product-grid');

let globalPatterns = [];

// Initialize
document.addEventListener('DOMContentLoaded', async () => {
    initMobileNav();
    await fetchPatterns();
    initSearch();
    renderFeaturedProducts();
    initAnimations();
    initHeaderScroll();
});

function initMobileNav() {
    const toggle = document.getElementById('mobile-nav-toggle');
    const nav = document.querySelector('.nav-links');
    const backdrop = document.getElementById('nav-backdrop');
    const hasMegaItems = document.querySelectorAll('.has-mega');

    if (!toggle || !nav) return;

    toggle.addEventListener('click', () => {
        nav.classList.toggle('active');
        if (backdrop) backdrop.classList.toggle('active');
        toggle.querySelector('i').classList.toggle('fa-bars');
        toggle.querySelector('i').classList.toggle('fa-times');
    });

    // Handle Mega Menu Accordion on Mobile
    hasMegaItems.forEach(item => {
        const link = item.querySelector('a');
        const chevron = item.querySelector('i.fa-chevron-down');

        link.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                e.preventDefault();

                // Close other open mega menus
                hasMegaItems.forEach(otherItem => {
                    if (otherItem !== item && otherItem.classList.contains('open')) {
                        otherItem.classList.remove('open');
                        const otherChevron = otherItem.querySelector('i.fa-chevron-down');
                        if (otherChevron) otherChevron.style.transform = 'rotate(0deg)';
                    }
                });

                item.classList.toggle('open');
                if (chevron) {
                    chevron.style.transform = item.classList.contains('open') ? 'rotate(180deg)' : 'rotate(0deg)';
                }
            }
        });
    });

    // Mobile Search Toggle
    const searchGroup = document.querySelector('.search-input-group');
    const searchIcon = document.querySelector('.search-icon');

    if (searchIcon && searchGroup) {
        searchIcon.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                e.stopPropagation();
                searchGroup.classList.toggle('active');
                if (searchGroup.classList.contains('active')) {
                    searchGroup.querySelector('input').focus();
                }
            }
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
        const isClickInsideNav = nav.contains(e.target);
        const isClickOnToggle = toggle.contains(e.target);
        const isClickOnBackdrop = backdrop && backdrop.contains(e.target);

        if ((isClickOnBackdrop || (!isClickInsideNav && !isClickOnToggle)) && nav.classList.contains('active')) {
            nav.classList.remove('active');
            if (backdrop) backdrop.classList.remove('active');
            toggle.querySelector('i').classList.add('fa-bars');
            toggle.querySelector('i').classList.remove('fa-times');

            // Also close all open mega menus
            hasMegaItems.forEach(item => {
                item.classList.remove('open');
                const chevron = item.querySelector('i.fa-chevron-down');
                if (chevron) chevron.style.transform = 'rotate(0deg)';
            });
        }

        // Close search when clicking outside
        if (searchGroup && !searchGroup.contains(e.target) && searchGroup.classList.contains('active')) {
            searchGroup.classList.remove('active');
        }
    });
}

function initAnimations() {
    // Scroll Reveal Observer
    const revealCallback = (entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    };

    const revealObserver = new IntersectionObserver(revealCallback, {
        threshold: 0.15
    });

    // Apply reveal to elements that might be there or added later
    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

    // Observe future elements if needed (optional)
    const mutationObserver = new MutationObserver(mutations => {
        mutations.forEach(mutation => {
            mutation.addedNodes.forEach(node => {
                if (node.nodeType === 1 && node.classList.contains('reveal')) {
                    revealObserver.observe(node);
                }
                // Check children
                if (node.nodeType === 1) {
                    node.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
                }
            });
        });
    });

    mutationObserver.observe(document.body, { childList: true, subtree: true });
}

function initHeaderScroll() {
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(255, 255, 255, 0.9)';
            navbar.style.backdropFilter = 'blur(10px)';
            navbar.style.boxShadow = '0 5px 20px rgba(0,0,0,0.05)';
        } else {
            navbar.style.background = 'transparent';
            navbar.style.backdropFilter = 'none';
            navbar.style.boxShadow = 'none';
        }
    });
}

async function fetchPatterns() {
    try {
        const basePath = getBasePath();
        const response = await fetch(`${basePath}actions/get_patterns.php`);
        globalPatterns = await response.json();
    } catch (error) {
        console.error('Error fetching patterns:', error);
    }
}

function getBasePath() {
    const script = document.querySelector('script[src*="main.js"]');
    return script ? script.src.split('js/main.js')[0] : './';
}

function initSearch() {
    if (!searchInput || !searchResults) return;

    if (searchSuggestions && globalPatterns.length > 0) {
        const uniqueNames = [...new Set(globalPatterns.map(p => p.name))].sort();
        searchSuggestions.innerHTML = uniqueNames.map(name => `<option value="${name}">`).join('');
    }

    const basePath = getBasePath();

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        if (query.length < 1) { searchResults.style.display = 'none'; return; }

        const matches = globalPatterns.filter(p =>
            p.name.toLowerCase().includes(query) ||
            p.category.toLowerCase().includes(query)
        ).slice(0, 6);

        if (matches.length > 0) {
            searchResults.innerHTML = matches.map(p => `
                <a href="${basePath}pages/product-detail.php?id=${p.id}" class="search-result-item">
                    <img src="${p.image.startsWith('http') ? p.image : basePath + p.image}" alt="${p.name}">
                    <div class="search-result-info">
                        <h4>${p.name}</h4>
                        <span style="display: block; font-size: 0.75rem; color: var(--primary-dark); font-weight: 700; text-transform: uppercase; margin-bottom: 2px;">${p.category}</span>
                                <div style="display: flex; flex-direction: column;">
                                    ${p.on_sale != '0' && p.sale_price > 0 ? `
                                        <span style="font-weight: 800; color: var(--primary-color);">$${parseFloat(p.sale_price).toFixed(2)}</span>
                                        <span style="font-size: 0.65rem; text-decoration: line-through; color: var(--text-muted);">$${parseFloat(p.price).toFixed(2)}</span>
                                    ` : `
                                        <span style="font-weight: 800; color: var(--text-main);">$${parseFloat(p.price).toFixed(2)}</span>
                                    `}
                                </div>
                                <span style="font-size: 0.7rem; background: #eee; padding: 2px 6px; border-radius: 4px;">${p.level}</span>
                            </div>
                        </div>
                    </a>
            `).join('');
            searchResults.style.display = 'block';
        } else {
            searchResults.innerHTML = `<div style="padding: 20px; text-align: center;"><p style="color: var(--text-muted); font-size: 0.85rem;">No results found for "${e.target.value}"</p></div>`;
            searchResults.style.display = 'block';
        }
    });

    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) searchResults.style.display = 'none';
    });
}

function renderFeaturedProducts() {
    if (!productGrid || globalPatterns.length === 0) return;
    const featured = globalPatterns.slice(0, 4);
    productGrid.innerHTML = featured.map((p, index) => `
        <div class="pattern-card reveal" style="transition-delay: ${index * 0.1}s">
            <div class="pattern-image" onclick="window.location.href='pages/product-detail.php?id=${p.id}'" style="cursor: pointer;">
                <span class="pattern-badge">${p.level}</span>
                ${p.on_sale != '0' ? `<span class="sale-badge">SALE</span>` : ''}
                <img src="${p.image.startsWith('http') ? p.image : p.image}" alt="${p.name}">
                <div class="pattern-actions">
                    <button class="action-btn" onclick="event.stopPropagation(); window.location.href='pages/product-detail.php?id=${p.id}'"><i class="fas fa-eye"></i></button>
                    <button class="action-btn bag-btn" data-id="${p.id}" onclick="event.stopPropagation();"><i class="fas fa-shopping-bag"></i></button>
                </div>
            </div>
            <div class="pattern-info">
                <div class="pattern-meta">
                    <h3 class="pattern-name" onclick="window.location.href='pages/product-detail.php?id=${p.id}'" style="cursor: pointer;">${p.name}</h3>
                    <div style="display: flex; flex-direction: column; align-items: flex-end;">
                        ${p.on_sale != '0' && p.sale_price > 0 ? `
                            <span class="pattern-price sale-price">$${parseFloat(p.sale_price).toFixed(2)}</span>
                            <span class="original-price">$${parseFloat(p.price).toFixed(2)}</span>
                        ` : `
                            <span class="pattern-price">$${parseFloat(p.price).toFixed(2)}</span>
                        `}
                    </div>
                </div>
                <div class="pattern-download-tag">
                    <a href="${basePath}actions/download_pattern.php?id=${p.id}" class="hover:text-primary transition-colors">
                        <i class="fas fa-file-pdf"></i> Instant PDF Download
                    </a>
                </div>
            </div>
        </div>
    `).join('');

    document.querySelectorAll('.bag-btn').forEach(btn => {
        btn.onclick = () => {
            const id = parseInt(btn.dataset.id);
            const p = globalPatterns.find(p => parseInt(p.id) === id);
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const ex = cart.find(i => parseInt(i.id) === id);
            if (ex) ex.quantity++; else cart.push({ ...p, quantity: 1 });
            localStorage.setItem('cart', JSON.stringify(cart));
            alert(`${p.name} added!`);
            if (typeof updateNavbarCounts === 'function') updateNavbarCounts();
        }
    });
}
