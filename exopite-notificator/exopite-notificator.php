<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://joe.szalai.org
 * @since             1.0.0
 * @package           Exopite_Notificator
 *
 * @wordpress-plugin
 * Plugin Name:       Exopite Notificator
 * Plugin URI:        https://joe.szalai.org/exopite/exopite-notificator
 * Description:       Notify by emails or Telegram chats on selected actions. This plugin is created for security reason, more presiecly for information about potentially dangerous activities.
 * Version:           20261210
 * Author:            Joe Szalai
 * Author URI:        https://joe.szalai.org
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       exopite-notificator
 * Domain Path:       /languages
 * Requires Plugins:  exopite-simple-options
 * Update URI:        https://github.com/JoeSz/Exopite-Notificator-WordPress-Plugin
 */
/**
 * This plugin is created for security reason, more presiecly for information about potentially dangerous activities.
 */
/**
 * ToDos:
 * - store plugin in variable
 * - make telegram/email sending function public for other plugins to use
 * - maybe a little "API" for send? function send($where, $what, $with)
 * - maybe add:
 *   - sms!?
 *   - kik (https://github.com/pimax/kik-bot-php)
 *   - wechat (https://github.com/garbetjie/wechat-php)
 *   Not adding:
 *   - viber: must have a business/public account
 *
 * INFOS
 *   - force strong password? (if hacked and attacker try to use a week one?)
 *     https://wordpress.stackexchange.com/questions/149413/enforcing-password-complexity
 *
 * TUTORIAL:
 * https://www.siteguarding.com/en/how-to-get-telegram-bot-api-token
 * https://tutorials.botsfloor.com/creating-a-bot-using-the-telegram-bot-api-5d3caed3266d
 *
 * For a description of the Bot API, see this page: https://core.telegram.org/bots/api
 *
 * https://api.telegram.org/botXXXXXXX:YOURTOKEN/getMe
 * {"ok":true,"result":{"id":CHATID,"is_bot":true,"first_name":"BOTNAME","username":"BOTUSERNAME"}}
 *
 * https://api.telegram.org/botXXXXXXX:YOURTOKEN/getUpdates
 * https://api.telegram.org/botXXXXXXX:YOURTOKEN/sendMessage?chat_id=CHATID&text="Hello from Bot"
 */
/**
 * SMS Gateways
 * - nexmo
 * - sms77
 * - twilio
 * - https://gatewayapi.com
 * - https://www.clickatell.com
 * Chat Apps (Maybe, not all)
 * - line (https://developers.line.me/en/docs/messaging-api/overview/)
 * - skype (https://github.com/radutopala/skype-bot-php, https://dev.skype.com/bots)
 * - kik (https://botsupport.kik.com/hc/en-us/articles/225603567-How-much-does-it-cost-to-make-a-bot-)
 *       (https://github.com/pimax/kik-bot-php)
 * - Threema (https://gateway.threema.ch/en/developer/api)
 *           (https://gateway.threema.ch/en/developer/sdk-php)
 * - Facebook (https://github.com/RoySegall/facebook-messenger-send-api, https://developers.facebook.com/docs/messenger-platform/reference/send-api)
 * - wechat (http://admin.wechat.com/wiki/index.php?title=Customer_Service_Messages)
 *          (https://github.com/garbetjie/wechat-php)
 * - slack (https://api.slack.com/incoming-webhooks)
 *
 * NOT:
 * - viber (not working)
 * - google hangout etc -> cloud api
 * - tango (no official API)
 * - whatsapp (no official API)
 * - kakaotalk (closed API)
 * - BBM  (no official API yet, will be ever?)
 *
 *  WhatsApp - 55%
 *  Facebook Messenger - 31%
 *  Instagram - 26%
 *  Telegram - 16%
 *  Viber - 14%
 *  Snapchat - 13%
 *  Skype - 11%
 *  WeChat - 9%
 *  Signal - 6%
 *  Line - 5%
 *  Threema - 1%
 *  Slack - 1%
 */
// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'EXOPITE_NOTIFICATOR_VERSION', '20261210' );
define( 'EXOPITE_NOTIFICATOR_PLUGIN_NAME', 'exopite-notificator' );
define( 'EXOPITE_NOTIFICATOR_PATH', plugin_dir_path( __FILE__ ) );

// $plugin_name = 'exopite-notificator';

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-exopite-notificator-activator.php
 */
function activate_exopite_notificator() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-exopite-notificator-activator.php';
	Exopite_Notificator_Activator::activate( EXOPITE_NOTIFICATOR_PLUGIN_NAME );
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-exopite-notificator-deactivator.php
 */
function deactivate_exopite_notificator() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-exopite-notificator-deactivator.php';
	Exopite_Notificator_Deactivator::deactivate( EXOPITE_NOTIFICATOR_PLUGIN_NAME );
}

register_activation_hook( __FILE__, 'activate_exopite_notificator' );
register_deactivation_hook( __FILE__, 'deactivate_exopite_notificator' );

/**
 * Updates from the GitHub releases (admin screens and the background auto-update).
 *
 * On by default. Switch it off in wp-config.php with
 * define( 'EXOPITE_NOTIFICATOR_UPDATE_CHECKER', false );
 */
if ( ( is_admin() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) && ( ! defined( 'EXOPITE_NOTIFICATOR_UPDATE_CHECKER' ) || EXOPITE_NOTIFICATOR_UPDATE_CHECKER ) ) {
    require_once EXOPITE_NOTIFICATOR_PATH . 'includes/class-exopite-notificator-github-updater.php';
    $exopite_notificator_updater = new Exopite_Notificator_GitHub_Updater(
        __FILE__,
        EXOPITE_NOTIFICATOR_VERSION,
        'JoeSz/Exopite-Notificator-WordPress-Plugin',
        'exopite-notificator.zip'
    );
    $exopite_notificator_updater->register();
}

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-exopite-notificator.php';

/**
 * Begins execution of the plugin.
 *
 * Allow other plugins or themes to use Exopite Notificator class methodes.
 *
 * @since    1.0.0
 */
function run_exopite_notificator() {

	global $exopite_notificator;

	// The settings are read with get_exopite_sof_option() of the plugin "Exopite Simple Options Framework".
	if ( ! function_exists( 'get_exopite_sof_option' ) ) {
		add_action( 'admin_notices', 'exopite_notificator_framework_missing_notice' );
		return;
	}

	$exopite_notificator = new Exopite_Notificator( EXOPITE_NOTIFICATOR_PLUGIN_NAME );
	$exopite_notificator->run();

}

/**
 * Admin notice: the plugin needs "Exopite Simple Options Framework".
 */
function exopite_notificator_framework_missing_notice() {

	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	echo '<div class="notice notice-error"><p>' . esc_html__( 'Exopite Notificator needs the plugin "Exopite Simple Options Framework". Please install and activate it:', 'exopite-notificator' ) . ' <a href="https://github.com/JoeSz/Exopite-Simple-Options-Framework" target="_blank" rel="noopener noreferrer">github.com/JoeSz/Exopite-Simple-Options-Framework</a></p></div>';

}

// Start after all plugins are loaded: the framework plugin is loaded after this one (alphabetical order).
// The global $exopite_notificator exists from plugins_loaded (priority 5) on.
add_action( 'plugins_loaded', 'run_exopite_notificator', 5 );
