/**
 * Sumber Air Dewa Demo — Swipeable & Accessible Autoplay Gallery Carousel
 *
 * Enhances the Gallery section with:
 *  - Accessible 5-second autoplay (WCAG 2.2.2 Level A)
 *  - Real <button> Pause/Play control first in carousel tab order (no aria-pressed;
 *    bilingual label switches dynamically between Pause and Resume states)
 *  - Two distinct pause modes:
 *      * Interaction pause (hover, touch, keyboard focus, open lightbox):
 *        automatically resumes AUTOPLAY_RESUME_MS (5s) after interaction ends
 *      * Explicit pause (Pause button, prev/next arrows, dots, arrow keys):
 *        stays paused indefinitely until the user explicitly presses Play
 *  - No autoplay at all under prefers-reduced-motion: reduce
 *  - Touch swipe + mouse drag scrolling, arrow buttons, dot indicators, and
 *    keyboard Left/Right navigation
 */
(function () {
	'use strict';

	var DEFAULT_AUTOPLAY_MS = 5000;
	var AUTOPLAY_RESUME_MS = 5000;

	function initGalleryCarousels() {
		var carousels = document.querySelectorAll('[data-sad-gallery-carousel]');
		if (!carousels.length) {
			return;
		}

		var cfg = window.SAD_CONFIG || {};
		var parsedMs = Number(cfg.galleryAutoplayMs);
		var AUTOPLAY_MS = parsedMs > 0 ? parsedMs : DEFAULT_AUTOPLAY_MS;

		var reducedMotionQuery = window.matchMedia
			? window.matchMedia('(prefers-reduced-motion: reduce)')
			: null;

		function prefersReducedMotion() {
			return !!(reducedMotionQuery && reducedMotionQuery.matches);
		}

		function isLightboxOpen() {
			var lightbox = document.getElementById('sad-lightbox');
			return !!(lightbox && !lightbox.hidden);
		}

		carousels.forEach(function (carousel) {
			if (carousel.getAttribute('data-sad-carousel-init') === '1') {
				return;
			}
			carousel.setAttribute('data-sad-carousel-init', '1');

			var viewport = carousel.querySelector('[data-sad-carousel-viewport]');
			var slides = Array.prototype.slice.call(
				carousel.querySelectorAll('[data-sad-carousel-slide]')
			);
			var prevBtn = carousel.querySelector('[data-sad-carousel-prev]');
			var nextBtn = carousel.querySelector('[data-sad-carousel-next]');
			var dots = Array.prototype.slice.call(
				carousel.querySelectorAll('[data-sad-carousel-dot]')
			);
			var counterEl = carousel.querySelector('[data-sad-carousel-counter]');
			var autoplayBtn = carousel.querySelector('[data-sad-carousel-autoplay]');
			var pauseLabel = carousel.querySelector('[data-sad-autoplay-pause-label]');
			var resumeLabel = carousel.querySelector('[data-sad-autoplay-resume-label]');
			var autoplayIcon = carousel.querySelector('[data-sad-autoplay-icon]');
			var controlsBar = carousel.querySelector('.sad-carousel__controls');

			if (!viewport || !slides.length) {
				return;
			}

			var activeIndex = 0;
			var scrollTimer = null;
			var isSyncingProgrammatically = false;
			var autoplayTimer = null;
			var resumeTimer = null;
			var autoplayEnabled = false;
			var isPlaying = false;
			var isInteractionPaused = false;
			var pointerDownOnToggle = false;
			var isPointerInsideGallery = false;
			var isTouchActive = false;
			var isDragging = false;

			function isOnAutoplayBtn(target) {
				return !!(autoplayBtn && target && (target === autoplayBtn || autoplayBtn.contains(target)));
			}

			function getScrollBehavior() {
				return prefersReducedMotion() ? 'auto' : 'smooth';
			}

			function getMaxScrollLeft() {
				return Math.max(0, viewport.scrollWidth - viewport.clientWidth);
			}

			function updateUI(index) {
				activeIndex = Math.max(0, Math.min(slides.length - 1, index));

				dots.forEach(function (dot, i) {
					var isCurrent = i === activeIndex;
					dot.classList.toggle('is-active', isCurrent);
					dot.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
					dot.setAttribute('aria-current', isCurrent ? 'true' : 'false');
				});

				slides.forEach(function (slide, i) {
					slide.classList.toggle('is-active-slide', i === activeIndex);
				});

				if (counterEl) {
					counterEl.textContent = (activeIndex + 1) + ' / ' + slides.length;
				}

				if (prevBtn) {
					prevBtn.disabled = activeIndex <= 0;
				}
				if (nextBtn) {
					nextBtn.disabled = activeIndex >= slides.length - 1;
				}
			}

			function goToSlide(index) {
				var clamped = Math.max(0, Math.min(slides.length - 1, index));
				var targetSlide = slides[clamped];
				if (!targetSlide) {
					return;
				}

				updateUI(clamped);

				var targetLeft = Math.min(targetSlide.offsetLeft, getMaxScrollLeft());
				isSyncingProgrammatically = true;
				viewport.scrollTo({
					left: targetLeft,
					behavior: getScrollBehavior()
				});

				window.clearTimeout(scrollTimer);
				scrollTimer = window.setTimeout(function () {
					isSyncingProgrammatically = false;
				}, 350);
			}

			function findClosestByOffset(scrollPos) {
				var nearest = 0;
				var minDiff = Infinity;
				slides.forEach(function (slide, i) {
					var diff = Math.abs(slide.offsetLeft - scrollPos);
					if (diff < minDiff) {
						minDiff = diff;
						nearest = i;
					}
				});
				return nearest;
			}

			function findNearestSlideIndex() {
				var currentLeft = viewport.scrollLeft;
				var maxLeft = getMaxScrollLeft();
				if (maxLeft > 0 && currentLeft >= maxLeft - 4) {
					return activeIndex >= slides.length - 1 ? slides.length - 1 : findClosestByOffset(currentLeft);
				}
				return findClosestByOffset(currentLeft);
			}

			/* -----------------------------------------------------------------
			 * Accessible Autoplay (WCAG 2.2.2 Level A)
			 * Separates explicit user intent (autoplayEnabled) from transient
			 * interaction pauses (hover/touch/focus/lightbox) so the Pause/Play
			 * button always reflects the user's explicit choice.
			 * -------------------------------------------------------------- */
			function syncAutoplayButton() {
				var showPauseAction = autoplayEnabled && !prefersReducedMotion();
				carousel.setAttribute('data-sad-autoplay-enabled', showPauseAction ? 'true' : 'false');
				carousel.setAttribute('data-sad-autoplay-state', isPlaying ? 'playing' : 'paused');
				if (!autoplayBtn) {
					return;
				}
				if (pauseLabel) {
					pauseLabel.hidden = !showPauseAction;
				}
				if (resumeLabel) {
					resumeLabel.hidden = showPauseAction;
				}
				if (autoplayIcon) {
					autoplayIcon.innerHTML = showPauseAction ? '&#10074;&#10074;' : '&#9654;';
				}
				autoplayBtn.disabled = prefersReducedMotion();
			}

			function clearResumeTimer() {
				if (resumeTimer) {
					window.clearTimeout(resumeTimer);
					resumeTimer = null;
				}
			}

			function stopAutoplayInterval() {
				if (autoplayTimer) {
					window.clearInterval(autoplayTimer);
					autoplayTimer = null;
				}
				isPlaying = false;
				syncAutoplayButton();
			}

			function startAutoplayInterval() {
				clearResumeTimer();
				if (prefersReducedMotion() || slides.length < 2 || !autoplayEnabled) {
					stopAutoplayInterval();
					return;
				}
				if (autoplayTimer) {
					window.clearInterval(autoplayTimer);
				}
				isInteractionPaused = false;
				isPlaying = true;
				syncAutoplayButton();

				autoplayTimer = window.setInterval(function () {
					if (isLightboxOpen()) {
						pauseForInteraction();
						return;
					}
					var nextIdx = (activeIndex + 1) % slides.length;
					goToSlide(nextIdx);
				}, AUTOPLAY_MS);
			}

			function pauseExplicitly() {
				clearResumeTimer();
				autoplayEnabled = false;
				isInteractionPaused = false;
				stopAutoplayInterval();
			}

			function pauseForInteraction() {
				clearResumeTimer();
				if (!autoplayEnabled) {
					return;
				}
				isInteractionPaused = true;
				if (isPlaying) {
					stopAutoplayInterval();
				}
			}

			function hasActiveCarouselFocus() {
				var active = document.activeElement;
				return !!(active && active !== document.body && carousel.contains(active));
			}

			function scheduleAutoResume() {
				clearResumeTimer();
				if (!autoplayEnabled || !isInteractionPaused || isPlaying || prefersReducedMotion()) {
					return;
				}
				if (isLightboxOpen() || isPointerInsideGallery || isTouchActive || isDragging || hasActiveCarouselFocus()) {
					return;
				}
				resumeTimer = window.setTimeout(function () {
					resumeTimer = null;
					if (!autoplayEnabled || isPlaying || prefersReducedMotion()) {
						return;
					}
					if (isLightboxOpen() || isPointerInsideGallery || isTouchActive || isDragging || hasActiveCarouselFocus()) {
						return;
					}
					startAutoplayInterval();
				}, AUTOPLAY_RESUME_MS);
			}

			function startAutoplay() {
				clearResumeTimer();
				if (prefersReducedMotion() || slides.length < 2) {
					autoplayEnabled = false;
					isInteractionPaused = false;
					stopAutoplayInterval();
					return;
				}
				autoplayEnabled = true;
				startAutoplayInterval();
			}

			// Observe lightbox close so an interaction pause resumes cleanly once closed.
			var lightboxEl = document.getElementById('sad-lightbox');
			if (lightboxEl && 'MutationObserver' in window) {
				var lbObserver = new MutationObserver(function () {
					if (isLightboxOpen()) {
						clearResumeTimer();
						if (autoplayEnabled) {
							pauseForInteraction();
						}
					} else if (autoplayEnabled && isInteractionPaused) {
						scheduleAutoResume();
					}
				});
				lbObserver.observe(lightboxEl, { attributes: true, attributeFilter: ['hidden'] });
			}

			if (autoplayBtn) {
				var markTogglePointerDown = function () {
					pointerDownOnToggle = true;
				};
				autoplayBtn.addEventListener('pointerdown', markTogglePointerDown);
				autoplayBtn.addEventListener('mousedown', markTogglePointerDown);

				var clearTogglePointerDown = function () {
					pointerDownOnToggle = false;
				};
				window.addEventListener('pointerup', clearTogglePointerDown);
				window.addEventListener('mouseup', clearTogglePointerDown);

				autoplayBtn.addEventListener('click', function () {
					pointerDownOnToggle = false;
					if (autoplayEnabled) {
						pauseExplicitly();
					} else {
						startAutoplay();
					}
				});
			}

			// Hover over the gallery pauses autoplay and auto-resumes AUTOPLAY_RESUME_MS after leave.
			function handleGalleryHover(ev) {
				if (ev && ev.pointerType === 'touch') {
					return;
				}
				if (isOnAutoplayBtn(ev.target)) {
					return;
				}
				isPointerInsideGallery = true;
				clearResumeTimer();
				if (autoplayEnabled) {
					pauseForInteraction();
				}
			}

			function handleGalleryMove(ev) {
				if (ev && ev.pointerType === 'touch') {
					return;
				}
				if (isPointerInsideGallery || isOnAutoplayBtn(ev.target)) {
					return;
				}
				isPointerInsideGallery = true;
				clearResumeTimer();
				if (autoplayEnabled) {
					pauseForInteraction();
				}
			}

			function handleGalleryLeave(ev) {
				if (ev && ev.pointerType === 'touch') {
					return;
				}
				isPointerInsideGallery = false;
				scheduleAutoResume();
			}

			carousel.addEventListener('pointerenter', handleGalleryHover);
			carousel.addEventListener('mouseenter', handleGalleryHover);
			carousel.addEventListener('pointermove', handleGalleryMove, { passive: true });
			carousel.addEventListener('pointerleave', handleGalleryLeave);
			carousel.addEventListener('mouseleave', handleGalleryLeave);

			viewport.addEventListener('pointerenter', handleGalleryHover);
			viewport.addEventListener('mouseenter', handleGalleryHover);
			if (controlsBar) {
				controlsBar.addEventListener('pointerenter', handleGalleryHover);
				controlsBar.addEventListener('mouseenter', handleGalleryHover);
			}

			// Keyboard focus entering the carousel pauses autoplay; leaving auto-resumes.
			carousel.addEventListener('focusin', function (ev) {
				if (isOnAutoplayBtn(ev.target) && pointerDownOnToggle) {
					return;
				}
				clearResumeTimer();
				if (autoplayEnabled) {
					pauseForInteraction();
				}
			});

			carousel.addEventListener('focusout', function (ev) {
				if (ev.relatedTarget && carousel.contains(ev.relatedTarget)) {
					return;
				}
				window.setTimeout(function () {
					if (!hasActiveCarouselFocus()) {
						scheduleAutoResume();
					}
				}, 0);
			});

			// Respect dynamic changes to prefers-reduced-motion.
			if (reducedMotionQuery && typeof reducedMotionQuery.addEventListener === 'function') {
				reducedMotionQuery.addEventListener('change', function () {
					if (prefersReducedMotion()) {
						clearResumeTimer();
						autoplayEnabled = false;
						isInteractionPaused = false;
						stopAutoplayInterval();
					} else {
						syncAutoplayButton();
					}
				});
			}

			/* -----------------------------------------------------------------
			 * Controls, Keyboard & Drag Interactions
			 * Explicit manual controls pause indefinitely until Play is pressed.
			 * -------------------------------------------------------------- */
			if (prevBtn) {
				prevBtn.addEventListener('click', function () {
					pauseExplicitly();
					goToSlide(activeIndex - 1);
				});
			}

			if (nextBtn) {
				nextBtn.addEventListener('click', function () {
					pauseExplicitly();
					goToSlide(activeIndex + 1);
				});
			}

			dots.forEach(function (dot, i) {
				dot.addEventListener('click', function () {
					pauseExplicitly();
					goToSlide(i);
				});
			});

			carousel.addEventListener('keydown', function (ev) {
				if (isLightboxOpen()) {
					return;
				}
				if (ev.key === 'ArrowLeft') {
					ev.preventDefault();
					pauseExplicitly();
					goToSlide(activeIndex - 1);
				} else if (ev.key === 'ArrowRight') {
					ev.preventDefault();
					pauseExplicitly();
					goToSlide(activeIndex + 1);
				}
			});

			var rafPending = false;
			viewport.addEventListener(
				'scroll',
				function () {
					if (isSyncingProgrammatically || rafPending) {
						return;
					}
					rafPending = true;
					window.requestAnimationFrame(function () {
						rafPending = false;
						updateUI(findNearestSlideIndex());
					});
				},
				{ passive: true }
			);

			// Touch interaction pauses autoplay and auto-resumes AUTOPLAY_RESUME_MS after touchend.
			function handleTouchStart(ev) {
				if (isOnAutoplayBtn(ev && ev.target)) {
					return;
				}
				isTouchActive = true;
				clearResumeTimer();
				if (autoplayEnabled) {
					pauseForInteraction();
				}
			}

			function handleTouchEnd() {
				isTouchActive = false;
				isPointerInsideGallery = false;
				scheduleAutoResume();
			}

			carousel.addEventListener('touchstart', handleTouchStart, { passive: true });
			carousel.addEventListener('touchend', handleTouchEnd, { passive: true });
			carousel.addEventListener('touchcancel', handleTouchEnd, { passive: true });

			// Mouse drag support (coordinates with lightbox.js to prevent accidental clicks).
			var hasDragged = false;
			var startX = 0;
			var startScrollLeft = 0;
			var dragClearTimer = null;

			viewport.addEventListener('mousedown', function (ev) {
				if (ev.button !== 0) {
					return;
				}
				if (isPlaying) {
					pauseForInteraction();
				}
				isDragging = true;
				hasDragged = false;
				startX = ev.clientX;
				startScrollLeft = viewport.scrollLeft;
				viewport.classList.add('is-dragging');
			});

			window.addEventListener('mousemove', function (ev) {
				if (!isDragging) {
					return;
				}
				var deltaX = ev.clientX - startX;
				if (Math.abs(deltaX) > 6) {
					hasDragged = true;
				}
				if (hasDragged) {
					ev.preventDefault();
					viewport.scrollLeft = startScrollLeft - deltaX;
				}
			});

			function finishDrag() {
				if (!isDragging) {
					return;
				}
				isDragging = false;
				viewport.classList.remove('is-dragging');

				if (hasDragged) {
					carousel.setAttribute('data-sad-just-dragged', '1');
					window.clearTimeout(dragClearTimer);
					dragClearTimer = window.setTimeout(function () {
						carousel.removeAttribute('data-sad-just-dragged');
					}, 220);

					goToSlide(findClosestByOffset(viewport.scrollLeft));
				}

				if (!isPointerInsideGallery) {
					scheduleAutoResume();
				}
			}

			window.addEventListener('mouseup', finishDrag);
			viewport.addEventListener('mouseleave', finishDrag);

			window.addEventListener('resize', function () {
				updateUI(activeIndex);
			});

			carousel.classList.add('is-carousel-ready');
			updateUI(0);

			if (prefersReducedMotion()) {
				stopAutoplayInterval();
			} else {
				startAutoplay();
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', initGalleryCarousels);
	} else {
		initGalleryCarousels();
	}
})();
