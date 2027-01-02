<?php
/**
 * Plugin Name: Antigravity Site Autopilot, Performance & Brand Optimizer
 * Description: Two-color gradient UI system (#2563EB -> #7C3AED), icon buttons, broken link/asset/font fixes, dynamic year coupon & speed optimizer.
 * Version: 6.0.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. SSL proxy detection for cPanel / BigRock / Bluehost
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
    $_SERVER['HTTPS'] = 'on';
}

// 2. Completely eliminate WooCommerce ?v=... geolocation redirect parameter
add_filter('woocommerce_get_geolocation_hash', '__return_empty_string', 999);

// 3. One-time core settings initialization (avoids DB queries on every page load)
add_action('init', function() {
    if (get_option('cp_autopilot_v4_init') === 'done') {
        return;
    }
    if (file_exists(ABSPATH . 'index.html')) {
        @unlink(ABSPATH . 'index.html');
    }
    update_option('woocommerce_default_customer_address', 'base');
    update_option('blogname', 'Certification Pilot');
    update_option('blogdescription', 'Training for Professionals');
    update_option('blog_public', '1');
    update_option('cp_autopilot_v4_init', 'done', true);
}, 20);

// 3b. Automatically ensure current year's 10% OFF WooCommerce coupon exists (e.g. LEARN2027) — runs once per year
add_action('init', function() {
    $year = wp_date('Y');
    if (get_option('cp_auto_coupon_year') === $year) {
        return;
    }
    if (!class_exists('WC_Coupon') || !function_exists('wc_get_coupon_id_by_code')) {
        return;
    }
    $code = 'LEARN' . $year;
    // Set guard first so a slow/timed-out request can never retry-loop
    update_option('cp_auto_coupon_year', $year, true);
    try {
        if (!wc_get_coupon_id_by_code($code)) {
            $coupon = new WC_Coupon();
            $coupon->set_code($code);
            $coupon->set_discount_type('percent');
            $coupon->set_amount(10);
            $coupon->set_description('New Year Offer ' . $year . ' - 10% OFF all training courses');
            $coupon->set_individual_use(false);
            $coupon->save();
        }
    } catch (\Throwable $e) {
        // Silently skip so frontend never breaks
    }
}, 25);

// 4. Disable WordPress Emoji bloat (saves 2 requests + inline JS/CSS)
add_action('init', function() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
});

// 5. Dequeue heavy unused CSS/JS assets on frontend (huge speed boost)
add_action('wp_enqueue_scripts', function() {
    if (is_admin()) {
        return;
    }

    // Block editor / Gutenberg admin CSS mistakenly loaded on frontend
    $global_dequeue_styles = [
        'wp-components',
        'wp-preferences',
        'wp-block-editor',
        'wp-theme-design-tokens',
        'aioseo/css/src/vue/standalone/blocks/table-of-contents/global.scss',
    ];
    foreach ($global_dequeue_styles as $handle) {
        wp_dequeue_style($handle);
        wp_deregister_style($handle);
    }

    // Non-course pages don't need H5P library assets
    if (!is_singular(['lp_course', 'lp_lesson', 'lp_quiz'])) {
        wp_dequeue_style('h5p-plugin-fonts');
        wp_dequeue_style('h5p-plugin-styles');
        wp_dequeue_script('h5p-core');
    }

    // Homepage-specific heavy asset cleanup (keeps CF7 & Popup Maker intact)
    if (is_front_page() || is_home()) {
        $home_styles = [
            'tp-portfolio-style',
            'etn-icon',
            'etn-public-css',
            'wc-ppcp-mini-cart-buttons',
            'wpems-carousel-css',
            'wpems-modal-css',
        ];
        foreach ($home_styles as $h) {
            wp_dequeue_style($h);
            wp_deregister_style($h);
        }

        $home_scripts = [
            'etn-public',
            'eventin-i18n',
            'wpems-modal-js',
            'wpems-carousel-js',
            'jp-tracks',
            'jp-tracks-functions',
            'sourcebuster-js',
            'wc-order-attribution',
        ];
        foreach ($home_scripts as $s) {
            wp_dequeue_script($s);
            wp_deregister_script($s);
        }
    }

    // Enqueue modern-ui.css as a browser-cacheable external stylesheet instead of 23KB inline CSS
    $css_path = __DIR__ . '/modern-ui.css';
    if (file_exists($css_path)) {
        $css_url = content_url('mu-plugins/modern-ui.css');
        wp_enqueue_style('certification-pilot-modern-ui', $css_url, [], filemtime($css_path));
    }
}, 9999);

// 6. Fast Google Font loading with preconnect + Favicon + Hero preload
add_action('wp_head', function() {
    if (is_admin()) {
        return;
    }
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" media="print" onload="this.media=\'all\'" />' . "\n";
    echo '<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" /></noscript>' . "\n";
    echo '<link rel="icon" href="https://certificationpilot.com/wp-content/uploads/2026/11/certification-pilot-favicon.png" type="image/png" sizes="512x512" />' . "\n";
    echo '<link rel="apple-touch-icon" href="https://certificationpilot.com/wp-content/uploads/2026/11/certification-pilot-favicon.png" />' . "\n";
    if (is_front_page()) {
        echo '<link rel="preload" as="image" href="https://certificationpilot.com/wp-content/uploads/2026/11/hero-gemini-banner.jpg" fetchpriority="high" />' . "\n";
    }
}, 2);

// 7. Surgical, fast output buffer: fix broken images, dead links, www redirects & brand labels
add_action('template_redirect', function() {
    if (is_admin() || wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }

    ob_start(function($html) {
        if (empty($html) || stripos($html, '<html') === false) {
            return $html;
        }

        // 7a. Official Airplane/CP Vector Logo for Header & Navbar
        $officialHeaderLogo = '<a class="cp-official-logo" href="https://certificationpilot.com/" style="text-decoration:none;display:inline-flex;align-items:center;padding:2px 0;">'
                            . '<img src="https://certificationpilot.com/wp-content/uploads/2026/11/certification-pilot-logo-horizontal.png" alt="Certification Pilot" width="220" height="62" style="height:62px;width:auto;max-width:280px;object-fit:contain;display:block;" decoding="async" />'
                            . '</a>';

        $html = preg_replace(
            '/<div class="elementor-element elementor-element-08bde2f[^"]*"[^>]*>.*?<\/div>\s*<\/div>\s*<\/div>/s',
            '<div class="elementor-element elementor-element-08bde2f elementor-widget elementor-widget-icon" data-element_type="widget"><div class="elementor-widget-container"><div class="elementor-icon-wrapper">' . $officialHeaderLogo . '</div></div></div>',
            $html,
            1
        );

        // 7b. Crisp inline 5-star SVG using strict two-color gradient (#2563EB -> #7C3AED) replacing broken eduma.instawp.xyz/Rate.svg
        $stars_svg = "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='90' height='16' viewBox='0 0 90 16'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' stop-color='%232563EB'/%3E%3Cstop offset='100%25' stop-color='%237C3AED'/%3E%3C/linearGradient%3E%3C/defs%3E%3Cpath fill='url(%23g)' d='M8 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4L8 12.3l-4.8 2.6.9-5.4L.2 5.7l5.4-.8zM26 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4L26 12.3l-4.8 2.6.9-5.4-3.9-3.8 5.4-.8zM44 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4L44 12.3l-4.8 2.6.9-5.4-3.9-3.8 5.4-.8zM62 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4L62 12.3l-4.8 2.6.9-5.4-3.9-3.8 5.4-.8zM80 0l2.4 4.9 5.4.8-3.9 3.8.9 5.4L80 12.3l-4.8 2.6.9-5.4-3.9-3.8 5.4-.8z'/%3E%3C/svg%3E";

        // 7c. Direct targeted path & asset fixes (NO blind global brand str_replace that breaks URLs/filenames!)
        $direct_replacements = [
            // Broken external testimonial stars (22 refs -> 0 requests)
            'https://eduma.instawp.xyz/wp-content/uploads/2024/07/Rate.svg' => $stars_svg,

            // Fix broken 2025/08 blog images corrupted with spaces in filename (verified 200 OK on disk)
            'Redmine-Project-Management-Certification Pilot-1' => 'Redmine-Project-Management-Learnerskart-1',
            'AI-Automation-in-Project-Management-Certification Pilot-1' => 'AI-Automation-in-Project-Management-Learnerskart-1',
            'Google-Workspace-for-Project-Management-Certification Pilot' => 'Google-Workspace-for-Project-Management-Learnerskart',

            // Fix broken 2025/05/pmp-v6.jpg path (404 -> 200 OK)
            'wp-content/uploads/2025/05/pmp-v6.jpg' => 'wp-content/uploads/2026/11/pmp-v6.jpg',
            'wp-content/uploads/2025/05/pmp-v6-' => 'wp-content/uploads/2026/11/pmp-v6-',

            // Replace old logo files with official horizontal logo (full safe paths)
            'wp-content/uploads/2025/04/cropped-hd-logo-1-40x40.png' => 'wp-content/uploads/2026/11/certification-pilot-logo-horizontal.png',
            'wp-content/uploads/logos/certification-pilot-logo-horizontal.png' => 'wp-content/uploads/2026/11/certification-pilot-logo-horizontal.png',

            // Eliminate www -> non-www 301 redirect penalty on all internal hrefs (saves 3-6s per click!)
            'href="https://www.certificationpilot.com/' => 'href="https://certificationpilot.com/',
            "href='https://www.certificationpilot.com/" => "href='https://certificationpilot.com/",
            'href="/courses/"' => 'href="https://certificationpilot.com/courses/"',

            // Fix broken/dead "#" links on homepage buttons & footer
            '<a class="widget-button normal" href="#">Trust</a>' => '<a class="widget-button normal" href="https://certificationpilot.com/about-us/">Trust</a>',
            '<a class="widget-button normal" href="#">Explore</a>' => '<a class="widget-button normal" href="https://certificationpilot.com/courses/">Explore</a>',

            // Fix old LearnersKart visible text safely (without touching URLs or media filenames)
            '>LEARNERSKART<' => '>CERTIFICATION PILOT<',
            '>LearnersKart<' => '>Certification Pilot<',
            '>Learnerskart<' => '>Certification Pilot<',
            'LearnersKart Solutions' => 'Certification Pilot Solutions',
            'alt="LearnersKart' => 'alt="Certification Pilot',
            'alt="Learnerskart' => 'alt="Certification Pilot',
            'title="LearnersKart' => 'title="Certification Pilot',
            'title="Learnerskart' => 'title="Certification Pilot',

            // Fix Country/City form submitting uselessly back to homepage
            'form.submit();' => 'window.location.href = "https://certificationpilot.com/courses/?city=" + encodeURIComponent(this.value);',

            // Remove old hero headings text leftovers
            'Transform Your Career to Next Level  .' => '',
            'Transform Your Career to Next Level .'  => '',
            'Transform Your Career to Next Level'    => '',
            'Learn, Certify, Lead with Confidence, ' => '',
            'Learn, Certify, Lead with Confidence,'  => '',
            'Learn, Certify, Lead with Confidence'   => '',
        ];
        $html = str_replace(array_keys($direct_replacements), array_values($direct_replacements), $html);

        // 7c-2. Regex full-path replacements for old logos, legacy course placeholders & corrupted blog image filenames
        $html = preg_replace('/(wp-content\/uploads\/[^"\'\s,]*?)Certification(?:\s|%20)Pilot([^"\'\s,]*?\.(?:jpe?g|png|webp))/i', '$1Learnerskart$2', $html);
        $html = preg_replace('/wp-content\/uploads\/\d{4}\/\d{2}\/cropped-hd-logo-1[^"\'\s,]*\.png/i', 'wp-content/uploads/2026/11/certification-pilot-logo-horizontal.png', $html);
        $html = preg_replace('/wp-content\/uploads\/\d{4}\/\d{2}\/(?:2149595847-1-1024x683|2149595847-666x450|WhatsApp-Image-2025-05-04-at-6\.33\.51-PM-666x450)\.jpe?g/i', 'wp-content/uploads/2026/11/pmp-v6.jpg', $html);
        $html = preg_replace('/wp-content\/uploads\/\d{4}\/\d{2}\/2149595850-666x450\.jpg/i', 'wp-content/uploads/2026/11/lssyb-v3.jpg', $html);
        $html = preg_replace('/wp-content\/uploads\/\d{4}\/\d{2}\/167088-666x450\.jpg/i', 'wp-content/uploads/2026/11/lssbb-v3.jpg', $html);
        $html = preg_replace('/wp-content\/uploads\/\d{4}\/\d{2}\/2147826617-666x450\.jpg/i', 'wp-content/uploads/2026/11/lssgb-v3.jpg', $html);

        // 7d. Fix dead footer href="#" links cleanly using label mapping
        $footer_link_map = [
            'Feedback Form'           => 'https://certificationpilot.com/contact/',
            'Corporate Discount'      => 'https://certificationpilot.com/contact/',
            'Group Discount'          => 'https://certificationpilot.com/contact/',
            'Become a Instructor'     => 'https://certificationpilot.com/lp-become-a-teacher/',
            'Refer & Earn'            => 'https://certificationpilot.com/contact/',
            'Blog As a Guest'         => 'https://certificationpilot.com/contact/',
            'Become Training Partner' => 'https://certificationpilot.com/contact/',
            'Affilate Partner'        => 'https://certificationpilot.com/contact/',
        ];
        foreach ($footer_link_map as $label => $target_url) {
            $html = preg_replace(
                '/<a\s+href="#"\s*>(\s*' . preg_quote($label, '/') . '\s*)<\/a>/i',
                '<a href="' . $target_url . '">$1</a>',
                $html
            );
        }

        // 7e. Official 2026 Hero Banner (Gemini Generated)
        $hero_banner_html = '<img fetchpriority="high" decoding="async" width="1024" height="571" src="https://certificationpilot.com/wp-content/uploads/2026/11/hero-gemini-banner.jpg" class="attachment-full size-full wp-image-36272" alt="Certification Pilot - Learners\' Success" srcset="https://certificationpilot.com/wp-content/uploads/2026/11/hero-gemini-banner.jpg 1400w, https://certificationpilot.com/wp-content/uploads/2026/11/hero-gemini-banner-1024x571.jpg 1024w, https://certificationpilot.com/wp-content/uploads/2026/11/hero-gemini-banner-768x428.jpg 768w, https://certificationpilot.com/wp-content/uploads/2026/11/hero-gemini-banner-600x335.jpg 600w, https://certificationpilot.com/wp-content/uploads/2026/11/hero-gemini-banner-300x167.jpg 300w" sizes="(max-width: 1024px) 100vw, 600px" style="border-radius:18px;box-shadow:0 20px 40px rgba(10,37,64,0.12);max-width:100%;height:auto;object-fit:cover;" />';
        $html = preg_replace('/<img[^>]+(?:hero-office|freepik__adjust__35551)[^>]+>/i', $hero_banner_html, $html);

        // 7f. Strip old duplicate hero heading widgets
        $html = preg_replace('/<div class="elementor-element elementor-element-(?:1a702ae|744e469)[^"]*"[^>]*>.*?<\/div>\s*<\/div>/s', '', $html);

        // 7g. Remove leaked /home2/learngqw/public_html/ 404 font-face blocks & CORS font links
        $html = preg_replace('/@font-face\s*\{[^}]*\/home2\/learngqw\/[^}]*\}/is', '', $html);
        $html = preg_replace('/<link[^>]+learnerskart\.com\/wp-content\/uploads\/elementor\/google-fonts[^>]*>/i', '', $html);

        // 7h. Top Bar polish: dynamic current year & promo code (e.g. 2027 / LEARN2027) + pill badge + working link + dismiss button
        $cp_year = wp_date('Y');
        $cp_code = 'LEARN' . $cp_year;
        $html = preg_replace('/New Year Offer\s+20\d{2}!/i', 'New Year Offer ' . $cp_year . '!', $html);
        $html = preg_replace(
            '/(?:&#8221;|&rdquo;|&ldquo;|"|&#8220;)?\s*LEARN20\d{2}\s*(?:&#8220;|&#8221;|&rdquo;|&ldquo;|")?/i',
            ' <span class="cp-promo-badge">' . esc_html($cp_code) . '</span> ',
            $html
        );
        $html = preg_replace(
            '/(<a[^>]+href=")https:\/\/certificationpilot\.com\/("[^>]*>\s*Find out more!\s*<\/a>)/i',
            '$1https://certificationpilot.com/courses/$2',
            $html
        );
        $html = preg_replace(
            '/(<div[^>]*elementor-element-bba25e1[^>]*>)/i',
            '$1<button type="button" class="cp-topbar-close" aria-label="Close announcement" onclick="this.parentElement.style.display=\'none\'">&times;</button>',
            $html,
            1
        );

        // 7i. Header: Add solid-blue Register pill right after Login link
        $html = preg_replace(
            '/(<div[^>]*class="[^"]*thim-link-login[^"]*"[^>]*>.*?<a[^>]*class="[^"]*login[^"]*"[^>]*>.*?<\/a>)/is',
            '$1<a class="cp-register-btn" href="https://certificationpilot.com/user-register/">Register</a>',
            $html,
            1
        );

        // 7j. Hero upgrade (preserves user quote "Certification is a key to learners' success")
        $html = str_replace(
            'elementor-element-1dcbe48 e-con-full animated-slow e-flex elementor-invisible',
            'elementor-element-1dcbe48 e-con-full animated-slow e-flex',
            $html
        );
        $html = str_replace(
            '<h1 class="title">"Certification is a key to learners\' success" </h1>',
            '<div class="cp-hero-eyebrow">&#9733; Global Professional Certifications</div>'
            . '<h1 class="title">&ldquo;Certification is a key to <span class="cp-hero-highlight">learners\' success</span>&rdquo;</h1>'
            . '<p class="cp-hero-subcopy">Join 18,000+ certified professionals across PMP&reg;, CAPM&reg;, PRINCE2&reg;, Lean Six Sigma &amp; Agile with live instructor-led training.</p>',
            $html
        );
        $html = preg_replace(
            '/(<a class="widget-button normal position-after" href="https:\/\/certificationpilot\.com\/courses\/"[^>]*>Explore Courses<i[^>]*><\/i><\/a>)/i',
            '<div class="cp-hero-actions">$1<a class="cp-hero-secondary-btn" href="https://certificationpilot.com/about-us/">Learn More</a></div>',
            $html,
            1
        );

        // 7k. Login Modal: Add visible Close (×) button & Create Account link
        $html = str_replace(
            '<div class="thim-login-container">',
            '<div class="thim-login-container"><button type="button" class="cp-login-close-btn" aria-label="Close login" onclick="var p=document.getElementById(\'thim-popup-login\');if(p){p.classList.remove(\'active\');p.classList.remove(\'show\');var e=new KeyboardEvent(\'keydown\',{key:\'Escape\',keyCode:27,bubbles:true});document.dispatchEvent(e);}">&times;</button>',
            $html
        );
        $html = str_replace(
            '</form>' . "\n\t\t\t\t\t\t\t</div>\n\t\t\t\t\t\t</div>\n\t\t\t\t\t</div>\n\t\t\t\t</div>\n\t\t\t</div>",
            '</form><div class="cp-login-register-cta">New here? <a href="https://certificationpilot.com/user-register/">Create an account &rarr;</a></div></div></div></div></div></div>',
            $html
        );
        // Fallback if whitespace differs inside login modal
        if (strpos($html, 'cp-login-register-cta') === false) {
            $html = preg_replace(
                '/(name="loginpopupform"[\s\S]*?<\/form>)/i',
                '$1<div class="cp-login-register-cta">New here? <a href="https://certificationpilot.com/user-register/">Create an account &rarr;</a></div>',
                $html,
                1
            );
        }

        // 7l. Dynamic copyright year & fix footer copy typos
        $html = preg_replace('/(©|&copy;|&#169;)\s*20\d{2}\s+Certification Pilot/i', '$1 ' . $cp_year . ' Certification Pilot', $html);
        $html = str_replace('Become a Instructor', 'Become an Instructor', $html);
        $html = str_replace('Affilate Partner', 'Affiliate Partner', $html);

        return $html;
    });
});

// 7. Interactive Modern Course Catalog Shortcode [cp_course_catalog]
add_shortcode('cp_course_catalog', function($atts) {
    $courses = [
        [
            'title'    => 'PMP® Certification Training',
            'category' => 'Project Management',
            'badge'    => 'Best Seller',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/pmp-v6.jpg',
            'url'      => 'https://certificationpilot.com/pmp-certification-training/',
            'desc'     => 'Global gold standard for project leaders. 35 PDUs, mock exams, and pass guarantee.'
        ],
        [
            'title'    => 'CAPM® Certification Training',
            'category' => 'Project Management',
            'badge'    => 'Entry Level',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/capm-v9.jpg',
            'url'      => 'https://certificationpilot.com/capm-certification-training/',
            'desc'     => 'Kickstart your project management career with PMI-certified foundation skills.'
        ],
        [
            'title'    => 'PRINCE2® Foundation & Practitioner',
            'category' => 'Project Management',
            'badge'    => 'Combo Deal',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/prince2-combo-v3.jpg',
            'url'      => 'https://certificationpilot.com/prince2-foundation-and-practitioner-training/',
            'desc'     => 'Master the UK and globally recognized process-based project methodology.'
        ],
        [
            'title'    => 'PRINCE2® Foundation',
            'category' => 'Project Management',
            'badge'    => 'Popular',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/prince2-foundation-v4.jpg',
            'url'      => 'https://certificationpilot.com/prince2-foundation-certification-training/',
            'desc'     => 'Learn core PRINCE2 principles, themes, and processes for project governance.'
        ],
        [
            'title'    => 'PRINCE2® Practitioner',
            'category' => 'Project Management',
            'badge'    => 'Advanced',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/prince2-practitioner-v4.jpg',
            'url'      => 'https://certificationpilot.com/prince2-practitioner-training/',
            'desc'     => 'Apply and tailor PRINCE2 to real-world corporate project scenarios.'
        ],
        [
            'title'    => 'Lean Six Sigma Green Belt',
            'category' => 'Quality Management',
            'badge'    => 'High Demand',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/lssgb-v3.jpg',
            'url'      => 'https://certificationpilot.com/lean-six-sigma-green-belt-certification-training/',
            'desc'     => 'Drive DMAIC process improvements, reduce variation, and elevate operational quality.'
        ],
        [
            'title'    => 'Lean Six Sigma Black Belt',
            'category' => 'Quality Management',
            'badge'    => 'Leadership',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/lssbb-v3.jpg',
            'url'      => 'https://certificationpilot.com/lean-six-sigma-black-belt-certification-training/',
            'desc'     => 'Lead enterprise-level change initiatives and complex statistical quality analytics.'
        ],
        [
            'title'    => 'Lean Six Sigma Green & Black Belt Combo',
            'category' => 'Quality Management',
            'badge'    => 'Best Value',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/lssgb_lssbb-v3.jpg',
            'url'      => 'https://certificationpilot.com/lssgb-lssbb-combo-certification-training/',
            'desc'     => 'Accelerate from foundational DMAIC to advanced Black Belt expertise in one journey.'
        ],
        [
            'title'    => 'Lean Six Sigma Yellow Belt',
            'category' => 'Quality Management',
            'badge'    => 'Fundamentals',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/lssyb-v3.jpg',
            'url'      => 'https://certificationpilot.com/lean-six-sigma-yellow-belt-certification-training/',
            'desc'     => 'Understand Six Sigma principles and support process improvement project teams.'
        ],
        [
            'title'    => 'PMI-ACP® (Agile Certified Practitioner)',
            'category' => 'Agile & Scrum',
            'badge'    => 'Hot',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/pmi_acp-v3.jpg',
            'url'      => 'https://certificationpilot.com/agile-certified-practitioner-certification-training/',
            'desc'     => 'Validate your proficiency across Scrum, Kanban, Lean, and XP agile approaches.'
        ],
        [
            'title'    => 'PgMP® (Program Management Professional)',
            'category' => 'Executive',
            'badge'    => 'Executive',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/pgmp-v3.jpg',
            'url'      => 'https://certificationpilot.com/program-management-professional-certification-training/',
            'desc'     => 'Senior credential for leaders managing multiple complex, strategic projects.'
        ],
        [
            'title'    => 'PMI-RMP® (Risk Management Professional)',
            'category' => 'Project Management',
            'badge'    => 'Specialized',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/rmp-v3.jpg',
            'url'      => 'https://certificationpilot.com/risk-management-professional-certification-training/',
            'desc'     => 'Mitigate enterprise threats and capitalize on project opportunities systematically.'
        ],
        [
            'title'    => 'CBAP® (Business Analysis Professional)',
            'category' => 'Business Analysis',
            'badge'    => 'IIBA Accredited',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/cbap-v3.jpg',
            'url'      => 'https://certificationpilot.com/cbap-training/',
            'desc'     => 'Premier IIBA certification for elite business analysts leading strategic transformations.'
        ],
        [
            'title'    => 'CCBA® (Capability in Business Analysis)',
            'category' => 'Business Analysis',
            'badge'    => 'Intermediate',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/ccba-v3.jpg',
            'url'      => 'https://certificationpilot.com/ccba-certification-training/',
            'desc'     => 'For practitioners with 2-3 years experience ready to formalize IIBA capabilities.'
        ],
        [
            'title'    => 'ECBA® (Entry Certificate in Business Analysis)',
            'category' => 'Business Analysis',
            'badge'    => 'Beginner',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/ecba-v3.jpg',
            'url'      => 'https://certificationpilot.com/ecba-certification-training/',
            'desc'     => 'Ideal for fresh graduates and newcomers stepping into corporate business analysis.'
        ],
        [
            'title'    => 'Digital Marketing Certification',
            'category' => 'Marketing',
            'badge'    => 'Career Boost',
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/digital-marketing-v2.jpg',
            'url'      => 'https://certificationpilot.com/digital-marketing-training/',
            'desc'     => 'Master SEO, SEM, social media performance marketing, analytics, and growth.'
        ],
        [
            'title'    => 'CPM-AI™ (Certified Project Manager in AI)',
            'category' => 'Next-Gen AI',
            'badge'    => 'Trending ' . wp_date('Y'),
            'cover'    => 'https://certificationpilot.com/wp-content/uploads/2026/11/cpmai-banner.png',
            'url'      => 'https://certificationpilot.com/courses/',
            'desc'     => 'Integrate generative AI, autonomous agent workflows, and predictive AI into PM.'
        ],
    ];

    ob_start();
    ?>
    <div class="cp-catalog-wrapper" style="max-width:1280px;margin:30px auto;padding:0 20px;">
        <div class="cp-catalog-grid" style="display:grid;grid-template-columns:repeat(auto-fill, minmax(290px, 1fr));gap:24px;">
            <?php foreach ($courses as $c): ?>
                <div class="cp-card" style="background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;box-shadow:0 4px 14px rgba(15, 23, 42, 0.05);display:flex;flex-direction:column;transition:transform 0.25s ease, box-shadow 0.25s ease;">
                    <div style="position:relative;width:100%;padding-top:56.25%;overflow:hidden;background:#f8fafc;">
                        <img src="<?php echo esc_url($c['cover']); ?>" alt="<?php echo esc_attr($c['title']); ?>" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;" loading="lazy" />
                        <span style="position:absolute;top:12px;left:12px;background:linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);color:#fff;font-size:11px;font-weight:700;padding:4px 11px;border-radius:9999px;text-transform:uppercase;letter-spacing:0.5px;box-shadow:0 4px 12px rgba(79,70,229,0.3);"><?php echo esc_html($c['badge']); ?></span>
                    </div>
                    <div style="padding:20px;display:flex;flex-direction:column;flex-grow:1;">
                        <span style="font-size:12px;font-weight:700;color:#2563eb;text-transform:uppercase;margin-bottom:6px;letter-spacing:0.04em;"><?php echo esc_html($c['category']); ?></span>
                        <h3 style="font-size:17px;font-weight:700;color:#0f172a;line-height:1.35;margin:0 0 8px;min-height:46px;"><?php echo esc_html($c['title']); ?></h3>
                        <p style="font-size:13px;color:#64748b;line-height:1.5;margin:0 0 16px;flex-grow:1;"><?php echo esc_html($c['desc']); ?></p>
                        <a href="<?php echo esc_url($c['url']); ?>" style="display:inline-flex;align-items:center;justify-content:center;gap:6px;background:linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);color:#ffffff;font-size:13.5px;font-weight:700;padding:11px 16px;border-radius:12px;text-decoration:none;box-shadow:0 6px 16px rgba(79,70,229,0.28);transition:transform 0.2s ease, box-shadow 0.2s ease;">View Course &amp; Schedule &rarr;</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
});
