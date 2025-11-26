<?php 

if ( !class_exists("VH_Slider_Post_Type") ){
    
    class VH_Slider_Post_Type {
        function __construct(){
            add_action( "init", array($this, "create_post_type") );
            add_action(  "add_meta_boxes", array($this, "add_meta_boxes") );
            add_action( "save_post", array( $this, "save_post" ), 10, 2 );

            add_filter("manage_vh-slider_posts_columns", array($this, "vh_slider_cpt_columns"));
            add_action("manage_vh-slider_posts_custom_column", array($this, "vh_slider_custom_columns"), 10, 2);
            add_filter("manage_edit-vh-slider_sortable_columns", array($this, "vh_slider_sortable_columns"));
        }

        public function create_post_type(){
            # registro do CPT
            register_post_type(
                'vh-slider',
                array(
                    "label" => "Slider",
                    "description" => "Sliders",
                    "labels" => array(
                        "name" => "Sliders",
                        "singular_name" => "Slider"
                    ),
                    "public" => true,
                    "supports" => array("title", "editor", "thumbnail"), # Add "page-attributes" caso quiser hierarquia
                    "hierarchical" => false, # Hieraquia 
                    "show_ui" => true,
                    "show_in_menu" => false,
                    "menu_position" => 5,
                    "show_in_admin_bar" => true,
                    "show_in_nav_menus" => true,
                    "can_export" => true, # Para utilzar a função de exportar
                    "has_archive" => true, # Tipo uma página de blog - junta todos os posts
                    "exclude_from_search" => false, # Incluir em pesquisas
                    "publicly_queryable" => true, # Permiti abrir cada post individualmente - FrontEnd
                    "show_in_rest" => true, # Permite API rest e permite edição com Gutenberg
                    "menu_icon" => "dashicons-slides",
                    # "register_meta_boxes_cb" => array($this, "add_meta_boxes"), # forma alternativa de add meta boxes
                )
            );
        }

        public function vh_slider_cpt_columns($columns){

            $columns["vh_slider_link_text"] = esc_html("Link Text");
            $columns["vh_slider_link_url"] = esc_html("Link URL");
            return $columns;

        }

        public function vh_slider_custom_columns($column, $post_id){
            switch($column){
                case "vh_slider_link_text":
                    echo esc_html(get_post_meta($post_id, "vh_slider_link_text", true));
                break;
                case "vh_slider_link_url":
                    echo esc_url(get_post_meta($post_id, "vh_slider_link_url", true));
                break;
            }
        }

        public function vh_slider_sortable_columns($columns){
            $columns["vh_slider_link_text"] = "vh_slider_link_text";
            return $columns;
        }

        public function add_meta_boxes(){
            add_meta_box(
                "vh_slider_meta_box",
                "Link Options",
                array($this, "add_inner_meta_boxes"),
                "vh-slider",
                "normal",
                "high"
            );
        }

        public function add_inner_meta_boxes( $post ){
            require_once( VH_SLIDER_PATH . "views/vh-slider_metaboxes.php" );
        }

        public function save_post($post_id){

            if( isset($_POST['vh_slider_nonce']) ){
                if(!wp_verify_nonce( $_POST["vh_slider_nonce"], "vh_slider_nonce" )){
                    return;
                }
            }

            if(defined( "DOING_AUTOSAVE" ) && DOING_AUTOSAVE){
                return;
            }

            if( isset($_POST["post_type"]) && $_POST["post_type"] === "vh-slider" ){
                if(!current_user_can("edit_page", $post_id)){
                    return;
                }elseif (!current_user_can("edit_post", $post_id)){
                    return;
                }
            }

            if( isset( $_POST["action"] ) && $_POST["action"] == "editpost" ){

                $old_link_text = get_post_meta($post_id, "vh_slider_link_text", true);
                $new_link_text = sanitize_text_field($_POST["vh_slider_link_text"]);
                $old_link_url = get_post_meta($post_id, "vh_slider_link_url", true);
                $new_link_url = esc_url_raw($_POST["vh_slider_link_url"]);
                

                if( empty($new_link_text) ){
                    update_post_meta($post_id, "vh_slider_link_text",  "Add some text");
                }else {
                    update_post_meta($post_id, "vh_slider_link_text",  $new_link_text, $old_link_text);
                }

                if( empty($new_link_url) ){
                    update_post_meta($post_id, "vh_slider_link_url",  "#");
                }else {
                    update_post_meta($post_id, "vh_slider_link_url",  $new_link_url, $old_link_url);
                }
                
            }
        }
    }
}