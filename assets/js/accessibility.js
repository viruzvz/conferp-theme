/**
 * CONFERP Accessibility
 *
 * Global accessibility controls shared across
 * CONFERP and CONRERP websites.
 *
 * Supports multiple accessibility control instances,
 * including:
 *
 * - Global Utility Bar
 * - Global Accessibility Sticky
 */

document.addEventListener('DOMContentLoaded', () => {

	'use strict';


	const html = document.documentElement;


	// ======================================================
	// Settings
	// ======================================================

	const STORAGE = {
		contrast: 'conferp_accessibility_contrast',
		fontSize: 'conferp_accessibility_font_size'
	};

	const FONT_MIN = 90;
	const FONT_MAX = 120;
	const FONT_STEP = 10;
	const FONT_DEFAULT = 100;


	// ======================================================
	// Controls
	// ======================================================

	const contrastButtons = document.querySelectorAll(
		'[data-conferp-contrast]'
	);

	const fontIncreaseButtons = document.querySelectorAll(
		'[data-conferp-font-increase]'
	);

	const fontDecreaseButtons = document.querySelectorAll(
		'[data-conferp-font-decrease]'
	);


	// ======================================================
	// Contrast
	// ======================================================

	/**
	 * Synchronize the state of every contrast control.
	 */
	const updateContrastButtons = (enabled) => {

		contrastButtons.forEach((button) => {

			button.setAttribute(
				'aria-pressed',
				enabled ? 'true' : 'false'
			);

		});

	};


	/**
	 * Apply or remove high contrast mode.
	 */
	const applyContrast = (enabled) => {

		html.classList.toggle(
			'conferp-high-contrast',
			enabled
		);

		updateContrastButtons(enabled);

	};


	/**
	 * Attach the contrast behavior to every control.
	 */
	contrastButtons.forEach((button) => {

		button.addEventListener('click', () => {

			const enabled = !html.classList.contains(
				'conferp-high-contrast'
			);

			applyContrast(enabled);

			localStorage.setItem(
				STORAGE.contrast,
				enabled ? '1' : '0'
			);

		});

	});


	// ======================================================
	// Font size
	// ======================================================

	// Capture original inline declarations so 100% restores the exact design.
	const fontOverrides = new Map();
	const fontProperties = ['font-size', 'line-height'];
	const excludedFonts = '[vw], [vw] *, #wpadminbar, #wpadminbar *, svg, svg *, i, .dashicons, .elementor-icon, .elementor-icon *, .screen-reader-text, script, style, template, noscript, iframe, canvas';
	let fontFrame = 0;
	let printing = false;

	const restoreFontOverrides = () => {
		fontOverrides.forEach((properties, element) => {
			properties.forEach(([property, value, priority]) => {
				if (value) element.style.setProperty(property, value, priority);
				else element.style.removeProperty(property);
			});
		});
		fontOverrides.clear();
	};

	const refreshFontScale = () => {
		fontFrame = 0;
		restoreFontOverrides();
		const scale = printing ? 1 : getCurrentFontSize() / 100;
		// Measure at 100%, before writing any scaled values. This avoids
		// compounding inherited em/rem sizes or previously applied values.
		html.style.setProperty('--conferp-font-scale', '1');
		if (scale === 1) return;
		const measurements = [];
		for (const element of document.body.querySelectorAll('*')) {
			if (!(element instanceof HTMLElement) || element.matches(excludedFonts)) continue;
			const computed = getComputedStyle(element);
			const size = parseFloat(computed.fontSize);
			if (!Number.isFinite(size) || size <= 0) continue;
			const line = computed.lineHeight;
			measurements.push([element, size, line]);
		}
		// Keep the existing root scale for rem-based spacing, but normalize
		// each text size against its original computed value exactly once.
		html.style.setProperty('--conferp-font-scale', String(scale));
		for (const [element, size, line] of measurements) {
			fontOverrides.set(element, fontProperties.map(property => [
				property, element.style.getPropertyValue(property), element.style.getPropertyPriority(property)
			]));
			element.style.setProperty('font-size', `${size * scale}px`, 'important');
			if (line.endsWith('px')) element.style.setProperty('line-height', `${parseFloat(line) * scale}px`, 'important');
		}
	};

	const scheduleFontRefresh = () => {
		if (printing || getCurrentFontSize() === FONT_DEFAULT || fontFrame) return;
		fontFrame = requestAnimationFrame(refreshFontScale);
	};


	/**
	 * Apply the global font scale.
	 */
	const applyFontSize = (size) => {

		const normalizedSize = Math.min(
			FONT_MAX,
			Math.max(FONT_MIN, size)
		);

		html.style.setProperty(
			'--conferp-font-scale',
			`${normalizedSize / 100}`
		);

		html.dataset.conferpFontSize = normalizedSize;
		refreshFontScale();

	};


	/**
	 * Get the currently applied font size.
	 */
	const getCurrentFontSize = () => {

		const current = parseInt(
			html.dataset.conferpFontSize,
			10
		);

		return Number.isNaN(current)
			? FONT_DEFAULT
			: current;

	};


	/**
	 * Increase font size.
	 *
	 * Every A+ control on the page uses
	 * the same global font scale.
	 */
	fontIncreaseButtons.forEach((button) => {

		button.addEventListener('click', () => {

			const current = getCurrentFontSize();

			const next = Math.min(
				current + FONT_STEP,
				FONT_MAX
			);

			applyFontSize(next);

			localStorage.setItem(
				STORAGE.fontSize,
				next.toString()
			);

		});

	});


	/**
	 * Decrease font size.
	 *
	 * Every A- control on the page uses
	 * the same global font scale.
	 */
	fontDecreaseButtons.forEach((button) => {

		button.addEventListener('click', () => {

			const current = getCurrentFontSize();

			const next = Math.max(
				current - FONT_STEP,
				FONT_MIN
			);

			applyFontSize(next);

			localStorage.setItem(
				STORAGE.fontSize,
				next.toString()
			);

		});

	});


	// ======================================================
	// Restore preferences
	// ======================================================

	const storedContrast = localStorage.getItem(
		STORAGE.contrast
	);


	/**
	 * Always explicitly restore the contrast state.
	 *
	 * This also synchronizes aria-pressed across
	 * Utility Bar and Accessibility Sticky.
	 */
	applyContrast(
		storedContrast === '1'
	);


	const storedFontSize = parseInt(
		localStorage.getItem(STORAGE.fontSize),
		10
	);


	applyFontSize(
		Number.isNaN(storedFontSize)
			? FONT_DEFAULT
			: storedFontSize
	);

	// Recalculate responsive typography and newly inserted Elementor content.
	window.addEventListener('resize', scheduleFontRefresh);
	window.addEventListener('load', scheduleFontRefresh);
	if (document.fonts) document.fonts.ready.then(scheduleFontRefresh);
	new MutationObserver(scheduleFontRefresh).observe(document.body, { childList: true, subtree: true });
	window.addEventListener('beforeprint', () => {
		printing = true;
		if (fontFrame) cancelAnimationFrame(fontFrame);
		refreshFontScale();
	});
	window.addEventListener('afterprint', () => {
		printing = false;
		refreshFontScale();
	});

});