<?php get_header(); ?>

<?php while ( have_posts() ) : the_post();
    $product_id     = get_the_ID();
    $gallery        = get_field( 'rsa_product_gallery', $product_id )   ?: [];
    $short_desc     = get_field( 'rsa_product_short_desc', $product_id ) ?: '';
    $features       = get_field( 'rsa_product_features', $product_id )  ?: [];
    $specs          = get_field( 'rsa_product_specs', $product_id )     ?: [];
    $cta_text       = get_field( 'rsa_product_cta_text', $product_id )  ?: __( 'Enquire Now', 'rudraksh-silver-art' );
    $cta_type       = get_field( 'rsa_product_cta_type', $product_id )  ?: 'whatsapp';
    $badge          = get_field( 'rsa_product_badge', $product_id )     ?: '';
    $purity         = get_field( 'rsa_product_purity', $product_id )    ?: '';
    $weight         = get_field( 'rsa_product_weight', $product_id )    ?: '';
    $customizable   = get_field( 'rsa_product_customizable', $product_id );
    $related_ids    = get_field( 'rsa_product_related', $product_id )   ?: [];

    $cta_url = match( $cta_type ) {
        'whatsapp' => rsa_whatsapp_url( __( "Hi! I'm interested in: ", 'rudraksh-silver-art' ) . get_the_title() ),
        'phone'    => rsa_phone_url(),
        'email'    => 'mailto:' . rsa_option( 'rsa_email_address', '' ),
        default    => '#inquiry',
    };

    $categories = get_the_terms( $product_id, 'rsa_product_cat' );
