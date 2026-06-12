<?php
$content  = $attributes['content']  ?? '';
$bg_color = $attributes['bgColor']  ?? '';
$pt       = $attributes['paddingTop']    ?? '60px';
$pb       = $attributes['paddingBottom'] ?? '60px';
?>
<div class="rsa-rich-content wp-block-rudraksh-rich-content"
     style="<?php echo $bg_color ? 'background-color:' . esc_attr( $bg_color ) . ';' : ''; ?>padding-top:<?php echo esc_attr( $pt ); ?>;padding-bottom:<?php echo esc_attr( $pb ); ?>;">
    <div class="container">
        <div class="rsa-rich-content__inner"><?php echo wp_kses_post( $content ); ?></div>
    </div>
</div>
