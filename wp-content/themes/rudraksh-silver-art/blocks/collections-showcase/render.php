<?php
$section_title    = $attributes['sectionTitle']    ?? 'Our Collections';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$bg_color         = $attributes['bgColor']         ?? '';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';

$collections = new WP_Query( [ 'post_type' => 'rsa_collection', 'posts_per_page' => 6, 'post_status' => 'publish' ] );
if ( ! $collections->have_posts() ) return;
?>
<section class="rsa-collections wp-block-rudraksh-collections-showcase"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <div class="row g-4">
            <?php $i = 0; while ( $collections->have_posts() ) : $collections->the_post();
                $highlight = get_field( 'rsa_col_highlight' );
            ?>
            <div class="col-md-6 col-lg-4" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                <a href="<?php the_permalink(); ?>" class="rsa-collection-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="rsa-collection-card__image">
                            <?php the_post_thumbnail( 'rsa-wide', [ 'class' => 'rsa-collection-card__img', 'loading' => 'lazy' ] ); ?>
                            <div class="rsa-collection-card__overlay"></div>
                        </div>
                    <?php endif; ?>
                    <div class="rsa-collection-card__body">
                        <h3 class="rsa-collection-card__title"><?php the_title(); ?></h3>
                        <?php if ( $highlight ) : ?><p class="rsa-collection-card__highlight"><?php echo esc_html( $highlight ); ?></p><?php endif; ?>
                        <span class="rsa-collection-card__link"><?php esc_html_e( 'Explore →', 'rudraksh-silver-art' ); ?></span>
                    </div>
                </a>
            </div>
            <?php $i++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
