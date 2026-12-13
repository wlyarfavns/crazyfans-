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
            dot.classList.toggle('bg-[#E63946]', i === index);
            dot.classList.toggle('w-6', i === index);
            dot.classList.toggle('bg-[#D6D3D1]', i !== index);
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
