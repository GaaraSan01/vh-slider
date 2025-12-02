<?php 

if ( !class_exists("VH_Slider_Shortcode") ){
    class VH_Slider_Shortcode{

        function __construct(){
            add_shortcode("vh_slider", array($this, "add_shortcode"));
        }

        public function add_shortcode( $atts = array(), $content = null, $tag = "" ){

            $atts = array_change_key_case( (array) $atts, CASE_LOWER);

            extract(
                shortcode_atts(
                    array(
                        "id" => "",
                        "orderby" => "date"
                    ),
                    $atts,
                    $tag
                )
            );

            if (! empty($id) ){
                $id = array_map("absint", explode(",", $id));
            }

            ob_start();
            require( VH_SLIDER_PATH . "views/vh-slider_shortcode.php" );

            wp_enqueue_script("vh-slider-main-jg");
            wp_enqueue_script("vh-slider-options-js");
            wp_enqueue_style("vh-slider-main-css");
            wp_enqueue_style("vh-slider-style-css");

            
            return ob_get_clean();
        }

    }
}