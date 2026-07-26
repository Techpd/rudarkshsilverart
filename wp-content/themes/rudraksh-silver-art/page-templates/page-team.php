<?php
/**
 * Template Name: Team Page
 * Description: Lists team members from the Team Members CPT.
 */
get_header();

$hero = rsa_get_page_hero();
get_template_part( 'template-parts/inner/page', 'hero', [
    'badge'    => '',
    'title'    => $hero['title'],
    'subtitle' => $hero['subtitle'],
    'bg_url'   => $hero['bg_url'],
] );
?>

<main class="rsa-main py-5" role="main">
    <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
            <?php if ( get_the_content() ) : ?>
                <div class="row mb-5">
                    <div class="col-lg-8 mx-auto entry-content text-center">
                        <?php the_content(); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endwhile; wp_reset_postdata(); ?>

        <?php
        $team = new WP_Query( [
            'post_type'      => 'rsa_team',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_key'       => 'rsa_team_order',
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
        ] );
        ?>

        <?php if ( $team->have_posts() ) : ?>
            <div class="row g-4">
                <?php while ( $team->have_posts() ) : $team->the_post();
                    $designation = rsa_field( get_the_ID(), 'rsa_team_designation', '' );
                    $experience  = rsa_field( get_the_ID(), 'rsa_team_experience', '' );
                    $speciality  = rsa_field( get_the_ID(), 'rsa_team_speciality', '' );
                    $linkedin    = rsa_field( get_the_ID(), 'rsa_team_linkedin', '' );
                ?>
                    <div class="col-md-6 col-lg-4" data-animation="fade-up">
                        <article class="rsa-team-card text-center p-4 h-100" style="background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(43,33,24,.08);">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <div class="rsa-team-card__photo mb-3">
                                    <?php the_post_thumbnail( 'medium', [ 'class' => 'rounded-circle', 'style' => 'width:120px;height:120px;object-fit:cover;' ] ); ?>
                                </div>
                            <?php endif; ?>
                            <h2 class="h4 mb-1"><?php the_title(); ?></h2>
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
        <?php else : ?>
            <p class="text-center"><?php esc_html_e( 'No team members found. Add members under Team Members in the WordPress admin.', 'rudraksh-silver-art' ); ?></p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer();
