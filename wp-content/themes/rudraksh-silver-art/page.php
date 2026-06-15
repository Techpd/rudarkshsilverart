<?php get_header(); ?>

<div class="rsa-page-hero" style="background:#2b2118;padding:80px 0;text-align:center;">
    <div class="container">
        <h1 class="rsa-page-hero__title" style="color:#fff;font-family:'Cormorant Garamond',Georgia,serif;font-size:clamp(2rem,5vw,3.5rem);">
            <?php the_title(); ?>
        </h1>
        <?php
        if ( function_exists( 'yoast_breadcrumb' ) ) {
            yoast_breadcrumb( '<div class="rsa-breadcrumbs" style="color:rgba(255,255,255,.6);margin-top:1rem;">', '</div>' );
        }
        ?>
    </div>
</div>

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

<?php
/* Show inquiry form on contact page */
if ( is_page( 'contact' ) ) {
    get_template_part( 'template-parts/homepage/section', 'cta-faq-form' );
}
get_footer();
