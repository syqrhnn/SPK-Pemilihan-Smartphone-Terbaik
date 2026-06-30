import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", function () {
    // 1. Fade-in via IntersectionObserver
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = "";
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: "0px 0px -40px 0px" }
    );
    document.querySelectorAll(".animate-fade-in-up.opacity-0, .animate-fade-in.opacity-0")
        .forEach((el) => observer.observe(el));

    // 2. Form submit loading state
    document.querySelectorAll("form").forEach((form) => {
        form.addEventListener("submit", function (e) {
            const submitBtn = form.querySelector('[type="submit"]');
            if (!submitBtn) return;
            const hasConfirm = submitBtn.getAttribute("onclick");
            if (hasConfirm) return;
            setTimeout(() => {
                submitBtn.classList.add("btn-loading");
                submitBtn.disabled = true;
            }, 10);
        });
    });

    // 3. Counter animation
    const counters = document.querySelectorAll(".stat-value[data-count]");
    counters.forEach((counter) => {
        const target   = parseFloat(counter.dataset.count);
        const isDecimal = target % 1 !== 0;
        const duration  = 800;
        const start     = performance.now();
        const update = (now) => {
            const elapsed  = now - start;
            const progress = Math.min(elapsed / duration, 1);
            const eased    = 1 - Math.pow(1 - progress, 3);
            const current  = target * eased;
            counter.textContent = isDecimal ? current.toFixed(4) : Math.floor(current);
            if (progress < 1) requestAnimationFrame(update);
        };
        requestAnimationFrame(update);
    });

    // 4. Progress bar animation
    const progressBars = document.querySelectorAll(".progress-bar[data-width]");
    setTimeout(() => {
        progressBars.forEach((bar) => {
            bar.style.width = bar.dataset.width + "%";
        });
    }, 300);

    // 5. Table row stagger
    document.querySelectorAll(".table-tech tbody tr").forEach((row, i) => {
        row.style.opacity = "0";
        row.style.transform = "translateY(6px)";
        row.style.transition = "opacity 0.2s ease, transform 0.2s ease";
        setTimeout(() => {
            row.style.opacity = "";
            row.style.transform = "";
        }, 50 + i * 30);
    });

    // 6. Active sidebar link indicator
    const activeLink = document.querySelector(".sidebar-link.active");
    if (activeLink) {
        activeLink.style.transition = "all 0.3s ease";
    }
});
