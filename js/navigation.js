jQuery( function ( $ ) {
	
	/* Class Toggler */
	const classToggler = () => {
		$('body').on('click', '.class-toggler', function (e) {
			e.preventDefault()
			let target_ = $(this).attr('data-target')
			let class_ = $(this).attr('data-class')
			if (class_) {
				$(target_).toggleClass(class_)
			}
		})

		$('.video-play').on('click', function(){
			var $this 	= $(this)
			var $target = $($this.attr('data-target'))

			$this.fadeOut(500, function(){
				$target.attr('controls', true)
				$target.muted = !$target.muted
			})
		})
	}

	const swiperAutoInit = ( selector = '.swiper-container', defaultParam = {} ) => {
		var $el = $(selector)
		
		$el.each(( i, slider ) => {
			var params = $(slider).data('options'), options = {}
			if (params){ options = params }
			params = $.extend({}, defaultParam, options)
			console.log( params )
			new Swiper(slider, params)

		});
		
	}

	
	/* Init */
	classToggler()

	/* AutoInit Swiper */
	swiperAutoInit( '.auto-init', {})

}) 