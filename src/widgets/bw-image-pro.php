<?php
namespace Modernaweb\BlackWidgets\Widgets;

// If this file is called directly, abort.
if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Image_Size;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Text_Shadow;

/**
 * Image Pro widget.
 *
 * Image with optional parallax, transform effects and scroll-based movement.
 *
 * @since 1.0.0
 */
class ImagePro extends \Elementor\Widget_Base {

    public function __construct( $data = [], $args = null ) {
        parent::__construct( $data, $args );
        wp_register_style( 'black-widgets-image', BLACK_WIDGETS_PLUGIN_URL . 'assets/css/image.css', [], $this->image_asset_ver( 'assets/css/image.css' ) );

        // The script cannot be localized this early, so GSAP-related functionality is output as inline JS.
        wp_register_script( 'black-widgets-image', BLACK_WIDGETS_PLUGIN_URL . 'assets/js/image.js', [ 'jquery', 'black-widgets-simple-parallax' ], $this->image_asset_ver( 'assets/js/image.js' ), true );
    }

    /**
     * Get widget name.
     *
     * Retrieve the image widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name() {
        return 'b_image';
    }

    /**
     * Get widget title.
     *
     * Retrieve the image widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title() {
        return __( 'Black Image Pro', 'blackwidgets' );
    }

    /**
     * Get widget icon.
     *
     * Retrieve the image widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-image';
    }

    /**
     * Get widget categories.
     *
     * Retrieve the list of categories the image widget belongs to.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Widget categories.
     */
    public function get_categories() {
        return [ 'black_widgets' ];
    }

    public function get_style_depends() {
        return [ 'black-widgets-image' ];
    }

    /**
     * Cache-bust CSS/JS when the file changes (same plugin version).
     *
     * @param string $rel Path relative to the plugin root.
     * @return string
     */
    private function image_asset_ver( $rel ) {
        $ver  = BLACK_WIDGETS_VERSION;
        $path = BLACK_WIDGETS_PLUGIN_PATH . ltrim( $rel, '/\\' );
        if ( is_readable( $path ) ) {
            $ver .= '.' . (int) filemtime( $path );
        }
        return $ver;
    }

    public function get_script_depends() {
        $deps = [ 'black-widgets-simple-parallax', 'black-widgets-image' ];

        if ( $this->is_gsap_enabled() ) {
            $deps[] = 'GSAP';
            $deps[] = 'GSAP-ScrollTrigger';
        }

        return $deps;
    }

    /**
     * Raw settings safe when Elementor data is not initialized yet.
     *
     * @return array
     */
    protected function get_early_settings(): array {
        return black_widgets_elementor_raw_settings( $this );
    }

    /**
     * Whether GSAP is enabled in plugin options with both CDN URLs set.
     *
     * @return bool
     */
    public function is_gsap_enabled() {
        return \Modernaweb\BlackWidgets\Plugin_Options::is_gsap_ready();
    }

    protected function is_dynamic_content(): bool {
        return false;
    }

