<?php 
$link_text = get_post_meta($post->ID, "vh_slider_link_text", true);
$link_url = get_post_meta($post->ID, "vh_slider_link_url", true);
?>
<table class="form-table vh-slider-metabox"> 
    <input type="hidden" name="vh_slider_nonce" value="<?= wp_create_nonce("vh_slider_nonce"); ?>">
    <tr>
        <th>
            <label for="vh_slider_link_text">Link Text</label>
        </th>
        <td>
            <input 
                type="text" 
                name="vh_slider_link_text" 
                id="vh_slider_link_text" 
                class="regular-text link-text"
                value="<?= isset($link_text) ? esc_html($link_text) : "Add a text"; ?>"
                required
            >
        </td>
    </tr>
    <tr>
        <th>
            <label for="vh_slider_link_url">Link URL</label>
        </th>
        <td>
            <input 
                type="url" 
                name="vh_slider_link_url" 
                id="vh_slider_link_url" 
                class="regular-text link-url"
                value="<?= isset($link_url) ? esc_url($link_url) : "#" ?>"
                required
            >
        </td>
    </tr>               
</table>
