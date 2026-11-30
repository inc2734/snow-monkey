import { SmoothScroll } from '@inc2734/smooth-scroll';
import { getScrollOffset, getStyle } from './module/_helper';

const contentsOutlineLinkSelector = '.wpco a[href^="#"]';

class ThemeSmoothScroll extends SmoothScroll {
	apply( link ) {
		if ( ! link.matches( contentsOutlineLinkSelector ) ) {
			super.apply( link );
			return;
		}

		link.addEventListener( 'click', ( event ) => {
			if ( link.href.split( '#' )[ 0 ] !== window.location.href.split( '#' )[ 0 ] ) {
				return;
			}

			const target = document.getElementById( decodeURI( link.hash.slice( 1 ) ) );
			if ( target?.matches( 'h1, h2, h3, h4, h5, h6, [role="heading"]' ) && target.closest( '.wp-block-tab-panel[hidden]' ) ) {
				// Native fragment navigation uses the existing scroll padding as well as the heading's scroll margin.
				const scrollPaddingTop = getStyle( document.documentElement, 'scroll-padding-top' );
				const offset = getScrollOffset() - ( scrollPaddingTop.endsWith( 'px' ) ? parseFloat( scrollPaddingTop ) : 0 );
				if ( offset > parseFloat( getStyle( target, 'scroll-margin-top' ) ) ) {
					target.style.scrollMarginTop = `${ offset }px`;
				}
				return;
			}

			event.preventDefault();
			this.handleClick( event );
		} );
	}
}

window.addEventListener(
	'load',
	() => {
		[ '.c-page-top a[href^="#"]', contentsOutlineLinkSelector, '.u-smooth-scroll[href*="#"]', '.u-smooth-scroll a[href*="#"]' ].forEach( ( selector ) => {
			new ThemeSmoothScroll( {
				selector,
				offset: () => getScrollOffset(),
			} );
		} );
	},
	false
);
