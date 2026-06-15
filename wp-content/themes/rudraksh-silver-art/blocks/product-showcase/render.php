<?php
$section_title    = $attributes['sectionTitle']    ?? '';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$category         = $attributes['category']        ?? '';
$posts_per_page   = absint( $attributes['postsPerPage'] ?? 9 );
$columns          = absint( $attributes['columns']      ?? 3 );
$show_filter      = $attributes['showFilter']      ?? true;
$show_badge       = $attributes['showBadge']       ?? true;
$cta_type         = $attributes['ctaType']         ?? 'whatsapp';
$cta_text         = $attributes['ctaText']         ?? 'Enquire Now';
$show_view_all    = $attributes['showViewAll']      ?? true;
$view_all_text    = $attributes['viewAllText']       ?? 'View All Products';
$view_all_url     = $attributes['viewAllUrl']        ?? '/products';
$bg_color         = $attributes['bgColor']          ?? '';
$pt               = $attributes['paddingTop']        ?? '80px';
$pb               = $attributes['paddingBottom']     ?? '80px';

$tax_query = [];
if ( $category ) {
    $tax_query[] = [ 'taxonomy' => 'rsa_product_cat', 'field' => 'slug', 'terms' => $category ];
}

$query_args = [
    'post_type'      => 'rsa_product',
    'posts_per_page' => $posts_per_page,
    'post_status'    => 'publish',
    'tax_query'      => $tax_query ?: null,
];

$products = new WP_Query( array_filter( $query_args ) );

$col_class = match( $columns ) {
    2       => 'col-md-6',
    4       => 'col-md-6 col-lg-3',
    default => 'col-md-6 col-lg-4',
};

$categories = get_terms( [ 'taxonomy' => 'rsa_product_cat', 'hide_empty' => true ] );
?>
<section
    class="rsa-products-showcase wp-block-rudraksh-product-showcase"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;"
>
    <div class="container">

        <?php if ( $section_title || $section_subtitle ) : ?>
            <div class="rsa-section-header text-center" data-animation="fade-up">
                <?php if ( $section_title ) : ?>
                    <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
                <?php endif; ?>
                <?php if ( $section_subtitle ) : ?>
                    <p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
                <?php endif; ?>
                <span class="rsa-section-divider" aria-hidden="true"></span>
            </div>
        <?php endif; ?>

        <?php if ( $show_filter && ! empty( $categories ) && ! is_wp_error( $categories ) ) : ?>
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
                <?php while ( $products->have_posts() ) : $products->the_post();
                    $product_id    = get_the_ID();
                    $badge         = get_field( 'rsa_product_badge', $product_id );
                    $short_desc    = get_field( 'rsa_product_short_desc', $product_id );
                    $cta_type_val  = get_field( 'rsa_product_cta_type', $product_id ) ?: $cta_type;
                    $customizable  = get_field( 'rsa_product_customizable', $product_id );
                    $cats          = wp_get_post_terms( $product_id, 'rsa_product_cat', [ 'fields' => 'slugs' ] );
                    $cat_classes   = implode( ' ', (array) $cats );

                    $cta_url = match( $cta_type_val ) {
                        'whatsapp' => rsa_whatsapp_url( "Hi! I'm interested in: " . get_the_title() ),
                        'phone'    => rsa_phone_url(),
                        'email'    => 'mailto:' . rsa_option( 'rsa_email_address', '' ),
                        default    => get_permalink() . '#inquiry',
                    };
                ?>
                <div class="<?php echo esc_attr( $col_class ); ?> rsa-product-item <?php echo esc_attr( $cat_classes ); ?>" data-animation="fade-up" data-delay="<?php echo (int) ( ( $products->current_post % $columns ) * 100 ); ?>">
                    <article class="rsa-product-card">
                        <div class="rsa-product-card__image-wrap">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                    <?php the_post_thumbnail( 'rsa-product', [ 'class' => 'rsa-product-card__image', 'loading' => 'lazy' ] ); ?>
                                </a>
                            <?php else : ?>
                                <?php echo rsa_product_placeholder_html( get_the_title() ); ?>
                            <?php endif; ?>
                            <?php if ( $show_badge && $badge ) : ?>
                                <span class="rsa-product-card__badge"><?php echo esc_html( $badge ); ?></span>
                            <?php endif; ?>
                            <?php if ( $customizable ) : ?>
                                <span class="rsa-product-card__custom-badge"><?php esc_html_e( 'Customisable', 'rudraksh-silver-art' ); ?></span>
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
                            <?php if ( $short_desc ) : ?>
                                <p class="rsa-product-card__desc"><?php echo esc_html( rsa_excerpt( $short_desc, 15 ) ); ?></p>
                            <?php endif; ?>
                            <a href="<?php echo esc_url( $cta_url ); ?>"
                               class="rsa-btn rsa-btn--primary rsa-btn--sm rsa-product-card__cta"
                               <?php echo $cta_type_val === 'whatsapp' ? 'target="_blank" rel="noopener"' : ''; ?>
                            >
                                <?php echo esc_html( $cta_text ); ?>
                            </a>
                        </div>
                    </article>
                </div>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        <?php else : ?>
            <p class="text-center"><?php esc_html_e( 'No products found.', 'rudraksh-silver-art' ); ?></p>
        <?php endif; ?>

        <?php if ( $show_view_all && $view_all_url ) : ?>
            <div class="text-center mt-5" data-animation="fade-up">
                <a href="<?php echo esc_url( $view_all_url ); ?>" class="rsa-btn rsa-btn--secondary rsa-btn--lg">
                    <?php echo esc_html( $view_all_text ); ?>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>
