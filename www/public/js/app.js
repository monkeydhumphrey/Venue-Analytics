// The single entry point for the whole public-facing app. Loaded as a
// <script type="module">, so nothing in here leaks into the global scope.

const sections = {
    login: document.getElementById('view-login'),
    dashboard: document.getElementById('view-dashboard'),
    findPlayer: document.getElementById('view-find-player'),
};

let currentMemberId = null;

function showSection(name) {
    for (const key in sections) {
        sections[key].hidden = key !== name;
    }
}

// ---------- Login method toggle (Email / Cell) ----------

const methodButtons = document.querySelectorAll('.method-toggle__option');
const loginInput = document.getElementById('login-value');

methodButtons.forEach((button) => {
    button.addEventListener('click', () => {
        methodButtons.forEach((b) => b.classList.remove('is-active'));
        button.classList.add('is-active');

        const isEmail = button.textContent.trim() === 'Email';
        loginInput.placeholder = isEmail ? 'you@example.com' : '403-555-0100';
        loginInput.setAttribute('autocomplete', isEmail ? 'email' : 'tel');
    });
});

// ---------- Login submission ----------

const loginForm = document.getElementById('login-form');
const loginError = document.getElementById('login-error');

loginForm.addEventListener('submit', async (event) => {
    event.preventDefault();

    const identifier = loginInput.value.trim();

    const response = await fetch('/api/login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ identifier }),
    });

    const data = await response.json();

    if (!response.ok) {
        loginError.textContent = data.error;
        loginError.hidden = false;
        return;
    }

    loginError.hidden = true;
    currentMemberId = data.id;
    loginForm.reset();

    showSection('dashboard');
    loadDashboard(currentMemberId);
});

// ---------- Dashboard ----------

function loadDashboard(memberId) {
    // Promise chaining, for the member info.
    fetch(`/api/member?member_id=${memberId}`)
        .then((response) => response.json())
        .then((member) => renderProfile(member))
        .catch((error) => console.error('Failed to load member:', error));

    // async/await, for the wishlist.
    loadWishlist(memberId);
}

async function loadWishlist(memberId) {
    const response = await fetch(`/api/wishlist?member_id=${memberId}`);
    const wishlist = await response.json();
    renderWishlist(wishlist);
}

function initialsFor(fullName) {
    return fullName.split(' ').map((part) => part[0]).join('').slice(0, 2).toUpperCase();
}

function renderProfile(member) {
    const card = document.getElementById('profile-card');
    card.textContent = '';

    const row = document.createElement('div');
    row.className = 'profile-card__row';

    const avatar = document.createElement('div');
    avatar.className = 'avatar';
    avatar.textContent = initialsFor(member.full_name);

    const identity = document.createElement('div');
    identity.className = 'profile-card__identity';

    const name = document.createElement('span');
    name.className = 'profile-card__name';
    name.textContent = member.full_name;

    const plan = document.createElement('span');
    plan.className = 'plan-badge';
    plan.textContent = member.current_plan;

    identity.append(name, plan);
    row.append(avatar, identity);

    const contact = document.createElement('p');
    contact.className = 'profile-card__contact';
    contact.append(
        document.createTextNode(member.email),
        document.createElement('br'),
        document.createTextNode(member.cellphone)
    );

    const venuesWrap = document.createElement('div');
    venuesWrap.className = 'profile-card__venues';

    const venuesLabel = document.createElement('span');
    venuesLabel.className = 'profile-card__venues-label';
    venuesLabel.textContent = 'Preferred Venues';

    const chipRow = document.createElement('div');
    chipRow.className = 'chip-row';

    for (const venue of member.preferred_venues) {
        const chip = document.createElement('span');
        chip.className = 'chip';
        chip.textContent = venue.name;
        chipRow.append(chip);
    }

    venuesWrap.append(venuesLabel, chipRow);
    card.append(row, contact, venuesWrap);
}

function renderWishlist(wishlist) {
    const list = document.getElementById('wishlist-list');
    list.textContent = '';

    for (const item of wishlist) {
        list.append(buildWishlistCard(item));
    }
}

function buildWishlistCard(item) {
    const article = document.createElement('article');
    article.className = 'wishlist-card';

    const top = document.createElement('div');
    top.className = 'wishlist-card__top';

    const title = document.createElement('h3');
    title.className = 'wishlist-card__title';
    title.textContent = item.title;

    const removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.className = 'wishlist-card__remove';
    removeButton.setAttribute('aria-label', `Remove ${item.title} from wishlist`);
    removeButton.textContent = '×';
    // Wiring this up is WK-10's job.

    top.append(title, removeButton);

    const meta = document.createElement('div');
    meta.className = 'wishlist-card__meta';

    const playTime = document.createElement('span');
    playTime.textContent = `~${item.play_time_minutes} min`;

    const players = document.createElement('span');
    players.textContent = `${item.min_players}–${item.max_players} players`;

    meta.append(playTime, players);

    const venueText = document.createElement('p');
    const isFeatured = item.featuring_preferred_venues.length > 0;
    venueText.className = `wishlist-card__venue ${isFeatured ? 'is-featured' : 'is-unfeatured'}`;
    venueText.textContent = isFeatured
        ? `Featured at ${item.featuring_preferred_venues.map((v) => v.name).join(', ')}`
        : 'Not featured at your preferred venues';

    const findButton = document.createElement('button');
    findButton.type = 'button';
    findButton.className = 'wishlist-card__find';
    findButton.textContent = 'Find a Player →';
    findButton.addEventListener('click', () => {
        document.getElementById('find-player-game').textContent = item.title;
        showSection('findPlayer');
        // Actually fetching players for this game is WK-11's job.
    });

    article.append(top, meta, venueText, findButton);

    return article;
}

// ---------- Logout ----------

document.getElementById('logout-button').addEventListener('click', () => {
    currentMemberId = null;
    loginForm.reset();
    loginError.hidden = true;
    showSection('login');
});

// ---------- Find a Player (back button only -- real wiring is WK-11) ----------

document.getElementById('find-player-back').addEventListener('click', () => {
    showSection('dashboard');
});