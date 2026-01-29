<?php
/**
 * Plugin Name: DSS_White label
 * Description: Renombra items del dashboard y personaliza la apariencia del tema.
 * Version: 1.2
 * Author: DSS NETWORK - Víctor Torres Ortiz
 */

if (!defined('ABSPATH')) exit;

// 1. Cargar scripts de la librería de medios
add_action('admin_enqueue_scripts', function($hook) {
    if ($hook !== 'appearance_page_custom-theme-branding') return;
    wp_enqueue_media();
});

// 2. Crear el menú en el Dashboard
add_action('admin_menu', 'ctb_add_admin_menu');
function ctb_add_admin_menu() {
    add_theme_page(
        'Configurar Marca del Tema',
        'Marca del Tema',
        'manage_options',
        'custom-theme-branding',
        'ctb_settings_page_html'
    );
}

// 3. Registrar los ajustes (Incluyendo la imagen)
add_action('admin_init', 'ctb_register_settings');
function ctb_register_settings() {
    register_setting('ctb_settings_group', 'ctb_theme_name');
    register_setting('ctb_settings_group', 'ctb_theme_author');
    register_setting('ctb_settings_group', 'ctb_theme_uri');
    register_setting('ctb_settings_group', 'ctb_theme_desc');
    register_setting('ctb_settings_group', 'ctb_theme_screenshot'); // Nueva opción
}

// 4. Interfaz de usuario
function ctb_settings_page_html() {
    $screenshot = get_option('ctb_theme_screenshot');
    ?>
    <div class="wrap">
        <h1>White label</h1>
        <p>Los cambios se verán reflejados en la sección de <strong>Apariencia > Temas</strong>.</p>
        <form method="post" action="options.php">
            <?php settings_fields('ctb_settings_group'); ?>
            <table class="form-table">
                <tr>
                    <th>Nombre del Tema</th>
                    <td><input type="text" name="ctb_theme_name" value="<?php echo esc_attr(get_option('ctb_theme_name')); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Autor</th>
                    <td><input type="text" name="ctb_theme_author" value="<?php echo esc_attr(get_option('ctb_theme_author')); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>URL del Autor</th>
                    <td><input type="url" name="ctb_theme_uri" value="<?php echo esc_attr(get_option('ctb_theme_uri')); ?>" class="regular-text"></td>
                </tr>
                <tr>
                    <th>Descripción</th>
                    <td><textarea name="ctb_theme_desc" class="regular-text" rows="4"><?php echo esc_textarea(get_option('ctb_theme_desc')); ?></textarea></td>
                </tr>
                <tr>
                    <th>Miniatura del Tema (Beta)</th>
                    <td>
                        <input type="text" name="ctb_theme_screenshot" id="ctb_theme_screenshot" value="<?php echo esc_attr($screenshot); ?>" class="regular-text">
                        <button type="button" class="button" id="ctb_upload_btn">Elegir Imagen</button>
                        <p class="description">Tamaño recomendado: 1200x900px.</p>
                        <div style="margin-top:10px;">
                            <img id="ctb_preview" src="<?php echo esc_attr($screenshot); ?>" style="max-width:300px; border:1px solid #ccc; <?php echo $screenshot ? '' : 'display:none;'; ?>">
                        </div>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>

    <script>
    jQuery(document).ready(function($){
        $('#ctb_upload_btn').click(function(e) {
            e.preventDefault();
            var image = wp.media({ title: 'Subir Miniatura', multiple: false }).open()
            .on('select', function(e){
                var uploaded_image = image.state().get('selection').first();
                var image_url = uploaded_image.toJSON().url;
                $('#ctb_theme_screenshot').val(image_url);
                $('#ctb_preview').attr('src', image_url).show();
            });
        });
    });
    </script>
    <?php
}

// 5. Filtrar los datos para la interfaz de Temas
add_filter('wp_prepare_themes_for_js', 'ctb_apply_branding_to_js');
function ctb_apply_branding_to_js($themes) {
    $custom_name   = get_option('ctb_theme_name');
    $custom_author = get_option('ctb_theme_author');
    $custom_uri    = get_option('ctb_theme_uri');
    $custom_desc   = get_option('ctb_theme_desc');
    $custom_img    = get_option('ctb_theme_screenshot');

    $current_theme_slug = get_stylesheet();

    if (isset($themes[$current_theme_slug])) {
        if (!empty($custom_name))   $themes[$current_theme_slug]['name'] = $custom_name;
        if (!empty($custom_author)) $themes[$current_theme_slug]['author'] = $custom_author;
        if (!empty($custom_desc))   $themes[$current_theme_slug]['description'] = $custom_desc;
        if (!empty($custom_img))    $themes[$current_theme_slug]['screenshot'] = [esc_url($custom_img)];
        if (!empty($custom_uri))    $themes[$current_theme_slug]['authorAndUri'] = '<a href="'.esc_url($custom_uri).'">'.esc_html($custom_author).'</a>';
    }
    return $themes;
}