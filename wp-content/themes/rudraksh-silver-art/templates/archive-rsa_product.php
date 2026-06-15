<?php get_header(); ?>

<main class="rsa-main" role="main">

    <!-- Page Header -->
    <div class="rsa-page-hero" style="background: #2b2118; padding: 80px 0; color: #fff; text-align: center;">
        <div class="container">
            <span class="rsa-section-badge"><?php esc_html_e( 'Handcrafted in Silver', 'rudraksh-silver-art' ); ?></span>
            <h1 class="rsa-section-title" style="color: #fff; margin-top: 12px;"><?php esc_html_e( 'Our Silver Products', 'rudraksh-silver-art' ); ?></h1>
            <p class="rsa-section-subtitle"><?php esc_html_e( 'Browse our complete range of handcrafted silver creations.', 'rudraksh-silver-art' ); ?></p>
        </div>
    </div>

    <!-- Products Grid -->
    <section style="padding: 80px 0;">
        <div class="container">

            <!-- Category Filter -->
            <?php
            $cats = get_terms( [ 'taxonomy' => 'rsa_product_cat', 'hide_empty' => true ] );
            if ( $cats && ! is_wp_error( $cats ) ) :
            ?>
            <div class="rsa-filter-bar mb-5" data-animation="fade-up">
                <button class="rsa-filter-btn active" data-filter="*"><?php esc_html_e( 'All', 'rudraksh-silver-art' ); ?></button>
                <?php foreach ( $cats as $cat ) : ?>
                    <button class="rsa-filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>">
                        <?php echo esc_html( $cat->name ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if ( have_posts() ) : ?>
                <div class="row g-4 rsa-products-grid">
                    <?php while ( have_posts() ) : the_post();
                        $product_cats = wp_get_post_terms( get_the_ID(), 'rsa_product_cat', [ 'fields' => 'slugs' ] );
                        $cat_classes  = implode( ' ', (array) $product_cats );
                        $badge        = get_field( 'rsa_product_badge' );
                        $short_desc   = get_field( 'rsa_product_short_desc' );
                    ?>
                    <div class="col-md-6 col-lg-4 rsa-product-item <?php echo esc_attr( $cat_classes ); ?>" data-animation="fade-up">
                        <article class="rsa-product-card">
                            <div class="rsa-product-card__image-wrap">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                        <?php the_post_thumbnail( 'rsa-product', [ 'class' => 'rsa-product-card__image', 'loading' => 'lazy' ] ); ?>
                                    </a>
                                <?php else : ?>
                                    <?php echo rsa_product_placeholder_html( get_the_title() ); ?>
                                <?php endif; ?>
                                <?php if ( $badge ) : ?>
                                    <span class="rsa-product-card__badge"><?php echo esc_html( $badge ); ?></span>
                                <?php endif; ?>
                                <div class="rsa-product-card__overlay">
                                    <a href="<?php the_permalink(); ?>" class="rsa-product-card__quick-view"><?php esc_html_e( 'View Details', 'rudraksh-silver-art' ); ?></a>
                                </div>
                            </div>
                            <div class="rsa-product-card__body">
                                <h2 class="rsa-product-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <?php if ( $short_desc ) : ?>
                                    <p class="rsa-product-card__desc"><?php echo esc_html( rsa_excerpt( $short_desc, 12 ) ); ?></p>
                                <?php endif; ?>
                                <a href="<?php echo esc_url( rsa_whatsapp_url( 'Interested in: ' . get_the_title() ) ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--primary rsa-btn--sm rsa-product-card__cta">
                                    <?php esc_html_e( 'Enquire Now', 'rudraksh-silver-art' ); ?>
                                </a>
                            </div>
                        </article>
                    </div>
                    <?php endwhile; ?>
                </div>

                <div class="rsa-pagination mt-5">
                    <?php the_posts_pagination( [ 'prev_text' => '←', 'next_text' => '→', 'mid_size' => 2 ] ); ?>
                </div>

            <?php else : ?>
                <p class="text-center py-5"><?php esc_html_e( 'No products found.', 'rudraksh-silver-art' ); ?></p>
            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer();
