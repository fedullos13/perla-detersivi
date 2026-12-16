import { createView } from './create-view';
import { initPins, initReveals, initCountTo, initImgFade } from '../utils/animations';
import { initScent } from '../utils/scent';
import { initHeroSlider } from '../utils/hero';
import { initCatTrack, initHomeMotion, initDemoForms } from '../utils/home';
import { initForms } from '../utils/forms';
import { initFatineVideos } from '../utils/fatine';

export default createView('home', [
	initPins,
	initScent,
	initHeroSlider,
	initReveals,
	initCountTo,
	initImgFade,
	initCatTrack,
	initHomeMotion,
	initDemoForms,
	initForms,
	initFatineVideos,
]);
