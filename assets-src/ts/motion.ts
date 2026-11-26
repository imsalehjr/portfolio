import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger, SplitText);

function initSmoothScroll(): () => void {
  const lenis = new Lenis({ lerp: 0.11, wheelMultiplier: 0.95 });
  lenis.on('scroll', ScrollTrigger.update);
  const raf = (time: number): void => lenis.raf(time * 1000);
  gsap.ticker.add(raf);
  gsap.ticker.lagSmoothing(0);

  const onClick = (event: MouseEvent): void => {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const link = (event.target as Element | null)?.closest<HTMLAnchorElement>('a[href^="#"]');
    if (!link) return;
    const hash = link.getAttribute('href') ?? '';
    if (hash.length < 2) return;
    const target = document.getElementById(decodeURIComponent(hash.slice(1)));
    if (!target) return;
    event.preventDefault();
    lenis.scrollTo(target, {
      duration: 1.1,
      onComplete: () => {
        if (!target.hasAttribute('tabindex')) {
          target.setAttribute('tabindex', '-1');
          target.addEventListener('blur', () => target.removeAttribute('tabindex'), { once: true });
        }
        target.focus({ preventScroll: true });
      },
    });
    history.pushState(null, '', hash);
  };
  document.addEventListener('click', onClick);

  return () => {
    document.removeEventListener('click', onClick);
    gsap.ticker.remove(raf);
    lenis.destroy();
  };
}

function initHeadings(): void {
  document.querySelectorAll<HTMLElement>('.section-head h2').forEach((heading) => {
    SplitText.create(heading, {
      type: 'words',
      mask: 'words',
      autoSplit: true,
      onSplit: (split) => gsap.from(split.words, {
        yPercent: 110,
        duration: 0.9,
        ease: 'expo.out',
        stagger: 0.06,
        scrollTrigger: { trigger: heading, start: 'top 88%', once: true },
      }),
    });
  });
}

function initProjects(): void {
  document.querySelectorAll<HTMLElement>('.project-media').forEach((media) => {
    gsap.fromTo(media,
      { '--browser-y': '2.5rem', '--phone-y': '5rem' },
      {
        '--browser-y': '-1rem',
        '--phone-y': '-3rem',
        ease: 'none',
        scrollTrigger: { trigger: media, start: 'top bottom', end: 'bottom top', scrub: true },
      });
  });
}

function initHeroStage(): void {
  const stage = document.querySelector<HTMLElement>('.hero-stage');
  if (!stage) return;
  gsap.to(stage, {
    '--stage-y': '-3rem',
    ease: 'none',
    scrollTrigger: { trigger: '.hero', start: 'top top', end: 'bottom top', scrub: true },
  });
}

function initSteps(): void {
  const steps = document.querySelector<HTMLElement>('.steps');
  if (!steps) return;
  steps.classList.add('is-tracked');
  steps.querySelectorAll<HTMLElement>('.step').forEach((step) => {
    ScrollTrigger.create({
      trigger: step,
      start: 'top 72%',
      onEnter: () => step.classList.add('is-reached'),
      onLeaveBack: () => step.classList.remove('is-reached'),
    });
  });
}

function initMagnets(): () => void {
  const cleanups: Array<() => void> = [];
  document.querySelectorAll<HTMLElement>('.btn-large').forEach((button) => {
    const toX = gsap.quickTo(button, '--magnet-x', { duration: 0.5, ease: 'power3.out' });
    const toY = gsap.quickTo(button, '--magnet-y', { duration: 0.5, ease: 'power3.out' });
    const move = (event: PointerEvent): void => {
      const rect = button.getBoundingClientRect();
      toX(((event.clientX - rect.left) / rect.width - 0.5) * 14);
      toY(((event.clientY - rect.top) / rect.height - 0.5) * 12);
    };
    const leave = (): void => {
      toX(0);
      toY(0);
    };
    button.addEventListener('pointermove', move);
    button.addEventListener('pointerleave', leave);
    cleanups.push(() => {
      button.removeEventListener('pointermove', move);
      button.removeEventListener('pointerleave', leave);
      button.style.removeProperty('--magnet-x');
      button.style.removeProperty('--magnet-y');
    });
  });
  return () => cleanups.forEach((fn) => fn());
}

function initSpotlight(): () => void {
  const list = document.querySelector<HTMLElement>('.reasons');
  if (!list) return () => undefined;
  const move = (event: PointerEvent): void => {
    const card = (event.target as Element | null)?.closest<HTMLElement>('.reason');
    if (!card) return;
    const rect = card.getBoundingClientRect();
    card.style.setProperty('--spot-x', `${event.clientX - rect.left}px`);
    card.style.setProperty('--spot-y', `${event.clientY - rect.top}px`);
  };
  list.addEventListener('pointermove', move);
  return () => list.removeEventListener('pointermove', move);
}

function initMotion(): void {
  const mm = gsap.matchMedia();

  mm.add('(prefers-reduced-motion: no-preference)', () => {
    document.documentElement.classList.add('has-motion');
    const stopScroll = initSmoothScroll();
    initHeadings();
    initProjects();
    initHeroStage();
    initSteps();
    return () => {
      stopScroll();
      document.documentElement.classList.remove('has-motion');
      document.querySelector('.steps')?.classList.remove('is-tracked');
      document.querySelectorAll('.step.is-reached').forEach((el) => el.classList.remove('is-reached'));
    };
  });

  mm.add('(prefers-reduced-motion: no-preference) and (hover: hover) and (pointer: fine)', () => {
    const stopMagnets = initMagnets();
    const stopSpotlight = initSpotlight();
    return () => {
      stopMagnets();
      stopSpotlight();
    };
  });
}

initMotion();
