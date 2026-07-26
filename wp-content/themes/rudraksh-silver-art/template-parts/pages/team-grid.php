<?php
/**
 * Team members grid from rsa_team CPT.
 */
$team = new WP_Query( [
    'post_type'      => 'rsa_team',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
    'meta_key'       => 'rsa_team_order',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
] );
if ( ! $team->have_posts() ) {
    return;
}
?>
<section class="rsa-team-section py-5 bg-light">
    <div class="container">
        <?php rsa_section_header( __( 'Our Artisans', 'rudraksh-silver-art' ), __( 'Meet the Masters Behind Every Piece', 'rudraksh-silver-art' ) ); ?>
        <div class="row g-4">
            <?php while ( $team->have_posts() ) : $team->the_post();
                $designation = rsa_field( get_the_ID(), 'rsa_team_designation', '' );
                $experience  = rsa_field( get_the_ID(), 'rsa_team_experience', '' );
                $speciality  = rsa_field( get_the_ID(), 'rsa_team_speciality', '' );
                $linkedin    = rsa_field( get_the_ID(), 'rsa_team_linkedin', '' );
            ?>
                <div class="col-md-6 col-lg-3" data-animation="fade-up">
                    <article class="rsa-team-card text-center p-4 h-100" style="background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(43,33,24,.08);">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="rsa-team-card__photo mb-3">
                                <?php the_post_thumbnail( 'medium', [ 'class' => 'rounded-circle', 'style' => 'width:120px;height:120px;object-fit:cover;' ] ); ?>
                            </div>
                        <?php endif; ?>
                        <h3 class="h5 mb-1"><?php the_title(); ?></h3>
                        <?php if ( $designation ) : ?>
                            <p class="text-muted mb-2"><strong><?php echo esc_html( $designation ); ?></strong></p>
                        <?php endif; ?>
                        <?php if ( $experience ) : ?>
                            <p class="small mb-1"><?php echo esc_html( $experience ); ?></p>
                        <?php endif; ?>
                        <?php if ( $speciality ) : ?>
                            <p class="small text-muted mb-2"><?php echo esc_html( $speciality ); ?></p>
                        <?php endif; ?>
                        <?php if ( get_the_content() ) : ?>
                            <div class="small entry-content"><?php the_content(); ?></div>
                        <?php endif; ?>
                        <?php if ( $linkedin ) : ?>
                            <a href="<?php echo esc_url( $linkedin ); ?>" target="_blank" rel="noopener" class="rsa-btn rsa-btn--sm rsa-btn--secondary mt-2"><?php esc_html_e( 'LinkedIn', 'rudraksh-silver-art' ); ?></a>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
