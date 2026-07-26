<?php if ( rsa_section_enabled( 'stats' ) ) :
/**
 * Homepage: Statistics Counter
 */
$title = rsa_get( 'rsa_stats_title', 'Our Achievements in Numbers' );
$stats = [];
for ( $i = 1; $i <= 4; $i++ ) {
    $n = rsa_get( "rsa_stat{$i}_number", '' );
    if ( $n ) $stats[] = [
        'number' => $n,
        'suffix' => rsa_get( "rsa_stat{$i}_suffix", '+' ),
        'label'  => rsa_get( "rsa_stat{$i}_label",  '' ),
    ];
}
if ( $stats ) :
$stats_bg = rsa_section_image( 'rsa_stats_bg_image' );
?>
<section class="rsa-statistics<?php echo $stats_bg ? ' rsa-statistics--has-bg' : ''; ?>" aria-label="Statistics">
    <?php if ( $stats_bg ) : ?>
    <div class="rsa-statistics__bg" aria-hidden="true">
        <?php
        rsa_responsive_img( [
            'src'     => $stats_bg,
            'alt'     => '',
            'class'   => 'rsa-statistics__bg-img',
            'loading' => 'lazy',
            'sizes'   => '100vw',
        ] );
        ?>
        <div class="rsa-statistics__overlay"></div>
    </div>
    <?php endif; ?>
    <div class="container">
        <h2 class="rsa-section-title text-center" data-animation="fade-up">
            <?php echo esc_html( $title ); ?>
        </h2>
        <div class="row g-4" data-animation-group>
            <?php foreach ( $stats as $i => $stat ) : ?>
                <div class="col-6 col-lg-3" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                    <div class="rsa-stat-card text-center">
                        <div class="rsa-stat-card__number">
                            <span class="rsa-counter" data-target="<?php echo esc_attr( preg_replace('/[^0-9]/','',$stat['number']) ); ?>">
                                <?php echo esc_html( $stat['number'] ); ?>
                            </span><?php echo esc_html( $stat['suffix'] ); ?>
                        </div>
                        <p class="rsa-stat-card__label"><?php echo esc_html( $stat['label'] ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; endif; ?>

<?php if ( rsa_section_enabled( 'why' ) ) :
/**
 * Homepage: Why Choose Us
 */
$badge = rsa_get( 'rsa_why_badge', 'Why Choose Us' );
$title = rsa_get( 'rsa_why_title', 'Why Families Choose Rudraksh Silver Art' );
$cards = [];
$icons = ['🏆','👨‍🎨','✨','🚚','💎','💰'];
for ( $i = 1; $i <= 6; $i++ ) {
    $t = rsa_get( "rsa_why{$i}_title", '' );
    if ( $t ) $cards[] = [ 'title' => $t, 'desc' => rsa_get( "rsa_why{$i}_desc", '' ), 'icon' => $icons[$i-1] ];
}
?>
<section class="rsa-why-choose">
    <div class="container">
        <?php rsa_section_header( $badge, $title ); ?>
        <div class="row g-4" data-animation-group>
            <?php foreach ( $cards as $i => $card ) : ?>
                <div class="col-md-6 col-lg-4" data-animation="fade-up" data-delay="<?php echo ( $i % 3 ) * 100; ?>">
                    <div class="rsa-why-card">
                        <div class="rsa-why-card__icon"><?php echo $card['icon']; ?></div>
                        <h3 class="rsa-why-card__title"><?php echo esc_html( $card['title'] ); ?></h3>
                        <p class="rsa-why-card__desc"><?php echo esc_html( $card['desc'] ); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
