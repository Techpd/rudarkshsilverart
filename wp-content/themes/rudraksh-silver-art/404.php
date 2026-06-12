<?php get_header(); ?>
<main class="rsa-main" role="main">
    <div class="rsa-error-page">
        <div class="rsa-error-page__code" aria-hidden="true">404</div>
        <h1 class="rsa-error-page__title"><?php esc_html_e("Page Not Found", "rudraksh-silver-art"); ?></h1>
        <p class="rsa-error-page__msg"><?php esc_html_e("The page you're looking for doesn't exist. Explore our silver collection instead.", "rudraksh-silver-art"); ?></p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="<?php echo esc_url( home_url('/') ); ?>" class="rsa-btn rsa-btn--primary"><?php esc_html_e("Go Home", "rudraksh-silver-art"); ?></a>
            <a href="<?php echo esc_url( home_url('/products') ); ?>" class="rsa-btn rsa-btn--outline"><?php esc_html_e("View Products", "rudraksh-silver-art"); ?></a>
        </div>
    </div>
</main>
<?php get_footer();
