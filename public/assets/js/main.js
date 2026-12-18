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

  // 1. 6-Star Merging FSB Opening Boot Sequence (Vice City & Arthur Frontier Modes)
  const preloader = document.getElementById('preloader');
  let waitForIntro = false;
  let heroRevealTween = null;
  const triggerHeroReveal = () => {
    if (heroRevealTween && heroRevealTween.paused()) {
      heroRevealTween.play();
    }
  };

  if (preloader) {
    let dismissed = false;
    let activeTimeline = null;
    let fallbackTimer = 0;

    const dismiss = () => {
      if (dismissed) return;
      dismissed = true;
      clearTimeout(fallbackTimer);
      preloader.classList.add('is-done');
      triggerHeroReveal();
    };

    const skipBtn = document.getElementById('skip-intro-btn');
    if (skipBtn) {
      skipBtn.addEventListener('click', dismiss);
    }

    window.addEventListener('keydown', (e) => {
      if (!dismissed && (e.key === 'Escape' || e.key === 'Enter' || e.key === ' ')) {
        dismiss();
      }
    });

    const playBootSequence = (isFrontier = false, forceReplay = false) => {
      const kickerEl = preloader.querySelector('.preloader-kicker');
      if (kickerEl) {
        kickerEl.textContent = isFrontier
          ? 'OUTLAW FRONTIER // CHAPTER I — 1899'
          : 'FALGUN SINGH BAIS // INTERACTIVE EDITION';
      }

      const isProjectDetail = window.location.pathname.includes('/project/');
      if (!forceReplay && (prefersReducedMotion || isProjectDetail)) {
        dismiss();
        return;
      }

      if (prefersReducedMotion) {
        dismiss();
        return;
      }

      if (activeTimeline) {
        activeTimeline.kill();
        activeTimeline = null;
      }
      clearTimeout(fallbackTimer);
      dismissed = false;
      preloader.classList.remove('is-done');

      if (window.gsap) {
        if (!forceReplay) waitForIntro = true;
        const stars = Array.from(document.querySelectorAll('.intro-star'));
        const flash = document.getElementById('intro-merge-flash');
        const ring = document.getElementById('intro-merge-ring');
        const emblem = document.getElementById('fsb-emblem-wrap');
        const barFill = document.getElementById('preloader-bar-fill');
        const statusText = document.getElementById('preloader-status');

        if (barFill) barFill.style.width = '0%';
        if (emblem) window.gsap.set(emblem, { opacity: 0, scale: 1.38 });

        const radius = isMobileViewport ? 115 : 155;
        stars.forEach((star, idx) => {
          const angle = ((idx / 6) * Math.PI * 2) - Math.PI / 2;
          window.gsap.set(star, {
            x: Math.cos(angle) * radius,
            y: Math.sin(angle) * radius,
            scale: 0.3,
            rotation: -45,
            opacity: 0,
          });
        });

        activeTimeline = window.gsap.timeline({
          onComplete: () => setTimeout(dismiss, 220),
        });

        activeTimeline.to(stars, {
          opacity: 1,
          scale: 1.15,
          rotation: isFrontier ? 120 : 0,
          duration: 0.36,
          stagger: 0.06,
          ease: 'back.out(2)',
        });

        activeTimeline.to(stars, {
          x: 0,
          y: 0,
          scale: 0.25,
          rotation: isFrontier ? 360 : 180,
          opacity: 0,
          duration: 0.52,
          ease: 'power3.in',
        }, '+=0.1');

        if (flash) {
          activeTimeline.fromTo(
            flash,
            { scale: 0.5, opacity: 1 },
            { scale: 12, opacity: 0, duration: 0.5, ease: 'power2.out' },
            '-=0.14'
          );
        }
        if (ring) {
          activeTimeline.fromTo(
            ring,
            { scale: 0.6, opacity: 0.95 },
            { scale: 6.5, opacity: 0, duration: 0.6, ease: 'power2.out' },
            '<'
          );
        }

        if (emblem) {
          activeTimeline.fromTo(
            emblem,
            { scale: 1.38, opacity: 0 },
            { scale: 1, opacity: 1, duration: 0.45, ease: 'back.out(1.8)' },
            '-=0.45'
          );
        }

        const progressObj = { val: 0 };
        activeTimeline.to(progressObj, {
          val: 100,
          duration: 0.95,
          ease: 'power2.inOut',
          onUpdate: () => {
            const pct = Math.round(progressObj.val);
            if (barFill) barFill.style.width = `${pct}%`;
            if (statusText) {
              statusText.textContent = pct < 100
                ? (isFrontier ? `CAMPFIRE LOADING ${pct}%` : `LOADING ${pct}%`)
                : (isFrontier ? 'OUTLAW READY // ENTERING FRONTIER' : 'READY // ENTERING HORIZON');
            }
          },
        }, '-=0.2');

        fallbackTimer = setTimeout(dismiss, 3600);
      } else {
        fallbackTimer = setTimeout(dismiss, 1400);
      }
    };

    window.__playFsbBootIntro = playBootSequence;
    const initialArthurBoot = document.documentElement.classList.contains('is-arthur-boot');
    playBootSequence(initialArthurBoot, false);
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
        window.dispatchEvent(new Event('resize'));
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
        window.dispatchEvent(new Event('resize'));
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
        window.dispatchEvent(new Event('resize'));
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
      window.__viceAudioState = { playing: true, ctx: audioCtx, vol: volPct };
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
      window.__viceAudioState = { playing: false, ctx: null, vol: volPct };
      soundBtn.classList.remove('is-playing');
      soundBtn.setAttribute('aria-pressed', 'false');
      soundBtn.setAttribute('title', `${station} (Muted)`);
    };

    window.__vicePlayDistantShot = () => {
      const state = window.__viceAudioState;
      if (!state || !state.playing) return;
      const Ctx = window.AudioContext || window.webkitAudioContext;
      const ctx = state.ctx || (Ctx ? new Ctx() : null);
      if (!ctx) return;
      if (!state.ctx) state.ctx = ctx;

      const now = ctx.currentTime;
      const bufferSize = Math.floor(ctx.sampleRate * 0.14);
      const buffer = ctx.createBuffer(1, bufferSize, ctx.sampleRate);
      const data = buffer.getChannelData(0);
      for (let i = 0; i < bufferSize; i++) {
        data[i] = (Math.random() * 2 - 1) * Math.exp(-i / (ctx.sampleRate * 0.032));
      }

      const noise = ctx.createBufferSource();
      noise.buffer = buffer;
      const filter = ctx.createBiquadFilter();
      filter.type = 'lowpass';
      filter.frequency.setValueAtTime(720, now);
      filter.frequency.exponentialRampToValueAtTime(140, now + 0.13);

      const gain = ctx.createGain();
      gain.gain.setValueAtTime(Math.max(0.02, state.vol * 0.18), now);
      gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.14);

      noise.connect(filter);
      filter.connect(gain);
      gain.connect(ctx.destination);
      noise.start(now);
    };

    soundBtn.addEventListener('click', () => {
      if (isPlaying) {
        stopAudio();
      } else {
        startAudio().catch(() => stopAudio());
      }
    });
  }

  // 11. Live Vice City Open-World Background Canvas (People, Cruisers, Chopper & Gunfire Flashes)
  const liveCanvas = document.getElementById('vice-live-canvas');
  if (liveCanvas) {
    const ctx = liveCanvas.getContext('2d');
    if (ctx) {
      let width = 0;
      let height = 0;
      let dpr = 1;
      let rafId = 0;
      let lastTime = performance.now();

      const resizeCanvas = () => {
        const rect = liveCanvas.parentElement ? liveCanvas.parentElement.getBoundingClientRect() : liveCanvas.getBoundingClientRect();
        width = Math.max(320, rect.width);
        height = Math.max(320, rect.height);
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        liveCanvas.width = Math.floor(width * dpr);
        liveCanvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      };

      resizeCanvas();
      window.addEventListener('resize', resizeCanvas);

      const rand = (min, max) => min + Math.random() * (max - min);
      const pedCount = isMobileViewport ? 12 : 24;
      const carCount = isMobileViewport ? 3 : 5;

      // Pedestrians walking on the boardwalk
      const people = Array.from({ length: pedCount }, (_, i) => {
        const dir = i % 2 === 0 ? 1 : -1;
        return {
          x: rand(0, width),
          laneOffset: rand(-10, 14),
          scale: rand(0.76, 1.05),
          baseSpeed: rand(16, 34),
          dir,
          phase: rand(0, Math.PI * 2),
          panicTimer: 0,
          duckTimer: 0,
          isAgent: i < (isMobileViewport ? 2 : 3),
          shootCooldown: rand(1.5, 4.2),
        };
      });

      // Boulevard vehicles (coupes & patrol cruisers)
      const vehicles = Array.from({ length: carCount }, (_, i) => {
        const dir = i % 2 === 0 ? 1 : -1;
        return {
          x: rand(0, width),
          dir,
          speed: rand(75, 135),
          isPatrol: i === 0 || i === 3,
          w: rand(52, 68),
          h: rand(15, 19),
          laneOffset: dir > 0 ? 8 : -2,
        };
      });

      // Distant patrol chopper
      const chopper = {
        x: width * 0.2,
        y: height * 0.22,
        dir: 1,
        speed: 38,
        scanAngle: 0.4,
      };

      const flashes = [];
      const tracers = [];
      const sparks = [];
      const ripples = Array.from({ length: 18 }, () => ({
        x: rand(0, width),
        yOffset: rand(4, 24),
        w: rand(22, 68),
        speed: rand(8, 22),
        color: Math.random() > 0.5 ? '#ff497d' : '#38e8ff',
      }));

      let burstQueue = [];
      let burstTimer = 1.6;

      const spawnGunshot = (originX, originY, dir) => {
        const flashRadius = rand(18, 28);
        flashes.push({
          x: originX,
          y: originY,
          r: flashRadius,
          life: 0.14,
          maxLife: 0.14,
          dir,
        });

        const targetX = originX + dir * rand(180, 420);
        const targetY = originY + rand(-18, 12);
        tracers.push({
          x: originX,
          y: originY,
          vx: (targetX - originX) * 5.2,
          vy: (targetY - originY) * 5.2,
          life: 0.18,
          maxLife: 0.18,
        });

        for (let s = 0; s < 8; s++) {
          sparks.push({
            x: originX,
            y: originY,
            vx: dir * rand(60, 210) + rand(-30, 30),
            vy: rand(-95, 35),
            life: rand(0.18, 0.36),
            maxLife: 0.36,
            color: s % 2 === 0 ? '#fff1e6' : '#ff985c',
          });
        }

        // Nearby pedestrians react naturally (duck or sprint away)
        people.forEach((p) => {
          if (p.isAgent) return;
          const dist = Math.abs(p.x - originX);
          if (dist < 170) {
            if (Math.random() < 0.35) {
              p.duckTimer = rand(0.9, 1.7);
            } else {
              p.panicTimer = rand(1.4, 2.5);
              p.dir = p.x >= originX ? 1 : -1;
            }
          }
        });

        if (window.__vicePlayDistantShot) {
          window.__vicePlayDistantShot();
        }
      };

      const drawPerson = (p, groundY, isArthur) => {
        const y = groundY + p.laneOffset;
        const s = p.scale;
        const duck = p.duckTimer > 0 ? 0.62 : 1;
        const stride = Math.sin(p.phase) * 5.5 * s;
        const armSwing = Math.cos(p.phase) * 4.5 * s;

        ctx.save();
        ctx.translate(p.x, y);
        ctx.fillStyle = isArthur ? '#130905' : '#07060c';
        ctx.strokeStyle = isArthur ? '#130905' : '#07060c';
        ctx.lineCap = 'round';

        // Subtle rim highlight from skyline or lantern light
        ctx.shadowColor = isArthur
          ? (p.isAgent ? 'rgba(245, 158, 11, 0.48)' : 'rgba(217, 160, 91, 0.24)')
          : (p.isAgent ? 'rgba(255, 73, 125, 0.45)' : 'rgba(56, 232, 255, 0.2)');
        ctx.shadowBlur = p.isAgent ? 6 : 3;

        const hipY = -12 * s * duck;
        const shoulderY = -23 * s * duck;
        const headY = -28 * s * duck;

        // Legs
        ctx.lineWidth = 2.6 * s;
        ctx.beginPath();
        ctx.moveTo(0, hipY);
        ctx.lineTo(-stride, 0);
        ctx.moveTo(0, hipY);
        ctx.lineTo(stride, 0);
        ctx.stroke();

        // Torso
        ctx.lineWidth = 3.4 * s;
        ctx.beginPath();
        ctx.moveTo(0, hipY);
        ctx.lineTo(0, shoulderY);
        ctx.stroke();

        // Arms (agents aim forward when firing)
        ctx.lineWidth = 2.1 * s;
        ctx.beginPath();
        ctx.moveTo(0, shoulderY + 2 * s);
        if (p.isAgent) {
          ctx.lineTo(p.dir * 12 * s, shoulderY + 1 * s);
        } else {
          ctx.lineTo(armSwing, hipY + 2 * s);
          ctx.moveTo(0, shoulderY + 2 * s);
          ctx.lineTo(-armSwing, hipY + 2 * s);
        }
        ctx.stroke();

        // Head (+ Cowboy Stetson hat brim in Arthur mode)
        ctx.beginPath();
        ctx.arc(0, headY, 3.1 * s, 0, Math.PI * 2);
        ctx.fill();
        if (isArthur) {
          ctx.fillRect(-5.8 * s, headY - 2.6 * s, 11.6 * s, 1.5 * s);
          ctx.fillRect(-3.1 * s, headY - 5.2 * s, 6.2 * s, 2.8 * s);
        }
        ctx.restore();
      };

      const drawFrontierRider = (v, roadY, t) => {
        const y = roadY + v.laneOffset;
        const gallop = t * (v.speed * 0.13);
        const bob = Math.sin(gallop) * 1.8;

        ctx.save();
        ctx.translate(v.x, y + bob);
        ctx.scale(v.dir, 1);

        // Trailing sandy dust cloud kicked up behind hooves
        const dust = ctx.createRadialGradient(-26, -3, 2, -26, -3, 24);
        dust.addColorStop(0, 'rgba(217, 160, 91, 0.24)');
        dust.addColorStop(1, 'rgba(156, 110, 60, 0)');
        ctx.fillStyle = dust;
        ctx.beginPath();
        ctx.ellipse(-26, -2, 24, 7, 0, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#140905';
        ctx.strokeStyle = '#140905';
        ctx.lineCap = 'round';
        ctx.shadowColor = 'rgba(217, 160, 91, 0.3)';
        ctx.shadowBlur = 4;

        // Animated 4-beat galloping horse legs
        const f1 = Math.sin(gallop) * 7.5;
        const f2 = Math.sin(gallop + 0.9) * 7.5;
        const b1 = Math.sin(gallop + 3.0) * 7.5;
        const b2 = Math.sin(gallop + 3.9) * 7.5;
        ctx.lineWidth = 2.4;
        ctx.beginPath();
        ctx.moveTo(-12, -13); ctx.lineTo(-15 - b1, 0);
        ctx.moveTo(-9, -13); ctx.lineTo(-10 - b2, 0);
        ctx.moveTo(11, -13); ctx.lineTo(14 + f1, 0);
        ctx.moveTo(13, -13); ctx.lineTo(17 + f2, 0);
        ctx.stroke();

        // Flowing horse tail
        ctx.lineWidth = 2.6;
        ctx.beginPath();
        ctx.moveTo(-15, -20);
        ctx.quadraticCurveTo(-24, -17 + Math.sin(gallop * 0.8) * 2.5, -27, -11);
        ctx.stroke();

        // Horse barrel, arched neck, head & ears
        ctx.beginPath();
        ctx.ellipse(0, -18, 16, 6.2, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.beginPath();
        ctx.moveTo(10, -21);
        ctx.lineTo(20, -33);
        ctx.lineTo(29, -29);
        ctx.lineTo(27, -25);
        ctx.lineTo(19, -26);
        ctx.lineTo(13, -15);
        ctx.closePath();
        ctx.fill();
        ctx.beginPath();
        ctx.moveTo(19, -32); ctx.lineTo(20.5, -36); ctx.lineTo(22.5, -32);
        ctx.fill();

        // Cowboy Rider & Stetson Hat in the saddle
        ctx.lineWidth = 4;
        ctx.beginPath();
        ctx.moveTo(-1, -22); ctx.lineTo(1, -34);
        ctx.stroke();
        ctx.beginPath();
        ctx.arc(1, -37.5, 3, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillRect(-5, -40, 12, 1.6);
        ctx.fillRect(-2.4, -42.6, 5.6, 2.8);

        // Warm swinging oil lantern on patrol/posse riders
        if (v.isPatrol) {
          ctx.fillStyle = '#fbbf24';
          ctx.shadowColor = '#f59e0b';
          ctx.shadowBlur = 12;
          ctx.beginPath();
          ctx.arc(9, -25, 2.2, 0, Math.PI * 2);
          ctx.fill();
        }

        ctx.restore();
      };

      const drawFrontierBirds = (t) => {
        ctx.save();
        ctx.strokeStyle = '#140905';
        ctx.lineWidth = 1.8;
        ctx.lineCap = 'round';
        for (let i = 0; i < 3; i++) {
          const bx = ((chopper.x + i * 28) % (width + 120)) - 60;
          const by = chopper.y - 12 + i * 11 + Math.sin(t * 2.2 + i) * 5;
          const flap = Math.sin(t * 7 + i * 1.4) * 3.5;
          ctx.beginPath();
          ctx.moveTo(bx - 8, by + flap);
          ctx.quadraticCurveTo(bx - 4, by - 4, bx, by);
          ctx.quadraticCurveTo(bx + 4, by - 4, bx + 8, by + flap);
          ctx.stroke();
        }
        ctx.restore();
      };

      const drawVehicle = (v, roadY, t) => {
        const y = roadY + v.laneOffset;
        ctx.save();
        ctx.translate(v.x, y);
        ctx.scale(v.dir, 1);

        // Sleek low-slung Vice coupe silhouette
        ctx.fillStyle = '#07060b';
        ctx.beginPath();
        ctx.moveTo(-v.w * 0.5, 0);
        ctx.lineTo(-v.w * 0.48, -v.h * 0.55);
        ctx.lineTo(-v.w * 0.24, -v.h * 0.62);
        ctx.lineTo(-v.w * 0.08, -v.h);
        ctx.lineTo(v.w * 0.2, -v.h);
        ctx.lineTo(v.w * 0.36, -v.h * 0.58);
        ctx.lineTo(v.w * 0.5, -v.h * 0.48);
        ctx.lineTo(v.w * 0.5, 0);
        ctx.closePath();
        ctx.fill();

        // Headlight cone
        const beam = ctx.createLinearGradient(v.w * 0.5, -4, v.w * 0.5 + 85, -4);
        beam.addColorStop(0, 'rgba(56, 232, 255, 0.34)');
        beam.addColorStop(1, 'rgba(56, 232, 255, 0)');
        ctx.fillStyle = beam;
        ctx.beginPath();
        ctx.moveTo(v.w * 0.48, -v.h * 0.42);
        ctx.lineTo(v.w * 0.5 + 85, -v.h * 0.85);
        ctx.lineTo(v.w * 0.5 + 85, 2);
        ctx.closePath();
        ctx.fill();

        // Taillight glow
        ctx.fillStyle = '#ff497d';
        ctx.shadowColor = '#ff497d';
        ctx.shadowBlur = 10;
        ctx.fillRect(-v.w * 0.5, -v.h * 0.48, 4, 3);

        // Headlight dot
        ctx.fillStyle = '#fff1e6';
        ctx.shadowColor = '#38e8ff';
        ctx.fillRect(v.w * 0.47, -v.h * 0.46, 4, 3);

        // Police cruiser pulsing rooftop lightbar
        if (v.isPatrol) {
          const pulse = Math.floor(t * 7) % 2 === 0;
          const barColor = pulse ? '#ff497d' : '#38e8ff';
          ctx.fillStyle = barColor;
          ctx.shadowColor = barColor;
          ctx.shadowBlur = 16;
          ctx.fillRect(-3, -v.h - 3, 9, 3);
        }

        ctx.restore();
      };

      const drawChopper = (t) => {
        ctx.save();
        ctx.translate(chopper.x, chopper.y);

        // Searchlight cone sweeping the skyline & boardwalk
        const beamLen = height * 0.72;
        const sway = Math.sin(t * 0.7) * 0.28;
        ctx.save();
        ctx.rotate(sway);
        const cone = ctx.createLinearGradient(0, 6, 0, beamLen);
        cone.addColorStop(0, 'rgba(56, 232, 255, 0.2)');
        cone.addColorStop(0.6, 'rgba(56, 232, 255, 0.06)');
        cone.addColorStop(1, 'rgba(56, 232, 255, 0)');
        ctx.fillStyle = cone;
        ctx.beginPath();
        ctx.moveTo(4 * chopper.dir, 6);
        ctx.lineTo(-95, beamLen);
        ctx.lineTo(95, beamLen);
        ctx.closePath();
        ctx.fill();
        ctx.restore();

        // Chopper fuselage silhouette
        ctx.scale(chopper.dir, 1);
        ctx.fillStyle = '#090712';
        ctx.beginPath();
        ctx.ellipse(0, 0, 18, 6.5, 0, 0, Math.PI * 2);
        ctx.fill();
        ctx.fillRect(-32, -2, 20, 2.5);
        ctx.fillRect(-34, -7, 3, 8);

        // Main rotor blur
        const rotorW = 26 + Math.sin(t * 38) * 14;
        ctx.strokeStyle = 'rgba(255, 241, 230, 0.35)';
        ctx.lineWidth = 1.6;
        ctx.beginPath();
        ctx.moveTo(-rotorW, -9);
        ctx.lineTo(rotorW, -9);
        ctx.stroke();

        // Blinking strobe beacon
        if (Math.sin(t * 5) > 0.35) {
          ctx.fillStyle = '#ff497d';
          ctx.shadowColor = '#ff497d';
          ctx.shadowBlur = 10;
          ctx.beginPath();
          ctx.arc(-32, -7, 2, 0, Math.PI * 2);
          ctx.fill();
        }
        ctx.restore();
      };

      const renderScene = (now) => {
        const dt = Math.min(0.05, (now - lastTime) / 1000);
        lastTime = now;
        const t = now / 1000;
        const isArthur = document.body.classList.contains('is-arthur-mode');

        ctx.clearRect(0, 0, width, height);

        const horizonY = height * 0.85;
        const roadY = height * 0.9;
        const boardwalkY = height * 0.915;

        // Water shimmer ripples (Vice) or blowing desert dust motes (Arthur)
        ripples.forEach((rp) => {
          rp.x += rp.speed * dt;
          if (rp.x > width + 80) rp.x = -80;
          ctx.fillStyle = isArthur ? '#d9a05b' : rp.color;
          ctx.globalAlpha = isArthur ? 0.16 : 0.14;
          ctx.fillRect(rp.x, (isArthur ? roadY - 22 : horizonY) + rp.yOffset, rp.w, 1.5);
        });
        ctx.globalAlpha = 1;

        // Dark coastal promenade (Vice) or warm packed sandy frontier road (Arthur)
        ctx.fillStyle = isArthur ? 'rgba(62, 34, 15, 0.72)' : 'rgba(8, 8, 12, 0.72)';
        ctx.fillRect(0, roadY - 12, width, height - (roadY - 12));
        if (isArthur) {
          ctx.fillStyle = 'rgba(217, 160, 91, 0.22)';
          ctx.fillRect(0, roadY - 12, width, 2);
        }

        // Helicopter patrol (Vice) or desert hawks (Arthur)
        chopper.x += chopper.dir * chopper.speed * dt;
        if (chopper.x > width + 90) {
          chopper.dir = -1;
        } else if (chopper.x < -90) {
          chopper.dir = 1;
        }
        chopper.y = height * 0.21 + Math.sin(t * 0.9) * 8;
        if (isArthur) {
          drawFrontierBirds(t);
        } else {
          drawChopper(t);
        }

        // Vehicles cruising along the boulevard (Vice) or Cowboys & Horses riding on road (Arthur)
        vehicles.forEach((v) => {
          const speedMult = isArthur ? 0.62 : 1;
          v.x += v.dir * v.speed * speedMult * dt;
          if (v.dir > 0 && v.x > width + 110) v.x = -110;
          if (v.dir < 0 && v.x < -110) v.x = width + 110;
          if (isArthur) {
            drawFrontierRider(v, roadY, t);
          } else {
            drawVehicle(v, roadY, t);
          }
        });

        // Trigger stylized distant action bursts
        if (animationsEnabled) {
          burstTimer -= dt;
          if (burstTimer <= 0) {
            burstTimer = rand(2.6, 4.8);
            const agents = people.filter((p) => p.isAgent);
            const shooter = agents[Math.floor(Math.random() * agents.length)];
            if (shooter && shooter.x > 60 && shooter.x < width - 60) {
              const shots = Math.floor(rand(2, 5));
              for (let k = 0; k < shots; k++) {
                burstQueue.push({
                  delay: k * rand(0.11, 0.18),
                  shooter,
                });
              }
            }
          }

          for (let i = burstQueue.length - 1; i >= 0; i--) {
            burstQueue[i].delay -= dt;
            if (burstQueue[i].delay <= 0) {
              const sh = burstQueue[i].shooter;
              const muzzleX = sh.x + sh.dir * 13 * sh.scale;
              const muzzleY = boardwalkY + sh.laneOffset - 21 * sh.scale;
              spawnGunshot(muzzleX, muzzleY, sh.dir);
              burstQueue.splice(i, 1);
            }
          }
        }

        // Update & draw pedestrians
        people.forEach((p) => {
          if (p.duckTimer > 0) p.duckTimer = Math.max(0, p.duckTimer - dt);
          if (p.panicTimer > 0) p.panicTimer = Math.max(0, p.panicTimer - dt);

          const speedMult = p.duckTimer > 0 ? 0.15 : (p.panicTimer > 0 ? 2.4 : 1);
          p.x += p.dir * p.baseSpeed * speedMult * dt;
          p.phase += dt * (p.panicTimer > 0 ? 11 : 5.2);

          if (p.x > width + 30) p.x = -30;
          if (p.x < -30) p.x = width + 30;

          drawPerson(p, boardwalkY, isArthur);
        });

        // Draw tracer streaks
        for (let i = tracers.length - 1; i >= 0; i--) {
          const tr = tracers[i];
          const nx = tr.x + tr.vx * dt;
          const ny = tr.y + tr.vy * dt;
          const alpha = tr.life / tr.maxLife;

          ctx.save();
          ctx.strokeStyle = isArthur ? `rgba(245, 180, 90, ${alpha})` : `rgba(255, 198, 120, ${alpha})`;
          ctx.shadowColor = isArthur ? '#d97706' : '#ff497d';
          ctx.shadowBlur = 10;
          ctx.lineWidth = 2;
          ctx.beginPath();
          ctx.moveTo(tr.x, tr.y);
          ctx.lineTo(nx, ny);
          ctx.stroke();
          ctx.restore();

          tr.x = nx;
          tr.y = ny;
          tr.life -= dt;
          if (tr.life <= 0) tracers.splice(i, 1);
        }

        // Draw muzzle flashes
        for (let i = flashes.length - 1; i >= 0; i--) {
          const fl = flashes[i];
          const alpha = fl.life / fl.maxLife;
          ctx.save();
          ctx.translate(fl.x, fl.y);

          const grad = ctx.createRadialGradient(0, 0, 1, 0, 0, fl.r * 1.4);
          grad.addColorStop(0, `rgba(255, 241, 230, ${alpha})`);
          grad.addColorStop(0.35, `rgba(255, 152, 92, ${alpha * 0.9})`);
          grad.addColorStop(0.7, `rgba(255, 73, 125, ${alpha * 0.55})`);
          grad.addColorStop(1, 'rgba(255, 73, 125, 0)');

          ctx.fillStyle = grad;
          ctx.beginPath();
          ctx.arc(0, 0, fl.r * 1.4, 0, Math.PI * 2);
          ctx.fill();

          // Sharp muzzle spikes
          ctx.strokeStyle = `rgba(255, 241, 230, ${alpha})`;
          ctx.lineWidth = 2;
          ctx.beginPath();
          ctx.moveTo(0, 0);
          ctx.lineTo(fl.dir * fl.r * 1.25, 0);
          ctx.moveTo(0, -fl.r * 0.45);
          ctx.lineTo(0, fl.r * 0.45);
          ctx.stroke();

          ctx.restore();

          fl.life -= dt;
          if (fl.life <= 0) flashes.splice(i, 1);
        }

        // Draw spark particles
        for (let i = sparks.length - 1; i >= 0; i--) {
          const sp = sparks[i];
          sp.x += sp.vx * dt;
          sp.y += sp.vy * dt;
          sp.vy += 260 * dt;
          sp.life -= dt;

          const alpha = Math.max(0, sp.life / sp.maxLife);
          ctx.fillStyle = sp.color;
          ctx.globalAlpha = alpha;
          ctx.fillRect(sp.x, sp.y, 2.4, 2.4);
          ctx.globalAlpha = 1;

          if (sp.life <= 0) sparks.splice(i, 1);
        }

        if (animationsEnabled && !document.hidden) {
          rafId = requestAnimationFrame(renderScene);
        }
      };

      window.__viceTriggerSkylineFireworks = () => {
        const palette = ['#ff497d', '#38e8ff', '#ff985c', '#a78bfa', '#fff1e6'];
        for (let b = 0; b < 4; b++) {
          setTimeout(() => {
            const cx = rand(width * 0.16, width * 0.84);
            const cy = rand(height * 0.18, height * 0.45);
            const col = palette[b % palette.length];
            for (let p = 0; p < 28; p++) {
              const ang = (p / 28) * Math.PI * 2;
              const spd = rand(80, 220);
              sparks.push({
                x: cx,
                y: cy,
                vx: Math.cos(ang) * spd,
                vy: Math.sin(ang) * spd,
                life: rand(0.55, 1.05),
                maxLife: 1.05,
                color: p % 3 === 0 ? '#fff1e6' : col,
              });
            }
          }, b * 240);
        }
      };

      if (animationsEnabled) {
        rafId = requestAnimationFrame(renderScene);
        document.addEventListener('visibilitychange', () => {
          if (document.hidden && rafId) {
            cancelAnimationFrame(rafId);
            rafId = 0;
          } else if (!document.hidden && !rafId) {
            lastTime = performance.now();
            rafId = requestAnimationFrame(renderScene);
          }
        });
      } else {
        // Render one calm static frame when reduced-motion is preferred
        renderScene(performance.now());
      }
    }
  }

  // 12. GSAP + ScrollTrigger Scroll Animations, Scrubbed Parallax & Timeline Choreography
  if (animationsEnabled && window.gsap) {
    const gsap = window.gsap;
    if (window.ScrollTrigger) {
      gsap.registerPlugin(window.ScrollTrigger);
    }

    // Hero entrance stagger (waits for opening FSB intro or plays immediately on skip)
    heroRevealTween = gsap.from('.hero-reveal', {
      y: 28,
      opacity: 0,
      duration: 0.82,
      stagger: 0.09,
      ease: 'power3.out',
      paused: waitForIntro && !preloader?.classList.contains('is-done'),
      clearProps: 'transform,opacity',
    });

    if (window.ScrollTrigger) {
      // Top scroll progress bar
      const scrollProgress = document.getElementById('scroll-progress');
      if (scrollProgress) {
        gsap.to(scrollProgress, {
          scaleX: 1,
          ease: 'none',
          scrollTrigger: {
            trigger: document.documentElement,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 0.15,
          },
        });
      }

      // Multi-layer Hero parallax & subtle foreground drift on scroll
      if (parallaxEnabled) {
        document.querySelectorAll('.parallax-layer').forEach((layer) => {
          const speed = parseFloat(layer.getAttribute('data-parallax-speed') || '0.2');
          gsap.to(layer, {
            yPercent: speed * 44,
            ease: 'none',
            scrollTrigger: {
              trigger: '#hero',
              start: 'top top',
              end: 'bottom top',
              scrub: true,
            },
          });
        });

        const heroForeground = document.querySelector('.hero-foreground');
        if (heroForeground) {
          gsap.to(heroForeground, {
            y: -28,
            ease: 'none',
            scrollTrigger: {
              trigger: '#hero',
              start: '20% top',
              end: 'bottom top',
              scrub: true,
            },
          });
        }
      }

      // Section headers staggered reveal
      gsap.utils.toArray('.section-header, .section-header-row').forEach((hdr) => {
        const kicker = hdr.querySelector('.section-kicker');
        const title = hdr.querySelector('.section-display-title');
        const sub = hdr.querySelector('.section-subtitle');
        const tl = gsap.timeline({
          scrollTrigger: {
            trigger: hdr,
            start: 'top 86%',
            once: true,
          },
        });
        if (kicker) {
          tl.from(kicker, { x: -20, opacity: 0, duration: 0.45, ease: 'power2.out', clearProps: 'transform,opacity' });
        }
        if (title) {
          tl.from(title, { y: 32, opacity: 0, duration: 0.62, ease: 'power3.out', clearProps: 'transform,opacity' }, '-=0.25');
        }
        if (sub) {
          tl.from(sub, { y: 18, opacity: 0, duration: 0.5, ease: 'power2.out', clearProps: 'transform,opacity' }, '-=0.35');
        }
      });

      // Character Profile portrait slide + dossier cards
      const portraitCard = document.querySelector('.dossier-portrait-card');
      if (portraitCard) {
        gsap.from(portraitCard, {
          x: isMobileViewport ? 0 : -28,
          y: isMobileViewport ? 24 : 0,
          opacity: 0,
          duration: 0.72,
          ease: 'power3.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: portraitCard,
            start: 'top 86%',
            once: true,
          },
        });
      }

      // Skill Tree cards + animated proficiency bars on scroll
      gsap.utils.toArray('.skill-branch-card').forEach((card, idx) => {
        gsap.from(card, {
          y: 30,
          opacity: 0,
          duration: 0.62,
          delay: (idx % 2) * 0.08,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: card,
            start: 'top 88%',
            once: true,
          },
        });

        const bars = card.querySelectorAll('.skill-bar-fill');
        if (bars.length) {
          gsap.from(bars, {
            scaleX: 0,
            duration: 0.85,
            stagger: 0.07,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
              trigger: card,
              start: 'top 84%',
              once: true,
            },
          });
        }
      });

      // Mission Portfolio cards staggered entrance
      const missionCards = gsap.utils.toArray('#projects-grid .mission-card');
      if (missionCards.length) {
        missionCards.forEach((card, idx) => {
          gsap.from(card, {
            y: 38,
            scale: 0.97,
            opacity: 0,
            duration: 0.68,
            delay: (idx % 2) * 0.08,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
              trigger: card,
              start: 'top 89%',
              once: true,
            },
          });
        });
      }

      // Career Timeline vertical spine draw & milestone entries
      const timelineWrap = document.getElementById('career-timeline');
      const timelineSpine = document.querySelector('.timeline-spine');
      if (timelineWrap && timelineSpine) {
        gsap.fromTo(
          timelineSpine,
          { scaleY: 0 },
          {
            scaleY: 1,
            ease: 'none',
            scrollTrigger: {
              trigger: timelineWrap,
              start: 'top 82%',
              end: 'bottom 75%',
              scrub: 0.5,
            },
          }
        );
      }

      gsap.utils.toArray('.timeline-entry').forEach((entry) => {
        const node = entry.querySelector('.timeline-node');
        const card = entry.querySelector('.timeline-card');
        const tl = gsap.timeline({
          scrollTrigger: {
            trigger: entry,
            start: 'top 86%',
            once: true,
          },
        });
        if (node) {
          tl.from(node, { scale: 0, opacity: 0, duration: 0.35, ease: 'back.out(2)', clearProps: 'transform,opacity' });
        }
        if (card) {
          tl.from(card, { x: 26, opacity: 0, duration: 0.58, ease: 'power2.out', clearProps: 'transform,opacity' }, '-=0.2');
        }
      });

      // Contact night skyline gentle scroll parallax
      const contactCity = document.querySelector('.contact-city-svg, .contact-bg-img');
      if (contactCity && parallaxEnabled) {
        gsap.fromTo(
          contactCity,
          { yPercent: -6 },
          {
            yPercent: 6,
            ease: 'none',
            scrollTrigger: {
              trigger: '#contact',
              start: 'top bottom',
              end: 'bottom top',
              scrub: true,
            },
          }
        );
      }

      // Generic fallback reveals for remaining .gs-reveal panels
      gsap.utils.toArray('.gs-reveal').forEach((el) => {
        if (
          el.classList.contains('section-header') ||
          el.classList.contains('section-header-row') ||
          el.classList.contains('dossier-portrait-card') ||
          el.classList.contains('skill-branch-card') ||
          el.classList.contains('timeline-entry')
        ) {
          return;
        }
        gsap.from(el, {
          y: 26,
          opacity: 0,
          duration: 0.65,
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

  // 13. Tactile Mouse-Tracked Spotlight Glow on Desktop Panels
  if (!isMobileViewport && !prefersReducedMotion) {
    document.querySelectorAll('.vice-panel').forEach((panel) => {
      panel.addEventListener('pointermove', (e) => {
        const rect = panel.getBoundingClientRect();
        panel.style.setProperty('--mx', `${e.clientX - rect.left}px`);
        panel.style.setProperty('--my', `${e.clientY - rect.top}px`);
      });
    });
  }

  // 14. Realistic Asphalt Road Through Segment Gaps & 3D Drifting Sports Car
  const trackStage = document.getElementById('portfolio-track-stage');
  const trackSvg = document.getElementById('segment-track-svg');
  const roadCurb = document.getElementById('track-road-curb');
  const roadEdges = document.getElementById('track-road-edges');
  const roadBase = document.getElementById('track-road-base');
  const roadDashes = document.getElementById('track-road-dashes');
  const roadGlow = document.getElementById('track-road-glow');
  const skidsGroup = document.getElementById('track-skids');
  const waypointsGroup = document.getElementById('track-waypoints');
  const driftCar = document.getElementById('drift-car-3d');
  const driftCarInner = driftCar ? driftCar.querySelector('.drift-car-inner') : null;
  const wheelFL = document.getElementById('car-wheel-fl');
  const wheelFR = document.getElementById('car-wheel-fr');
  const brakeGlow = document.getElementById('car-brake-glow');
  const copCar = document.getElementById('chase-cop-car-3d');
  const copCarInner = copCar ? copCar.querySelector('.chase-cop-inner') : null;
  const copWheelFL = document.getElementById('cop-wheel-fl');
  const copWheelFR = document.getElementById('cop-wheel-fr');
  const horseLegs = [
    { el: document.getElementById('horse-leg-fl'), x: 74, y: 18.5, phase: 0 },
    { el: document.getElementById('horse-leg-fr'), x: 74, y: 41.5, phase: 1.55 },
    { el: document.getElementById('horse-leg-bl'), x: 34, y: 19, phase: 3.1 },
    { el: document.getElementById('horse-leg-br'), x: 34, y: 41, phase: 4.65 },
  ];
  const horseTail = document.getElementById('horse-tail');
  const posseLegs = [
    { el: document.getElementById('posse-leg-fl'), x: 74, y: 18.5, phase: 0.8 },
    { el: document.getElementById('posse-leg-fr'), x: 74, y: 41.5, phase: 2.35 },
    { el: document.getElementById('posse-leg-bl'), x: 34, y: 19, phase: 3.9 },
    { el: document.getElementById('posse-leg-br'), x: 34, y: 41, phase: 5.45 },
  ];

  const animateGallopLegs = (legs, cycle, amp) => {
    legs.forEach((leg) => {
      if (!leg.el) return;
      const dx = Math.sin(cycle + leg.phase) * amp;
      leg.el.setAttribute('transform', `translate(${(leg.x + dx).toFixed(1)} ${leg.y})`);
    });
  };

  if (trackStage && trackSvg && roadBase && roadDashes && roadGlow && driftCar && driftCarInner) {
    let stageSections = [];
    let totalPathLen = 0;
    let waypointYs = [];
    let currentS = 0;
    let targetS = 0;
    let smoothHeading = 90;
    let copS = 0;
    let copSmoothHeading = 90;
    let lastCopSkidS = -100;
    let lastSkidS = -100;
    let activeSectorIdx = 0;
    let trackRaf = 0;

    const unwrapAngle = (prevDeg, nextDeg) => {
      let delta = ((nextDeg - prevDeg + 540) % 360) - 180;
      return prevDeg + delta;
    };

    const buildTrackGeometry = () => {
      if (window.innerWidth <= 760) {
        totalPathLen = 0;
        driftCar.classList.remove('is-visible');
        return;
      }

      stageSections = Array.from(trackStage.querySelectorAll(':scope > section[id]'));
      if (stageSections.length < 2) return;

      const stageW = trackStage.clientWidth;
      const stageH = trackStage.scrollHeight;
      trackSvg.setAttribute('viewBox', `0 0 ${stageW} ${stageH}`);
      trackSvg.style.height = `${stageH}px`;

      const xLeft = Math.max(28, Math.min(84, (stageW - 1200) * 0.34));
      const xRight = stageW - xLeft;
      const r = 54;

      const firstSec = stageSections[0];
      const startY = Math.max(96, firstSec.offsetTop + firstSec.offsetHeight - 240);
      let side = 'left';
      let d = `M ${xLeft} ${startY}`;
      const wpCoords = [];

      for (let i = 1; i < stageSections.length; i++) {
        const sec = stageSections[i];
        const gapY = sec.offsetTop + 20;
        const fromX = side === 'left' ? xLeft : xRight;
        const toX = side === 'left' ? xRight : xLeft;
        const dirSign = toX > fromX ? 1 : -1;

        d += ` L ${fromX} ${gapY - r}`;
        d += ` Q ${fromX} ${gapY} ${fromX + dirSign * r} ${gapY}`;
        d += ` L ${toX - dirSign * r} ${gapY}`;
        d += ` Q ${toX} ${gapY} ${toX} ${gapY + r}`;

        wpCoords.push({ x: (fromX + toX) * 0.5, y: gapY });
        side = side === 'left' ? 'right' : 'left';
      }

      const lastSec = stageSections[stageSections.length - 1];
      const endY = Math.max(startY + 120, lastSec.offsetTop + lastSec.offsetHeight - 110);
      const finalX = side === 'left' ? xLeft : xRight;
      d += ` L ${finalX} ${endY}`;
      wpCoords.push({ x: finalX, y: endY });

      if (roadCurb) roadCurb.setAttribute('d', d);
      if (roadEdges) roadEdges.setAttribute('d', d);
      roadBase.setAttribute('d', d);
      roadDashes.setAttribute('d', d);
      roadGlow.setAttribute('d', d);
      if (skidsGroup) skidsGroup.innerHTML = '';
      lastSkidS = -100;

      totalPathLen = roadGlow.getTotalLength();
      roadGlow.style.strokeDasharray = `${totalPathLen}`;
      roadGlow.style.strokeDashoffset = `${totalPathLen}`;

      if (waypointsGroup) {
        waypointsGroup.innerHTML = '';
        waypointYs = wpCoords.map((pt) => {
          const c = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
          c.setAttribute('cx', String(pt.x));
          c.setAttribute('cy', String(pt.y));
          c.setAttribute('r', '5');
          c.setAttribute('class', 'track-waypoint-dot');
          waypointsGroup.appendChild(c);
          return { el: c, y: pt.y };
        });
      }

      driftCar.classList.add('is-visible');
      animateDriftCar(performance.now());
    };

    const findLengthForY = (desiredY) => {
      if (totalPathLen <= 0) return 0;
      const startPt = roadGlow.getPointAtLength(0);
      const endPt = roadGlow.getPointAtLength(totalPathLen);
      if (desiredY <= startPt.y) return 0;
      if (desiredY >= endPt.y) return totalPathLen;

      let lo = 0;
      let hi = totalPathLen;
      for (let iter = 0; iter < 15; iter++) {
        const mid = (lo + hi) * 0.5;
        const pt = roadGlow.getPointAtLength(mid);
        if (pt.y < desiredY) {
          lo = mid;
        } else {
          hi = mid;
        }
      }
      return (lo + hi) * 0.5;
    };

    const dropTireSkid = (pt, angleRad, halfTrack) => {
      if (!skidsGroup) return;
      const nx = -Math.sin(angleRad) * halfTrack;
      const ny = Math.cos(angleRad) * halfTrack;
      const len = 8;
      const tx = Math.cos(angleRad) * len;
      const ty = Math.sin(angleRad) * len;

      [-1, 1].forEach((sideSign) => {
        const line = document.createElementNS('http://www.w3.org/2000/svg', 'line');
        line.setAttribute('x1', (pt.x + nx * sideSign - tx).toFixed(1));
        line.setAttribute('y1', (pt.y + ny * sideSign - ty).toFixed(1));
        line.setAttribute('x2', (pt.x + nx * sideSign).toFixed(1));
        line.setAttribute('y2', (pt.y + ny * sideSign).toFixed(1));
        line.setAttribute('class', 'track-skid-mark');
        skidsGroup.appendChild(line);
      });

      while (skidsGroup.childNodes.length > 70) {
        skidsGroup.removeChild(skidsGroup.firstChild);
      }
    };

    const animateDriftCar = (nowTs) => {
      const nowSec = (nowTs || performance.now()) / 1000;
      if (totalPathLen > 0 && window.innerWidth > 760) {
        const stageRect = trackStage.getBoundingClientRect();
        const viewportProbeY = Math.max(0, window.innerHeight * 0.48 - stageRect.top);
        const minCarS = Math.min(145, totalPathLen * 0.08);
        targetS = Math.max(minCarS, findLengthForY(viewportProbeY));

        const diff = targetS - currentS;
        currentS += prefersReducedMotion ? diff : diff * 0.14;
        if (Math.abs(diff) < 0.25) currentS = targetS;

        const pt = roadGlow.getPointAtLength(currentS);
        const ahead = roadGlow.getPointAtLength(Math.min(totalPathLen, currentS + 10));
        const behind = roadGlow.getPointAtLength(Math.max(0, currentS - 10));
        const farAhead = roadGlow.getPointAtLength(Math.min(totalPathLen, currentS + 32));
        const farBehind = roadGlow.getPointAtLength(Math.max(0, currentS - 32));

        const dx = ahead.x - behind.x;
        const dy = ahead.y - behind.y;
        const rawHeading = (Math.atan2(dy, dx) * 180) / Math.PI;
        smoothHeading = unwrapAngle(smoothHeading, rawHeading);

        // Curvature & speed determine realistic drift oversteer, body roll & counter-steering
        const h1 = Math.atan2(pt.y - farBehind.y, pt.x - farBehind.x);
        const h2 = Math.atan2(farAhead.y - pt.y, farAhead.x - pt.x);
        let curveDelta = h2 - h1;
        while (curveDelta > Math.PI) curveDelta -= Math.PI * 2;
        while (curveDelta < -Math.PI) curveDelta += Math.PI * 2;

        const isArthur = document.body.classList.contains('is-arthur-mode');
        const speedFactor = Math.max(-1, Math.min(1, diff / 40));
        const absSpeed = Math.min(1, Math.abs(diff) / 28);
        const driftSlip = isArthur
          ? Math.max(-14, Math.min(14, curveDelta * 18))
          : Math.max(-28, Math.min(28, curveDelta * 36 * (0.45 + absSpeed * 0.85)));
        const steerAngle = Math.max(-26, Math.min(26, -driftSlip * 0.9));

        const rollX = Math.max(-16, Math.min(16, curveDelta * 18));
        const gallopBob = isArthur && absSpeed > 0.04 && !prefersReducedMotion
          ? Math.sin(nowSec * 16) * (4.5 * absSpeed)
          : 0;
        const pitchY = isArthur ? (-speedFactor * 6 + gallopBob) : (-speedFactor * 10);

        const carW = driftCar.offsetWidth || 112;
        const carH = driftCar.offsetHeight || 56;
        const posX = pt.x - carW * 0.5;
        const posY = pt.y - carH * 0.5;

        driftCar.style.transform = `translate3d(${posX.toFixed(1)}px, ${posY.toFixed(1)}px, 0)`;
        driftCarInner.style.transform = `rotateX(${rollX.toFixed(1)}deg) rotateY(${pitchY.toFixed(1)}deg) rotateZ(${(smoothHeading + driftSlip).toFixed(1)}deg)`;

        if (isArthur) {
          const strideAmp = prefersReducedMotion ? 0 : (0.6 + absSpeed * 7.2);
          animateGallopLegs(horseLegs, nowSec * (4 + absSpeed * 12), strideAmp);
          if (horseTail && !prefersReducedMotion) {
            const tailSway = Math.sin(nowSec * (3.5 + absSpeed * 9)) * (2 + absSpeed * 5.5);
            horseTail.setAttribute('transform', `rotate(${tailSway.toFixed(1)} 27 30)`);
          }
        } else {
          if (wheelFL) wheelFL.setAttribute('transform', `translate(76 12.5) rotate(${steerAngle.toFixed(1)})`);
          if (wheelFR) wheelFR.setAttribute('transform', `translate(76 47.5) rotate(${steerAngle.toFixed(1)})`);
          if (brakeGlow) {
            const isCornering = Math.abs(driftSlip) > 6 || Math.abs(diff) > 10;
            brakeGlow.setAttribute('opacity', isCornering ? '0.9' : '0.32');
          }
        }

        const trackThreshold = isArthur ? 4 : 9;
        if (!prefersReducedMotion && (Math.abs(driftSlip) > trackThreshold || (isArthur && absSpeed > 0.35)) && Math.abs(currentS - lastSkidS) > 12) {
          lastSkidS = currentS;
          dropTireSkid(pt, ((smoothHeading + driftSlip) * Math.PI) / 180, isArthur ? 7 : 11);
        }

        roadGlow.style.strokeDashoffset = `${Math.max(0, totalPathLen - currentS)}`;

        // Police Interceptor pursuit physics when Six-Star Overdrive is active
        if (copCar && copCarInner) {
          const isChasing = document.body.classList.contains('is-overdrive-mode');
          copCar.classList.toggle('is-chasing', isChasing);

          if (isChasing) {
            const desiredCopS = Math.max(16, currentS - 96);
            const copDiff = desiredCopS - copS;
            copS += prefersReducedMotion ? copDiff : copDiff * 0.095;

            const clampedCopS = Math.max(0, Math.min(totalPathLen, copS));
            const copPt = roadGlow.getPointAtLength(clampedCopS);
            const copAhead = roadGlow.getPointAtLength(Math.min(totalPathLen, clampedCopS + 10));
            const copBehind = roadGlow.getPointAtLength(Math.max(0, clampedCopS - 10));
            const copFarAhead = roadGlow.getPointAtLength(Math.min(totalPathLen, clampedCopS + 32));
            const copFarBehind = roadGlow.getPointAtLength(Math.max(0, clampedCopS - 32));

            const copDx = copAhead.x - copBehind.x;
            const copDy = copAhead.y - copBehind.y;
            const copRawHeading = (Math.atan2(copDy, copDx) * 180) / Math.PI;
            copSmoothHeading = unwrapAngle(copSmoothHeading, copRawHeading);

            // Subtle pursuit weaving along the asphalt behind the main car
            const rad = (copSmoothHeading * Math.PI) / 180;
            const weave = prefersReducedMotion ? 0 : Math.sin(nowSec * 3.1) * 4.5;
            const cPosX = copPt.x + (-Math.sin(rad) * weave);
            const cPosY = copPt.y + (Math.cos(rad) * weave);

            const ch1 = Math.atan2(copPt.y - copFarBehind.y, copPt.x - copFarBehind.x);
            const ch2 = Math.atan2(copFarAhead.y - copPt.y, copFarAhead.x - copPt.x);
            let copCurve = ch2 - ch1;
            while (copCurve > Math.PI) copCurve -= Math.PI * 2;
            while (copCurve < -Math.PI) copCurve += Math.PI * 2;

            const copSlip = Math.max(-28, Math.min(28, copCurve * 38 + weave * 1.1));
            const copSteer = Math.max(-26, Math.min(26, -copSlip * 0.9));
            const copRoll = Math.max(-16, Math.min(16, copCurve * 20));
            const copPitch = -Math.max(-1, Math.min(1, copDiff / 45)) * 10;

            const cw = copCar.offsetWidth || 108;
            const ch = copCar.offsetHeight || 54;
            copCar.style.transform = `translate3d(${(cPosX - cw * 0.5).toFixed(1)}px, ${(cPosY - ch * 0.5).toFixed(1)}px, 0)`;
            copCarInner.style.transform = `rotateX(${copRoll.toFixed(1)}deg) rotateY(${copPitch.toFixed(1)}deg) rotateZ(${(copSmoothHeading + copSlip).toFixed(1)}deg)`;

            if (isArthur) {
              const posseAmp = prefersReducedMotion ? 0 : (1.2 + Math.min(1, Math.abs(copDiff) / 28) * 6.5);
              animateGallopLegs(posseLegs, nowSec * 14, posseAmp);
            } else {
              if (copWheelFL) copWheelFL.setAttribute('transform', `translate(76 12.5) rotate(${copSteer.toFixed(1)})`);
              if (copWheelFR) copWheelFR.setAttribute('transform', `translate(76 47.5) rotate(${copSteer.toFixed(1)})`);
            }

            if (!prefersReducedMotion && copS >= 0 && Math.abs(copSlip) > 10 && Math.abs(copS - lastCopSkidS) > 14) {
              lastCopSkidS = copS;
              dropTireSkid(copPt, ((copSmoothHeading + copSlip) * Math.PI) / 180, isArthur ? 7 : 10);
            }
          } else {
            copS = Math.max(0, currentS - 240);
          }
        }

        waypointYs.forEach((wp) => {
          wp.el.classList.toggle('is-reached', pt.y >= wp.y - 4);
        });

        let idx = 0;
        for (let i = 0; i < stageSections.length; i++) {
          if (viewportProbeY >= stageSections[i].offsetTop - 80) idx = i;
        }
        activeSectorIdx = idx;
      }

      if (!prefersReducedMotion && !document.hidden) {
        trackRaf = requestAnimationFrame(animateDriftCar);
      }
    };

    driftCar.addEventListener('click', () => {
      if (!stageSections.length) return;
      const nextIdx = (activeSectorIdx + 1) % stageSections.length;
      stageSections[nextIdx].scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });

    window.__viceSyncPursuit = (active) => {
      if (copCar) {
        copCar.classList.toggle('is-chasing', Boolean(active));
      }
      if (active) {
        copS = Math.max(0, currentS - 210);
      }
      animateDriftCar(performance.now());
    };

    buildTrackGeometry();
    window.addEventListener('resize', buildTrackGeometry);
    window.addEventListener('load', buildTrackGeometry);

    if (prefersReducedMotion) {
      window.addEventListener('scroll', animateDriftCar, { passive: true });
      animateDriftCar();
    } else {
      trackRaf = requestAnimationFrame(animateDriftCar);
      document.addEventListener('visibilitychange', () => {
        if (document.hidden && trackRaf) {
          cancelAnimationFrame(trackRaf);
          trackRaf = 0;
        } else if (!document.hidden && !trackRaf) {
          trackRaf = requestAnimationFrame(animateDriftCar);
        }
      });
    }
  }

  // 15. AJAX Contact Form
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

  // 16. Auto-Scroll Reading Cruise Control
  const autoGroup = document.getElementById('autoscroll-group');
  const autoToggle = document.getElementById('autoscroll-toggle');
  const autoSpeedBtn = document.getElementById('autoscroll-speed');

  if (autoGroup && autoToggle) {
    const speeds = [
      { label: '1x', pxPerSec: 64 },
      { label: '1.5x', pxPerSec: 105 },
      { label: '2x', pxPerSec: 165 },
    ];
    let speedIdx = 0;
    let isCruising = false;
    let cruiseRaf = 0;
    let lastCruiseTs = 0;
    let virtualY = window.scrollY;

    const stopCruise = () => {
      if (!isCruising) return;
      isCruising = false;
      if (cruiseRaf) {
        cancelAnimationFrame(cruiseRaf);
        cruiseRaf = 0;
      }
      document.documentElement.style.scrollBehavior = '';
      autoGroup.classList.remove('is-active');
      autoToggle.setAttribute('aria-pressed', 'false');
      autoToggle.setAttribute('title', 'Auto-Scroll Cruise (Off)');
    };

    const stepCruise = (now) => {
      if (!isCruising) return;
      const dt = Math.min(0.05, (now - lastCruiseTs) / 1000);
      lastCruiseTs = now;

      const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
      virtualY += speeds[speedIdx].pxPerSec * dt;

      if (virtualY >= maxScroll) {
        window.scrollTo(0, maxScroll);
        stopCruise();
        return;
      }

      window.scrollTo(0, virtualY);
      cruiseRaf = requestAnimationFrame(stepCruise);
    };

    const startCruise = () => {
      const maxScroll = Math.max(0, document.documentElement.scrollHeight - window.innerHeight);
      if (window.scrollY >= maxScroll - 4) {
        window.scrollTo(0, 0);
        virtualY = 0;
      } else {
        virtualY = window.scrollY;
      }

      isCruising = true;
      lastCruiseTs = performance.now();
      document.documentElement.style.scrollBehavior = 'auto';
      autoGroup.classList.add('is-active');
      autoToggle.setAttribute('aria-pressed', 'true');
      autoToggle.setAttribute('title', `Auto-Scroll Cruise (${speeds[speedIdx].label})`);
      cruiseRaf = requestAnimationFrame(stepCruise);
    };

    autoToggle.addEventListener('click', () => {
      if (isCruising) {
        stopCruise();
      } else {
        startCruise();
      }
    });

    if (autoSpeedBtn) {
      autoSpeedBtn.addEventListener('click', () => {
        speedIdx = (speedIdx + 1) % speeds.length;
        autoSpeedBtn.textContent = speeds[speedIdx].label;
        if (isCruising) {
          autoToggle.setAttribute('title', `Auto-Scroll Cruise (${speeds[speedIdx].label})`);
        }
      });
    }

    // Automatically yield control when visitor manually scrolls, jumps, or types
    ['wheel', 'touchstart'].forEach((evt) => {
      window.addEventListener(evt, () => {
        if (isCruising) stopCruise();
      }, { passive: true });
    });

    window.addEventListener('keydown', (e) => {
      if (!isCruising) return;
      if (['ArrowDown', 'ArrowUp', 'PageDown', 'PageUp', 'Home', 'End'].includes(e.key)) {
        stopCruise();
      }
    });

    document.querySelectorAll('.nav-link, .mobile-nav-link, #drift-car-3d').forEach((el) => {
      el.addEventListener('click', () => {
        if (isCruising) stopCruise();
      });
    });

    if (contactForm) {
      contactForm.addEventListener('focusin', () => {
        if (isCruising) stopCruise();
      });
    }

    document.addEventListener('visibilitychange', () => {
      if (document.hidden && isCruising) {
        stopCruise();
      }
    });
  }

  // 17. Easter Eggs Suite:
  //     - "vice" / 5x FB//27 logo -> Six-Star Overdrive & Cop Car Chase
  //     - "hesoyam" -> +100% Focus / +$250K Dev Bounty
  //     - "vhs" / 3x hero title click -> 1986 VHS Camcorder Mode
  //     - "respect" or ArrowUp ArrowUp ArrowDown ArrowDown -> Mission Passed!
  //     - Clicking empty background with the G17 cursor -> Muzzle flash + shell casing!
  (() => {
    let keyBuffer = '';
    let arrowSeq = [];
    let brandClicks = 0;
    let brandResetTimer = 0;
    let titleClicks = 0;
    let titleResetTimer = 0;
    let overdriveActive = false;
    let vhsActive = false;
    let hudEl = null;
    let vhsOverlayEl = null;
    let vhsHudEl = null;
    let bgShots = 0;
    let cashBalance = 0;
    let cashHudEl = null;

    const triggerInstantMoney = (increment = 500000, codeName = 'RAUL') => {
      const startBal = cashBalance;
      cashBalance += increment;

      if (!cashHudEl) {
        cashHudEl = document.createElement('div');
        cashHudEl.id = 'vice-money-hud';
        cashHudEl.className = 'vice-money-hud';
        cashHudEl.setAttribute('role', 'status');
        cashHudEl.innerHTML = `
          <div class="vice-money-top">
            <span class="vice-money-tag">VICE BANK // INSTANT CASH</span>
            <button type="button" class="vice-money-close" aria-label="Close cash counter">&times;</button>
          </div>
          <span class="vice-money-amount" id="vice-money-amount">$0</span>
          <span class="vice-money-delta" id="vice-money-delta">+$${increment.toLocaleString('en-US')}</span>
        `;
        document.body.appendChild(cashHudEl);
        cashHudEl.querySelector('.vice-money-close')?.addEventListener('click', () => {
          cashHudEl?.remove();
          cashHudEl = null;
        });
      }

      const amountEl = cashHudEl.querySelector('#vice-money-amount');
      const deltaEl = cashHudEl.querySelector('#vice-money-delta');
      if (deltaEl) {
        deltaEl.textContent = `+$${increment.toLocaleString('en-US')} (${codeName})`;
      }

      if (window.gsap && amountEl && !prefersReducedMotion) {
        const counter = { val: startBal };
        window.gsap.to(counter, {
          val: cashBalance,
          duration: 0.75,
          ease: 'power2.out',
          onUpdate: () => {
            amountEl.textContent = '$' + Math.round(counter.val).toLocaleString('en-US');
          },
        });
      } else if (amountEl) {
        amountEl.textContent = '$' + cashBalance.toLocaleString('en-US');
      }

      showCheatToast(`CHEAT ACTIVATED // ${codeName}`, `INSTANT MONEY +$${increment.toLocaleString('en-US')}`);

      if (!prefersReducedMotion) {
        const billCount = isMobileViewport ? 10 : 20;
        for (let i = 0; i < billCount; i++) {
          const bill = document.createElement('span');
          bill.className = 'cash-bill-drop';
          bill.textContent = '$';
          bill.style.left = `${4 + Math.random() * 92}vw`;
          bill.style.animationDelay = `${Math.random() * 0.45}s`;
          bill.style.animationDuration = `${1.4 + Math.random() * 0.9}s`;
          document.body.appendChild(bill);
          setTimeout(() => { bill.remove(); }, 2500);
        }
      }
    };

    const showCheatToast = (title, body) => {
      const existing = document.getElementById('vice-cheat-toast');
      if (existing) existing.remove();
      const toast = document.createElement('div');
      toast.id = 'vice-cheat-toast';
      toast.className = 'cheat-toast';
      toast.setAttribute('role', 'status');
      toast.innerHTML = `<strong>${title}</strong><span>${body}</span>`;
      document.body.appendChild(toast);
      setTimeout(() => { toast.remove(); }, 3000);
    };

    const disableOverdrive = () => {
      overdriveActive = false;
      document.body.classList.remove('is-overdrive-mode');
      if (hudEl) {
        hudEl.remove();
        hudEl = null;
      }
      if (window.__viceSyncPursuit) {
        window.__viceSyncPursuit(false);
      }
    };

    const enableOverdrive = () => {
      if (overdriveActive) {
        disableOverdrive();
        return;
      }
      overdriveActive = true;
      document.body.classList.add('is-overdrive-mode');

      hudEl = document.createElement('div');
      hudEl.id = 'vice-overdrive-hud';
      hudEl.className = 'overdrive-hud';
      hudEl.setAttribute('role', 'status');
      hudEl.innerHTML = `
        <div class="overdrive-hud-top">
          <span class="overdrive-label">CHEAT ACTIVATED // 6-STAR OVERDRIVE</span>
          <button type="button" class="overdrive-clear-btn" aria-label="Clear wanted level">CLEAR</button>
        </div>
        <div class="overdrive-stars" aria-label="6 wanted stars">
          <span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span><span>&#9733;</span>
        </div>
      `;
      document.body.appendChild(hudEl);
      hudEl.querySelector('.overdrive-clear-btn')?.addEventListener('click', disableOverdrive);

      if (window.__viceSyncPursuit) {
        window.__viceSyncPursuit(true);
      }
      if (window.__viceTriggerSkylineFireworks) {
        window.__viceTriggerSkylineFireworks();
      }
    };

    const toggleVhsMode = () => {
      vhsActive = !vhsActive;
      document.body.classList.toggle('is-vhs-mode', vhsActive);

      if (vhsActive) {
        vhsOverlayEl = document.createElement('div');
        vhsOverlayEl.className = 'vhs-overlay';
        vhsOverlayEl.setAttribute('aria-hidden', 'true');
        document.body.appendChild(vhsOverlayEl);

        vhsHudEl = document.createElement('div');
        vhsHudEl.className = 'vhs-hud';
        vhsHudEl.innerHTML = `
          <span class="vhs-rec-dot" aria-hidden="true"></span>
          <span>PLAY &#9658; // DEC 18 1986</span>
          <button type="button" class="vhs-eject-btn">EJECT</button>
        `;
        document.body.appendChild(vhsHudEl);
        vhsHudEl.querySelector('.vhs-eject-btn')?.addEventListener('click', toggleVhsMode);
      } else {
        if (vhsOverlayEl) { vhsOverlayEl.remove(); vhsOverlayEl = null; }
        if (vhsHudEl) { vhsHudEl.remove(); vhsHudEl = null; }
      }
    };

    const triggerMissionPassed = () => {
      const old = document.getElementById('mission-passed-banner');
      if (old) old.remove();
      const banner = document.createElement('div');
      banner.id = 'mission-passed-banner';
      banner.className = 'mission-passed-banner';
      banner.setAttribute('role', 'status');
      banner.innerHTML = `
        <div class="mission-passed-inner">
          <span class="mission-passed-title">MISSION PASSED!</span>
          <span class="mission-passed-sub">RESPECT + // FULL-STACK READY FOR HIRE</span>
        </div>
      `;
      document.body.appendChild(banner);
      if (window.__viceTriggerSkylineFireworks) {
        window.__viceTriggerSkylineFireworks();
      }
      setTimeout(() => { banner.remove(); }, 3200);
    };

    let arthurActive = false;
    let arthurHudEl = null;

    const disableArthurMode = () => {
      arthurActive = false;
      document.documentElement.classList.remove('is-arthur-boot');
      document.body.classList.remove('is-arthur-mode');
      try { localStorage.removeItem('fsb_arthur_mode'); } catch (e) {}
      if (arthurHudEl) {
        arthurHudEl.remove();
        arthurHudEl = null;
      }
      const kickerEl = document.querySelector('#preloader .preloader-kicker');
      if (kickerEl) kickerEl.textContent = 'FALGUN SINGH BAIS // INTERACTIVE EDITION';
      const mountBtn = document.getElementById('drift-car-3d');
      if (mountBtn) {
        mountBtn.setAttribute('aria-label', 'Drive to next portfolio section');
        mountBtn.setAttribute('title', 'Click to drive to next section');
      }
      showCheatToast('FRONTIER EXITED', 'WELCOME BACK TO VICE HORIZON');
    };

    const enableArthurMode = (replayOpening = true) => {
      if (arthurActive && replayOpening) {
        disableArthurMode();
        return;
      }
      arthurActive = true;
      document.documentElement.classList.add('is-arthur-boot');
      document.body.classList.add('is-arthur-mode');
      try { localStorage.setItem('fsb_arthur_mode', '1'); } catch (e) {}

      const mountBtn = document.getElementById('drift-car-3d');
      if (mountBtn) {
        mountBtn.setAttribute('aria-label', 'Ride horse to next portfolio section');
        mountBtn.setAttribute('title', 'Click to ride to next section');
      }

      if (!arthurHudEl) {
        arthurHudEl = document.createElement('div');
        arthurHudEl.id = 'arthur-honor-hud';
        arthurHudEl.className = 'arthur-honor-hud';
        arthurHudEl.setAttribute('role', 'status');
        arthurHudEl.innerHTML = `
          <div class="arthur-honor-meta">
            <strong>RED FRONTIER // 1899</strong>
            <span>HIGH HONOR · OUTLAW EDITION</span>
          </div>
          <button type="button" class="arthur-exit-btn">EXIT</button>
        `;
        document.body.appendChild(arthurHudEl);
        arthurHudEl.querySelector('.arthur-exit-btn')?.addEventListener('click', disableArthurMode);
      }

      if (replayOpening && window.__playFsbBootIntro) {
        window.__playFsbBootIntro(true, true);
      }
    };

    if (document.documentElement.classList.contains('is-arthur-boot')) {
      enableArthurMode(false);
    }

    // Keyboard Cheat Listener
    window.addEventListener('keydown', (e) => {
      const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
      if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

      if (e.key && e.key.startsWith('Arrow')) {
        arrowSeq.push(e.key);
        if (arrowSeq.length > 4) arrowSeq.shift();
        if (arrowSeq.join(',') === 'ArrowUp,ArrowUp,ArrowDown,ArrowDown') {
          arrowSeq = [];
          triggerMissionPassed();
        }
        return;
      }

      if (e.key && e.key.length === 1) {
        keyBuffer = (keyBuffer + e.key.toLowerCase()).slice(-12);
        if (keyBuffer.endsWith('vice')) {
          keyBuffer = '';
          enableOverdrive();
        } else if (keyBuffer.endsWith('arthur')) {
          keyBuffer = '';
          enableArthurMode(true);
        } else if (keyBuffer.endsWith('raul')) {
          keyBuffer = '';
          triggerInstantMoney(500000, 'RAUL');
        } else if (keyBuffer.endsWith('hesoyam')) {
          keyBuffer = '';
          triggerInstantMoney(250000, 'HESOYAM');
          if (window.__viceTriggerSkylineFireworks) window.__viceTriggerSkylineFireworks();
        } else if (keyBuffer.endsWith('vhs') || keyBuffer.endsWith('retro')) {
          keyBuffer = '';
          toggleVhsMode();
        } else if (keyBuffer.endsWith('respect') || keyBuffer.endsWith('mission')) {
          keyBuffer = '';
          triggerMissionPassed();
        }
      }
    });

    // 5x Brand Click -> Overdrive
    const navBrand = document.querySelector('.floating-nav .brand');
    if (navBrand) {
      navBrand.addEventListener('click', (e) => {
        brandClicks += 1;
        clearTimeout(brandResetTimer);
        brandResetTimer = setTimeout(() => { brandClicks = 0; }, 1400);
        if (brandClicks >= 5) {
          e.preventDefault();
          brandClicks = 0;
          enableOverdrive();
        }
      });
    }

    // 3x Hero Mega Title Click -> 1986 VHS Mode
    const heroTitle = document.querySelector('.hero-mega-title');
    if (heroTitle) {
      heroTitle.addEventListener('click', () => {
        titleClicks += 1;
        clearTimeout(titleResetTimer);
        titleResetTimer = setTimeout(() => { titleClicks = 0; }, 1100);
        if (titleClicks >= 3) {
          titleClicks = 0;
          toggleVhsMode();
        }
      });
    }

    // Interactive Glock 17 Click Muzzle Spark + Ejected Shell on Empty Space
    if (!isMobileViewport && !prefersReducedMotion) {
      document.addEventListener('click', (e) => {
        const interactive = e.target.closest('a, button, input, textarea, select, label, [role="tab"], .vice-panel, .floating-nav, .mobile-drawer, .overdrive-hud, .vhs-hud');
        if (interactive) return;

        const flash = document.createElement('span');
        flash.className = 'g17-click-flash';
        flash.style.left = `${e.clientX}px`;
        flash.style.top = `${e.clientY}px`;

        const ring = document.createElement('span');
        ring.className = 'g17-click-ring';
        ring.style.left = `${e.clientX}px`;
        ring.style.top = `${e.clientY}px`;

        const shell = document.createElement('span');
        shell.className = 'g17-shell-casing';
        shell.style.left = `${e.clientX + 6}px`;
        shell.style.top = `${e.clientY + 4}px`;

        document.body.appendChild(flash);
        document.body.appendChild(ring);
        document.body.appendChild(shell);

        if (window.__vicePlayDistantShot) {
          window.__vicePlayDistantShot();
        }

        bgShots += 1;
        if (bgShots === 7) {
          bgShots = 0;
          showCheatToast('G17 // MAG EMPTY', 'TACTICAL RELOAD COMPLETE · 17+1 ROUNDS');
        }

        setTimeout(() => {
          flash.remove();
          ring.remove();
          shell.remove();
        }, 550);
      });
    }

    // Developer Console Secret Hint
    if (typeof console !== 'undefined' && console.log) {
      console.log(
        '%c FSB // VICE PORTFOLIO ENGINE %c Try typing: vice | arthur | raul | hesoyam | vhs | respect — or ↑↑↓↓ — or fire on empty space!',
        'background: linear-gradient(90deg, #ff497d, #ff985c); color: #08080c; font-weight: bold; padding: 4px 8px; border-radius: 4px;',
        'color: #38e8ff; font-family: monospace; padding: 4px;'
      );
    }
  })();
});
