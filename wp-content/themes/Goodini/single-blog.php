<?php
get_header();
the_post();


function readTime($content)
{
   $words = str_word_count_utf8(strip_tags($content));
   $minutes = floor($words / 225);
   //$seconds = floor($words % 200 / (200 / 60));
   return $minutes . ' ' . plural_form($minutes, array('минута', 'минуты', 'минут'));;
}
function str_word_count_utf8($str)
{
   return count(preg_split('~[^\p{L}\p{N}\']+~u', $str));
}
$content = get_the_content();
?>

<div id="barholder">
   <div id="barline"></div>
</div>
<script>
   /*progressbar*/
   $(window).scroll(function() {
      var windowScroll = $(window).scrollTop();
      var contentHeight = $('#blog .article').height();
      var barStatus = windowScroll / contentHeight * 100;
      console.log(windowScroll);

      if (barStatus > 0 && barStatus <= 101) {
         $('#barholder #barline').width(barStatus + '%');
         $('#barholder').addClass('visible');
      } else {
         $('#barholder').removeClass('visible');
      }
   })
</script>

<div>


   <section id="blog" class="">
      <div class="container-fluid">
         <div class="row">
            <div class="col-lg-1 visible-xl visible-lg">
               <div class="">
                  <script src="https://yastatic.net/share2/share.js"></script>
                  <div class="ya-share2" data-curtain data-shape="round"
                     data-services="messenger,vkontakte,facebook,odnoklassniki,telegram,whatsapp"></div>
               </div>
            </div>
            <div class="col-lg-7">
               <div class="article-wrap">
                  <div id="breadcrumbs" class="white-text">
                     <?php if (function_exists('dimox_breadcrumbs'))
                        dimox_breadcrumbs(); ?>
                  </div>
                  <div class="header">
                     <h1><?php the_title(); ?></h1>
                  </div>
                  <?php
                  // Формирование звездного рейтинга
                  include(locate_template('template-parts/rating-generate.php')); ?>
                  <?php if (get_field('intro')) { ?>
                     <div class="desc list">
                        <?php the_field('intro'); ?>
                     </div>
                  <?php } ?>
                  <?php if (get_field('image')) { ?>
                     <div class="main-image">
                        <img src="<?php echo get_field('image')['url']; ?>" alt="<?php the_title(); ?>">
                     </div>
                  <?php } ?>
                  <div class="info-block">
                     <div class="info">
                        <time datetime="<?php echo get_the_date('Y-m-d'); ?>" class="date">
                           <?php
                           $d1 = strtotime(get_the_date());
                           $dCurrent = strtotime(date('d-m-Y'));
                           $d2 = floor((($dCurrent - $d1) / 1000) * $leight_header / round($leight_header, -1));;
                           setlocale(LC_ALL, 'ru_RU', 'ru_RU.UTF-8', 'ru', 'russian');
                           echo $date_format = strftime("%d.%m.%Y&nbsp;г.", $d1);
                           ?>
                        </time>
                        <div class="autor"><?php echo get_field('form-manager', 'option')['name']; ?></div>
                     </div>
                     <div class="comments">
                        Время прочтения: <?php echo readTime($content); ?>
                     </div>
                  </div>
                  <div class="article list">
                     <?php the_content(); ?>
                  </div>
                  <div class="hidden-xl hidden-lg">
                     <div class="mob">
                        <script src="https://yastatic.net/share2/share.js"></script>
                        <div class="ya-share2" data-curtain data-shape="round"
                           data-services="messenger,vkontakte,facebook,odnoklassniki,telegram,viber,whatsapp"></div>
                        <div class="autor-block">
                           <div class="list">
                              <div class="header">
                                 Другие статьи блога:
                              </div>
                              <ul>
                                 <?php
                                 $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                                 $args = array(
                                    //'author__in' => array(get_the_author_meta('ID') ),
                                    'post_type' => 'blog',
                                    'showposts' => 10,
                                    'paged' => $paged
                                 );
                                 $the_query = new WP_Query($args);
                                 while ($the_query->have_posts()):
                                    $the_query->the_post();
                                 ?>
                                    <li>
                                       <a class="item autoheight" href="<?php the_permalink(); ?>">
                                          <?php the_title(); ?>
                                       </a>
                                    </li>
                                 <?php
                                 endwhile;
                                 wp_reset_query();
                                 ?>
                              </ul>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if (is_plugin_active('anycomment/anycomment.php')) { ?>
                     <div class="anycomment">
                        <?php echo do_shortcode('[anycomment]'); ?>
                     </div>
                  <?php } ?>
               </div>
            </div>
            <div class="col-lg-4 visible-xl visible-lg">

               <div class="">
                  <div class="autor-block">
                     <div class="list">
                        <div class="header">
                           Другие статьи блога:
                        </div>

                        <?
                        //Блок перелинковки
                        $linked_block = get_field('linked_block');
                        if (!empty($linked_block)) {
                           echo $linked_block;
                        } else { ?>
                           <ul>
                              <?php
                              $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
                              $args = array(
                                 //'author__in' => array(get_the_author_meta('ID') ),
                                 'post_type' => 'blog',
                                 'showposts' => 10,
                                 'paged' => $paged
                              );
                              $the_query = new WP_Query($args);
                              while ($the_query->have_posts()):
                                 $the_query->the_post();
                              ?>
                                 <li>
                                    <a class="item autoheight" href="<?php the_permalink(); ?>">
                                       <?php the_title(); ?>
                                    </a>
                                 </li>
                              <?php
                              endwhile;
                              wp_reset_query();
                              ?>
                           </ul>
                        <? } ?>




                     </div>
                  </div>
               </div>
            </div>
         </div>

      </div>
   </section>

</div>


<?php
//	Смежные статьи
if (in_array("similar", get_field('sections', 'option')) && !in_array(get_the_ID(), get_field('similar-setting', 'option')['disable'])) {
   get_template_part('blocks/block', 'similar');
}
?>
<?php get_template_part('blocks/block', 'manager'); ?>
<?php
get_footer();
?>