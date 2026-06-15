<?php
/**
 * Hero Banner block — server-side render.
 *
 * @var array    $attributes  Block attributes.
 * @var string   $content     InnerBlocks content (unused).
 * @var WP_Block $block       Block instance.
 */

$bg_image    = $attributes['backgroundImage'] ?? [];
$bg_video    = $attributes['backgroundVideo'] ?? '';
$overlay     = $attributes['overlayColor']    ?? 'rgba(26,26,46,0.55)';
$badge       = $attributes['badge']           ?? '';
$heading     = $attributes['heading']         ?? '';
$subheading  = $attributes['subheading']      ?? '';
$btn1_text   = $attributes['primaryBtnText']  ?? '';
$btn1_url    = $attributes['primaryBtnUrl']   ?? '#contact';
$btn2_text   = $attributes['secondaryBtnText'] ?? '';
$btn2_url    = $attributes['secondaryBtnUrl']  ?? '/products/';
$min_height  = $attributes['minHeight']       ?? '100vh';
$content_align = $attributes['contentAlign']  ?? 'center';
$text_color  = $attributes['textColor']       ?? '#fff';
$show_scroll = $attributes['showScrollIndicator'] ?? true;
$show_wa     = $attributes['showWhatsapp']    ?? true;
$wa_text     = $attributes['whatsappText']    ?? 'Chat on WhatsApp';
$stats       = $attributes['stats']           ?? [];
$anim        = $attributes['animationStyle']  ?? 'fade-up';

$bg_url   = $bg_image['url'] ?? '';
$block_id = 'hero-' . wp_unique_id();

$align_class = match( $content_align ) {
    'left'  => 'text-start',
    'right' => 'text-end',
    default => 'text-center',
};

// Fallback gradient when no background image/video — always shows dark luxury background
$bg_style = $bg_url ? '' : 'background:linear-gradient(135deg,#2b2118 0%,#3d2e1f 60%,#1a1008 100%);';
?>
<section
    id="<?php echo esc_attr( $block_id ); ?>"
    class="rsa-hero-banner wp-block-rudraksh-hero-banner <?php echo esc_attr( $align_class ); ?>"
    style="min-height:<?php echo esc_attr( $min_height ); ?>; color:<?php echo esc_attr( $text_color ); ?>;<?php echo $bg_style; ?>"
    aria-label="<?php echo esc_attr( $heading ); ?>"
>
    <!-- Background -->
    <div class="rsa-hero__bg" aria-hidden="true">
        <?php if ( $bg_video ) : ?>
            <video class="rsa-hero__video" autoplay muted loop playsinline>
                <source src="<?php echo esc_url( $bg_video ); ?>" type="video/mp4">
            </video>
        <?php elseif ( $bg_url ) : ?>
            <img
                src="<?php echo esc_url( $bg_url ); ?>"
                alt=""
                class="rsa-hero__img"
                loading="eager"
                fetchpriority="high"
            >
        <?php endif; ?>
        <div class="rsa-hero__overlay" style="background:<?php echo esc_attr( $overlay ); ?>;"></div>
    </div>

    <!-- Content -->
    <div class="container rsa-hero__container">
        <div class="rsa-hero__content" data-animation="<?php echo esc_attr( $anim ); ?>">

            <?php if ( $badge ) : ?>
                <span class="rsa-hero__badge" data-animation="fade-down" data-delay="0">
                    <?php echo esc_html( $badge ); ?>
                </span>
            <?php endif; ?>

            <?php if ( $heading ) : ?>
                <h1 class="rsa-hero__heading" data-animation="fade-up" data-delay="100">
                    <?php echo wp_kses_post( $heading ); ?>
                </h1>
            <?php endif; ?>

            <?php if ( $subheading ) : ?>
                <p class="rsa-hero__subheading" data-animation="fade-up" data-delay="200">
                    <?php echo esc_html( $subheading ); ?>
                </p>
            <?php endif; ?>

            <div class="rsa-hero__actions" data-animation="fade-up" data-delay="300">
                <?php if ( $btn1_text ) : ?>
                    <a href="<?php echo esc_url( rsa_page_url( $btn1_url ) ); ?>" class="rsa-btn rsa-btn--primary rsa-btn--lg">
                        <?php echo esc_html( $btn1_text ); ?>
                        <span class="rsa-btn__arrow" aria-hidden="true">→</span>
                    </a>
                <?php endif; ?>

                <?php if ( $btn2_text ) : ?>
                    <a href="<?php echo esc_url( rsa_page_url( $btn2_url ) ); ?>" class="rsa-btn rsa-btn--outline rsa-btn--lg">
                        <?php echo esc_html( $btn2_text ); ?>
                    </a>
                <?php endif; ?>

                <?php if ( $show_wa ) : ?>
                    <a href="<?php echo esc_url( rsa_whatsapp_url() ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--whatsapp rsa-btn--lg">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" width="20" height="20"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                        <?php echo esc_html( $wa_text ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $stats ) ) : ?>
                <div class="rsa-hero__stats" data-animation="fade-up" data-delay="400">
                    <?php foreach ( $stats as $stat ) : ?>
                        <div class="rsa-hero__stat">
                            <span class="rsa-hero__stat-number rsa-counter" data-target="<?php echo esc_attr( $stat['number'] ?? '' ); ?>">
                                <?php echo esc_html( $stat['number'] ?? '' ); ?>
                            </span>
                            <span class="rsa-hero__stat-label"><?php echo esc_html( $stat['label'] ?? '' ); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <?php if ( $show_scroll ) : ?>
        <div class="rsa-hero__scroll" aria-hidden="true">
            <span class="rsa-hero__scroll-line"></span>
            <span class="rsa-hero__scroll-text"><?php esc_html_e( 'Scroll', 'rudraksh-silver-art' ); ?></span>
        </div>
    <?php endif; ?>

</section>
