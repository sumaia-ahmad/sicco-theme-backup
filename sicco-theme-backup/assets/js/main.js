// ===== AOS Animation Init - Enhanced =====
document.addEventListener('DOMContentLoaded', function() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 1000,
            easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
            once: true,
            offset: 80,
            delay: 100,
            anchorPlacement: 'top-bottom'
        });
    }

    // ===== Scroll Progress Bar =====
    const progressBar = document.createElement('div');
    progressBar.className = 'scroll-progress';
    document.body.appendChild(progressBar);

    // ===== Parallax Elements Setup =====
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    const parallaxSections = document.querySelectorAll('.parallax-bg');

    // ===== Mouse Parallax for Hero =====
    const hero = document.getElementById('hero');
    const heroContent = hero?.querySelector('.content');

    if (hero && heroContent) {
        hero.addEventListener('mousemove', (e) => {
            const rect = hero.getBoundingClientRect();
            const x = (e.clientX - rect.left) / rect.width - 0.5;
            const y = (e.clientY - rect.top) / rect.height - 0.5;

            heroContent.style.transform = `translate(${x * 20}px, ${y * 10}px)`;
        });

        hero.addEventListener('mouseleave', () => {
            heroContent.style.transform = 'translate(0, 0)';
            heroContent.style.transition = 'transform 0.5s ease';
        });

        hero.addEventListener('mouseenter', () => {
            heroContent.style.transition = 'transform 0.1s ease';
        });
    }

    // ===== Text Split Animation =====
    document.querySelectorAll('.split-text').forEach(el => {
        const text = el.textContent;
        el.innerHTML = text.split('').map((char, i) =>
            `<span style="animation-delay: ${i * 0.05}s">${char === ' ' ? '&nbsp;' : char}</span>`
        ).join('');
    });

    // ===== Magnetic Buttons =====
    document.querySelectorAll('.magnetic-btn').forEach(btn => {
        btn.addEventListener('mousemove', (e) => {
            const rect = btn.getBoundingClientRect();
            const x = e.clientX - rect.left - rect.width / 2;
            const y = e.clientY - rect.top - rect.height / 2;
            btn.style.transform = `translate(${x * 0.3}px, ${y * 0.3}px)`;
        });

        btn.addEventListener('mouseleave', () => {
            btn.style.transform = 'translate(0, 0)';
        });
    });

    // ===== Reveal on Scroll - Custom =====
    const revealElements = document.querySelectorAll('.reveal');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('revealed');
            }
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -50px 0px' });

    revealElements.forEach(el => revealObserver.observe(el));

    // ===== Staggered Grid Animation =====
    const staggerGrids = document.querySelectorAll('.stagger-grid');

    const staggerObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const children = entry.target.children;
                Array.from(children).forEach((child, index) => {
                    child.style.animationDelay = `${index * 0.1}s`;
                    child.classList.add('stagger-item-visible');
                });
            }
        });
    }, { threshold: 0.1 });

    staggerGrids.forEach(grid => staggerObserver.observe(grid));
});

// ===== Hero Slider =====
const slides = document.querySelectorAll('#hero .slide');
const dots = document.querySelectorAll('#hero .dot');
const prevBtn = document.getElementById('prev-btn');
const nextBtn = document.getElementById('next-btn');
let currentSlide = 0;
let slideInterval;

// دالة لتغيير الشريحة
function goToSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));

    currentSlide = index;
    if (currentSlide >= slides.length) currentSlide = 0;
    if (currentSlide < 0) currentSlide = slides.length - 1;

    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
}

// الشريحة التالية
function nextSlide() {
    goToSlide(currentSlide + 1);
}

// الشريحة السابقة
function prevSlide() {
    goToSlide(currentSlide - 1);
}

// بدء التشغيل التلقائي
function startSlideshow() {
    slideInterval = setInterval(nextSlide, 5000);
}

// إيقاف التشغيل التلقائي
function stopSlideshow() {
    clearInterval(slideInterval);
}

// حدث الضغط على النقاط
dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        stopSlideshow();
        goToSlide(index);
        startSlideshow();
    });
});

// حدث الضغط على السهم السابق
if (prevBtn) {
    prevBtn.addEventListener('click', () => {
        stopSlideshow();
        prevSlide();
        startSlideshow();
    });
}

