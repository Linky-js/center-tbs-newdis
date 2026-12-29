<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<!--noindex-->';
}
?>
<?php
// Массив изображений
$gallery_arr = get_sub_field('images');
$gallery_arr_name = get_sub_field('images-name');

$building_row = $building_row ?? '';

// Табы
$photos__tabs = get_sub_field('photos__tabs');

// Оформление
$gallery_style = get_sub_field('style');

// Расположение фото
$gallery_type = $gallery_style['type'];

// Стилизация
$gallery_design = $gallery_style['design'];
$tabs_left = in_array('tabs-left', $gallery_design) ?? false; // Табы слева

if ( ! function_exists( 'gallery_images_item' ) ) {
	function gallery_images_item( $gallery_type, $gallery_arr, $gallery_design ) {

		$zoom_off  = in_array( 'zoom_off', $gallery_design ) ?? false; // Отключить зуммирование
		$landscape = in_array( 'landscape', $gallery_design ) ?? false; // Обрезка под item
		$fit_off   = in_array( 'fit_off', $gallery_design ) ?? false; // Отключить растяжение
		$tabs_left = in_array( 'tabs-left', $gallery_design ) ?? false; // Табы слева

		$building_row = $building_row ?? '';

		//	Адаптивное изображение
		if ( $landscape ) {
			$imageSize = 'item';
		} else {
			$imageSize = 'team';
		}

		$class_gallery = "";
		if ( $gallery_type === 'gallery' ) {

			// Общее количество изображений
			$gallery_count = count( $gallery_arr );
			if ( $gallery_count === 2 || $gallery_count === 6 ) {
				$class_gallery = "col-md-4 col-6";
			} elseif ( $gallery_count % 5 === 0 || $gallery_count % 9 === 0 ) {
				$class_gallery = "col-ml-25 col-md-4 col-6";
			} else {
				$class_gallery = "col-ml-3 col-md-4 col-6";
			}

			// Разделение массива на вертикальные и горизонтальные картинки
			if ( $fit_off ) {
				foreach ( $gallery_arr as $image ) {
					$image_W = $image['width'];
					$image_H = $image['height'];

					if ( $image_W > $image_H ) {
						$image_W_arr[] = $image;
					} else {
						$image_H_arr[] = $image;
					}
				}
				$image_W_arr_count = count( $image_W_arr );
				$image_H_arr_count = count( $image_H_arr );

				// Объединение массива
				if ( $image_W_arr_count >= $image_H_arr_count ) {
					$gallery_arr = array_merge( $image_W_arr, $image_H_arr ); // сначала горизонтальные
				} else {
					$gallery_arr = array_merge( $image_H_arr, $image_W_arr ); // сначала вертикальные
				}
			}
		}

		$class_fit = '';
		if ( ( $gallery_type === 'gallery' || $gallery_type === 'masonry' ) && ! $fit_off ) {
			$class_fit = 'image-cover';
		}
		if ( $gallery_type === 'slider' ) {
			$data_lazy = 'lazy';
		} else {
			$data_lazy = 'src';
		}

		$class_frame = '';
		if ( $gallery_type === 'docs' ) {
			$class_frame = 'frame';
		}

		foreach ( $gallery_arr as $image ) {
			// Размеры
			$image_W   = $image['width'];
			$image_H   = $image['height'];
			$image_url = $image['url'];
			$image_micro = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=";

			if ( $image_W > $image_H ) {
				$class_orient = "horizon";
				$image_size   = $image_url;
			} else {
				$class_orient = "";
				$image_size   = $image['sizes'][ $imageSize ];
			}

			$image_alt = '';
			if ( $image['alt'] ) {
				$image_alt = $image['alt'];
			}
			?>
			<div class="image <?php echo $class_gallery; ?> <?php echo $class_orient; ?> <?php echo $class_fit; ?> ">
				<?php
				if ( ! $zoom_off ) {
					?>
					<a href="<?php echo $image_url; ?>" data-fancybox='images-<?php echo $building_row; ?>' class="<?php echo $class_frame; ?>">
					<?php
				} ?>
				<img data-<?php echo $data_lazy; ?>="<?php echo $image_size; ?>" src="<?php echo $image_micro; ?>" class="<?php echo $gallery_type != 'slider' ? "lazy" : ""; ?>" alt="<?php echo get_the_title() . '-' . get_row_index(); ?>" />
				<?php
				if ( ! $zoom_off ) {
					?>
					</a>
					<?php
				}

			if ( $image_alt !== '' ) {
				?>
				<div class="image-alt"><?php echo $image_alt; ?></div>
				<?php
			} ?>
			</div>
			<?php
		}
	}
} ?>


	<section id="<?php echo $building_row; ?>" class="photos photos_<?php echo $gallery_type; ?>">
		<div class="container-fluid">
			<div class="header list">
				<?php the_sub_field('header'); ?>
			</div>

			<div class="photos__wrapper <?php echo $tabs_left ? "photos__tabs photos__tabs_left" : "" ; ?>">

				<?php
				if($photos__tabs){ ?>
					<div class="photos__link">
						<div class="photos__link-name active ">
							<a href="#<?php echo $building_row; ?>"><?php echo $gallery_arr_name; ?></a>
						</div>
						<?php
						$index = 1;
						foreach ($photos__tabs as $tabs){
							$index++;
							$text = $tabs['photos__name'];
							?>
							<div class="photos__link-name ancor">
								<a href="#<?php echo $building_row; ?>"><?php echo $text; ?></a>
							</div>
							<?php
						} ?>
					</div>
					<?php
				} ?>


				<div class="photos__lists">

					<?php
					// Слайдер
					if( $gallery_type === 'slider' ) {
						// Галерея по умолчанию
						echo '<div class="photo__lists-slider" id="slider-center-'.$building_row.'">';
						gallery_images_item($gallery_type, $gallery_arr, $gallery_design);
						echo '</div>';

						// Табы
						if($photos__tabs) {
							foreach( $photos__tabs as $photos__item ){
								echo '<div class="photo__lists-slider" id="slider-center-'.$building_row.'">';
								$gallery_arr = $photos__item['photos__gallery'];
								gallery_images_item ($gallery_type, $gallery_arr, $gallery_design);
								echo '</div>';
							}
						}

						echo '<div id="gallery-'.$building_row.'" class="gallery-arrow-center"></div>';
						?>
						<script>
						$(document).ready(function(){
							$(<?php echo '"#slider-center-'.$building_row.'"'; ?>).slick({lazyLoad:"ondemand",slidesToShow:3,slidesToScroll:1,dots:!0,centerMode:!0,touchThreshold:100,appendArrows:$(<?php echo '"#gallery-'.$building_row.'"'; ?>),prevArrow:'<button type="button" class="slick-arrow slick-arr-prev">'+sliderBtnLeft+'</button>',nextArrow:'<button type="button" class="slick-arrow slick-arr-next">'+sliderBtnRight+'</button>',responsive:[{breakpoint:769,settings:{slidesToShow:1}}]});
						});
						</script>
						<?php

					// Документы
					} elseif ( $gallery_type === 'docs' ) {
						// Галерея по умолчанию
						echo '<div class="photo__lists-docs" id="slider-docs-'.$building_row.'">
								<div class="col-m">
									<div class="slider slider-docs">';
						gallery_images_item ($gallery_type, $gallery_arr, $gallery_design);
						echo '</div></div></div>';

						// Табы
						if($photos__tabs) {
							foreach( $photos__tabs as $photos__item ){
								echo '<div class="photo__lists-docs" id="slider-docs-'.$building_row.'">';
								$gallery_arr = $photos__item['photos__gallery'];
								gallery_images_item ($gallery_type, $gallery_arr, $gallery_design);
								//print("<pre>".strip_tags(print_r($gallery_arr,true))."</pre>");
								echo '</div>';
							}
						}

						echo '<div id="gallery-'.$building_row.'" class="gallery-arrow-docs"></div>';
						?>
						<script>
						$(document).ready(function(){
							$(<?php echo '"#slider-center-'.$building_row.'"'; ?>).slick({lazyLoad:"ondemand",slidesToShow:3,slidesToScroll:1,dots:!0,centerMode:!0,touchThreshold:100,appendArrows:$(<?php echo '"#gallery-'.$building_row.'"'; ?>),prevArrow:'<button type="button" class="slick-arrow slick-arr-prev">'+sliderBtnLeft+'</button>',nextArrow:'<button type="button" class="slick-arrow slick-arr-next">'+sliderBtnRight+'</button>',responsive:[{breakpoint:769,settings:{slidesToShow:1}}]});
						});
						</script>
						<?php
					// Сложная сетка или Плитка
					} else {

						// Галерея по умолчанию
						echo '<div class="photo__lists-images active">';
						gallery_images_item ($gallery_type, $gallery_arr, $gallery_design);
						echo '</div>';

						// Табы
						if($photos__tabs) {
							foreach( $photos__tabs as $photos__item ){
								echo '<div class="photo__lists-images">';
								$gallery_arr = $photos__item['photos__gallery'];
								gallery_images_item ($gallery_type, $gallery_arr, $gallery_design);
								echo '</div>';
							}
						}
					} ?>
				</div>
			</div>

			<?php
			if(get_sub_field('footer')){ ?>
				<div class="row">
					<div class="col-s">
						<div class="footer list">
							<?php the_sub_field('footer'); ?>
						</div>
					</div>
				</div>
				<?php
			} ?>
		</div>
	</section>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<!--/noindex-->';
}
?>
<script>
	$(function() {
		const photoTabs = document.querySelectorAll(".photos__link-name");
		const photosGallery = document.querySelectorAll('.photo__lists-images');

		for (let i = 0; i < photoTabs.length; i++) {
			photoTabs[i].addEventListener("click", function() {

				if (!this.classList.contains('active')) {

					let index = $(this).index(),
						prevIndex = $('.photos__link-name.active').index();

					this.classList.add('active');
					photoTabs[prevIndex].classList.remove('active');

					photosGallery[index].classList.add('active');
					photosGallery[prevIndex].classList.remove('active');
				}
			});
		}
	});

</script>
