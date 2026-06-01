document.addEventListener('DOMContentLoaded', function() {
    const langToggleBtn = document.getElementById('lang-toggle');
    const body = document.body;
    const htmlTag = document.documentElement;

    // 1. وظيفة لتطبيق اللغة وتغيير خصائص الصفحة
    function applyLanguage(lang) {
        if (lang === 'en') {
            // التحويل إلى الانجليزية
            body.classList.add('en');
            body.classList.remove('de');
            htmlTag.setAttribute('lang', 'en');
            htmlTag.setAttribute('dir', 'ltr');
            if (langToggleBtn) {
                langToggleBtn.setAttribute('data-lang', 'de'); // الخطوة القادمة هي الألماني
                langToggleBtn.textContent = 'Deutsch';
            }
            localStorage.setItem('selectedLang', 'en'); // حفظ الاختيار
        } 
        else if (lang === 'de') {
            // التحويل إلى الألمانية
            body.classList.remove('en');
            body.classList.add('de');
            htmlTag.setAttribute('lang', 'de');
            htmlTag.setAttribute('dir', 'ltr');
            if (langToggleBtn) {
                langToggleBtn.setAttribute('data-lang', 'ar'); // الخطوة القادمة هي العربي
                langToggleBtn.textContent = 'العربية';
            }
            localStorage.setItem('selectedLang', 'de'); // حفظ الاختيار
        } 
        else {
            // التحويل إلى العربية (الافتراضية)
            body.classList.remove('en');
            body.classList.remove('de');
            htmlTag.setAttribute('lang', 'ar');
            htmlTag.setAttribute('dir', 'rtl');
            if (langToggleBtn) {
                langToggleBtn.setAttribute('data-lang', 'en'); // الخطوة القادمة هي الإنجليزي
                langToggleBtn.textContent = 'English';
            }
            localStorage.setItem('selectedLang', 'ar'); // حفظ الاختيار
        }
    }

    // 2. التحقق من وجود لغة محفوظة عند تحميل الصفحة
    const savedLanguage = localStorage.getItem('selectedLang') || 'ar';
    applyLanguage(savedLanguage);

    // 3. مستمع الحدث لزر تبديل اللغة
    if (langToggleBtn) {
        langToggleBtn.addEventListener('click', function() {
            const nextLang = this.getAttribute('data-lang');
            applyLanguage(nextLang);
        });
    }

    // --- كود القائمة الجانبية (Mobile Menu) ---
    const menuToggle = document.querySelector('.menu-toggle');
    const mainNav = document.getElementById('main-nav');
    const navLinks = mainNav ? mainNav.querySelectorAll('a') : [];

    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', () => {
            mainNav.classList.toggle('active');
            const icon = menuToggle.querySelector('i');
            if (mainNav.classList.contains('active')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('active');
                menuToggle.querySelector('i').classList.remove('fa-times');
                menuToggle.querySelector('i').classList.add('fa-bars');
            });
        });
    }

    // --- كود السلايدر (Hero Slider) ---
    const slides = document.querySelectorAll('.hero-slide');
    const dotsContainer = document.querySelector('.slider-dots');
    const nextBtn = document.querySelector('.slider-nav.next');
    const prevBtn = document.querySelector('.slider-nav.prev');
    
    if (slides.length > 0) {
        let currentSlide = 0;
        let slideInterval;

        // إنشاء النقاط (Dots)
        if (dotsContainer) {
            slides.forEach((_, index) => {
                const dot = document.createElement('div');
                dot.classList.add('dot');
                if (index === 0) dot.classList.add('active');
                dot.addEventListener('click', () => goToSlide(index));
                dotsContainer.appendChild(dot);
            });
        }

        const dots = document.querySelectorAll('.dot');

        function goToSlide(n) {
            slides[currentSlide].classList.remove('active-slide');
            if (dots.length > 0) dots[currentSlide].classList.remove('active');
            
            currentSlide = (n + slides.length) % slides.length;
            
            slides[currentSlide].classList.add('active-slide');
            if (dots.length > 0) dots[currentSlide].classList.add('active');
        }

        function nextSlide() { goToSlide(currentSlide + 1); }
        function prevSlide() { goToSlide(currentSlide - 1); }

        if (nextBtn) nextBtn.addEventListener('click', () => {
            nextSlide(); resetTimer();
        });
        if (prevBtn) prevBtn.addEventListener('click', () => {
            prevSlide(); resetTimer();
        });

        function startTimer() {
            slideInterval = setInterval(nextSlide, 5000); 
        }
        function resetTimer() {
            clearInterval(slideInterval);
            startTimer();
        }

        startTimer();
    }

    // --- كود الأكورديون (Accordion) ---
    const accHeaders = document.querySelectorAll('.accordion-header');

    accHeaders.forEach(header => {
        header.addEventListener('click', () => {
            const content = header.nextElementSibling;
            const isActive = header.classList.contains('active');

            // إغلاق باقي العناصر المفتوحة
            accHeaders.forEach(otherHeader => {
                otherHeader.classList.remove('active');
                if (otherHeader.nextElementSibling) {
                    otherHeader.nextElementSibling.style.maxHeight = null;
                }
            });

            // فتح العنصر الحالي إذا كان مغلقاً
            if (!isActive && content) {
                header.classList.add('active');
                content.style.maxHeight = content.scrollHeight + "px";
            }
        });
    });
   const contactForm = document.getElementById('main-contact-form');

if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();

        // 1. سحب البيانات
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const phone = document.getElementById('phone').value;
        const message = document.getElementById('message').value;

        // 2. الإيميل الخاص بشركتك
        const businessEmail = "rakhinter@alrakhie.net";

        // 3. تجهيز عنوان الرسالة ومحتواها
        const subject = encodeURIComponent(`رسالة جديدة من: ${name}`);
        const body = encodeURIComponent(
            `الاسم: ${name}\n` +
            `البريد الإلكتروني للعميل: ${email}\n` +
            `رقم الهاتف: ${phone}\n\n` +
            `الرسالة:\n${message}`
        );

        // 4. فتح تطبيق الإيميل
        window.location.href = `mailto:${businessEmail}?subject=${subject}&body=${body}`;
        
        contactForm.reset();
    });
}
});