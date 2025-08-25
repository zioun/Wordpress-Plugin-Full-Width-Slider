<?php
/*
Plugin Name: Full Width Content Slider
Description: A customizable full-width slider with text, buttons, thumbnails, and images—editable from the dashboard.
Version: 1.0.0
Author: Bhaira
Author URI: https://bhaira.com/
*/

if ( ! defined( 'ABSPATH' ) ) exit; // No direct access

define( 'FW_SLIDER_URL', plugin_dir_url(__FILE__) );
define( 'FW_SLIDER_PATH', plugin_dir_path(__FILE__) );

/**
 * Register settings
 */
function fw_slider_register_settings() {
    register_setting('fw_slider_group', 'fw_slider_slides', [
        'type' => 'array',
        'sanitize_callback' => 'fw_slider_sanitize_slides',
        'default' => []
    ]);
}
add_action('admin_init', 'fw_slider_register_settings');

function fw_slider_sanitize_slides($slides){
    if (!is_array($slides)) return [];
    $clean = [];
    foreach ($slides as $s) {
        $clean[] = [
            'title'    => sanitize_text_field($s['title'] ?? ''),
            'subtitle' => sanitize_text_field($s['subtitle'] ?? ''),
            'desc'     => wp_kses_post($s['desc'] ?? ''),
            'btn1_txt' => sanitize_text_field($s['btn1_txt'] ?? ''),
            'btn1_url' => esc_url_raw($s['btn1_url'] ?? ''),
            'btn2_txt' => sanitize_text_field($s['btn2_txt'] ?? ''),
            'btn2_url' => esc_url_raw($s['btn2_url'] ?? ''),
            'bg_img'   => esc_url_raw($s['bg_img'] ?? ''),
            'thumb1'   => esc_url_raw($s['thumb1'] ?? ''),
            'thumb2'   => esc_url_raw($s['thumb2'] ?? ''),
            'thumb3'   => esc_url_raw($s['thumb3'] ?? ''),
        ];
    }
    return $clean;
}

/**
 * Admin menu
 */
function fw_slider_add_admin_menu() {
    add_menu_page(
        __('Full Width Slider', 'fw-slider'),
        __('Full Width Slider', 'fw-slider'),
        'manage_options',
        'fw-slider',
        'fw_slider_settings_page',
        'dashicons-images-alt2',
        20
    );
}
add_action('admin_menu', 'fw_slider_add_admin_menu');

/**
 * Admin assets (media uploader + our admin.js)
 */
function fw_slider_admin_assets($hook){
    if ($hook !== 'toplevel_page_fw-slider') return;
    wp_enqueue_media();
    wp_enqueue_style('fw-slider-admin', FW_SLIDER_URL . 'assets/admin.css', [], '1.0.0');
    wp_enqueue_script('fw-slider-admin', FW_SLIDER_URL . 'assets/admin.js', ['jquery'], '1.0.0', true);
}
add_action('admin_enqueue_scripts', 'fw_slider_admin_assets');

/**
 * Front assets (only on shortcode render)
 */
function fw_slider_enqueue_front(){
    wp_enqueue_style('fw-slider-style', FW_SLIDER_URL . 'assets/style.css', [], '1.0.0');
    wp_enqueue_script('fw-slider-script', FW_SLIDER_URL . 'assets/script.js', [], '1.0.0', true);
}
/**
 * Shortcode
 */