    /**
     * Register the image widget controls.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function register_controls() {

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__( 'Content', 'blackwidgets' ),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'custom_panel_alert',
            [
                'type' => \Elementor\Controls_Manager::ALERT,
                'alert_type' => 'info',     /* info, success, warning, danger */
                'heading' => esc_html__( 'Feel free to edit. Check this widget\'s demo.', 'blackwidgets' ),
                'content' => sprintf(
                    '%s <a href="https://modernaweb.net/black-widgets/all-widgets/black-image-pro/" target="_blank">%s</a>',
                    esc_html__( 'Check ', 'blackwidgets' ),
                    esc_html__( 'Demo', 'blackwidgets' )
                ),
            ]
        );

        $this->add_control(
            'image',
            [
                'label' => esc_html__( 'Choose Image', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::MEDIA,
                'default' => [
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ],
            ]
        );

        // Alignment
        $this->add_responsive_control(
            'widget_alignment',
            [
                'label'     => esc_html__( 'Text Alignment', 'blackwidgets' ),
                'type'      => \Elementor\Controls_Manager::CHOOSE,
                'options'   => [
                    'left'   => [
                        'title' => esc_html__( 'Left', 'blackwidgets' ),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'blackwidgets' ),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right'  => [
                        'title' => esc_html__( 'Right', 'blackwidgets' ),
                        'icon'  => 'eicon-text-align-right',
                    ],
                ],
                'default'   => 'center',
                'toggle'    => true,
            ]
        );

        $this->add_group_control(
            Group_Control_Image_Size::get_type(),
            [
                'name' => 'thumbnail',
                'exclude' => [ 'custom' ],
                'include' => [],
                'default' => 'full',
            ]
        );

        // Link?
        $this->add_control(
            'image_link',
            [
                'label' => esc_html__( 'Add link for Image?', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'no',
                'options' => [
                    'no' => esc_html__( 'No', 'blackwidgets' ),
                    'yes' => esc_html__( 'Yes', 'blackwidgets' ),
                ],
            ]
        );

        $this->add_control(
            'image_link_url',
            [
                'label' => esc_html__( 'Link', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://your-link.com', 'blackwidgets' ),
                'show_external' => true,
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                ],
                'condition'  => [
                    'image_link' => [
                        'yes',
                    ],
                ],
            ]
        );

        $this->add_control(
            'show_caption',
            [
                'label'        => esc_html__( 'Show Caption', 'blackwidgets' ),
                'description'  => esc_html__( 'Uses the Caption field from the WordPress media library for the chosen image.', 'blackwidgets' ),
                'type'         => \Elementor\Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'Show', 'blackwidgets' ),
                'label_off'    => esc_html__( 'Hide', 'blackwidgets' ),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $gsap_on = \Modernaweb\BlackWidgets\Plugin_Options::is_gsap_toggle_on();
        if ( $gsap_on ) {

            // Enable Image Movement Animate
            $this->add_control(
                'image_movement2',
                [
                    'label' 		=> esc_html__( 'Image Movement Animate → From', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::SWITCHER,
                    'label_on' 		=> esc_html__( 'Enable', 'blackwidgets' ),
                    'label_off' 	=> esc_html__( 'Disable', 'blackwidgets' ),
                    'return_value' 	=> 'on',
                    'default' 		=> 'off',
                ]
            );

            // Start From
            $this->add_control(
                'trigger_hook2',
                [
                    'label' 		=> esc_html__( 'Start Point', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'placeholder'   => 'center',
                    'default'       => 'center',
                    'condition' 	=> [
                        'image_movement2' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            $this->add_control(
                'trigger_hook4',
                [
                    'label' 		=> esc_html__( 'End Point', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'placeholder'   => 'bottom',
                    'default'       => 'bottom',
                    'condition' 	=> [
                        'image_movement2' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Length
            $this->add_control(
                'duration2',
                [
                    'label' 		=> esc_html__( 'Duration', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'placeholder'   => '0.4',
                    'default'       => '0.4',
                    'condition' 	=> [
                        'image_movement2' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Vertical Movement
            $this->add_control(
                'vertical_movement2',
                [
                    'label' 		=> esc_html__( 'Vertical Movement', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement2' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Horizontal Movement
            $this->add_control(
                'horizontal_movement2',
                [
                    'label' 		=> esc_html__( 'Horizontal Movement', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement2' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Opacity at End
            $this->add_control(
                'opacity2',
                [
                    'label' 		=> esc_html__( 'Opacity at End', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement2' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Rotation at End
            $this->add_control(
                'rotation2',
                [
                    'label' 		=> esc_html__( 'Rotation at End', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement2' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Enable Image Movement Animate
            $this->add_control(
                'image_movement',
                [
                    'label' 		=> esc_html__( 'Image Movement Animate → To', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::SWITCHER,
                    'label_on' 		=> esc_html__( 'Enable', 'blackwidgets' ),
                    'label_off' 	=> esc_html__( 'Disable', 'blackwidgets' ),
                    'return_value' 	=> 'on',
                    'default' 		=> 'off',
                ]
            );

            // Start From
            $this->add_control(
                'trigger_hook',
                [
                    'label' 		=> esc_html__( 'Start Point', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'placeholder'   => 'center',
                    'default'       => 'center',
                    'condition' 	=> [
                        'image_movement' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            $this->add_control(
                'trigger_hook3',
                [
                    'label' 		=> esc_html__( 'End Point', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'placeholder'   => 'top',
                    'default'       => 'top',
                    'condition' 	=> [
                        'image_movement' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Length
            $this->add_control(
                'duration',
                [
                    'label' 		=> esc_html__( 'Duration', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'placeholder'   => '0.4',
                    'default'       => '0.4',
                    'condition' 	=> [
                        'image_movement' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Vertical Movement
            $this->add_control(
                'vertical_movement',
                [
                    'label' 		=> esc_html__( 'Vertical Movement', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Horizontal Movement
            $this->add_control(
                'horizontal_movement',
                [
                    'label' 		=> esc_html__( 'Horizontal Movement', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Opacity at End
            $this->add_control(
                'opacity',
                [
                    'label' 		=> esc_html__( 'Opacity at End', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement' 	=> [
                            'on',
                        ],
                    ],
                ]
            );

            // Rotation at End
            $this->add_control(
                'rotation',
                [
                    'label' 		=> esc_html__( 'Rotation at End', 'blackwidgets' ),
                    'type' 			=> \Elementor\Controls_Manager::TEXT,
                    'condition' 	=> [
                        'image_movement' 	=> [
                            'on',
                        ],
                    ],
                ]
            );
        }

        // Enable Image Movement Animate
        $this->add_control(
            'image_parllax',
            [
                'label' 		=> esc_html__( 'Extra Image Parallax', 'blackwidgets' ),
                'type' 			=> \Elementor\Controls_Manager::SWITCHER,
                'label_on' 		=> esc_html__( 'Enable', 'blackwidgets' ),
                'label_off' 	=> esc_html__( 'Disable', 'blackwidgets' ),
                'return_value' 	=> 'bw-parallax',
                'default' 		=> 'off',
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'style_section',
            [
                'label' => esc_html__( 'Image Box Style', 'blackwidgets' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'widget_img_width',
            [
                'label' => esc_html__( 'Width', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img' => 'width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->start_controls_tabs('black_widget_1_tab');
        $this->start_controls_tab(
            'tab_1_normal',
            [
                'label' => esc_html__( 'Normal', 'blackwidgets' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'widget_box_background',
                'label' => esc_html__( 'Background', 'blackwidgets' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .bw-image img',
            ]
        );

        $this->add_control(
            'widget_normal_style_blur',
            [
                'label' => esc_html__( 'Blur', 'blackwidgets' ),
                'description' => esc_html__( 'Background (only for color) with low opacity is required.', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img' => 'backdrop-filter: blur({{SIZE}}{{UNIT}}) !important;',
                ],
            ]
        );

        $this->add_control(
            'hr1',
            [
                'type' => \Elementor\Controls_Manager::DIVIDER,
            ]
        );

        $this->add_responsive_control(
            'widget_box_margin',
            [
                'label' => esc_html__( 'Margin', 'blackwidgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'widget_box_padding',
            [
                'label' => esc_html__( 'Padding', 'blackwidgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'hr2',
            [
                'type' => \Elementor\Controls_Manager::DIVIDER,
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'widget_box_border',
                'label' => esc_html__( 'Border', 'blackwidgets' ),
                'selector' => '{{WRAPPER}} .bw-image img, {{WRAPPER}} .bw-image .simpleParallax',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'widget_box_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'blackwidgets' ),
                'selector' => '{{WRAPPER}} .bw-image img, {{WRAPPER}} .bw-image .simpleParallax',
            ]
        );

        $this->add_control(
            'widget_box_border_radius', //param_name
            [
                'label' 		=> esc_html__( 'Border Radius', 'blackwidgets' ),
                'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img, {{WRAPPER}} .bw-image .simpleParallax' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name' => 'image_css_filter',
                'selector' =>
                    '{{WRAPPER}} .bw-image img'
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'tab_1_hover',
            [
                'label' => esc_html__( 'Hover', 'blackwidgets' ),
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'widget_hover_box_background',
                'label' => esc_html__( 'Background', 'blackwidgets' ),
                'types' => [ 'classic', 'gradient', ],
                'selector' => '{{WRAPPER}} .bw-image img:hover',
            ]
        );

        $this->add_control(
            'widget_hover_style_blur',
            [
                'label' => esc_html__( 'Blur', 'blackwidgets' ),
                'description' => esc_html__( 'Background /color/ with low opacity is required.', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::SLIDER,
                'size_units' => [ 'px', '%' ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                        'step' => 1,
                    ],
                    '%' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img:hover' => 'backdrop-filter: blur({{SIZE}}{{UNIT}}) !important;',
                ],
            ]
        );

        $this->add_control(
            'hr3',
            [
                'type' => \Elementor\Controls_Manager::DIVIDER,
            ]
        );

        $this->add_responsive_control(
            'widget_hover_box_margin',
            [
                'label' => esc_html__( 'Margin', 'blackwidgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img:hover' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'widget_hover_box_padding',
            [
                'label' => esc_html__( 'Padding', 'blackwidgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img:hover' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'hr4',
            [
                'type' => \Elementor\Controls_Manager::DIVIDER,
            ]
        );

        $this->add_group_control(
            Group_Control_Border::get_type(),
            [
                'name' => 'widget_hover_box_border',
                'label' => esc_html__( 'Border', 'blackwidgets' ),
                'selector' => '{{WRAPPER}} .bw-image img:hover, {{WRAPPER}} .bw-image .simpleParallax:hover',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'widget_hover_box_box_shadow',
                'label' => esc_html__( 'Box Shadow', 'blackwidgets' ),
                'selector' => '{{WRAPPER}} .bw-image img:hover, {{WRAPPER}} .bw-image .simpleParallax:hover',
            ]
        );

        $this->add_control(
            'widget_hover_box_border_radius', //param_name
            [
                'label' 		=> esc_html__( 'Border Radius', 'blackwidgets' ),
                'type' 			=> \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', 'em', '%' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image img:hover, {{WRAPPER}} .bw-image .simpleParallax:hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Css_Filter::get_type(),
            [
                'name' => 'image_css_filter_hover',
                'selector' =>
                    '{{WRAPPER}} .bw-image img:hover'
            ]
        );

        $this->add_control(
            'hover_animation',
            [
                'label' => esc_html__( 'Hover Animation', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::HOVER_ANIMATION,
                'prefix_class' => 'elementor-animation-',
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'style_caption_section',
            [
                'label' => esc_html__( 'Caption', 'blackwidgets' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                'condition' => [
                    'show_caption' => 'yes',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'caption_typography',
                'selector' => '{{WRAPPER}} .bw-image .bw-image-caption',
            ]
        );

        $this->add_control(
            'caption_color',
            [
                'label' => esc_html__( 'Text Color', 'blackwidgets' ),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .bw-image .bw-image-caption' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Background::get_type(),
            [
                'name' => 'caption_background',
                'label' => esc_html__( 'Background', 'blackwidgets' ),
                'types' => [ 'classic', 'gradient' ],
                'selector' => '{{WRAPPER}} .bw-image .bw-image-caption',
            ]
        );

        $this->add_group_control(
            Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'caption_text_shadow',
                'label' => esc_html__( 'Text Shadow', 'blackwidgets' ),
                'selector' => '{{WRAPPER}} .bw-image .bw-image-caption',
            ]
        );

        $this->add_responsive_control(
            'caption_text_align',
            [
                'label' => esc_html__( 'Text Align', 'blackwidgets' ),
                'type' => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__( 'Left', 'blackwidgets' ),
                        'icon' => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__( 'Center', 'blackwidgets' ),
                        'icon' => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__( 'Right', 'blackwidgets' ),
                        'icon' => 'eicon-text-align-right',
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image .bw-image-caption' => 'text-align: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'caption_margin',
            [
                'label' => esc_html__( 'Margin', 'blackwidgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image .bw-image-caption' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'caption_padding',
            [
                'label' => esc_html__( 'Padding', 'blackwidgets' ),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => [ 'px', '%', 'em' ],
                'selectors' => [
                    '{{WRAPPER}} .bw-image .bw-image-caption' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'transform_section',
            [
                'label' => esc_html__( '2D & 3D Normal Transform Style', 'blackwidgets' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Enable Image Movement Animate
        $this->add_control(
            'transform_normal_option',
            [
                'label' 		=> esc_html__( 'Transform Style', 'blackwidgets' ),
                'type' 			=> \Elementor\Controls_Manager::SWITCHER,
                'label_on' 		=> esc_html__( 'Enable', 'blackwidgets' ),
                'label_off' 	=> esc_html__( 'Disable', 'blackwidgets' ),
                'return_value' 	=> 'normal_transform',
                'default' 		=> 'off',
            ]
        );

        $this->start_controls_tabs('transform_tabs', [
            'condition' 	=> [
                'transform_normal_option' 	=> [
                    'normal_transform',
                ],
            ],
        ]);
        $this->start_controls_tab(
            'transform_tab_move',
            [
                'label' => esc_html__( 'Move', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'move_normal_x',
            [
                'label' => esc_html__( 'Move on → X', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 2,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'movement on the diagram X - do not leave empty!', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'move_normal_y',
            [
                'label' => esc_html__( 'Move on ↑ Y', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 2,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'movement on the diagram Y - do not leave empty!', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'move_normal_z',
            [
                'label' => esc_html__( 'Move on ↙ Z', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 2,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'movement on the diagram Z - do not leave empty!', 'blackwidgets' ),
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'transform_tab_scale',
            [
                'label' => esc_html__( 'Scale', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'scale_normal_x',
            [
                'label' => esc_html__( 'Scale on → X', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 1,
                ],
                'description' => esc_html__( 'set 1.1 to scale on left and right - do not set 0', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'scale_normal_y',
            [
                'label' => esc_html__( 'Scale on ↑ Y', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 1,
                ],
                'description' => esc_html__( 'set 1.1 to scale on top and bottom - do not set 0', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'scale_normal_z',
            [
                'label' => esc_html__( 'Scale on ↙ Z', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 1,
                ],
                'description' => esc_html__( 'If you want to use scale Z or 3D Scale, you should set perspective size', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'perspective',
            [
                'label' => esc_html__( 'Self Perspective ◊', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'ps' ],
                'range' => [
                    'px' => [
                        'min' => -3000,
                        'max' => 3000,
                        'step' => 50,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'If you want to use scale Z or 3D Scale, you should set perspective size', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'perspective_child',
            [
                'label' => esc_html__( 'Children Perspective ◊', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'ps' ],
                'range' => [
                    'px' => [
                        'min' => -3000,
                        'max' => 3000,
                        'step' => 50,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'If you want to use scale Z or 3D Scale, you should set perspective size', 'blackwidgets' ),
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'transform_tab_rotate',
            [
                'label' => esc_html__( 'Rotate', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'rotate_normal_x',
            [
                'label' => esc_html__( 'Rotate on → X', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->add_responsive_control(
            'rotate_normal_y',
            [
                'label' => esc_html__( 'Rotate on ↑ Y', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->add_responsive_control(
            'rotate_normal_z',
            [
                'label' => esc_html__( 'Rotate on ↙ Z', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'transform_tab_skew',
            [
                'label' => esc_html__( 'Skew', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'skew_normal_x',
            [
                'label' => esc_html__( 'Skew on → X ▱', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->add_responsive_control(
            'skew_normal_y',
            [
                'label' => esc_html__( 'Skew on ↑ Y ▱', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();

        $this->start_controls_section(
            'image_pro_cursor_animate',
            [
                'label' => esc_html__( 'Cursor & Hover Animate', 'blackwidgets' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Select type of the title
        $this->add_control(
            'widget_cursor',
            [
                'label' => esc_html__( 'Select Cursor Style', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'auto' 			=> esc_html__( 'auto', 'blackwidgets' ),
                    'default' 		=> esc_html__( 'default', 'blackwidgets' ),
                    'none' 			=> esc_html__( 'none', 'blackwidgets' ),
                    'pointer' 		=> esc_html__( 'pointer', 'blackwidgets' ),
                    'not-Allowed' 	=> esc_html__( 'not-Allowed', 'blackwidgets' ),
                    'wait' 			=> esc_html__( 'wait', 'blackwidgets' ),
                    'progress' 		=> esc_html__( 'progress', 'blackwidgets' ),
                    'help' 			=> esc_html__( 'help', 'blackwidgets' ),
                    'context-menu' 	=> esc_html__( 'context-menu', 'blackwidgets' ),
                    'cell' 			=> esc_html__( 'cell', 'blackwidgets' ),
                    'crosshair' 	=> esc_html__( 'crosshair', 'blackwidgets' ),
                    'text' 			=> esc_html__( 'text', 'blackwidgets' ),
                    'wetical-text' 	=> esc_html__( 'wetical-text', 'blackwidgets' ),
                    'grab' 			=> esc_html__( 'grab', 'blackwidgets' ),
                    'grabbing' 		=> esc_html__( 'grabbing', 'blackwidgets' ),
                    'alias' 		=> esc_html__( 'alias', 'blackwidgets' ),
                    'copy' 			=> esc_html__( 'copy', 'blackwidgets' ),
                    'move' 			=> esc_html__( 'move', 'blackwidgets' ),
                    'zoom-in'		=> esc_html__( 'zoom-in', 'blackwidgets' ),
                    'zoom-out' 		=> esc_html__( 'zoom-out', 'blackwidgets' ),
                    'col-resize' 	=> esc_html__( 'col-resize', 'blackwidgets' ),
                    'row-resize' 	=> esc_html__( 'row-resize', 'blackwidgets' ),
                    'nesw-resize' 	=> esc_html__( 'nesw-resize', 'blackwidgets' ),
                    'newse-resize' 	=> esc_html__( 'newse-resize', 'blackwidgets' ),
                    'ew-resize' 	=> esc_html__( 'ew-resize', 'blackwidgets' ),
                    'ns-resize' 	=> esc_html__( 'ns-resize', 'blackwidgets' ),
                    'n-resize' 		=> esc_html__( 'n-resize', 'blackwidgets' ),
                    'w-resize' 		=> esc_html__( 'w-resize', 'blackwidgets' ),
                    's-resize' 		=> esc_html__( 's-resize', 'blackwidgets' ),
                    'e-resize' 		=> esc_html__( 'e-resize', 'blackwidgets' ),
                    'nw-resize' 	=> esc_html__( 'nw-resize', 'blackwidgets' ),
                    'ne-resize' 	=> esc_html__( 'ne-resize', 'blackwidgets' ),
                    'sw-resize' 	=> esc_html__( 'sw-resize', 'blackwidgets' ),
                    'se-resize'		=> esc_html__( 'se-resize', 'blackwidgets' ),
                ],
                'description' => esc_html__( 'It just work with scroll down and does not work on first section. it works once', 'blackwidgets' ),
            ]
        );

        $this->add_control(
            'image_pro_anime',
            [
                'label' => esc_html__( 'Type Custom Animate', 'blackwidgets' ),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__( 'all 0.23s ease', 'blackwidgets' ),
            ]
        );

        $this->end_controls_section();

        $this->start_controls_section(
            'transform_section_hover',
            [
                'label' => esc_html__( '2D & 3D Hover Transform Style', 'blackwidgets' ),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE,
            ]
        );

        // Enable Image Movement Animate
        $this->add_control(
            'transform_hover_option',
            [
                'label' 		=> esc_html__( 'Transform Style', 'blackwidgets' ),
                'type' 			=> \Elementor\Controls_Manager::SWITCHER,
                'label_on' 		=> esc_html__( 'Enable', 'blackwidgets' ),
                'label_off' 	=> esc_html__( 'Disable', 'blackwidgets' ),
                'return_value' 	=> 'hover_transform',
                'default' 		=> 'off',
            ]
        );

        $this->start_controls_tabs('transform_hover_tabs', [
            'condition' 	=> [
                'transform_hover_option' 	=> [
                    'hover_transform',
                ],
            ],
        ]);
        $this->start_controls_tab(
            'transform_tab_move_hover',
            [
                'label' => esc_html__( 'Move', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'move_hover_x',
            [
                'label' => esc_html__( 'Move on → X', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 2,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'movement on the diagram X - do not leave empty!', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'move_hover_y',
            [
                'label' => esc_html__( 'Move on ↑ Y', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 2,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'movement on the diagram Y - do not leave empty!', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'move_hover_z',
            [
                'label' => esc_html__( 'Move on ↙ Z', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'px' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 2,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'movement on the diagram Z - do not leave empty!', 'blackwidgets' ),
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'transform_tab_scale_hover',
            [
                'label' => esc_html__( 'Scale', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'scale_hover_x',
            [
                'label' => esc_html__( 'Scale on → X', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 1,
                ],
                'description' => esc_html__( 'set 1.1 to scale on left and right - do not set 0', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'scale_hover_y',
            [
                'label' => esc_html__( 'Scale on ↑ Y', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 1,
                ],
                'description' => esc_html__( 'set 1.1 to scale on top and bottom - do not set 0', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'scale_hover_z',
            [
                'label' => esc_html__( 'Scale on ↙ Z', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 1,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 1,
                ],
                'description' => esc_html__( 'If you want to use scale Z or 3D Scale, you should set perspective size', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'perspective_hover',
            [
                'label' => esc_html__( 'Self Perspective ◊', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'ps' ],
                'range' => [
                    'px' => [
                        'min' => -3000,
                        'max' => 3000,
                        'step' => 50,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'If you want to use scale Z or 3D Scale, you should set perspective size', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'perspective_child_hover',
            [
                'label' => esc_html__( 'Children Perspective ◊', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'ps' ],
                'range' => [
                    'px' => [
                        'min' => -3000,
                        'max' => 3000,
                        'step' => 50,
                    ],
                ],
                'default'  => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'description' => esc_html__( 'If you want to use scale Z or 3D Scale, you should set perspective size', 'blackwidgets' ),
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'transform_tab_rotate_hover',
            [
                'label' => esc_html__( 'Rotate', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'rotate_hover_x',
            [
                'label' => esc_html__( 'Rotate on → X', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->add_responsive_control(
            'rotate_hover_y',
            [
                'label' => esc_html__( 'Rotate on ↑ Y', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->add_responsive_control(
            'rotate_hover_z',
            [
                'label' => esc_html__( 'Rotate on ↙ Z', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->end_controls_tab();
        $this->start_controls_tab(
            'transform_tab_skew_hover',
            [
                'label' => esc_html__( 'Skew', 'blackwidgets' ),
            ]
        );

        $this->add_responsive_control(
            'skew_hover_x',
            [
                'label' => esc_html__( 'Skew on → X ▱', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->add_responsive_control(
            'skew_hover_y',
            [
                'label' => esc_html__( 'Skew on ↑ Y ▱', 'blackwidgets' ),
                'type' => Controls_Manager::SLIDER,
                'size_units' => [ 'deg' ],
                'range' => [
                    'px' => [
                        'min' => -100,
                        'max' => 100,
                        'step' => 5,
                    ],
                ],
                'default'  => [
                    'unit' => 'deg',
                    'size' => 0,
                ]
            ]
        );

        $this->end_controls_tab();
        $this->end_controls_tabs();

        $this->end_controls_section();

    }

    /**
     * Render the image widget output on the frontend.
     *
     * Outputs the widget HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render() {

        $settings   				= $this->get_settings_for_display();
        // Variables
        $type 	           			= isset($settings['widget_type']) 						? $settings['widget_type'] 							: 'type';
        $alignment 	       			= isset($settings['widget_alignment']) 					? $settings['widget_alignment'] 					: '';
        $image_link 	   			= isset($settings['image_link']) 						? $settings['image_link'] 							: '';
        $link_url                   = ( isset( $settings['image_link_url'] ) && is_array( $settings['image_link_url'] ) && ! empty( $settings['image_link_url']['url'] ) )
            ? trim( (string) $settings['image_link_url']['url'] )
            : '';
        $has_image_link             = ( 'yes' === $image_link && '' !== $link_url );
        if ( $has_image_link ) {
            $this->remove_render_attribute( 'image_link' );
            $this->add_link_attributes( 'image_link', $settings['image_link_url'] );
            $this->add_render_attribute( 'image_link', 'class', 'bw-image-link' );
        }

        $show_caption = isset( $settings['show_caption'] ) ? $settings['show_caption'] : '';
        $caption_text = '';
        if ( 'yes' === $show_caption && isset( $settings['image'] ) && is_array( $settings['image'] ) && ! empty( $settings['image']['id'] ) ) {
            $image_id = absint( $settings['image']['id'] );
            if ( $image_id > 0 && function_exists( 'wp_get_attachment_caption' ) ) {
                $maybe_caption = wp_get_attachment_caption( $image_id );
                $caption_text  = is_string( $maybe_caption ) ? trim( $maybe_caption ) : '';
            }
        }
        $has_caption = ( '' !== $caption_text );
        // Parallax
        $parallax					= isset($settings['image_parllax'])						? $settings['image_parllax']						: '';
        // Transform Option
        $normal_transform			= isset($settings['transform_normal_option'])			? $settings['transform_normal_option']				: '';
        $hover_transform			= isset($settings['transform_hover_option'])			? $settings['transform_hover_option']				: '';
        $move_normal_x				= isset($settings['move_normal_x'])						? $settings['move_normal_x']						: '0px';
        $move_normal_y				= isset($settings['move_normal_y'])						? $settings['move_normal_y']						: '0px';
        $move_normal_z				= isset($settings['move_normal_z'])						? $settings['move_normal_z']						: '0px';
        $scale_normal_x				= isset($settings['scale_normal_x'])					? $settings['scale_normal_x']						: '1';
        $scale_normal_y				= isset($settings['scale_normal_y'])					? $settings['scale_normal_y']						: '1';
        $scale_normal_z				= isset($settings['scale_normal_z'])					? $settings['scale_normal_z']						: '1';
        $rotate_normal_x			= isset($settings['rotate_normal_x'])					? $settings['rotate_normal_x']						: '0deg';
        $rotate_normal_y			= isset($settings['rotate_normal_y'])					? $settings['rotate_normal_y']						: '0deg';
        $rotate_normal_z			= isset($settings['rotate_normal_z'])					? $settings['rotate_normal_z']						: '0deg';
        $skew_normal_x				= isset($settings['skew_normal_x'])						? $settings['skew_normal_x']						: '0deg';
        $skew_normal_y				= isset($settings['skew_normal_y'])						? $settings['skew_normal_y']						: '0deg';
        $perspective				= isset($settings['perspective'])						? $settings['perspective']							: '0px';
        $perspective_child			= isset($settings['perspective_child'])					? $settings['perspective_child']					: '0px';
        $cursor						= isset($settings['widget_cursor'])						? $settings['widget_cursor']						: 'auto';
        $cursor_keys    = [ 'auto', 'default', 'none', 'pointer', 'not-Allowed', 'wait', 'progress', 'help', 'context-menu', 'cell', 'crosshair', 'text', 'wetical-text', 'grab', 'grabbing', 'alias', 'copy', 'move', 'zoom-in', 'zoom-out', 'col-resize', 'row-resize', 'nesw-resize', 'newse-resize', 'ew-resize', 'ns-resize', 'n-resize', 'w-resize', 's-resize', 'e-resize', 'nw-resize', 'ne-resize', 'sw-resize', 'se-resize' ];
        $cursor         = black_widgets_allowed_value( $cursor, $cursor_keys, 'default' );
        if ( $has_image_link && ( 'auto' === $cursor || 'default' === $cursor ) ) {
            $cursor = 'pointer';
        }
        $animate					= isset($settings['image_pro_anime'])					? $settings['image_pro_anime']						: 'all 0.3s ease';
        $move_hover_x				= isset($settings['move_hover_x'])						? $settings['move_hover_x']							: '0px';
        $move_hover_y				= isset($settings['move_hover_y'])						? $settings['move_hover_y']							: '0px';
        $move_hover_z				= isset($settings['move_hover_z'])						? $settings['move_hover_z']							: '0px';
        $scale_hover_x				= isset($settings['scale_hover_x'])						? $settings['scale_hover_x']						: '1';
        $scale_hover_y				= isset($settings['scale_hover_y'])						? $settings['scale_hover_y']						: '1';
        $scale_hover_z				= isset($settings['scale_hover_z'])						? $settings['scale_hover_z']						: '1';
        $rotate_hover_x				= isset($settings['rotate_hover_x'])					? $settings['rotate_hover_x']						: '0deg';
        $rotate_hover_y				= isset($settings['rotate_hover_y'])					? $settings['rotate_hover_y']						: '0deg';
        $rotate_hover_z				= isset($settings['rotate_hover_z'])					? $settings['rotate_hover_z']						: '0deg';
        $skew_hover_x				= isset($settings['skew_hover_x'])						? $settings['skew_hover_x']							: '0deg';
        $skew_hover_y				= isset($settings['skew_hover_y'])						? $settings['skew_hover_y']							: '0deg';
        $perspective_hover			= isset($settings['perspective_hover'])					? $settings['perspective_hover']					: '0px';
        $perspective_child_hover	= isset($settings['perspective_child_hover'])			? $settings['perspective_child_hover']				: '0px';
        $data_id                	= 'bw_' . uniqid();
        $gsap_ready                 = \Modernaweb\BlackWidgets\Plugin_Options::is_gsap_ready();
        $image_movement  = isset( $settings['image_movement'] ) ? $settings['image_movement'] : '';
        $image_movement2 = isset( $settings['image_movement2'] ) ? $settings['image_movement2'] : '';
        $translatex 				= isset( $move_normal_x["size"] ) 						? $move_normal_x["size"] . $move_normal_x["unit"] : '';
        $translatey 				= isset( $move_normal_y["size"] ) 						? $move_normal_y["size"] . $move_normal_y["unit"] : '';
        $translatez 				= isset( $move_normal_z["size"] ) 						? $move_normal_z["size"] . $move_normal_z["unit"] : '';
        $translate3d 				= 'translate3d(' . $translatex . ', ' . $translatey . ', ' . $translatez . ')';
        $scalex 					= isset( $scale_normal_x["size"] ) 						? $scale_normal_x["size"] : '';
        $scaley 					= isset( $scale_normal_y["size"] ) 						? $scale_normal_y["size"] : '';
        $scalez 					= isset( $scale_normal_z["size"] ) 						? $scale_normal_z["size"] : '';
        $scale3dx 					= isset( $scale_normal_z["size"] ) 						? '-webkit-transform-style: preserve-3d; transform-style: preserve-3d;' : '';
        $scale3d 					= 'scale3d(' . $scalex . ', ' . $scaley . ', ' . $scalez . ')';
        $rotatex 					= isset( $rotate_normal_x["size"] ) 					? 'rotateX(' . $rotate_normal_x["size"] . $rotate_normal_x["unit"] . ')' : '';
        $rotatey 					= isset( $rotate_normal_y["size"] ) 					? 'rotateY(' . $rotate_normal_y["size"] . $rotate_normal_y["unit"] . ')' : '';
        $rotatez 					= isset( $rotate_normal_z["size"] ) 					? 'rotateZ(' . $rotate_normal_z["size"] . $rotate_normal_z["unit"] . ')' : '';
        $skewx 						= isset( $skew_normal_x["size"] ) 						? $skew_normal_x["size"] . $skew_normal_x["unit"] : '';
        $skewy 						= isset( $skew_normal_y["size"] ) 						? $skew_normal_y["size"] . $skew_normal_y["unit"] : '';
        $skew 						= 'skew(' . $skewx . ', ' . $skewy . ')';
        $perspective 				= isset( $perspective["size"] ) 						? 'perspective:' . $perspective["size"] . $perspective["unit"] . '; -webkit-perspective:' . $perspective["size"] . $perspective["unit"] . ';': '';
        $perspective_child 			= isset( $perspective_child["size"] ) 					? 'perspective(' . $perspective_child["size"] . $perspective_child["unit"] . ')': '';
        $translatex_hover			= isset( $move_hover_x["size"] ) 						? $move_hover_x["size"] . $move_hover_x["unit"] : '';
        $translatey_hover			= isset( $move_hover_y["size"] ) 						? $move_hover_y["size"] . $move_hover_y["unit"] : '';
        $translatez_hover			= isset( $move_hover_z["size"] ) 						? $move_hover_z["size"] . $move_hover_z["unit"] : '';
        $translate3d_hover			= 'translate3d(' . $translatex_hover . ', ' . $translatey_hover . ', ' . $translatez_hover . ')';
        $scalex_hover 				= isset( $scale_hover_x["size"] ) 						? $scale_hover_x["size"] : '';
        $scaley_hover 				= isset( $scale_hover_y["size"] ) 						? $scale_hover_y["size"] : '';
        $scalez_hover 				= isset( $scale_hover_z["size"] ) 						? $scale_hover_z["size"] : '';
        $scale3dx_hover 			= isset( $scale_hover_z["size"] ) 						?'-webkit-transform-style: preserve-3d; transform-style: preserve-3d;' : '';
        $scale3d_hover 				= 'scale3d(' . $scalex_hover . ', ' . $scaley_hover . ', ' . $scalez_hover . ')';
        $rotatex_hover 				= isset( $rotate_hover_x["size"] ) 						? 'rotateX(' . $rotate_hover_x["size"] . $rotate_hover_x["unit"] . ')' : '';
        $rotatey_hover 				= isset( $rotate_hover_y["size"] ) 						? 'rotateY(' . $rotate_hover_y["size"] . $rotate_hover_y["unit"] . ')' : '';
        $rotatez_hover 				= isset( $rotate_hover_z["size"] ) 						? 'rotateZ(' . $rotate_hover_z["size"] . $rotate_hover_z["unit"] . ')' : '';
        $skewx_hover 				= isset( $skew_hover_x["size"] ) 						? $skew_hover_x["size"] . $skew_hover_x["unit"] : '';
        $skewy_hover 				= isset( $skew_hover_y["size"] ) 						? $skew_hover_y["size"] . $skew_hover_y["unit"] : '';
        $skew_hover 				= 'skew(' . $skewx_hover . ', ' . $skewy_hover . ')';
        $perspective_hover 			= isset( $perspective_hover["size"] ) 					? 'perspective:' . $perspective_hover["size"] . $perspective_hover["unit"] . '; -webkit-perspective:' . $perspective_hover["size"] . $perspective_hover["unit"] . ';' : '';
        $perspective_child_hover	= isset( $perspective_child_hover["size"] ) 			? 'perspective(' . $perspective_child_hover["size"] . $perspective_child_hover["unit"] . ')' : '';
        // Create a Custom CSS for Normal and Hover Styles
        $normal_transform_style 	= ($normal_transform == 'normal_transform')				? "#$data_id { -webkit-transition: $animate; -o-transition: $animate; transition: $animate; $perspective transform: $perspective_child $skew $rotatex $rotatey $rotatez $scale3d $translate3d; -webkit-transform: $perspective_child $skew $rotatex $rotatey $rotatez $scale3d $translate3d; $scale3dx }" : '';
        $hover_transform_style 		= ($hover_transform == 'hover_transform')				? "#$data_id:hover { $perspective_hover transform: $perspective_child_hover $skew_hover $rotatex_hover $rotatey_hover $rotatez_hover $scale3d_hover $translate3d_hover; -webkit-transform: $perspective_child_hover $skew_hover $rotatex_hover $rotatey_hover $rotatez_hover $scale3d_hover $translate3d_hover; $scale3dx_hover }" : '';
        echo "<style>" . esc_html( $normal_transform_style ) . " " . esc_html( $hover_transform_style ) . "</style>";

        if ( ! in_array( $alignment, [ 'left', 'center', 'right' ], true ) ) {
            $alignment = 'center';
        }

        echo '<div class="bw-image" style="text-align: ' . esc_attr( $alignment ) . ';">';

        $hover_animation = isset( $settings['hover_animation'] ) ? (string) $settings['hover_animation'] : '';
        echo '<div class="bw-img-' . esc_attr( $type ) . ' ' . esc_attr( $hover_animation ) . ' bw-cursor-' . esc_attr( $cursor ) .'" id="'. esc_attr( $data_id ) .'">';

        if ( $has_caption ) {
            echo '<figure class="bw-image-figure">';
        }

        if ( $has_image_link ) {
            echo '<a ' . $this->get_render_attribute_string( 'image_link' ) . '>';
        }

        // Second arg is the Image Size group control name (reads thumbnail_size), not the size value.
        $image_html = Group_Control_Image_Size::get_attachment_image_html(
            $settings,
            'thumbnail',
            'image'
        );

        // Apply classes on the <img> itself (bw-parallax must be on IMG for simpleParallax).
        $img_classes = trim( ( $parallax === 'bw-parallax' ? 'bw-parallax ' : '' ) . 'bw-img-tag bw-cursor-' . $cursor );
        if ( $image_html ) {
            $class_attr = esc_attr( $img_classes );
            if ( preg_match( '/<img\b[^>]*\bclass="/i', $image_html ) ) {
                $image_html = preg_replace_callback(
                    '/(<img\b[^>]*\bclass=")/i',
                    static function ( $matches ) use ( $class_attr ) {
                        return $matches[1] . $class_attr . ' ';
                    },
                    $image_html,
                    1
                );
            } else {
                $image_html = preg_replace_callback(
                    '/<img\b/i',
                    static function () use ( $class_attr ) {
                        return '<img class="' . $class_attr . '"';
                    },
                    $image_html,
                    1
                );
            }
            // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor image HTML + escaped class names.
            echo $image_html;
        }

        if ( $has_image_link ) {
            echo '</a>';
        }

        if ( $has_caption ) {
            echo '<figcaption class="bw-image-caption">' . wp_kses_post( $caption_text ) . '</figcaption>';
            echo '</figure>';
        }

        echo '</div>';

        echo '</div>';

        // Init parallax on load in case element_ready timing misses
        if ( $parallax === 'bw-parallax' ) {
            echo '<script>
			(function (run) {
			if (document.readyState === \'loading\') { document.addEventListener(\'DOMContentLoaded\', run); } else { run(); }
			})(function bwRun() {
				if (typeof window.bwInitImageParallax !== "function" && typeof simpleParallax === "undefined") { if (!bwRun.bwRetried) { bwRun.bwRetried = true; window.addEventListener("load", bwRun); } return; }
				if (typeof window.bwInitImageParallax === "function") {
					window.bwInitImageParallax(document);
					return;
				}
				var nodes = document.querySelectorAll("img.bw-parallax");
				for (var i = 0; i < nodes.length; i++) {
					if (nodes[i] && !nodes[i].closest(".simpleParallax")) {
						new simpleParallax(nodes[i]);
					}
				}
			});
			</script>';
        }

        // ScrollTrigger only when at least one Movement Timeline is enabled
        if ( $gsap_ready && ( $image_movement === 'on' || $image_movement2 === 'on' ) ) {
            $trigger_hook = ! empty( $settings['trigger_hook'] ) ?  $settings['trigger_hook']  : '';
            $trigger_hook2 = ! empty( $settings['trigger_hook2'] ) ?  $settings['trigger_hook2']  : '';
            $trigger_hook3 = ! empty( $settings['trigger_hook3'] ) ? $settings['trigger_hook3']  : '';
            $trigger_hook4 = ! empty( $settings['trigger_hook4'] ) ?  $settings['trigger_hook4']  : '';

            if ($image_movement2 == 'on') {
                $duration2	= ! empty( $settings['duration2'] ) ? esc_js( $settings['duration2'] ) : '';
                $horizontal_movement2 = ! empty($settings['horizontal_movement2']) ? 'x: "' . esc_js( $settings['horizontal_movement2'] ) . '",' : '';
                $vertical_movement2	= ! empty($settings['vertical_movement2']) ? 'y: "' . esc_js( $settings['vertical_movement2'] ) . '",' : '';
                $opacity2 = ! empty( $settings['opacity2'] ) ? 'opacity: "' . esc_js( $settings['opacity2'] ) . '",' : '';
                $rotation2	= ! empty( $settings['rotation2'] ) ? 'rotation: "' . esc_js( $settings['rotation2'] ) . '",' : '';
                $tlfrom = 'tl.from("#' . esc_js( $data_id ) . '", {' .
                    $opacity2  .
                    $rotation2  .
                    $horizontal_movement2  .
                    $vertical_movement2  .
                    'duration: ' . floatval( $duration2 ) .
                    '});';
            } else {
                $tlfrom = '';
            }
            if ($image_movement == 'on') {
                $duration = ! empty( $settings['duration']) ? esc_js( $settings['duration'] ) : '';
                $horizontal_movement = ! empty( $settings['horizontal_movement'] ) ? 'x: "' . esc_js( $settings['horizontal_movement'] ) . '",' : '';
                $vertical_movement = ! empty($settings['vertical_movement']) ? 'y: "' . esc_js( $settings['vertical_movement'] ) . '",' : '';
                $opacity = ! empty( $settings['opacity'] ) ? 'opacity: "' . esc_js( $settings['opacity'] ) . '",' : '';
                $rotation = !empty($settings['rotation']) ? 'rotation: "' . esc_js( $settings['rotation'] ) . '",' : '';
                $tlto = 'tl.to("#' . esc_js( $data_id ) . '", {' .
                    $opacity .
                    $rotation .
                    $horizontal_movement  .
                    $vertical_movement  .
                    'duration: ' . floatval( $duration ) .
                    '});';
            } else {
                $tlto = '';
            }

            // phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
            echo '<script>
                  	(function (run) {
                  	if (document.readyState === \'loading\') { document.addEventListener(\'DOMContentLoaded\', run); } else { run(); }
                  	})(function bwRun() {
                        if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined") { if (!bwRun.bwRetried) { bwRun.bwRetried = true; window.addEventListener("load", bwRun); } return; }
                        var triggerEl = document.getElementById("' . esc_js( $data_id ) . '");
                        if (!triggerEl) { return; }
                  		gsap.registerPlugin(ScrollTrigger);
                  		ScrollTrigger.config({ limitCallbacks: true });
                  
                  		const tl = gsap.timeline({
                  			scrollTrigger: {
                  				trigger: triggerEl,
                  				start: "' . esc_js( $trigger_hook2 ) . ' ' . esc_js( $trigger_hook4 )  . '", 
                  				end: "' .  esc_js( $trigger_hook ) . ' ' . esc_js( $trigger_hook3 )  . '",
                  				scrub: true
                  			}
                  		});
                  
                  		' .  $tlfrom  . '
                  		' .  $tlto  . '
                  	});
                  </script>';
            // phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
        }
    }

}

class_alias('Modernaweb\BlackWidgets\Widgets\ImagePro', 'Black_Widgets\BLACK_WIDGETS_Image_Pro');