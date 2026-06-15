<?php
$section_title    = $attributes['sectionTitle']    ?? 'Meet the Artisans';
$section_subtitle = $attributes['sectionSubtitle'] ?? 'The master craftsmen behind every creation.';
$bg_color         = $attributes['bgColor']         ?? '#fdfaf5';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';

$team = new WP_Query( [ 'post_type' => 'rsa_team', 'posts_per_page' => 8, 'post_status' => 'publish', 'meta_key' => 'rsa_team_order', 'orderby' => 'meta_value_num', 'order' => 'ASC' ] );
if ( ! $team->have_posts() ) return;
?>
<section class="rsa-team wp-block-rudraksh-team-section"
    style="background-color:<?php echo esc_attr( $bg_color ); ?>;padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
            <span class="rsa-section-divider"></span>
        </div>
        <div class="row g-4 justify-content-center">
            <?php $i = 0; while ( $team->have_posts() ) : $team->the_post();
                $designation = get_field( 'rsa_team_designation' );
                $experience  = get_field( 'rsa_team_experience' );
                $speciality  = get_field( 'rsa_team_speciality' );
                $linkedin    = get_field( 'rsa_team_linkedin' );
            ?>
            <div class="col-6 col-md-4 col-lg-3" data-animation="fade-up" data-delay="<?php echo $i * 100; ?>">
                <div class="rsa-team-card">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="rsa-team-card__image"><?php the_post_thumbnail( 'rsa-square', [ 'class' => 'rsa-team-card__img', 'loading' => 'lazy' ] ); ?></div>
                    <?php endif; ?>
                    <div class="rsa-team-card__body">
                        <h3 class="rsa-team-card__name"><?php the_title(); ?></h3>
                        <?php if ( $designation ) : ?><p class="rsa-team-card__role"><?php echo esc_html( $designation ); ?></p><?php endif; ?>
                        <?php if ( $experience ) : ?><span class="rsa-team-card__exp"><?php echo esc_html( $experience ); ?></span><?php endif; ?>
                        <?php if ( $speciality ) : ?><p class="rsa-team-card__spec"><?php echo esc_html( $speciality ); ?></p><?php endif; ?>
                        <?php if ( $linkedin ) : ?><a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener" class="rsa-team-card__social" aria-label="LinkedIn">in</a><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php $i++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
