
const io = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {
        if (entry.isIntersecting) {
            entry.target.style.transitionDelay = `${index * 0.15}s`;
            entry.target.classList.add('in');


            entry.target.animate([
                { opacity: 0, transform: 'translateY(40px) scale(0.98)' },
                { opacity: 1, transform: 'translateY(0) scale(1)' }
            ], {
                duration: 900,
                easing: 'cubic-bezier(.4,0,.2,1)',
                fill: 'forwards'
            });

            io.unobserve(entry.target);
        }
    });
}, { threshold: 0.15 });

document.querySelectorAll('.reveal').forEach((el) => io.observe(el));



const nav = document.querySelector('.navbar');
window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 50);

    if (window.scrollY > 50) {
        nav.style.boxShadow = '0 0 35px rgba(0,255,0,.25)';
    } else {
        nav.style.boxShadow = '0 0 15px rgba(0,255,0,.1)';
    }
});



document.querySelectorAll('.btn').forEach((btn) => {
    btn.addEventListener('click', (e) => {
        const ripple = document.createElement('span');
        ripple.classList.add('ripple');
        ripple.style.left = e.clientX - e.target.getBoundingClientRect().left + 'px';
        ripple.style.top = e.clientY - e.target.getBoundingClientRect().top + 'px';
        btn.appendChild(ripple);
        setTimeout(() => ripple.remove(), 600);

        btn.animate([
            { transform: 'scale(1)', boxShadow: '0 0 25px rgba(0,255,0,.35)' },
            { transform: 'scale(.93)', boxShadow: '0 0 55px rgba(0,255,0,.6)' },
            { transform: 'scale(1)', boxShadow: '0 0 25px rgba(0,255,0,.35)' }
        ], { duration: 400, easing: 'ease-out' });
    });
});



document.querySelectorAll('h1, h2, h3').forEach((el) => {
    setInterval(() => {
        el.style.textShadow = `0 0 ${5 + Math.random() * 30}px rgba(0,255,0,${0.4 + Math.random() * 0.6})`;
    }, 1200);
});



document.querySelectorAll('.card').forEach((card) => {
    card.addEventListener('mouseenter', () => {
        card.animate([
            { transform: 'translateY(0) scale(1)', boxShadow: '0 0 25px rgba(0,255,0,.25)' },
            { transform: 'translateY(-8px) scale(1.03)', boxShadow: '0 0 60px rgba(0,255,0,.5)' }
        ], { duration: 400, fill: 'forwards', easing: 'ease-out' });
    });
    card.addEventListener('mouseleave', () => {
        card.animate([
            { transform: 'translateY(-8px) scale(1.03)', boxShadow: '0 0 60px rgba(0,255,0,.5)' },
            { transform: 'translateY(0) scale(1)', boxShadow: '0 0 25px rgba(0,255,0,.25)' }
        ], { duration: 400, fill: 'forwards', easing: 'ease-in' });
    });
});




const cursorGlow = document.createElement('div');
cursorGlow.id = 'cursor-glow';
document.body.appendChild(cursorGlow);
document.addEventListener('mousemove', (e) => {
    cursorGlow.style.left = e.clientX + 'px';
    cursorGlow.style.top = e.clientY + 'px';
});
