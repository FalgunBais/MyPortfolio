/**
 * FALGUN BAIS — Vice City Interactive Motion, Parallax, Nav Indicator, Sound & AJAX
 */
document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide) {
    window.lucide.createIcons();
  }

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const isMobileViewport = window.matchMedia('(max-width: 820px)').matches;
  const animationsEnabled = document.documentElement.getAttribute('data-animations') !== '0' && !prefersReducedMotion;
  const parallaxEnabled = document.documentElement.getAttribute('data-parallax') !== '0' && !prefersReducedMotion && !isMobileViewport;

  // 1. Cinematic Preloader Dismissal
  const preloader = document.getElementById('preloader');
  if (preloader) {
    const dismiss = () => preloader.classList.add('is-done');
    if (prefersReducedMotion) {
      dismiss();
    } else {
      setTimeout(dismiss, 420);
    }
  }

  // 2. Page Transitions
  const pageTransition = document.getElementById('page-transition');
  document.querySelectorAll('a[data-transition-link]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      if (!href || href.includes('#') || e.metaKey || e.ctrlKey || e.shiftKey || prefersReducedMotion || !pageTransition) {
        return;
      }
      e.preventDefault();
      pageTransition.classList.add('is-active');
      setTimeout(() => { window.location.href = href; }, 200);
    });
  });

  // 3. Theme Toggle (when enabled in Control Center)
  const themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const current = document.documentElement.getAttribute('data-theme') || 'dark';
      const next = current === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      try { localStorage.setItem('portfolio_theme', next); } catch (err) {}
    });
  }

  // 4. Mobile Drawer
  const menuBtn = document.getElementById('mobile-menu-btn');
  const closeBtn = document.getElementById('mobile-close-btn');
  const drawer = document.getElementById('mobile-drawer');
  const backdrop = document.getElementById('mobile-backdrop');

  const setDrawerOpen = (open) => {
    if (!drawer || !backdrop || !menuBtn) return;
    drawer.classList.toggle('is-open', open);
    backdrop.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.style.overflow = open ? 'hidden' : '';
  };

  if (menuBtn) menuBtn.addEventListener('click', () => setDrawerOpen(true));
  if (closeBtn) closeBtn.addEventListener('click', () => setDrawerOpen(false));
  if (backdrop) backdrop.addEventListener('click', () => setDrawerOpen(false));
  document.querySelectorAll('.mobile-nav-link').forEach((item) => {
    item.addEventListener('click', () => setDrawerOpen(false));
  });

  // 5. Floating Navbar Animated Active-Section Indicator
  const navLinks = Array.from(document.querySelectorAll('.desktop-nav .nav-link'));
  const indicator = document.getElementById('nav-indicator');

  const moveIndicator = (targetLink) => {
    if (!indicator || !targetLink) return;
    navLinks.forEach((l) => l.classList.toggle('is-active', l === targetLink));
    indicator.style.width = `${targetLink.offsetWidth}px`;
    indicator.style.transform = `translateX(${targetLink.offsetLeft}px)`;
    indicator.style.opacity = '1';
  };

  if (navLinks.length && indicator) {
    const sections = navLinks
      .map((link) => {
        const key = link.getAttribute('data-section');
        const el = key ? document.getElementById(key) : null;
        return el ? { link, el } : null;
      })
      .filter(Boolean);

    if (sections.length) {
      moveIndicator(sections[0].link);
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const found = sections.find((s) => s.el === entry.target);
              if (found) moveIndicator(found.link);
            }
          });
        },
        { rootMargin: '-38% 0px -52% 0px', threshold: 0 }
      );
      sections.forEach((s) => observer.observe(s.el));
      window.addEventListener('resize', () => {
        const active = document.querySelector('.desktop-nav .nav-link.is-active') || navLinks[0];
        if (active) moveIndicator(active);
      });
    }
  }

  // 6. Animated Hero Roles Cycling
  const roleEl = document.getElementById('animated-role');
  if (roleEl) {
    try {
      const roles = JSON.parse(roleEl.getAttribute('data-roles') || '[]');
      if (Array.isArray(roles) && roles.length > 1 && !prefersReducedMotion) {
        let idx = 0;
        setInterval(() => {
          roleEl.classList.add('is-switching');
          setTimeout(() => {
            idx = (idx + 1) % roles.length;
            roleEl.textContent = roles[idx];
            roleEl.classList.remove('is-switching');
          }, 220);
        }, 2900);
      }
    } catch (err) {}
  }

  // 7. Interactive Skill Tree Category Filter
  const skillBtns = document.querySelectorAll('[data-skill-filter]');
  const skillCards = document.querySelectorAll('#skill-tree-grid .skill-branch-card');
  if (skillBtns.length && skillCards.length) {
    skillBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const sel = btn.getAttribute('data-skill-filter') || 'all';
        skillBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        skillCards.forEach((card) => {
          const cat = card.getAttribute('data-skill-cat') || '';
          card.classList.toggle('is-hidden', sel !== 'all' && cat !== sel);
        });
      });
    });
  }

  // 8. Interactive Mission Portfolio Category Filter
  const projBtns = document.querySelectorAll('[data-filter]');
  const projCards = document.querySelectorAll('#projects-grid .mission-card');
  if (projBtns.length && projCards.length) {
    projBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const sel = btn.getAttribute('data-filter') || 'all';
        projBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        projCards.forEach((card) => {
          const cat = card.getAttribute('data-category') || '';
          card.classList.toggle('is-hidden', sel !== 'all' && cat !== sel);
        });
        if (window.ScrollTrigger) window.ScrollTrigger.refresh();
      });
    });
  }

  // 9. Interactive Career Timeline Filter
  const tlBtns = document.querySelectorAll('[data-timeline-filter]');
  const tlEntries = document.querySelectorAll('#career-timeline .timeline-entry');
  if (tlBtns.length && tlEntries.length) {
    tlBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const sel = btn.getAttribute('data-timeline-filter') || 'all';
        tlBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        tlEntries.forEach((entry) => {
          const kind = entry.getAttribute('data-timeline-kind') || '';
          entry.classList.toggle('is-hidden', sel !== 'all' && kind !== sel);
        });
        if (window.ScrollTrigger) window.ScrollTrigger.refresh();
      });
    });
  }

  // 10. Optional Ambient Sound (Disabled by default; plays uploaded audio OR Web Audio synth pad)
  const soundBtn = document.getElementById('sound-toggle');
  if (soundBtn) {
    const audioSrc = soundBtn.getAttribute('data-audio-src') || '';
    const volPct = Math.max(5, Math.min(100, parseInt(soundBtn.getAttribute('data-volume') || '35', 10))) / 100;
    const station = soundBtn.getAttribute('data-station') || 'VICE NIGHTS FM';
    let isPlaying = false;
    let htmlAudio = null;
    let audioCtx = null;
    let masterGain = null;
    let oscNodes = [];

    const startAudio = async () => {
      if (audioSrc) {
        if (!htmlAudio) {
          htmlAudio = new Audio(audioSrc);
          htmlAudio.loop = true;
          htmlAudio.volume = volPct;
        }
        await htmlAudio.play();
      } else {
        // Warm retro-futuristic ambient sunset chord via Web Audio API
        const Ctx = window.AudioContext || window.webkitAudioContext;
        if (!Ctx) return;
        audioCtx = new Ctx();
        masterGain = audioCtx.createGain();
        masterGain.gain.setValueAtTime(0.0001, audioCtx.currentTime);
        masterGain.gain.exponentialRampToValueAtTime(Math.max(0.02, volPct * 0.14), audioCtx.currentTime + 1.2);

        const filter = audioCtx.createBiquadFilter();
        filter.type = 'lowpass';
        filter.frequency.value = 540;

        masterGain.connect(filter);
        filter.connect(audioCtx.destination);

        // Am9 warm pad frequencies
        [110.0, 164.81, 220.0, 261.63, 329.63].forEach((freq, i) => {
          const osc = audioCtx.createOscillator();
          osc.type = i % 2 === 0 ? 'sawtooth' : 'triangle';
          osc.frequency.value = freq;
          osc.detune.value = (i - 2) * 4;
          osc.connect(masterGain);
          osc.start();
          oscNodes.push(osc);
        });
      }
      isPlaying = true;
      soundBtn.classList.add('is-playing');
      soundBtn.setAttribute('aria-pressed', 'true');
      soundBtn.setAttribute('title', `${station} (Playing)`);
    };

    const stopAudio = () => {
      if (htmlAudio) {
        htmlAudio.pause();
      }
      if (audioCtx) {
        oscNodes.forEach((o) => { try { o.stop(); } catch (e) {} });
        oscNodes = [];
        try { audioCtx.close(); } catch (e) {}
        audioCtx = null;
      }
      isPlaying = false;
      soundBtn.classList.remove('is-playing');
      soundBtn.setAttribute('aria-pressed', 'false');
      soundBtn.setAttribute('title', `${station} (Muted)`);
    };

    soundBtn.addEventListener('click', () => {
      if (isPlaying) {
        stopAudio();
      } else {
        startAudio().catch(() => stopAudio());
      }
    });
  }

  // 11. GSAP + ScrollTrigger Animations & Multi-Layer Parallax
  if (animationsEnabled && window.gsap) {
    const gsap = window.gsap;
    if (window.ScrollTrigger) {
      gsap.registerPlugin(window.ScrollTrigger);
    }

    gsap.from('.hero-reveal', {
      y: 26,
      opacity: 0,
      duration: 0.78,
      stagger: 0.09,
      ease: 'power3.out',
      clearProps: 'transform,opacity',
    });

    if (parallaxEnabled && window.ScrollTrigger) {
      document.querySelectorAll('.parallax-layer').forEach((layer) => {
        const speed = parseFloat(layer.getAttribute('data-parallax-speed') || '0.2');
        gsap.to(layer, {
          yPercent: speed * 42,
          ease: 'none',
          scrollTrigger: {
            trigger: '#hero',
            start: 'top top',
            end: 'bottom top',
            scrub: true,
          },
        });
      });
    }

    if (window.ScrollTrigger) {
      gsap.utils.toArray('.gs-reveal').forEach((el) => {
        gsap.from(el, {
          y: 28,
          opacity: 0,
          duration: 0.68,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: el,
            start: 'top 88%',
            once: true,
          },
        });
      });
    }
  }

  // 12. AJAX Contact Form
  const contactForm = document.getElementById('contact-form');
  const feedbackEl = document.getElementById('contact-feedback');
  const submitBtn = document.getElementById('contact-submit-btn');

  if (contactForm && feedbackEl && submitBtn) {
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      feedbackEl.hidden = true;
      feedbackEl.className = 'form-feedback';

      const formData = new FormData(contactForm);
      const originalHtml = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Transmitting...';

      try {
        const response = await fetch(contactForm.action, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
          },
          body: formData,
        });

        const data = await response.json();
        feedbackEl.hidden = false;

        if (response.ok && data.ok) {
          feedbackEl.classList.add('is-success');
          feedbackEl.textContent = data.message || 'Message transmitted successfully!';
          contactForm.reset();
          if (data.csrf_token) {
            const csrfInput = contactForm.querySelector('input[name="_csrf_token"]');
            if (csrfInput) csrfInput.value = data.csrf_token;
          }
        } else {
          feedbackEl.classList.add('is-error');
          feedbackEl.textContent = data.error || 'Please verify your fields and try again.';
        }
      } catch (err) {
        feedbackEl.hidden = false;
        feedbackEl.classList.add('is-error');
        feedbackEl.textContent = 'Network error while transmitting message.';
      } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHtml;
        if (window.lucide) window.lucide.createIcons();
      }
    });
  }
});