// حدث الضغط على السهم التالي
if (nextBtn) {
    nextBtn.addEventListener('click', () => {
        stopSlideshow();
        nextSlide();
        startSlideshow();
    });
}

// بدء الـ Slider
startSlideshow();


// ===== Navbar تغيير الظل عند السكرول =====
const navbar = document.getElementById('navbar');

// ===== Advanced Scroll Handler =====
let ticking = false;

window.addEventListener('scroll', () => {
    if (!ticking) {
        window.requestAnimationFrame(() => {
            const scrollY = window.scrollY;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            const scrollPercent = (scrollY / docHeight) * 100;

            // Update scroll progress bar
            const progressBar = document.querySelector('.scroll-progress');
            if (progressBar) {
                progressBar.style.width = `${scrollPercent}%`;
            }

            // Navbar effect
            if (scrollY > 100) {
                navbar?.classList.add('scrolled');
            } else {
                navbar?.classList.remove('scrolled');
            }

            // Parallax effect for elements
            document.querySelectorAll('[data-parallax]').forEach(el => {
                const speed = el.dataset.parallax || 0.5;
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    const yPos = (rect.top - window.innerHeight) * speed;
                    el.style.transform = `translateY(${yPos}px)`;
                }
            });

            // Parallax background sections
            document.querySelectorAll('.parallax-bg').forEach(section => {
                const rect = section.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom > 0) {
                    const yPos = (rect.top * 0.3);
                    section.style.backgroundPositionY = `${yPos}px`;
                }
            });

            // Hero parallax zoom effect
            const hero = document.getElementById('hero');
            if (hero && scrollY < window.innerHeight) {
                const scale = 1 + (scrollY * 0.0003);
                const opacity = 1 - (scrollY / window.innerHeight);
                const heroSlider = hero.querySelector('.hero-slider');
                if (heroSlider) {
                    heroSlider.style.transform = `scale(${scale})`;
                }
                const heroContent = hero.querySelector('.content');
                if (heroContent) {
                    heroContent.style.opacity = opacity;
                }
            }

            ticking = false;
        });
        ticking = true;
    }
});


// ===== Smooth Scroll =====
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});


// ===== قائمة الموبايل =====
const menuBtn = document.getElementById('menu-btn');
const mobileMenu = document.getElementById('mobile-menu');

if (menuBtn && mobileMenu) {
    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('active');
        // تغيير الأيقونة
        const icon = menuBtn.querySelector('i');
        if (mobileMenu.classList.contains('active')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });

    // إغلاق القائمة عند الضغط على رابط
    mobileMenu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            const icon = menuBtn.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        });
    });
}


// ===== Loader =====
window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    setTimeout(() => {
        loader.classList.add('hidden');
    }, 1000);
});


// ===== زر العودة للأعلى =====
const scrollTopBtn = document.getElementById('scroll-top');

window.addEventListener('scroll', () => {
    if (window.scrollY > 500) {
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


// ===== تبديل اللغة =====
const langBtn = document.getElementById('lang-btn');
let currentLang = 'ar';

// حفظ واسترجاع اللغة من localStorage
const savedLang = localStorage.getItem('sicco-lang');
if (savedLang) {
    currentLang = savedLang;
    if (currentLang === 'en') {
        switchToEnglish();
    }
}

langBtn.addEventListener('click', () => {
    if (currentLang === 'ar') {
        switchToEnglish();
        currentLang = 'en';
    } else {
        switchToArabic();
        currentLang = 'ar';
    }
    localStorage.setItem('sicco-lang', currentLang);
});

function switchToEnglish() {
    document.body.classList.add('ltr');
    langBtn.textContent = 'AR';

    // تغيير النصوص للإنكليزية
    document.querySelectorAll('[data-en]').forEach(el => {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            el.placeholder = el.getAttribute('data-en');
        } else {
            el.textContent = el.getAttribute('data-en');
        }
    });
}

function switchToArabic() {
    document.body.classList.remove('ltr');
    langBtn.textContent = 'EN';

    // تغيير النصوص للعربية
    document.querySelectorAll('[data-ar]').forEach(el => {
        if (el.tagName === 'INPUT' || el.tagName === 'TEXTAREA') {
            el.placeholder = el.getAttribute('data-ar');
        } else {
            el.textContent = el.getAttribute('data-ar');
        }
    });
}
