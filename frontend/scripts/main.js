
/* Initialization of all available modules. */

document.addEventListener('DOMContentLoaded', () => {

    initImageGallery();
    initMobileMenu();
    initCustomCursor();
    initCharacterCounters();

});


/* Mobile Navigation */

function initMobileMenu() {

    const header = document.querySelector('[data-layout="header"]');

    if (!header) {
        return;
    }

    const toggle = header.querySelector('.menu-toggle');
    const nav = header.querySelector('.nav-container');

    if (!toggle || !nav) {
        return;
    }


    /* Open and close mobile menu */

    function setMenuState(isOpen) {

        toggle.setAttribute(
            'aria-expanded',
            isOpen ? 'true' : 'false'
        );

        toggle.setAttribute(
            'aria-label',
            isOpen ? 'Menü schliessen' : 'Menü öffnen'
        );

    }

    toggle.addEventListener('click', () => {

        const isOpen = toggle.getAttribute('aria-expanded') === 'true';

        setMenuState(!isOpen);

    });


    /* Close menu after clicking a navigation link */

    nav.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', () => {

            setMenuState(false);

        });

    });


    /* Close menu when clicking outside */

    document.addEventListener('click', event => {

        if (!header.contains(event.target)) {

            setMenuState(false);

        }

    });


    /* Close menu with Escape key */

    document.addEventListener('keydown', event => {

        if (
            event.key === 'Escape' &&
            toggle.getAttribute('aria-expanded') === 'true'
        ) {

            setMenuState(false);
            toggle.focus();

        }

    });


    /* Reset mobile menu on desktop */

    window.matchMedia('(min-width: 769px)')
        .addEventListener('change', event => {

            if (event.matches) {

                setMenuState(false);

            }

        });

}


/* Image Gallery Module */

function initImageGallery() {

    const galleries = document.querySelectorAll(
        '[data-module="image-gallery"]'
    );

    galleries.forEach(gallery => {

        const track = gallery.querySelector('.gallery-track');
        const slides = gallery.querySelectorAll('.gallery-slide');
        const dots = gallery.querySelectorAll('.gallery-dot');

        if (!track || slides.length < 2) {
            return;
        }


        /* Update active pagination dot */

        function updateDots(activeIndex) {

            dots.forEach((dot, index) => {

                dot.classList.toggle('active', index === activeIndex);

                dot.setAttribute(
                    'aria-current',
                    index === activeIndex ? 'true' : 'false'
                );

            });

        }


        /* Navigation via pagination dots */

        dots.forEach((dot, index) => {

            dot.addEventListener('click', () => {

                track.scrollTo({
                    left: index * track.clientWidth,
                    behavior: 'smooth'
                });

            });

        });


        /* Update pagination on scroll and swipe */

        track.addEventListener('scroll', () => {

            const activeIndex = Math.round(
                track.scrollLeft / track.clientWidth
            );

            updateDots(activeIndex);

        }, { passive: true });


        /* Update gallery on window resize */

        window.addEventListener('resize', () => {

            const activeIndex = Array.from(dots).findIndex(
                dot => dot.classList.contains('active')
            );

            track.scrollTo({
                left: Math.max(0, activeIndex) * track.clientWidth,
                behavior: 'instant'
            });

        });

    });

}


/* Custom Cursor */

function initCustomCursor() {


    /* Check device and motion preferences */

    const media = window.matchMedia(
        '(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)'
    );


    /* Create cursor element */

    const cursor = document.createElement('div');

    cursor.classList.add('custom-cursor');
    cursor.setAttribute('aria-hidden', 'true');

    document.body.appendChild(cursor);


    /* Define hover elements */

    const hoverElements = [
        'a',
        'button',
        '[role="button"]',
        'h1',
        'h2',
        'h3',
        'h4',
        'h5',
        'h6',
        'p',
        'li',
        'blockquote',
        'figcaption',
        'label',
        'img',
        'svg',
        'video',
        '.project-card',
        '.project-category',
        '.gallery-dot',
        '.hero-title',
        '.hero-subline',
        '.title',
        '.quote',
        '.lead',
        '.copyright'
    ].join(', ');


    /* Define dark background elements */

    const darkElements = [
        '[data-layout="header"]',
        '[data-layout="footer"]',
        '[data-module="quote-block"]',
        '[data-module="hero-front"]',
        '[data-module="hero_front"]',
        '[data-module="project-hero"]',
        '.project-category',
        '.submit-button:not(:disabled)'
    ].join(', ');


    /* Preserve native cursor on form fields and embedded content */

    const nativeElements = [
        'input',
        'textarea',
        'select',
        '[contenteditable="true"]',
        'iframe',
        'button:disabled',
        '#wpadminbar'
    ].join(', ');


    /* Hide custom cursor */

    function hideCursor() {

        cursor.classList.remove(
            'is-visible',
            'is-hovering',
            'is-dark'
        );

    }


    /* Track mouse position without delay */

    document.addEventListener('pointermove', event => {

        if (!media.matches || event.pointerType !== 'mouse') {

            hideCursor();
            return;

        }

        const target = event.target;

        if (!(target instanceof Element)) {
            hideCursor();
            return;
        }

        if (target.closest(nativeElements)) {

            hideCursor();
            return;

        }


        /* Update cursor position immediately */

        cursor.style.left = `${event.clientX}px`;
        cursor.style.top = `${event.clientY}px`;


        /* Transparent cursor over text, images and links */

        cursor.classList.toggle(
            'is-hovering',
            !!target.closest(hoverElements)
        );


        /* Adjust cursor color to background */

        cursor.classList.toggle(
            'is-dark',
            !!target.closest(darkElements)
        );


        /* Show custom cursor */

        cursor.classList.add('is-visible');

    }, { passive: true });


    /* Hide cursor when leaving the website */

    document.documentElement.addEventListener(
        'pointerleave',
        hideCursor
    );

    window.addEventListener('blur', hideCursor);


    /* Hide cursor when entering embedded content */

    document.addEventListener('pointerover', event => {

        if (
            event.target instanceof Element &&
            event.target.closest(nativeElements)
        ) {

            hideCursor();

        }

    });


    /* Respect changes in device and motion preferences */

    media.addEventListener('change', hideCursor);

    document.addEventListener('visibilitychange', () => {

        if (document.hidden) {

            hideCursor();

        }

    });

}


/* Contact Form Character Counters */

function initCharacterCounters() {

    const counters = document.querySelectorAll(
        '[data-counter-for]'
    );

    counters.forEach(counter => {

        const field = document.getElementById(
            counter.dataset.counterFor
        );

        if (!field) {
            return;
        }


        /* Update character count */

        function updateCounter() {

            const currentLength = field.value.length;
            const maxLength = field.maxLength;

            counter.textContent =
                `${currentLength} / ${maxLength} Zeichen`;

            counter.classList.toggle(
                'is-limit',
                currentLength >= maxLength
            );

        }


        /* Update counter while typing */

        field.addEventListener('input', updateCounter);


        /* Initialize character counter */

        updateCounter();

    });

}
