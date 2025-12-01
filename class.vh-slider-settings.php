<?php

if (  !class_exists("VH_Slider_Settings")){
    class VH_Slider_Settings{
        public static $options;

        public function __construct(){
            self::$options = get_option("vh_slider_options");
            add_action("admin_init", array($this, "admin_init"));
        }

        public function admin_init(){

            register_setting("vh_slider_group", "vh_slider_options", array($this, "vh_slider_validate"));
            
            add_settings_section(
                "vh_slider_main_section",
                "How does it work?",
                null,
                "vh_slider_page1"
            );

            add_settings_section(
                "vh_slider_second_section",
                "Other Plugin Options",
                null,
                "vh_slider_page2"
            );

            add_settings_field(
                "vh_slider_shortcode",
                "Shortcode",
                array($this, "vh_slider_shortcode_callback"),
                "vh_slider_page1",
                "vh_slider_main_section",
            );

            add_settings_field(
                "vh_slider_title",
                "Slider Title",
                array($this, "vh_slider_title_callback"),
                "vh_slider_page2",
                "vh_slider_second_section",
                array(
                    "label_for"=> "vh_slider_title"
                )
            );

            add_settings_field(
                "vh_slider_bullets",
                "Display Bullets",
                array($this, "vh_slider_bullets_callback"),
                "vh_slider_page2",
                "vh_slider_second_section",
                array(
                    "label_for"=> "vh_slider_bullets"
                )
            );

            add_settings_field(
                "vh_slider_style",
                "Slider Style",
                array($this, "vh_slider_style_callback"),
                "vh_slider_page2",
                "vh_slider_second_section",
            );
        }

        public function vh_slider_shortcode_callback(){
            ?>
            <span>Use the shortcode [vh_slider] to display the slider in any page/post/widget</span>
            <?php
        }

        public function vh_slider_title_callback() {
            ?>
            <input 
                type="text" 
                name="vh_slider_options[vh_slider_title]" 
                id="vh_slider_title"
                value="<?php echo isset(self::$options["vh_slider_title"]) ? esc_attr(self::$options["vh_slider_title"]): ""?>"
            >
            <?php
        }

        public function vh_slider_bullets_callback(){
            ?>
            <input 
                type="checkbox" 
                name="vh_slider_options[vh_slider_bullets]" 
                id="vh_slider_bullets"
                value="1"
                <?php 
                    if(isset(self::$options["vh_slider_bullets"])){

                        checked("1", self::$options["vh_slider_bullets"], true);
                    }
                ?>
            >
            <label for="vh_slider_bullets">Whether to display bullets or not</label>
            <?php
        }

        public function vh_slider_style_callback() {
            ?>
            <select
                id="vh_slider_style"
                name="vh_slider_options[vh_slider_style]"
            >
             <option value="style-1" <?php isset(self::$options["vh_slider_style"]) ? selected("style-1", self::$options["vh_slider_style"], true) : ""?>>
                Style-1
             </option>
             <option value="style-2" <?php isset(self::$options["vh_slider_style"]) ? selected("style-2", self::$options["vh_slider_style"], true) : ""?> >
                Style-2
             </option>
            </select>
            <?php 
        }

        public function vh_slider_validate(array $input){
            $new_input = array();
            foreach($input as $key => $value){
                switch($key){
                    case "vh_slider_title":
                        if( empty($value) ){
                            add_settings_error("vh_slider_options", "vh_slider_message", "The title field can not be left empty!");
                            $value = "Please, type some text";
                        }
                        $new_input[$key] = sanitize_text_field($value);
                    break;
                    default:
                        $new_input[$key] = sanitize_text_field($value);
                    break;
                }
            }
            return $new_input;
        }
    }
}