function fw_slider_shortcode($atts = []) {
    $slides = get_option('fw_slider_slides', []);
    if (empty($slides)) {
        return '<p>' . esc_html__('No slides added yet. Add slides from the dashboard: Full Width Slider.', 'fw-slider') . '</p>';
    }

    // Enqueue assets only when used
    fw_slider_enqueue_front();

    ob_start(); ?>
    <div class="slider-wrap">
      <div class="slider" id="fw-slider">
        <div class="slides">
          <?php foreach ($slides as $slide): ?>
            <div class="slide" style="background-image:url('<?php echo esc_url($slide['bg_img']); ?>');">
              <div class="content">
                <?php if (!empty($slide['title'])): ?>
                  <h2 class="title"><?php echo esc_html($slide['title']); ?></h2>
                <?php endif; ?>
                <?php if (!empty($slide['subtitle'])): ?>
                  <h3 class="subtitle"><?php echo esc_html($slide['subtitle']); ?></h3>
                <?php endif; ?>
                <?php if (!empty($slide['desc'])): ?>
                  <p class="desc"><?php echo wp_kses_post($slide['desc']); ?></p>
                <?php endif; ?>

                <div class="btns">
                  <?php if (!empty($slide['btn1_txt'])): ?>
                    <?php if (!empty($slide['btn1_url'])): ?>
                      <a href="<?php echo esc_url($slide['btn1_url']); ?>" class="btn primary"><?php echo esc_html($slide['btn1_txt']); ?></a>
                    <?php else: ?>
                      <button class="btn primary" type="button"><?php echo esc_html($slide['btn1_txt']); ?></button>
                    <?php endif; ?>
                  <?php endif; ?>

                  <?php if (!empty($slide['btn2_txt'])): ?>
                    <?php if (!empty($slide['btn2_url'])): ?>
                      <a href="<?php echo esc_url($slide['btn2_url']); ?>" class="btn secondary"><?php echo esc_html($slide['btn2_txt']); ?></a>
                    <?php else: ?>
                      <button class="btn secondary" type="button"><?php echo esc_html($slide['btn2_txt']); ?></button>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>

                <?php if (!empty($slide['thumb1']) || !empty($slide['thumb2']) || !empty($slide['thumb3'])): ?>
                <div class="flex-images">
                  <?php if (!empty($slide['thumb1'])): ?>
                    <img src="<?php echo esc_url($slide['thumb1']); ?>" alt="Thumb 1" />
                  <?php endif; ?>
                  <?php if (!empty($slide['thumb2'])): ?>
                    <img src="<?php echo esc_url($slide['thumb2']); ?>" alt="Thumb 2" />
                  <?php endif; ?>
                  <?php if (!empty($slide['thumb3'])): ?>
                    <img src="<?php echo esc_url($slide['thumb3']); ?>" alt="Thumb 3" />
                  <?php endif; ?>
                </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="dots" id="fw-dots"></div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('fullwidth_slider', 'fw_slider_shortcode');

/**
 * Settings Page Markup
 */
function fw_slider_settings_page() {
    if (!current_user_can('manage_options')) return; 
    $slides = get_option('fw_slider_slides', []);
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Full Width Slider Settings', 'fw-slider'); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields('fw_slider_group'); ?>

            <div id="fw-slider-fields" class="fw-slider-fields">
                <?php if (!empty($slides)) : foreach ($slides as $i => $s) : ?>
                    <?php echo fw_slider_admin_slide_block($i, $s); ?>
                <?php endforeach; endif; ?>
            </div>

            <p>
                <button type="button" id="fw-add-slide" class="button button-secondary">+ <?php esc_html_e('Add Slide', 'fw-slider'); ?></button>
            </p>

            <?php submit_button(__('Save Slides', 'fw-slider')); ?>
        </form>
    </div>

    <script type="text/template" id="fw-slide-template">
        <?php echo fw_slider_admin_slide_block('{{index}}', []); ?>
    </script>
    <?php
}

/**
 * Helper: admin slide block HTML
 */
function fw_slider_admin_slide_block($i, $s){
    ob_start(); ?>
    <div class="fw-slide-block">
        <h2><?php echo sprintf(esc_html__('Slide %s', 'fw-slider'), is_numeric($i)? (intval($i)+1) : '{{index_plus}}'); ?></h2>
        <div class="fw-grid">
            <label>Title<br>
                <input type="text" name="fw_slider_slides[<?php echo esc_attr($i); ?>][title]" value="<?php echo esc_attr($s['title'] ?? ''); ?>" class="regular-text">
            </label>
            <label>Subtitle<br>
                <input type="text" name="fw_slider_slides[<?php echo esc_attr($i); ?>][subtitle]" value="<?php echo esc_attr($s['subtitle'] ?? ''); ?>" class="regular-text">
            </label>
            <label>Description<br>
                <textarea name="fw_slider_slides[<?php echo esc_attr($i); ?>][desc]" rows="4" class="large-text"><?php echo esc_textarea($s['desc'] ?? ''); ?></textarea>
            </label>

            <div class="fw-two">
                <label>Button 1 Text<br>
                    <input type="text" name="fw_slider_slides[<?php echo esc_attr($i); ?>][btn1_txt]" value="<?php echo esc_attr($s['btn1_txt'] ?? ''); ?>">
                </label>
                <label>Button 1 URL<br>
                    <input type="url" name="fw_slider_slides[<?php echo esc_attr($i); ?>][btn1_url]" value="<?php echo esc_attr($s['btn1_url'] ?? ''); ?>">
                </label>
            </div>

            <div class="fw-two">
                <label>Button 2 Text<br>
                    <input type="text" name="fw_slider_slides[<?php echo esc_attr($i); ?>][btn2_txt]" value="<?php echo esc_attr($s['btn2_txt'] ?? ''); ?>">
                </label>
                <label>Button 2 URL<br>
                    <input type="url" name="fw_slider_slides[<?php echo esc_attr($i); ?>][btn2_url]" value="<?php echo esc_attr($s['btn2_url'] ?? ''); ?>">
                </label>
            </div>

            <div class="fw-image-row">
                <label>Background Image<br>
                    <input type="url" class="fw-image-url" name="fw_slider_slides[<?php echo esc_attr($i); ?>][bg_img]" value="<?php echo esc_attr($s['bg_img'] ?? ''); ?>">
                    <button class="button fw-upload" data-target="bg_img">Select Image</button>
                </label>
            </div>

            <div class="fw-three">
                <label>Thumb 1<br>
                    <input type="url" class="fw-image-url" name="fw_slider_slides[<?php echo esc_attr($i); ?>][thumb1]" value="<?php echo esc_attr($s['thumb1'] ?? ''); ?>">
                    <button class="button fw-upload" data-target="thumb1">Select</button>
                </label>
                <label>Thumb 2<br>
                    <input type="url" class="fw-image-url" name="fw_slider_slides[<?php echo esc_attr($i); ?>][thumb2]" value="<?php echo esc_attr($s['thumb2'] ?? ''); ?>">
                    <button class="button fw-upload" data-target="thumb2">Select</button>
                </label>
                <label>Thumb 3<br>
                    <input type="url" class="fw-image-url" name="fw_slider_slides[<?php echo esc_attr($i); ?>][thumb3]" value="<?php echo esc_attr($s['thumb3'] ?? ''); ?>">
                    <button class="button fw-upload" data-target="thumb3">Select</button>
                </label>
            </div>

            <button type="button" class="button link-delete fw-remove-slide">Remove this slide</button>
        </div>
        <hr>
    </div>
    <?php
    return ob_get_clean();
}
