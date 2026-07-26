<?php
$section_title    = $attributes['sectionTitle']    ?? 'Browse by Category';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$bg_color         = $attributes['bgColor']         ?? '#fdfaf5';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';

$cats = get_terms( [ 'taxonomy' => 'rsa_product_cat', 'hide_empty' => false ] );
if ( is_wp_error( $cats ) || empty( $cats ) ) return;
?>
<section class="rsa-product-cats wp-block-rudraksh-product-categories"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <div class="row g-4 justify-content-center">
            <?php foreach ( $cats as $i => $cat ) :
                $img = rsa_resolve_image_url( get_term_meta( $cat->term_id, 'rsa_cat_image', true ), 'medium_large' );
            ?>
            <div class="col-6 col-md-4 col-lg-3" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="rsa-cat-card">
                    <div class="rsa-cat-card__image">
                        <?php if ( $img ) : ?>
                            <img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $cat->name ); ?>" loading="lazy">
                        <?php else : ?>
                            <div class="rsa-cat-card__placeholder" aria-hidden="true">✦</div>
                        <?php endif; ?>
                    </div>
                    <div class="rsa-cat-card__body">
                        <h3 class="rsa-cat-card__name"><?php echo esc_html( $cat->name ); ?></h3>
                        <span class="rsa-cat-card__count"><?php printf( _n( '%d product', '%d products', $cat->count, 'rudraksh-silver-art' ), $cat->count ); ?></span>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
