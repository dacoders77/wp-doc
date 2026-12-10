( function () {
	var btn = document.querySelector( '.menu-btn' );
	var menu = document.getElementById( 'site-menu' );
	if ( ! btn || ! menu ) {
		return;
	}
	function setOpen( open ) {
		btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		btn.setAttribute( 'aria-label', open ? 'Close menu' : 'Open menu' );
		menu.hidden = ! open;
	}
	btn.addEventListener( 'click', function () {
		setOpen( menu.hidden );
	} );
	document.addEventListener( 'click', function ( e ) {
		if ( ! menu.hidden && ! menu.contains( e.target ) && ! btn.contains( e.target ) ) {
			setOpen( false );
		}
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && ! menu.hidden ) {
			setOpen( false );
			btn.focus();
		}
	} );
} )();
