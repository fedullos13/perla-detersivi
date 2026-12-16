/**
 * Video della community Fatine del Pulito: partono muti quando sono sullo schermo
 * (non con "riduci movimento"), si fermano quando escono. Ogni video ha play/pausa e audio;
 * un solo video alla volta con l'audio.
 *
 * @param {Element} scope
 */
export function initFatineVideos(scope) {
	const videos = [...scope.querySelectorAll('[data-fatine-video]')];
	if (!videos.length) {
		return () => {};
	}

	const auto = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const state = new Map(videos.map((video) => [video, { visible: false, userPaused: !auto }]));
	const control = (video, name) => video.closest('[data-fatine-item]')?.querySelector(`[data-video-${name}]`);

	const sync = (video) => {
		control(video, 'play')?.setAttribute('aria-pressed', String(!video.paused));
		control(video, 'audio')?.setAttribute('aria-pressed', String(!video.muted));
	};

	const play = (video) => {
		const promise = video.play();
		if (promise) {
			promise.catch(() => sync(video));
		}
	};

	const onMedia = (event) => sync(event.target);

	const observer = new IntersectionObserver(
		(entries) => {
			entries.forEach((entry) => {
				const item = state.get(entry.target);
				item.visible = entry.isIntersecting;
				if (item.visible && !item.userPaused) {
					play(entry.target);
				} else if (!item.visible) {
					entry.target.pause();
				}
			});
		},
		{ threshold: 0.5 }
	);

	const onClick = (event) => {
		const button = event.target.closest('[data-video-play], [data-video-audio]');
		const video = button?.closest('[data-fatine-item]')?.querySelector('[data-fatine-video]');
		if (!video || !state.has(video)) {
			return;
		}
		const item = state.get(video);

		if (button.hasAttribute('data-video-play')) {
			item.userPaused = !video.paused;
			if (video.paused) {
				play(video);
			} else {
				video.pause();
			}
			return;
		}

		if (video.muted) {
			videos.forEach((other) => {
				if (other !== video && !other.muted) {
					other.muted = true;
					sync(other);
				}
			});
			video.muted = false;
			item.userPaused = false;
			play(video);
		} else {
			video.muted = true;
		}
		sync(video);
	};

	videos.forEach((video) => {
		video.addEventListener('play', onMedia);
		video.addEventListener('pause', onMedia);
		observer.observe(video);
		sync(video);
	});
	scope.addEventListener('click', onClick);

	return () => {
		observer.disconnect();
		scope.removeEventListener('click', onClick);
		videos.forEach((video) => {
			video.pause();
			video.removeEventListener('play', onMedia);
			video.removeEventListener('pause', onMedia);
		});
	};
}
