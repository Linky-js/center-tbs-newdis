<?php

if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly



?>



<form id="sorting_form" class="flex">

    <!--div class="tags-wrap">

		<?php

		if(taxonomy_exists('catalog_tags')){

		$term_current_ID = get_queried_object_id();

		$args = ['taxonomy' =>'catalog_tags'];

		$terms = get_terms( $args );

		foreach( $terms as $term ){

			$term_ID = $term->term_id;

			$term_name = $term->name;

			$term_tax = $term->taxonomy;

			$term_class = "";

			if($term_ID == $term_current_ID){

				$term_class = "current";

			}

			echo '<a href="'.get_term_link($term_ID, $term_tax).'" class="'.$term_class.'">'.$term_name.'</a>';

		}

		}

		?>

    </div-->

    <div class="sort-wrap">

        <!-- <div class="sorting_form-heag head">

            Сортировка:

        </div> -->

        <select name="sort" class="sorting_form-select">

            <option value="" <?php selected('', get_query_var('sort')) ?>>По умолчанию</option>

            <option value="price_asc" <?php selected('price_asc', get_query_var('sort')) ?>>Сначала недорогие</option>

            <option value="price_desc" <?php selected('price_desc', get_query_var('sort')) ?>>Сначала дорогие</option>

            <option value="title_asc" <?php selected('title_asc', get_query_var('sort')) ?>>По наименованию</option>

            <!--option value="title_desc" <?php selected('title_desc', get_query_var('sort')) ?>>по названию (Я-А)</option-->

        </select>

    </div>

    <div class="filter-wrap">

        <div id="filter-btn">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M21.3 101.3h58.4c11.5 42.4 55.2 67.4 97.6 55.9a79.65 79.65 0 0 0 55.9-55.9h257.5c11.8 0 21.3-9.6 21.3-21.3s-9.6-21.3-21.3-21.3H233.2C221.7 16.3 178-8.7 135.6 2.8a79.65 79.65 0 0 0-55.9 55.9H21.3C9.6 58.7 0 68.2 0 80s9.6 21.3 21.3 21.3zm135.1-58.6c20.6 0 37.3 16.7 37.3 37.3s-16.7 37.3-37.3 37.3-37.3-16.7-37.3-37.3 16.7-37.3 37.3-37.3zm334.3 192h-58.4c-11.5-42.4-55.2-67.4-97.6-55.9a79.65 79.65 0 0 0-55.9 55.9H21.3C9.6 234.7 0 244.2 0 256s9.6 21.3 21.3 21.3h257.5c11.5 42.4 55.2 67.4 97.6 55.9a79.65 79.65 0 0 0 55.9-55.9h58.4c11.8 0 21.3-9.6 21.3-21.3 0-11.8-9.6-21.3-21.3-21.3zm-135.1 58.6c-20.6 0-37.3-16.7-37.3-37.3s16.7-37.3 37.3-37.3 37.3 16.7 37.3 37.3-16.7 37.3-37.3 37.3zm135.1 117.4H233.2c-11.5-42.4-55.2-67.4-97.6-55.9a79.65 79.65 0 0 0-55.9 55.9H21.3C9.6 410.7 0 420.2 0 432s9.6 21.3 21.3 21.3h58.4c11.5 42.4 55.2 67.4 97.6 55.9a79.65 79.65 0 0 0 55.9-55.9h257.5c11.8 0 21.3-9.6 21.3-21.3 0-11.8-9.6-21.3-21.3-21.3zm-334.3 58.6c-20.6 0-37.3-16.7-37.3-37.3s16.7-37.3 37.3-37.3 37.3 16.7 37.3 37.3-16.7 37.3-37.3 37.3z"/></svg>

            <span id="filter-btn-text">Фильтр</span>

        </div>

    </div>

</form>

