// Modern JavaScript for St Andrew Catholic Church Homepage

document.addEventListener('DOMContentLoaded', function() {
    // Mobile Navigation Toggle
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');

    navToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
    });

    // Close mobile menu when clicking on a link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
        });
    });

    // Hero Slider Functionality
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    let currentSlide = 0;

    function showSlide(index) {
        // Remove active class from all slides and dots
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Add active class to current slide and dot
        slides[index].classList.add('active');
        dots[index].classList.add('active');
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(currentSlide);
    }

    // Event listeners for slider controls
    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);

    // Dot navigation
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });

    // Auto-play slider
    setInterval(nextSlide, 5000);

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Handle Mass Schedule link in hero section
    const massScheduleBtn = document.querySelector('.btn-hero.secondary');
    if (massScheduleBtn) {
        massScheduleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const massScheduleSection = document.querySelector('.mass-schedule-section');
            if (massScheduleSection) {
                massScheduleSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    }

    // Navbar background on scroll
    function handleScroll() {
        const navbar = document.getElementById('navbar');
        if (navbar) {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
    }
    
    window.addEventListener('scroll', handleScroll);
    // Initial check
    handleScroll();

    // Contact form submission
    const contactForm = document.querySelector('.contact-form');
    // if (contactForm) {
    //     contactForm.addEventListener('submit', function(e) {
    //         e.preventDefault();
            
    //         // Get form data
    //         const formData = new FormData(this);
    //         const name = this.querySelector('input[type="text"]').value;
    //         const email = this.querySelector('input[type="email"]').value;
    //         const message = this.querySelector('textarea').value;

    //         // Simple validation
    //         if (!name || !email || !message) {
    //             alert('Please fill in all fields.');
    //             return;
    //         }

    //         // Show success message (replace with actual form submission)
    //         alert('Thank you for your message! We will get back to you soon.');
    //         this.reset();
    //     });
    // }

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll('.leader-card, .schedule-card, .sacrament-card, .giving-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });

    // Gallery and Merch category filtering
    const categoryBtns = document.querySelectorAll('.category-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    const merchItems = document.querySelectorAll('.merch-item');

    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const category = this.getAttribute('data-category');
            
            // Update active button
            categoryBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter gallery items
            galleryItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Filter merch items
            merchItems.forEach(item => {
                if (category === 'all' || item.getAttribute('data-category') === category) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });

    // Add loading animation
    window.addEventListener('load', function() {
        document.body.classList.add('loaded');
    });

    // Merch order functionality
    const orderBtns = document.querySelectorAll('.merch-item .btn');
    orderBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const merchItem = this.closest('.merch-item');
            const itemName = merchItem.querySelector('h4').textContent;
            const itemPrice = merchItem.querySelector('.merch-price').textContent;
            
            // Get selected options
            const selects = merchItem.querySelectorAll('select');
            let options = '';
            selects.forEach(select => {
                if (select.value) {
                    options += `${select.options[select.selectedIndex].text}, `;
                }
            });
            
            const message = `I would like to order: ${itemName} (${itemPrice})${options ? ' - Options: ' + options.slice(0, -2) : ''}. Please let me know how to proceed with the order.`;
            
            // Create WhatsApp link
            const whatsappUrl = `https://wa.me/2348065689922?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        });
    });

    // Merch card click to product detail page
    const merchCards = document.querySelectorAll('.merch-card');
    merchCards.forEach(card => {
        const productId = card.getAttribute('data-product');
        if (productId) {
            // Make image clickable
            const imageWrapper = card.querySelector('.merch-image-wrapper');
            if (imageWrapper) {
                imageWrapper.style.cursor = 'pointer';
                imageWrapper.addEventListener('click', () => {
                    window.location.href = `product-detail.html?product=${productId}`;
                });
            }

            // Make view details button work
            const viewBtn = card.querySelector('.merch-view-btn');
            if (viewBtn) {
                viewBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    window.location.href = `product-detail.html?product=${productId}`;
                });
            }
        }
    });
});

// Keyboard navigation for slider
document.addEventListener('keydown', function(e) {
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    
    if (e.key === 'ArrowLeft' && prevBtn) {
        prevBtn.click();
    } else if (e.key === 'ArrowRight' && nextBtn) {
        nextBtn.click();
    }
});