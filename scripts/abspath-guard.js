/**
 * Adds a direct-access guard to the PHP files that @wordpress/scripts generates
 * (*.asset.php), so they exit when loaded outside WordPress.
 *
 * Usage: node scripts/abspath-guard.js <dir> [<dir> ...]
 */
const fs = require( 'fs' );
const path = require( 'path' );

const GUARD = "<?php\nif ( ! defined( 'ABSPATH' ) ) {\n\texit;\n}\n";

function walk( dir ) {
	for ( const entry of fs.readdirSync( dir, { withFileTypes: true } ) ) {
		const file = path.join( dir, entry.name );
		if ( entry.isDirectory() ) {
			walk( file );
		} else if ( entry.name.endsWith( '.php' ) ) {
			const code = fs.readFileSync( file, 'utf8' );
			if ( code.startsWith( '<?php' ) && ! code.includes( 'ABSPATH' ) ) {
				fs.writeFileSync( file, GUARD + code.slice( 5 ).replace( /^\s+/, '' ) );
			}
		}
	}
}

process.argv.slice( 2 ).forEach( ( dir ) => fs.existsSync( dir ) && walk( dir ) );
