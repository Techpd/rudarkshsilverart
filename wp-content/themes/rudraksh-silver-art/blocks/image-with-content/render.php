<?php
$image       = $attributes['image']          ?? [];
$badge       = $attributes['badge']          ?? '';
$heading     = $attributes['heading']        ?? '';
$description = $attributes['description']    ?? '';
$btn_text    = $attributes['primaryBtnText'] ?? '';
$btn_url     = $attributes['primaryBtnUrl']  ?? '#contact';
$img_pos     = $attributes['imagePosition']  ?? 'left';
$bg_color    = $attributes['bgColor']        ?? '';
$pt          = $attributes['paddingTop']     ?? '80px';
$pb          = $attributes['paddingBottom']  ?? '80px';
$row_class   = $img_pos === 'right' ? 'flex-row-reverse' : '';
?>
<section class="rsa-image-content wp-block-rudraksh-image-with-content"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="row align-items-center g-5 <?php echo esc_attr( $row_class ); ?>">
            <div class="col-lg-6" data-animation="fade-right">
                <?php if ( ! empty( $image['url'] ) ) : ?>
                    <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $image['alt'] ?? '' ); ?>" class="img-fluid rsa-image-content__img" loading="lazy">
                <?php endif; ?>
            </div>
            <div class="col-lg-6" data-animation="fade-left">
                <?php if ( $badge ) : ?><span class="rsa-section-badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
                <?php if ( $heading ) : ?><h2 class="rsa-image-content__heading"><?php echo wp_kses_post( $heading ); ?></h2><?php endif; ?>
                <?php if ( $description ) : ?><div class="rsa-image-content__desc"><?php echo wp_kses_post( $description ); ?></div><?php endif; ?>
                <?php if ( $btn_text ) : ?>
                    <a href="<?php echo esc_url( rsa_page_url( $btn_url ) ); ?>" class="rsa-btn rsa-btn--primary mt-3"><?php echo esc_html( $btn_text ); ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
