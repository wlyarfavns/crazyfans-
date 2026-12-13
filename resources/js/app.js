import './chatbot';

const slider = document.querySelector('[data-hero-slider]');
if (slider) {
    const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));
    const prevBtn = slider.querySelector('[data-hero-prev]');
    const nextBtn = slider.querySelector('[data-hero-next]');
    let index = 0;

    const showSlide = (next) => {
        index = (next + slides.length) % slides.length;
        slides.forEach((el, i) => {
            el.classList.toggle('hidden', i !== index);
        });
        dots.forEach((dot, i) => {
            dot.classList.toggle('bg-[#111111]', i === index);
            dot.classList.toggle('w-6', i === index);
            dot.classList.toggle('bg-[#D4D4D4]', i !== index);
            dot.classList.toggle('w-2', i !== index);
        });
    };

    prevBtn?.addEventListener('click', () => showSlide(index - 1));
    nextBtn?.addEventListener('click', () => showSlide(index + 1));
    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => showSlide(i));
    });

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && slides.length > 1) {
        setInterval(() => showSlide(index + 1), 6500);
    }
}

document.querySelectorAll('[data-search-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const bar = document.getElementById('cf-search-drawer');
        if (!bar) return;
        bar.classList.toggle('hidden');
        if (!bar.classList.contains('hidden')) {
            bar.querySelector('input[type="search"]')?.focus();
        }
    });
});

document.querySelectorAll('[data-scroll-row]').forEach((wrap) => {
    const track = wrap.querySelector('[data-scroll-track]');
    const leftBtn = wrap.querySelector('[data-scroll-left]');
    const rightBtn = wrap.querySelector('[data-scroll-right]');
    if (!track) return;

    leftBtn?.addEventListener('click', () => {
        track.scrollBy({ left: -320, behavior: 'smooth' });
    });
    rightBtn?.addEventListener('click', () => {
        track.scrollBy({ left: 320, behavior: 'smooth' });
    });
});

document.querySelectorAll('[data-card-swatch]').forEach((dot) => {
    dot.addEventListener('click', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const card = dot.closest('[data-product-card]');
        if (!card) return;
        const hex = dot.dataset.cardSwatch;
        const tint = card.querySelector('[data-card-tint]');
        const designLink = card.querySelector('[data-design-link]');
        if (tint) tint.style.backgroundColor = hex;
        if (designLink) {
            const url = new URL(designLink.href, window.location.origin);
            url.searchParams.set('warna', hex);
            designLink.href = url.toString();
        }
        card.querySelectorAll('[data-card-swatch]').forEach((s) => {
            const active = s === dot;
            s.classList.toggle('ring-1', active);
            s.classList.toggle('ring-[#111111]', active);
            s.classList.toggle('ring-offset-1', active);
        });
    });
});
