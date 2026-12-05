const SWIPE_DURATION = 450;
const INSTANT_DESTINATION_KEY = 'myblog:instant-destination';
const SWIPE_WORDS = ['Joshinizing', 'Lonienizing', 'Bisoynizing', 'Sabianizing'];
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

let previousWord = null;
let navigationTimeout = null;
let revealTimeout = null;

function morphWord(container, word) {
    const previous = container.querySelector('.page-swipe-word.is-active');
    const next = document.createElement('span');

    next.className = 'page-swipe-word is-active is-entering';

    Array.from(word).forEach((character, index) => {
        const span = document.createElement('span');

        span.className = 'page-swipe-char';
        span.textContent = character;
        span.style.transitionDelay = `${index * 45}ms`;
        next.appendChild(span);
    });

    container.appendChild(next);

    if (previous) {
        previous.classList.remove('is-active');
        previous.classList.add('is-leaving');

        previous.querySelectorAll('.page-swipe-char').forEach((span, index) => {
            span.style.transitionDelay = `${index * 35}ms`;
        });

        window.setTimeout(() => previous.remove(), 700);
    }

    window.requestAnimationFrame(() => {
        window.requestAnimationFrame(() => next.classList.remove('is-entering'));
    });
}

function randomizeText(overlay) {
    const text = overlay.querySelector('.page-swipe-text');

    if (!text) {
        return;
    }

    const candidates = SWIPE_WORDS.filter((word) => word !== previousWord);
    const words = candidates.length > 0 ? candidates : SWIPE_WORDS;
    const word = words[Math.floor(Math.random() * words.length)];

    previousWord = word;
    morphWord(text, word);
}

function createOverlay(animateArrival) {
    const overlay = document.createElement('div');
    const text = document.createElement('span');

    overlay.className = animateArrival ? 'page-swipe is-covering' : 'page-swipe is-reset';
    overlay.setAttribute('aria-hidden', 'true');

    text.className = 'page-swipe-text';
    overlay.appendChild(text);
    randomizeText(overlay);

    document.body.appendChild(overlay);

    return overlay;
}

function reveal(overlay) {
    window.requestAnimationFrame(() => {
        window.requestAnimationFrame(() => {
            overlay.classList.remove('is-covering');
            overlay.classList.add('is-leaving');

            revealTimeout = window.setTimeout(() => {
                revealTimeout = null;
                overlay.classList.remove('is-leaving');
                overlay.classList.add('is-reset');
                void overlay.offsetWidth;
                overlay.classList.remove('is-reset');
            }, SWIPE_DURATION);
        });
    });
}

function initPageTransitions() {
    if (document.querySelector('.page-swipe')) {
        return;
    }

    let skipArrival = false;
    try {
        const target = window.sessionStorage.getItem(INSTANT_DESTINATION_KEY);
        window.sessionStorage.removeItem(INSTANT_DESTINATION_KEY);
        skipArrival = target === window.location.href;
    } catch {
        // Navigation still works if session storage is unavailable.
    }

    const navigation = performance.getEntriesByType('navigation')[0];
    const instantHistory = document.querySelector('[data-instant-history]') && navigation?.type === 'back_forward';
    const animateArrival = !prefersReducedMotion && !skipArrival && !instantHistory;
    const overlay = createOverlay(animateArrival);

    if (animateArrival) {
        reveal(overlay);
    }

    document.addEventListener('click', (event) => {
        if (
            event.defaultPrevented ||
            event.button !== 0 ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const link = event.target.closest('a');

        if (!link || !link.href || link.hasAttribute('download')) {
            return;
        }

        if (link.target && link.target !== '_self') {
            return;
        }

        const url = new URL(link.href, window.location.href);

        if (url.origin !== window.location.origin) {
            return;
        }

        if (url.pathname === window.location.pathname && url.search === window.location.search) {
            return;
        }

        if (link.hasAttribute('data-no-page-transition')) {
            try {
                window.sessionStorage.setItem(INSTANT_DESTINATION_KEY, url.href);
            } catch {
                // Leave normal link navigation available without storage.
            }
            return;
        }

        if (prefersReducedMotion) {
            return;
        }

        event.preventDefault();

        if (revealTimeout) {
            window.clearTimeout(revealTimeout);
            revealTimeout = null;
        }

        randomizeText(overlay);
        overlay.classList.remove('is-reset');
        overlay.classList.add('is-covering');

        navigationTimeout = window.setTimeout(() => {
            navigationTimeout = null;
            window.location.href = url.href;
        }, SWIPE_DURATION);
    });
}

function restoreAfterHistoryNavigation() {
    if (navigationTimeout) {
        window.clearTimeout(navigationTimeout);
        navigationTimeout = null;
    }

    if (revealTimeout) {
        window.clearTimeout(revealTimeout);
        revealTimeout = null;
    }

    const overlay = document.querySelector('.page-swipe');

    if (!overlay) {
        return;
    }

    overlay.classList.remove('is-covering', 'is-leaving');
    overlay.classList.add('is-reset');
    void overlay.offsetWidth;
    overlay.classList.remove('is-reset');

    if (!prefersReducedMotion && !document.querySelector('[data-instant-history]')) {
        randomizeText(overlay);
        reveal(overlay);
    }
}

window.addEventListener('pagehide', () => {
    if (navigationTimeout) {
        window.clearTimeout(navigationTimeout);
        navigationTimeout = null;
    }
});

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        restoreAfterHistoryNavigation();
    }
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initPageTransitions());
} else {
    initPageTransitions();
}
