<?php get_header(); ?>

<main id="main" class="rsa-main" role="main">
    <div class="container py-5">
        <?php if ( have_posts() ) : ?>
            <div class="row g-4">
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="col-md-6 col-lg-4">
                        <article <?php post_class( 'rsa-post-card' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" class="rsa-post-card__thumb-wrap" tabindex="-1" aria-hidden="true">
                                    <?php the_post_thumbnail( 'rsa-thumb', [ 'class' => 'rsa-post-card__thumb', 'loading' => 'lazy' ] ); ?>
                                </a>
                            <?php endif; ?>
                            <div class="rsa-post-card__body">
                                <div class="rsa-post-card__meta">
                                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
                                </div>
                                <h2 class="rsa-post-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                <p class="rsa-post-card__excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
                                <a href="<?php the_permalink(); ?>" class="rsa-btn rsa-btn--outline rsa-btn--sm">
                                    <?php esc_html_e( 'Read More', 'rudraksh-silver-art' ); ?>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php endwhile; ?>
            </div>
            <div class="rsa-pagination mt-5">
                <?php the_posts_pagination( [
                    'mid_size'  => 2,
                    'prev_text' => '← ' . __( 'Previous', 'rudraksh-silver-art' ),
                    'next_text' => __( 'Next', 'rudraksh-silver-art' ) . ' →',
                ] ); ?>
            </div>
        <?php else : ?>
            <p><?php esc_html_e( 'No posts found.', 'rudraksh-silver-art' ); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer();
