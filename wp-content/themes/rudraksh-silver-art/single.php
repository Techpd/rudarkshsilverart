<?php get_header(); ?>
<main class="rsa-main rsa-single-post" role="main">
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
            <article <?php post_class('rsa-article'); ?>>
                <header class="rsa-single-post__header">
                    <?php
                    $cats = get_the_category();
                    if ( $cats ) echo '<span class="rsa-single-post__category">' . esc_html( $cats[0]->name ) . '</span>';
                    ?>
                    <h1 class="rsa-single-post__title"><?php the_title(); ?></h1>
                    <div class="rsa-single-post__meta">
                        <time datetime="<?php echo esc_attr( get_the_date('c') ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                        · <?php the_author_posts_link(); ?>
                    </div>
                </header>
                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="rsa-single-post__featured-img"><?php the_post_thumbnail('rsa-wide', ['loading' => 'eager']); ?></div>
                <?php endif; ?>
                <div class="rsa-single-post__content entry-content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    </div>
</main>
<?php get_footer();
