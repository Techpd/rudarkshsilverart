<?php
/**
 * FAQ accordion from rsa_faq CPT.
 */
$faqs = new WP_Query( [
    'post_type'      => 'rsa_faq',
    'posts_per_page' => 20,
    'post_status'    => 'publish',
    'meta_key'       => 'rsa_faq_order',
    'orderby'        => 'meta_value_num',
    'order'          => 'ASC',
] );
if ( ! $faqs->have_posts() ) {
    return;
}
?>
<section class="rsa-faq py-5">
    <div class="container rsa-container--narrow">
        <div class="rsa-faq-accordion" data-animation-group>
            <?php $n = 0; while ( $faqs->have_posts() ) : $faqs->the_post(); ?>
                <div class="rsa-faq-item <?php echo 0 === $n ? 'rsa-faq-item--open' : ''; ?>" data-animation="fade-up" data-delay="<?php echo $n * 60; ?>">
                    <button class="rsa-faq-question" aria-expanded="<?php echo 0 === $n ? 'true' : 'false'; ?>">
                        <?php the_title(); ?>
                        <span class="rsa-faq-icon" aria-hidden="true"></span>
                    </button>
                    <div class="rsa-faq-answer" <?php echo $n > 0 ? 'hidden' : ''; ?>>
                        <?php echo wp_kses_post( get_the_content() ?: get_the_excerpt() ); ?>
                    </div>
                </div>
            <?php $n++; endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
