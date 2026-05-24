const cars = [
    {
        name: "Volkswagen Golf",
        price: "€28 / day",
        category: "Economy",
        fuel: "Petrol",
        transmission: "Manual",
        year: "2022",
        seats: "5 seats",
        location: "Rinas Airport, Tiranë",
        description: "Efficient and easy to drive — perfect for city trips, coastal drives, and budget-conscious travelers.",
        provider: "AlbRental Team",
        images: [
            "https://images.unsplash.com/photo-1542362567-07c99373c2e4?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1580273916550-e323be2ae537?auto=format&fit=crop&w=1200&q=80"
        ]
    },
    {
        name: "Toyota RAV4",
        price: "€45 / day",
        category: "SUV",
        fuel: "Diesel",
        transmission: "Automatic",
        year: "2021",
        seats: "5 seats",
        location: "Rinas Airport, Tiranë",
        description: "Spacious SUV for families and mountain routes — automatic gearbox and generous luggage capacity.",
        provider: "AlbRental Team",
        images: [
            "https://images.unsplash.com/photo-1519641471654-76ce0107-1c4?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1517949908118-721daa5f9df8?auto=format&fit=crop&w=1200&q=80"
        ]
    },
    {
        name: "Mercedes-Benz E-Class",
        price: "€65 / day",
        category: "Premium",
        fuel: "Diesel",
        transmission: "Automatic",
        year: "2020",
        seats: "5 seats",
        location: "Rinas Airport, Tiranë",
        description: "Executive comfort for business travel — refined interior, smooth ride, and premium road presence.",
        provider: "AlbRental Team",
        images: [
            "https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=1200&q=80",
            "https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=1200&q=80"
        ]
    }
];

const PHONE_TEL = "+355695650215";
const PHONE_WA = "355695650215";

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
                <span class="eyebrow">Rental Details</span>
                <h3>${car.name}</h3>
                <p class="modal-price">${car.price}</p>
                <p>${car.description}</p>
                <table>
                    ${createSpecRow("Category", car.category)}
                    ${createSpecRow("Fuel Type", car.fuel)}
                    ${createSpecRow("Transmission", car.transmission)}
                    ${createSpecRow("Year", car.year)}
                    ${createSpecRow("Seats", car.seats)}
                    ${createSpecRow("Pickup", car.location)}
                    ${createSpecRow("Provider", car.provider)}
                </table>
                <p><strong>Included:</strong> Airport pickup at Rinas (TIA), insurance options available, weekly discounts on request.</p>
                <div class="modal-actions">
                    <a class="btn btn-primary" href="tel:${PHONE_TEL}">Call Now</a>
                    <a class="btn btn-ghost" href="https://wa.me/${PHONE_WA}" target="_blank" rel="noopener">WhatsApp</a>
                    <a class="btn btn-ghost" href="#contact">Request Booking</a>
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
