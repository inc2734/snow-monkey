import { mkdirSync, writeFileSync } from 'node:fs';
import icons from '../src/js/fontawesome-icons.mjs';

const directory = 'assets/css/fontawesome';
const styles = {
	fas: '.fa-solid,.fas,.fa',
	far: '.fa-regular,.far',
	fab: '.fa-brands,.fab',
};
const credit = 'Font Awesome Free by @fontawesome - https://fontawesome.com/license/free (CC BY 4.0) Copyright Fonticons, Inc.';
mkdirSync( directory, { recursive: true } );

let css = `/*! ${ credit } */\n`;
for ( const [ prefix, classes ] of Object.entries( styles ) ) {
	const selectors = [];
	for ( const { prefix: style, iconName, icon } of icons ) {
		if ( style !== prefix ) {
			continue;
		}
		const [ width, height, aliases, , path ] = icon;
		const filename = `${ prefix }-${ iconName }.svg`;
		writeFileSync(
			`${ directory }/${ filename }`,
			`<!-- ${ credit } --><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${ width } ${ height }"><path d="${ path }"/></svg>`
		);

		// Numeric aliases are Unicode code points, not class names.
		const names = [ iconName, ...aliases.filter( ( alias ) => typeof alias === 'string' ) ];
		const classesForIcon = names.map( ( name ) => '.fa-' + name );
		selectors.push( ...classesForIcon );
		css += `:where(${ classes }):not(:where(svg)):is(${ classesForIcon }){--sm-fa-icon:url(${ filename })}\n`;
	}

	// Only supported combinations get a painted background.
	css += `:where(${ classes }):not(:where(svg)):is(${ selectors }){display:var(--fa-display,inline-block);width:var(--fa-width,1.25em);height:1em;vertical-align:-.125em;background-color:currentColor;-webkit-mask:var(--sm-fa-icon) center/contain no-repeat;mask:var(--sm-fa-icon) center/contain no-repeat}\n`;
}
writeFileSync( `${ directory }/fontawesome.css`, css );
