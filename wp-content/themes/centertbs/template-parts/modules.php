<?php
$args = wp_parse_args( $args ?? [], [
		'show_breadcrumb' => true,
] );

$field_preffix_modules = $field_preffix_modules ?? '';
$field_postfix = $field_postfix ?? '';

$general_style = get_field( 'general-style', 'option' );
?>

<div id="modules" class="g-modules <?php if ( ! in_array( 'page-frame-bg', $general_style ) ) {
	echo "bg_modules";
} ?>">
	<?php
	if ( $args['show_breadcrumb'] && $GLOBALS['hero3_check'] != true ) {
		?>
		<div class="container-fluid">
			<?php ctbs_breadcrumbs(); ?>
		</div>
		<?php
	}

	if ( in_array( 'sidebar-all', $general_style )
	     || ( in_array( 'sidebar-child', $general_style ) && has_post_parent() && have_rows( $field_preffix_modules . 'building', $field_postfix ) )
	) {
		$object    = get_queried_object();
		$post_ID   = $object->ID;
		$parent_ID = $object->post_parent;
		?>
		<div id="modules-sidebar">
			<div class="parents-links">
				<div class="parents-links-name">Услуги</div>
				<ul>
					<?php
					$args = array(
						'post_type'   => array( 'page' ),
						'post_parent' => $parent_ID,
						'showposts'   => - 1,
					);
					$the_query = new WP_Query( $args );
					while ( $the_query->have_posts() ) : $the_query->the_post();
						$class_current = '';
						if ( get_the_ID() == $post_ID ) {
							$class_current = 'current-item';
						}
						echo '<li class="' . $class_current . '"><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
					endwhile;
					wp_reset_query();
					?>
				</ul>
			</div>
			<div class="sidebar-form">
				<?php
				$formTitle    = "Получить КП";
				$formDesk     = "Заполните форму, мы подготовим для вас выгодное предложение";
				$formName     = "Ваше имя";
				$formEmail    = "";
				$formTextarea = "";
				$formBtn      = "Отправить заявку";

				include( locate_template( 'blocks/block-form.php' ) );
				?>
			</div>
		</div>
		<?php
	} ?>

	<div id="modules-content">
		<?php
		// Конструктор страниц
		if ( have_rows( $field_preffix_modules . 'building', $field_postfix ) ):
			$rows = 1;
			// Циклы конструктора
			while ( have_rows( $field_preffix_modules . 'building', $field_postfix ) ) : the_row();
				$building_row = 'sec-' . $rows ++;
				set_query_var( 'building_row', $building_row );

				// Баннеры-карточки
				if ( get_row_layout() === 'banner-cart' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'banner-cart' );
				}

				// Содержимое
				if ( get_row_layout() === 'columns' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'columns' );
				}

				// Крупное содержимое
				if ( get_row_layout() === 'columns-big' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'columns-big' );
				}

				// Буллиты
				if ( get_row_layout() === 'bullets' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'bullets' );
				}

				// Ступени
				if ( get_row_layout() === 'steps' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'steps' );
				}

				// Списки
				if ( get_row_layout() === 'lists' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'lists' );
				}

				// Тарифы
				if ( get_row_layout() === 'tariff' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'tariff' );
				}

				// Карточки
				if ( get_row_layout() === 'cards' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'cards' );
				}

				// Спойлеры
				if ( get_row_layout() === 'faq' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'spoiler' );
				}

				// Файлы
				if ( get_row_layout() === 'files' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'files' );
				}

				// Директор
				if ( get_row_layout() === 'boss' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'boss' );
				}

				// Фото
				if ( get_row_layout() === 'gallery' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'gallery' );
				}

				// Видео
				if ( get_row_layout() === 'videos' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'videos' );
				}

				// Каталог
				if ( get_row_layout() === 'catalog' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'catalog' );
				}

				// Отзывы
				if ( get_row_layout() === 'reviews' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'reviews' );
				}

				// Партнёры
				if ( get_row_layout() === 'partners' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'partners' );
				}

				// Клиенты
				if ( get_row_layout() === 'clients' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'clients' );
				}

				// Кейсы
				if ( get_row_layout() === 'cases' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'cases' );
				}

				// Сотрудники
				if ( get_row_layout() === 'team' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'team' );
				}

				// FAQ
				if ( get_row_layout() === 'faq-list' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'faq' );
				}

				// Контакты
				if ( get_row_layout() === 'contacts' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'contacts' );
				}

				// Диалоги
				if ( get_row_layout() === 'dialogs' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'dialogs' );
				}

				// Произвольные блоки
				if ( get_row_layout() === 'custom' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'custom' );
				}

				// Произвольные секции
				if ( get_row_layout() === 'custom-section' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'custom-section' );
				}

				// Акции
				/*if( get_row_layout() === 'actions' ) {
					get_template_part('modules/section', 'actions');
				}*/

				// Акции
				if ( get_row_layout() === 'promotion' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'promotion' );
				}

				// Вакансии
				if ( get_row_layout() === 'vacancy' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'vacancy' );
				}

				// Форма
				if ( get_row_layout() === 'form' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'form' );
				}

				// Записи
				if ( get_row_layout() === 'posts' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'posts' );
				}

				// Опросник
				if ( get_row_layout() === 'quiz' && ! in_array( 'hidden', get_sub_field( 'section-activity' )['section-check'] ) ) {
					get_template_part( 'modules/section', 'quiz' );
				}

			endwhile;
		endif;
		?>

	</div>
</div>
