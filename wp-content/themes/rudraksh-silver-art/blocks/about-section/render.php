<?php
$image         = $attributes['image']          ?? [];
$sec_image     = $attributes['secondaryImage'] ?? [];
$badge         = $attributes['badge']          ?? 'Our Legacy';
$heading       = $attributes['heading']        ?? '38 Years of Silver Mastery';
$description   = $attributes['description']    ?? 'Rudraksh Silver Art has been creating magnificent silver masterpieces for over three decades. From sacred idols to bespoke gifts, every creation embodies devotion, skill, and timeless artistry.';
$features      = $attributes['features']       ?? [
    [ 'text' => '925 Sterling Silver — BIS Hallmarked' ],
    [ 'text' => 'Over 10,000 pieces crafted' ],
    [ 'text' => 'Trusted by 5,000+ families across India' ],
    [ 'text' => '100% customisable to your specifications' ],
];
$btn1_text     = $attributes['primaryBtnText']  ?? 'Our Products';
$btn1_url      = $attributes['primaryBtnUrl']   ?? '/products';
$btn2_text     = $attributes['secondaryBtnText'] ?? 'Contact Us';
$btn2_url      = $attributes['secondaryBtnUrl']  ?? '#contact';
$img_position  = $attributes['imagePosition']  ?? 'left';
$bg_color      = $attributes['bgColor']        ?? '';
$pt            = $attributes['paddingTop']      ?? '80px';
$pb            = $attributes['paddingBottom']   ?? '80px';

$row_reverse   = $img_position === 'right' ? 'flex-row-reverse' : '';
?>
<section
    class="rsa-about-section wp-block-rudraksh-about-section"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;"
>
    <div class="container">
        <div class="row align-items-center g-5 <?php echo esc_attr( $row_reverse ); ?>">

            <!-- Image column -->
            <div class="col-lg-6" data-animation="fade-right">
                <div class="rsa-about__images">
                    <?php if ( ! empty( $image['url'] ) ) : ?>
                        <div class="rsa-about__image-primary">
                            <img src="<?php echo esc_url( $image['url'] ); ?>"
                                 alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>"
                                 class="rsa-about__img"
                                 loading="lazy" decoding="async">
                        </div>
                    <?php endif; ?>
                    <?php if ( ! empty( $sec_image['url'] ) ) : ?>
                        <div class="rsa-about__image-secondary">
                            <img src="<?php echo esc_url( $sec_image['url'] ); ?>"
                                 alt="<?php echo esc_attr( $sec_image['alt'] ?? '' ); ?>"
                                 class="rsa-about__img-secondary"
                                 loading="lazy" decoding="async">
                        </div>
                    <?php endif; ?>
                    <div class="rsa-about__badge-float" aria-hidden="true">
                        <span class="rsa-about__years">38<sup>+</sup></span>
                        <span class="rsa-about__years-label">Years of<br>Expertise</span>
                    </div>
                </div>
            </div>

            <!-- Content column -->
            <div class="col-lg-6" data-animation="fade-left">
                <?php if ( $badge ) : ?>
                    <span class="rsa-section-badge"><?php echo esc_html( $badge ); ?></span>
                <?php endif; ?>
                <?php if ( $heading ) : ?>
                    <h2 class="rsa-about__heading"><?php echo wp_kses_post( $heading ); ?></h2>
                <?php endif; ?>
                <?php if ( $description ) : ?>
                    <div class="rsa-about__description"><?php echo wp_kses_post( $description ); ?></div>
                <?php endif; ?>

                <?php if ( ! empty( $features ) ) : ?>
                    <ul class="rsa-about__features">
                        <?php foreach ( $features as $feat ) : ?>
                            <li class="rsa-about__feature-item">
                                <span class="rsa-about__feature-icon" aria-hidden="true">✦</span>
                                <?php echo esc_html( $feat['text'] ?? $feat ); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="rsa-about__actions">
                    <?php if ( $btn1_text ) : ?>
                        <a href="<?php echo esc_url( rsa_page_url( $btn1_url ) ); ?>" class="rsa-btn rsa-btn--primary">
                            <?php echo esc_html( $btn1_text ); ?>
                        </a>
                    <?php endif; ?>
                    <?php if ( $btn2_text ) : ?>
                        <a href="<?php echo esc_url( rsa_page_url( $btn2_url ) ); ?>" class="rsa-btn rsa-btn--outline">
                            <?php echo esc_html( $btn2_text ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</section>
