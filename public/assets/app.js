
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



function createGlowParticle() {
    const particle = document.createElement('div');
    particle.className = 'glow-particle';
    particle.style.left = Math.random() * 100 + 'vw';
    particle.style.top = Math.random() * 100 + 'vh';
    particle.style.width = particle.style.height = Math.random() * 6 + 4 + 'px';
    particle.style.opacity = 0.1 + Math.random() * 0.6;
    document.body.appendChild(particle);

    particle.animate([
        { transform: `translateY(0) scale(1)`, opacity: particle.style.opacity },
        { transform: `translateY(${Math.random() * 50 - 25}px) scale(${1 + Math.random() * 0.4})`, opacity: 0.1 + Math.random() * 0.5 }
    ], {
        duration: 4000 + Math.random() * 3000,
        iterations: Infinity,
        direction: 'alternate',
        easing: 'ease-in-out'
    });
}
for (let i = 0; i < 25; i++) createGlowParticle();



const dumbbellSrc = '/assets/media/dumbbell.png';
const plateSrc = '/assets/media/plate.png';

function createFallingItem() {
    const item = document.createElement('img');
    item.src = Math.random() > 0.5 ? dumbbellSrc : plateSrc;
    item.className = 'falling-item';
    item.style.left = Math.random() * 100 + 'vw';
    item.style.width = 25 + Math.random() * 40 + 'px';
    item.style.opacity = 0.5 + Math.random() * 0.5;
    item.style.animationDuration = 8 + Math.random() * 6 + 's';
    item.style.animationDelay = Math.random() * 3 + 's';
    item.style.transform = `rotate(${Math.random() * 360}deg)`;
    document.body.appendChild(item);
    setTimeout(() => item.remove(), 16000);
}
setInterval(createFallingItem, 350);



const cursorGlow = document.createElement('div');
cursorGlow.id = 'cursor-glow';
document.body.appendChild(cursorGlow);
document.addEventListener('mousemove', (e) => {
    cursorGlow.style.left = e.clientX + 'px';
    cursorGlow.style.top = e.clientY + 'px';
});
