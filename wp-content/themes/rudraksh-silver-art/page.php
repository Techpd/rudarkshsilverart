<?php get_header(); ?>
<main class="rsa-main" role="main">
    <?php while ( have_posts() ) : the_post(); ?>
        <article <?php post_class('rsa-page-content'); ?>>
            <?php the_content(); ?>
        </article>
    <?php endwhile; ?>
</main>
<?php get_footer();
