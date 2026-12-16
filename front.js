(() => {
	'use strict';
	const reduced = matchMedia('(prefers-reduced-motion: reduce)');
	const initialized = new WeakSet();
	function initialize(root) {
		if (initialized.has(root)) return;
		initialized.add(root);
		const input = root.querySelector('.hibe-ba-range');
		const toggle = root.querySelector('.hibe-ba-play');
		const vertical = root.classList.contains('hibe-ba-vertical');
		const start = input.valueAsNumber;
		let playing = !reduced.matches && (Boolean(toggle) || root.dataset.intro === '1');
		let original = start;
		let frame, began, observer;
		let visible = true;
		function paint(value) {
			input.value = Math.max(0, Math.min(100, Math.round(value)));
			const percent = input.valueAsNumber;
			root.style.setProperty('--ba-pos', percent + '%');
			input.setAttribute('aria-valuetext', input.dataset.before + ' ' + percent + '%, ' + input.dataset.after + ' ' + (100 - percent) + '%');
		}
		function animate(now) {
			if (!root.isConnected) {
				observer?.disconnect();
				return;
			}
			began ??= now;
			const elapsed = now - began;
			const fraction = Math.min(1, elapsed / (toggle ? 6000 : 1500));
			// Start at the chosen position, sweep in both directions and land there again.
			const arc = Math.sin(fraction * 2 * Math.PI);
			paint(original + arc * (arc > 0 ? 100 - original : original) * .78);
			if (fraction === 1) {
				if (!toggle) playing = false;
				began = null;
			}
			if (playing && visible) frame = requestAnimationFrame(animate);
		}
		function sync() {
			cancelAnimationFrame(frame);
			if (toggle) {
				toggle.hidden = false;
				toggle.textContent = playing ? toggle.dataset.pause : toggle.dataset.play;
			}
			if (playing && visible) frame = requestAnimationFrame(animate);
		}
		function stop() {
			if (!playing) return;
			playing = false;
			sync();
		}
		toggle?.addEventListener('click', () => {
			playing = !playing;
			original = input.valueAsNumber;
			began = null;
			sync();
		});
		// Do not move the announced value while a keyboard user explores this control.
		input.addEventListener('focus', stop);
		input.addEventListener('pointerdown', stop);
		input.addEventListener('keydown', stop);
		input.addEventListener('input', () => { stop(); paint(input.valueAsNumber); });
		if (root.dataset.hover === '1') {
			input.addEventListener('pointermove', event => {
				if (event.pointerType !== 'mouse' || event.buttons) return;
				stop();
				const box = input.getBoundingClientRect();
				paint(100 * (vertical ? (event.clientY - box.top) / box.height : (event.clientX - box.left) / box.width));
			});
		}
		if ((playing || toggle) && 'IntersectionObserver' in window) {
			observer = new IntersectionObserver(([entry]) => {
				visible = entry.isIntersecting;
				if (!root.isConnected) observer.disconnect();
				sync();
			});
			observer.observe(root);
		}
		paint(start);
		input.disabled = false;
		sync();
	}
	const scan = () => document.querySelectorAll('.hibe-ba').forEach(initialize);
	reduced.addEventListener('change', () => {
		if (reduced.matches) document.querySelectorAll('.hibe-ba-range').forEach(input => input.dispatchEvent(new Event('input')));
	});
	document.addEventListener('hibe:preview', scan);
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scan);
	else scan();
})();
