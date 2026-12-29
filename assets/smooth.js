// Lenis smooth scrolling, skipped for people who turn off motion
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const s = document.createElement('script');
  s.src = 'https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js';
  s.onload = () => {
    const lenis = new Lenis({ lerp: 0.1, anchors: true, prevent: n => n.matches('aside,dialog,.scroll,textarea,select') });
    const raf = t => { lenis.raf(t); requestAnimationFrame(raf); };
    requestAnimationFrame(raf);
  };
  document.head.append(s);
}
