/**
 * Motion design and scroll animations using GSAP & ScrollTrigger.
 */
document.addEventListener('DOMContentLoaded', () => {
  // Check if GSAP is loaded
  if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
    return;
  }

  // Register ScrollTrigger plugin
  gsap.registerPlugin(ScrollTrigger);

  // Check user system preference for reduced motion
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReducedMotion) {
    // Gracefully fade in element states instantly without motion
    gsap.set('.fade-in-up, .fade-in-up-delay, .fade-in-up-more, .fade-in-right, .scroll-reveal, .scroll-reveal-stagger', {
      opacity: 1,
      y: 0,
      x: 0,
      scale: 1
    });
    return;
  }

  // ==========================================
  // 1. Hero Load Animations (Timeline)
  // ==========================================
  const heroTL = gsap.timeline({ defaults: { ease: 'power3.out', duration: 1.2 } });

  heroTL.fromTo('.fade-in-up', 
    { opacity: 0, y: 30 }, 
    { opacity: 1, y: 0, delay: 0.2 }
  );

  heroTL.fromTo('.fade-in-up-delay', 
    { opacity: 0, y: 40 }, 
    { opacity: 1, y: 0 }, 
    '-=0.9'
  );

  heroTL.fromTo('.fade-in-up-more', 
    { opacity: 0, y: 40 }, 
    { opacity: 1, y: 0, stagger: 0.15 }, 
    '-=0.8'
  );

  heroTL.fromTo('.fade-in-right', 
    { opacity: 0, x: 50, scale: 0.95 }, 
    { opacity: 1, x: 0, scale: 1, ease: 'elastic.out(1, 0.85)', duration: 1.6 }, 
    '-=1.2'
  );

  // ==========================================
  // 2. Scroll-Triggered Reveals
  // ==========================================
  
  // Section Headings Reveal
  document.querySelectorAll('.section-title').forEach(title => {
    gsap.fromTo(title,
      { opacity: 0, y: 30 },
      {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: title,
          start: 'top 85%',
          toggleActions: 'play none none none'
        }
      }
    );
  });

  // Values Card Staggered Scroll Trigger
  gsap.fromTo('.value-card',
    { opacity: 0, y: 50 },
    {
      opacity: 1,
      y: 0,
      stagger: 0.2,
      duration: 1,
      ease: 'power3.out',
      scrollTrigger: {
        trigger: '.values-grid',
        start: 'top 80%',
        toggleActions: 'play none none none'
      }
    }
  );

  // Products Asymmetric Grid Items Reveal
  document.querySelectorAll('.product-item').forEach(item => {
    gsap.fromTo(item,
      { opacity: 0, y: 60 },
      {
        opacity: 1,
        y: 0,
        duration: 1.2,
        ease: 'power4.out',
        scrollTrigger: {
          trigger: item,
          start: 'top 85%',
          toggleActions: 'play none none none'
        }
      }
    );
  });

  // Sustainability Section Elements Reveal
  const sustainTrigger = '.sustainability-grid';
  if (document.querySelector(sustainTrigger)) {
    gsap.fromTo('.sustainability-visual',
      { opacity: 0, scale: 0.9, x: -30 },
      {
        opacity: 1,
        scale: 1,
        x: 0,
        duration: 1.2,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: sustainTrigger,
          start: 'top 75%'
        }
      }
    );

    gsap.fromTo('.sustainability-content',
      { opacity: 0, x: 40 },
      {
        opacity: 1,
        x: 0,
        duration: 1.2,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: sustainTrigger,
          start: 'top 70%'
        }
      }
    );

    gsap.fromTo('.bullet-item',
      { opacity: 0, y: 15 },
      {
        opacity: 1,
        y: 0,
        stagger: 0.2,
        duration: 0.8,
        ease: 'power2.out',
        scrollTrigger: {
          trigger: '.sustainability-bullet-points',
          start: 'top 85%'
        }
      }
    );
  }

  // Contact Grid Form Entrance
  const contactTrigger = '.contact-grid';
  if (document.querySelector(contactTrigger)) {
    gsap.fromTo('.contact-header',
      { opacity: 0, x: -30 },
      {
        opacity: 1,
        x: 0,
        duration: 1,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: contactTrigger,
          start: 'top 75%'
        }
      }
    );

    gsap.fromTo('.contact-form-wrapper',
      { opacity: 0, y: 40, scale: 0.98 },
      {
        opacity: 1,
        y: 0,
        scale: 1,
        duration: 1.2,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: contactTrigger,
          start: 'top 70%'
        }
      }
    );
  }
});
