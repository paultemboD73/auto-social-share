<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
class ASS_Admin {
    // Initialize admin functionality.
    public static function init() {

        add_action(
            'admin_menu',
            array( __CLASS__, 'add_admin_menu' )
        );
    }

    // Add admin menu.
    public static function add_admin_menu() {
        // Main plugin menu.
        add_menu_page(
            'Auto Share Social',
            'Auto Share Social',
            'manage_options',
            'auto-share-social',
            array( __CLASS__, 'dashboard_page' ),
            'dashicons-share',
            30
        );

        // Dashboard submenu.
        add_submenu_page(
            'auto-share-social',
            'Dashboard',
            'Dashboard',
            'manage_options',
            'auto-share-social',
            array( __CLASS__, 'dashboard_page' )
        );

        // social connections submenu.
        add_submenu_page(
            'auto-share-social',
            'Social Connections',
            'Social Connections',
            'manage_options',
            'ass-social-connections',
            array( __CLASS__, 'social_connections_page' )
        );

        // Share History submenu.
        add_submenu_page(
            'auto-share-social',
            'Share History',
            'Share History',
            'manage_options',
            'ass-share-history',
            array( __CLASS__, 'share_history_page' )
        );

        // Settings submenu.
        add_submenu_page(
            'auto-share-social',
            'Settings',
            'Settings',
            'manage_options',
            'auto-share-social-settings',
            array( __CLASS__, 'settings_page' )
        );
    }


