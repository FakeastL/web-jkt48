// ===== DARK MODE TOGGLE =====
const darkModeToggle = document.getElementById('dark-mode-toggle');
const iconSun = document.querySelector('.icon-sun');
const iconMoon = document.querySelector('.icon-moon');
const body = document.body;

// Cek localStorage untuk preferensi dark mode
if (localStorage.getItem('darkMode') === 'enabled') {
    body.classList.add('dark-mode');
    iconSun.style.display = 'none';
    iconMoon.style.display = 'inline';
}

// Toggle dark mode saat tombol diklik
darkModeToggle.addEventListener('click', () => {
    body.classList.toggle('dark-mode');

    if (body.classList.contains('dark-mode')) {
        localStorage.setItem('darkMode', 'enabled');
        iconSun.style.display = 'none';
        iconMoon.style.display = 'inline';
    } else {
        localStorage.setItem('darkMode', 'disabled');
        iconSun.style.display = 'inline';
        iconMoon.style.display = 'none';
    }
});

// ===== HAMBURGER MENU =====
const hamburger = document.getElementById('hamburger');
const navLinks = document.querySelector('.nav-links');

hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('active');
    navLinks.classList.toggle('active');
});

// Tutup menu saat klik link di mobile
navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
    });
});

// Tutup menu saat klik di luar navbar
document.addEventListener('click', (e) => {
    if (!hamburger.contains(e.target) && !navLinks.contains(e.target)) {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
    }
});

// ===== SMOOTH SCROLL untuk nav links =====
document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        const target = document.querySelector(link.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// ===== SCROLL TO TOP BUTTON =====
const scrollTopBtn = document.getElementById('scroll-top');

window.addEventListener('scroll', () => {
    if (window.scrollY > 300) {
        scrollTopBtn.classList.add('visible');
    } else {
        scrollTopBtn.classList.remove('visible');
    }
});

scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// ===== SCROLL ANIMATION untuk member cards =====
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Terapkan animasi ke semua member cards
document.querySelectorAll('.member-card').forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(30px)';
    card.style.transition = `opacity 0.5s ease ${index * 0.1}s, transform 0.5s ease ${index * 0.1}s`;
    observer.observe(card);
});

// ===== NAVBAR SHADOW ON SCROLL =====
const nav = document.querySelector('nav');

window.addEventListener('scroll', () => {
    if (window.scrollY > 10) {
        nav.style.boxShadow = '0 4px 16px rgba(0, 0, 0, 0.15)';
    } else {
        nav.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.1)';
    }
});

// ===== SEARCH & FILTER MEMBER =====
const searchInput = document.getElementById('search-member');
const filterBtns = document.querySelectorAll('.filter-btn');
const memberCards = document.querySelectorAll('.member-card');
const noMembersMsg = document.getElementById('no-members');

let currentFilter = 'all';
let currentSearch = '';

function filterMembers() {
    let visibleCount = 0;

    memberCards.forEach(card => {
        const name = (card.dataset.name || card.querySelector('h3')?.textContent || '').toLowerCase();
        const gen = card.dataset.gen || card.querySelector('.member-gen')?.textContent || '';
        const desc = (card.querySelector('.member-desc')?.textContent || '').toLowerCase();

        const matchesFilter = (currentFilter === 'all') || (gen === currentFilter);
        const matchesSearch = name.includes(currentSearch) || desc.includes(currentSearch);

        if (matchesFilter && matchesSearch) {
            card.style.display = 'block';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (noMembersMsg) {
        noMembersMsg.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        currentSearch = e.target.value.toLowerCase().trim();
        filterMembers();
    });
}

filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentFilter = btn.dataset.filter;
        filterMembers();
    });
});
