<?php
/**
 * Customizer control — Gravity Forms dropdown (active forms only).
 */

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'RSA_Customize_Gravity_Form_Control' ) && class_exists( 'WP_Customize_Control' ) ) {

    class RSA_Customize_Gravity_Form_Control extends WP_Customize_Control {

        public $type = 'rsa_gravity_form';

        public function render_content(): void {
            if ( ! class_exists( 'GFAPI' ) ) {
                echo '<p><em>' . esc_html__( 'Install and activate Gravity Forms to configure the inquiry form.', 'rudraksh-silver-art' ) . '</em></p>';
                return;
            }

            if ( function_exists( 'rsa_gf_ensure_inquiry_form' ) ) {
                rsa_gf_ensure_inquiry_form();
            }

            $choices = rsa_gf_get_form_choices();
            $value   = (int) $this->value();

            if ( ! $value ) {
                $value = rsa_gf_resolve_inquiry_form_id();
            }

            ?>
            <?php if ( ! empty( $this->label ) ) : ?>
                <span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
            <?php endif; ?>

            <?php if ( ! empty( $this->description ) ) : ?>
                <span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
            <?php endif; ?>

            <?php if ( empty( $choices ) ) : ?>
                <p><em><?php esc_html_e( 'No active Gravity Forms found. Visit Forms in WP admin to create one.', 'rudraksh-silver-art' ); ?></em></p>
            <?php else : ?>
                <select <?php $this->link(); ?>>
                    <?php foreach ( $choices as $form_id => $title ) : ?>
                        <option value="<?php echo esc_attr( (string) $form_id ); ?>" <?php selected( $value, $form_id ); ?>>
                            <?php echo esc_html( $title ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ( $value && isset( $choices[ $value ] ) ) : ?>
                    <p class="description" style="margin-top:8px;">
                        <?php
                        printf(
                            /* translators: 1: form title, 2: form ID */
                            esc_html__( 'Active form: %1$s (ID %2$d). Edit fields under Forms in WP admin.', 'rudraksh-silver-art' ),
                            $choices[ $value ],
                            $value
                        );
                        ?>
                    </p>
                <?php endif; ?>
            <?php endif; ?>
            <?php
        }
    }
}
