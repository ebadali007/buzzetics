<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ Str::limit(strip_tags($blog->description), 160) }}">
    <title>{{ $blog->title }} | Buzzetic Blog</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/styles.css?v=3.0">
</head>
<body>

    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

    <!-- Header Navigation -->
    <header class="header">
        <div class="container header-container">
            <a href="/" class="logo">
                Buzzetic<span class="logo-dot"></span>
            </a>
            <nav class="nav-menu">
                <a href="/" class="nav-link">Home</a>
                <a href="/about.html" class="nav-link">About Us</a>
                <a href="/services.html" class="nav-link">Services</a>
                <a href="/pricing.html" class="nav-link">Pricing</a>
                <a href="/process.html" class="nav-link">Our Process</a>
                <a href="/faq.html" class="nav-link">FAQ</a>
                <a href="/blog.html" class="nav-link active">Blog</a>
                <a href="/contact.html" class="nav-link">Contact</a>
            </nav>
            <div class="nav-cta">
                <button id="lang-toggle" class="lang-btn" aria-label="Toggle Language">AR</button>
                <a href="/free-audit.html" class="btn btn-outline">Free Audit</a>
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
            <a href="/" class="mobile-nav-link">Home</a>
            <a href="/about.html" class="mobile-nav-link">About Us</a>
            <a href="/services.html" class="mobile-nav-link">Services</a>
            <a href="/pricing.html" class="mobile-nav-link">Pricing</a>
            <a href="/process.html" class="mobile-nav-link">Our Process</a>
            <a href="/faq.html" class="mobile-nav-link">FAQ</a>
            <a href="/blog.html" class="mobile-nav-link active">Blog</a>
            <a href="/contact.html" class="mobile-nav-link">Contact</a>
            
            <a href="https://wa.me/971547944742" target="_blank" class="btn btn-primary mobile-btn"><i class="fa-brands fa-whatsapp"></i> Chat Us</a>
        </nav>
    </div>

    <main>
        <article class="blog-detail-container" style="padding-top: 160px;">
            <div class="blog-detail-meta">
                <span class="badge" style="background-color: var(--primary); color:white; border:none;">{{ $blog->category }}</span>
                <span><i class="fa-regular fa-calendar"></i> {{ $blog->created_at->format('F d, Y') }}</span>
                <span><i class="fa-regular fa-user"></i> Buzzetic Admin</span>
            </div>
            
            <h1 class="blog-detail-title">{{ $blog->title }}</h1>
            
            <img src="{{ asset('storage/' . $blog->image_path) }}" alt="{{ $blog->title }}" class="blog-detail-img">
            
            <div class="blog-detail-body">
                {!! nl2br(e($blog->description)) !!}
            </div>

            <!-- Conversion callout at bottom -->
            <div class="blog-detail-cta glass-card">
                <h3 style="font-size: 24px; margin-bottom: 12px;">Ready to Scale Your Business in Dubai?</h3>
                <p style="color:var(--text-muted); font-size:14px; margin-bottom: 24px; max-width: 600px; margin-left:auto; margin-right:auto;">
                    Don't let guesswork run your marketing. Schedule a call with our experts to discuss custom-built SEO and Paid Ads pipelines for your business.
                </p>
                <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap;">
                    <a href="/free-audit.html" class="btn btn-primary btn-pulse">Get My Free Marketing Audit</a>
                    <a href="/book-call.html" class="btn btn-outline">Book a Strategy Call</a>
                </div>
            </div>
        </article>
    </main>

    <!-- WhatsApp Floating Action -->
    <a href="https://wa.me/971547944742" class="whatsapp-widget" target="_blank" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <a href="/" class="logo">Buzzetic<span class="logo-dot"></span></a>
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
                    <li><a href="/">Home</a></li>
                    <li><a href="/about.html">About Us</a></li>
                    <li><a href="/services.html">Services</a></li>
                    <li><a href="/pricing.html">Pricing</a></li>
                    <li><a href="/process.html">Our Process</a></li>
                    <li><a href="/faq.html">FAQ</a></li>
                    <li><a href="/blog.html">Blog</a></li>
                    <li><a href="/contact.html">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-col">
                <h4>Services</h4>
                <ul>
                    <li><a href="/seo.html">Search Engine Optimization</a></li>
                    <li><a href="/google-ads.html">Google Ads Management</a></li>
                    <li><a href="/meta-ads.html">Meta Ads Management</a></li>
                    <li><a href="/web-development.html">Website Development</a></li>
                    <li><a href="/lead-generation.html">Lead Generation</a></li>
                    <li><a href="/seo.html">Local SEO</a></li>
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
                <a href="/sitemap.html">Sitemap</a>
                <a href="/privacy.html">Privacy Policy</a>
                <a href="/cookie-policy.html">Cookie Policy</a>
            </div>
        </div>
    </footer>

    <script src="/app.js?v=2.1"></script>
</body>
</html>
