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

// Docs: filter the sidebar, collapse it on phones, highlight the current section in "On this page".
( function () {
	var box = document.querySelector( '.docs-nav__box' );
	if ( ! box ) {
		return;
	}
	if ( window.matchMedia( '(max-width: 860px)' ).matches ) {
		box.removeAttribute( 'open' );
	}
	var filter = document.querySelector( '.docs-nav__filter' );
	if ( filter ) {
		filter.addEventListener( 'input', function () {
			var q = filter.value.trim().toLowerCase();
			document.querySelectorAll( '.docs-nav__section' ).forEach( function ( sec ) {
				var any = false;
				sec.querySelectorAll( 'li' ).forEach( function ( li ) {
					var hit = ! q || li.textContent.toLowerCase().indexOf( q ) !== -1;
					li.hidden = ! hit;
					any = any || hit;
				} );
				sec.hidden = ! any;
			} );
		} );
	}
	var links = Array.prototype.slice.call( document.querySelectorAll( '.docs-toc a' ) );
	if ( ! links.length || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}
	var byId = {};
	links.forEach( function ( a ) { byId[ a.getAttribute( 'href' ).slice( 1 ) ] = a; } );
	var obs = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( e.isIntersecting && byId[ e.target.id ] ) {
				links.forEach( function ( a ) { a.classList.remove( 'is-active' ); } );
				byId[ e.target.id ].classList.add( 'is-active' );
			}
		} );
	}, { rootMargin: '0px 0px -70% 0px' } );
	document.querySelectorAll( '.docs-body h2[id], .docs-body h3[id]' ).forEach( function ( h ) { obs.observe( h ); } );
} )();
