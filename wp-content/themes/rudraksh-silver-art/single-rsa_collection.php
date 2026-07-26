<?php get_header(); ?>

<?php while ( have_posts() ) : the_post();
    $collection_id = get_the_ID();
    $highlight     = rsa_field( $collection_id, 'rsa_col_highlight', '' );
    $product_ids   = rsa_field( $collection_id, 'rsa_col_products', [] );
    if ( ! is_array( $product_ids ) ) {
        $product_ids = [];
    }
    $banner_url = rsa_resolve_image_url( rsa_field( $collection_id, 'rsa_col_banner', '' ), 'rsa-wide' );
    if ( ! $banner_url && has_post_thumbnail() && ! rsa_is_placeholder_thumbnail( $collection_id ) ) {
        $banner_url = get_the_post_thumbnail_url( $collection_id, 'rsa-wide' ) ?: '';
    }
?>
<main class="rsa-main" role="main">

    <?php
    get_template_part( 'template-parts/inner/page', 'hero', [
        'badge'    => __( 'Collection', 'rudraksh-silver-art' ),
        'title'    => get_the_title(),
        'subtitle' => $highlight ?: get_the_excerpt(),
        'bg_url'   => $banner_url,
    ] );
    ?>

    <section class="py-5">
        <div class="container">
            <?php if ( get_the_content() ) : ?>
                <div class="row mb-5">
                    <div class="col-lg-8 mx-auto entry-content text-center">
                        <?php the_content(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $product_ids ) ) : ?>
                <h2 class="rsa-section-title text-center mb-5"><?php esc_html_e( 'Products in This Collection', 'rudraksh-silver-art' ); ?></h2>
                <div class="row g-4 rsa-products-grid">
                    <?php
                    $products = new WP_Query( [
                        'post_type'      => 'rsa_product',
                        'post__in'       => array_map( 'intval', $product_ids ),
                        'posts_per_page' => -1,
                        'post_status'    => 'publish',
                        'orderby'        => 'post__in',
                    ] );
                    while ( $products->have_posts() ) : $products->the_post();
                        $badge = rsa_field( get_the_ID(), 'rsa_product_badge', '' );
                        $short = rsa_field( get_the_ID(), 'rsa_product_short_desc', '' );
                    ?>
                        <div class="col-md-6 col-lg-4">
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
                                    <h3 class="rsa-product-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                    <?php if ( $short ) : ?>
                                        <p class="rsa-product-card__desc"><?php echo esc_html( rsa_excerpt( $short, 12 ) ); ?></p>
                                    <?php endif; ?>
                                    <a href="<?php echo esc_url( rsa_whatsapp_url( 'Interested in: ' . get_the_title() ) ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--primary rsa-btn--sm"><?php esc_html_e( 'Enquire Now', 'rudraksh-silver-art' ); ?></a>
                                </div>
                            </article>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            <?php else : ?>
                <p class="text-center text-muted"><?php esc_html_e( 'Assign products to this collection from the Collection Details panel in the admin.', 'rudraksh-silver-art' ); ?></p>
            <?php endif; ?>

            <div class="text-center mt-5">
                <a href="<?php echo esc_url( get_post_type_archive_link( 'rsa_collection' ) ); ?>" class="rsa-btn rsa-btn--secondary">
                    <?php esc_html_e( '← All Collections', 'rudraksh-silver-art' ); ?>
                </a>
            </div>
        </div>
    </section>

</main>

<?php endwhile; ?>
<?php get_footer();
