<?php
/**
 * SICCO Theme Functions
 */

// ===== تحميل ملفات CSS و JavaScript =====
function sicco_enqueue_scripts() {

    // Google Fonts (Cairo + Inter) - Premium Typography
    wp_enqueue_style('google-fonts',
        'https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;600;700;800;900&family=Inter:wght@200;300;400;500;600;700;800&display=swap',
        array(), null);

    // Font Awesome
    wp_enqueue_style('font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css',
        array(), '6.4.0');

    // AOS Animation Library
    wp_enqueue_style('aos',
        'https://unpkg.com/aos@2.3.1/dist/aos.css',
        array(), '2.3.1');

    // Main Theme CSS
    wp_enqueue_style('sicco-main',
        get_template_directory_uri() . '/assets/css/style.css',
        array(), '1.0');

    // Theme Stylesheet
    wp_enqueue_style('sicco-style',
        get_stylesheet_uri(),
        array(), '1.0');

    // AOS JavaScript
    wp_enqueue_script('aos-js',
        'https://unpkg.com/aos@2.3.1/dist/aos.js',
        array(), '2.3.1', true);

    // Main JavaScript (depends on AOS)
    wp_enqueue_script('sicco-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array('aos-js'), '1.0', true);
}
add_action('wp_enqueue_scripts', 'sicco_enqueue_scripts');

// ===== دعم ميزات القالب =====
function sicco_theme_setup() {
    // دعم العنوان
    add_theme_support('title-tag');

    // دعم الصور المميزة
    add_theme_support('post-thumbnails');

    // دعم الشعار المخصص
    add_theme_support('custom-logo');

    // تسجيل القوائم
    register_nav_menus(array(
        'primary' => 'القائمة الرئيسية',
        'footer'  => 'قائمة الفوتر'
    ));
}
add_action('after_setup_theme', 'sicco_theme_setup');

?>
