<?php
/**
 * Shared products grid — used on archive and Products page.
 */
?>
<section class="rsa-products-section" style="padding:80px 0;">
    <div class="container">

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

        <?php
        $query = $args['query'] ?? null;
        if ( ! $query instanceof WP_Query ) {
            $query = new WP_Query( [
                'post_type'      => 'rsa_product',
                'posts_per_page' => 12,
                'post_status'    => 'publish',
                'paged'          => max( 1, get_query_var( 'paged' ) ?: get_query_var( 'page' ) ?: 1 ),
            ] );
        }
        ?>

        <?php if ( $query->have_posts() ) : ?>
            <div class="row g-4 rsa-products-grid">
                <?php while ( $query->have_posts() ) : $query->the_post();
                    $product_cats = wp_get_post_terms( get_the_ID(), 'rsa_product_cat', [ 'fields' => 'slugs' ] );
                    $cat_classes  = implode( ' ', (array) $product_cats );
                    $badge        = rsa_field( get_the_ID(), 'rsa_product_badge', '' );
                    $short_desc   = rsa_field( get_the_ID(), 'rsa_product_short_desc', '' );
                ?>
                <div class="col-md-6 col-lg-4 rsa-product-item <?php echo esc_attr( $cat_classes ); ?>" data-animation="fade-up">
                    <article class="rsa-product-card">
                        <div class="rsa-product-card__image-wrap">
                            <?php rsa_product_card_image( get_the_ID(), get_the_title() ); ?>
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
                <?php
                echo paginate_links( [
                    'total'   => $query->max_num_pages,
                    'current' => max( 1, get_query_var( 'paged' ) ?: get_query_var( 'page' ) ?: 1 ),
                    'prev_text' => '←',
                    'next_text' => '→',
                ] );
                ?>
            </div>
            <?php wp_reset_postdata(); ?>

        <?php else : ?>
            <p class="text-center py-5"><?php esc_html_e( 'No products found.', 'rudraksh-silver-art' ); ?></p>
        <?php endif; ?>

    </div>
</section>
