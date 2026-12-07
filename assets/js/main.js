/* Calvary Publishers — site scripts (no dependencies) */
(function () {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    /* Sticky header shadow + back to top */
    const header = $('#header');
    const toTop = $('#toTop');
    const onScroll = () => {
        const y = window.scrollY;
        header && header.classList.toggle('is-scrolled', y > 20);
        toTop && toTop.classList.toggle('is-visible', y > 600);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    toTop && toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reducedMotion.matches ? 'auto' : 'smooth' }));

    /* Homepage section entrances */
    if (document.body.classList.contains('home') && !reducedMotion.matches && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-entering');
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.15 });
        $$('main .sec-head, main .why__photo, main .ocard, main .bcard').forEach(element => {
            if (element.getBoundingClientRect().top >= window.innerHeight) observer.observe(element);
        });
    }

    /* Mobile navigation */
    const nav = $('#nav');
    const toggle = $('#navToggle');
    const closeNav = () => { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-label', 'Open menu'); };
    if (nav && toggle) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        });
        $$('.nav__item--dropdown > .nav__link', nav).forEach(link => {
            link.addEventListener('click', e => {
                if (window.matchMedia('(max-width: 1024px)').matches) {
                    e.preventDefault();
                    link.parentElement.classList.toggle('is-open');
                }
            });
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('is-open')) { closeNav(); toggle.focus(); } });
    }

    /* Lead modal */
    const modal = $('#leadModal');
    let lastFocus = null;
    const openModal = (opts = {}) => {
        if (!modal) return;
        lastFocus = document.activeElement;
        modal.hidden = false;
        document.body.classList.add('modal-open');
        if (nav) closeNav();
        const select = $('select[name="service"]', modal);
        if (select && opts.service) select.value = opts.service;
        const pkgField = $('[data-package-field]', modal);
        const pkgNote = $('[data-modal-pkg]', modal);
        if (pkgField) pkgField.value = opts.pkg || '';
        if (pkgNote) {
            pkgNote.hidden = !opts.pkg;
            pkgNote.textContent = opts.pkg ? 'Selected package: ' + opts.pkg : '';
        }
        setTimeout(() => { const f = $('input[name="name"]', modal); f && f.focus(); }, 50);
    };
    const closeModal = () => {
        if (!modal) return;
        modal.hidden = true;
        document.body.classList.remove('modal-open');
        lastFocus && lastFocus.focus();
    };
    document.addEventListener('click', e => {
        const opener = e.target.closest('[data-open-modal]');
        if (opener) { e.preventDefault(); openModal({ service: opener.dataset.service, pkg: opener.dataset.package }); }
        if (e.target.closest('[data-close-modal]')) closeModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal && !modal.hidden) closeModal(); });

    // Gentle timed popup, once per session
    if (modal && !sessionStorage.getItem('cp_popup') && !/thank-you|contact-us|get-a-quote/.test(location.pathname)) {
        setTimeout(() => {
            if (modal.hidden && !document.querySelector('.lead-form input:focus')) {
                openModal();
                sessionStorage.setItem('cp_popup', '1');
            }
        }, 25000);
    }

    /* AJAX forms with validation */
    const recaptcha = $('#site-recaptcha');
    function recaptchaToken() {
        const api = window.grecaptcha;
        if (!api || !recaptcha.dataset.siteKey) {
            return Promise.reject(new Error('reCAPTCHA unavailable'));
        }
        return new Promise((resolve, reject) => {
            const timer = setTimeout(() => reject(new Error('reCAPTCHA timed out')), 10000);
            api.ready(() => {
                Promise.resolve()
                    .then(() => api.execute(recaptcha.dataset.siteKey, { action: recaptcha.dataset.action }))
                    .then(resolve, reject)
                    .finally(() => clearTimeout(timer));
            });
        });
    }

    const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    $$('.js-form').forEach(form => {
        form.addEventListener('submit', async e => {
            e.preventDefault();
            const msg = $('.form-msg', form);
            const btn = $('button[type="submit"]', form);
            if (btn.disabled) return;
            $$('.field', form).forEach(f => f.classList.remove('has-error'));
            msg.textContent = ''; msg.classList.remove('is-error');

            let error = '';
            $$('[required]', form).forEach(input => {
                const v = input.value.trim();
                const bad = !v || (input.type === 'email' && !emailRe.test(v));
                if (bad) {
                    input.closest('.field') && input.closest('.field').classList.add('has-error');
                    if (!error) error = input.type === 'email' ? 'Please enter a valid email address.' : 'Please fill in all required fields.';
                }
            });
            if (error) { msg.textContent = error; msg.classList.add('is-error'); return; }

            btn.disabled = true;
            btn.classList.add('is-loading');
            try {
                const body = new FormData(form);
                if (recaptcha) body.set('g-recaptcha-response', await recaptchaToken());

                const res = await fetch(form.action, {
                    method: 'POST',
                    body,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                const data = await res.json();
                if (data.ok && data.redirect) { window.location.href = data.redirect; return; }
                if (data.ok) { msg.textContent = data.message || 'Thank you!'; form.reset(); }
                else {
                    msg.textContent = data.message || 'Something went wrong. Please try again.';
                    msg.classList.add('is-error');
                    Object.keys(data.errors || {}).forEach(k => {
                        const el = form.elements[k];
                        el && el.closest('.field') && el.closest('.field').classList.add('has-error');
                    });
                }
            } catch (err) {
                if (!recaptcha) {
                    form.submit(); // graceful fallback to a normal POST
                } else {
                    msg.textContent = 'We could not complete your submission. Please try again.';
                    msg.classList.add('is-error');
                }
            } finally {
                btn.disabled = false;
                btn.classList.remove('is-loading');
            }
        });
    });

    /* Portfolio filters */
    $$('.filters').forEach(group => {
        const books = $$('.book', group.parentElement);
        group.addEventListener('click', e => {
            const btn = e.target.closest('[data-filter]');
            if (!btn) return;
            $$('[data-filter]', group).forEach(b => { b.classList.toggle('is-active', b === btn); b.setAttribute('aria-selected', String(b === btn)); });
            const f = btn.dataset.filter;
            books.forEach(b => b.classList.toggle('is-hidden', f !== 'all' && b.dataset.genre !== f));
        });
    });

    /* Testimonial slider */
    $$('[data-slider]').forEach(slider => {
        const track = $('.slider__track', slider);
        const slides = $$('.testimonial', track);
        const dotsWrap = $('[data-dots]', slider);
        let index = 0, timer;
        const perView = () => window.innerWidth <= 720 ? 1 : window.innerWidth <= 1024 ? 2 : 3;
        const maxIndex = () => Math.max(0, slides.length - perView());
        const renderDots = () => {
            dotsWrap.innerHTML = '';
            for (let i = 0; i <= maxIndex(); i++) {
                const d = document.createElement('button');
                d.type = 'button'; d.setAttribute('aria-label', 'Go to slide ' + (i + 1));
                d.addEventListener('click', () => go(i));
                dotsWrap.appendChild(d);
            }
        };
        const go = i => {
            index = i > maxIndex() ? 0 : i < 0 ? maxIndex() : i;
            const gap = parseFloat(getComputedStyle(track).gap) || 0;
            const w = slides[0].getBoundingClientRect().width + gap;
            track.style.transform = 'translateX(' + (-index * w) + 'px)';
            $$('button', dotsWrap).forEach((d, n) => d.classList.toggle('is-active', n === index));
        };
        const auto = () => { clearInterval(timer); timer = setInterval(() => go(index + 1), 6000); };
        $('[data-next]', slider).addEventListener('click', () => { go(index + 1); auto(); });
        $('[data-prev]', slider).addEventListener('click', () => { go(index - 1); auto(); });
        slider.addEventListener('mouseenter', () => clearInterval(timer));
        slider.addEventListener('mouseleave', auto);
        // touch swipe
        let startX = null;
        track.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
        track.addEventListener('touchend', e => {
            if (startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) { go(index + (dx < 0 ? 1 : -1)); auto(); }
            startX = null;
        });
        window.addEventListener('resize', () => { renderDots(); go(Math.min(index, maxIndex())); });
        renderDots(); go(0); auto();
    });

    /* Counters + reveal on scroll */
    const counters = $$('[data-count]');
    const animateCount = el => {
        const target = +el.dataset.count, start = performance.now(), dur = 1600;
        const step = now => {
            const p = Math.min(1, (now - start) / dur);
            el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString();
            if (p < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };
    const revealEls = $$('.section-head, .sec-head, .service-card, .process__step, .feature, .package, .book, .why__item, .intro__content, .accordion__item, .ocard, .bcard, .scard');
    if ('IntersectionObserver' in window) {
        revealEls.forEach(el => el.classList.add('reveal'));
        const io = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                if (el.dataset.count) animateCount(el); else el.classList.add('is-visible');
                io.unobserve(el);
            });
        }, { threshold: .12, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(el => io.observe(el));
        counters.forEach(el => { el.textContent = '0'; io.observe(el); });
    }


    /* Horizontal scrollers (author videos, bookstore) */
    $$('[data-scroller]').forEach(sc => {
        const track = $('.scroller__track', sc);
        const buttons = $$('.scroller__btn', sc);
        if (sc.hasAttribute('data-book-carousel')) {
            const updateButtons = () => {
                const end = track.scrollWidth - track.clientWidth;
                buttons.forEach(btn => {
                    btn.disabled = Number(btn.dataset.dir) < 0 ? track.scrollLeft <= 1 : track.scrollLeft >= end - 1;
                });
            };
            track.addEventListener('scroll', updateButtons, { passive: true });
            new ResizeObserver(updateButtons).observe(track);
            updateButtons();
        }
        buttons.forEach(btn => btn.addEventListener('click', () => {
            const card = track.firstElementChild;
            if (!card) return;
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
            const step = card.getBoundingClientRect().width + gap;
            track.scrollBy({ left: step * Number(btn.dataset.dir), behavior: reducedMotion.matches ? 'auto' : 'smooth' });
        }));
    });

    /* Video testimonials */
    document.addEventListener('click', e => {
        const btn = e.target.closest('[data-video]');
        if (!btn) return;
        const src = btn.dataset.video;
        const wrap = document.createElement('div');
        wrap.className = 'video-modal';
        const media = /\.(mp4|webm)(\?|$)/i.test(src)
            ? '<video src="' + encodeURI(src) + '" controls autoplay playsinline></video>'
            : '<iframe src="' + encodeURI(src) + '" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Author video"></iframe>';
        wrap.innerHTML = '<div class="video-modal__inner"><button type="button" class="video-modal__close" aria-label="Close video">&times;</button>' + media + '</div>';
        const close = () => { wrap.remove(); document.body.classList.remove('modal-open'); };
        wrap.addEventListener('click', ev => { if (ev.target === wrap || ev.target.closest('.video-modal__close')) close(); });
        document.addEventListener('keydown', function esc(ev) { if (ev.key === 'Escape') { close(); document.removeEventListener('keydown', esc); } });
        document.body.appendChild(wrap);
        document.body.classList.add('modal-open');
    });


    /* Tabs */
    $$('[data-tabs]').forEach(box => {
        const btns = $$('.tabs__btn', box), panels = $$('.tabs__panel', box);
        btns.forEach(btn => btn.addEventListener('click', () => {
            btns.forEach(b => { b.classList.toggle('is-active', b === btn); b.setAttribute('aria-selected', String(b === btn)); });
            panels.forEach((p, i) => { p.hidden = String(i) !== btn.dataset.tab; });
        }));
    });

    /* Blog reading progress */
    const progress = document.getElementById('readProgress');
    const articleEl = document.querySelector('.article');
    if (progress && articleEl) {
        let ticking = false;
        const update = () => {
            const r = articleEl.getBoundingClientRect();
            const total = r.height - window.innerHeight;
            const pct = total > 0 ? Math.min(100, Math.max(0, (-r.top / total) * 100)) : 100;
            progress.style.width = pct + '%';
            ticking = false;
        };
        window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
        window.addEventListener('resize', update);
        update();
    }
})();
