import { createView } from './create-view';
import { initPins, initReveals, initImgFade } from '../utils/animations';
import { initScent } from '../utils/scent';
import { initHomeMotion } from '../utils/home';
import { initForms } from '../utils/forms';
import { initScuolaFilters } from '../utils/scuola';
import { initFatineVideos } from '../utils/fatine';

export default createView('scuola', [initPins, initScent, initReveals, initImgFade, initHomeMotion, initScuolaFilters, initForms, initFatineVideos]);
