/* ============================================================
   ComercialPro — main.js
   ============================================================ */

// ── NAVBAR SCROLL ────────────────────────────────────────────
const navbar = document.getElementById('navbar');
const onScroll = () => {
    navbar?.classList.toggle('scrolled', window.scrollY > 40);
};
window.addEventListener('scroll', onScroll, { passive: true });

// ── MOBILE NAV TOGGLE ────────────────────────────────────────
const toggle   = document.getElementById('navToggle');
const nav      = document.getElementById('mainNav');
const overlay  = document.getElementById('navOverlay');

const closeNav = () => {
    nav?.classList.remove('open');
    overlay?.classList.remove('open');
    document.body.style.overflow = '';
};

toggle?.addEventListener('click', () => {
    const open = nav?.classList.toggle('open');
    overlay?.classList.toggle('open', open);
    document.body.style.overflow = open ? 'hidden' : '';
});
overlay?.addEventListener('click', closeNav);
nav?.querySelectorAll('.nav-link').forEach(l => l.addEventListener('click', closeNav));

// ── SCROLL REVEAL ────────────────────────────────────────────
const reveals = document.querySelectorAll('.reveal');
if (reveals.length) {
    const ro = new IntersectionObserver((entries) => {
        entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); ro.unobserve(e.target); } });
    }, { threshold: 0.12 });
    reveals.forEach(el => ro.observe(el));
}

// ── FILTER BUTTONS ───────────────────────────────────────────
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const group = this.dataset.group || 'default';
        document.querySelectorAll(`.filter-btn[data-group="${group}"]`).forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        const filter = this.dataset.filter;
        document.querySelectorAll('.filterable').forEach(item => {
            if (filter === 'all' || item.dataset.category === filter) {
                item.style.display = '';
                item.style.animation = 'fadeIn .3s ease';
            } else {
                item.style.display = 'none';
            }
        });
    });
});

// ── SEARCH INPUT ─────────────────────────────────────────────
document.querySelectorAll('.js-search').forEach(input => {
    const target = input.dataset.target;
    input.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll(target).forEach(item => {
            const text = item.textContent.toLowerCase();
            item.closest('.searchable-row, tr, .card')?.style.setProperty('display', text.includes(q) || !q ? '' : 'none');
        });
    });
});

// ── PROGRESS BARS (animate on load) ─────────────────────────
setTimeout(() => {
    document.querySelectorAll('.progress-bar[data-width]').forEach(bar => {
        bar.style.width = bar.dataset.width + '%';
    });
}, 300);

// ── COUNTER ANIMATION ────────────────────────────────────────
document.querySelectorAll('.counter').forEach(el => {
    const target = parseInt(el.dataset.target, 10);
    const duration = 1600;
    const start = performance.now();
    const update = (now) => {
        const p = Math.min((now - start) / duration, 1);
        const ease = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(ease * target).toLocaleString();
        if (p < 1) requestAnimationFrame(update);
    };
    requestAnimationFrame(update);
});

// ── FORM VALIDATION ──────────────────────────────────────────
document.querySelectorAll('form.validate').forEach(form => {
    form.addEventListener('submit', function(e) {
        let valid = true;
        this.querySelectorAll('[required]').forEach(field => {
            if (!field.value.trim()) {
                field.style.borderColor = 'var(--red-400)';
                valid = false;
            } else {
                field.style.borderColor = '';
            }
        });
        if (!valid) {
            e.preventDefault();
            const alert = document.createElement('div');
            alert.className = 'alert alert-error'; alert.textContent = 'Por favor completa todos los campos requeridos.';
            form.prepend(alert);
            setTimeout(() => alert.remove(), 4000);
        }
    });
});

// ── FADE IN KEYFRAME ─────────────────────────────────────────
const style = document.createElement('style');
style.textContent = '@keyframes fadeIn { from{opacity:0;transform:scale(.97)} to{opacity:1;transform:none} }';
document.head.appendChild(style);
