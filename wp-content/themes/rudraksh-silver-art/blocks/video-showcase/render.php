<?php
$section_title    = $attributes['sectionTitle']    ?? 'See the Craft in Action';
$section_subtitle = $attributes['sectionSubtitle'] ?? '';
$video_url        = $attributes['videoUrl']        ?? '';
$video_embed      = $attributes['videoEmbed']      ?? '';
$thumbnail        = $attributes['thumbnail']       ?? [];
$bg_color         = $attributes['bgColor']         ?? '';
$pt               = $attributes['paddingTop']       ?? '80px';
$pb               = $attributes['paddingBottom']    ?? '80px';
if ( ! $video_url && ! $video_embed ) return;
?>
<section class="rsa-video wp-block-rudraksh-video-showcase"
    style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-section-header text-center" data-animation="fade-up">
            <h2 class="rsa-section-title"><?php echo wp_kses_post( $section_title ); ?></h2>
            <?php if ( $section_subtitle ) : ?><p class="rsa-section-subtitle"><?php echo esc_html( $section_subtitle ); ?></p><?php endif; ?>
        </div>
        <div class="rsa-video__wrap" data-animation="zoom-in">
            <?php if ( $video_embed ) : ?>
                <div class="ratio ratio-16x9"><?php echo wp_kses_post( $video_embed ); ?></div>
            <?php else : ?>
                <div class="ratio ratio-16x9">
                    <video controls <?php echo ! empty( $thumbnail['url'] ) ? 'poster="' . esc_url( $thumbnail['url'] ) . '"' : ''; ?>>
                        <source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4">
                    </video>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
