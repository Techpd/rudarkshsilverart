<?php get_header(); ?>
<main class="rsa-main" role="main">
<?php while ( have_posts() ) : the_post(); ?>
<div class="container py-5"><article <?php post_class(); ?>><?php the_content(); ?></article></div>
<?php endwhile; ?>
</main>
<?php get_footer();
