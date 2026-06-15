<?php
/**
 * Homepage: Product Showcase — queries rsa_product CPT
 */
$title    = rsa_get( 'rsa_products_title',    'Our Finest Creations' );
$subtitle = rsa_get( 'rsa_products_subtitle', 'Handpicked from our master artisans — each piece a testament to silver craftsmanship.' );
$limit    = max( 12, (int) rsa_get( 'rsa_products_count', 6 ) );

$idol_ids = get_posts( [
    'post_type'      => 'rsa_product',
    'posts_per_page' => 6,
    'post_status'    => 'publish',
    'fields'         => 'ids',
    'tax_query'      => [
        [
            'taxonomy' => 'rsa_product_cat',
            'field'    => 'slug',
            'terms'    => 'silver-idols',
        ],
    ],
    'orderby'        => 'title',
    'order'          => 'ASC',
] );

$all_ids = get_posts( [
    'post_type'      => 'rsa_product',
    'posts_per_page' => $limit,
    'post_status'    => 'publish',
    'fields'         => 'ids',
    'orderby'        => 'title',
    'order'          => 'ASC',
] );

$ordered_ids = array_values( array_unique( array_merge( $idol_ids, $all_ids ) ) );
$ordered_ids = array_slice( $ordered_ids, 0, $limit );

$products = new WP_Query( [
    'post_type'      => 'rsa_product',
    'post__in'       => $ordered_ids,
    'posts_per_page' => count( $ordered_ids ),
    'post_status'    => 'publish',
    'orderby'        => 'post__in',
] );
?>

<section class="rsa-products-section">
    <div class="container">
        <?php rsa_section_header( 'Featured Products', $title, $subtitle ); ?>

        <?php
        $categories = get_terms( [ 'taxonomy' => 'rsa_product_cat', 'hide_empty' => true ] );
        if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
            <div class="rsa-filter-bar" data-animation="fade-up" data-delay="100">
                <button class="rsa-filter-btn active" data-filter="*"><?php esc_html_e( 'All', 'rudraksh-silver-art' ); ?></button>
                <?php foreach ( $categories as $cat ) : ?>
                    <button class="rsa-filter-btn" data-filter="<?php echo esc_attr( $cat->slug ); ?>">
                        <?php echo esc_html( $cat->name ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ( $products->have_posts() ) : ?>
            <div class="row g-4 rsa-products-grid" data-animation-group>
                <?php $i = 0; while ( $products->have_posts() ) : $products->the_post();
                    $cats      = wp_get_post_terms( get_the_ID(), 'rsa_product_cat', [ 'fields' => 'slugs' ] );
                    $cat_class = implode( ' ', (array) $cats );
                    $badge_val = get_post_meta( get_the_ID(), 'rsa_product_badge', true );
                    $short     = get_post_meta( get_the_ID(), 'rsa_product_short_desc', true ) ?: get_the_excerpt();
                    $wa_url    = rsa_whatsapp_url( "Hi! I'm interested in: " . get_the_title() );
                ?>
                    <div class="col-md-6 col-lg-4 rsa-product-item <?php echo esc_attr( $cat_class ); ?>"
                         data-animation="fade-up" data-delay="<?php echo ( $i % 3 ) * 100; ?>">
                        <article class="rsa-product-card">
                            <div class="rsa-product-card__image-wrap">
                                <?php rsa_product_card_image( get_the_ID(), get_the_title() ); ?>
                                <?php if ( $badge_val ) : ?>
                                    <span class="rsa-product-card__badge"><?php echo esc_html( $badge_val ); ?></span>
                                <?php endif; ?>
                                <div class="rsa-product-card__overlay">
                                    <a href="<?php the_permalink(); ?>" class="rsa-product-card__quick-view">
                                        <?php esc_html_e( 'View Details', 'rudraksh-silver-art' ); ?>
                                    </a>
                                </div>
                            </div>
                            <div class="rsa-product-card__body">
                                <h3 class="rsa-product-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <?php if ( $short ) : ?>
                                    <p class="rsa-product-card__desc"><?php echo esc_html( rsa_excerpt( $short, 12 ) ); ?></p>
                                <?php endif; ?>
                                <a href="<?php echo esc_url( $wa_url ); ?>" class="rsa-btn rsa-btn--primary rsa-btn--sm rsa-product-card__cta" target="_blank" rel="noopener">
                                    <?php esc_html_e( 'Enquire Now', 'rudraksh-silver-art' ); ?>
                                </a>
                            </div>
                        </article>
                    </div>
                <?php $i++; endwhile; wp_reset_postdata(); ?>
            </div>

            <div class="text-center mt-5" data-animation="fade-up">
                <a href="<?php echo esc_url( rsa_page_url( '/products/' ) ); ?>" class="rsa-btn rsa-btn--secondary rsa-btn--lg">
                    <?php esc_html_e( 'View All Products', 'rudraksh-silver-art' ); ?>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        <?php else : ?>
            <p class="text-center"><?php esc_html_e( 'No products found.', 'rudraksh-silver-art' ); ?></p>
        <?php endif; ?>
    </div>
</section>
