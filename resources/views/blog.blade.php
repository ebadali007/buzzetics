<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Explore the Buzzetic Blog for expert insights on SEO, Google Ads, Meta Ads, website development, lead generation, and digital marketing strategies.">
    <title>Digital Marketing Blog | SEO, Google Ads & Business Growth Tips | Buzzetic</title>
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
                <a href="blog.html" class="nav-link active">Blog</a>
                <a href="contact.html" class="nav-link">Contact</a>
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
            <a href="blog.html" class="mobile-nav-link active">Blog</a>
            <a href="contact.html" class="mobile-nav-link">Contact</a>
            
                <button id="lang-toggle" class="lang-btn" aria-label="Toggle Language">AR</button>
                <a href="free-audit.html"
            <a href="https://wa.me/971547944742" target="_blank" class="btn btn-primary mobile-btn"><i class="fa-brands fa-whatsapp"></i> Chat Us</a>
        </nav>
    </div>

    <main>
        <!-- Hero Section -->
        <section class="hero-section grid-bg-section" style="padding-top: 160px; padding-bottom: 80px;">
            <div class="container text-center grid-bg-content">
                <span class="badge">Blog & Insights</span>
                <h1 class="hero-title" style="font-size: 48px; margin-bottom: 20px;">Insights & <span class="gradient-text">Growth Strategies</span></h1>
                <p class="hero-subtitle" style="margin: 0 auto; max-width: 600px;">
                    Welcome to the Buzzetic Blog—your resource for practical digital marketing insights, SEO strategies, paid advertising tips, website optimization, and business growth ideas.
                </p>
            </div>
        </section>

        <!-- Blog Articles Grid -->
        <section style="padding: 60px 0;">
            <div class="container">
                <div class="blog-grid reveal">
                    @isset($blogs)
                        @foreach($blogs as $blog)
                            <div class="blog-card">
                                <div class="blog-img-container">
                                    <img src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->title }}" class="blog-card-img">
                                </div>
                                <div class="blog-meta">
                                    <span class="blog-cat">{{ $blog->category }}</span>
                                    <h3 class="blog-title">{{ $blog->title }}</h3>
                                    <p class="blog-excerpt">{{ Str::limit(strip_tags($blog->description), 120) }}</p>
                                    <a href="{{ url('blog/' . $blog->slug) }}" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                        @endforeach
                    @endisset

                    <!-- Article 1 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">SEO</span>
                            <h3 class="blog-title">The Complete Guide to SEO for Dubai Businesses</h3>
                            <p class="blog-excerpt">Learn how to improve your Google rankings and attract local customers in the competitive UAE market.</p>
                            <a href="blog-dubai-seo-guide.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    
                    <!-- Article 2 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Strategy</span>
                            <h3 class="blog-title">Google Ads vs SEO: Which One Is Right for Your Business?</h3>
                            <p class="blog-excerpt">Understand the strengths of both paid advertising and search engine optimization, and when to deploy each.</p>
                            <a href="blog-google-ads-vs-seo.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    
                    <!-- Article 3 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Google Ads</span>
                            <h3 class="blog-title">10 Common Google Ads Mistakes That Waste Your Budget</h3>
                            <p class="blog-excerpt">Avoid costly setup errors and improve your campaign performance to maximize your return on ad spend.</p>
                            <a href="blog-google-ads-mistakes.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Article 4 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Lead Generation</span>
                            <h3 class="blog-title">How to Generate More Leads Without Increasing Budget</h3>
                            <p class="blog-excerpt">Practical tips to optimize conversion rates (CRO) on landing pages to convert existing traffic.</p>
                            <a href="blog-generate-leads-cro.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Article 5 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Web Dev</span>
                            <h3 class="blog-title">Why Every Business Needs a High-Converting Website</h3>
                            <p class="blog-excerpt">Discover how great web design supports business growth.</p>
                            <a href="blog-high-converting-website.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Article 6 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Local SEO</span>
                            <h3 class="blog-title">Local SEO Checklist for Small Businesses</h3>
                            <p class="blog-excerpt">A step-by-step guide to optimizing Google Maps and citation directories for regional visibility.</p>
                            <a href="blog-local-seo-checklist.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Article 7 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Meta Ads</span>
                            <h3 class="blog-title">Meta Ads Best Practices for Higher Conversions</h3>
                            <p class="blog-excerpt">Learn how to create Facebook and Instagram campaigns that capture high-intent visual audience logs.</p>
                            <a href="blog-meta-ads-conversions.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Article 8 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Performance</span>
                            <h3 class="blog-title">How Website Speed Affects SEO and Sales</h3>
                            <p class="blog-excerpt">Understand why faster websites perform better in search rankings, user experience, and shopping checkouts.</p>
                            <a href="blog-speed-affects-seo.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <!-- Article 9 -->
                    <div class="blog-card">
                        <div class="blog-meta">
                            <span class="blog-cat">Marketing</span>
                            <h3 class="blog-title">Beginner's Guide to Digital Marketing</h3>
                            <p class="blog-excerpt">A complete introduction to digital customer acquisition for local UAE business owners.</p>
                            <a href="blog-digital-marketing-guide.html" style="font-size: 13px; font-weight: 600; color: var(--primary);">Read Article <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                
                <!-- Blog Callout Newsletter -->
                <div class="glass-card text-center" style="margin-top: 60px; padding: 40px; background-color: var(--bg-secondary);">
                    <h3 style="font-size: 20px; margin-bottom: 8px;">Subscribe to our Growth Newsletter</h3>
                    <p style="color:var(--text-muted); font-size:14px; margin-bottom: 24px; max-width:500px; margin-left:auto; margin-right:auto;">Get actionable SEO checklists, ad tips, and website speed updates sent straight to your inbox.</p>
                    <form id="newsletter-form-inline" style="display:flex; justify-content:center; gap:12px; max-width:400px; margin: 0 auto;">
                        <input type="email" placeholder="email@address.com" required style="padding: 10px 16px; border: 1px solid var(--border-color); border-radius: var(--radius-md); outline:none; flex:1; font-size:14px;">
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </form>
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
</body>
</html>

