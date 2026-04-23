document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('header');
    const zoomImages = document.querySelectorAll('.scroll-zoom');
    const hamburger = document.getElementById('hamburger-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeBtn = document.getElementById('close-menu-btn');
    
    // Mobile Menu Toggle
    if (hamburger && mobileMenu) {
        hamburger.addEventListener('click', () => {
            mobileMenu.classList.add('active');
        });
    }

    if (closeBtn && mobileMenu) {
        closeBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
        });
    }

    // Close menu when clicking links
    const mobileLinks = document.querySelectorAll('.mobile-nav-links a');
    if (mobileMenu) {
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
            });
        });
    }

    // Header Scroll Effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
            document.body.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
            document.body.classList.remove('scrolled');
        }

        // Scroll Zoom Animation
        zoomImages.forEach(img => {
            const rect = img.getBoundingClientRect();
            const windowHeight = window.innerHeight;
            
            // Calculate how far the image is through the viewport (0 to 1)
            const visiblePct = Math.max(0, Math.min(1, (windowHeight - rect.top) / (windowHeight + rect.height)));
            
            if (visiblePct > 0 && visiblePct < 1) {
                // Scale from 1 to 1.3 based on visibility
                const scale = 1 + (visiblePct * 0.3);
                img.style.transform = `scale(${scale})`;
            }
        });
    });

    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        question.addEventListener('click', () => {
            const isOpen = item.classList.contains('open');
            // Close all items
            faqItems.forEach(i => i.classList.remove('open'));
            // Toggle the clicked item
            if (!isOpen) {
                item.classList.add('open');
            }
        });
    });

    // Product Filtering Logic
    const filterBtns = document.querySelectorAll('.filter-btn');
    const productItems = document.querySelectorAll('.product-item');

    if (filterBtns.length > 0) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filterValue = btn.getAttribute('data-filter');

                productItems.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'flex';
                        setTimeout(() => {
                            item.style.opacity = '1';
                            item.style.transform = 'translateY(0)';
                        }, 50);
                    } else {
                        item.style.opacity = '0';
                        item.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            item.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Initial animation for products
        productItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            item.style.transition = 'all 0.6s ease';
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, 100 * index);
        });
    }

    // Scroll Fade Animation (for index.html and other pages)
    const fadeElements = document.querySelectorAll('.fade-up');
    const observerOptions = {
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, observerOptions);

    fadeElements.forEach(el => observer.observe(el));

    // =========================================
    // Product Detail Page Logic
    // =========================================

    // Mobile Spec Accordion
    const specItems = document.querySelectorAll('.spec-item');
    specItems.forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth < 768) {
                const icon = item.querySelector('i');
                if (icon) {
                    icon.classList.toggle('ri-add-line');
                    icon.classList.toggle('ri-subtract-line');
                }
            }
        });
    });

    // Main image fade transition on Livewire update
    document.addEventListener('livewire:updated', () => {
        const mainImg = document.getElementById('main-product-img');
        if (mainImg) {
            mainImg.style.opacity = '0';
            setTimeout(() => { mainImg.style.opacity = '1'; }, 50);
            mainImg.style.transition = 'opacity 0.3s ease';
        }

        // Re-observe new fade-up elements
        document.querySelectorAll('.fade-up:not(.visible)').forEach(el => observer.observe(el));
    });
});

