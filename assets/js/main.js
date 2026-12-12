/**
 * Sumber Air Dewa Demo — Interactive Controller
 *
 * Handles:
 *  1. Bilingual ID / EN switcher (100% UI + attributes + select options)
 *  2. Light / Dark theme switcher with persistence
 *  3. 21+ Age Gate for SUADE content (confirm, decline -> AMDK, lock again)
 *  4. Mobile navigation drawer
 *  5. Contact Form validation + AJAX submission (preserves input on failure)
 *
 * Image lightbox lives in assets/js/lightbox.js and gallery carousel lives in
 * assets/js/gallery-carousel.js.
 */
(function () {
	'use strict';

	var cfg = window.SAD_CONFIG || {};
	var keys = cfg.storageKeys || {
		lang: 'sad_demo_lang',
		theme: 'sad_demo_theme',
		age: 'sad_demo_age_verified'
	};

	var root = document.documentElement;

	function getLang() {
		return root.getAttribute('data-lang') === 'en' ? 'en' : 'id';
	}

	function getTheme() {
		return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
	}

	function safeStorageGet(storage, key) {
		try {
			return storage.getItem(key);
		} catch (e) {
			return null;
		}
	}

	function safeStorageSet(storage, key, val) {
		try {
			storage.setItem(key, val);
		} catch (e) {
			// Ignore storage restrictions in private browsing.
		}
	}

	function safeStorageRemove(storage, key) {
		try {
			storage.removeItem(key);
		} catch (e) {
			// Ignore storage restrictions.
		}
	}

	/* -------------------------------------------------------------------------
	 * 1. Language Toggle (ID / EN — FR-06, TC-07)
	 * ---------------------------------------------------------------------- */
	function syncBilingualAttributes(lang) {
		var attrNodes = document.querySelectorAll('[data-sad-attr]');
		attrNodes.forEach(function (el) {
			var attrName = el.getAttribute('data-sad-attr');
			var value = el.getAttribute('data-sad-' + attrName + '-' + lang);
			if (attrName && value !== null) {
				el.setAttribute(attrName, value);
			}
		});

		var selectOptions = document.querySelectorAll('option[data-label-id][data-label-en]');
		selectOptions.forEach(function (opt) {
			opt.textContent = opt.getAttribute('data-label-' + lang) || opt.textContent;
		});

		var langBtns = document.querySelectorAll('[data-sad-set-lang]');
		langBtns.forEach(function (btn) {
			var targetLang = btn.getAttribute('data-sad-set-lang');
			btn.setAttribute('aria-pressed', targetLang === lang ? 'true' : 'false');
		});

		// Refresh form status message if visible.
		if (lastFormMessage) {
			renderFormStatus(lastFormMessage.ok, lastFormMessage.id, lastFormMessage.en);
		}

		document.dispatchEvent(new CustomEvent('sad:langchange', { detail: { lang: lang } }));
	}

	function setLanguage(lang) {
		var clean = lang === 'en' ? 'en' : 'id';
		root.setAttribute('data-lang', clean);
		root.setAttribute('lang', clean);
		safeStorageSet(window.localStorage, keys.lang, clean);
		syncBilingualAttributes(clean);
	}

	document.querySelectorAll('[data-sad-set-lang]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			setLanguage(btn.getAttribute('data-sad-set-lang'));
		});
	});

	/* -------------------------------------------------------------------------
	 * 2. Light / Dark Theme Toggle (FR-19, TC-20)
	 * ---------------------------------------------------------------------- */
	function syncThemeButtons(theme) {
		document.querySelectorAll('[data-sad-theme-toggle]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
		});
	}

	function setTheme(theme) {
		var clean = theme === 'dark' ? 'dark' : 'light';
		root.setAttribute('data-theme', clean);
		safeStorageSet(window.localStorage, keys.theme, clean);
		syncThemeButtons(clean);
	}

	document.querySelectorAll('[data-sad-theme-toggle]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			setTheme(getTheme() === 'dark' ? 'light' : 'dark');
		});
	});

	/* -------------------------------------------------------------------------
	 * 3. 21+ Age Gate for SUADE Content (FR-05, TC-05, TC-06)
	 * ---------------------------------------------------------------------- */
	var agePanels = document.querySelectorAll('[data-sad-age-gate-panel]');
	var protectedBlocks = document.querySelectorAll('[data-sad-suade-protected]');
	var resetAgeBtns = document.querySelectorAll('[data-sad-age-reset]');
	var deniedBanner = document.getElementById('sad-age-denied-banner');

	function applyAgeGateState(isVerified) {
		agePanels.forEach(function (panel) {
			panel.hidden = isVerified;
		});
		protectedBlocks.forEach(function (block) {
			block.hidden = !isVerified;
		});
		resetAgeBtns.forEach(function (btn) {
			btn.hidden = !isVerified;
		});
		if (isVerified && deniedBanner) {
			deniedBanner.hidden = true;
		}
	}

	var initialVerified = safeStorageGet(window.sessionStorage, keys.age) === '1';
	applyAgeGateState(initialVerified);

	document.querySelectorAll('[data-sad-age-confirm]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			safeStorageSet(window.sessionStorage, keys.age, '1');
			applyAgeGateState(true);
		});
	});

	document.querySelectorAll('[data-sad-age-decline]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			safeStorageRemove(window.sessionStorage, keys.age);
			applyAgeGateState(false);

			if (deniedBanner) {
				deniedBanner.hidden = false;
			}
			var amdkSection = document.getElementById('amdk-products');
			if (amdkSection) {
				amdkSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});
	});

	document.querySelectorAll('[data-sad-age-decline-link]').forEach(function (link) {
		link.addEventListener('click', function () {
			safeStorageRemove(window.sessionStorage, keys.age);
		});
	});

	resetAgeBtns.forEach(function (btn) {
		btn.addEventListener('click', function () {
			safeStorageRemove(window.sessionStorage, keys.age);
			applyAgeGateState(false);
		});
	});

	/* -------------------------------------------------------------------------
	 * 4. Mobile Navigation Drawer
	 * ---------------------------------------------------------------------- */
	var menuToggle = document.querySelector('[data-sad-menu-toggle]');
	var primaryNav = document.getElementById('sad-primary-nav');

	function setMenuOpen(open) {
		if (!menuToggle || !primaryNav) {
			return;
		}
		primaryNav.classList.toggle('is-open', open);
		menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
	}

	if (menuToggle && primaryNav) {
		menuToggle.addEventListener('click', function () {
			var nextState = !primaryNav.classList.contains('is-open');
			setMenuOpen(nextState);
		});

		primaryNav.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				setMenuOpen(false);
			});
		});

		document.addEventListener('keydown', function (ev) {
			if (ev.key === 'Escape' && primaryNav.classList.contains('is-open')) {
				setMenuOpen(false);
				menuToggle.focus();
			}
		});
	}

	/* -------------------------------------------------------------------------
	 * 5. Contact Form Submission (FR-13, TC-14)
	 * Preserves visitor inputs whenever validation or mail delivery fails.
	 * ---------------------------------------------------------------------- */
	var contactForm = document.getElementById('sad-contact-form');
	var formStatus = document.getElementById('sad-form-status');
	var submitBtn = contactForm ? contactForm.querySelector('[data-sad-submit-btn]') : null;
	var lastFormMessage = null;

	function renderFormStatus(ok, msgId, msgEn) {
		if (!formStatus) {
			return;
		}
		lastFormMessage = { ok: ok, id: msgId, en: msgEn };
		formStatus.hidden = false;
		formStatus.className = 'sad-form__status ' + (ok ? 'sad-form__status--ok' : 'sad-form__status--err');
		formStatus.setAttribute('role', ok ? 'status' : 'alert');
		formStatus.textContent = getLang() === 'en' ? msgEn : msgId;
	}

	if (contactForm && submitBtn) {
		contactForm.addEventListener('submit', function (ev) {
			ev.preventDefault();

			var nameVal = (contactForm.elements.name.value || '').trim();
			var emailVal = (contactForm.elements.email.value || '').trim();
			var msgVal = (contactForm.elements.message.value || '').trim();
			var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

			var msgs = cfg.messages || {};
			var reqMsg = msgs.required || {
				id: 'Harap lengkapi nama, alamat email yang valid, dan pesan Anda.',
				en: 'Please enter your name, a valid email address, and your message.'
			};
			var failMsg = msgs.sendFail || {
				id: 'Maaf, pengiriman pesan gagal saat ini. Isi formulir Anda tetap tersimpan di layar.',
				en: 'Sorry, message delivery failed right now. Your form input has been kept on screen.'
			};
			var okMsg = msgs.sendOk || {
				id: 'Terima kasih! Pesan demo Anda berhasil dikirim.',
				en: 'Thank you! Your demo message was sent successfully.'
			};

			if (!nameVal || !emailPattern.test(emailVal) || !msgVal) {
				renderFormStatus(false, reqMsg.id, reqMsg.en);
				return;
			}

			submitBtn.disabled = true;

			var formData = new FormData(contactForm);
			formData.append('action', cfg.action || 'sad_submit_contact');
			formData.append('nonce', cfg.nonce || '');

			if (!cfg.ajaxUrl) {
				submitBtn.disabled = false;
				renderFormStatus(false, failMsg.id, failMsg.en);
				return;
			}

			fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				body: formData
			})
				.then(function (resp) {
					return resp.json().then(function (payload) {
						return { httpOk: resp.ok, payload: payload };
					});
				})
				.then(function (result) {
					var data = (result.payload && result.payload.data) || {};
					if (result.httpOk && result.payload && result.payload.success) {
						renderFormStatus(
							true,
							data.message_id || okMsg.id,
							data.message_en || okMsg.en
						);
						contactForm.reset();
					} else {
						// Failure path: keep all form inputs intact on screen!
						renderFormStatus(
							false,
							data.message_id || failMsg.id,
							data.message_en || failMsg.en
						);
					}
				})
				.catch(function () {
					// Network failure: keep all form inputs intact on screen!
					renderFormStatus(false, failMsg.id, failMsg.en);
				})
				.finally(function () {
					submitBtn.disabled = false;
				});
		});
	}

	/* -------------------------------------------------------------------------
	 * 6. Sticky Header Scrollspy (highlights active section in view)
	 * ---------------------------------------------------------------------- */
	var reducedMotionQuery = window.matchMedia
		? window.matchMedia('(prefers-reduced-motion: reduce)')
		: null;

	function prefersReducedMotion() {
		return !!(reducedMotionQuery && reducedMotionQuery.matches);
	}

	var navLinks = Array.prototype.slice.call(
		document.querySelectorAll('.sad-nav__link[data-sad-nav-target]')
	);
	var trackedSections = navLinks
		.map(function (link) {
			var id = link.getAttribute('data-sad-nav-target');
			var sec = id ? document.getElementById(id) : null;
			return sec ? { id: id, el: sec, link: link } : null;
		})
		.filter(Boolean);

	function setActiveNav(activeId) {
		navLinks.forEach(function (link) {
			var isMatch = activeId && link.getAttribute('data-sad-nav-target') === activeId;
			link.classList.toggle('is-active', !!isMatch);
			if (isMatch) {
				link.setAttribute('aria-current', 'true');
			} else {
				link.removeAttribute('aria-current');
			}
		});
	}

	if (trackedSections.length) {
		var spyTicking = false;
		var headerEl = document.querySelector('.sad-header');

		var updateScrollspy = function () {
			spyTicking = false;
			var offset = (headerEl ? headerEl.offsetHeight : 78) + 48;
			var scrollY = window.scrollY || window.pageYOffset || 0;
			var currentId = '';

			for (var i = 0; i < trackedSections.length; i++) {
				var rect = trackedSections[i].el.getBoundingClientRect();
				if (rect.top <= offset) {
					currentId = trackedSections[i].id;
				}
			}

			// Highlight last section if scrolled to very bottom of page.
			if (window.innerHeight + scrollY >= document.documentElement.scrollHeight - 24) {
				currentId = trackedSections[trackedSections.length - 1].id;
			}

			setActiveNav(currentId);
		};

		window.addEventListener(
			'scroll',
			function () {
				if (!spyTicking) {
					spyTicking = true;
					window.requestAnimationFrame(updateScrollspy);
				}
			},
			{ passive: true }
		);
		updateScrollspy();
	}

	/* -------------------------------------------------------------------------
	 * 7. Back-to-Top Button (appears after scrolling past hero)
	 * ---------------------------------------------------------------------- */
	var backToTopBtn = document.getElementById('sad-back-to-top');
	var heroSection = document.getElementById('hero');

	if (backToTopBtn) {
		var syncBackToTop = function () {
			var threshold = heroSection
				? Math.max(240, heroSection.offsetTop + heroSection.offsetHeight - 120)
				: 320;
			var scrolled = (window.scrollY || window.pageYOffset || 0) > threshold;
			backToTopBtn.hidden = !scrolled;
		};

		if (heroSection && 'IntersectionObserver' in window) {
			var heroObserver = new IntersectionObserver(
				function (entries) {
					if (entries[0]) {
						backToTopBtn.hidden = entries[0].isIntersecting;
					}
				},
				{ threshold: 0.05 }
			);
			heroObserver.observe(heroSection);
		} else {
			window.addEventListener('scroll', syncBackToTop, { passive: true });
			syncBackToTop();
		}

		backToTopBtn.addEventListener('click', function () {
			window.scrollTo({
				top: 0,
				behavior: prefersReducedMotion() ? 'auto' : 'smooth'
			});
		});
	}

	/* -------------------------------------------------------------------------
	 * 8. Subtle Content-First Section Reveal (never hides content)
	 * ---------------------------------------------------------------------- */
	if (!prefersReducedMotion() && 'IntersectionObserver' in window) {
		var revealSections = document.querySelectorAll('.sad-section:not(.sad-hero)');
		var revealObserver = new IntersectionObserver(
			function (entries, obs) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.remove('is-reveal-pending');
						obs.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.08 }
		);

		revealSections.forEach(function (sec) {
			var rect = sec.getBoundingClientRect();
			if (rect.top > window.innerHeight * 0.95) {
				sec.classList.add('sad-reveal', 'is-reveal-pending');
				revealObserver.observe(sec);
			}
		});
	}

	/* -------------------------------------------------------------------------
	 * Initial synchronization on DOM ready
	 * ---------------------------------------------------------------------- */
	syncBilingualAttributes(getLang());
	syncThemeButtons(getTheme());
})();
