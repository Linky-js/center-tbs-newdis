<?php
// Определение типа записи
include(locate_template('template-parts/type-page.php'));

// Форма в подвале для текущей страницы
$manager_ID 		= get_field($field_preffix_hero . 'manager', $field_postfix); // ID страницы сотрудника
$manager_header 	= get_field($field_preffix_hero . 'manager-header', $field_postfix);
$manager_form 		= get_field($field_preffix_hero . 'manager-form', $field_postfix);
$manager_off 		= get_field($field_preffix_hero . 'manager-off', $field_postfix);
$manager_bg 		= get_field($field_preffix_hero . 'manager-bg', $field_postfix);

if (isset($manager_form) && is_array($manager_form)) {
	$form_head 			= $manager_form['head'];
	$form_desc 			= $manager_form['desc'];
	$form_email			= $manager_form['email'];
	$form_textarea		= $manager_form['textarea'];
	$form_file 			= $manager_form['file'];
	$form_btn 			= $manager_form['btn'];
}

// Форма в подвале общая 
$manager_clone 		= get_field('manager-clone', 'option');

if (isset($manager_clone) && is_array($manager_clone)) {
	$manager_clone_ID 	= $manager_clone['manager'];
	$manager_clone_header = $manager_clone['manager-header'];
	$manager_clone_form = $manager_clone['manager-form'];
	$manager_clone_off 	= $manager_clone['manager-off'];
	$manager_clone_bg 	= $manager_clone['manager-bg'];
}

if (isset($manager_clone_form) && is_array($manager_clone_form)) {
	$form_clone_head 	= $manager_clone_form['head'];
	$form_clone_desc 	= $manager_clone_form['desc'];
	$form_clone_email	= $manager_clone_form['email'];
	$form_clone_textarea = $manager_clone_form['textarea'];
	$form_clone_file 	= $manager_clone_form['file'];
	$form_clone_btn 	= $manager_clone_form['btn'];
}

// Форма в подвале общая (устаревшее)
$old_text 			= get_field('form-text', 'option');

$old_form 			= get_field('form', 'option');
if (isset($old_form) && is_array($old_form)) {
	$old_form_head 		= $old_form['head'];
	$old_form_desc 		= $old_form['desc'];
	$old_form_email 	= $old_form['email'];
	$old_form_textarea 	= $old_form['textarea'];
	$old_form_btn 		= $old_form['btn'];
}


// Итоговые значения 
function getFirstSet(...$vars)
{
	foreach ($vars as $var) {
		if (isset($var)) return $var;
	}
	return null;
}

$m_text = getFirstSet($manager_header ?? null, $manager_clone_header ?? null, $old_text ?? null);
$m_off = getFirstSet($manager_off ?? null, $manager_clone_off ?? null);
$m_bg = getFirstSet($manager_bg ?? null, $manager_clone_bg ?? null);

$formTitle = getFirstSet($form_head ?? null, $form_clone_head ?? null, $old_form_head ?? null, "Заполните форму");
$formDesk = getFirstSet($form_desc ?? null, $form_clone_desc ?? null, $old_form_desc ?? null, "и мы перезвоним вам в самое ближайшее время");

$formName = "Ваше имя";
$formEmail = getFirstSet($form_email ?? null, $form_clone_email ?? null, $old_form_email ?? null);
$formTextarea = getFirstSet($form_textarea ?? null, $form_clone_textarea ?? null, $old_form_textarea ?? null);
$formFile = getFirstSet($form_file ?? null, $form_clone_file ?? null);
$formBtn = getFirstSet($form_btn ?? null, $form_clone_btn ?? null, $old_form_btn ?? null, "Отправить");



// Если заполнена текстом на странице или в общей категории
if ($m_text) {

	// Если выбран сотрудник на текущую страницу
	if ($manager_ID) {
		$manager_avatar = get_field('avatar', $manager_ID);
		$manager_name = get_the_title($manager_ID);
		$manager_position = get_field('position', $manager_ID);

		// Подстановка данных сотрудника из Формы - Менеджер
	} elseif (get_field('form-manager', 'option')) {
		$manager_avatar = get_field('form-manager', 'option')['avatar'];
		$manager_name = get_field('form-manager', 'option')['name'];
		$manager_position = get_field('form-manager', 'option')['position'];
	}

	// Если есть фото менеджера
	if (!empty($manager_avatar)) {
		$avatar_info = new SplFileInfo($manager_avatar['url']);
		$avatar_ext = $avatar_info->getExtension();
	}

	// Если есть фон
	$style_wrap = $m_bg ? 'style="background-image: url(' . $m_bg['url'] . ');"' : '';

	//	Адаптивное изображение
	$imageSize = '';
	include(locate_template('template-parts/lazy-image-responsive-IE.php'));
?>

	<section id="manager" class="manager-1">
		<div class="container-fluid">
			<div class="wrap" <?php echo $style_wrap; ?>>

				<div class="left-wrap">
					<div class="text-wrap">
						<div class="utp">
							<div class="header subheader">
								<?php echo predlog($m_text); ?>
							</div>
						</div>

						<?php if (!empty($manager_name)) { ?>
							<div class="manager-label">
								<div class="name">
									<?php echo $manager_name; ?>
								</div>
								<?php if (!empty($manager_position)) { ?>
									<div class="position">
										<?php echo $manager_position; ?>
									</div>
								<?php } ?>
							</div>
						<?php } ?>

						<?php if (do_shortcode('[phone]')) { ?>
							<div class="contacts-block">
								<div class="head">Свяжитесь с нами:</div>
								<?php echo do_shortcode('[phone]') ?>
								<?php get_template_part('template-parts/messenger-icons'); ?>
							</div>
						<?php } ?>
					</div>

					<?php if (!empty($manager_avatar)) { ?>
						<div class="avatar-wrap avatar-<?php echo $avatar_ext; ?>">
							<div class="avatar">
								<img data-src="<?php echo $manager_avatar['url']; ?>" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=" class="lazy" alt="<?php echo $name; ?>" />
							</div>
						</div>
					<?php } ?>

				</div>

				<div class="form-wrap">
					<?php include(locate_template('blocks/block-form.php')); ?>
				</div>

			</div>
		</div>
	</section>

<? } elseif (!$m_off) {
	$no_manager 		= get_field('no-manager-form', 'option');
	$no_manager_desc 	= $no_manager['desc'] ?? "<h2>Остались вопросы?</h2><p>Готовы проконсультировать по любым вопросам</p>";
	$no_manager_btn 	= $no_manager['btn'] ?? "Получить консультацию";
?>
	<section id="no-manager">
		<div class="container-fluid">
			<div class="row">
				<div class="col-s">
					<div class="wrap">
						<div class="header">
							<?php echo $no_manager_desc; ?>
						</div>
						<div class="button">
							<div data-src="#popup-mess" data-fancybox class="btn" data-anim="ripple"><span><?php echo $no_manager_btn; ?></span></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

<? } ?>