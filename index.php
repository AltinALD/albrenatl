<?php
/**
 * EN-VAL premium dealership concept page
 * Prepared as a frontend pitch with PHP/MySQL-ready structure.
 */
$pageTitle = "EN-VAL | Premium Vehicles in Kondovo, Skopje";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EN-VAL premium car dealership concept in Kondovo, Skopje. Explore luxury vehicles, trusted quality, and modern services.">
    <meta name="keywords" content="EN-VAL, car dealership, Kondovo, Skopje, premium cars, Mercedes, BMW, Audi">
    <meta name="author" content="EN-VAL">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://plus.unsplash.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="loader" id="loader">
        <div class="loader__ring"></div>
        <p>EN-VAL</p>
    </div>

    <header class="header" id="header">
        <nav class="navbar container">
            <a class="logo" href="#home">EN-VAL</a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Home</a></li>
                <li><a href="#inventory">Inventory</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero" id="home">
            <img
                src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=1800&q=80"
                alt="Luxury premium car"
                class="hero-bg"
                loading="eager"
            >
            <div class="hero-overlay"></div>
            <div class="hero-content container reveal">
                <span class="eyebrow">Kondovo, Skopje</span>
                <h1>Premium Vehicles. Trusted Quality.</h1>
                <p>Discover carefully selected luxury vehicles at EN-VAL with transparent service and confidence-driven buying.</p>
                <div class="hero-actions">
                    <a href="#inventory" class="btn btn-primary">View Cars</a>
                    <a href="#contact" class="btn btn-ghost">Contact Us</a>
                </div>
            </div>
            <a href="#inventory" class="scroll-indicator" aria-label="Scroll to inventory">
                <span></span>
            </a>
        </section>

        <section class="section inventory" id="inventory">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">Featured Collection</span>
                    <h2>Luxury Inventory Showcase</h2>
                    <p>A premium preview of our curated vehicles. This is a concept demo with mock data for presentation.</p>
                </div>

                <div class="filter-ui reveal">
                    <button class="chip chip-active">All</button>
                    <button class="chip">SUV</button>
                    <button class="chip">Sedan</button>
                    <button class="chip">Automatic</button>
                    <button class="chip">Diesel</button>
                    <button class="chip">Petrol</button>
                </div>

                <div class="cars-grid">
                    <article class="car-card reveal" data-car-id="0">
                        <div class="car-slider" data-slider>
                            <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=80" alt="Mercedes C-Class AMG front view" loading="lazy" class="active">
                            <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80" alt="Mercedes C-Class AMG side view" loading="lazy">
                            <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=1200&q=80" alt="Mercedes C-Class AMG interior" loading="lazy">
                            <button class="slider-btn prev" aria-label="Previous image">&#10094;</button>
                            <button class="slider-btn next" aria-label="Next image">&#10095;</button>
                        </div>
                        <div class="car-content">
                            <h3>Mercedes-Benz C-Class AMG</h3>
                            <p class="price">€44,900</p>
                            <ul class="car-meta">
                                <li>79,000 km</li>
                                <li>Petrol</li>
                                <li>Automatic</li>
                                <li>2019</li>
                                <li>2.0L Turbo</li>
                                <li>Kondovo, Skopje</li>
                            </ul>
                            <p class="car-description">Sport-focused premium sedan with AMG styling, digital cockpit, and full maintenance history.</p>
                            <button class="btn btn-primary details-btn">View Details</button>
                        </div>
                    </article>

                    <article class="car-card reveal" data-car-id="1">
                        <div class="car-slider" data-slider>
                            <img src="https://images.unsplash.com/photo-1523983388277-336a66bf9bcd?auto=format&fit=crop&w=1200&q=80" alt="BMW X5 M Package front view" loading="lazy" class="active">
                            <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=80" alt="BMW X5 M Package rear view" loading="lazy">
                            <img src="https://images.unsplash.com/photo-1517949908118-721daa5f9df8?auto=format&fit=crop&w=1200&q=80" alt="BMW X5 M Package interior" loading="lazy">
                            <button class="slider-btn prev" aria-label="Previous image">&#10094;</button>
                            <button class="slider-btn next" aria-label="Next image">&#10095;</button>
                        </div>
                        <div class="car-content">
                            <h3>BMW X5 M Package</h3>
                            <p class="price">€58,500</p>
                            <ul class="car-meta">
                                <li>92,000 km</li>
                                <li>Diesel</li>
                                <li>Automatic</li>
                                <li>2020</li>
                                <li>3.0L</li>
                                <li>Kondovo, Skopje</li>
                            </ul>
                            <p class="car-description">Luxury SUV with M Package styling, panoramic roof, and advanced safety technology.</p>
                            <button class="btn btn-primary details-btn">View Details</button>
                        </div>
                    </article>

                    <article class="car-card reveal" data-car-id="2">
                        <div class="car-slider" data-slider>
                            <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=1200&q=80" alt="Audi A6 S-Line front view" loading="lazy" class="active">
                            <img src="https://images.unsplash.com/photo-1619767886558-efdc259cde1a?auto=format&fit=crop&w=1200&q=80" alt="Audi A6 S-Line side view" loading="lazy">
                            <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=1200&q=80" alt="Audi A6 S-Line cockpit" loading="lazy">
                            <button class="slider-btn prev" aria-label="Previous image">&#10094;</button>
                            <button class="slider-btn next" aria-label="Next image">&#10095;</button>
                        </div>
                        <div class="car-content">
                            <h3>Audi A6 S-Line</h3>
                            <p class="price">€47,700</p>
                            <ul class="car-meta">
                                <li>68,500 km</li>
                                <li>Diesel</li>
                                <li>Automatic</li>
                                <li>2021</li>
                                <li>2.0 TDI</li>
                                <li>Kondovo, Skopje</li>
                            </ul>
                            <p class="car-description">Elegant executive sedan with S-Line trim, virtual cockpit, and premium leather interior.</p>
                            <button class="btn btn-primary details-btn">View Details</button>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section about" id="about">
            <div class="container about-grid">
                <div class="about-content reveal">
                    <span class="eyebrow">About EN-VAL</span>
                    <h2>Your trusted premium dealership in Kondovo, Skopje</h2>
                    <p>EN-VAL focuses on quality, transparency, and long-term trust. Every vehicle is selected with strict standards and prepared for customers who value confidence and luxury.</p>
                    <p>Our concept combines personal guidance with a modern automotive experience, from first contact to final delivery.</p>
                </div>
                <div class="about-media reveal">
                    <img src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=1200&q=80" alt="Premium dealership showroom" loading="lazy">
                </div>
            </div>
            <div class="container stats">
                <article class="stat reveal">
                    <h3 class="counter" data-target="12">0</h3>
                    <p>Years of Experience</p>
                </article>
                <article class="stat reveal">
                    <h3 class="counter" data-target="850">0</h3>
                    <p>Satisfied Clients</p>
                </article>
                <article class="stat reveal">
                    <h3 class="counter" data-target="1200">0</h3>
                    <p>Vehicles Sold</p>
                </article>
            </div>
        </section>

        <section class="section services" id="services">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">What We Offer</span>
                    <h2>Premium Services</h2>
                </div>
                <div class="services-grid">
                    <article class="service-card reveal"><span>01</span><h3>Car Sales</h3><p>Curated selection of premium vehicles with verified quality.</p></article>
                    <article class="service-card reveal"><span>02</span><h3>Vehicle Import</h3><p>Import assistance for premium European models on request.</p></article>
                    <article class="service-card reveal"><span>03</span><h3>Trade-In</h3><p>Simple and transparent trade-in options for your current vehicle.</p></article>
                    <article class="service-card reveal"><span>04</span><h3>Financing Assistance</h3><p>Guidance with financing partners and flexible payment options.</p></article>
                    <article class="service-card reveal"><span>05</span><h3>Vehicle Inspection</h3><p>Detailed inspection and preparation before every handover.</p></article>
                    <article class="service-card reveal"><span>06</span><h3>Customer Support</h3><p>Fast communication and personalized support after purchase.</p></article>
                </div>
            </div>
        </section>

        <section class="section contact" id="contact">
            <div class="container contact-grid">
                <div class="contact-card reveal">
                    <span class="eyebrow">Get in Touch</span>
                    <h2>Contact EN-VAL</h2>
                    <p>Reach us for availability, financing info, or to schedule a vehicle viewing in Kondovo, Skopje.</p>
                    <ul class="contact-list">
                        <li><strong>Phone:</strong> <a href="tel:+38972600887">072600887</a></li>
                        <li><strong>Location:</strong> Kondovo, Skopje</li>
                        <li><strong>Instagram:</strong> <a href="https://www.instagram.com/autoenval/" target="_blank" rel="noopener">autoenval</a></li>
                    </ul>
                    <div class="map-placeholder" role="img" aria-label="Map placeholder for Kondovo, Skopje">
                        <span>Kondovo, Skopje</span>
                    </div>
                </div>

                <form class="contact-form reveal" action="#" method="post">
                    <h3>Send Inquiry</h3>
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Your full name" required>
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="07x xxx xxx" required>
                    <label for="car">Interested Vehicle</label>
                    <input type="text" id="car" name="car" placeholder="Mercedes C-Class AMG">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Tell us what you're looking for..."></textarea>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <h4>EN-VAL</h4>
                <p>Premium automotive dealership concept designed for trust, quality, and modern customer experience.</p>
            </div>
            <div>
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#inventory">Inventory</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div>
                <h5>Contact</h5>
                <ul>
                    <li>072600887</li>
                    <li>Kondovo, Skopje</li>
                    <li><a href="https://www.instagram.com/autoenval/" target="_blank" rel="noopener">Instagram</a></li>
                </ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> EN-VAL. All rights reserved.</p>
        </div>
    </footer>

    <div class="car-modal" id="carModal" aria-hidden="true">
        <div class="car-modal__backdrop" data-close-modal></div>
        <div class="car-modal__content">
            <button class="modal-close" id="modalClose" aria-label="Close modal">&times;</button>
            <div id="modalBody"></div>
        </div>
    </div>

    <a
        href="https://wa.me/38972600887"
        target="_blank"
        rel="noopener"
        class="whatsapp-float"
        aria-label="Chat on WhatsApp"
    >WA</a>

    <div class="mobile-contact-bar">
        <a href="tel:+38972600887">Call</a>
        <a href="https://wa.me/38972600887" target="_blank" rel="noopener">WhatsApp</a>
        <a href="https://www.instagram.com/autoenval/" target="_blank" rel="noopener">Instagram</a>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
