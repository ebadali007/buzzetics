<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Get in touch with Buzzetic. Book a FREE marketing audit or talk to our SEO, PPC & Web Development experts in Dubai today.">
    <title>Contact Us | Book Your FREE Marketing Audit | Buzzetic</title>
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
                <a href="index.html" class="nav-link">Home</a>
                <a href="about.html" class="nav-link">About Us</a>
                <a href="services.html" class="nav-link">Services</a>
                <a href="pricing.html" class="nav-link">Pricing</a>
                <a href="process.html" class="nav-link">Our Process</a>
                <a href="faq.html" class="nav-link">FAQ</a>
                <a href="blog.html" class="nav-link">Blog</a>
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
            <a href="index.html" class="mobile-nav-link">Home</a>
            <a href="about.html" class="mobile-nav-link">About Us</a>
            <a href="services.html" class="mobile-nav-link">Services</a>
            <a href="pricing.html" class="mobile-nav-link">Pricing</a>
            <a href="process.html" class="mobile-nav-link">Our Process</a>
            <a href="faq.html" class="mobile-nav-link">FAQ</a>
            <a href="blog.html" class="mobile-nav-link">Blog</a>
            <a href="contact.html" class="mobile-nav-link active">Contact</a>
            
                <button id="lang-toggle" class="lang-btn" aria-label="Toggle Language">AR</button>
                <a href="free-audit.html"
            <a href="https://wa.me/971547944742" target="_blank" class="btn btn-primary mobile-btn"><i class="fa-brands fa-whatsapp"></i> Chat Us</a>
        </nav>
    </div>

    <main>
        <!-- Hero Section -->
        <section class="hero-section grid-bg-section" style="padding-top: 160px; padding-bottom: 80px;">
            <div class="container text-center grid-bg-content">
                <span class="badge">Start Scaling</span>
                <h1 class="hero-title" style="font-size: 48px; margin-bottom: 20px;">Let's Grow <span class="gradient-text">Your Business</span></h1>
                <p class="hero-subtitle" style="margin: 0 auto; max-width: 600px;">
                    Whether you want to audit your ad accounts, scale maps search terms, or rebuild your website, choose your form path below to coordinate with our Dubai specialist team.
                </p>
            </div>
        </section>

        <!-- Contact Panels -->
        <section style="padding: 60px 0;">
            <div class="container">
                <div class="contact-container">
                    
                    <!-- Left Sidebar details -->
                    <div class="contact-details reveal">
                        <h3 style="font-size: 24px; margin-bottom: 16px;">Contact Information</h3>
                        <p style="color:var(--text-muted); font-size:14px; margin-bottom: 30px;">Every successful partnership starts with a transparent conversation. Drop us a line or connect with us on socials.</p>
                        
                        <div class="contact-card">
                            <i class="fa-solid fa-envelope"></i>
                            <div class="contact-card-info">
                                <h5>Inquiries Email</h5>
                                <p>hello.buzzetic@gmail.com</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <i class="fa-brands fa-whatsapp"></i>
                            <div class="contact-card-info">
                                <h5>WhatsApp Direct</h5>
                                <p>+971 54 794 4742</p>
                            </div>
                        </div>

                        <div class="contact-card">
                            <i class="fa-solid fa-location-dot"></i>
                            <div class="contact-card-info">
                                <h5>Dubai Office</h5>
                                <p>Sheikh Zayed Road, Downtown Dubai, UAE</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Form area -->
                    <div class="reveal">
                        <!-- Switch buttons -->
                        <div style="display:flex; gap:12px; margin-bottom: 30px;">
                            <button class="filter-btn active" id="btn-show-audit" style="flex:1;">Request Free Audit</button>
                            <button class="filter-btn" id="btn-show-inquiry" style="flex:1;">General Inquiry</button>
                        </div>

                        <!-- Form Wrapper 1 (FREE MARKETING AUDIT) -->
                        <div class="form-wrapper" id="panel-audit">
                            <h3 style="font-size: 20px; margin-bottom: 24px;"><i class="fa-solid fa-gauge-high text-primary"></i> Request FREE Marketing Audit</h3>
                            
                            <form id="audit-form" novalidate>
                                <!-- Web3Forms Configuration -->
                                <input type="hidden" name="access_key" value="YOUR_ACCESS_KEY_HERE">
                                <input type="hidden" name="subject" value="New Lead: Buzzetic Marketing Audit Request">
                                <input type="hidden" name="from_name" value="Buzzetic Lead Engine">
                                
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="audit-name">Full Name</label>
                                        <input type="text" id="audit-name" name="name" required placeholder="John Doe">
                                        <span class="error-msg">Name is required</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="audit-email">Email Address</label>
                                        <input type="email" id="audit-email" name="email" required placeholder="john@example.com">
                                        <span class="error-msg">Email is required</span>
                                    </div>
                                </div>

                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="audit-phone">Phone Number</label>
                                        <input type="tel" id="audit-phone" name="phone" placeholder="+971 50 123 4567">
                                    </div>
                                    <div class="form-group">
                                        <label for="audit-website">Website URL (Required)</label>
                                        <input type="url" id="audit-website" name="website" required placeholder="https://mybusiness.com">
                                        <span class="error-msg">Website URL is required</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="audit-service">Main Service of Interest</label>
                                    <select id="audit-service" name="service_interest" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 14px; outline:none; background: var(--bg-primary); color: var(--text-main);">
                                        <option value="seo">Search Engine Optimization (SEO)</option>
                                        <option value="google-ads">Google Ads Management</option>
                                        <option value="meta-ads">Meta Ads (Facebook & Instagram)</option>
                                        <option value="web-dev">Website Development</option>
                                        <option value="lead-gen">Lead Generation Setup</option>
                                        <option value="all">Multiple Services</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="audit-competitor">Main Competitor URL (Optional)</label>
                                    <input type="url" id="audit-competitor" name="competitor_url" placeholder="https://competitor.com">
                                </div>

                                <div class="form-group">
                                    <label for="audit-budget">Estimated Monthly Marketing Budget</label>
                                    <select id="audit-budget" name="marketing_budget" style="width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: var(--radius-md); font-family: inherit; font-size: 14px; outline:none; background: var(--bg-primary); color: var(--text-main);">
                                        <option value="under-2k">Under AED 2,000 / month</option>
                                        <option value="2k-5k">AED 2,000 - AED 5,000 / month</option>
                                        <option value="5k-10k">AED 5,000 - AED 10,000 / month</option>
                                        <option value="10k-plus">AED 10,000+ / month</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 10px;">Submit Audit Request <i class="fa-solid fa-chart-line"></i></button>
                            </form>

                            <div class="form-status-overlay" style="display: none;">
                                <div class="status-card">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <h3>Audit Request Received!</h3>
                                    <p>We've successfully received your details. One of our digital specialists will audit your domain and contact you within 24 hours.</p>
                                    <button class="btn btn-secondary" id="status-reset-btn">Close Window</button>
                                </div>
                            </div>
                        </div>

                        <!-- Form Wrapper 2 (GENERAL INQUIRY) -->
                        <div class="form-wrapper" id="panel-inquiry" style="display:none;">
                            <h3 style="font-size: 20px; margin-bottom: 24px;"><i class="fa-solid fa-envelope-open-text text-primary"></i> Send a Message</h3>
                            
                            <form id="contact-form" novalidate>
                                <!-- Web3Forms Configuration -->
                                <input type="hidden" name="access_key" value="YOUR_ACCESS_KEY_HERE">
                                <input type="hidden" name="subject" value="New Lead: Buzzetic General Inquiry">
                                <input type="hidden" name="from_name" value="Buzzetic Website">
                                
                                <div class="form-grid-2">
                                    <div class="form-group">
                                        <label for="form-name">Full Name</label>
                                        <input type="text" id="form-name" name="name" required placeholder="John Doe">
                                        <span class="error-msg">Name is required</span>
                                    </div>
                                    <div class="form-group">
                                        <label for="form-email">Email Address</label>
                                        <input type="email" id="form-email" name="email" required placeholder="john@example.com">
                                        <span class="error-msg">Email is required</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="form-subject">Subject</label>
                                    <input type="text" id="form-subject" name="subject_line" required placeholder="Website Design & SEO Packages">
                                    <span class="error-msg">Subject is required</span>
                                </div>

                                <div class="form-group">
                                    <label for="form-message">Project Brief / Message</label>
                                    <textarea id="form-message" name="message" rows="5" required placeholder="How can we help your business grow?"></textarea>
                                    <span class="error-msg">Message is required</span>
                                </div>

                                <button type="submit" class="btn btn-primary btn-block" style="margin-top: 10px;">Send Message <i class="fa-solid fa-paper-plane"></i></button>
                            </form>

                            <div class="form-status-overlay" style="display: none;">
                                <div class="status-card">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <h3>Message Received!</h3>
                                    <p>Thank you for reaching out. A Buzzetic consultant will contact you within 1 business day.</p>
                                    <button class="btn btn-secondary" id="status-reset-btn">Close Window</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>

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
                    <li><a href="seo.html">Local SEO</a></li>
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

    <a href="https://wa.me/971547944742" class="whatsapp-widget" target="_blank" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <div id="google_translate_element" style="position:absolute;top:-9999px;left:-9999px;width:0;height:0;overflow:hidden;"></div>
    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async defer></script>
    <script src="app.js?v=2.1"></script>
    <script>
        // Tab selectors inside contact page
        document.addEventListener('DOMContentLoaded', () => {
            const btnAudit = document.getElementById('btn-show-audit');
            const btnInquiry = document.getElementById('btn-show-inquiry');
            const panelAudit = document.getElementById('panel-audit');
            const panelInquiry = document.getElementById('panel-inquiry');

            if (btnAudit && btnInquiry) {
                btnAudit.addEventListener('click', () => {
                    btnAudit.classList.add('active');
                    btnInquiry.classList.remove('active');
                    panelAudit.style.display = 'block';
                    panelInquiry.style.display = 'none';
                });

                btnInquiry.addEventListener('click', () => {
                    btnInquiry.classList.add('active');
                    btnAudit.classList.remove('active');
                    panelInquiry.style.display = 'block';
                    panelAudit.style.display = 'none';
                });
            }

            // Prefill subject tracking from calculator lock
            const urlParams = new URLSearchParams(window.location.search);
            const subjectParam = urlParams.get('subject');
            if (subjectParam && panelInquiry && btnInquiry) {
                btnInquiry.click();
                const subjectInput = document.getElementById('form-subject');
                if (subjectInput) {
                    subjectInput.value = decodeURIComponent(subjectParam);
                }
            }
        });
    </script>
</body>
</html>

