/* ==========================================================================
   BUZZETIC CORE INTERACTIVE APP JS
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    // 1. Scroll Reveal Animation Trigger
    const revealElements = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        revealElements.forEach(el => {
            const elementTop = el.getBoundingClientRect().top;
            const elementVisible = 100; // trigger padding px
            
            if (elementTop < windowHeight - elementVisible) {
                el.classList.add('active');
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Trigger once on load

    // 2. Mobile Navigation Menu Toggle
    const mobileToggle = document.querySelector('.mobile-nav-toggle');
    const mobileMenu = document.querySelector('.mobile-nav-overlay');
    
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            mobileToggle.classList.toggle('active');
            mobileMenu.classList.toggle('active');
            document.body.classList.toggle('no-scroll');
        });
        
        // Close menu on link click
        const links = mobileMenu.querySelectorAll('a');
        links.forEach(l => {
            l.addEventListener('click', () => {
                mobileToggle.classList.remove('active');
                mobileMenu.classList.remove('active');
                document.body.classList.remove('no-scroll');
            });
        });
    }

    // 3. FAQ Accordion Toggle
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const questionBtn = item.querySelector('.faq-question');
        if (questionBtn) {
            questionBtn.addEventListener('click', () => {
                // Close other active FAQs
                faqItems.forEach(other => {
                    if (other !== item) {
                        other.classList.remove('active');
                    }
                });
                // Toggle clicked FAQ
                item.classList.toggle('active');
            });
        }
    });

    // 4. Testimonials Slider / Carousel
    const testimonialCards = document.querySelectorAll('.testimonial-card');
    const sliderDots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    let activeIndex = 0;
    
    function showTestimonial(index) {
        testimonialCards.forEach(c => c.classList.remove('active'));
        sliderDots.forEach(d => d.classList.remove('active'));
        
        if (testimonialCards[index]) testimonialCards[index].classList.add('active');
        if (sliderDots[index]) sliderDots[index].classList.add('active');
    }
    
    if (prevBtn && nextBtn && testimonialCards.length > 0) {
        prevBtn.addEventListener('click', () => {
            activeIndex = (activeIndex - 1 + testimonialCards.length) % testimonialCards.length;
            showTestimonial(activeIndex);
        });
        nextBtn.addEventListener('click', () => {
            activeIndex = (activeIndex + 1) % testimonialCards.length;
            showTestimonial(activeIndex);
        });
        sliderDots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                activeIndex = idx;
                showTestimonial(activeIndex);
            });
        });
    }

    // 5. Services detailed tab navigation (services.html)
    const tabButtons = document.querySelectorAll('.tab-nav-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');
    
    if (tabButtons.length > 0) {
        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                tabButtons.forEach(b => b.classList.remove('active'));
                tabPanes.forEach(p => p.classList.remove('active'));
                
                btn.classList.add('active');
                const targetPane = document.getElementById(btn.dataset.tab);
                if (targetPane) targetPane.classList.add('active');
            });
        });
        
        // Check hash or params on load
        const urlParams = new URLSearchParams(window.location.search);
        const tabParam = urlParams.get('tab');
        if (tabParam) {
            const activeBtn = document.querySelector(`.tab-nav-btn[data-tab="${tabParam}"]`);
            if (activeBtn) activeBtn.click();
        }
    }

    // 6. Pricing switcher yearly / monthly
    const billingToggle = document.getElementById('billing-toggle');
    const monthlyLabel = document.getElementById('monthly-label');
    const yearlyLabel = document.getElementById('yearly-label');
    const priceVals = document.querySelectorAll('.pricing-val');
    
    if (billingToggle) {
        billingToggle.addEventListener('change', () => {
            const isYearly = billingToggle.checked;
            
            if (isYearly) {
                if (monthlyLabel) monthlyLabel.classList.remove('active');
                if (yearlyLabel) yearlyLabel.classList.add('active');
            } else {
                if (monthlyLabel) monthlyLabel.classList.add('active');
                if (yearlyLabel) yearlyLabel.classList.remove('active');
            }
            
            priceVals.forEach(v => {
                const targetVal = isYearly ? v.dataset.yearly : v.dataset.monthly;
                animateValueChange(v, parseInt(targetVal));
            });
        });
    }
    
    function animateValueChange(element, targetValue) {
        let current = parseInt(element.textContent.replace(/,/g, ''));
        const duration = 400; // ms
        const stepTime = 20;
        const steps = duration / stepTime;
        const stepVal = (targetValue - current) / steps;
        let stepCount = 0;
        
        const timer = setInterval(() => {
            current += stepVal;
            stepCount++;
            element.textContent = Math.round(current).toLocaleString();
            
            if (stepCount >= steps) {
                clearInterval(timer);
                element.textContent = targetValue.toLocaleString();
            }
        }, stepTime);
    }

    // 7. ROI & Package Price Configurator (index.html)
    const calcWeb = document.getElementById('calc-web');
    const calcSeo = document.getElementById('calc-seo');
    const calcMarketing = document.getElementById('calc-marketing');
    const calcPages = document.getElementById('calc-pages');
    const pagesDisplay = document.getElementById('pages-count-display');
    const seoTiers = document.getElementsByName('seo-tier');
    const timelineSpeeds = document.getElementsByName('timeline-speed');
    
    const estimatedPrice = document.getElementById('calc-estimated-price');
    const estimatedTime = document.getElementById('calc-estimated-time');
    
    // Output ROI fields
    const roiLeads = document.getElementById('calc-roi-leads');
    const roiRevenue = document.getElementById('calc-roi-revenue');
    
    if (calcPages) {
        calcPages.addEventListener('input', () => {
            if (pagesDisplay) pagesDisplay.textContent = calcPages.value;
            calculatePackage();
        });
    }
    
    [calcWeb, calcSeo, calcMarketing].forEach(item => {
        if (item) item.addEventListener('change', calculatePackage);
    });
    
    seoTiers.forEach(item => {
        item.addEventListener('change', calculatePackage);
    });
    
    timelineSpeeds.forEach(item => {
        item.addEventListener('change', calculatePackage);
    });
    
    function calculatePackage() {
        if (!estimatedPrice) return;
        
        let price = 0;
        let days = 0;
        let leads = 0;
        let conversionVal = 0;
        
        // Web Dev calculations
        if (calcWeb && calcWeb.checked) {
            const pages = parseInt(calcPages.value);
            price += 1500 + (pages * 200);
            days += 5 + (pages * 1);
            leads += pages * 2;
        }
        
        // SEO calculations
        if (calcSeo && calcSeo.checked) {
            let seoPrice = 999;
            seoTiers.forEach(r => {
                if (r.checked) {
                    if (r.value === 'pro') seoPrice = 1999;
                    if (r.value === 'enterprise') seoPrice = 3999;
                }
            });
            price += seoPrice;
            days += 14;
            leads += (seoPrice === 999) ? 25 : (seoPrice === 1999 ? 60 : 130);
        }
        
        // Marketing Ads calculations
        if (calcMarketing && calcMarketing.checked) {
            price += 1500;
            days += 7;
            leads += 50;
        }
        
        // Priority adjustment
        let isPriority = false;
        timelineSpeeds.forEach(r => {
            if (r.checked && r.value === 'priority') isPriority = true;
        });
        
        if (isPriority && price > 0) {
            price = Math.round(price * 1.25);
            days = Math.max(3, Math.round(days * 0.6));
        }
        
        // Calculate estimated revenue (average AED 350 per lead value)
        conversionVal = leads * 350;
        
        // Animate price, days, leads and revenue outputs
        animateValueChange(estimatedPrice, price);
        if (estimatedTime) estimatedTime.textContent = price === 0 ? "0 Days" : `${days} Days`;
        
        if (roiLeads) animateValueChange(roiLeads, leads);
        if (roiRevenue) animateValueChange(roiRevenue, conversionVal);
    }
    
    // Initial call
    calculatePackage();

    // 8. Prefill Contact Form from Calculator Estimate
    const quoteCtaBtn = document.getElementById('calc-cta-btn');
    const formSubject = document.getElementById('form-subject');
    if (quoteCtaBtn && formSubject) {
        quoteCtaBtn.addEventListener('click', () => {
            let selected = [];
            if (calcWeb && calcWeb.checked) selected.push(`Web Dev (${calcPages.value} Pages)`);
            if (calcSeo && calcSeo.checked) {
                let tier = 'Starter';
                seoTiers.forEach(r => { if(r.checked && r.value==='pro') tier='Growth'; });
                selected.push(`SEO (${tier})`);
            }
            if (calcMarketing && calcMarketing.checked) selected.push("Ads PPC");
            
            formSubject.value = `Inquiry: ${selected.join(', ')} [Estimate: AED ${estimatedPrice.textContent}]`;
            
            const nameInput = document.getElementById('form-name');
            if (nameInput) {
                nameInput.focus();
                nameInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }

    // 9. Real-Time Form Inputs Validation & Simulated technical audit scanner loaders
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        if (form.classList.contains('newsletter-form') || form.id.includes('newsletter')) return;
        
        const parent = form.parentElement;
        if (parent && !parent.classList.contains('form-wrapper-relative')) {
            parent.classList.add('form-wrapper-relative');
        }
        
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(inp => {
            inp.addEventListener('input', () => {
                validateField(inp);
            });
            inp.addEventListener('blur', () => {
                validateField(inp);
            });
        });
        
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            let allValid = true;
            
            inputs.forEach(inp => {
                if (!validateField(inp)) allValid = false;
            });
            
            if (allValid) {
                let clientName = "Valued Client";
                const nameInp = form.querySelector('input[type="text"], input[placeholder*="Name"], #audit-name, #call-name, #form-name');
                if (nameInp && nameInp.value) {
                    clientName = nameInp.value.trim();
                }
                showAuditLoader(form, clientName);
            }
        });
    });
    
    function validateField(input) {
        let isValid = true;
        
        if (input.required && !input.value.trim()) {
            isValid = false;
        } else if (input.type === 'email' && input.value) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            isValid = re.test(input.value.trim());
        } else if (input.type === 'tel' && input.value) {
            isValid = input.value.trim().length >= 7;
        } else if (input.type === 'url' && input.value) {
            try {
                new URL(input.value);
                isValid = true;
            } catch (_) {
                isValid = false;
            }
        }
        
        if (isValid) {
            input.classList.remove('invalid');
            input.classList.add('valid');
        } else {
            input.classList.remove('valid');
            input.classList.add('invalid');
        }
        
        return isValid;
    }
    
    function showAuditLoader(formElement, clientName) {
        const formWrapper = formElement.parentElement;
        
        const loader = document.createElement('div');
        loader.className = 'form-loading-overlay';
        loader.innerHTML = `
            <div class="spinner"></div>
            <div class="loader-status-text" id="loader-status">Connecting to Buzzetic Engine...</div>
            <div class="loader-sub-text" id="loader-sub">Preparing secure request handshake</div>
        `;
        
        formWrapper.appendChild(loader);
        
        const steps = [
            { main: "Analyzing domain metrics...", sub: "Testing loading speed and Core Web Vitals" },
            { main: "Crawling SEO blueprints...", sub: "Comparing keyword index against Dubai Marina targets" },
            { main: "Calculating paid ads ROI...", sub: "Running Meta Conversions API diagnostics" },
            { main: "Routing request to consultant...", sub: "Securing dedicated strategist calendar slot" }
        ];
        
        let currentStep = 0;
        const interval = setInterval(() => {
            if (currentStep < steps.length) {
                const statusText = document.getElementById('loader-status');
                const subText = document.getElementById('loader-sub');
                if (statusText) statusText.textContent = steps[currentStep].main;
                if (subText) subText.textContent = steps[currentStep].sub;
                currentStep++;
            } else {
                clearInterval(interval);
                window.location.href = `thank-you.html?name=${encodeURIComponent(clientName)}`;
            }
        }, 650);
    }

    // 10. Thank You Page personalized greet & Dynamic stepper animations
    const nameLabel = document.getElementById('client-name');
    if (nameLabel) {
        const params = new URLSearchParams(window.location.search);
        const nameVal = params.get('name');
        if (nameVal) {
            nameLabel.textContent = decodeURIComponent(nameVal);
        }
        
        const step2 = document.getElementById('step-2');
        const step3 = document.getElementById('step-3');
        const step4 = document.getElementById('step-4');
        
        setTimeout(() => {
            if (step2) {
                step2.classList.remove('active');
                step2.classList.add('completed');
            }
            if (step3) {
                step3.classList.add('active');
            }
        }, 2000);
        
        setTimeout(() => {
            if (step3) {
                step3.classList.remove('active');
                step3.classList.add('completed');
            }
            if (step4) {
                step4.classList.add('active');
            }
        }, 4000);
    }

});


/* ==========================================================================
   TYPEWRITER TEXT HERO ANIMATION
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const element = document.getElementById('typewriter-text');
    if (element) {
        const words = ["Leads.", "Traffic.", "Sales.", "ROI.", "Revenue."];
        let wordIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typingSpeed = 100;
        
        function type() {
            const currentWord = words[wordIndex];
            
            if (isDeleting) {
                element.textContent = currentWord.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = 50;
            } else {
                element.textContent = currentWord.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 100;
            }
            
            if (!isDeleting && charIndex === currentWord.length) {
                typingSpeed = 1500; // Pause at end of word
                isDeleting = true;
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                wordIndex = (wordIndex + 1) % words.length;
                typingSpeed = 500; // Pause before typing next word
            }
            
            setTimeout(type, typingSpeed);
        }
        
        setTimeout(type, 1000);
    }
});


/* ==========================================================================
   CUSTOM TRANSLATOR ENGINE & GOOGLE CALLBACK
   ========================================================================== */
