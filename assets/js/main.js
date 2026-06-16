/**
 * Main Interactive JS script for Tropical Agrifoods.
 */
document.addEventListener('DOMContentLoaded', () => {
  // 1. Header Scroll Effect
  const header = document.getElementById('masthead');
  
  const handleScroll = () => {
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };

  window.addEventListener('scroll', handleScroll);
  handleScroll(); // Run on init to handle direct reloads down the page

  // 2. Mobile Menu Toggle
  const menuToggle = document.querySelector('.menu-toggle');
  const mobileDrawer = document.querySelector('.mobile-drawer');

  if (menuToggle && mobileDrawer) {
    menuToggle.addEventListener('click', () => {
      const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
      
      menuToggle.setAttribute('aria-expanded', !isExpanded);
      menuToggle.classList.toggle('is-active');
      mobileDrawer.classList.toggle('is-open');
      
      // Prevent body scroll when menu is open
      if (!isExpanded) {
        document.body.style.overflow = 'hidden';
      } else {
        document.body.style.overflow = '';
      }
    });

    // Close menu when clicking link
    mobileDrawer.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.classList.remove('is-active');
        mobileDrawer.classList.remove('is-open');
        document.body.style.overflow = '';
      });
    });
  }

  // 3. Scroll Reveal Observer
  const revealElements = document.querySelectorAll('.scroll-reveal, .scroll-reveal-stagger');
  
  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, {
      threshold: 0.15,
      rootMargin: '0px 0px -80px 0px'
    });

    revealElements.forEach(el => {
      revealObserver.observe(el);
    });
  } else {
    // Fallback for older browsers
    revealElements.forEach(el => el.classList.add('is-visible'));
  }

  // 4. Stat Counters Count Up
  const stats = document.querySelectorAll('.stat-number');
  const countUp = (el) => {
    const target = parseInt(el.getAttribute('data-target'), 10);
    const suffix = el.getAttribute('data-suffix') || '';
    if (isNaN(target)) return;
    let count = 0;
    const duration = 1500; // 1.5 seconds
    const interval = 16; // 60fps
    const step = target / (duration / interval);
    
    const updateCount = () => {
      count += step;
      if (count < target) {
        el.innerText = Math.floor(count).toLocaleString() + suffix;
        setTimeout(updateCount, interval);
      } else {
        el.innerText = target.toLocaleString() + suffix;
      }
    };
    updateCount();
  };

  if ('IntersectionObserver' in window && stats.length > 0) {
    const statObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          countUp(entry.target);
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });
    stats.forEach(s => statObserver.observe(s));
  }

  // 5. Navigation Dropdowns Toggle
  const dropdownItems = document.querySelectorAll('.nav-item.has-dropdown');
  dropdownItems.forEach(item => {
    const trigger = item.querySelector('.nav-link--dropdown');
    
    if (trigger) {
      trigger.addEventListener('click', (e) => {
        // Prevent default navigation only if it's a click to open
        e.preventDefault();
        const isOpen = item.classList.contains('is-open');
        
        dropdownItems.forEach(d => {
          if (d !== item) {
            d.classList.remove('is-open');
            const otherTrigger = d.querySelector('.nav-link--dropdown');
            if (otherTrigger) otherTrigger.setAttribute('aria-expanded', 'false');
          }
        });
        
        if (!isOpen) {
          item.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        } else {
          item.classList.remove('is-open');
          trigger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    document.addEventListener('click', (e) => {
      if (!item.contains(e.target)) {
        item.classList.remove('is-open');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      }
    });
  });

  /* ==========================================
     CUSTOM FAQ ACCORDION & SIDEBAR LOGIC
     ========================================== */
  const faqQuestions = document.querySelectorAll('.custom-faq-question');
  
  faqQuestions.forEach(question => {
    question.addEventListener('click', () => {
      const item = question.parentElement;
      const answer = item.querySelector('.custom-faq-answer');
      
      // Toggle open state
      const isOpen = item.classList.contains('is-open');
      
      // Close all other open items in the same group
      const parentGroup = item.closest('.faq-category-section');
      if (parentGroup) {
        const siblings = parentGroup.querySelectorAll('.custom-faq-item.is-open');
        siblings.forEach(sibling => {
          if (sibling !== item) {
            sibling.classList.remove('is-open');
            const siblingAnswer = sibling.querySelector('.custom-faq-answer');
            siblingAnswer.style.maxHeight = null;
            sibling.querySelector('.custom-faq-question').setAttribute('aria-expanded', 'false');
          }
        });
      }

      if (isOpen) {
        item.classList.remove('is-open');
        answer.style.maxHeight = null;
        question.setAttribute('aria-expanded', 'false');
      } else {
        item.classList.add('is-open');
        answer.style.maxHeight = answer.scrollHeight + "px";
        question.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // Intersection Observer for highlighting sidebar links
  const faqSections = document.querySelectorAll('.faq-category-section');
  const faqNavLinks = document.querySelectorAll('.faq-nav-link');

  if (faqSections.length > 0 && faqNavLinks.length > 0) {
    const faqObserverOptions = {
      root: null,
      rootMargin: '-20% 0px -60% 0px',
      threshold: 0
    };

    const faqObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          // Remove active class from all links
          faqNavLinks.forEach(link => link.classList.remove('active'));
          // Add active class to corresponding link
          const activeId = entry.target.getAttribute('id');
          const activeLink = document.querySelector(`.faq-nav-link[href="#${activeId}"]`);
          if (activeLink) {
            activeLink.classList.add('active');
          }
        }
      });
    }, faqObserverOptions);

    faqSections.forEach(section => {
      faqObserver.observe(section);
    });
    
    // Handle smooth scrolling for sidebar links
    faqNavLinks.forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const targetId = link.getAttribute('href');
        const targetSection = document.querySelector(targetId);
        
        if (targetSection) {
          const targetPosition = targetSection.getBoundingClientRect().top + window.scrollY;
          window.scrollTo({
            top: targetPosition - 120, // Offset for sticky header
            behavior: 'smooth'
          });
        }
      });
    });
  }

  // 6. Splide.js Hero Carousel Initialization
  const heroSplideEl = document.getElementById('hero-splide');
  if (heroSplideEl && typeof Splide !== 'undefined') {
    new Splide('#hero-splide', {
      type: 'loop',
      autoplay: true,
      interval: 6000,
      pauseOnHover: false,
      pauseOnFocus: false,
      arrows: true,
      pagination: true,
      speed: 1000,
      classes: {
        arrows: 'splide__arrows hero-arrows-new',
        arrow: 'splide__arrow hero-arrow-new',
        prev: 'splide__arrow--prev hero-arrow--prev',
        next: 'splide__arrow--next hero-arrow--next',
        pagination: 'splide__pagination hero-pagination-new',
        page: 'splide__pagination__page',
      }
    }).mount();
  }

  // 7. Dark Mode Toggle
  const themeToggle = document.getElementById('theme-toggle-chk');
  if (themeToggle) {
    const isDarkMode = localStorage.getItem('theme-dark') === 'true';
    themeToggle.checked = isDarkMode;
    if (isDarkMode) {
      document.body.classList.add('dark-mode-active');
    }
    
    themeToggle.addEventListener('change', () => {
      if (themeToggle.checked) {
        document.body.classList.add('dark-mode-active');
        localStorage.setItem('theme-dark', 'true');
      } else {
        document.body.classList.remove('dark-mode-active');
        localStorage.setItem('theme-dark', 'false');
      }
    });
  }
});
