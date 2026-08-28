<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class ASS_Publisher {

    /**
     * Initialize publisher.
     */
    public static function init() {

        add_action(
            'transition_post_status',
            array( __CLASS__, 'handle_post_publish' ),
            10,
            3
        );
    }

    /**
     * Detect when a post changes to published.
     *
     * @param string  $new_status New post status.
     * @param string  $old_status Old post status.
     * @param WP_Post $post        Post object.
     */
    public static function handle_post_publish(
        $new_status,
        $old_status,
        $post
    ) {

        /*
         * Only run when the post becomes published.
         */
        if ( 'publish' !== $new_status ) {
            return;
        }

        /*
         * Prevent running again when an already-published
         * post is simply updated.
         */
        if ( 'publish' === $old_status ) {
            return;
        }

        /*
         * Make sure this is a normal WordPress post.
         */
        if ( 'post' !== $post->post_type ) {
            return;
        }

        /*
         * Check whether auto sharing is enabled.
         */
        $enabled = get_option( 'ass_enabled', 0 );

        if ( ! $enabled ) {
            return;
        }

        /*
         * Get selected platforms.
         */
        $platforms = get_option(
            'ass_platforms',
            array()
        );

        if ( empty( $platforms ) ) {
            self::log(
                'Post published, but no social platforms are configured.'
            );

            return;
        }

        /*
         * Generate the social caption.
         */
        $caption = self::generate_caption( $post );

        /*
         * Log the share attempt.
         */
        self::log(
            'Post ready for sharing: ' . $post->post_title
        );

        self::log(
            'Platforms: ' . implode( ', ', $platforms )
        );

        self::log(
            'Caption: ' . $caption
        );

        /*
         * Actual API publishing will be added later.
         */
        foreach ( $platforms as $platform ) {

            self::publish_to_platform(
                $platform,
                $post,
                $caption
            );
        }
    }

    /**
     * Generate social-media caption.
     *
     * @param WP_Post $post Post object.
     * @return string
     */
    public static function generate_caption( $post ) {

        $template = get_option(
            'ass_caption_template',
            '{title}'
        );

        $title = get_the_title( $post );

        $excerpt = get_the_excerpt( $post );

        $url = get_permalink( $post );

        /*
         * Replace supported placeholders.
         */
        $caption = str_replace(
            array(
                '{title}',
                '{excerpt}',
                '{url}',
            ),
            array(
                $title,
                $excerpt,
                $url,
            ),
            $template
        );

        return trim( $caption );
    }

    /**
     * Placeholder for platform publishing.
     *
     * @param string  $platform Platform name.
     * @param WP_Post $post     Post object.
     * @param string  $caption  Generated caption.
     */
    private static function publish_to_platform(
        $platform,
        $post,
        $caption
    ) {
        self::create_share_log( 
            $post->ID, 
            $platform, 
            $caption 
        );

        self::log(
            'Share queued for ' . ucfirst( $platform ) .
            ': ' . $post->post_title
        );

        

        // API integration will be implemented here.
    }

    /**
     * Write message to WordPress debug log.
     *
     * @param string $message Log message.
     */
    private static function log( $message ) {

        if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {

            error_log(
                '[Social Auto Share] ' . $message
            );
        }
    }

    /**
     * Create a share log.
     *
     * @param int    $post_id  WordPress post ID.
     * @param string $platform Social platform.
     * @param string $status   Share status.
     * @param string $message  Status message.
     */
    private static function create_share_log(
        $post_id,
        $platform,
        $status,
        $message
    ) {

        global $wpdb;

        $table_name = $wpdb->prefix . 'sas_share_logs';

        $wpdb->insert(
            $table_name,
            array(
                'post_id'    => $post_id,
                'platform'   => $platform,
                'status'     => $status,
                'message'    => $message,
                'created_at' => current_time( 'mysql' ),
            ),
            array(
                '%d',
                '%s',
                '%s',
                '%s',
                '%s',
            )
        );
    }


}