<?php
/**
 * Plugin Name: Custom Greeting Message
 * Description: Displays a customizable greeting using shortcode.
 * Version: 1.0
 * Author: Jaydip Sudani
 */

if (!defined('ABSPATH')) {
    exit;
}

/* Add admin menu */
function cg_add_admin_menu() {
    add_options_page(
        'Greeting Settings',
        'Greeting Settings',
        'manage_options',
        'cg-settings',
        'cg_settings_page'
    );
}
add_action('admin_menu', 'cg_add_admin_menu');


/* Register setting */
function cg_register_settings() {
    register_setting('cg_settings_group', 'cg_message');
}
add_action('admin_init', 'cg_register_settings');


/* Settings page */
function cg_settings_page() {
    ?>
    <div class="wrap">
        <h1>Greeting Message Settings</h1>
        <form method="post" action="options.php">

            <?php settings_fields('cg_settings_group'); ?>

            <table class="form-table">
                <tr>
                    <th>Greeting Message</th>
                    <td>
                        <input type="text" name="cg_message"
                        value="<?php echo esc_attr(get_option('cg_message')); ?>"
                        style="width:300px;">
                    </td>
                </tr>
            </table>

            <?php submit_button(); ?>

        </form>
    </div>
    <?php
}


/* Shortcode */
function cg_display_message() {

    $message = get_option('cg_message');

    if (!$message) {
        $message = "Welcome to our website!";
    }

    return "<div style='padding:10px;background:#f2f2f2;border-radius:5px;'>$message</div>";
}

add_shortcode('custom_greeting', 'cg_display_message');