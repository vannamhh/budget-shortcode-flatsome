<?php
/**
 * Plugin Name: VN Budget Shortcode
 * Plugin URI: https://github.com/vannamhh/budget-shortcode-flatsome
 * Description: Custom shortcode for VN Budget display
 * Version: 1.0.0
 * Author: Hoang Nam
 * Author URI: https://github.com/vannamhh
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: vn-budget
 */

// Exit if accessed directly
if (!defined('ABSPATH')) exit;

class VN_Budget_Plugin {
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->setup_constants();
        $this->init_hooks();
    }
    
    /**
     * Setup plugin constants
     */
    private function setup_constants() {
        // Plugin path
        if (!defined('VN_BUDGET_PATH')) {
            define('VN_BUDGET_PATH', plugin_dir_path(__FILE__));
        }
        
        // Plugin URL
        if (!defined('VN_BUDGET_URL')) {
            define('VN_BUDGET_URL', plugin_dir_url(__FILE__));
        }
    }
    
    /**
     * Initialize hooks
     */
    private function init_hooks() {
        add_action('ux_builder_setup', array($this, 'register_builder_shortcode'));
        add_shortcode('vn_budget', array($this, 'vn_budget_shortcode'));
    }
    
    /**
     * Register UX Builder shortcode
     */
    public function register_builder_shortcode() {
        if (!function_exists('add_ux_builder_shortcode')) {
            return;
        }
        
        add_ux_builder_shortcode('vn_budget', array(
            'name'      => __('VN Budget', 'vn-budget'),
            'category'  => __('Content'),
            'thumbnail' => $this->get_thumbnail(),
            'template'  => $this->get_template(),
            'info'      => '{{ text }}',
            'wrap'      => false,
            'options' => array(
                'subtitle' => array(
                    'type'       => 'textfield',
                    'heading'    => 'Subtitle',
                    'default'    => 'Tiêu chuẩn',
                ),
                
                'price'          => array(
                    'type'       => 'textfield',
                    'heading'    => 'Budget',
                    'responsive' => false,
                    'min'        => 0,
                    'max'        => 999999999,
                    'step'       => 1000,
                    'auto_focus' => true,
                ),
                
                'session' => array(
                    'type'       => 'slider',
                    'heading'    => 'Session',
                    'default'    => 1,
                    'min'        => 1,
                    'max'        => 200,
                    'step'       => 1,
                ),
                
                'hours' => array(
                    'type'       => 'slider',
                    'heading'    => 'Hours',
                    'default'    => 1,
                    'min'        => 1,
                    'max'        => 12,
                    'step'       => 0.5
                ),
                
                'gap' => array(
                    'type'      => 'scrubfield',
                    'heading'   => __('Gap'),
                    'default'   => '1.6rem',
                    'min'       => 0,
                    'max'       => 100,
                    'step'      => 0.1,
                    'unit'      => 'px',
                    'units'     => ['px', 'em', 'rem', '%'],
                    'on_change' => array(
                        'style' => 'gap: {{ value }}'
                    ),
                ),
                
                'padding'     => array(
                    'type'       => 'margins',
                    'heading'    => 'Padding',
                    'full_width' => true,
                    'min'        => 0,
                    'max'        => 200,
                    'step'       => 1,
                ),
                
                // Advanced Options
                'class' => array(
                    'type' => 'textfield',
                    'heading' => 'CSS class',
                    'default' => '',
                ),
                'visibility' => array(
                    'type' => 'select',
                    'heading' => __('Visibility'),
                    'default' => '',
                    'options' => array(
                        ''   => 'Visible',
                        'hidden'  => 'Hidden',
                        'hide-for-medium'  => 'Hide for Medium/Mobile',
                        'show-for-medium'  => 'Show for Medium/Mobile only',
                        'show-for-small'   => 'Show for Mobile only',
                        'hide-for-small'   => 'Hide for Mobile',
                    ),
                ),
            ),
        ));
    }
    
    /**
     * Get thumbnail for UX Builder
     */
    private function get_thumbnail() {
        if (function_exists('flatsome_ux_builder_thumbnail')) {
            return flatsome_ux_builder_thumbnail('text');
        }
        return '';
    }
    
    /**
     * Get template for UX Builder
     */
    private function get_template() {
        // Template content
        $template = '<div class="budget__item stack stack-col justify-center items-center" ng-style="{
          padding: shortcode.options.padding,
          gap: shortcode.options.gap
        }">
          <div class="text uppercase is-xlarge primary-color" style="text-align: center; line-height: 1.2;">
            <p>{{shortcode.options.subtitle}}</p>
          </div>
          <div class="text primary-color is-xxlarge" style="text-align: center; line-height: 1.2;">
            <p><strong><span style="font-size: 140%;">{{shortcode.options.price | number:0}} VNĐ</span></strong>/học viên</p>
          </div>
          <div class="text is-xlarge" style="text-align: center; line-height: 1.2;">
            <p>{{shortcode.options.session}} buổi x {{shortcode.options.hours}} giờ = {{shortcode.options.session * shortcode.options.hours | number:1}} giờ</p>
          </div>
        </div>';
        
        return $template;
    }
    
    /**
     * VN Budget shortcode function
     */
    public function vn_budget_shortcode($atts, $content = null) {
        extract(shortcode_atts(array(
            '_id' => 'budget-' . rand(),
            'subtitle' => 'Tiêu chuẩn',
            'price' => '',
            'session' => '1',
            'hours' => '1',
            'gap' => '1.6rem',
            'padding'     => '',
            'class' => '',
            'visibility' => '',
        ), $atts));
        
        $session = absint($session);
        $hours = floatval($hours);
        $price = absint($price);
        
        if ($session < 1) $session = 1;
        if ($hours < 1) $hours = 1;
        if ($price < 0) $price = 0;
        
        $classes = array('budget__item', 'stack', 'stack-col', 'justify-center', 'items-center');
        if ($class) $classes[] = $class;
        if ($visibility) $classes[] = $visibility;
        
        $classes = implode(' ', $classes);
        
        $subtitle_html = '';
        if ($subtitle) $subtitle_html = '<p>' . wp_kses_post($subtitle) . '</p>';
        
        $price_html = '';
        if ($price) {
            $formatted_price = number_format($price, 0, '.', ',');
            $price_html = '<p><strong><span style="font-size: 140%;">' . $formatted_price . ' VNĐ</span></strong>/' . __('học viên', 'vn-budget') . '</p>';
        }
        
        $duration_html = '';
        if ($session && $hours) {
            $total = round($session * $hours, 1);
            $formatted_total = number_format($total, 1, '.', ',');
            $duration_html = '<p>' . sprintf(
                __('%s buổi x %s giờ = %s giờ', 'vn-budget'),
                wp_kses_post($session),
                wp_kses_post($hours),
                $formatted_total
            ) . '</p>';
        }
        
        // Build inline style
        $styles = array();
        if (!empty($gap)) {
            $styles[] = 'gap: ' . esc_attr($gap);
        }
        if (!empty($padding)) {
            // If padding is a valid JSON array, parse it
            if (is_string($padding) && is_array(json_decode($padding, true))) {
                $padding_array = json_decode($padding, true);
                if (!empty($padding_array['top'])) $styles[] = 'padding-top: ' . esc_attr($padding_array['top']);
                if (!empty($padding_array['right'])) $styles[] = 'padding-right: ' . esc_attr($padding_array['right']);
                if (!empty($padding_array['bottom'])) $styles[] = 'padding-bottom: ' . esc_attr($padding_array['bottom']);
                if (!empty($padding_array['left'])) $styles[] = 'padding-left: ' . esc_attr($padding_array['left']);
            } else {
                $styles[] = 'padding: ' . esc_attr($padding);
            }
        }
        
        $style_attr = '';
        if (!empty($styles)) {
            $style_attr = ' style="' . implode('; ', $styles) . ';"';
        }
        
        return '<div class="' . esc_attr($classes) . '"' . $style_attr . '>
                <div class="text uppercase is-xlarge primary-color" style="text-align: center; line-height: 1.2;">
                  ' . $subtitle_html . '
                </div>
                <div class="text primary-color is-xxlarge" style="text-align: center; line-height: 1.2;">
                  ' . $price_html . '
                </div>
                <div class="text is-xlarge" style="text-align: center; line-height: 1.2;">
                  ' . $duration_html . '
                </div>
              </div>';
    }
}

// Initialize the plugin
function vn_budget_plugin_init() {
    new VN_Budget_Plugin();
}

add_action('after_setup_theme', 'vn_budget_plugin_init');