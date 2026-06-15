<?php
/** Shared hero stats row — included by section-hero.php */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="rsa-hero__stats">
    <?php foreach ( $stats as $stat ) : ?>
        <div class="rsa-hero__stat">
            <span class="rsa-hero__stat-number rsa-counter" data-target="<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $stat['number'] ) ); ?>">
                <?php echo esc_html( $stat['number'] ); ?>
            </span>
            <span class="rsa-hero__stat-label"><?php echo esc_html( $stat['label'] ); ?></span>
        </div>
    <?php endforeach; ?>
</div>
