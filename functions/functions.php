<?php 

if ( ! function_exists("vh_slider_get_placehouder_img") ){

    function vh_slider_get_placehouder_img(){
        return "<img src='" . VH_SLIDER_URL . "assets/images/default.jpg'/>";
    }
}

if (! function_exists("vh_slider_options")){
    function vh_slider_options(){

        $show_bullets = isset(VH_Slider_Settings::$options["vh_slider_bullets"]) && VH_Slider_Settings::$options["vh_slider_bullets"] == 1 ? true : false;

        wp_enqueue_script("vh-slider-options-js", VH_SLIDER_URL . "vendor/flexslider/flexslider.js", array('jquery'), VH_SLIDER_VERSION, true);

        wp_localize_script("vh-slider-options-js", "SLIDER_OPTIONS", array(
            "controlNav" => $show_bullets
        ));
    }
}