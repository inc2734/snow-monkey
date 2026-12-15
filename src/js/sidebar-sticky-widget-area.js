import '@inc2734/dispatch-custom-resize-event';
import { getStyle, setStyle, getScrollOffset } from './module/_helper';

const apply = ( target ) => {
	let offset;

	const setTopMargin = () => {
		const prev = target.previousElementSibling;
		const measurement = ( () => {
			if ( prev ) {
				const rect = prev.getBoundingClientRect();
				return rect.y + rect.height;
			}
			return target.parentNode.getBoundingClientRect().y;
		} )();

		measurement <= offset && setStyle( target, 'top', `${ offset }px` );
	};

	const init = () => {
		if ( 'sticky' === getStyle( target, 'position' ) ) {
			offset = getScrollOffset( { forceDropNav: true } );
			window.addEventListener( 'scroll', setTopMargin, false );
			setTopMargin();
			return;
		}

		window.removeEventListener( 'scroll', setTopMargin, false );
		setStyle( target, 'top', '' );
	};

	init();
	window.addEventListener( 'resize:width', init, false );
};

document.addEventListener(
	'DOMContentLoaded',
	() => {
		const target = document.querySelector( '.l-sidebar-sticky-widget-area' );
		if ( ! target ) {
			return;
		}

		apply( target );
	},
	false
);
