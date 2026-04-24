(function($) {
$(function() {

	// Newsletter form
	$('#newsletter-form').on('submit', function(e) {
		e.preventDefault();
		var $form     = $(this);
		var $response = $form.closest('.pf-footer-widget').find('.newsletter-response');
		var $btn      = $form.find('button[type="submit"]');

		if (typeof skinuraAjax === 'undefined') {
			console.error('skinuraAjax not defined');
			return;
		}

		$btn.prop('disabled', true);
		$response.hide();

		function doSubmit(token) {
			$.ajax({
				type:     'POST',
				url:      skinuraAjax.ajaxurl,
				dataType: 'json',
				data: {
					action:           'skinura_newsletter_subscribe',
					newsletter_nonce: $form.find('input[name="newsletter_nonce"]').val(),
					email:            $form.find('input[name="email"]').val(),
					recaptcha_token:  token || ''
				}
			})
			.done(function(res) {
				if (res && res.success) {
					$response.removeClass('error').addClass('success').text(res.data).show();
					$form.find('input[name="email"]').val('');
				} else {
					$response.removeClass('success').addClass('error').text((res && res.data) ? res.data : 'Something went wrong.').show();
				}
			})
			.fail(function(xhr) {
				console.error('Newsletter AJAX error:', xhr.status, xhr.responseText);
				$response.removeClass('success').addClass('error').text('An error occurred. Please try again.').show();
			})
			.always(function() {
				$btn.prop('disabled', false);
			});
		}

		if (typeof grecaptcha !== 'undefined' && skinuraAjax.recaptchaKey) {
			grecaptcha.ready(function() {
				grecaptcha.execute(skinuraAjax.recaptchaKey, {action: 'newsletter'}).then(function(token) {
					doSubmit(token);
				}).catch(function(err) {
					console.error('reCAPTCHA error:', err);
					doSubmit('');
				});
			});
		} else {
			doSubmit('');
		}
	});

	// Booking form (homepage + contact)
	$('#skinura-booking-form').on('submit', function (e) {
		e.preventDefault();
		var $form     = $(this);
		var $response = $form.find('.booking-ajax-response');
		var $btn      = $form.find('button[type="submit"]');
		var btnText   = $btn.text();

		if (typeof skinuraAjax === 'undefined') {
			console.error('[Skinura] skinuraAjax not defined — script not localized');
			return;
		}

		var payload = {
			action:          'skinura_booking_submit',
			booking_nonce:   $form.find('input[name="booking_nonce"]').val(),
			booking_name:    $form.find('input[name="booking_name"]').val(),
			email:           $form.find('input[name="email"]').val(),
			phone:           $form.find('input[name="phone"]').val(),
			services:        $form.find('select[name="services"]').val(),
			schedule:        $form.find('input[name="schedule"]').val(),
			message:         $form.find('textarea[name="message"]').val(),
			recaptcha_token: ''
		};

		console.log('[Skinura] Form submit — payload:', payload);

		// JS validation (thay thế HTML5 vì nice-select ẩn <select>)
		var errors = [];
		if ( ! payload.booking_name.trim() ) errors.push('Vui lòng nhập tên.');
		if ( ! payload.email.trim() || ! /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(payload.email) ) errors.push('Vui lòng nhập email hợp lệ.');
		if ( ! payload.services ) errors.push('Vui lòng chọn dịch vụ.');
		if ( errors.length ) {
			console.warn('[Skinura] Validation failed:', errors);
			$response.addClass('error').text(errors.join(' ')).show();
			return;
		}

		$btn.prop('disabled', true).text('Sending…');
		$response.hide().removeClass('success error');

		function doBookingSubmit(token) {
			payload.recaptcha_token = token || '';
			console.log('[Skinura] Sending AJAX to:', skinuraAjax.ajaxurl);

			$.ajax({
				type:     'POST',
				url:      skinuraAjax.ajaxurl,
				dataType: 'json',
				data:     payload
			})
			.done(function (res) {
				console.log('[Skinura] AJAX response:', res);
				if (res && res.success) {
					$response.addClass('success').text(res.data).show();
					$form.find('input:not([type="hidden"]), textarea').val('');
					$form.find('select').prop('selectedIndex', 0).trigger('change');
				} else {
					var errMsg = (res && res.data) ? res.data : 'Something went wrong.';
					console.warn('[Skinura] Server returned error:', errMsg);
					$response.addClass('error').text(errMsg).show();
				}
			})
			.fail(function (xhr) {
				console.error('[Skinura] AJAX HTTP error:', xhr.status, xhr.responseText);
				$response.addClass('error').text('An error occurred. Please try again.').show();
			})
			.always(function () {
				$btn.prop('disabled', false).text(btnText);
			});
		}

		if (typeof grecaptcha !== 'undefined' && skinuraAjax.recaptchaKey) {
			grecaptcha.ready(function () {
				grecaptcha.execute(skinuraAjax.recaptchaKey, {action: 'booking'}).then(function (token) {
					console.log('[Skinura] reCAPTCHA token obtained');
					doBookingSubmit(token);
				}).catch(function (err) {
					console.error('[Skinura] reCAPTCHA error:', err);
					doBookingSubmit('');
				});
			});
		} else {
			console.log('[Skinura] No reCAPTCHA — submitting directly');
			doBookingSubmit('');
		}
	});

});
})(jQuery);
