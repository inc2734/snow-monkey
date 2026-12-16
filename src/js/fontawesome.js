import { library, dom } from '@fortawesome/fontawesome-svg-core';
import icons from './fontawesome-icons.mjs';

library.add( ...icons );
dom.watch();
