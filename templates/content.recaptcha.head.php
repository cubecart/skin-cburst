{* Google's script is for invisible reCAPTCHA only. It used to be printed for every captcha type, on
   every page, hCaptcha and Turnstile included (cubecart/v6#4798). *}
{if $RECAPTCHA=='3'}
	<script src="https://www.google.com/recaptcha/api.js?onload=reCaptchaCallback&render=explicit" async defer></script>
	<script>
	var reCaptchaCallback = function() {
			$(".g-recaptcha" ).each(function() {
				var el = $(this);
				grecaptcha.render($(el).attr('id'), {
					'sitekey': '{$CONFIG.recaptcha_public_key}',
					'badge': '{$SKIN_CUSTOM.recaptcha_badge_position}',
					'callback': function(token) {
						if($(el).attr("data-form-id")){
							$('#'+$(el).attr("data-form-id")).submit();
						} else {
							$(el).parent().submit();
						}
					}
				});
			});
		};
	</script>
{/if}