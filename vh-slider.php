<?php

/**
 * Plugin name: VH Slider
 * Plugin URI: http://localhost/
 * Description: My plugin description
 * Version: 1.0.0
 * Require at least: 6.8
 * Author: Vinícius H.
 * Author URI: https://viniciushenriquemachadodossantos.link
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/license/gpl-2.0.html
 * Text Domain: vh-slider
 * Domain Path: /languages
 */

/*
VH Slider is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
any later version.

VH Slider is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with VH Slider. If not, see {URI to Plugin License}.
*/


# Verificação de segurança
if( !defined("ABSPATH") ){
    die("It's not joke!");
    exit;
}

if ( !class_exists("VH_Slider") ){
    class VH_Slider {

        function __construct(){

            add_action("admin_menu", array($this, "add_menu"));
            
            $this->define_contants();
            require_once(VH_SLIDER_PATH . "functions/functions.php");
            
            $file_path = VH_SLIDER_PATH . "post-types/class.vh-slider.php";
            if (file_exists($file_path)){
                require_once($file_path);
            }
            $VH_Slider_post_type = new VH_Slider_Post_Type();
            require_once( VH_SLIDER_PATH . "class.vh-slider-settings.php" );

            $VH_Slider_Settings = new VH_Slider_Settings();

            require_once( VH_SLIDER_PATH . "shortcodes/class.vh-slider-shortcode.php" );
            $VH_Slider_Shortcode = new VH_Slider_Shortcode();

            add_action("wp_enqueue_scripts", array($this, "register_scripts"), 999);
            add_action("admin_enqueue_scripts", array($this, "register_admin_scripts"));
        }



        public function define_contants(){
            define("VH_SLIDER_PATH", plugin_dir_path(__FILE__));
            define("VH_SLIDER_URL", plugin_dir_url(__FILE__));
            define("VH_SLIDER_VERSION", "1.0.0");
        }

        public static function activate(){

            # Reescreve as informações do banco de dados
            update_option("rewrite_rules", "");

        }

        public static function deactivate(){

            # Limpa as informações
            flush_rewrite_rules();
            unregister_post_type("vh-slider");
        }

        public static function uninstall(){
            
            // Add unistall for plugin VH Slider
            delete_option("vh_slider_options");
            $posts = get_posts(
                array(
                    "post_type"=> "vh-slider",
                    "number_post" => -1,
                    "post_status" => "any"
                )
            );

            foreach( $posts as $post ){
                wp_delete_post($post->ID, true);
            }
        }

        public function add_menu(){
            add_menu_page(
                "VH Slider Options", # Titulo da página
                "VH Slider", # Titulo do menu
                "manage_options", # Permissão para administradores
                "vh_slider_admin", # Slug da página 
                array($this, "vh_slider_settings_page"),
                "dashicons-slides"
            );

            # Add submenu Sliders
            add_submenu_page(
                "vh_slider_admin",
                "Manage Slider",
                "Manage Slides",
                "manage_options",
                "edit.php?post_type=vh-slider",
                null,
                null
            );

            # Add submenu new slider
            add_submenu_page(
                "vh_slider_admin",
                "Add New Slide",
                "Add New Slide",
                "manage_options",
                "post-new.php?post_type=vh-slider",
                null,
                null
            );
        }

        public function vh_slider_settings_page(){
            # Verifica se usuário administrador
            if( ! current_user_can("manage_options") ){
                return;
            }

            # Mensagem de sucesso!
            if(isset($_GET["settings-updated"])){
                add_settings_error("vh_slider_options", "vh_slider_message", "Settings Saved", "success");
            }

            settings_errors("vh_slider_options");
            require( VH_SLIDER_PATH . "views/settings-page.php" );
        }

        public function register_scripts(){
            wp_register_script("vh-slider-main-jq", VH_SLIDER_URL . "vendor/flexslider/jquery.flexslider-min.js", array('jquery'), VH_SLIDER_VERSION, true);

            
            wp_register_style("vh-slider-main-css", VH_SLIDER_URL . "vendor/flexslider/flexslider.css", array(), VH_SLIDER_VERSION, "all");

            wp_register_style("vh-slider-style-css", VH_SLIDER_URL . "assets/css/frontend.css", array(), VH_SLIDER_VERSION, "all");
        }

        public function register_admin_scripts() {

            global $typenow;
            $url = VH_SLIDER_URL . "assets/css/admin.css";

            if ( $typenow == "vh-slider"){
                wp_enqueue_style("vh-slider-admin", $url);
            }

        }
    }
}

if ( class_exists("VH_Slider") ){
    # Ganchos do wordpress para ativar plugin, desativar e desinstalar
    register_activation_hook(__FILE__, array("VH_Slider", "activate"));
    register_deactivation_hook(__FILE__, array("VH_Slider", "deactivate"));
    register_uninstall_hook(__FILE__, array("VH_Slider", "uninstall"));

    $vh_slider = new VH_Slider();
}