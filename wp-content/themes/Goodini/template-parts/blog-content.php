<?php
// Определение типа записи
$get_object = get_queried_object();
$post_type_name = $get_object->name;

if ($post_type_field) {
   $get_object_type = get_post_type_object($post_type_field);
   $object_type_name = $get_object_type->name;
   $object_type_label = $get_object_type->label;
   $object_type_archives = $get_object_type->labels->archives;
}
//print("<pre>".strip_tags(print_r($post_type_field,true))."</pre>");


?>

<section id="blog">
   <div class="container-fluid">
      <div class="header-flex">
         <div class="header">
            <?
            if (is_post_type_archive()) {
               echo '<h1>' . post_type_archive_title('', false) . '</h1>';
            } elseif (is_tax() || is_category() || is_tag()) {
               echo '<h1>' . single_term_title('', false) . '</h1>';
            } else {
               echo '<h2>' . $object_type_label . '</h2>';
            }
            ?>
         </div>
         <?php if ($post_type_field) { ?>
            <div class="archive__link">
               <?php echo '<a href="' . home_url('/' . $post_type_field . '/') . '">' . $object_type_archives . '</a>'; ?>
            </div>
         <?php } ?>
      </div>
      <div class="row">
         <?php

         $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
         if (is_post_type_archive()) {
            $args = array(
               'post_type' => array($post_type_name),
               'paged' => $paged,
            );
         } else {
            $args = array(
               'post_type' => array($post_type_field),
               'showposts' => 3,
            );
         }
         $the_query = new WP_Query($args);
         $i = 1;
         while ($the_query->have_posts()):
            $the_query->the_post();

            ?>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12" itemscope="" itemtype="http://schema.org/Article">
				<meta itemprop="author" content="Центр хирургии тазобедренного сустава доктора Ерёмина" />
               <a href="<?php the_permalink(); ?>" class="item autoheight" title="<?php echo get_the_title(); ?>">

                  <?php if (get_field('image')) { ?>
                     <div class="image">
                        <img itemprop="image" src="<?php echo get_field('image')['sizes']['item']; ?>" alt="Изображение статьи блога - <?php echo $i; ?>" />
                     </div>
                  <?php } ?>


                  <?php if (get_field('gallery')) { ?>
                     <div class="image">
                        <img itemprop="image" src="<?php echo get_field('gallery')[0]['sizes']['item']; ?>"
                           alt="<?php echo get_the_title(); ?>" />
                     </div>
                  <?php } ?>

                  <div itemprop="articleBody" class="body">
                     <div class="info_content">
                        <time itemprop="datePublished" datetime="<?php echo get_the_date('Y-m-d'); ?>" class="date">
                           <?php
                           $d1 = strtotime(get_the_date());
                           $dCurrent = strtotime(date('d-m-Y'));
                           $d2 = floor((($dCurrent - $d1) / 1000) * $leight_header / round($leight_header, -1));
                           ;
                           setlocale(LC_ALL, 'ru_RU', 'ru_RU.UTF-8', 'ru', 'russian');
                           //setlocale(LC_ALL, 'ru_RU.UTF-8');  
                           echo $date_format = strftime("%d.%m.%Y&nbsp;г.", $d1);
                           ?>
                        </time>
                        <?php if ($post_type_name == "blog") { ?>
                           <?php include(locate_template('template-parts/rating-generate.php')); ?>
                        <?php } ?>
                     </div>
                     <div itemprop="headline" class="title">
                        <?php the_title(); ?>
                     </div>
                  </div>
               </a>
            </div>
         <?php
         $i++;
         endwhile;
         ?>
      </div>
   </div>
</section>