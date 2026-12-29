<?php /* Template Name: Страница "Старые страницы"*/
get_header();
$get_image       = get_field('serv_img');
$get_excerpt     = get_field('serv_text');
$get_desc_block  = get_field('serv_block');
$get_doctors     = get_field('serv_doc');
$get_video       = get_field('serv_video_add');
$get_another     = get_field('serv_another');
$get_price       = false;
$alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
$title   = get_post_field( 'post_title', $image_id );
// Определение типа записи
	include(locate_template('template-parts/type-page.php'));

// первый экран
$hero3 = get_field($field_preffix_hero.'hero3',$field_postfix);
$hero3_design = get_field($field_preffix_hero.'hero3-design',$field_postfix);

if($hero3 && $hero3[0]['group__text']['text'] || in_array('disable', $hero3_design)){
	include_once(locate_template('template-parts/hero3.php'));
}else{
	include_once(locate_template('template-parts/hero.php'));
}

?>

<section class="serv__head">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="serv__anchor">
					<ul>
						<?php
						if ($get_desc_block) {
							echo '<li><a href="#description">Описание</a></li>';
						}
						if ($get_desc_block) {
							echo '<li><a href="#doctors">Врачи</a></li>';
						}
						echo '<li><a href="#reviews">Отзывы</a></li>';
						if ($get_video) {
							echo '<li><a href="#video">Видео</a></li>';
						}
						if ($get_price) {
							echo '<li><a href="#price">Цены</a></li>';
						}
						?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</section>


<section class="container-fluid serv">
		<div class="row">
		    <?php if( get_field('serv_img') ): ?>
				<div class="col-xl-4 col-lg-4 col-ml-12 col-md-12 col-12 serv__thumb">
					<div class="serv__wrap bg-white bdrs">
					    <img src="<?php echo $get_image; ?>" alt="<?php echo $title; ?>">
					</div>
				</div>
			<div class="col-xl-8 col-lg-8 col-ml-12 col-md-12 col-12 serv__excerpt">
				<div class="serv__wrap bg-white bdrs">
					<?php echo $get_excerpt; ?>
				</div>
			</div>
			<?php else: ?>
			<div class="col-12 serv__excerpt">
				<div class="serv__wrap bg-white bdrs">
					<?php echo $get_excerpt; ?>
				</div>
			</div>
			<?php endif; ?>

		</div>
		<?php

	if ( $get_desc_block ) {
		?>

		<div class="row">
			<div class="col-12 serv__description" id="description">
				<?php
				foreach ( $get_desc_block as $item ) {
					echo '<div class="serv__wrap bg-white bdrs pad30">';
					echo $item['serv_description'];
					echo '</div>';
				}
				?>
			</div>
		</div>
		<?php
	} ?>


	<?php
	// Отзывы, Директор, Сотрудники, Диалоги, Документы, Клиенты, Партнёры, FAQ, Филиалы
	include_once(locate_template('template-parts/not_modules.php'));

	if ( $get_video ) {
		?>
		<div class="row">
			<div class="col-12 serv__video" id="video">
				<div class="serv__wrap bg-white bdrs pad30">
					<h2>Видео</h2>
					<div class="row serv__video-center">
						<?php
						foreach ( $get_video as $video ) {
							$video_title = $video['serv_video_title'];
							$video_text  = $video['serv_video_text'];
							?>
							<div class="col-md-4 col-12 serv__video-item">
								<div class="serv__video-video"><?php echo $video['serv_video']; ?></div>
								<div class="serv__video-text">
									<?php echo $video_title ? '<h2>' . $video_title . '</h2>' : '' ?>
								</div>
							</div>

							<?php
						}
						?>
					</div>

				</div>
			</div>
		</div>
		<?php
	}
	?>
</section>
<?php
// Клиенты, Партнёры, Твиты
	get_template_part('template-parts/hero-bottom');

// Модули
	include_once(locate_template('template-parts/modules.php'));


//	Менеджер
if(!get_field($field_preffix.'manager-off',$field_postfix)){
	include_once(locate_template('blocks/block-manager.php'));
}

//	Смежные статьи
if(in_array("similar", get_field('sections','option')) && !in_array(get_the_ID(),get_field('similar-setting','option')['disable'])){
	get_template_part('blocks/block','similar');
}
get_footer(); ?>
