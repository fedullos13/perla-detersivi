import { createView } from './create-view';
import { initPins, initReveals, initImgFade } from '../utils/animations';
import { initScent } from '../utils/scent';
import { initProduct } from '../utils/product';
import { initForms } from '../utils/forms';

export default createView('negozio', [initPins, initScent, initReveals, initImgFade, initProduct, initForms]);
