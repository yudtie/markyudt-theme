// ============================================================
// markyudt.com — main.js
// Vanilla JS only — no jQuery, no Elementor dependencies
// ============================================================

document.addEventListener('DOMContentLoaded', function () {


    // ----------------------------------------------------------
    // Mobile Nav Toggle
    // ----------------------------------------------------------
    const navToggle = document.querySelector('.nav-toggle');
    const siteHeader = document.querySelector('.site-header');

    if (navToggle && siteHeader) {
        navToggle.addEventListener('click', () => {
            const isOpen = siteHeader.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen);
        });

        // Close menu when a nav link is clicked
        document.querySelectorAll('.nav-menu__link').forEach(link => {
            link.addEventListener('click', () => {
                setTimeout(() => {
                    siteHeader.classList.remove('open');
                    navToggle.setAttribute('aria-expanded', false);
                }, 300);
            });
        });
    }

    // ----------------------------------------------------------
    // Logo Carousel — slides in from right, exits to left
    // ----------------------------------------------------------
    const logoSlides = document.querySelectorAll('.hero-logos__slide');
    if ( logoSlides.length > 0 ) {
        let current = 0;

        function advanceLogo() {
            const currentSlide = logoSlides[current];
            current = (current + 1) % logoSlides.length;
            const nextSlide = logoSlides[current];

            // Slide current out to left
            currentSlide.classList.add('is-exiting');
            currentSlide.classList.remove('is-active');

            // Position next off-screen right then slide in
            nextSlide.classList.add('is-entering');
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    nextSlide.classList.remove('is-entering');
                    nextSlide.classList.add('is-active');
                });
            });

            // Clean up exit class after animation
            setTimeout(() => {
                currentSlide.classList.remove('is-exiting');
            }, 600);
        }

        setInterval(advanceLogo, 2500);
    }


    // ----------------------------------------------------------
    // Header — glassmorphism scroll effect
    // ----------------------------------------------------------
    // const header = document.querySelector('.site-header');
    // if (header) {
    //     window.addEventListener('scroll', function () {
    //         header.classList.toggle('scrolled', window.scrollY > 50);
    //     });
    // }


    // ----------------------------------------------------------
    // Intersection Observer — scroll-triggered fade-in
    // Add class="fade-in-section" to any element you want to
    // animate in on scroll
    // ----------------------------------------------------------
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });

    document.querySelectorAll('.fade-in-section').forEach(el => fadeObserver.observe(el));


    // ----------------------------------------------------------
    // Smooth scroll — anchor links
    // Handles both #anchor and /#anchor formats
    // ----------------------------------------------------------
    document.querySelectorAll('a[href^="#"], a[href*="/#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href === '#') return;

            const targetId = href.includes('#') ? '#' + href.split('#')[1] : href;
            const targetElement = document.querySelector(targetId);

            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });


    // ----------------------------------------------------------
    // Horizontal parallax rows
    // Add class="portfolio-parallax-row" to a section wrapper
    // Add class="parallax-track" to the inner scrolling element
    // Add data-parallax-direction="left" or "right" to the row
    // ----------------------------------------------------------
    let parallaxInitialized = false;

    function initParallaxScrolling() {
        const parallaxRows = document.querySelectorAll('.portfolio-parallax-row');
        if (parallaxRows.length === 0) return;
        if (parallaxInitialized) return;
        parallaxInitialized = true;

        function updateParallax() {
            parallaxRows.forEach(row => {
                const track = row.querySelector('.parallax-track');
                if (!track) return;

                const rect = row.getBoundingClientRect();
                const windowHeight = window.innerHeight;

                if (rect.top < windowHeight && rect.bottom > 0) {
                    const scrollProgress = (windowHeight - rect.top) / (windowHeight + rect.height);
                    const clampedProgress = Math.max(0, Math.min(1, scrollProgress));
                    const maxOffset = 200;
                    const offset = (clampedProgress - 0.5) * maxOffset * 2;
                    const direction = row.getAttribute('data-parallax-direction');

                    track.style.transform = direction === 'left'
                        ? `translateX(${-offset}px)`
                        : `translateX(${offset}px)`;
                }
            });
        }

        let ticking = false;
        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(function () {
                    updateParallax();
                    ticking = false;
                });
                ticking = true;
            }
        });

        updateParallax();
    }

    initParallaxScrolling();


    // ----------------------------------------------------------
    // Show More — expandable work groups
    // ----------------------------------------------------------
    document.querySelectorAll('.show-more-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const group = this.closest('.work-group');
            if (!group) return;

            // Show all hidden cards
            group.querySelectorAll('.project-card--hidden').forEach(card => {
                card.style.display = 'block';
            });

            // Hide the button
            this.closest('.work-group__more').style.display = 'none';

            // Save state in URL
            const groupId = group.id;
            if (groupId) {
                history.pushState(null, null, '#' + groupId + '-expanded');
            }
        });
    });

    // Restore expanded state on page load
    if (window.location.hash && window.location.hash.endsWith('-expanded')) {
        const groupId = window.location.hash.replace('#', '').replace('-expanded', '');
        const group = document.getElementById(groupId);
        if (group) {
            group.querySelectorAll('.project-card--hidden').forEach(card => {
                card.style.display = 'block';
            });
            const moreBtn = group.querySelector('.work-group__more');
            if (moreBtn) moreBtn.style.display = 'none';
        }
    }

    // ----------------------------------------------------------
    // Project Gallery Slider — infinite loop
    // ----------------------------------------------------------
    const galleryEl = document.querySelector('.project-media__gallery');

    if ( galleryEl ) {
        const track = galleryEl.querySelector('.project-media__gallery-track');
        const totalOriginal = track.querySelectorAll('.project-media__gallery-item').length / 2;

        if ( totalOriginal > 3 ) {
            let current = 0;

            function getItemWidth() {
                return track.querySelector('.project-media__gallery-item').offsetWidth + 16;
            }

            setInterval(() => {
                current++;
                const itemWidth = getItemWidth();
                track.style.transition = 'transform 0.5s ease';
                track.style.transform = `translateX(-${current * itemWidth}px)`;

                // When we've scrolled through all originals, jump back to start
                if (current >= totalOriginal) {
                    setTimeout(() => {
                        track.style.transition = 'none';
                        current = 0;
                        track.style.transform = `translateX(0px)`;
                    }, 520);
                }
            }, 3000);
        }
    }

    // ----------------------------------------------------------
    // Testimonials Carousel — slide transition
    // ----------------------------------------------------------
    const testimonialsCarousel = document.querySelector('.testimonials-carousel');

    if (testimonialsCarousel) {
        const items = testimonialsCarousel.querySelectorAll('.testimonial-item');
        if (items.length > 1) {
            let currentTestimonial = 0;
            let isAnimating = false;

            // Set up carousel structure
            testimonialsCarousel.style.overflow = 'hidden';
            testimonialsCarousel.style.position = 'relative';

            items.forEach((item, i) => {
                item.style.position = 'absolute';
                item.style.top = '0';
                item.style.left = '0';
                item.style.width = '100%';
                item.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
                if (i === 0) {
                    item.style.transform = 'translateX(0)';
                    item.style.opacity = '1';
                } else {
                    item.style.transform = 'translateX(100%)';
                    item.style.opacity = '0';
                }
            });

            // Set container height based on first item
            function updateHeight() {
                testimonialsCarousel.style.height = items[currentTestimonial].offsetHeight + 'px';
            }
            updateHeight();
            window.addEventListener('resize', updateHeight);

            function slideTestimonial(newIndex, direction) {
                if (isAnimating) return;
                isAnimating = true;

                const current = items[currentTestimonial];
                const next = items[newIndex];

                // Position next item off-screen
                next.style.transition = 'none';
                next.style.transform = direction === 'left' ? 'translateX(100%)' : 'translateX(-100%)';
                next.style.opacity = '1';

                // Force reflow
                next.offsetHeight;

                // Animate both
                next.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
                current.style.transition = 'transform 0.5s ease, opacity 0.5s ease';

                next.style.transform = 'translateX(0)';
                current.style.transform = direction === 'left' ? 'translateX(-100%)' : 'translateX(100%)';

                // Update height for new slide
                testimonialsCarousel.style.height = next.offsetHeight + 'px';

                setTimeout(() => {
                    current.style.opacity = '0';
                    currentTestimonial = newIndex;
                    isAnimating = false;
                }, 500);
            }

            function nextTestimonial() {
                const newIndex = (currentTestimonial + 1) % items.length;
                slideTestimonial(newIndex, 'left');
            }

            function prevTestimonial() {
                const newIndex = (currentTestimonial - 1 + items.length) % items.length;
                slideTestimonial(newIndex, 'right');
            }

            // Create nav arrows
            const wrapper = testimonialsCarousel.closest('.testimonials-wrapper');
            if (wrapper) {
                wrapper.style.position = 'relative';

                const prevBtn = document.createElement('button');
                prevBtn.className = 'testimonials-nav testimonials-nav--prev';
                prevBtn.innerHTML = '&#8249;';
                prevBtn.setAttribute('aria-label', 'Previous testimonial');

                const nextBtn = document.createElement('button');
                nextBtn.className = 'testimonials-nav testimonials-nav--next';
                nextBtn.innerHTML = '&#8250;';
                nextBtn.setAttribute('aria-label', 'Next testimonial');

                wrapper.appendChild(prevBtn);
                wrapper.appendChild(nextBtn);

                prevBtn.addEventListener('click', prevTestimonial);
                nextBtn.addEventListener('click', nextTestimonial);
            }

            // Auto-advance every 8 seconds
            setInterval(nextTestimonial, 8000);
        }
    }

    // ----------------------------------------------------------
    // Vimeo lightbox
    // ----------------------------------------------------------
    const lightbox = document.getElementById('vimeo-lightbox');
    if (!lightbox) {
        // no lightbox on this page, skip
    } else {
        const embed = lightbox.querySelector('.vimeo-lightbox__embed');
        const closeBtn = lightbox.querySelector('.vimeo-lightbox__close');
        const triggers = document.querySelectorAll('.project-card--video .project-card__trigger');

        console.log('Vimeo lightbox init — found', triggers.length, 'video cards');

        function openLightbox(vimeoId) {
            const iframe = document.createElement('iframe');
            iframe.src = `https://player.vimeo.com/video/${vimeoId}?autoplay=1&title=0&byline=0&portrait=0`;
            iframe.allow = 'autoplay; fullscreen; picture-in-picture';
            iframe.setAttribute('allowfullscreen', '');
            embed.appendChild(iframe);

            lightbox.classList.add('is-open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.classList.add('lightbox-open');
            closeBtn.focus();
        }

        function closeLightbox() {
            lightbox.classList.remove('is-open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('lightbox-open');
            embed.innerHTML = '';
        }

        triggers.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const id = btn.dataset.vimeoId;
                console.log('Card clicked, vimeo id:', id);
                if (id) openLightbox(id);
            });
        });

        closeBtn.addEventListener('click', closeLightbox);

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightbox.classList.contains('is-open')) {
                closeLightbox();
            }
        });
    }

    
}); // end DOMContentLoaded