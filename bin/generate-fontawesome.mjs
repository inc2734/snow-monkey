import { mkdirSync, writeFileSync } from 'node:fs';
import { fas } from '@fortawesome/free-solid-svg-icons';
import { far } from '@fortawesome/free-regular-svg-icons';
import { fab } from '@fortawesome/free-brands-svg-icons';
import lightweightIcons from '../src/js/fontawesome-icons.mjs';

const directory = 'assets/css/fontawesome';
const styles = {
	fas: '.fa-solid,.fas,.fa',
	far: '.fa-regular,.far',
	fab: '.fa-brands,.fab',
};
const credit = 'Font Awesome Free by @fontawesome - https://fontawesome.com/license/free (CC BY 4.0) Copyright Fonticons, Inc.';
mkdirSync( directory, { recursive: true } );

// Named aliases in the Free packs reference the same icon definitions.
const allIcons = [ ...new Set( [ ...Object.values( fas ), ...Object.values( far ), ...Object.values( fab ) ] ) ];
const filenameFor = ( { prefix, iconName } ) => `${ prefix }-${ iconName }.svg`;

for ( const definition of allIcons ) {
	const [ width, height, , , path ] = definition.icon;
	writeFileSync(
		`${ directory }/${ filenameFor( definition ) }`,
		`<!-- ${ credit } --><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${ width } ${ height }"><path d="${ path }"/></svg>`
	);
}

function buildStylesheet( icons ) {
	let css = `/*! ${ credit } */\n`;
	for ( const [ prefix, classes ] of Object.entries( styles ) ) {
		const selectors = [];
		for ( const definition of icons ) {
			const { prefix: style, iconName, icon } = definition;
			if ( style !== prefix ) {
				continue;
			}
			const [ , , aliases ] = icon;
			const filename = filenameFor( definition );
			// Numeric aliases are Unicode code points, not class names.
			const names = [ iconName, ...aliases.filter( ( alias ) => typeof alias === 'string' ) ];
			const classesForIcon = names.map( ( name ) => '.fa-' + name );
			selectors.push( ...classesForIcon );
			css += `:where(${ classes }):not(:where(svg)):is(${ classesForIcon }){--sm-fa-icon:url(${ filename })}\n`;
		}

		// Bound selector list sizes for the full icon set.
		for ( let i = 0; i < selectors.length; i += 100 ) {
			css += `:where(${ classes }):not(:where(svg)):is(${ selectors.slice( i, i + 100 ) }){display:var(--fa-display,inline-block);width:var(--fa-width,1.25em);height:1em;vertical-align:-.125em;background-color:currentColor;-webkit-mask:var(--sm-fa-icon) center/contain no-repeat;mask:var(--sm-fa-icon) center/contain no-repeat}\n`;
		}
	}
	return css;
}

writeFileSync( `${ directory }/fontawesome.css`, buildStylesheet( lightweightIcons ) );
writeFileSync( `${ directory }/fontawesome-all.css`, buildStylesheet( allIcons ) );
