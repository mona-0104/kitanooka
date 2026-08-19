( function () {
	'use strict';

	const header = document.querySelector( '.header' );
	const button = document.querySelector( '.site-header__menu-toggle' );
	const menu = document.querySelector( '#site-header-menu' );

	if ( header && ! document.body.classList.contains( 'home' ) ) {
		const updateHeaderBackground = () => {
			header.classList.toggle( 'is-scrolled', window.scrollY > 12 );
		};

		updateHeaderBackground();
		window.addEventListener( 'scroll', updateHeaderBackground, { passive: true } );
	}

	if ( ! button || ! menu ) {
		return;
	}

	const closeMenu = () => {
		button.setAttribute( 'aria-expanded', 'false' );
		button.setAttribute( 'aria-label', 'メニューを開く' );
		button.classList.remove( 'is-open' );
		menu.classList.remove( 'is-open' );
	};

	button.addEventListener( 'click', () => {
		const willOpen = button.getAttribute( 'aria-expanded' ) !== 'true';
		button.setAttribute( 'aria-expanded', String( willOpen ) );
		button.setAttribute( 'aria-label', willOpen ? 'メニューを閉じる' : 'メニューを開く' );
		button.classList.toggle( 'is-open', willOpen );
		menu.classList.toggle( 'is-open', willOpen );
	} );

	menu.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) {
			closeMenu();
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' ) {
			closeMenu();
			button.focus();
		}
	} );

	window.addEventListener( 'resize', () => {
		if ( window.innerWidth > 767 ) {
			closeMenu();
		}
	} );
}() );
