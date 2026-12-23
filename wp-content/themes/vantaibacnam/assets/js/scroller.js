/* Mũi tên cho khối cuộn ngang: mỗi lần bấm đi một thẻ, mờ đi khi đã tới đầu hoặc cuối. */
document.querySelectorAll( '.vbn-scroller' ).forEach( function ( box ) {
	var track = box.querySelector( '.vbn-scroller-track' );
	var buttons = box.querySelectorAll( 'button[data-dir]' );
	function update() {
		var max = track.scrollWidth - track.clientWidth - 4;
		buttons[0].disabled = track.scrollLeft <= 4;
		buttons[1].disabled = track.scrollLeft >= max;
	}
	buttons.forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			var card = track.firstElementChild;
			track.scrollBy( { left: button.dataset.dir * ( card.offsetWidth + parseFloat( getComputedStyle( track ).columnGap ) ) } );
		} );
	} );
	// Bật snap ở lần chạm/cuộn đầu tiên (xem ghi chú trong wp.css).
	function snap() {
		track.classList.add( 'is-snap' );
	}
	[ 'pointerdown', 'touchstart', 'wheel', 'keydown' ].forEach( function ( type ) {
		track.addEventListener( type, snap, { once: true, passive: true } );
	} );
	buttons.forEach( function ( button ) {
		button.addEventListener( 'click', snap, { once: true } );
	} );
	track.addEventListener( 'scroll', update, { passive: true } );
	window.addEventListener( 'resize', update );
	update();
} );
