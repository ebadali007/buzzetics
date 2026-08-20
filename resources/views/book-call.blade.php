<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Book a free 30-minute strategy call with Buzzetic. Get expert advice on SEO, Google Ads, Meta Ads, website development, and lead generation to grow your business.">
    <title>Book a FREE Strategy Call | Digital Marketing Experts Dubai | Buzzetic</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="styles.css?v=3.0">
</head>
<body>

    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

    <!-- Header Navigation -->
    <header class="header">
        <div class="container header-container">
            <a href="index.html" class="logo">
                Buzzetic<span class="logo-dot"></span>
            </a>
            <nav class="nav-menu">
                <a href="index.html" class="nav-link ">Home</a>
                <a href="about.html" class="nav-link ">About Us</a>
                <a href="services.html" class="nav-link ">Services</a>
                <a href="pricing.html" class="nav-link ">Pricing</a>
                <a href="process.html" class="nav-link ">Our Process</a>
                <a href="faq.html" class="nav-link ">FAQ</a>
                <a href="blog.html" class="nav-link ">Blog</a>
                <a href="contact.html" class="nav-link active">Contact</a>
            </nav>
            <div class="nav-cta">
                
                <button id="lang-toggle" class="lang-btn" aria-label="Toggle Language">AR</button>
                <a href="free-audit.html" class="btn btn-outline">Free Audit</a>
                <a href="https://wa.me/971547944742" target="_blank" class="btn btn-primary"><i class="fa-brands fa-whatsapp"></i> Chat Us</a>
            </div>
            <button class="mobile-nav-toggle" aria-label="Toggle Navigation">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </header>

    <!-- Mobile Navigation Overlay -->
    <div class="mobile-nav-overlay">
        <nav class="mobile-nav-menu">
            <a href="index.html" class="mobile-nav-link ">Home</a>
            <a href="about.html" class="mobile-nav-link ">About Us</a>
            <a href="services.html" class="mobile-nav-link ">Services</a>
            <a href="pricing.html" class="mobile-nav-link ">Pricing</a>
            <a href="process.html" class="mobile-nav-link ">Our Process</a>
            <a href="faq.html" class="mobile-nav-link ">FAQ</a>
            <a href="blog.html" class="mobile-nav-link ">Blog</a>
            <a href="contact.html" class="mobile-nav-link active">Contact</a>
            
                <button id="lang-toggle" class="lang-btn" aria-label="Toggle Language">AR</button>
                <a href="free-audit.html"
            <a href="https://wa.me/971547944742" target="_blank" class="btn btn-primary mobile-btn"><i class="fa-brands fa-whatsapp"></i> Chat Us</a>
        </nav>
    </div>

    <main>
        
        <!-- Hero Section -->
        <section class="hero-section grid-bg-section" style="padding-top: 160px; padding-bottom: 60px;">
            <div class="container text-center grid-bg-content">
                <span class="badge">Accelerate Growth</span>
                <h1 class="hero-title" style="font-size: 40px; margin-bottom: 10px;">Book a FREE Strategy Call</h1>
                <p class="hero-subtitle" style="margin: 0 auto; max-width: 600px; font-size:15px; color: var(--text-muted);">
                    Let's Build a Marketing Strategy That Actually Grows Your Business. Schedule a free 30-minute consultation call with our team.
                </p>
            </div>
        </section>

        <!-- Form Section -->
        <section style="padding: 40px 0 100px;">
            <div class="container">
                <div class="contact-container grid-split" style="max-width: 800px; margin: 0 auto; gap: 40px; align-items: start;">
                    <div class="glass-card" style="padding: 40px;">
                        <h3 style="font-size: 22px; margin-bottom: 24px;">Schedule Call</h3>
                        <form id="call-form" action="thank-you.html" method="GET" style="display:flex; flex-direction:column; gap:20px;">
                            <div class="form-group" style="display:flex; flex-direction:column; gap:8px;">
                                <label for="call-name" style="font-size:12px; font-weight:600; text-transform:uppercase; color:var(--text-muted);">Your Name</label>
                                <input type="text" id="call-name" required placeholder="John Doe" style="padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-tertiary); color: var(--text-main); outline:none;">
                            </div>
                            <div class="form-group" style="display:flex; flex-direction:column; gap:8px;">
                                <label for="call-email" style="font-size:12px; font-weight:600; text-transform:uppercase; color:var(--text-muted);">Email Address</label>
                                <input type="email" id="call-email" required placeholder="john@company.com" style="padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-tertiary); color: var(--text-main); outline:none;">
                            </div>
                            <div class="form-group" style="display:flex; flex-direction:column; gap:8px;">
                                <label for="call-whatsapp" style="font-size:12px; font-weight:600; text-transform:uppercase; color:var(--text-muted);">WhatsApp Number</label>
                                <input type="tel" id="call-whatsapp" required placeholder="+971 50 123 4567" style="padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-tertiary); color: var(--text-main); outline:none;">
                            </div>
                            <div class="form-group" style="display:flex; flex-direction:column; gap:8px;">
                                <label for="call-time" style="font-size:12px; font-weight:600; text-transform:uppercase; color:var(--text-muted);">Preferred Call Date & Time</label>
                                <input type="datetime-local" id="call-time" required style="padding: 12px 16px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: var(--bg-tertiary); color: var(--text-main); outline:none;">
                            </div>
                            <button type="submit" class="btn btn-primary btn-block" style="padding: 14px; font-weight: 700; margin-top:10px;">Book My Free Call <i class="fa-solid fa-calendar-check"></i></button>
                        </form>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:24px;">
                        <div class="glass-card" style="padding: 30px;">
                            <h4 style="font-size: 16px; margin-bottom: 12px;"><i class="fa-solid fa-list-check text-primary"></i> 1. Personalized Analysis</h4>
                            <p style="font-size: 13px; color: var(--text-muted);">We look at your current digital presence and business models in detail.</p>
                        </div>
                        <div class="glass-card" style="padding: 30px;">
                            <h4 style="font-size: 16px; margin-bottom: 12px;"><i class="fa-solid fa-compass text-primary"></i> 2. Roadmap Exploration</h4>
                            <p style="font-size: 13px; color: var(--text-muted);">Explore a strategic marketing roadmap built around target metrics.</p>
                        </div>
                        <div class="glass-card" style="padding: 30px;">
                            <h4 style="font-size: 16px; margin-bottom: 12px;"><i class="fa-solid fa-face-smile text-primary"></i> 3. No Sales Pitch</h4>
                            <p style="font-size: 13px; color: var(--text-muted);">Purely strategic discussion. Get immediate actionable ideas for free.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    
    </main>

    <!-- WhatsApp Floating Action -->
    <a href="https://wa.me/971547944742" class="whatsapp-widget" target="_blank" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="index.html" class="logo">Buzzetic<span class="logo-dot"></span></a>
                <p>Helping businesses grow through data-driven digital marketing strategies that produce real results.</p>
                <div class="social-links">
                    <a href="#" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="services.html">Services</a></li>
                    <li><a href="pricing.html">Pricing</a></li>
                    <li><a href="process.html">Our Process</a></li>
                    <li><a href="faq.html">FAQ</a></li>
                    <li><a href="blog.html">Blog</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <li><a href="seo.html">Search Engine Optimization</a></li>
                    <li><a href="google-ads.html">Google Ads Management</a></li>
                    <li><a href="meta-ads.html">Meta Ads Management</a></li>
                    <li><a href="web-development.html">Website Development</a></li>
                    <li><a href="lead-generation.html">Lead Generation</a></li>
                    <li><a href="industries.html">Industries We Serve</a></li>
                </ul>
            </div>
            
            <div class="footer-newsletter">
                <h4>Newsletter</h4>
                <p>Subscribe to receive marketing insights, digital trends, and SEO strategies.</p>
                <form class="newsletter-form" id="newsletter-form">
                    <input type="email" placeholder="Enter your email" required>
                    <button type="submit" class="btn-icon"><i class="fa-solid fa-arrow-right"></i></button>
                </form>
            </div>
        </div>
        
        <div class="container footer-bottom">
            <p>&copy; 2026 Buzzetic. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="sitemap.html">Sitemap</a>
                <a href="privacy.html">Privacy Policy</a>
                <a href="cookie-policy.html">Cookie Policy</a>
            </div>
        </div>
    </footer>

    <!-- Core Javascript Code -->
    <div id="google_translate_element" style="position:absolute;top:-9999px;left:-9999px;width:0;height:0;overflow:hidden;"></div>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
    <script src="app.js?v=2.1"></script>
</body>
</html>

