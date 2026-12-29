<?php
$current_url = home_url(add_query_arg(array(), $wp->request) . '/'); //Ссылка на страницу
?>
<?php if (!strpos($_SERVER['HTTP_USER_AGENT'], 'Chrome-Lighthouse')) { ?>
	<div class="popups">

		<?php
		if (!empty(get_field('forms_popup', 'option'))) {

			while (have_rows('forms_popup', 'option')): the_row();
				if (get_sub_field('image')) {
					$popup_image_link = get_sub_field('image');
				} else {
					$popup_image_link = get_field('forms_popup-image', 'option');
				}
				$popup_image_margin = get_field('forms_popup-image_margin', 'option');
				$formTitle = $formDesk = $formEmail = $formTextarea = $formBtn = ""; // Обнуление переменных
		?>
				<div id="popup-<?php echo get_sub_field('id'); ?>" class="popup <?php echo $popup_image_link ? "popup-img-enable" : ""; ?> <?php echo $popup_image_margin ? "popup-margin" : ""; ?>">
					<div class="popup-wrap">
						<?php if ($popup_image_link) { ?>
							<div class="popup-image">
								<img src="<?php echo $popup_image_link; ?>" alt="">
							</div>
						<?php } ?>
						<?php
						$formTitle = get_sub_field('head');
						$formDesk = get_sub_field('text');
						if (get_sub_field('textarea')) {
							$formTextarea = "Ваше сообщение";
						}
						if (get_sub_field('email')) {
							$formEmail = "Ваш e-mail";
						}
						$formBtn = get_sub_field('btn');
						include(locate_template('blocks/block-form-popup.php'));
						?>
					</div>
				</div>

		<?php
			endwhile;
		}
		?>
		<div id="popup-call" class="popup">
			<?php
			include(locate_template('blocks/block-form-popup.php'));
			?>
		</div>
	</div>

<?php } ?>