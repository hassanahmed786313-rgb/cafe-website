document.addEventListener('DOMContentLoaded', function () {
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        link.addEventListener('click', function () {
            navLinks.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    // Admin sidebar mobile toggle
    const adminNavToggle = document.getElementById('adminNavToggle');
    const adminNavLinks = document.getElementById('adminNavLinks');
    if (adminNavToggle && adminNavLinks) {
        adminNavToggle.addEventListener('click', () => {
            const isOpen = adminNavLinks.classList.toggle('is-open');
            adminNavToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Subtle reveal-on-scroll for key content blocks. Progressive enhancement:
    // targets existing classes only, so no markup changes are required anywhere.
    const revealSelectors = '.feature-card, .menu-card, .info-card, .stat-card, .empty-state, .signature-banner';
    const revealTargets = document.querySelectorAll(revealSelectors);

    if ('IntersectionObserver' in window && revealTargets.length) {
        revealTargets.forEach(el => el.classList.add('reveal-on-scroll'));

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

        revealTargets.forEach(el => observer.observe(el));
    }

    // Back-to-top button
    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            backToTop.classList.toggle('is-visible', window.scrollY > 480);
        });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Menu search filter (progressive enhancement — only runs if #menuSearch exists on the page)
    const menuSearch = document.getElementById('menuSearch');
    if (menuSearch) {
        const cards = document.querySelectorAll('.menu-card');
        menuSearch.addEventListener('input', () => {
            const term = menuSearch.value.trim().toLowerCase();
            cards.forEach(card => {
                const nameEl = card.querySelector('h4');
                const name = nameEl ? nameEl.textContent.toLowerCase() : '';
                const col = card.closest('[class*="col-"]');
                if (col) {
                    col.style.display = name.includes(term) ? '' : 'none';
                }
            });
        });
    }
});
/* =========================================
   PAGE LOADER
========================================= */

function initLoader() {
    const loader = document.getElementById("loader");

    if (!loader) return;

    const startTime = performance.now();
    const minimumTime = 1200;
    const safetyTimeout = 3500;

    function hideLoader() {
        const elapsed = performance.now() - startTime;
        const remaining = Math.max(0, minimumTime - elapsed);

        setTimeout(() => {
            loader.classList.add("loader-hidden");
        }, remaining);
    }

    if (document.readyState === "complete") {
        hideLoader();
    } else {
        window.addEventListener("load", hideLoader, { once: true });
    }

    setTimeout(() => {
        loader.classList.add("loader-hidden");
    }, safetyTimeout);
}

initLoader();
/* =========================================
   HERO TYPING ANIMATION
========================================= */

function initTypingAnimation() {
    const element = document.getElementById("typedText");

    if (!element) return;

    const phrases = [
        "Slow mornings. Bold brews.",
        "Crafted coffee. Warm moments.",
        "Fresh flavors. Everyday rituals."
    ];

    let phraseIndex = 0;
    let characterIndex = 0;
    let deleting = false;

    const typingSpeed = 75;
    const deletingSpeed = 45;
    const pauseAfterTyping = 1800;
    const pauseAfterDeleting = 500;

    function type() {
        const currentPhrase = phrases[phraseIndex];

        if (!deleting) {
            element.textContent =
                currentPhrase.substring(0, characterIndex + 1);

            characterIndex++;

            if (characterIndex === currentPhrase.length) {
                deleting = true;

                setTimeout(type, pauseAfterTyping);
                return;
            }

            setTimeout(type, typingSpeed);

        } else {
            element.textContent =
                currentPhrase.substring(0, characterIndex - 1);

            characterIndex--;

            if (characterIndex === 0) {
                deleting = false;

                phraseIndex =
                    (phraseIndex + 1) % phrases.length;

                setTimeout(type, pauseAfterDeleting);
                return;
            }

            setTimeout(type, deletingSpeed);
        }
    }

    type();
}

initTypingAnimation();