document.querySelectorAll(".feature-card").forEach(card => {
    card.addEventListener("mouseenter", () => {
        card.style.background = "rgba(0,224,255,0.2)";
    });
    card.addEventListener("mouseleave", () => {
        card.style.background = "rgba(255,255,255,0.08)";
    });
});