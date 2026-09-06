<?php
/**
 * Homepage: About Section
 */
$badge  = rsa_get( 'rsa_about_badge', '' );
$title  = rsa_get( 'rsa_about_heading', '' );
$desc   = rsa_get( 'rsa_about_description', '' );
$about_images = rsa_get_about_images();
$img1   = $about_images['primary'];
$img2   = $about_images['secondary'];
$btn1t  = rsa_get( 'rsa_about_btn1_text', '' );
$btn1u  = rsa_get( 'rsa_about_btn1_url', '' );
$btn2t  = rsa_get( 'rsa_about_btn2_text', '' );
$btn2u  = rsa_get( 'rsa_about_btn2_url', '' );
$feats  = [];
for ( $i = 1; $i <= 5; $i++ ) {
    $f = rsa_get( "rsa_about_feature{$i}", '' );
    if ( $f ) $feats[] = $f;
}
?>

<section class="rsa-about wp-block-rudraksh-about-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Images -->
            <div class="col-lg-5" data-animation="fade-right">
                <div class="rsa-about__images">
                    <?php if ( $img1 ) : ?>
                        <div class="rsa-about__img-primary">
                            <?php
                            rsa_responsive_img( [
                                'src'     => $img1,
                                'alt'     => __( 'Silver artisan at work', 'rudraksh-silver-art' ),
                                'loading' => 'lazy',
                                'sizes'   => '(max-width: 991px) 100vw, 42vw',
                            ] );
                            ?>
                        </div>
                    <?php endif; ?>
                    <?php if ( $img2 ) : ?>
                        <div class="rsa-about__img-secondary">
                            <?php
                            rsa_responsive_img( [
                                'src'     => $img2,
                                'alt'     => __( 'Silvercraft workshop in Mathura', 'rudraksh-silver-art' ),
                                'loading' => 'lazy',
                                'sizes'   => '(max-width: 991px) 60vw, 28vw',
                            ] );
                            ?>
                        </div>
                    <?php endif; ?>
                    <div class="rsa-about__experience-badge">
                        <?php
                        $years       = trim( (string) rsa_get( 'rsa_about_years', '' ) );
                        $years_label = trim( (string) rsa_get( 'rsa_about_years_label', '' ) );
                        ?>
                        <?php if ( $years !== '' ) : ?>
                            <span class="rsa-about__exp-number"><?php echo esc_html( $years ); ?></span>
                        <?php endif; ?>
                        <?php if ( $years_label !== '' ) : ?>
                            <span class="rsa-about__exp-text"><?php echo esc_html( $years_label ); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="col-lg-7" data-animation="fade-left">
                <?php if ( $badge ) : ?>
                    <span class="rsa-section-badge"><?php echo esc_html( $badge ); ?></span>
                <?php endif; ?>
                <?php if ( $title ) : ?>
                    <h2 class="rsa-section-title mt-2"><?php echo esc_html( $title ); ?></h2>
                <?php endif; ?>
                <?php if ( $desc ) : ?>
                    <div class="rsa-about__description">
                        <?php
                        $paragraphs = preg_split( '/\n\s*\n/', (string) $desc );
                        foreach ( $paragraphs as $paragraph ) :
                            $paragraph = trim( $paragraph );
                            if ( $paragraph === '' ) {
                                continue;
                            }
                            ?>
                            <p><?php echo nl2br( esc_html( $paragraph ) ); ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ( ! empty( $feats ) ) : ?>
                    <ul class="rsa-about__features">
                        <?php foreach ( $feats as $feat ) : ?>
                            <li class="rsa-about__feature-item">
                                <span class="rsa-about__feature-icon" aria-hidden="true">✦</span>
                                <?php echo esc_html( $feat ); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <?php if ( $btn1t || $btn2t ) : ?>
                <div class="rsa-about__actions">
                    <?php if ( $btn1t ) : ?>
                        <a href="<?php echo esc_url( rsa_page_url( $btn1u ) ); ?>" class="rsa-btn rsa-btn--primary"><?php echo esc_html( $btn1t ); ?></a>
                    <?php endif; ?>
                    <?php if ( $btn2t ) : ?>
                        <a href="<?php echo esc_url( rsa_page_url( $btn2u ) ); ?>" class="rsa-btn rsa-btn--outline"><?php echo esc_html( $btn2t ); ?></a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>
