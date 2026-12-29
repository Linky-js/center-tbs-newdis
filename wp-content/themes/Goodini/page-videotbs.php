<?php 
/* Template Name: Страница Видео */ 
get_header(); ?>
<section class="smi mtop">
      <div class="container-fluid">
         <div class="smi__inner">
            <div class="title wow fadeInLeft" data-wow-duration="2s">
               <?php echo get_field('v_t'); ?>
            </div>
            <div class="smi__items">
               <?php
               $item_num = 0;
               while (have_rows('v_rep')) : the_row();
                  $title =
                     get_sub_field('v_rep-t');
                  $icon =
                     get_sub_field('v_rep-i')['sizes']['smi'];
                  $link =
                     get_sub_field('v_rep-l');
				  $alt =
                     get_sub_field('v_rep-alt');
                  $item_num++;
                  // switch ($item_num) {
                  //     case (1):
                  //         $class = 'company__item1';
                  //         break;
                  //     case (2):
                  //         $class = 'company__item2';
                  //         break;
                  //     case (3):
                  //         $class = 'company__item3';
                  //         break;
                  //     case (4):
                  //         $class = 'company__item4';
                  //         break;
                  //     case (5):
                  //         $class = 'company__item5';
                  //         break;
                  // }
               ?>
                  <div class="smi__item <?php echo $class; ?>">
                     <div class="smi__icon">
                        <div class="smi__icon-tv">
                           <img src="<?php echo THEME_IMAGES; ?>/tv.webp" alt="Картинка монитор" aria-hidden="true">
                        </div>
                        <div class="smi__img"><img src="<?php echo $icon ?>" alt="<?php echo $alt; ?>"></div>
                     </div>
                     <div class="smi__text">
                        <?php echo $title; ?>
                     </div>
                     <a href=" <?php echo $link; ?>" target="_blank" class="link-btn">Смотреть</a>
                  </div>
               <?php
               endwhile;
               ?>
            </div>
         </div>
      </div>
   </section>
<?php get_template_part('blocks/block', 'manager'); ?>
<?php get_footer(); ?>