<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>
<?php 
// Фон
$stylegroup = get_sub_field('style-group')['style-bg'];
$stylegroup_color = '';
if($stylegroup!='style-bg-none'){
	$stylegroup_color = "bg-color";
} 

// Массив стилей текста
$styletext_arr = get_sub_field('style-group')['style-text'];
foreach ($styletext_arr as $styletext_value) {
	$styletext .= ' '.$styletext_value;
}
?>
	
	
	<section id="<?php echo $building_row; ?>" class="video-section <?php echo $stylegroup_color.' '.$stylegroup.$styletext;?>">
		<div class="container-fluid">
		
			<?php if(get_sub_field('header')){ ?>
			<div class="header list">
				<?php the_sub_field('header'); ?>
			</div>			
			<?php } ?>
			
			<div class="videos-video">
				<div class="videos-video-slider">
					<?php
					preg_match("~<h2>(.*)</h2>~",get_sub_field('header'),$alt_preg);
					$alt = strip_tags($alt_preg[1]);

					$video_num = 0;
					
					$video_items = get_sub_field('repeater-video');
					$video_num = 0;
					if($video_items){
						$args = array(
							'post_type' => array('video'),
							'showposts' => -1,
							'post__in' => $video_items,
							'order' => 'post__in',
						);
					// Все кейсы
					}else{
						$args = array(
							'post_type' => array('video'),
							'showposts' => -1,
						);
					}
					$the_query = new WP_Query( $args );
					$case_num = "";
					while ( $the_query->have_posts() ) : $the_query->the_post();
						$video_num++;
$video_desc = get_field('video-desc'); // Описание
$rutube_id = get_field('rutube-id');    // ID Rutube
$rutube_thumb = get_field('rutube-thumb'); // URL превью

if ($rutube_id) :
?>
<div class="slide">	
    <div class="video js-video">
        <a class="video__link" href="#" id="<?php echo esc_attr($rutube_id); ?>">
            <img class="video__media" src="<?php echo esc_url($rutube_thumb); ?>" alt="<?php echo esc_attr($video_desc ? $video_desc : get_the_title()); ?>">
        </a>
							<button class="video__button" aria-label="Запустить видео">
								<svg width="68" height="48" viewBox="0 0 68 48"><path class="video__button-shape" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55 C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19 C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z"></path><path class="video__button-icon" d="M 45,24 27,14 27,34"></path></svg>
							</button>
						</div>
						<div class="title">
							<?php echo get_the_title(); ?>
						</div>
						<div class="desc">
							<?php echo $video_desc; ?>
						</div>
					</div>
					<?php 
					endwhile; 
					wp_reset_query();
					?>
				</div>
				<div class="videos-video-slider-arrow"></div>
			</div>
		
			<?php if(get_sub_field('footer')){ ?>
			<div class="footer list">
				<?php the_sub_field('footer'); ?>
			</div>			
			<?php } ?>
			
		</div>
	</section>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>