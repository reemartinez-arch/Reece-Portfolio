(() => {
    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
    const toast = $('#toast');
    const menuToggle = $('#menuToggle');
    const primaryNav = $('#primaryNav');
    let toastTimer;

    const closeNavigationMenu = () => {
        primaryNav?.classList.remove('is-open');
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Open navigation menu');
    };
    menuToggle?.addEventListener('click', () => {
        const isOpen = primaryNav?.classList.toggle('is-open') ?? false;
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Open navigation menu');
    });
    primaryNav?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeNavigationMenu));

    const navigationLinks = $$('#primaryNav a[href^="#"]');
    const navigationSections = navigationLinks
        .map((link) => $(link.getAttribute('href')))
        .filter((section) => section instanceof HTMLElement);
    const updateActiveNavigation = () => {
        const marker = window.scrollY + ($('.site-header')?.offsetHeight ?? 0) + 32;
        let currentSection = navigationSections[0];
        navigationSections.forEach((section) => {
            if (section.offsetTop <= marker) currentSection = section;
        });
        if (window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - 2) {
            currentSection = navigationSections[navigationSections.length - 1] ?? currentSection;
        }
        if (!currentSection) return;
        navigationLinks.forEach((link) => {
            const isCurrent = link.hash === `#${currentSection.id}`;
            link.classList.toggle('active', isCurrent);
            if (isCurrent) link.setAttribute('aria-current', 'location');
            else link.removeAttribute('aria-current');
        });
    };
    let navigationUpdateScheduled = false;
    window.addEventListener('scroll', () => {
        if (navigationUpdateScheduled) return;
        navigationUpdateScheduled = true;
        window.requestAnimationFrame(() => {
            navigationUpdateScheduled = false;
            updateActiveNavigation();
        });
    }, { passive: true });
    window.addEventListener('resize', updateActiveNavigation);
    window.addEventListener('hashchange', updateActiveNavigation);
    updateActiveNavigation();

    function showToast(message) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.add('show');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove('show'), 2400);
    }

    const soundToggle = $('#soundToggle');
    const soundToggleLabel = $('#soundToggleLabel');
    const AudioContextConstructor = window.AudioContext || window.webkitAudioContext;
    let audioContext = null;
    let soundEnabled = false;

    function updateSoundToggle() {
        soundToggle?.setAttribute('aria-pressed', String(soundEnabled));
        soundToggle?.setAttribute('aria-label', soundEnabled ? 'Disable sound effects' : 'Enable sound effects');
        if (soundToggleLabel) soundToggleLabel.textContent = soundEnabled ? 'Sound ON' : 'Sound OFF';
    }

    function playTone(frequency, endFrequency, startTime, duration, volume, type = 'sine') {
        if (!audioContext || !soundEnabled || audioContext.state !== 'running') return;
        const oscillator = audioContext.createOscillator();
        const gain = audioContext.createGain();
        oscillator.type = type;
        oscillator.frequency.setValueAtTime(frequency, startTime);
        oscillator.frequency.exponentialRampToValueAtTime(endFrequency, startTime + duration);
        gain.gain.setValueAtTime(0.0001, startTime);
        gain.gain.exponentialRampToValueAtTime(volume, startTime + 0.008);
        gain.gain.exponentialRampToValueAtTime(0.0001, startTime + duration);
        oscillator.connect(gain);
        gain.connect(audioContext.destination);
        oscillator.start(startTime);
        oscillator.stop(startTime + duration + 0.01);
    }

    function playHoverSound() {
        if (!audioContext || !soundEnabled) return;
        const now = audioContext.currentTime;
        playTone(1040, 780, now, 0.045, 0.009);
    }

    function playTransitionSound() {
        if (!audioContext || !soundEnabled) return;
        const now = audioContext.currentTime;
        playTone(440, 640, now, 0.12, 0.018, 'triangle');
        playTone(660, 880, now + 0.055, 0.13, 0.012, 'sine');
    }

    if (soundToggle && !AudioContextConstructor) {
        soundToggle.disabled = true;
        soundToggle.setAttribute('aria-label', 'Sound effects are unavailable');
        if (soundToggleLabel) soundToggleLabel.textContent = 'Sound unavailable';
    } else {
        soundToggle?.addEventListener('click', () => {
            soundEnabled = !soundEnabled;
            updateSoundToggle();
            if (!soundEnabled) return;
            if (!audioContext) audioContext = new AudioContextConstructor();
            if (audioContext.state === 'suspended') {
                audioContext.resume().catch((error) => {
                    soundEnabled = false;
                    updateSoundToggle();
                    showToast('Sound could not be enabled in this browser session.');
                    console.error('Unable to resume the UI sound audio context.', error);
                });
            }
        });
    }

    const cursorAura = $('#cursorAura');
    const cursorHoverSelector = 'a,button,.spotlight,.hero-portrait';
    const finePointer = window.matchMedia?.('(pointer: fine)').matches;
    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    const starfieldLayers = $$('.starfield-stars');
    const skyToggle = $('#skyToggle');
    const skyToggleLabel = $('#skyToggleLabel');
    const skyThemeMeta = $('meta[name="theme-color"]');
    const skyRoot = document.documentElement;
    starfieldLayers.forEach((layer) => {
        layer.style.setProperty('--twinkle-duration', `${6 + Math.random() * 7}s`);
        layer.style.setProperty('--twinkle-delay', `${-Math.random() * 9}s`);
    });
    const updateSkyTheme = (theme) => {
        const isDay = theme === 'day';
        skyRoot.dataset.skyTheme = isDay ? 'day' : 'night';
        skyToggle?.setAttribute('aria-label', isDay ? 'Switch to Night Sky' : 'Switch to Morning Sky');
        skyToggle?.setAttribute('aria-pressed', String(isDay));
        if (skyToggleLabel) skyToggleLabel.textContent = isDay ? 'Morning Sky' : 'Night Sky';
        if (skyThemeMeta) skyThemeMeta.content = isDay ? '#7dd3fc' : '#0f172a';
    };
    updateSkyTheme(skyRoot.dataset.skyTheme === 'day' ? 'day' : 'night');
    skyToggle?.addEventListener('click', () => {
        const nextTheme = skyRoot.dataset.skyTheme === 'day' ? 'night' : 'day';
        updateSkyTheme(nextTheme);
        if (nextTheme === 'day') starfieldLayers.forEach((layer) => layer.style.removeProperty('transform'));
        try {
            window.localStorage.setItem('portfolio-sky-theme', nextTheme);
        } catch (error) {
            showToast('Theme changed, but this browser could not save your preference.');
            console.warn('The sky theme preference could not be saved.', error);
        }
    });

    if (starfieldLayers.length && finePointer && !reducedMotion) {
        const depth = [-0.35, 0.7, -1.15];
        let targetX = 0;
        let targetY = 0;
        let parallaxX = 0;
        let parallaxY = 0;
        let parallaxFrame = 0;

        const animateParallax = () => {
            if (skyRoot.dataset.skyTheme === 'day') {
                starfieldLayers.forEach((layer) => layer.style.removeProperty('transform'));
                parallaxFrame = 0;
                return;
            }
            parallaxX += (targetX - parallaxX) * 0.12;
            parallaxY += (targetY - parallaxY) * 0.12;
            starfieldLayers.forEach((layer, index) => {
                layer.style.transform = `translate3d(${parallaxX * depth[index]}px,${parallaxY * depth[index]}px,0)`;
            });
            if (Math.abs(targetX - parallaxX) > 0.08 || Math.abs(targetY - parallaxY) > 0.08) {
                parallaxFrame = window.requestAnimationFrame(animateParallax);
            } else {
                parallaxX = targetX;
                parallaxY = targetY;
                starfieldLayers.forEach((layer, index) => {
                    layer.style.transform = `translate3d(${parallaxX * depth[index]}px,${parallaxY * depth[index]}px,0)`;
                });
                parallaxFrame = 0;
            }
        };

        document.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse' || skyRoot.dataset.skyTheme === 'day') return;
            targetX = (event.clientX / window.innerWidth - 0.5) * 12;
            targetY = (event.clientY / window.innerHeight - 0.5) * 8;
            if (!parallaxFrame) parallaxFrame = window.requestAnimationFrame(animateParallax);
        });
    }

    $$('.shooting-star').forEach((meteor, index) => {
        meteor.style.setProperty('--star-angle', `${-26 - Math.random() * 26}deg`);
        meteor.style.setProperty('--star-top', `${5 + Math.random() * 45}%`);
        meteor.style.setProperty('--star-left', `${55 + Math.random() * 55}%`);
        meteor.style.setProperty('--star-length', `${165 + Math.random() * 145}px`);
        meteor.style.setProperty('--star-duration', `${10 + Math.random() * 7}s`);
        meteor.style.setProperty('--star-delay', `${index * 3.8 + Math.random() * 2.7}s`);
        meteor.style.setProperty('--star-travel-x', `${-(95 + Math.random() * 37)}vw`);
        meteor.style.setProperty('--star-travel-y', `${56 + Math.random() * 28}vh`);
    });

    if (cursorAura && finePointer && !reducedMotion) {
        let targetX = 0;
        let targetY = 0;
        let cursorX = 0;
        let cursorY = 0;
        let cursorFrame = 0;
        let hasCursorPosition = false;

        const animateCursor = () => {
            const dx = targetX - cursorX;
            const dy = targetY - cursorY;
            cursorX += dx * 0.2;
            cursorY += dy * 0.2;
            cursorAura.style.transform = `translate3d(${cursorX}px,${cursorY}px,0) translate(-50%,-50%)`;
            if (Math.abs(dx) > 0.2 || Math.abs(dy) > 0.2) {
                cursorFrame = window.requestAnimationFrame(animateCursor);
            } else {
                cursorX = targetX;
                cursorY = targetY;
                cursorAura.style.transform = `translate3d(${cursorX}px,${cursorY}px,0) translate(-50%,-50%)`;
                cursorFrame = 0;
            }
        };

        document.addEventListener('pointermove', (event) => {
            if (event.pointerType !== 'mouse') return;
            targetX = event.clientX;
            targetY = event.clientY;
            if (!hasCursorPosition) {
                cursorX = targetX;
                cursorY = targetY;
                hasCursorPosition = true;
                cursorAura.style.transform = `translate3d(${cursorX}px,${cursorY}px,0) translate(-50%,-50%)`;
            }
            cursorAura.classList.add('is-visible');
            if (!cursorFrame) cursorFrame = window.requestAnimationFrame(animateCursor);
        });

        document.addEventListener('pointerover', (event) => {
            if (event.pointerType !== 'mouse' || !(event.target instanceof Element)) return;
            const interactive = event.target.closest(cursorHoverSelector);
            if (!interactive) return;
            cursorAura.classList.add('is-hovering');
            if (!(event.relatedTarget instanceof Node) || !interactive.contains(event.relatedTarget)) {
                playHoverSound();
            }
        });

        document.addEventListener('pointerout', (event) => {
            if (event.pointerType !== 'mouse') return;
            if (!event.relatedTarget) {
                cursorAura.classList.remove('is-visible', 'is-hovering');
                hasCursorPosition = false;
                return;
            }
            if (!(event.target instanceof Element)) return;
            const interactive = event.target.closest(cursorHoverSelector);
            if (!interactive) return;
            const nextInteractive = event.relatedTarget instanceof Element
                ? event.relatedTarget.closest(cursorHoverSelector)
                : null;
            if (!interactive.contains(event.relatedTarget) && !nextInteractive) {
                cursorAura.classList.remove('is-hovering');
            }
        });

        window.addEventListener('blur', () => {
            cursorAura.classList.remove('is-visible', 'is-hovering');
            hasCursorPosition = false;
        });
    }

    document.addEventListener('click', (event) => {
        if (!soundEnabled || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (!(event.target instanceof Element) || event.target.closest('#soundToggle')) return;
        const control = event.target.closest('a[href],button');
        if (!control) return;
        if (control.matches('.quick-view,[data-page-link],[data-open-contact]')) {
            playTransitionSound();
            return;
        }
        if (control.tagName !== 'A' || control.target === '_blank') return;
        const href = control.getAttribute('href') || '';
        if (href.startsWith('#')) {
            playTransitionSound();
            return;
        }
        const destination = new URL(control.href, window.location.href);
        if (destination.origin === window.location.origin && !['mailto:', 'tel:'].includes(destination.protocol)) {
            playTransitionSound();
        }
    });

    $$('[data-copy-email]').forEach((copyButton) => {
        copyButton.addEventListener('click', async () => {
            const email = copyButton.dataset.email || '';
            if (!email) {
                showToast('Email address is not available.');
                return;
            }
            try {
                await navigator.clipboard.writeText(email);
                showToast('Email copied to clipboard.');
            } catch {
                const field = document.createElement('textarea');
                field.value = email;
                field.setAttribute('readonly', '');
                field.style.position = 'fixed';
                field.style.opacity = '0';
                document.body.append(field);
                field.select();
                const copied = document.execCommand('copy');
                field.remove();
                showToast(copied ? 'Email copied to clipboard.' : 'Copy was blocked by your browser.');
            }
        });
    });

    $$('.spotlight').forEach((card) => {
        card.addEventListener('pointermove', (event) => {
            const rect = card.getBoundingClientRect();
            card.style.setProperty('--x', `${event.clientX - rect.left}px`);
            card.style.setProperty('--y', `${event.clientY - rect.top}px`);
        });
    });

    const modal = $('#projectModal');
    const contactModal = $('#contactModal');
    const modalImage = $('#modalImage');
    const modalTitle = $('#modalTitle');
    const modalDescription = $('#modalDescription');
    const modalStack = $('#modalStack');
    const modalLink = $('#modalLink');
    const modalAddress = $('#modalAddress');
    const projectFilters = $$('.project-filter');
    const projectCards = $$('.project-card');
    const projectFilterStatus = $('#projectFilterStatus');
    const projectFilterEmpty = $('#projectFilterEmpty');
    let lastProjectTrigger = null;
    let lastContactTrigger = null;

    projectFilters.forEach((filterButton) => {
        filterButton.addEventListener('click', () => {
            const isSelected = filterButton.getAttribute('aria-pressed') === 'true';
            const category = isSelected ? 'all' : (filterButton.dataset.projectFilter || 'all');
            let visibleCount = 0;
            projectCards.forEach((card) => {
                const categories = (card.dataset.projectCategories || '').split(/\s+/).filter(Boolean);
                const isVisible = category === 'all' || categories.includes(category);
                card.hidden = !isVisible;
                if (isVisible) visibleCount += 1;
            });
            projectFilters.forEach((button) => {
                button.setAttribute('aria-pressed', String(button === filterButton && !isSelected));
            });
            if (projectFilterStatus) {
                projectFilterStatus.textContent = category === 'all'
                    ? `Showing all ${visibleCount} projects`
                    : `Showing ${visibleCount} of ${projectCards.length} projects`;
            }
            if (projectFilterEmpty) projectFilterEmpty.hidden = visibleCount > 0;
        });
    });

    const closeDialog = (dialog) => {
        if (!dialog) return;
        dialog.classList.remove('open');
        if (!document.querySelector('.modal.open')) document.body.style.overflow = '';
        if (dialog === modal) lastProjectTrigger?.focus();
        if (dialog === contactModal) lastContactTrigger?.focus();
    };

    $$('.quick-view').forEach((button) => {
        button.addEventListener('click', () => {
            if (!modal) return;
            lastProjectTrigger = button;
            modalTitle.textContent = button.dataset.title || '';
            modalDescription.textContent = button.dataset.description || '';
            modalImage.src = button.dataset.image || '';
            modalImage.alt = `${button.dataset.title || 'Project'} preview`;
            const projectLink = button.dataset.link || '';
            modalLink.hidden = projectLink === '';
            modalLink.href = projectLink || '#';
            modalLink.textContent = projectLink.startsWith('Activities/')
                ? 'Open Project / Live Demo ↗'
                : 'View project ↗';
            if (modalAddress) {
                if (!projectLink) {
                    modalAddress.textContent = 'Project preview';
                } else if (projectLink.startsWith('Activities/')) {
                    modalAddress.textContent = projectLink;
                } else {
                    try {
                        const projectUrl = new URL(projectLink, window.location.href);
                        modalAddress.textContent = ['http:', 'https:'].includes(projectUrl.protocol) ? projectUrl.host : 'Project preview';
                    } catch {
                        modalAddress.textContent = 'Project preview';
                    }
                }
            }
            modalStack.replaceChildren(...(button.dataset.stack || '').split('·').map((item) => item.trim()).filter(Boolean).map((item) => {
                const pill = document.createElement('span');
                pill.className = 'tech-pill';
                pill.textContent = item;
                return pill;
            }));
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
            $('.modal-close', modal)?.focus();
        });
    });

    $$('.modal').forEach((dialog) => {
        $('.modal-close', dialog)?.addEventListener('click', () => closeDialog(dialog));
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) closeDialog(dialog);
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            $$('.modal.open').forEach(closeDialog);
            closeNavigationMenu();
        }
    });

    $$('[data-open-contact]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            if (!contactModal) return;
            lastContactTrigger = trigger;
            contactModal.classList.add('open');
            document.body.style.overflow = 'hidden';
            $('[name="sender_name"]', contactModal)?.focus();
        });
    });

    $$('.contact-form').forEach((contactForm) => {
        const contactFeedback = $('.contact-feedback', contactForm);
        const contactSubmit = $('.contact-submit', contactForm);
        const isModalForm = contactForm.closest('#contactModal') !== null;
        contactForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (contactFeedback) contactFeedback.textContent = '';
            if (contactSubmit) {
                contactSubmit.disabled = true;
                contactSubmit.textContent = 'Sending…';
            }

            try {
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    body: new FormData(contactForm),
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin'
                });
                let result;
                try {
                    result = await response.json();
                } catch (error) {
                    throw new Error('The contact service returned an unreadable response.');
                }
                if (!response.ok || !result.success) {
                    const fieldError = result.errors ? Object.values(result.errors).find(Boolean) : '';
                    if (contactFeedback) contactFeedback.textContent = fieldError || result.message || 'Please review your details and try again.';
                    return;
                }
                contactForm.reset();
                if (isModalForm) closeDialog(contactModal);
                showToast(result.message || 'Message sent. Thanks for reaching out!');
            } catch (error) {
                if (contactFeedback) contactFeedback.textContent = 'Your message could not be sent right now. Please try again later.';
                console.error('Unable to submit the portfolio contact form.', error);
            } finally {
                if (contactSubmit) {
                    contactSubmit.disabled = false;
                    contactSubmit.innerHTML = 'Send message <span aria-hidden="true">↗</span>';
                }
            }
        });
    });

    const revealElements = $$('[data-reveal]');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('revealed');
                currentObserver.unobserve(entry.target);
            });
        }, { threshold: 0.12 });
        revealElements.forEach((element) => observer.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('revealed'));
    }

    const animateProgress = (element) => {
        element.style.width = `${Math.max(0, Math.min(100, Number(element.dataset.progress) || 0))}%`;
    };
    const progressBars = $$('.skill-fill');
    if ('IntersectionObserver' in window) {
        const progressObserver = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateProgress(entry.target);
                    currentObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        progressBars.forEach((bar) => progressObserver.observe(bar));
    } else {
        progressBars.forEach(animateProgress);
    }

    if (window.gsap && window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
        const headerElements = $$('.site-brand, .site-nav a');
        const heroElements = $$('.hero-copy > *');
        const badgeElement = $('.badge');
        if (headerElements.length) gsap.from(headerElements, { y: -10, opacity: 0, duration: 0.55, stagger: 0.08, ease: 'power2.out' });
        if (heroElements.length) gsap.from(heroElements, { y: 22, opacity: 0, duration: 0.72, stagger: 0.08, delay: 0.12, ease: 'power3.out' });
        if (badgeElement) gsap.from(badgeElement, { y: 32, opacity: 0, rotateY: -10, duration: 1.1, delay: 0.3, ease: 'back.out(1.3)' });
        $$('.section').forEach((section) => {
            const heading = section.querySelector('.section-head');
            if (!heading) return;
            gsap.from(heading, {
                scrollTrigger: { trigger: section, start: 'top 82%', once: true },
                y: 18, opacity: 0, duration: 0.65, ease: 'power2.out'
            });
        });
    } else {
        $$('.site-brand, .site-nav a, .hero-copy > *, .badge').forEach((element) => {
            element.style.opacity = '1';
            element.style.transform = 'none';
        });
    }
})();
