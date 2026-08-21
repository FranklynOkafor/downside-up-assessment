<?php
/**
 * Plugin Name: Downside Up Assessment Engine
 * Description: An asssessment plugin that can be used for tests, quizzes and other assesments 
 * Version: 1.0
 * Author: Franklyn Okafor
 * Author URI: https://franklynokafor.github.io/New-Portfolio/
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: downside-up-assessment
 * 
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

require_once plugin_dir_path(__FILE__) . 'inc/class-dsu-database.php';
require_once plugin_dir_path(__FILE__) . 'inc/class-dsu-activator.php';

register_activation_hook(__FILE__, array('DSU_Activator', 'activate'));