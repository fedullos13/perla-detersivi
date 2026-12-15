import { createView } from './create-view';
import { initReveals, initImgFade } from '../utils/animations';
import { initScent } from '../utils/scent';
import { initHomeMotion } from '../utils/home';

export default createView('storia', [initScent, initReveals, initImgFade, initHomeMotion]);
