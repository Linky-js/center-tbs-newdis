<?php
get_header();
$posttype = $post->post_type;
$obj = get_post_type_object($posttype);
$postname = $obj->labels->singular_name;
$class1 = 'row';
$class2 = 'col-ml-3 col-md-4 col-sm-6';
?>
<section id="hero-archive">
	<div class="container-fluid">
		<div class="row">
			<div class="col-s">
				<div class="utp ct">
					<div class="utp-header">
						<h1><?php echo $postname; ?></h1>
					</div>
					<div class="utp-desc">
						<?php the_archive_description(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="team">
	<div class="container-fluid">
		<div class="row">
			<?php
			$team_num = 0;
			while (have_posts()) : the_post();
				$team_num++;
				$progress = get_field('progress');
			?>

				<?php include(locate_template('template-parts/team-item.php')); ?>

			<?php
			endwhile;
			wp_reset_query()
			?>
		</div>
	</div>
</section>

<?php
get_footer();
?>