<?php
// Ссылка на страницу
$current_url = home_url(add_query_arg(array(), $wp->request) . '/');

$page_data = ctbs_get_page_info();
?>
<div class="form form-style-1 hideLabels">
	<!--noindex-->
	<?php
	if ($formTitle) { ?>
		<div class="form-header">
			<div class="form-head animate-top">Оставить заявку и получить консультацию</div>
			<div class="form-desk animate-top"></div>
		</div>
	<?php
	} ?>

	<form id="form-static" method="POST"
		action="<?php echo !empty($formUrl) ? $formUrl : get_page_link(THANK_YOU_PAGE_ID); ?>"
		class="form_block" enctype="multipart/form-data"
		onsubmit="<?php echo get_field('target-metrics', 'option'); ?>">

		<input type="hidden" name="formid">
		<input type="hidden" name="title" value="<?php echo ! empty($post_name) ? $post_name : $page_data['post_name']; ?>">
		<input type="hidden" name="url" value="<?php echo $current_url; ?>">
		<div class="hidden"><input type="text" name="e-mail"></div>


		<div class="form-field form-group animate-top">
			<input id="name" type="text" name="name1" class="form-control required" maxlength="16">
			<label for="name">Ваше имя</label>
		</div>

		<div class="form-field form-group animate-top">
			<input type="tel" name="phone" class="form-control required phone-lang" maxlength="20" aria-label="Телефон">
		</div>
		<div class="form-field form-group animate-top form-textarea">
			<textarea id="comment" name="textarea" class="form-control" rows="3"></textarea>
			<label for="comment">Комментарий</label>
		</div>
		<?php
		$file_size_option = get_field('file-size', 'option');
		$file_mime_arr_option = get_field('file-mime', 'option');
		$file_mime_arr = [];
		if (!empty($formFile) && !empty($file_mime_arr_option)) {
			if (is_array($file_mime_arr_option)) {
				foreach ($file_mime_arr_option as $file_mime) {
					$file_mime_arr[] = $file_mime['label'];
				}
			} ?>
			<div class="form-field box">
				<input type="file" name="attachment[]" id="attachment" class="inputfile inputmyfile" data-multiple-caption="Выбрано файлов: {count} шт." data-validation-ext="<?php echo implode(', ', $file_mime_arr); ?>" data-validation-max-size-mb="<?php echo $file_size_option; ?>" multiple="multiple">
				<label for="attachment">
					<svg viewBox="0 0 56.2 66.42">
						<path d="M50.59,1.5A11.25,11.25,0,0,0,35.24,5.61l-16.75,29A3.39,3.39,0,0,0,24.37,38L41.12,9a4.45,4.45,0,1,1,7.71,4.45L25,54.77A9.75,9.75,0,1,1,8.09,45l17.7-30.66A3.39,3.39,0,0,0,19.91,11L2.21,41.62A16.53,16.53,0,1,0,30.85,58.16L54.7,16.85A11.25,11.25,0,0,0,50.59,1.5Zm0,0"></path>
					</svg>
					<span><?php echo $formFile; ?></span>
				</label>
				<small>Допустимые форматы: <?php echo implode(', ', $file_mime_arr); ?></small>
			</div>
		<?php
		} ?>
		<div class="button animate-top">
			<?php Yandex_SmartCaptcha_block(); ?>
			<button class="btn" data-callback="onSubmitW23CallbackFormStatic" name="send">
				<span><?php echo $formBtn; ?></span>
			</button>
		</div>
		<div class="agreement-check lt animate-top">

			<label class="agreement-label">
				<input class="agreement agreement-check-input" type="checkbox" value="Согласие на обработку данных" name="Agreement" required>
				<span class="check"></span>Я даю согласие на <a href="/soglasie-na-obrabotku-personalnyh-dannyh/" target="_blank">обработку персональных данных</a> в соответствии с <a href="/privacy-policy/" target="_blank">политикой обработки персональных данных</a>.
			</label>
		</div>

	</form>
	<!--/noindex-->
</div>