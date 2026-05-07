const cars = [
    {
        name: "Mercedes-Benz C-Class AMG",
        price: "€44,900",
        mileage: "79,000 km",
        fuel: "Petrol",
        transmission: "Automatic",
        year: "2019",
        engine: "2.0L Turbo",
        location: "Kondovo, Skopje",
        description: "Sport-focused premium sedan with AMG package, ambient interior lighting, and complete service history.",
        seller: "EN-VAL Premium Team",
        images: [
            "https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=1200&q=80"
        ]
    },
    {
        name: "BMW X5 M Package",
        price: "€58,500",
        mileage: "92,000 km",
        fuel: "Diesel",
        transmission: "Automatic",
        year: "2020",
        engine: "3.0L",
        location: "Kondovo, Skopje",
        description: "Luxury SUV with M package aesthetics, adaptive suspension, and panoramic roof for long-distance comfort.",
        seller: "EN-VAL Premium Team",
        images: [
            "https://images.unsplash.com/photo-1523983388277-336a66bf9bcd?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1517949908118-721daa5f9df8?auto=format&fit=crop&w=1200&q=80"
        ]
    },
    {
        name: "Audi A6 S-Line",
        price: "€47,700",
        mileage: "68,500 km",
        fuel: "Diesel",
        transmission: "Automatic",
        year: "2021",
        engine: "2.0 TDI",
        location: "Kondovo, Skopje",
        description: "Executive sedan with S-Line package, virtual cockpit, and highly refined premium cabin finish.",
        seller: "EN-VAL Premium Team",
        images: [
            "https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1619767886558-efdc259cde1a?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=1200&q=80"
        ]
    }
];

window.addEventListener("load", () => {
    const loader = document.getElementById("loader");
    setTimeout(() => loader.classList.add("hidden"), 700);
});

const header = document.getElementById("header");
const navToggle = document.getElementById("navToggle");
const navLinks = document.getElementById("navLinks");

window.addEventListener("scroll", () => {
    header.classList.toggle("scrolled", window.scrollY > 16);
});

navToggle.addEventListener("click", () => {
    const isOpen = navLinks.classList.toggle("open");
    navToggle.setAttribute("aria-expanded", String(isOpen));
});

navLinks.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
        navLinks.classList.remove("open");
        navToggle.setAttribute("aria-expanded", "false");
    });
});

document.querySelectorAll("[data-slider]").forEach((slider) => {
    const slides = slider.querySelectorAll("img");
    let current = 0;

    const showSlide = (index) => {
        slides[current].classList.remove("active");
        current = (index + slides.length) % slides.length;
        slides[current].classList.add("active");
    };

    slider.querySelector(".next").addEventListener("click", () => showSlide(current + 1));
    slider.querySelector(".prev").addEventListener("click", () => showSlide(current - 1));
    setInterval(() => showSlide(current + 1), 4200);
});

const revealObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                revealObserver.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.14 }
);

document.querySelectorAll(".reveal").forEach((el) => revealObserver.observe(el));

const counterObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = Number(el.dataset.target);
            let count = 0;
            const step = Math.max(1, Math.floor(target / 70));
            const timer = setInterval(() => {
                count += step;
                if (count >= target) {
                    count = target;
                    clearInterval(timer);
                }
                el.textContent = count.toLocaleString();
            }, 20);
            counterObserver.unobserve(el);
        });
    },
    { threshold: 0.8 }
);

document.querySelectorAll(".counter").forEach((counter) => counterObserver.observe(counter));

const modal = document.getElementById("carModal");
const modalBody = document.getElementById("modalBody");
const modalClose = document.getElementById("modalClose");

const createSpecRow = (label, value) => `<tr><td>${label}</td><td>${value}</td></tr>`;

const openModal = (car) => {
    modalBody.innerHTML = `
        <div class="modal-grid">
            <div class="modal-gallery">
                ${car.images.map((img) => `<img src="${img}" alt="${car.name}" loading="lazy">`).join("")}
            </div>
            <div class="modal-specs">
                <span class="eyebrow">Vehicle Details</span>
                <h3>${car.name}</h3>
                <p class="modal-price">${car.price}</p>
                <p>${car.description}</p>
                <table>
                    ${createSpecRow("Mileage", car.mileage)}
                    ${createSpecRow("Fuel Type", car.fuel)}
                    ${createSpecRow("Transmission", car.transmission)}
                    ${createSpecRow("Year", car.year)}
                    ${createSpecRow("Engine", car.engine)}
                    ${createSpecRow("Location", car.location)}
                    ${createSpecRow("Seller", car.seller)}
                </table>
                <p><strong>Financing:</strong> Flexible financing assistance available (placeholder for future backend options).</p>
                <div class="modal-actions">
                    <a class="btn btn-primary" href="tel:+38972600887">Call Seller</a>
                    <a class="btn btn-ghost" href="https://wa.me/38972600887" target="_blank" rel="noopener">WhatsApp</a>
                    <a class="btn btn-ghost" href="https://www.instagram.com/autoenval/" target="_blank" rel="noopener">Instagram</a>
                </div>
            </div>
        </div>
    `;
    modal.classList.add("open");
    modal.setAttribute("aria-hidden", "false");
    document.body.style.overflow = "hidden";
};

const closeModal = () => {
    modal.classList.remove("open");
    modal.setAttribute("aria-hidden", "true");
    document.body.style.overflow = "";
};

document.querySelectorAll(".car-card").forEach((card) => {
    const id = Number(card.dataset.carId);
    card.querySelector(".details-btn").addEventListener("click", () => openModal(cars[id]));
});

modalClose.addEventListener("click", closeModal);
modal.querySelector("[data-close-modal]").addEventListener("click", closeModal);

window.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && modal.classList.contains("open")) closeModal();
});