window.googleTranslateElementInit = function() {
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'ar,en',
        layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
        autoDisplay: false
    }, 'google_translate_element');
};

function applyTranslation(langCode) {
    const cookieVal = langCode === 'ar' ? '/en/ar' : '/en/en';
    
    // Set googtrans cookie on path=/ for the current hostname and root domain
    document.cookie = "googtrans=" + cookieVal + "; path=/;";
    document.cookie = "googtrans=" + cookieVal + "; path=/; domain=" + window.location.hostname;
    
    // Also try setting it with a leading dot for subdomains if applicable
    if (window.location.hostname.includes('.') && !window.location.hostname.match(/^\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}$/)) {
        const parts = window.location.hostname.split('.');
        if (parts.length > 2) {
            const rootDomain = parts.slice(-2).join('.');
            document.cookie = "googtrans=" + cookieVal + "; path=/; domain=." + rootDomain;
        }
        document.cookie = "googtrans=" + cookieVal + "; path=/; domain=." + window.location.hostname;
    }
    
    localStorage.setItem('language', langCode);
    
    // Reload the page to let Google Translate initialize with the new cookie value
    window.location.reload();
}

document.addEventListener('DOMContentLoaded', () => {
    const cachedLang = localStorage.getItem('language') || 'en';
    const langBtns = document.querySelectorAll('.lang-btn');
    
    // Update all button texts based on active language
    langBtns.forEach(btn => {
        btn.textContent = cachedLang === 'ar' ? 'EN' : 'AR';
    });
    
    // Add click listeners to all buttons (both desktop and mobile)
    langBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const currentLang = localStorage.getItem('language') || 'en';
            const nextLang = currentLang === 'en' ? 'ar' : 'en';
            applyTranslation(nextLang);
        });
    });
});


