
console.log('hoi js');


/* Initialization of all available modules. */

document.addEventListener('DOMContentLoaded', () => {

    initImageGallery();
    initMobileMenu();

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