    // Dashboard page.
    public static function dashboard_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $enabled = get_option( 'ass_enabled', 0 );
        $platforms = get_option(
            'ass_platforms',
            array()
        );
        ?>
        <div class="wrap">
            <h1>Auto Share Social</h1>
            <p>
                Automatically share your WordPress content
                to connected social media platforms.
            </p>
            <hr>
            <h2>Dashboard</h2>
            <div style="
                display:grid;
                grid-template-columns:repeat(3, 1fr);
                gap:20px;
                max-width:1000px;
                margin-top:20px;
            ">
                <!-- Auto Share Status -->
                <div style="
                    background:#fff;
                    border:1px solid #ddd;
                    padding:20px;
                    border-radius:8px;
                ">
                    <h3>Auto Sharing</h3>
                    <?php if ( $enabled ) : ?>
                        <p style="font-size:18px;">
                            <strong>🟢 Enabled</strong>
                        </p>
                        <p>
                            New content will be processed automatically.
                        </p>
                    <?php else : ?>
                        <p style="font-size:18px;">
                            <strong>🔴 Disabled</strong>
                        </p>
                        <p>
                            Automatic sharing is currently disabled.
                        </p>
                    <?php endif; ?>
                </div>
                <!-- Platforms -->
                <div style="
                    background:#fff;
                    border:1px solid #ddd;
                    padding:20px;
                    border-radius:8px;
                ">
                    <h3>Platforms</h3>
                    <?php if ( empty( $platforms ) ) : ?>
                        <p>No platforms selected.</p>
                    <?php else : ?>
                        <ul>
                            <?php foreach ( $platforms as $platform ) : ?>
                                <li>
                                    <?php
                                    echo esc_html(
                                        ucfirst( $platform )
                                    );
                                    ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
                <!-- Quick Actions -->
                <div style="
                    background:#fff;
                    border:1px solid #ddd;
                    padding:20px;
                    border-radius:8px;
                ">
                    <h3>Quick Actions</h3>
                    <p>
                        <a
                            href="<?php echo esc_url(
                                admin_url(
                                    'admin.php?page=auto-share-social-settings'
                                )
                            ); ?>"
                            class="button button-primary"
                        >
                            Configure Settings
                        </a>
                    </p>
                    <p>
                        <a
                            href="<?php echo esc_url(
                                admin_url(
                                    'admin.php?page=ass-share-history'
                                )
                            ); ?>"
                            class="button"
                        >
                            View Share History
                        </a>
                    </p>
                </div>
            </div>
        </div>
        <?php
    }


    // social connections page
    public static function connections_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $connections = get_option(
            'ass_connections',
            array()
        );
        $platforms = array(
            'facebook' => array(
                'name'        => 'Facebook',
                'description' => 'Connect a Facebook Page to automatically publish content.',
                'icon'        => '📘',
            ),
            'instagram' => array(
                'name'        => 'Instagram',
                'description' => 'Connect an Instagram Business or Creator account.',
                'icon'        => '📸',
            ),
            'x' => array(
                'name'        => 'X',
                'description' => 'Connect an X account for automatic publishing.',
                'icon'        => '𝕏',
            ),
            'linkedin' => array(
                'name'        => 'LinkedIn',
                'description' => 'Connect a LinkedIn account or organization.',
                'icon'        => '💼',
            ),
        );
        ?>
        <div class="wrap">
            <h1>Social Connections</h1>
            <p>
                Connect your social media accounts to enable automatic publishing.
            </p>
            <hr>
            <div style="
                display:grid;
                grid-template-columns:repeat(2, minmax(300px, 1fr));
                gap:20px;
                max-width:1000px;
                margin-top:25px;
            ">
                <?php foreach ( $platforms as $key => $platform ) : ?>
                    <?php
                    $connected = ! empty(
                        $connections[ $key ]['connected']
                    );
                    ?>
                    <div style="
                        background:#fff;
                        border:1px solid #ddd;
                        border-radius:8px;
                        padding:25px;
                    ">
                        <div style="
                            display:flex;
                            align-items:center;
                            justify-content:space-between;
                        ">
                            <h2 style="margin:0;">
                                <?php
                                echo esc_html(
                                    $platform['icon'] . ' ' .
                                    $platform['name']
                                );
                                ?>
                            </h2>
                            <?php if ( $connected ) : ?>
                                <span style="
                                    color:#008a20;
                                    font-weight:600;
                                ">
                                    ● Connected
                                </span>
                            <?php else : ?>
                                <span style="
                                    color:#777;
                                    font-weight:600;
                                ">
                                    ● Not Connected
                                </span>
                            <?php endif; ?>
                        </div>
                        <p>
                            <?php
                            echo esc_html(
                                $platform['description']
                            );
                            ?>
                        </p>
                        <?php if ( $connected ) : ?>
                            <button
                                type="button"
                                class="button"
                                disabled
                            >
                                Connected
                            </button>
                            <button
                                type="button"
                                class="button"
                            >
                                Disconnect
                            </button>
                        <?php else : ?>
                            <button
                                type="button"
                                class="button button-primary"
                                disabled
                            >
                                Connect <?php
                                echo esc_html(
                                    $platform['name']
                                );
                                ?>
                            </button>
                            <p style="
                                color:#777;
                                font-size:12px;
                            ">
                                Connection coming next.
                            </p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
    }


    // share history page.
    public static function share_history_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        global $wpdb;
        $table_name = $wpdb->prefix . 'ass_share_logs';
        $logs = $wpdb->get_results(
            "SELECT *
            FROM {$table_name}
            ORDER BY created_at DESC
            LIMIT 100"
        );
        ?>
        <div class="wrap">
            <h1>Share History</h1>
            <p>
                View your recent automatic social media sharing activity.
            </p>
            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Post</th>
                        <th>Platform</th>
                        <th>Status</th>
                        <th>Message</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( empty( $logs ) ) : ?>
                        <tr>
                            <td colspan="6">
                                No share logs found.
                            </td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ( $logs as $log ) : ?>
                            <?php
                            $post = get_post( $log->post_id );
                            ?>
                            <tr>
                                <!-- ID -->
                                <td>
                                    <?php
                                    echo esc_html( $log->id );
                                    ?>
                                </td>
                                <!-- Post -->
                                <td>
                                    <?php if ( $post ) : ?>
                                        <a
                                            href="<?php echo esc_url(
                                                get_edit_post_link(
                                                    $post->ID
                                                )
                                            ); ?>"
                                        >
                                            <?php
                                            echo esc_html(
                                                $post->post_title
                                            );
                                            ?>
                                        </a>
                                    <?php else : ?>
                                        <em>
                                            Post deleted
                                        </em>
                                    <?php endif; ?>
                                </td>
                                <!-- Platform -->
                                <td>
                                    <?php
                                    echo esc_html(
                                        ucfirst(
                                            $log->platform
                                        )
                                    );
                                    ?>
                                </td>
                                <!-- Status -->
                                <td>
                                    <?php
                                    $status = strtolower(
                                        $log->status
                                    );
                                    if ( 'success' === $status ) :
                                        ?>
                                        <strong style="color:#008a20;">
                                            ✓ Success
                                        </strong>
                                    <?php elseif ( 'failed' === $status ) : ?>
                                        <strong style="color:#d63638;">
                                            ✕ Failed
                                        </strong>
                                    <?php else : ?>
                                        <strong style="color:#996800;">
                                            ⏳ Pending
                                        </strong>
                                    <?php endif; ?>
                                </td>
                                <!-- Message -->
                                <td>
                                    <?php
                                    echo esc_html(
                                        $log->message
                                    );
                                    ?>
                                </td>
                                <!-- Date -->
                                <td>
                                    <?php
                                    echo esc_html(
                                        $log->created_at
                                    );
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php
    }


    // settings page.
    public static function settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        ?>
        <div class="wrap">
            <h1>Auto Share Social Settings</h1>
            <p>
                Automatically share your WordPress content
                to connected social media platforms.
            </p>
            <form
                method="post"
                action="options.php"
            >
                <?php
                settings_fields(
                    'ass_settings_group'
                );
                do_settings_sections(
                    'auto-share-social'
                );
                submit_button(
                    'Save Settings'
                );
                ?>
            </form>
        </div>
        <?php
    }
}