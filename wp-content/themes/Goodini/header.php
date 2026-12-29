<?php
// Подключение <head>
get_template_part('blocks/block', 'head');

// Произвольный класс
$body_class = '';
if (get_field('body-class', 'option')) {
	$body_class = get_field('color', 'option')['body-class'] . ' ' . get_field('body-class', 'option');
}

// Произвольный класс страницы
$page_class = '';
if (get_field('class_page')) {
	$page_class = get_field('class_page');
}

// Общее оформление
$general_style = get_field('general-style', 'option');
$general_style_class = "";
if (!empty($general_style)) {
	$general_style_class = implode(' ', $general_style);
}

// Тёмная тема
$dark_theme = '';
if (get_field('color', 'option')['dark-theme']) {
	$dark_theme = 'dark_theme';
}

// Определение типа записи
include_once(locate_template('template-parts/type-page.php'));

// Если нет фоновой картинки
if (
	! empty(get_field( $field_preffix_hero . 'group', $field_postfix )) && is_array( get_field( $field_preffix_hero . 'group', $field_postfix )['hero-bg'] )
	|| ! empty(get_field( $field_preffix_hero . 'hero3', $field_postfix )) && is_array( get_field( $field_preffix_hero . 'hero3', $field_postfix )[0]['group__style']['bg'] )
) {
	$hero_bg = 'hero-bg';
} else {
	$hero_bg = 'hero-no-bg';
}

// Определение Браузера
$browser_name = '';
if (strpos($_SERVER['HTTP_USER_AGENT'], 'Firefox')) $browser_name = 'firefox';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome')) $browser_name = 'chrome';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Safari')) $browser_name = 'safari';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Opera')) $browser_name = 'opera';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE 6.0')) $browser_name = 'ie6';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE 7.0')) $browser_name = 'ie7';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE 8.0')) $browser_name = 'ie8';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE 9.0')) $browser_name = 'ie9';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'MSIE 10.0')) $browser_name = 'ie10';
elseif (strpos($_SERVER['HTTP_USER_AGENT'], 'Trident/7')) $browser_name = 'ie11';

$ie = '';
// Определение Internet Explorer
if (preg_match('~MSIE|Internet Explorer~i', $_SERVER['HTTP_USER_AGENT']) || preg_match('~Trident/7.0(.*)?; rv:11.0~', $_SERVER['HTTP_USER_AGENT'])) {
	$ie = 'ie';
}

// Определение поддержки WEBP
if (strpos($_SERVER['HTTP_ACCEPT'], 'image/webp') == true || strpos($_SERVER['HTTP_USER_AGENT'], ' Chrome/') == true) {
	$webp = 'webp';
} else {
	$webp = 'no-webp';
}

// Определение поддержки AVIF
if (strpos($_SERVER['HTTP_ACCEPT'], 'image/avif') == true) {
	$avif = 'avif';
} else {
	$avif = 'no-avif';
}
$classBrowser = $general_style_class . ' ' . $body_class . ' ' . $page_class . ' ' . $dark_theme . ' ' . $webp . ' ' . $avif . ' ' . $browser_name . ' ' . $ie;
?>

