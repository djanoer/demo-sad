/**
 * Sumber Air Dewa Demo — Accessible Image Lightbox
 *
 * Progressively enhances every gallery, promo, and product <img> marked with
 * [data-sad-lightbox] into a clickable, keyboard-accessible preview trigger.
 * Without JavaScript, images remain plain <img> elements with no broken links.
 *
 * Features:
 *  - Opens on click or Enter/Space key
 *  - Closes on × button, backdrop click, or Escape key
 *  - Restores focus to the exact image that opened the lightbox
 *  - Syncs bilingual (ID/EN) title & caption dynamically
 *  - Ignores accidental click events right after a gallery drag/swipe
 *  - Works in Light and Dark themes; respects prefers-reduced-motion
 */
(function () {
	'use strict';

	var lightbox = document.getElementById('sad-lightbox');
	var lightboxImg = document.getElementById('sad-lightbox-img');
	var lightboxTitle = document.getElementById('sad-lightbox-title');
	var lightboxDesc = document.getElementById('sad-lightbox-desc');
	var closeBtn = lightbox ? lightbox.querySelector('.sad-lightbox__close') : null;

	if (!lightbox || !lightboxImg) {
		return;
	}

	var activeTrigger = null;

	function getLang() {
		return document.documentElement.getAttribute('data-lang') === 'en' ? 'en' : 'id';
	}

	function syncTriggerAria(img) {
		var lang = getLang();
		var prefix = lang === 'en' ? 'Enlarge image' : 'Perbesar gambar';
		var title = img.getAttribute('data-title-' + lang) || img.getAttribute('alt') || '';
		img.setAttribute('aria-label', title ? prefix + ': ' + title : prefix);
	}

	function updateLightboxCopy(img) {
		if (!img) {
			return;
		}
		var lang = getLang();
		var title = img.getAttribute('data-title-' + lang) || img.getAttribute('alt') || '';
		var caption = img.getAttribute('data-caption-' + lang) || '';

		if (lightboxTitle) {
			lightboxTitle.textContent = title;
		}
		if (lightboxDesc) {
			lightboxDesc.textContent = caption;
			lightboxDesc.hidden = !caption;
		}
		lightboxImg.alt = title;
	}

	function openLightbox(img) {
		var carousel = img.closest('[data-sad-gallery-carousel]');
		if (carousel && carousel.getAttribute('data-sad-just-dragged') === '1') {
			return;
		}

		activeTrigger = img;
		lightboxImg.src = img.getAttribute('data-img') || img.currentSrc || img.src || '';
		updateLightboxCopy(img);
		lightbox.hidden = false;
		document.body.classList.add('sad-lightbox-open');

		if (closeBtn) {
			closeBtn.focus();
		}
	}

	function closeLightbox() {
		if (lightbox.hidden) {
			return;
		}
		lightbox.hidden = true;
		document.body.classList.remove('sad-lightbox-open');

		if (activeTrigger) {
			activeTrigger.focus();
			activeTrigger = null;
		}
	}

	var triggers = document.querySelectorAll('img[data-sad-lightbox]');
	triggers.forEach(function (img) {
		img.classList.add('is-lightbox-ready');
		img.setAttribute('role', 'button');
		img.setAttribute('tabindex', '0');
		img.setAttribute('aria-haspopup', 'dialog');
		syncTriggerAria(img);

		img.addEventListener('click', function () {
			openLightbox(img);
		});

		img.addEventListener('keydown', function (ev) {
			if (ev.key === 'Enter' || ev.key === ' ') {
				ev.preventDefault();
				openLightbox(img);
			}
		});
	});

	document.querySelectorAll('[data-sad-lightbox-close]').forEach(function (el) {
		el.addEventListener('click', closeLightbox);
	});

	document.addEventListener('keydown', function (ev) {
		if (ev.key === 'Escape' && !lightbox.hidden) {
			ev.preventDefault();
			closeLightbox();
		}
	});

	document.addEventListener('sad:langchange', function () {
		triggers.forEach(syncTriggerAria);
		if (activeTrigger && !lightbox.hidden) {
			updateLightboxCopy(activeTrigger);
		}
	});
})();
