import '../../vendor/inc2734/wp-basis/src/assets/packages/sass-basis/src/js/basis';

import { scrollChecker } from './module/_scroll-checker';

import { getHeader, getDropNavWrapper, getHtml, getStyle, getTargetOffsetTop, maybeLeftHeaderLayout } from './module/_helper';

document.addEventListener(
	'DOMContentLoaded',
	() => {
		const html = getHtml();
		scrollChecker( html );

		const hash = window.location.hash;
		if ( ! hash || '#body' === hash ) {
			return;
		}

		const header = getHeader();
		if ( ! header ) {
			return;
		}

		if ( header.offsetWidth < html.offsetWidth ) {
			return;
		}

		const maxRetryCount = 20;
		let retryCount = 0;

		const showHeaderWithScroll = () => {
			window.removeEventListener( 'scroll', showHeaderWithScroll, false );
			header.removeAttribute( 'aria-hidden' );
		};

		const hideHeaderWithLocationHash = () => {
			const pageYOffset = Math.floor( window.pageYOffset ) + parseFloat( getStyle( getHtml(), 'margin-top' ) ) ?? 0;
			if ( ! pageYOffset && ++retryCount < maxRetryCount ) {
				requestAnimationFrame( hideHeaderWithLocationHash );
			}

			const dropNav = getDropNavWrapper();
			const headerCssPosition = getStyle( header, 'position' );
			const isNormalHeaderPosition = 'absolute' !== headerCssPosition && 'sticky' !== headerCssPosition && 'fixed' !== headerCssPosition && ! dropNav;

			if ( isNormalHeaderPosition ) {
				window.removeEventListener( 'scroll', hideHeaderWithLocationHash, false );
				header.removeAttribute( 'aria-hidden' );
				return;
			}

			header.setAttribute( 'aria-hidden', 'true' );

			let targetOffsetTop = getTargetOffsetTop();
			if ( false !== targetOffsetTop ) {
				targetOffsetTop = Math.floor( targetOffsetTop );
				const headerOffsetBottom = Math.floor( header.getBoundingClientRect().top + header.offsetHeight );
				if ( targetOffsetTop < headerOffsetBottom ) {
					return;
				}
			}

			if ( 25 > Math.abs( targetOffsetTop - pageYOffset ) ) {
				return;
			}

			window.removeEventListener( 'scroll', hideHeaderWithLocationHash, false );

			requestAnimationFrame( () => window.addEventListener( 'scroll', showHeaderWithScroll, false ) );
		};

		window.addEventListener( 'scroll', hideHeaderWithLocationHash, false );
	},
	false
);

document.addEventListener(
	'DOMContentLoaded',
	() => {
		new Spider( '.c-entries-carousel' );
	},
	false
);

document.addEventListener(
	'DOMContentLoaded',
	() => {
		const resizeObserver = new ResizeObserver( ( entries ) => {
			for ( const entry of entries ) {
				entry.target.style.setProperty( '--scrollbar-width', `${ window.innerWidth - entry.target.clientWidth }px` );
			}
		} );
		const target = getHtml();
		resizeObserver.observe( target );
	},
	false
);

document.addEventListener( 'DOMContentLoaded', () => {
	const header = getHeader();
	if ( ! header || ! maybeLeftHeaderLayout( header ) ) {
		return;
	}

	const items = Array.from( header.querySelectorAll( '.p-global-nav .c-navbar__item' ) );
	if ( ! items.length ) {
		return;
	}

	const setItemVar = ( item, name, value ) => {
		const pixels = `${ value }px`;
		if ( item.style.getPropertyValue( name ) !== pixels ) {
			item.style.setProperty( name, pixels );
		}
	};

	const setItemsVars = () => {
		const headerTop = header.getBoundingClientRect().top;
		const rects = items.map( ( item ) => item.getBoundingClientRect() );

		items.forEach( ( item, index ) => {
			const rect = rects[ index ];
			setItemVar( item, '--rect-top', rect.top - headerTop );
			setItemVar( item, '--rect-right', rect.right );
			setItemVar( item, '--rect-height', rect.height );
			setItemVar( item, '--rect-width', rect.width );
		} );
	};

	let pending = false;
	const scheduleUpdate = () => {
		if ( pending ) {
			return;
		}

		pending = true;
		requestAnimationFrame( () => {
			pending = false;
			setItemsVars();
		} );
	};

	setItemsVars();
	window.addEventListener( 'resize', scheduleUpdate );
	header.querySelector( '.l-header__content' ).addEventListener( 'scroll', scheduleUpdate );

	const resizeObserver = new ResizeObserver( scheduleUpdate );
	resizeObserver.observe( header );
} );

document.addEventListener( 'DOMContentLoaded', () => {
	const contents = document.querySelector( '.l-contents' );
	if ( ! contents ) {
		return;
	}

	const main = contents.querySelector( '.l-contents__main' );
	const sidebar = contents.querySelector( '.l-contents__sidebar' );
	if ( ! main || ! sidebar ) {
		contents.setAttribute( 'data-with-sidebar', false );
		return;
	}

	const resizeObserver = new ResizeObserver( () => {
		const maybeWithSidebar = main.offsetWidth !== sidebar.offsetWidth || main.getBoundingClientRect().top === sidebar.getBoundingClientRect().top;

		contents.setAttribute( 'data-with-sidebar', maybeWithSidebar );
	} );
	resizeObserver.observe( contents );
} );
