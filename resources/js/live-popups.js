const MAX_CONCURRENT = 4;
const SPAWN_MIN_MS = 900;
const SPAWN_MAX_MS = 2200;
const LIFETIME_MIN_MS = 3200;
const LIFETIME_MAX_MS = 5200;

const NAMES = [
    '@josh',
    '@loni',
    '@bisoy',
    '@sabian',
    '@fan',
    '@nightowl',
    '@casey',
    '@mira',
    '@alex',
    '@kai',
];

const COMMENTS = [
    'nice stream!',
    'love this',
    'first time here',
    'keep going',
    'great content',
    'W',
    "let's go",
    'that was sick',
    'clean setup',
    'so smooth',
];

const DONATION_AMOUNTS = ['$3', '$5', '$10', '$15', '$20', '$25', '$50', '$100'];

const TYPES = ['donation', 'comment', 'like'];

const ICONS = {
    donation:
        '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.29 1.51 4.04 3 5.5l7 7Z"/></svg>',
    comment:
        '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>',
    like:
        '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M7 10v12"/><path d="M15 5.88 14 10h5.83a2 2 0 0 1 1.92 2.56l-2.33 8A2 2 0 0 1 17.5 22H4a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h2.76a2 2 0 0 0 1.79-1.11L12 2a3.13 3.13 0 0 1 3 3.88Z"/></svg>',
};

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const timers = new WeakMap();

function randomInt(min, max) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

function randomItem(items) {
    return items[Math.floor(Math.random() * items.length)];
}

function popupContent(type) {
    const name = randomItem(NAMES);

    if (type === 'donation') {
        return {
            title: `${randomItem(DONATION_AMOUNTS)} tip`,
            subtitle: `${name} sent a donation`,
        };
    }

    if (type === 'comment') {
        return {
            title: name,
            subtitle: randomItem(COMMENTS),
        };
    }

    return {
        title: name,
        subtitle: 'liked your stream',
    };
}

function buildPopup(type) {
    const popup = document.createElement('div');
    const icon = document.createElement('span');
    const body = document.createElement('div');
    const title = document.createElement('p');
    const subtitle = document.createElement('p');
    const { title: titleText, subtitle: subtitleText } = popupContent(type);

    popup.className = `live-popup live-popup--${type}`;

    icon.className = 'live-popup-icon';
    icon.setAttribute('aria-hidden', 'true');
    icon.innerHTML = ICONS[type];

    body.className = 'live-popup-body';

    title.className = 'live-popup-title';
    title.textContent = titleText;

    subtitle.className = 'live-popup-sub';
    subtitle.textContent = subtitleText;

    body.appendChild(title);
    body.appendChild(subtitle);
    popup.appendChild(icon);
    popup.appendChild(body);

    popup.style.left = `${randomInt(5, 78)}%`;
    popup.style.top = `${randomInt(12, 72)}%`;

    return popup;
}

function spawn(container) {
    if (!container.isConnected) {
        return;
    }

    const type = randomItem(TYPES);
    const popup = buildPopup(type);

    container.appendChild(popup);

    while (container.children.length > MAX_CONCURRENT) {
        container.firstElementChild.remove();
    }

    window.setTimeout(() => {
        if (!popup.isConnected) {
            return;
        }

        popup.classList.add('is-out');
        window.setTimeout(() => popup.remove(), 420);
    }, randomInt(LIFETIME_MIN_MS, LIFETIME_MAX_MS));
}

function scheduleNext(container) {
    const existing = timers.get(container);

    if (existing) {
        window.clearTimeout(existing);
    }

    const timer = window.setTimeout(() => {
        spawn(container);
        scheduleNext(container);
    }, randomInt(SPAWN_MIN_MS, SPAWN_MAX_MS));

    timers.set(container, timer);
}

function cleanup(container) {
    const timer = timers.get(container);

    if (timer) {
        window.clearTimeout(timer);
        timers.delete(container);
    }

    container.replaceChildren();
}

function initLivePopups(root = document) {
    if (prefersReducedMotion) {
        return;
    }

    root.querySelectorAll('[data-live-popups]').forEach((container) => {
        if (container.dataset.livePopupsReady === 'true') {
            return;
        }

        container.dataset.livePopupsReady = 'true';
        container.replaceChildren();

        window.setTimeout(() => spawn(container), randomInt(300, 700));
        scheduleNext(container);
    });
}

function cleanupAll() {
    document.querySelectorAll('[data-live-popups]').forEach(cleanup);
}

window.addEventListener('pagehide', cleanupAll);

window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        document.querySelectorAll('[data-live-popups]').forEach((container) => {
            container.dataset.livePopupsReady = 'false';
        });

        initLivePopups();
    }
});

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => initLivePopups());
} else {
    initLivePopups();
}
