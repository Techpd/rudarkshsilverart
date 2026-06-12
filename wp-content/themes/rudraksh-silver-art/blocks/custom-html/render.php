<?php
$html_content = $attributes['htmlContent'] ?? '';
if ( ! $html_content ) return;
// Only admins can insert raw HTML
if ( ! current_user_can( 'manage_options' ) && ! is_admin() ) {
    echo '<!-- Custom HTML block: admin only -->';
    return;
}
echo $html_content; // phpcs:ignore WordPress.Security.EscapeOutput
