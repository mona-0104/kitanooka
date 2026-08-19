document.addEventListener('DOMContentLoaded', () => {
	const sliders = document.querySelectorAll('[data-hero-slider]');

	if (!sliders.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	sliders.forEach((slider) => {
		const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));

		if (slides.length < 2) {
			return;
		}

		let currentIndex = 0;

		window.setInterval(() => {
			slides[currentIndex].classList.remove('is-active');
			slides[currentIndex].setAttribute('aria-hidden', 'true');
			currentIndex = (currentIndex + 1) % slides.length;
			slides[currentIndex].classList.add('is-active');
			slides[currentIndex].removeAttribute('aria-hidden');
		}, 5000);
	});
});