?>
<main class="rsa-main" role="main">

    <!-- Breadcrumb -->
    <div class="rsa-breadcrumb">
        <div class="container">
            <nav class="rsa-breadcrumb__nav" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url() ); ?>"><?php esc_html_e( 'Home', 'rudraksh-silver-art' ); ?></a>
                <span class="rsa-breadcrumb__separator" aria-hidden="true">/</span>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'rsa_product' ) ); ?>"><?php esc_html_e( 'Products', 'rudraksh-silver-art' ); ?></a>
                <?php if ( $categories && ! is_wp_error( $categories ) ) : ?>
                    <span class="rsa-breadcrumb__separator" aria-hidden="true">/</span>
                    <a href="<?php echo esc_url( get_term_link( $categories[0] ) ); ?>"><?php echo esc_html( $categories[0]->name ); ?></a>
                <?php endif; ?>
                <span class="rsa-breadcrumb__separator" aria-hidden="true">/</span>
                <span class="rsa-breadcrumb__current"><?php the_title(); ?></span>
            </nav>
        </div>
    </div>

    <!-- Product Detail -->
    <section class="rsa-single-product py-5">
        <div class="container">
            <div class="row g-5 align-items-start">

                <!-- Gallery -->
                <div class="col-lg-6">
                    <div class="rsa-single-product__gallery" data-animation="fade-right">
                        <div class="rsa-single-product__main-img">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <img id="rsa-main-product-img"
                                     src="<?php echo esc_url( get_the_post_thumbnail_url( null, 'rsa-product' ) ); ?>"
                                     alt="<?php the_title_attribute(); ?>"
                                     class="img-fluid" loading="eager" fetchpriority="high"
                                     style="transition: opacity 0.2s ease; border-radius: 12px;">
                            <?php else : ?>
                                <?php echo rsa_product_placeholder_html( get_the_title(), 'rsa-single-product__placeholder' ); ?>
                            <?php endif; ?>
                        </div>

                        <?php if ( ! empty( $gallery ) ) : ?>
                            <div class="rsa-single-product__thumbnails rsa-product-gallery-lightbox">
                                <?php foreach ( $gallery as $i => $img ) : ?>
                                    <a href="<?php echo esc_url( $img['url'] ); ?>"
                                       class="rsa-single-product__thumb <?php echo $i === 0 ? 'active' : ''; ?>"
                                       data-lightbox="product-gallery"
                                       aria-label="<?php echo esc_attr( $img['alt'] ?: get_the_title() . ' image ' . ( $i + 1 ) ); ?>">
                                        <img src="<?php echo esc_url( $img['sizes']['thumbnail'] ?? $img['url'] ); ?>"
                                             alt="<?php echo esc_attr( $img['alt'] ?: '' ); ?>" loading="lazy">
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Details -->
                <div class="col-lg-6" data-animation="fade-left">

                    <?php if ( $badge ) : ?>
                        <div class="rsa-single-product__badge">
                            <span class="rsa-section-badge"><?php echo esc_html( $badge ); ?></span>
                        </div>
                    <?php endif; ?>

                    <h1 class="rsa-single-product__title"><?php the_title(); ?></h1>

                    <?php if ( $purity || $weight ) : ?>
                        <div class="d-flex gap-3 mb-4">
                            <?php if ( $purity ) : ?>
                                <span class="badge bg-light text-dark border px-3 py-2 fs-7">🔮 <?php echo esc_html( $purity ); ?></span>
                            <?php endif; ?>
                            <?php if ( $weight ) : ?>
                                <span class="badge bg-light text-dark border px-3 py-2 fs-7">⚖️ <?php echo esc_html( $weight ); ?></span>
                            <?php endif; ?>
                            <?php if ( $customizable ) : ?>
                                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning px-3 py-2 fs-7">✏️ <?php esc_html_e( 'Customisable', 'rudraksh-silver-art' ); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ( $short_desc ) : ?>
                        <p class="rsa-single-product__short-desc"><?php echo wp_kses_post( $short_desc ); ?></p>
                    <?php endif; ?>

                    <?php if ( ! empty( $features ) ) : ?>
                        <ul class="rsa-single-product__features">
                            <?php foreach ( $features as $feat ) : ?>
                                <li><?php echo esc_html( $feat['feature'] ?? '' ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ( ! empty( $specs ) ) : ?>
                        <div class="rsa-single-product__specs mb-5">
                            <table>
                                <?php foreach ( $specs as $spec ) : ?>
                                    <tr>
                                        <td><?php echo esc_html( $spec['label'] ?? '' ); ?></td>
                                        <td><?php echo esc_html( $spec['value'] ?? '' ); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </div>
                    <?php endif; ?>

                    <div class="rsa-single-product__actions">
                        <a href="<?php echo esc_url( $cta_url ); ?>"
                           class="rsa-btn rsa-btn--primary rsa-btn--lg"
                           <?php echo $cta_type === 'whatsapp' ? 'target="_blank" rel="noopener"' : ''; ?>>
                            <?php echo esc_html( $cta_text ); ?>
                        </a>
                        <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener"
                           class="rsa-btn rsa-btn--whatsapp rsa-btn--lg">
                            💬 <?php esc_html_e( 'WhatsApp', 'rudraksh-silver-art' ); ?>
                        </a>
                    </div>

                    <!-- Trust signals -->
                    <div class="d-flex flex-wrap gap-3 mt-4 pt-4 border-top">
                        <small class="d-flex align-items-center gap-1 text-muted">🛡️ <?php esc_html_e( 'BIS Hallmarked', 'rudraksh-silver-art' ); ?></small>
                        <small class="d-flex align-items-center gap-1 text-muted">🚚 <?php esc_html_e( 'Free Shipping', 'rudraksh-silver-art' ); ?></small>
                        <small class="d-flex align-items-center gap-1 text-muted">↩️ <?php esc_html_e( '30-Day Guarantee', 'rudraksh-silver-art' ); ?></small>
                    </div>

                </div>
            </div>

            <!-- Full Description -->
            <?php if ( have_posts() && get_the_content() ) : ?>
                <div class="row mt-5 pt-5 border-top">
                    <div class="col-lg-8">
                        <h2 class="h3 mb-4"><?php esc_html_e( 'Product Description', 'rudraksh-silver-art' ); ?></h2>
                        <div class="entry-content"><?php the_content(); ?></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Inquiry Form Anchor -->
    <span id="inquiry" tabindex="-1"></span>
    <?php get_template_part( 'templates/partials/inquiry-form-section' ); ?>

    <!-- Related Products -->
    <?php if ( ! empty( $related_ids ) ) : ?>
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="rsa-section-title text-center mb-5"><?php esc_html_e( 'You May Also Like', 'rudraksh-silver-art' ); ?></h2>
                <div class="row g-4">
                    <?php
                    $related_query = new WP_Query( [ 'post_type' => 'rsa_product', 'post__in' => $related_ids, 'posts_per_page' => 4, 'post_status' => 'publish' ] );
                    while ( $related_query->have_posts() ) : $related_query->the_post();
                    ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="rsa-product-card">
                            <div class="rsa-product-card__image-wrap">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                        <?php the_post_thumbnail( 'rsa-thumb', [ 'class' => 'rsa-product-card__image', 'loading' => 'lazy' ] ); ?>
                                    </a>
                                <?php else : ?>
                                    <?php echo rsa_product_placeholder_html( get_the_title() ); ?>
                                <?php endif; ?>
                            </div>
                            <div class="rsa-product-card__body">
                                <h3 class="rsa-product-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <a href="<?php echo esc_url( rsa_whatsapp_url( 'Interested in: ' . get_the_title() ) ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--primary rsa-btn--sm"><?php esc_html_e( 'Enquire', 'rudraksh-silver-art' ); ?></a>
                            </div>
                        </article>
                    </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php endwhile; ?>
<?php get_footer();
