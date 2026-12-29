<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '<noindex>';
}
?>
	<section id="<?php echo $building_row; ?>" class="vacancy-section">
		<div class="container-fluid">
		
			<?php if(get_sub_field('header')){ ?>
			<div class="header list">
				<?php the_sub_field('header'); ?>
			</div>
			<?php } ?>
			
			<div class="vacancy-wrap">
				<div class="row">
					<?php
					// Выборка кейсов
					if(get_sub_field('item')){
						$args = array(
							'post_type' => array('vacancy'),
							'showposts' => -1,
							'orderby' => 'post_type',
							'order' => 'ASC',
						);
					// Все кейсы
					}else{
						$args = array(
							'post_type' => array('vacancy'),
							'showposts' => -1,
							'order' => 'ASC',
						);
					}	
					$the_query = new WP_Query( $args );
					$vacancy_num = "";
					/*
					$vacancy_count = count($the_query->posts); 
					
					if ($vacancy_count > 4) {
						switch (0) {
							case ($vacancy_count % 5) :
								case (($vacancy_count + 1) % 5) :
									$vacancy_col = 'col-xl-3 col-md-4';
									break;
							case ($vacancy_count % 4) :
								case (($vacancy_count + 1) % 4) :
									$vacancy_col = 'col-lg-3 col-md-4';
									break;
							case ($vacancy_count % 3) :
								case (($vacancy_count + 1) % 3) :
									$vacancy_col = 'col-xl-3 col-md-4';
									break;
							case ($vacancy_count % 2) :
								case (($vacancy_count + 1) % 2)  :
									$vacancy_col = 'col-xl-3 col-md-4';
									break;
							default:
								$vacancy_col = 'col-md-4';
								break;
						}
					} else {
						$vacancy_col = $vacancy_count;
					}
					*/
					
					while ( $the_query->have_posts() ) : $the_query->the_post();
						$vacancy_num ++;
						
						$salary = get_field('salary');
						$day_schedule = get_field('day_schedule');
						$time_schedule = get_field('time_schedule');
						$photo = get_field('photo');
						
						$responsibilities = get_field('responsibilities');
						$requirements = get_field('requirements');
						$conditions = get_field('conditions');
					?>
					<div class="col-xl-3 col-ml-4 col-sm-6 col-12 ">
						<div class="vacancy-item">
						
							<div class="item-head <?php echo $photo ? "image-exists" : "image-not_exist" ; ?>">
							
								<?php if($photo){ ?>
								<div class="item-image">
									<img src="<?php echo $photo['sizes']['item']; ?>">
								</div>
								<?php } ?>
								
								<div class="item-title">
									<?php the_title(); ?>
								</div>
								
							</div>
							
							<?php if($salary || $day_schedule || $time_schedule){ ?>
							<div class="item-detail">
								
								<?php if($salary){ ?>
								<div class="item-graf">
									<div class="name">Зарплата</div>
									<div class="text"><?php echo $salary;?> руб.</div>
								</div>
								<?php } ?>
							
								<?php if($day_schedule || $time_schedule){ ?>
								<div class="item-graf">
									<div class="name">График работы</div>
									<div class="text"><?php echo $day_schedule;?><?php echo empty($day_schedule) ? "" : " — " ; ?><?php echo $time_schedule;?></div>
								</div>
								<?php } ?>
								
							</div>
							<?php } ?>
							
							<div class="item-body list">
							
								<?php if($responsibilities){ ?>
								<div class="spoiler">
									<div class="spoiler-head">
										Обязанности
									</div>
									<div class="spoiler-content">
										<?php echo $responsibilities; ?>
									</div>
								</div>
								<?php } ?>
								
								<?php if($requirements){ ?>
								<div class="spoiler">
									<div class="spoiler-head">
										Требования
									</div>
									<div class="spoiler-content">
										<?php echo $requirements; ?>
									</div>
								</div>
								<?php } ?>
								
								<?php if($conditions){ ?>
								<div class="spoiler">
									<div class="spoiler-head">
										Условия
									</div>
									<div class="spoiler-content">
										<?php echo $conditions; ?>
									</div>
								</div>
								<?php } ?>
								
							</div>
							
							<div class="button ct">
								<div data-src="#popup-resume" data-fancybox="" data-block_head="<?php echo get_the_title(); ?>" class="btn">
									<span>Отправить резюме</span>
								</div>
							</div>
						</div>
					</div>
					<?php  
						endwhile;
					?>
				</div>
			</div>
					
			<?php if(get_sub_field('footer')){ ?>
			<div class="footer">
				<?php the_sub_field('footer'); ?>
			</div>
			<? } ?>
			
		</div>
	</section>
<?php
if(in_array('noindex',get_sub_field('section-activity')['section-check'])){
	echo '</noindex>';
}
?>