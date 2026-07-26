<?php
/**
 * Reusable inner-page hero banner.
 *
 * @var array $args {
 *   @type string $badge
 *   @type string $title
 *   @type string $subtitle
 *   @type string $bg_url
 * }
 */
$badge    = $args['badge']    ?? '';
$title    = $args['title']    ?? '';
$subtitle = $args['subtitle'] ?? '';
$bg_url   = $args['bg_url']   ?? '';
$style    = $bg_url ? '' : 'background:#2b2118;';
?>
<div class="rsa-page-hero" style="<?php echo esc_attr( $style ); ?>padding:80px 0;color:#fff;text-align:center;position:relative;overflow:hidden;">
    <?php if ( $bg_url ) : ?>
        <div class="rsa-page-hero__bg" aria-hidden="true" style="position:absolute;inset:0;">
            <img src="<?php echo esc_url( $bg_url ); ?>" alt="" style="width:100%;height:100%;object-fit:cover;" loading="eager">
            <div style="position:absolute;inset:0;background:rgba(43,33,24,.75);"></div>
        </div>
    <?php endif; ?>
    <div class="container" style="position:relative;z-index:1;">
        <?php if ( $badge ) : ?>
            <span class="rsa-section-badge rsa-section-badge--light"><?php echo esc_html( $badge ); ?></span>
        <?php endif; ?>
        <?php if ( $title ) : ?>
            <h1 class="rsa-page-hero__title rsa-section-title" style="color:#fff;margin-top:12px;"><?php echo wp_kses_post( $title ); ?></h1>
        <?php endif; ?>
        <?php if ( $subtitle ) : ?>
            <p class="rsa-section-subtitle" style="color:rgba(255,255,255,.85);max-width:640px;margin:1rem auto 0;"><?php echo esc_html( $subtitle ); ?></p>
        <?php endif; ?>
    </div>
</div>