<body <?php body_class($classBrowser); ?>>

	<script>
		(function() {
			'use strict';

			// Redirect Internet Explorer users to the Microsoft Edge upgrade page
			if (/MSIE \d|Trident.*rv:/.test(navigator.userAgent)) {
				window.location = 'microsoft-edge:' + window.location;
				setTimeout(() => {
					window.open('https://go.microsoft.com/fwlink/?linkid=2135547');
				}, 1);
			}

			const setStylesOnLoad = () => {
				// Вычисляем ширину полосы прокрутки
				const scrollWidth = window.innerWidth - document.documentElement.clientWidth;
				document.documentElement.style.setProperty('--scrollWidth', `${scrollWidth}px`);

				// Вычисляем ширину элемента без учета паддингов
				const containerFluidElement = document.querySelector('.container-fluid');
				if (containerFluidElement) {
					const containerComputedStyle = window.getComputedStyle(containerFluidElement);

					const containerPaddingLeft = parseFloat(containerComputedStyle.paddingLeft);
					const containerPaddingRight = parseFloat(containerComputedStyle.paddingRight);

					const containerWidth = containerFluidElement.clientWidth - (containerPaddingLeft + containerPaddingRight);
					document.documentElement.style.setProperty('--container-padding', `${containerPaddingLeft}px`);
					document.documentElement.style.setProperty('--container-fluid', `${containerWidth}px`);
				}

				// Добавляем классы для анимаций после загрузки
				document.body.classList.add('body_load');

				setTimeout(() => {
					const modules = document.getElementById('modules');
					if (modules) {
						modules.classList.add('modules_load');
					}
				}, 1000);
			};

			const displayWindowSize = () => {
				setStylesOnLoad(); // Вызываем функцию для пересчета стилей при изменении размера окна

				const StartWindowHeight = window.innerHeight;
				const windowWidth = window.innerWidth;
				const windowHeight = window.innerHeight;

				const ratio_default = 1.98;
				const ratio_current = windowWidth / windowHeight;
				const coef_ratio = (ratio_default / ratio_current).toFixed(2);
				const coef_height = (Math.max(windowHeight / 775, 0.78)).toFixed(2);
				const coef_width = (Math.min(coef_ratio * 1.07, 0.95)).toFixed(2);

				if ((StartWindowHeight !== windowHeight) && (navigator.platform !== 'iPhone' && navigator.platform !== 'iPad')) {
					document.body.classList.add("keyboard-on");
				} else {
					document.body.classList.remove("keyboard-on");
				}

				if (coef_ratio < 1) {
					document.documentElement.style.setProperty('--coef_r', coef_ratio);
				}
				if (coef_height < 1) {
					document.documentElement.style.setProperty('--coef_h', coef_height);
				}
				if (coef_width < 1) {
					document.documentElement.style.setProperty('--coef_w', coef_width);
				}
			};

			document.addEventListener("DOMContentLoaded", setStylesOnLoad);
			window.addEventListener("resize", displayWindowSize);

			// Инициализация функции отображения размера окна
			displayWindowSize();
		})();
	</script>

	<?php the_field('script-body-start', 'option'); ?>

	<!--noindex
	<div id="browser_support">
		<div class="wrap"><strong>Сайт может отображаться некорректно</strong>, поскольку вы просматриваете его <strong>с устаревшего браузера</strong> Internet Explorer (<span id="browser"></span>), который больше не поддерживается Microsoft.<br />Рекомендуем обновить браузер на любой из современных: <a href="https://www.google.com/chrome" target="_blank" rel="nofollow">Google Chrome</a>, <a href="https://browser.yandex.ru/" target="_blank" rel="nofollow">Яндекс.Браузер</a>, <a href="https://www.mozilla.org/firefox/" target="_blank" rel="nofollow">Mozilla FireFox</a>.<div id="browser_support-close" title="Скрыть  предупреждение"><svg id="cancel" viewBox="0 0 129 129" width="28" height="28">
					<path d="M7.6 121.4c.8.8 1.8 1.2 2.9 1.2s2.1-.4 2.9-1.2l51.1-51.1 51.1 51.1c.8.8 1.8 1.2 2.9 1.2 1 0 2.1-.4 2.9-1.2 1.6-1.6 1.6-4.2 0-5.8L70.3 64.5l51.1-51.1c1.6-1.6 1.6-4.2 0-5.8s-4.2-1.6-5.8 0L64.5 58.7 13.4 7.6C11.8 6 9.2 6 7.6 7.6s-1.6 4.2 0 5.8l51.1 51.1-51.1 51.1c-1.6 1.6-1.6 4.2 0 5.8z"></path>
				</svg></div>
		</div>
	</div>
	-->

	<!--noindex-->
	<div id="warning_orientation">
		<div>Пожалуйста, <strong>поверните устройство в вертикальное положение</strong> для корректного отображения сайта</div>
	</div>
	<!--/noindex-->

	<?php
	if (get_field('header', 'option')['mobile']['position'] == 'footer') {
		get_template_part('blocks/block', 'mobile-bar');
	} // Подключение слимбара
	?>

	<div
		class="
			page-frame
			<?php if (get_field('header', 'option')['mobile']['position'] == 'footer') {
				echo "slimbar_on";
			} ?>
			<?php if (in_array('page-frame-bg', get_field('general-style', 'option'))) {
				echo "bg_modules";
			} ?>
		"
		id="page-frame">

		<?php
		$header_type = get_field('header', 'option')['type'];
		$header_design_arr = get_field('header', 'option')['design'];
		$header_design = false;
		foreach ($header_design_arr as $header_design_key) {
			$header_design .= $header_design_key . ' ';
		};
		$main_menu = "";
		if (has_nav_menu('main_menu')) {
			$main_menu = "main_menu";
		}

		$options_header = get_field('header', 'option');
		$header_classes = [
				"type-{$header_type}",
				$header_design,
				$main_menu,
				$hero_bg,
				($options_header['mobile']['position'] ?? '') === 'header' ? 'slimbar_off' : '',
				has_nav_menu('main_menu') ? 'main_menu_on' : '',
		];
		$header_classes = array_filter($header_classes);
		?>
		<div id="header-wrapper" class="<?php echo implode(' ', $header_classes); ?>">

			<?php
			if ( ! empty($options_header['type']) ) {
				get_template_part('blocks/block', $options_header['type']);
			}

			if (((empty($options_header['mobile'])) || ($options_header['mobile']['position'] == 'header')) && has_nav_menu('main_menu')) {
				get_template_part('blocks/block', 'menu-mobile');
			} // Подключение мобильного меню
			?>
		</div>
		<script>
			// Высота шапки
			//==============
			const header_section = $("#header");
			const header_abs = $(".header-absolute, .header-fixed");
			if (header_abs.length) {
				let header_abs_height = header_abs.outerHeight();
				let header_abs_height_padding = 0;
				if (header_abs_height > 0) {
					$(':root').css('--header_height', header_abs_height + 'px');
				}
			} else {
				$(':root').css('--header_height', '0px');
			}

			<?php if (has_nav_menu('main_menu')) { ?>
				// Адаптивное меню
				//==============
				$('.mobile-icon').click(function(event) {
					$('.mobile-icon, .mobile').toggleClass('active');
					$('body').toggleClass('hiddenbody');
					$('body').toggleClass('hiddenbody-x');
					event.stopPropagation();
				});

				if ($("#header").length) {
					var header_white = $("#header.header-white").length;
					var headerHeight = $('#header').outerHeight();
					var mobile_iconHeight = $('.mobile-icon').outerHeight();

					if ($("#header .contacts").length) {
						var phoneHeight = $('#header .contacts').outerHeight();
						var phoneTop = $('#header .contacts').offset().top;
						var mobileicon = phoneTop + phoneHeight / 2 - mobile_iconHeight / 2 - 3;
						$('.mobile-icon').css("top", mobileicon + "px");
					}
				}

				if (header_white) {
					$('.mobile-icon').addClass('mobile-icon-white');
					$(window).scroll(function() {
						if ($(this).scrollTop() > headerHeight) {
							$('.mobile-icon').removeClass('mobile-icon-white');
						} else {
							$('.mobile-icon').addClass('mobile-icon-white');
						}
					});
				}
				$(window).scroll(function() {
					if ($(this).scrollTop() > headerHeight) {
						$('.mobile-icon').addClass('mobile-icon-bg');
					} else {
						$('.mobile-icon').removeClass('mobile-icon-bg');
					}
				});
			<?php } ?>
		</script>
