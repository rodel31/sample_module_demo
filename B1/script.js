function animateCounter(id, target) {
    const el = document.getElementById(id);
    let start = 0;
    const duration = 3000;
    const step = timestamp => {
        if (!start) start = timestamp;
        const progress = Math.min((timestamp - start) / duration, 1);
        el.textContent = Math.floor(progress * target).toLocaleString();
        if (progress < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}
// Usage: animateCounter('stat1', 1234);
