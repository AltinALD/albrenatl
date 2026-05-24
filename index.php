<?php
/**
 * AlbRental — car rental pitch page (Makina me Qera · Rinas Airport, Tiranë)
 * Prepared as a frontend pitch with PHP/MySQL-ready structure.
 */
$pageTitle = "AlbRental | Makina me Qera · Aeroporti i Rinasit, Tiranë";
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AlbRental — makina me qera në Aeroportin e Rinasit, Tiranë. Marrje 24/7, flotë e mirëmbajtur dhe çmime transparente për qera ditore dhe javore.">
    <meta name="keywords" content="AlbRental, makina me qera, car rental Albania, Tirana airport, Rinas, rent a car Tiranë">
    <meta name="author" content="AlbRental">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="icon" href="assets/images/logo.png" type="image/png">
    <link rel="preconnect" href="https://images.unsplash.com">
    <link rel="preconnect" href="https://plus.unsplash.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <div class="loader" id="loader">
        <img src="assets/images/logo.png" alt="AlbRental" class="loader__logo" width="200" height="80">
    </div>

    <header class="header" id="header">
        <nav class="navbar container">
            <a class="logo" href="#home">
                <img src="assets/images/logo.png" alt="AlbRental — Makina me Qera · Rent a Car" width="160" height="48">
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="#home">Home</a></li>
                <li><a href="#fleet">Fleet</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero" id="home">
            <img
                src="https://images.unsplash.com/photo-1449965408869-eaa3f125bea0?auto=format&fit=crop&w=1800&q=80"
                alt="Rental car on the road in Albania"
                class="hero-bg"
                loading="eager"
            >
            <div class="hero-overlay"></div>
            <div class="hero-content container reveal">
                <span class="eyebrow">Makina me Qera · Rinas Airport, Tiranë</span>
                <h1>Drive Albania with Confidence.</h1>
                <p>AlbRental offers reliable rent-a-car service at Tirana International Airport — open 24 hours, trusted by hundreds of travelers, with a well-maintained fleet and fast pickup.</p>
                <div class="hero-trust">
                    <span class="hero-trust__rating">5.0 ★</span>
                    <span class="hero-trust__reviews">610+ Google reviews</span>
                    <span class="hero-trust__hours">Open 24/7</span>
                </div>
                <div class="hero-actions">
                    <a href="#fleet" class="btn btn-primary">Browse Fleet</a>
                    <a href="#contact" class="btn btn-ghost">Book Now</a>
                </div>
            </div>
            <a href="#fleet" class="scroll-indicator" aria-label="Scroll to fleet">
                <span></span>
            </a>
        </section>

        <section class="section inventory" id="fleet">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">Our Fleet</span>
                    <h2>Cars Ready to Rent</h2>
                    <p>From economy to premium — daily and weekly rates with transparent pricing. Demo fleet for your pitch presentation.</p>
                </div>

                <div class="filter-ui reveal">
                    <button class="chip chip-active">All</button>
                    <button class="chip">Economy</button>
                    <button class="chip">SUV</button>
                    <button class="chip">Premium</button>
                    <button class="chip">Automatic</button>
                    <button class="chip">Manual</button>
                </div>

                <div class="cars-grid">
                    <article class="car-card reveal" data-car-id="0">
                        <div class="car-slider" data-slider>
                            <img src="https://images.unsplash.com/photo-1542362567-07c99373c2e4?auto=format&fit=crop&w=1200&q=80" alt="Volkswagen Golf rental" loading="lazy" class="active">
                            <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=1200&q=80" alt="Volkswagen Golf interior" loading="lazy">
                            <img src="https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=1200&q=80" alt="Volkswagen Golf dashboard" loading="lazy">
                            <button class="slider-btn prev" aria-label="Previous image">&#10094;</button>
                            <button class="slider-btn next" aria-label="Next image">&#10095;</button>
                        </div>
                        <div class="car-content">
                            <h3>Volkswagen Golf</h3>
                            <p class="price">€28 <small>/ day</small></p>
                            <ul class="car-meta">
                                <li>Economy</li>
                                <li>Petrol</li>
                                <li>Manual</li>
                                <li>2022</li>
                                <li>5 seats</li>
                                <li>Rinas Airport</li>
                            </ul>
                            <p class="car-description">Efficient city and highway car — ideal for Tirana, the coast, and short business trips.</p>
                            <button class="btn btn-primary details-btn">View Details</button>
                        </div>
                    </article>

                    <article class="car-card reveal" data-car-id="1">
                        <div class="car-slider" data-slider>
                            <img src="https://images.unsplash.com/photo-1519641471654-76ce0107-1c4?auto=format&fit=crop&w=1200&q=80" alt="Toyota RAV4 rental SUV" loading="lazy" class="active">
                            <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=80" alt="Toyota RAV4 side view" loading="lazy">
                            <img src="https://images.unsplash.com/photo-1517949908118-721daa5f9df8?auto=format&fit=crop&w=1200&q=80" alt="Toyota RAV4 interior" loading="lazy">
                            <button class="slider-btn prev" aria-label="Previous image">&#10094;</button>
                            <button class="slider-btn next" aria-label="Next image">&#10095;</button>
                        </div>
                        <div class="car-content">
                            <h3>Toyota RAV4</h3>
                            <p class="price">€45 <small>/ day</small></p>
                            <ul class="car-meta">
                                <li>SUV</li>
                                <li>Diesel</li>
                                <li>Automatic</li>
                                <li>2021</li>
                                <li>5 seats</li>
                                <li>Rinas Airport</li>
                            </ul>
                            <p class="car-description">Comfortable SUV for families and mountain roads — extra luggage space and a raised driving position.</p>
                            <button class="btn btn-primary details-btn">View Details</button>
                        </div>
                    </article>

                    <article class="car-card reveal" data-car-id="2">
                        <div class="car-slider" data-slider>
                            <img src="https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1200&q=80" alt="Mercedes-Benz E-Class rental" loading="lazy" class="active">
                            <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=1200&q=80" alt="Mercedes-Benz E-Class front" loading="lazy">
                            <img src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=1200&q=80" alt="Mercedes-Benz E-Class interior" loading="lazy">
                            <button class="slider-btn prev" aria-label="Previous image">&#10094;</button>
                            <button class="slider-btn next" aria-label="Next image">&#10095;</button>
                        </div>
                        <div class="car-content">
                            <h3>Mercedes-Benz E-Class</h3>
                            <p class="price">€65 <small>/ day</small></p>
                            <ul class="car-meta">
                                <li>Premium</li>
                                <li>Diesel</li>
                                <li>Automatic</li>
                                <li>2020</li>
                                <li>5 seats</li>
                                <li>Rinas Airport</li>
                            </ul>
                            <p class="car-description">Executive sedan for business travel and special occasions — quiet cabin and premium comfort.</p>
                            <button class="btn btn-primary details-btn">View Details</button>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <section class="section about" id="about">
            <div class="container about-grid">
                <div class="about-content reveal">
                    <span class="eyebrow">About AlbRental</span>
                    <h2>Your trusted rent-a-car at Rinas Airport, Tiranë</h2>
                    <p>AlbRental (Makina me Qera) makes it simple to pick up a car when you land at Tirana International Airport. We focus on clean vehicles, honest pricing, and support you can reach any time — day or night.</p>
                    <p>Whether you are exploring Albania’s coastline, heading to the mountains, or traveling for work, our team helps you choose the right car and get on the road quickly.</p>
                </div>
                <div class="about-media reveal">
                    <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1200&q=80" alt="Traveler at airport with rental car keys" loading="lazy">
                </div>
            </div>
            <div class="container stats">
                <article class="stat reveal">
                    <h3>5.0</h3>
                    <p>Google Rating</p>
                </article>
                <article class="stat reveal">
                    <h3 class="counter" data-target="610">0</h3>
                    <p>Google Reviews</p>
                </article>
                <article class="stat reveal">
                    <h3 class="counter" data-target="24">0</h3>
                    <p>Hours Open Daily</p>
                </article>
            </div>
        </section>

        <section class="section services" id="services">
            <div class="container">
                <div class="section-head reveal">
                    <span class="eyebrow">What We Offer</span>
                    <h2>Rental Services</h2>
                </div>
                <div class="services-grid">
                    <article class="service-card reveal"><span>01</span><h3>Airport Pickup</h3><p>Meet-and-greet at Rinas (TIA) — start driving minutes after you land.</p></article>
                    <article class="service-card reveal"><span>02</span><h3>Daily & Weekly Rates</h3><p>Flexible rental periods with clear pricing and no hidden surprises.</p></article>
                    <article class="service-card reveal"><span>03</span><h3>Insurance Options</h3><p>Full coverage packages available for peace of mind on every trip.</p></article>
                    <article class="service-card reveal"><span>04</span><h3>Unlimited Kilometers</h3><p>Explore Albania freely on selected vehicles and rental plans.</p></article>
                    <article class="service-card reveal"><span>05</span><h3>24/7 Support</h3><p>Always open — call or message us anytime before, during, or after your rental.</p></article>
                    <article class="service-card reveal"><span>06</span><h3>Tirana Delivery</h3><p>Hotel and city delivery available on request for added convenience.</p></article>
                </div>
            </div>
        </section>

        <section class="section contact" id="contact">
            <div class="container contact-grid">
                <div class="contact-card reveal">
                    <span class="eyebrow">Get in Touch</span>
                    <h2>Contact AlbRental</h2>
                    <p>Book your car, check availability, or ask about airport pickup at Rinas. We respond quickly — 24 hours a day.</p>
                    <ul class="contact-list">
                        <li><strong>Phone:</strong> <a href="tel:+355695650215">+355 69 565 0215</a></li>
                        <li><strong>Address:</strong> Rinas Airport, Tiranë 1015, Albania</li>
                        <li><strong>Hours:</strong> Open 24 hours</li>
                        <li><strong>Rating:</strong> 5.0 ★ (610 reviews on Google)</li>
                    </ul>
                    <a
                        class="map-placeholder map-link"
                        href="https://www.google.com/maps/search/Rinas+Airport+Tirana+Albania"
                        target="_blank"
                        rel="noopener"
                        aria-label="Open directions to Rinas Airport on Google Maps"
                    >
                        <span>Rinas Airport, Tiranë 1015</span>
                        <small>Get directions →</small>
                    </a>
                </div>

                <form class="contact-form reveal" action="#" method="post">
                    <h3>Request a Booking</h3>
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Your full name" required>
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="+355 6x xxx xxxx" required>
                    <label for="car">Preferred Vehicle</label>
                    <input type="text" id="car" name="car" placeholder="e.g. Toyota RAV4">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Pickup date, return date, flight number..."></textarea>
                    <button type="submit" class="btn btn-primary">Send Request</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-grid">
            <div>
                <a class="footer-logo" href="#home">
                    <img src="assets/images/logo.png" alt="AlbRental" width="140" height="42">
                </a>
                <p>Makina me qera · Rent a Car at Tirana International Airport (Rinas). Trusted service, modern fleet, open around the clock.</p>
            </div>
            <div>
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#fleet">Fleet</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div>
                <h5>Contact</h5>
                <ul>
                    <li><a href="tel:+355695650215">+355 69 565 0215</a></li>
                    <li>Rinas Airport, Tiranë</li>
                    <li>Open 24 hours</li>
                </ul>
            </div>
        </div>
        <div class="container footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> AlbRental · Makina me Qera. All rights reserved.</p>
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
        href="https://wa.me/355695650215"
        target="_blank"
        rel="noopener"
        class="whatsapp-float"
        aria-label="Chat on WhatsApp"
    >WA</a>

    <div class="mobile-contact-bar">
        <a href="tel:+355695650215">Call</a>
        <a href="https://wa.me/355695650215" target="_blank" rel="noopener">WhatsApp</a>
        <a href="https://www.google.com/maps/search/Rinas+Airport+Tirana+Albania" target="_blank" rel="noopener">Directions</a>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
