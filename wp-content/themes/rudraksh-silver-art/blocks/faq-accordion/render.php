<?php
$section_title    = $attributes['sectionTitle']    ?? 'Frequently Asked Questions';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$category         = $attributes['category']        ?? '';
$posts_per_page   = absint( $attributes['postsPerPage'] ?? 15 );
$open_first       = $attributes['openFirst']        ?? true;
$show_schema      = $attributes['showSchema']       ?? true;
$bg_color         = $attributes['bgColor']          ?? '';
$pt               = $attributes['paddingTop']        ?? '80px';
$pb               = $attributes['paddingBottom']     ?? '80px';

$tax_query = [];
if ( $category ) {
    $tax_query[] = [ 'taxonomy' => 'rsa_faq_cat', 'field' => 'slug', 'terms' => $category ];
}

$faqs = new WP_Query( [
    'post_type'      => 'rsa_faq',
    'posts_per_page' => $posts_per_page,
    'post_status'    => 'publish',
    'orderby'        => [ 'meta_value_num' => 'ASC', 'title' => 'ASC' ],
    'meta_key'       => 'rsa_faq_order',
    'tax_query'      => $tax_query ?: null,
] );

if ( ! $faqs->have_posts() ) return;

$block_id    = 'faq-' . wp_unique_id();
$schema_data = [];
?>
<section
    id="<?php echo esc_attr( $block_id ); ?>"
    class="rsa-faq-section wp-block-rudraksh-faq-accordion"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;"
>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="rsa-section-header text-center" data-animation="fade-up">
                    <?php if ( $section_title ) : ?>
                        <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
                    <?php endif; ?>
                    <?php if ( $section_subtitle ) : ?>
                        <p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p>
                    <?php endif; ?>
                    <span class="rsa-section-divider" aria-hidden="true"></span>
                </div>

                <div class="accordion rsa-faq-accordion" id="<?php echo esc_attr( $block_id ); ?>-accordion" data-animation="fade-up" data-delay="100">
                    <?php $index = 0; while ( $faqs->have_posts() ) : $faqs->the_post();
                        $item_id  = $block_id . '-item-' . $index;
                        $question = get_the_title();
                        $answer   = get_the_content();
                        $is_open  = $open_first && $index === 0;

                        if ( $show_schema ) {
                            $schema_data[] = [
                                '@type'          => 'Question',
                                'name'           => $question,
                                'acceptedAnswer' => [ '@type' => 'Answer', 'text' => wp_strip_all_tags( $answer ) ],
                            ];
                        }
                    ?>
                    <div class="accordion-item rsa-faq-item">
                        <h3 class="accordion-header" id="<?php echo esc_attr( $item_id . '-head' ); ?>">
                            <button
                                class="accordion-button rsa-faq-btn <?php echo $is_open ? '' : 'collapsed'; ?>"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?php echo esc_attr( $item_id ); ?>"
                                aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
                                aria-controls="<?php echo esc_attr( $item_id ); ?>"
                            >
                                <?php echo esc_html( $question ); ?>
                            </button>
                        </h3>
                        <div
                            id="<?php echo esc_attr( $item_id ); ?>"
                            class="accordion-collapse collapse <?php echo $is_open ? 'show' : ''; ?>"
                            aria-labelledby="<?php echo esc_attr( $item_id . '-head' ); ?>"
                            data-bs-parent="#<?php echo esc_attr( $block_id ); ?>-accordion"
                        >
                            <div class="accordion-body rsa-faq-answer">
                                <?php echo wp_kses_post( $answer ); ?>
                            </div>
                        </div>
                    </div>
                    <?php $index++; endwhile; wp_reset_postdata(); ?>
                </div>

            </div>
        </div>
    </div>
</section>

<?php if ( $show_schema && ! empty( $schema_data ) ) :
    rsa_schema( [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => $schema_data,
    ] );
endif;
