import { createView } from './create-view';
import { initReveals, initImgFade } from '../utils/animations';
import { initScent } from '../utils/scent';

export default createView('kit', [initScent, initReveals, initImgFade]);
