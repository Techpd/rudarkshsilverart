<?php get_header(); ?>

<?php
$hero = rsa_get_page_hero();
get_template_part( 'template-parts/inner/page', 'hero', [
    'badge'    => '',
    'title'    => $hero['title'],
    'subtitle' => $hero['subtitle'],
    'bg_url'   => $hero['bg_url'],
] );
?>

<main class="rsa-page-content" style="padding:60px 0;">
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'rsa-entry' ); ?>>
                <div class="rsa-entry__content entry-content">
                    <?php the_content(); ?>
                </div>
            </article>
        <?php endwhile; ?>
    </div>
</main>

<?php get_footer();
