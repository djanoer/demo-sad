/**
 * Sumber Air Dewa Demo — Accessible Image Lightbox & Themed Batch Viewer
 *
 * Handles two trigger modes:
 *  1. Themed gallery batch buttons ([data-sad-batch]): opens a floating viewer
 *     populated from the button's JSON batch payload with counter, bilingual
 *     per-photo titles/captions, prev/next buttons, Left/Right arrow keys, and
 *     pointer touch swipe.
 *  2. Product and promo preview images (img[data-sad-lightbox]): preserves
 *     scope-based grouping and live DOM caption extraction.
 */
(function () {
	'use strict';

	var BATCH_SWIPE_MIN_PX = 50;

	var lightbox = document.getElementById('sad-lightbox');
	var lightboxImg = document.getElementById('sad-lightbox-img');
	var lightboxTitle = document.getElementById('sad-lightbox-title');
	var lightboxDesc = document.getElementById('sad-lightbox-desc');
	var lightboxCounter = document.getElementById('sad-lightbox-counter');
	var lightboxStage = lightbox ? lightbox.querySelector('.sad-lightbox__stage') : null;
	var closeBtn = lightbox ? lightbox.querySelector('.sad-lightbox__close') : null;
	var prevBtn = lightbox ? lightbox.querySelector('[data-sad-lightbox-prev]') : null;
	var nextBtn = lightbox ? lightbox.querySelector('[data-sad-lightbox-next]') : null;

	if (!lightbox || !lightboxImg) {
		return;
	}

	var activeTrigger = null;
	var activeGroup = [];
	var activeIndex = -1;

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

	function resolveGroup(img) {
		var scope = img.closest('[data-sad-gallery-carousel], .sad-product-grid, .sad-promo-grid');
		if (!scope) {
			return [img];
		}
		var list = Array.prototype.slice.call(scope.querySelectorAll('img[data-sad-lightbox]'));
		return list.length ? list : [img];
	}

	function normalizeEntry(entry) {
		if (!entry) {
			return null;
		}
		if (entry.nodeType === 1) {
			var meta = extractMeta(entry);
			return {
				src: entry.currentSrc || entry.src || '',
				alt: meta.title,
				title: meta.title,
				caption: meta.caption
			};
		}
		var en = isEnglishPage();
		var title = en
			? (entry.title_en || entry.title_id || entry.alt || '')
			: (entry.title_id || entry.title_en || entry.alt || '');
		var caption = en
			? (entry.caption_en || entry.caption_id || '')
			: (entry.caption_id || entry.caption_en || '');
		return {
			src: entry.src || '',
			alt: entry.alt || title,
			title: title,
			caption: caption
		};
	}

	function renderCurrentItem() {
		var item = normalizeEntry(activeGroup[activeIndex]);
		if (!item) {
			return;
		}
		lightboxImg.src = item.src;
		lightboxImg.alt = item.alt;

		if (lightboxTitle) {
			lightboxTitle.textContent = item.title;
		}
		if (lightboxDesc) {
			lightboxDesc.textContent = item.caption;
			lightboxDesc.hidden = !item.caption;
		}

		var hasNav = activeGroup.length > 1;
		if (prevBtn) {
			prevBtn.hidden = !hasNav;
		}
		if (nextBtn) {
			nextBtn.hidden = !hasNav;
		}
		if (lightboxCounter) {
			lightboxCounter.textContent = hasNav ? (activeIndex + 1) + ' / ' + activeGroup.length : '';
			lightboxCounter.hidden = !hasNav;
		}
	}

	function showStep(delta) {
		if (activeGroup.length <= 1) {
			return;
		}
		activeIndex = (activeIndex + delta + activeGroup.length) % activeGroup.length;
		renderCurrentItem();
	}

	function openWithEntries(triggerEl, entries, startIndex) {
		if (!entries || !entries.length) {
			return;
		}
		activeTrigger = triggerEl;
		activeGroup = entries;
		activeIndex = Math.max(0, Math.min(entries.length - 1, startIndex || 0));

		renderCurrentItem();

		lightbox.hidden = false;
		document.body.classList.add('sad-lightbox-open');

		if (closeBtn) {
			closeBtn.focus();
		}
	}

	function openLightbox(img) {
		var carousel = img.closest('[data-sad-gallery-carousel]');
		if (carousel && carousel.getAttribute('data-sad-just-dragged') === '1') {
			return;
		}

		var group = resolveGroup(img);
		var idx = group.indexOf(img);
		if (idx < 0) {
			group = [img];
			idx = 0;
		}

		openWithEntries(img, group, idx);
	}

	function openBatch(btn) {
		var carousel = btn.closest('[data-sad-gallery-carousel]');
		if (carousel && carousel.getAttribute('data-sad-just-dragged') === '1') {
			return;
		}

		var raw = btn.getAttribute('data-sad-batch') || '';
		var parsed = null;
		try {
			parsed = JSON.parse(raw);
		} catch (e) {
			return;
		}

		if (!Array.isArray(parsed) || !parsed.length) {
			return;
		}

		openWithEntries(btn, parsed, 0);
	}

	function closeLightbox() {
		if (lightbox.hidden) {
			return;
		}
		lightbox.hidden = true;
		document.body.classList.remove('sad-lightbox-open');
		activeGroup = [];
		activeIndex = -1;

		if (activeTrigger) {
			activeTrigger.focus();
			activeTrigger = null;
		}
	}

	var batchButtons = document.querySelectorAll('[data-sad-batch]');
	batchButtons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			openBatch(btn);
		});
	});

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

	if (prevBtn) {
		prevBtn.addEventListener('click', function () {
			showStep(-1);
		});
	}

	if (nextBtn) {
		nextBtn.addEventListener('click', function () {
			showStep(1);
		});
	}

	// Touch / pointer horizontal swipe inside the viewer stage.
	if (lightboxStage) {
		var swipeStartX = 0;
		var swipeStartY = 0;
		var swipePointerId = null;

		lightboxStage.addEventListener('pointerdown', function (ev) {
			if (activeGroup.length <= 1) {
				return;
			}
			if (ev.target && ev.target.closest('button')) {
				return;
			}
			swipePointerId = ev.pointerId;
			swipeStartX = ev.clientX;
			swipeStartY = ev.clientY;
		});

		lightboxStage.addEventListener('pointerup', function (ev) {
			if (swipePointerId === null || ev.pointerId !== swipePointerId) {
				return;
			}
			swipePointerId = null;
			var dx = ev.clientX - swipeStartX;
			var dy = ev.clientY - swipeStartY;
			if (Math.abs(dx) >= BATCH_SWIPE_MIN_PX && Math.abs(dx) > Math.abs(dy)) {
				showStep(dx < 0 ? 1 : -1);
			}
		});

		lightboxStage.addEventListener('pointercancel', function () {
			swipePointerId = null;
		});
	}

	document.addEventListener('keydown', function (ev) {
		if (lightbox.hidden) {
			return;
		}
		if (ev.key === 'Escape') {
			ev.preventDefault();
			closeLightbox();
		} else if (ev.key === 'ArrowLeft') {
			ev.preventDefault();
			showStep(-1);
		} else if (ev.key === 'ArrowRight') {
			ev.preventDefault();
			showStep(1);
		}
	});
})();
