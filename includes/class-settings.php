<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ASS_Settings {

    /**
     * Initialize settings.
     */
    public static function init() {
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
    }

    /**
     * Register plugin settings.
     */
    public static function register_settings() {

        register_setting(
            'ass_settings_group',
            'ass_enabled',
            array(
                'type'              => 'boolean',
                'sanitize_callback' => function ( $value ) {
                    return $value ? 1 : 0;
                },
                'default'           => 0,
            )
        );

        register_setting(
            'ass_settings_group',
            'ass_platforms',
            array(
                'type'              => 'array',
                'sanitize_callback' => array( __CLASS__, 'sanitize_platforms' ),
                'default'           => array(),
            )
        );

        register_setting(
            'ass_settings_group',
            'ass_caption_template',
            array(
                'type'              => 'string',
                'sanitize_callback' => 'sanitize_textarea_field',
                'default'           => '{title}',
            )
        );

        add_settings_section(
            'ass_general_section',
            'General Settings',
            array( __CLASS__, 'general_section_callback' ),
            'auto-share-social'
        );

        add_settings_field(
            'ass_enabled',
            'Enable Auto Sharing',
            array( __CLASS__, 'enabled_field_callback' ),
            'auto-share-social',
            'ass_general_section'
        );

        add_settings_field(
            'ass_platforms',
            'Social Platforms',
            array( __CLASS__, 'platforms_field_callback' ),
            'auto-share-social',
            'ass_general_section'
        );

        add_settings_field(
            'ass_caption_template',
            'Caption Template',
            array( __CLASS__, 'caption_field_callback' ),
            'auto-share-social',
            'ass_general_section'
        );
    }

    /**
     * Sanitize selected platforms.
     */
    public static function sanitize_platforms( $platforms ) {

        if ( ! is_array( $platforms ) ) {
            return array();
        }

        $allowed = array(
            'facebook',
            'instagram',
            'x (formerly twitter)',
            'linkedin',
        );

        return array_values(
            array_intersect( $platforms, $allowed )
        );
    }

    /**
     * General section description.
     */
    public static function general_section_callback() {
        echo '<p>Configure how auto share social handles your WordPress content.</p>';
    }

    /**
     * Enable/disable field.
     */
    public static function enabled_field_callback() {

        $enabled = get_option( 'ass_enabled', 0 );
        ?>

        <label>
            <input
                type="checkbox"
                name="ass_enabled"
                value="1"
                <?php checked( $enabled, 1 ); ?>
            >

            Automatically share newly published content
        </label>

        <?php
    }

    /**
     * Platforms field.
     */
    public static function platforms_field_callback() {

        $selected = get_option( 'ass_platforms', array() );

        $platforms = array(
            'facebook' => 'Facebook',
            'instagram' => 'Instagram',
            'x'        => 'X (formerly Twitter)',
            'linkedin' => 'LinkedIn',
        );

        foreach ( $platforms as $key => $label ) {
            ?>

            <label style="display:block;margin-bottom:8px;">

                <input
                    type="checkbox"
                    name="ass_platforms[]"
                    value="<?php echo esc_attr( $key ); ?>"
                    <?php checked( in_array( $key, $selected, true ) ); ?>
                >

                <?php echo esc_html( $label ); ?>

            </label>

            <?php
        }
    }

    /**
     * Caption template field.
     */
    public static function caption_field_callback() {

        $template = get_option(
            'ass_caption_template',
            '{title}'
        );
        ?>

        <textarea
            name="ass_caption_template"
            rows="5"
            cols="60"
            class="large-text"
        ><?php echo esc_textarea( $template ); ?></textarea>

        <p class="description">
            Available placeholders:
            <code>{title}</code>,
            <code>{excerpt}</code>,
            <code>{url}</code>
        </p>

        <?php
    }
}