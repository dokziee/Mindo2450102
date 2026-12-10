const toggle = document.querySelector('.menu-toggle');
const nav = document.getElementById('site-nav');
if (toggle && nav) {
    toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('open');
        toggle.setAttribute('aria-expanded', open);
    });
}

document.querySelectorAll('[data-scroll]').forEach(btn => {
    btn.addEventListener('click', () => {
        const scroller = document.getElementById('expertise');
        if (!scroller) return;
        const step = scroller.querySelector('.card').offsetWidth + 24;
        scroller.scrollBy({ left: step * Number(btn.dataset.scroll), behavior: 'smooth' });
    });
});
