/**
 * Sumber Air Dewa Demo — Accessible Image Lightbox
 *
 * Progressively enhances every gallery, promo, and product <img> marked with
 * [data-sad-lightbox] into a clickable, keyboard-accessible preview trigger.
 * Reads live translated titles and captions directly from the rendered DOM so
 * TranslatePress (/ and /en/) translates lightbox previews automatically.
 * Without JavaScript, images remain plain <img> elements with no broken links.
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

	function isEnglishPage() {
		var lang = (document.documentElement.getAttribute('lang') || '').toLowerCase();
		return lang.indexOf('en') === 0;
	}

	function extractMeta(img) {
		var title = '';
		var caption = '';
		var card = img.closest('.sad-gallery-card, .sad-promo-card, .sad-product-card, .sad-detail__article, .sad-promo-article');

		if (card) {
			var titleEl = card.querySelector(
				'.sad-gallery-card__title, .sad-promo-card__title, .sad-product-card__title, .sad-detail__title'
			);
			var descEl = card.querySelector(
				'.sad-gallery-card__desc, .sad-promo-card__summary, .sad-product-card__desc, .sad-detail__lead'
			);
			if (titleEl) {
				title = (titleEl.textContent || '').trim();
			}
			if (descEl) {
				caption = (descEl.textContent || '').trim();
			}
		}

		if (!title) {
			title = (img.getAttribute('alt') || '').trim();
		}

		return { title: title, caption: caption };
	}

	function syncTriggerAria(img) {
		var meta = extractMeta(img);
		var prefix = isEnglishPage() ? 'Enlarge image' : 'Perbesar gambar';
		img.setAttribute('aria-label', meta.title ? prefix + ': ' + meta.title : prefix);
	}

	function openLightbox(img) {
		var carousel = img.closest('[data-sad-gallery-carousel]');
		if (carousel && carousel.getAttribute('data-sad-just-dragged') === '1') {
			return;
		}

		var meta = extractMeta(img);
		activeTrigger = img;
		lightboxImg.src = img.currentSrc || img.src || '';
		lightboxImg.alt = meta.title;

		if (lightboxTitle) {
			lightboxTitle.textContent = meta.title;
		}
		if (lightboxDesc) {
			lightboxDesc.textContent = meta.caption;
			lightboxDesc.hidden = !meta.caption;
		}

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
})();
