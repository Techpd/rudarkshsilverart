<?php
/**
 * Reusable inquiry form — Gravity Forms output.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<section id="inquiry-section" class="rsa-inquiry-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php
                rsa_render_inquiry_form( [
                    'shell_title' => __( 'Send Product Inquiry', 'rudraksh-silver-art' ),
                ] );
                ?>
            </div>
        </div>
    </div>
</section>
