<?php
/**
 * Plugin Name: Certification Pilot — LearnersKart-Structured Fast Frontend
 * Description: Clean, blazing-fast, two-color gradient (#020617 8% -> #1D4ED8 50% -> #22D3EE 92%) templates matching LearnersKart's structure and content across Home, About, Courses, Blogs, Contact, FAQs, Discounts & Policies — branded 100% as Certification Pilot.
 * Version: 1.0.0
 * Author: Antigravity
 */

if (!defined('ABSPATH')) {
    exit;
}

if (file_exists(__DIR__ . '/cp-pages-ext.php')) {
    require_once __DIR__ . '/cp-pages-ext.php';
}

// -----------------------------------------------------------------------------
// 1. AJAX Handlers: Contact Form & Newsletter (real email delivery to info@certificationpilot.com)
// -----------------------------------------------------------------------------
add_action('wp_ajax_cp_contact_submit', 'cp_handle_contact_submit');
add_action('wp_ajax_nopriv_cp_contact_submit', 'cp_handle_contact_submit');
function cp_handle_contact_submit() {
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $course  = sanitize_text_field($_POST['course'] ?? '');
    $format  = sanitize_text_field($_POST['format'] ?? '');
    $for     = sanitize_text_field($_POST['inquiry_for'] ?? 'Myself');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if ($name && $email) {
        $body = "Name: $name\nEmail: $email\nPhone: $phone\nCourse: $course\nFormat: $format\nFor: $for\n\nMessage:\n$message";
        @wp_mail('info@certificationpilot.com', "New Inquiry: $course — $name", $body, ['Reply-To: ' . $email]);
    }
    wp_send_json(['ok' => true, 'message' => 'Thank you, ' . ($name ?: 'learner') . '! Our team will reply within 12 hours.']);
}

add_action('wp_ajax_cp_newsletter_submit', 'cp_handle_newsletter_submit');
add_action('wp_ajax_nopriv_cp_newsletter_submit', 'cp_handle_newsletter_submit');
function cp_handle_newsletter_submit() {
    $email = sanitize_email($_POST['email'] ?? '');
    if ($email) {
        @wp_mail('info@certificationpilot.com', 'Newsletter Subscriber — Certification Pilot', "New subscriber: $email");
    }
    wp_send_json(['ok' => true]);
}

// -----------------------------------------------------------------------------
// 2. Inline SVG Icon Helper (zero external icon font downloads!)
// -----------------------------------------------------------------------------
function cp_svg($name) {
    $icons = [
        'grid'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>',
        'search'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>',
        'cart'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>',
        'user'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'arrow'      => '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'chev-d'     => '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>',
        'chev-l'     => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>',
        'chev-r'     => '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>',
        'menu'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>',
        'check'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'star'       => '<svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>',
        'users'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'book'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>',
        'clock'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'award'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
        'shield'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'trend'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>',
        'target'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
        'layers'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
        'globe'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>',
        'laptop'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="2" y1="20" x2="22" y2="20"/></svg>',
        'building'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M16 6h.01M8 10h.01M16 10h.01M8 14h.01M16 14h.01"/></svg>',
        'headphones' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
        'phone'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
        'mail'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>',
        'pin'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
        'list'       => '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>',
        'sparkle'    => '<svg viewBox="0 0 24 24" width="13" height="13" fill="currentColor"><path d="M12 2l2.1 6.4L20.5 10l-6.4 2.1L12 18.5l-2.1-6.4L3.5 10l6.4-1.6L12 2z"/></svg>',
        'zap'        => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
        'briefcase'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
        'compass'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>',
        'check-sq'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>',
    ];
    return $icons[$name] ?? '';
}

function cp_stars($count = 5) {
    $out = '<span class="cp-stars">';
    for ($i = 0; $i < $count; $i++) $out .= cp_svg('star');
    return $out . '</span>';
}

// -----------------------------------------------------------------------------
// 3. Full Catalog Data (18 Courses — exact LearnersKart catalog, CP URLs & covers)
// -----------------------------------------------------------------------------
function cp_courses_data() {
    $base = home_url('/');
    $cov  = home_url('/wp-content/uploads/course_covers/');
    return [
        ['slug' => 'pmp', 'title' => 'Project Management Professional (PMP®)', 'cat' => 'Project Management', 'rating' => 4.9, 'reviews' => 273, 'students' => 783, 'lessons' => 8, 'hours' => 35, 'price' => 11999, 'mrp' => 14999, 'img' => $cov . 'pmp-v6.jpg', 'url' => $base . 'pmp-certification-training/', 'desc' => 'Comprehensive PMP® exam prep with 35 PDUs, mock exams, and expert mentorship.'],
        ['slug' => 'cpmai', 'title' => 'PMI-CPMAI Certification Training', 'cat' => 'Project Management', 'rating' => 4.9, 'reviews' => 98, 'students' => 450, 'lessons' => 10, 'hours' => 21, 'price' => 19999, 'mrp' => 24999, 'img' => $cov . 'cpmai-banner.png', 'url' => $base . 'courses/', 'desc' => 'Master AI project management and lead generative & predictive AI initiatives with confidence.'],
        ['slug' => 'capm', 'title' => 'Certified Associate in Project Management (CAPM®)', 'cat' => 'Project Management', 'rating' => 4.6, 'reviews' => 45, 'students' => 545, 'lessons' => 8, 'hours' => 23, 'price' => 11999, 'mrp' => 14999, 'img' => $cov . 'capm-v9.jpg', 'url' => $base . 'capm-certification-training/', 'desc' => 'Kickstart your project management career with globally recognized PMI® foundation skills.'],
        ['slug' => 'prince2-f', 'title' => 'PRINCE2® Foundation Certification Training', 'cat' => 'Project Management', 'rating' => 4.8, 'reviews' => 30, 'students' => 530, 'lessons' => 8, 'hours' => 16, 'price' => 13999, 'mrp' => 16999, 'img' => $cov . 'prince2-foundation-v4.jpg', 'url' => $base . 'prince2-foundation-certification-training/', 'desc' => 'Learn core PRINCE2® principles, themes, and processes for structured project governance.'],
        ['slug' => 'prince2-p', 'title' => 'PRINCE2® Practitioner Certification Training', 'cat' => 'Project Management', 'rating' => 4.7, 'reviews' => 24, 'students' => 524, 'lessons' => 8, 'hours' => 16, 'price' => 13999, 'mrp' => 16999, 'img' => $cov . 'prince2-practitioner-v4.jpg', 'url' => $base . 'prince2-practitioner-training/', 'desc' => 'Apply and tailor PRINCE2® methodology to real-world enterprise project environments.'],
        ['slug' => 'prince2-fp', 'title' => 'PRINCE2® Foundation & Practitioner Combo', 'cat' => 'Project Management', 'rating' => 4.9, 'reviews' => 35, 'students' => 535, 'lessons' => 8, 'hours' => 35, 'price' => 13999, 'mrp' => 16999, 'img' => $cov . 'prince2-combo-v3.jpg', 'url' => $base . 'prince2-foundation-and-practitioner-training/', 'desc' => 'Complete dual certification program combining Foundation and Practitioner credentials.'],
        ['slug' => 'pgmp', 'title' => 'Program Management Professional (PgMP®)', 'cat' => 'Project Management', 'rating' => 4.8, 'reviews' => 12, 'students' => 512, 'lessons' => 8, 'hours' => 30, 'price' => 32999, 'mrp' => 35999, 'img' => $cov . 'pgmp-v3.jpg', 'url' => $base . 'program-management-professional-certification-training/', 'desc' => 'Senior credential for leaders managing multiple complex, strategic organizational programs.'],
        ['slug' => 'rmp', 'title' => 'Risk Management Professional (PMI-RMP®)', 'cat' => 'Project Management', 'rating' => 4.7, 'reviews' => 18, 'students' => 518, 'lessons' => 8, 'hours' => 30, 'price' => 22999, 'mrp' => 24999, 'img' => $cov . 'rmp-v3.jpg', 'url' => $base . 'risk-management-professional-certification-training/', 'desc' => 'Identify, assess, and mitigate enterprise threats systematically across complex projects.'],
        ['slug' => 'lss-combo', 'title' => 'Lean Six Sigma Green & Black Belt Combo', 'cat' => 'Quality Management', 'rating' => 4.9, 'reviews' => 58, 'students' => 558, 'lessons' => 8, 'hours' => 60, 'price' => 21999, 'mrp' => 24999, 'img' => $cov . 'lssgb_lssbb-v3.jpg', 'url' => $base . 'lssgb-lssbb-combo-certification-training/', 'desc' => 'Accelerate from DMAIC fundamentals to enterprise Black Belt analytics in one journey.'],
        ['slug' => 'lssyb', 'title' => 'Lean Six Sigma Yellow Belt Certification', 'cat' => 'Quality Management', 'rating' => 4.6, 'reviews' => 92, 'students' => 592, 'lessons' => 8, 'hours' => 16, 'price' => 13999, 'mrp' => 16999, 'img' => $cov . 'lssyb-v3.jpg', 'url' => $base . 'lean-six-sigma-yellow-belt-certification-training/', 'desc' => 'Build solid Six Sigma foundations and contribute effectively to process improvement teams.'],
        ['slug' => 'lssgb', 'title' => 'Lean Six Sigma Green Belt Certification', 'cat' => 'Quality Management', 'rating' => 4.7, 'reviews' => 89, 'students' => 689, 'lessons' => 8, 'hours' => 35, 'price' => 17999, 'mrp' => 19999, 'img' => $cov . 'lssgb-v3.jpg', 'url' => $base . 'lean-six-sigma-green-belt-certification-training/', 'desc' => 'Drive DMAIC process improvements, eliminate waste, and raise operational quality.'],
        ['slug' => 'lssbb', 'title' => 'Lean Six Sigma Black Belt Certification', 'cat' => 'Quality Management', 'rating' => 4.9, 'reviews' => 52, 'students' => 652, 'lessons' => 8, 'hours' => 40, 'price' => 19999, 'mrp' => 22999, 'img' => $cov . 'lssbb-v3.jpg', 'url' => $base . 'lean-six-sigma-black-belt-certification-training/', 'desc' => 'Lead enterprise-wide transformation initiatives with advanced statistical quality tools.'],
        ['slug' => 'ccba', 'title' => 'CCBA® Certification Training (IIBA®)', 'cat' => 'Business Analysis', 'rating' => 4.7, 'reviews' => 19, 'students' => 519, 'lessons' => 8, 'hours' => 21, 'price' => 17999, 'mrp' => 19999, 'img' => $cov . 'ccba-v3.jpg', 'url' => $base . 'ccba-certification-training/', 'desc' => 'For business analysis practitioners with 2–3 years experience formalizing IIBA® skills.'],
        ['slug' => 'ecba', 'title' => 'ECBA® Entry Certificate in Business Analysis', 'cat' => 'Business Analysis', 'rating' => 4.6, 'reviews' => 28, 'students' => 528, 'lessons' => 8, 'hours' => 21, 'price' => 13999, 'mrp' => 16999, 'img' => $cov . 'ecba-v3.jpg', 'url' => $base . 'ecba-certification-training/', 'desc' => 'Ideal entry-level credential for aspiring professionals entering corporate business analysis.'],
        ['slug' => 'cbap', 'title' => 'Certified Business Analysis Professional (CBAP®)', 'cat' => 'Business Analysis', 'rating' => 4.8, 'reviews' => 38, 'students' => 638, 'lessons' => 8, 'hours' => 35, 'price' => 19999, 'mrp' => 22999, 'img' => $cov . 'cbap-v3.jpg', 'url' => $base . 'cbap-training/', 'desc' => 'Premier IIBA® credential for senior business analysts leading strategic transformations.'],
        ['slug' => 'pmi-acp', 'title' => 'PMI-ACP® Agile Certified Practitioner', 'cat' => 'Agile', 'rating' => 4.8, 'reviews' => 65, 'students' => 665, 'lessons' => 8, 'hours' => 21, 'price' => 17999, 'mrp' => 19999, 'img' => $cov . 'pmi_acp-v3.jpg', 'url' => $base . 'agile-certified-practitioner-certification-training/', 'desc' => 'Master Scrum, Kanban, Lean, XP, and adaptive agile delivery across hybrid teams.'],
        ['slug' => 'dm', 'title' => 'Digital Marketing Certification Training', 'cat' => 'Digital Marketing', 'rating' => 4.7, 'reviews' => 120, 'students' => 720, 'lessons' => 8, 'hours' => 35, 'price' => 19999, 'mrp' => 24999, 'img' => $cov . 'digital-marketing-v2.jpg', 'url' => $base . 'digital-marketing-training/', 'desc' => 'Build end-to-end mastery across SEO, SEM, performance marketing, analytics, and growth.'],
        ['slug' => 'pmp-elite', 'title' => 'PMI-PMP® Elite Weekend Bootcamp', 'cat' => 'Project Management', 'rating' => 4.8, 'reviews' => 25, 'students' => 480, 'lessons' => 8, 'hours' => 16, 'price' => 11999, 'mrp' => 14999, 'img' => $cov . 'pmp-v6.jpg', 'url' => $base . 'pmp-certification-training/', 'desc' => 'Accelerated live bootcamp with intensive exam simulations and pass readiness coaching.'],
    ];
}

function cp_blogs_fallback() {
    $base = home_url('/');
    return [
        ['title' => 'Work Breakdown Structure (WBS) in Project Management: Guide & Examples', 'cat' => 'Project Management', 'date' => 'Dec 20, 2026', 'read' => '6 min read', 'excerpt' => 'Learn how to decompose complex projects into clear deliverables, avoid scope creep, and estimate timelines accurately.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'AI in Project Management: 15 Ways Artificial Intelligence Is Changing the Profession in ' . wp_date('Y'), 'cat' => 'Project Management', 'date' => 'Dec 10, 2026', 'read' => '5 min read', 'excerpt' => 'Explore practical AI workflows for risk forecasting, sprint planning, status reporting, and executive stakeholder updates.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'PMP® Exam Changing: Everything Project Managers Must Know', 'cat' => 'Project Management', 'date' => 'Nov 28, 2026', 'read' => '6 min read', 'excerpt' => 'A complete breakdown of updated exam domains, question formats, and smart preparation strategies for first-attempt success.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'Types of PMO in Project Management: Supportive, Controlling & Directive Explained', 'cat' => 'Project Management', 'date' => 'Nov 15, 2026', 'read' => '5 min read', 'excerpt' => 'Understand which PMO structure fits your organization and how to elevate portfolio visibility.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'PMP vs PgMP: Career Growth & Salary Comparison for Senior Project Managers', 'cat' => 'Project Management', 'date' => 'Oct 30, 2026', 'read' => '6 min read', 'excerpt' => 'Compare eligibility, strategic scope, exam investment, and long-term leadership compensation.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'PMP Certification vs CAPM Certification: What’s the Difference?', 'cat' => 'Project Management', 'date' => 'Oct 18, 2026', 'read' => '5 min read', 'excerpt' => 'Decide whether CAPM® or PMP® is the right next credential based on your experience level.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'PMP vs PRINCE2: Which Certification Is Better for Your Career?', 'cat' => 'Project Management', 'date' => 'Oct 2, 2026', 'read' => '6 min read', 'excerpt' => 'Compare methodology, regional employer demand, exam difficulty, and combined career value.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'Project Planning vs Project Scheduling: Key Differences', 'cat' => 'Project Management', 'date' => 'Sep 19, 2026', 'read' => '5 min read', 'excerpt' => 'Clarify the distinction between strategic planning and operational scheduling to keep deliveries on track.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'Project Management Constraints: Complete Guide to Scope, Time, Cost & Beyond', 'cat' => 'Project Management', 'date' => 'Sep 4, 2026', 'read' => '5 min read', 'excerpt' => 'Balance the triple constraint plus quality, risk, and resources in real-world delivery.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => 'RACI Matrix: A Practical Framework to Eliminate Role Confusion', 'cat' => 'Project Management', 'date' => 'Aug 22, 2026', 'read' => '5 min read', 'excerpt' => 'Build clear accountability across cross-functional stakeholders with practical RACI best practices.', 'url' => $base . 'blog/', 'img' => ''],
        ['title' => '10 Essential Soft Skills to Become a Successful Project Manager', 'cat' => 'Project Management', 'date' => 'Aug 9, 2026', 'read' => '5 min read', 'excerpt' => 'Sharpen leadership communication, negotiation, conflict resolution, and emotional intelligence.', 'url' => $base . 'blog/', 'img' => ''],
    ];
}

function cp_get_blogs() {
    $posts = get_posts(['numberposts' => 12, 'post_status' => 'publish', 'post_type' => 'post']);
    if (!$posts) {
        return cp_blogs_fallback();
    }
    $out = [];
    foreach ($posts as $p) {
        $thumb = get_the_post_thumbnail_url($p->ID, 'medium_large');
        // Repair actual blog filenames corrupted with space during legacy brand replace (never show course covers in blogs!)
        if ($thumb) {
            $thumb = str_replace(['-Certification Pilot-', '-Certification Pilot.'], ['-Learnerskart-', '-Learnerskart.'], $thumb);
        } else {
            $thumb = '';
        }
        $cats = get_the_category($p->ID);
        $cat_name = (!empty($cats) && !is_wp_error($cats)) ? $cats[0]->name : 'Project Management';
        $words = max(1, str_word_count(wp_strip_all_tags($p->post_content)));
        $read_min = max(2, (int) ceil($words / 220));
        $excerpt = wp_strip_all_tags($p->post_excerpt ?: wp_trim_words($p->post_content, 24));
        $out[] = [
            'title'   => html_entity_decode(get_the_title($p->ID), ENT_QUOTES, 'UTF-8'),
            'cat'     => $cat_name,
            'date'    => get_the_date('M j, Y', $p->ID),
            'read'    => $read_min . ' min read',
            'excerpt' => $excerpt,
            'url'     => get_permalink($p->ID),
            'img'     => $thumb,
        ];
    }
    return $out;
}

function cp_render_blog_thumb($bl) {
    if (!empty($bl['img'])) {
        return '<img src="' . esc_url($bl['img']) . '" alt="' . esc_attr($bl['title']) . '" loading="lazy" onerror="this.style.display=\'none\';this.parentElement.classList.add(\'is-editorial\');" />';
    }
    return '<div class="cp-editorial-cover">' . cp_svg('book') . '<span>' . esc_html($bl['cat']) . '</span></div>';
}

function cp_render_course_card($c, $idx = 0) {
    ob_start(); ?>
    <article class="cp-course-card" data-idx="<?php echo (int) $idx; ?>" data-cat="<?php echo esc_attr($c['cat']); ?>" data-title="<?php echo esc_attr($c['title']); ?>" data-desc="<?php echo esc_attr($c['desc']); ?>" data-price="<?php echo (float) $c['price']; ?>" data-students="<?php echo (int) $c['students']; ?>" data-rating="<?php echo (float) $c['rating']; ?>">
      <a class="cp-course-thumb" href="<?php echo esc_url($c['url']); ?>">
        <img src="<?php echo esc_url($c['img']); ?>" alt="<?php echo esc_attr($c['title']); ?>" loading="lazy" decoding="async" />
        <span class="cp-course-cat"><?php echo esc_html($c['cat']); ?></span>
      </a>
      <div class="cp-course-body">
        <div class="cp-course-rating"><?php echo cp_stars(5); ?> <strong><?php echo esc_html($c['rating']); ?></strong> <span>(<?php echo (int) $c['reviews']; ?>)</span></div>
        <h3 class="cp-course-title"><a href="<?php echo esc_url($c['url']); ?>"><?php echo esc_html($c['title']); ?></a></h3>
        <p class="cp-course-desc"><?php echo esc_html($c['desc']); ?></p>
        <div class="cp-course-meta">
          <span><?php echo cp_svg('users'); ?> <?php echo (int) $c['students']; ?>+ Students</span>
          <span><?php echo cp_svg('book'); ?> <?php echo (int) $c['lessons']; ?> Lessons</span>
          <span><?php echo cp_svg('clock'); ?> <?php echo (int) $c['hours']; ?> Hrs</span>
        </div>
        <div class="cp-course-foot">
          <div>
            <span class="cp-price-now" data-inr="<?php echo (int) $c['price']; ?>">₹<?php echo number_format($c['price']); ?></span>
            <span class="cp-price-old" data-inr="<?php echo (int) $c['mrp']; ?>">₹<?php echo number_format($c['mrp']); ?></span>
          </div>
          <div class="cp-course-btns">
            <button type="button" class="cp-icon-btn" style="width:34px;height:34px;" data-add-cart="<?php echo esc_attr($c['slug']); ?>" aria-label="Add to cart" title="Add to cart"><?php echo cp_svg('cart'); ?></button>
            <a href="<?php echo esc_url($c['url']); ?>" class="cp-btn cp-btn-primary cp-btn-sm">Details <?php echo cp_svg('arrow'); ?></a>
          </div>
        </div>
      </div>
    </article>
    <?php return ob_get_clean();
}

// -----------------------------------------------------------------------------
// 4. Shared Layout Chrome (Head, Topbar, Header, Drawer, Modals, Dark Footer)
// -----------------------------------------------------------------------------
function cp_render_layout_start($title, $desc, $active = 'home') {
    $year = wp_date('Y');
    $code = 'LEARN' . $year;
    $home = home_url('/');
    $logo = home_url('/wp-content/uploads/logos/certification-pilot-logo-horizontal.png');
    $fav  = home_url('/wp-content/uploads/logos/certification-pilot-favicon.png');
    $css  = content_url('mu-plugins/cp-design.css') . '?v=' . (@filemtime(__DIR__ . '/cp-design.css') ?: '1');
    ?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo esc_html($title); ?></title>
  <meta name="description" content="<?php echo esc_attr($desc); ?>" />
  <link rel="icon" type="image/png" href="<?php echo esc_url($fav); ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" />
  <link rel="stylesheet" href="<?php echo esc_url($css); ?>" />
</head>
<body>
  <!-- Top Announcement Bar (Auto-updates Year & Coupon Code!) -->
  <div class="cp-topbar" id="cpTopbar">
    <div class="cp-topbar-inner">
      <span><?php echo cp_svg('sparkle'); ?> Special New Year Offer <?php echo esc_html($year); ?>! Enjoy <strong>10% OFF</strong> all training courses. Use code <span class="cp-promo-code"><?php echo esc_html($code); ?></span></span>
      <a href="<?php echo esc_url($home . 'courses/'); ?>">Find out more &rarr;</a>
    </div>
    <button type="button" class="cp-topbar-close" id="cpTopbarClose" aria-label="Dismiss announcement">&times;</button>
  </div>

  <!-- Sticky Header -->
  <header class="cp-header">
    <div class="cp-header-inner">
      <a class="cp-logo" href="<?php echo esc_url($home); ?>" aria-label="Certification Pilot Home">
        <img src="<?php echo esc_url($logo); ?>" alt="Certification Pilot" width="210" height="48" />
      </a>

      <nav class="cp-nav" aria-label="Primary Navigation">
        <div class="cp-mega-wrap">
          <a class="cp-nav-link is-primary" href="<?php echo esc_url($home . 'courses/'); ?>"><?php echo cp_svg('grid'); ?> All Courses</a>
          <div class="cp-mega" role="menu" aria-label="Course Categories Mega Menu">
            <div class="cp-mega-left">
              <div class="cp-mega-lbl">Explore Categories</div>
              <div class="cp-mega-sub">Professional Certification</div>
              <?php
              $mega_cats = [
                  'agile'   => ['zap',      'Agile', 'Agile', [
                      ['PMI-ACP® (Agile Certified Practitioner)', '3 Days | Live Classes', 'POPULAR', $home . 'agile-certified-practitioner-certification-training/'],
                      ['Certified ScrumMaster® (CSM®)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?q=scrum'],
                      ['Certified Scrum Product Owner (CSPO®)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?q=cspo'],
                      ['Professional Scrum Master™ (PSM I)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?q=psm'],
                  ], [
                      ['Advanced Certified ScrumMaster (A-CSM®)', '2 Days | Live Classes', 'ADVANCED', $home . 'courses/?q=scrum'],
                      ['Advanced Scrum Product Owner (A-CSPO®)', '2 Days | Live Classes', 'ADVANCED', $home . 'courses/?q=cspo'],
                  ]],
                  'project' => ['briefcase','Project', 'Project Management', [
                      ['PMP® Certification Training', '35 Hrs | Live Classes', 'POPULAR', $home . 'pmp-certification-training/'],
                      ['CAPM® Certification Training', '23 Hrs | Live Classes', 'POPULAR', $home . 'capm-certification-training/'],
                      ['PRINCE2® Foundation', '16 Hrs | Live Classes', 'POPULAR', $home . 'prince2-foundation-certification-training/'],
                      ['PRINCE2® Foundation & Practitioner', '35 Hrs | Live Classes', 'POPULAR', $home . 'prince2-foundation-and-practitioner-training/'],
                  ], [
                      ['PgMP® Program Management', '30 Hrs | Live Classes', 'ADVANCED', $home . 'program-management-professional-certification-training/'],
                      ['PMI-RMP® Risk Management', '30 Hrs | Live Classes', 'ADVANCED', $home . 'risk-management-professional-certification-training/'],
                  ]],
                  'quality' => ['check-sq', 'Quality', 'Quality Management', [
                      ['Lean Six Sigma Yellow Belt', '16 Hrs | Live Classes', 'POPULAR', $home . 'lean-six-sigma-yellow-belt-certification-training/'],
                      ['Lean Six Sigma Green Belt', '35 Hrs | Live Classes', 'POPULAR', $home . 'lean-six-sigma-green-belt-certification-training/'],
                  ], [
                      ['Lean Six Sigma Black Belt', '40 Hrs | Live Classes', 'ADVANCED', $home . 'lean-six-sigma-black-belt-certification-training/'],
                      ['Green & Black Belt Combo', '60 Hrs | Live Classes', 'ADVANCED', $home . 'lssgb-lssbb-combo-certification-training/'],
                  ]],
                  'business'=> ['layers',   'Business', 'Business Analysis', [
                      ['ECBA® Entry Certificate', '21 Hrs | Live Classes', 'POPULAR', $home . 'ecba-certification-training/'],
                      ['CCBA® Capability in BA', '21 Hrs | Live Classes', 'POPULAR', $home . 'ccba-certification-training/'],
                  ], [
                      ['CBAP® Business Analysis Pro', '35 Hrs | Live Classes', 'ADVANCED', $home . 'cbap-training/'],
                      ['Digital Marketing Certification', '35 Hrs | Live Classes', 'POPULAR', $home . 'digital-marketing-training/'],
                  ]],
                  'safe'    => ['shield',   'SAFe', 'SAFe Agile', [
                      ['Leading SAFe® 6.0 Agilist', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?q=safe'],
                      ['SAFe® Scrum Master', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?q=safe'],
                  ], [
                      ['SAFe® Product Owner / Manager', '2 Days | Live Classes', 'ADVANCED', $home . 'courses/?q=safe'],
                  ]],
                  'genai'   => ['sparkle',  'Generative AI', 'Generative AI', [
                      ['PMI-CPMAI™ Certification Training', '21 Hrs | Live Classes', 'POPULAR', $home . 'courses/?q=cpmai'],
                      ['AI for Project Managers', '16 Hrs | Live Classes', 'POPULAR', $home . 'courses/?q=ai'],
                  ], [
                      ['AI Automation & Delivery Lead', '24 Hrs | Live Classes', 'ADVANCED', $home . 'courses/?q=ai'],
                  ]],
              ];
              $mi = 0;
              foreach ($mega_cats as $key => $mc): ?>
                <button type="button" class="cp-mega-cat <?php echo $mi === 0 ? 'active' : ''; ?>" data-mega-cat="<?php echo esc_attr($key); ?>">
                  <span class="cp-mega-cat-ico"><?php echo cp_svg($mc[0]); ?></span>
                  <span><?php echo esc_html($mc[1]); ?></span>
                  <?php echo cp_svg('chev-r'); ?>
                </button>
              <?php $mi++; endforeach; ?>
              <a class="cp-mega-all" href="<?php echo esc_url($home . 'courses/'); ?>">View All Courses &rarr;</a>
            </div>
            <div class="cp-mega-mid">
              <?php $mi = 0; foreach ($mega_cats as $key => $mc): ?>
                <div class="cp-mega-panel <?php echo $mi === 0 ? 'active' : ''; ?>" data-mega-panel="<?php echo esc_attr($key); ?>">
                  <div class="cp-mega-head">
                    <div><strong><?php echo esc_html(strtoupper($mc[2])); ?></strong><span>Instructor-Led Live Interactive Online Batches</span></div>
                    <a href="<?php echo esc_url($home . 'courses/'); ?>">View all Courses &rarr;</a>
                  </div>
                  <div class="cp-mega-cols">
                    <div>
                      <div class="cp-mega-col-lbl">Certifications</div>
                      <?php foreach ($mc[3] as $item): ?>
                        <a class="cp-mega-item" href="<?php echo esc_url($item[3]); ?>">
                          <div class="cp-mega-item-meta"><span><?php echo esc_html($item[1]); ?></span><em class="cp-mega-pill"><?php echo esc_html($item[2]); ?></em></div>
                          <strong><?php echo esc_html($item[0]); ?></strong>
                        </a>
                      <?php endforeach; ?>
                    </div>
                    <div>
                      <div class="cp-mega-col-lbl">Advanced Certifications</div>
                      <?php foreach ($mc[4] as $item): ?>
                        <a class="cp-mega-item" href="<?php echo esc_url($item[3]); ?>">
                          <div class="cp-mega-item-meta"><span><?php echo esc_html($item[1]); ?></span><em class="cp-mega-pill is-adv"><?php echo esc_html($item[2]); ?></em></div>
                          <strong><?php echo esc_html($item[0]); ?></strong>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>
              <?php $mi++; endforeach; ?>
              <div class="cp-mega-foot">
                <span><?php echo cp_svg('target'); ?> Real-Time Exam Simulator Included</span>
                <span><?php echo cp_svg('award'); ?> Official Certificate on Completion</span>
              </div>
            </div>
            <div class="cp-mega-right">
              <div class="cp-mega-lbl">Accreditation Partners</div>
              <div class="cp-mega-partners">
                <span>PMI&reg;</span><span>Scrum Alliance&reg;</span><span>PeopleCert&reg;</span><span>ICAgile</span>
              </div>
              <div class="cp-mega-lbl" style="margin-top:16px;">Learning Advantages</div>
              <ul class="cp-mega-adv">
                <li><?php echo cp_svg('check'); ?> 100% Exam Pass Support</li>
                <li><?php echo cp_svg('check'); ?> Live Interactive Online Batches</li>
                <li><?php echo cp_svg('check'); ?> Official Courseware &amp; Mock Tests</li>
                <li><?php echo cp_svg('check'); ?> 35 Contact Hours / PDUs Provided</li>
              </ul>
              <div class="cp-mega-trust">Trusted by 18,000+ alumni &bull; <strong>4.9/5 &#9733;</strong></div>
            </div>
          </div>
        </div>
        <a class="cp-nav-link <?php echo $active === 'home' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home); ?>">Home</a>
        <a class="cp-nav-link <?php echo $active === 'about' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home . 'about-us/'); ?>">About Us</a>
        <a class="cp-nav-link <?php echo $active === 'resources' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home . 'free-resources/'); ?>">Free Resources</a>
        <div class="cp-dropdown">
          <button type="button" class="cp-nav-link <?php echo $active === 'discounts' ? 'is-active' : ''; ?>">Special Discounts <?php echo cp_svg('chev-d'); ?></button>
          <div class="cp-dropdown-menu">
            <a href="<?php echo esc_url($home . 'discounts/alumni/'); ?>">Alumni Offers (15% OFF)</a>
            <a href="<?php echo esc_url($home . 'discounts/students/'); ?>">Students Discount (20% OFF)</a>
            <a href="<?php echo esc_url($home . 'discounts/unemployed/'); ?>">Unemployed Discount (25% OFF)</a>
            <a href="<?php echo esc_url($home . 'discounts/veterans/'); ?>">Veterans &amp; Military (30% OFF)</a>
          </div>
        </div>
        <a class="cp-nav-link <?php echo $active === 'blog' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home . 'blog/'); ?>">Blogs</a>
        <a class="cp-nav-link <?php echo $active === 'careers' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home . 'careers/'); ?>">PM Career Hub</a>
        <a class="cp-nav-link <?php echo $active === 'contact' ? 'is-active' : ''; ?>" href="<?php echo esc_url($home . 'contact/'); ?>">Contact Us</a>
      </nav>

      <div class="cp-header-utils">
        <select id="cpCurrencySelect" class="cp-currency" aria-label="Select region currency">
          <option value="IN">IN (₹)</option>
          <option value="US">US ($)</option>
          <option value="GB">GB (£)</option>
          <option value="AE">AE (AED)</option>
          <option value="CA">CA (CA$)</option>
          <option value="AU">AU (A$)</option>
        </select>
        <button type="button" class="cp-icon-btn" data-open-modal="cpSearchModal" aria-label="Search courses"><?php echo cp_svg('search'); ?></button>
        <a class="cp-icon-btn" href="<?php echo esc_url($home . 'cart/'); ?>" aria-label="Shopping cart"><?php echo cp_svg('cart'); ?><span class="cp-badge-count" id="cpCartCount">0</span></a>
        <button type="button" class="cp-auth-login" data-open-modal="cpLoginModal"><?php echo cp_svg('user'); ?> Login</button>
        <a class="cp-auth-register" href="<?php echo esc_url($home . 'user-register/'); ?>">Register</a>
        <button type="button" class="cp-icon-btn cp-burger" id="cpBurger" aria-label="Open menu"><?php echo cp_svg('menu'); ?></button>
      </div>
    </div>
  </header>

  <!-- Mobile Slide Drawer -->
  <div class="cp-drawer-bg" id="cpDrawerBg"></div>
  <aside class="cp-drawer" id="cpDrawer" aria-label="Mobile menu">
    <div class="cp-drawer-head">
      <strong>Certification Pilot</strong>
      <button type="button" class="cp-modal-close" style="position:static;" id="cpDrawerClose" aria-label="Close menu">&times;</button>
    </div>
    <a href="<?php echo esc_url($home . 'courses/'); ?>">All Courses</a>
    <a href="<?php echo esc_url($home); ?>">Home</a>
    <a href="<?php echo esc_url($home . 'about-us/'); ?>">About Us</a>
    <a href="<?php echo esc_url($home . 'free-resources/'); ?>">Free Resources</a>
    <a href="<?php echo esc_url($home . 'alumni-offers/'); ?>">Special Discounts</a>
    <div class="cp-drawer-sub">
      <a href="<?php echo esc_url($home . 'alumni-offers/'); ?>">Alumni Offers</a>
      <a href="<?php echo esc_url($home . 'students-discount/'); ?>">Students Discount</a>
      <a href="<?php echo esc_url($home . 'unemployed-discount/'); ?>">Unemployed Discount</a>
      <a href="<?php echo esc_url($home . 'veterans-military-discount/'); ?>">Veterans &amp; Military</a>
    </div>
    <a href="<?php echo esc_url($home . 'blog/'); ?>">Blogs</a>
    <a href="<?php echo esc_url($home . 'careers/'); ?>">PM Career Hub</a>
    <a href="<?php echo esc_url($home . 'contact/'); ?>">Contact Us</a>
    <div style="margin-top:16px;display:grid;gap:8px;">
      <select id="cpCurrencyMobile" class="cp-select" aria-label="Region currency">
        <option value="IN">IN (₹)</option><option value="US">US ($)</option><option value="GB">GB (£)</option>
        <option value="AE">AE (AED)</option><option value="CA">CA (CA$)</option><option value="AU">AU (A$)</option>
      </select>
      <button type="button" class="cp-btn cp-btn-outline" data-open-modal="cpLoginModal">Login</button>
      <a class="cp-btn cp-btn-primary" href="<?php echo esc_url($home . 'user-register/'); ?>">Register</a>
    </div>
  </aside>
  <main>
<?php }

function cp_render_layout_end() {
    $year = wp_date('Y');
    $home = home_url('/');
    $js   = content_url('mu-plugins/cp-app.js') . '?v=' . (@filemtime(__DIR__ . '/cp-app.js') ?: '1');
    ?>
  </main>

  <!-- Dark Navy 6-Column Footer -->
  <footer class="cp-footer">
    <div class="cp-container">
      <div class="cp-footer-grid">
        <div>
          <h4>Company</h4>
          <ul>
            <li><a href="<?php echo esc_url($home . 'about-us/'); ?>">About Us</a></li>
            <li><a href="<?php echo esc_url($home . 'contact/'); ?>">Contact Us</a></li>
            <li><a href="<?php echo esc_url($home . 'faqs/'); ?>">FAQs</a></li>
            <li><a href="<?php echo esc_url($home . 'blog/'); ?>">Blogs</a></li>
            <li><a href="<?php echo esc_url($home . 'contact/'); ?>">Feedback Form</a></li>
            <li><a href="<?php echo esc_url($home . 'careers/'); ?>">PM Career Hub <span class="cp-hiring-tag">Hiring</span></a></li>
          </ul>
        </div>
        <div>
          <h4>Support</h4>
          <ul>
            <li><a href="<?php echo esc_url($home . 'cancellation-refund/'); ?>">Cancellation &amp; Refund</a></li>
            <li><a href="<?php echo esc_url($home . 'rescheduling-policy/'); ?>">Rescheduling Policy</a></li>
            <li><a href="<?php echo esc_url($home . 'term-conditions/'); ?>">Terms and Conditions</a></li>
            <li><a href="<?php echo esc_url($home . 'privacy-policy/'); ?>">Privacy Policy</a></li>
            <li><a href="<?php echo esc_url($home . 'money-back-policy/'); ?>">Money Back Policy</a></li>
          </ul>
        </div>
        <div>
          <h4>Services</h4>
          <ul>
            <li><a href="<?php echo esc_url($home . 'courses/'); ?>">Self Study</a></li>
            <li><a href="<?php echo esc_url($home . 'courses/'); ?>">Live Online Training</a></li>
            <li><a href="<?php echo esc_url($home . 'courses/'); ?>">Classroom Training</a></li>
            <li><a href="<?php echo esc_url($home . 'corporate-training/'); ?>">Corporate / Group</a></li>
            <li><a href="<?php echo esc_url($home . 'courses/'); ?>">Training + Exam Prep</a></li>
          </ul>
        </div>
        <div>
          <h4>Special Offers</h4>
          <ul>
            <li><a href="<?php echo esc_url($home . 'alumni-offers/'); ?>">Alumni Discount</a></li>
            <li><a href="<?php echo esc_url($home . 'corporate-training/'); ?>">Corporate Discount</a></li>
            <li><a href="<?php echo esc_url($home . 'group-discount/'); ?>">Group Discount</a></li>
            <li><a href="<?php echo esc_url($home . 'veterans-military-discount/'); ?>">Military / Veterans</a></li>
            <li><a href="<?php echo esc_url($home . 'unemployed-discount/'); ?>">Unemployed Discount</a></li>
            <li><a href="<?php echo esc_url($home . 'students-discount/'); ?>">Students Discount</a></li>
          </ul>
        </div>
        <div>
          <h4>Network</h4>
          <ul>
            <li><a href="<?php echo esc_url($home . 'careers/'); ?>">PM Career Hub / Jobs</a></li>
            <li><a href="<?php echo esc_url($home . 'become-instructor/'); ?>">Become an Instructor</a></li>
            <li><a href="<?php echo esc_url($home . 'refer-and-earn/'); ?>">Refer &amp; Earn</a></li>
            <li><a href="<?php echo esc_url($home . 'guest-blog/'); ?>">Guest Blog</a></li>
            <li><a href="<?php echo esc_url($home . 'training-partner/'); ?>">Training Partner</a></li>
            <li><a href="<?php echo esc_url($home . 'contact/'); ?>">Affiliate Program</a></li>
          </ul>
        </div>
        <div class="cp-footer-contact">
          <h4>Contact Us</h4>
          <div class="cp-footer-contact-lbl">India Office</div>
          <p>+91-984-459-1589</p>
          <p>4th Floor, 207/189, 9th Main Rd, HSR Layout, Bengaluru 560102</p>
          <div class="cp-footer-contact-lbl">USA Office</div>
          <p>+1 (307)-998-3816</p>
          <p>Certification Pilot Americas LLC, 30 N Gould St Ste R, Sheridan, WY 82801</p>
          <p style="margin-top:8px;"><a href="mailto:info@certificationpilot.com" style="color:#22d3ee;">info@certificationpilot.com</a></p>
        </div>
      </div>

      <div class="cp-footer-mid">
        <div class="cp-social-row">
          <a class="cp-social-btn" href="https://www.instagram.com/certificationpilot/" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 2A3.75 3.75 0 0 0 4 7.75v8.5A3.75 3.75 0 0 0 7.75 20h8.5A3.75 3.75 0 0 0 20 16.25v-8.5A3.75 3.75 0 0 0 16.25 4h-8.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm5.25-3a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5z"/></svg></a>
          <a class="cp-social-btn" href="https://www.youtube.com/channel/UCjcvJnhdtELVNwKdvTVAIJQ" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 24 24"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg></a>
          <a class="cp-social-btn" href="https://x.com/ShantayyaM79412" target="_blank" rel="noopener" aria-label="X / Twitter"><svg viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
          <a class="cp-social-btn" href="https://www.reddit.com/r/certificationpilot/" target="_blank" rel="noopener" aria-label="Reddit"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm5.8 11.3a1.6 1.6 0 0 1-.6 1.2c0 2.1-2.3 3.8-5.2 3.8s-5.2-1.7-5.2-3.8a1.6 1.6 0 0 1-.6-1.2 1.6 1.6 0 0 1 2.7-1.1 7.2 7.2 0 0 1 3-.9l.6-2.7 2 .4a1.1 1.1 0 1 1-.1.6l-1.5-.3-.4 1.9a7.1 7.1 0 0 1 2.9.9 1.6 1.6 0 0 1 2.4 1.2z"/></svg></a>
          <a class="cp-social-btn" href="https://www.pinterest.com/shantayyasm/" target="_blank" rel="noopener" aria-label="Pinterest"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-3.6 19.3c-.1-.8-.1-2 0-2.9l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.5 1.9-2.5.9 0 1.3.7 1.3 1.5 0 .9-.6 2.2-.9 3.5-.2 1 .5 1.9 1.5 1.9 1.8 0 3.2-1.9 3.2-4.6 0-2.4-1.7-4.1-4.2-4.1-2.9 0-4.6 2.2-4.6 4.4 0 .9.3 1.8.8 2.3.1.1.1.2.1.3l-.3 1.1c0 .2-.2.2-.4.1-1.3-.6-2.1-2.5-2.1-4 0-3.3 2.4-6.3 6.9-6.3 3.6 0 6.4 2.6 6.4 6 0 3.6-2.3 6.5-5.4 6.5-1.1 0-2.1-.6-2.4-1.2l-.7 2.5c-.2.9-.9 2-1.3 2.7A10 10 0 1 0 12 2z"/></svg></a>
        </div>

        <form class="cp-newsletter" id="cpNewsletterForm">
          <div style="margin-right:6px;">
            <strong style="display:block;color:#fff;font-size:14px;">Subscribe to our Newsletter</strong>
            <span style="font-size:12px;color:#94a3b8;">Get certification discounts directly in your inbox.</span>
          </div>
          <input type="email" name="email" required placeholder="Enter your email" aria-label="Email address" />
          <button type="submit" class="cp-btn cp-btn-primary cp-btn-sm">Subscribe</button>
          <span id="cpNewsMsg" style="font-size:12.5px;color:#22d3ee;width:100%;"></span>
        </form>
      </div>
    </div>
    <div class="cp-footer-bottom">
      <div class="cp-container cp-footer-bottom-inner">
        <span>&copy; <?php echo esc_html($year); ?> Certification Pilot. All rights reserved.</span>
        <div class="cp-footer-legal">
          <a href="<?php echo esc_url($home . 'term-conditions/'); ?>">Terms of Service</a>
          <a href="<?php echo esc_url($home . 'privacy-policy/'); ?>">Privacy Policy</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Login Modal (Real WordPress Auth) -->
  <div class="cp-modal-bg" id="cpLoginModal" role="dialog" aria-modal="true" aria-label="Login">
    <div class="cp-modal">
      <button type="button" class="cp-modal-close" data-close-modal aria-label="Close login">&times;</button>
      <h2 class="cp-h3" style="margin-bottom:4px;">Welcome Back</h2>
      <p style="font-size:13.5px;color:var(--muted);margin:0 0 20px;">Sign in to your Certification Pilot account.</p>
      <form action="<?php echo esc_url(site_url('wp-login.php')); ?>" method="post">
        <div class="cp-field"><label>Username or Email</label><input class="cp-input" type="text" name="log" required placeholder="you@example.com" /></div>
        <div class="cp-field"><label>Password</label><input class="cp-input" type="password" name="pwd" required placeholder="••••••••" /></div>
        <div style="display:flex;justify-content:space-between;align-items:center;font-size:13px;margin-bottom:18px;">
          <label style="display:flex;align-items:center;gap:6px;cursor:pointer;"><input type="checkbox" name="rememberme" value="forever" /> Remember me</label>
          <a href="<?php echo esc_url(site_url('wp-login.php?action=lostpassword')); ?>" style="color:var(--c1);font-weight:600;">Forgot password?</a>
        </div>
        <input type="hidden" name="redirect_to" value="<?php echo esc_url($home); ?>" />
        <button type="submit" class="cp-btn cp-btn-primary" style="width:100%;">Login <?php echo cp_svg('arrow'); ?></button>
      </form>
      <p style="text-align:center;font-size:13.5px;color:var(--muted);margin:16px 0 0;padding-top:14px;border-top:1px solid var(--border);">New to Certification Pilot? <a href="<?php echo esc_url($home . 'user-register/'); ?>" style="color:var(--c1);font-weight:700;">Create an account &rarr;</a></p>
    </div>
  </div>

  <!-- Search Modal -->
  <div class="cp-modal-bg" id="cpSearchModal" role="dialog" aria-modal="true" aria-label="Search courses">
    <div class="cp-modal">
      <button type="button" class="cp-modal-close" data-close-modal aria-label="Close search">&times;</button>
      <h2 class="cp-h3" style="margin-bottom:12px;">Search Courses</h2>
      <form action="<?php echo esc_url($home . 'courses/'); ?>" method="get" style="display:flex;gap:8px;">
        <input class="cp-input" type="search" name="q" placeholder="Search PMP, CAPM, PRINCE2, Six Sigma..." required />
        <button type="submit" class="cp-btn cp-btn-primary cp-btn-sm">Search</button>
      </form>
    </div>
  </div>

  <script src="<?php echo esc_url($js); ?>" defer></script>
</body>
</html>
<?php }

// -----------------------------------------------------------------------------
// 5. PAGE RENDERERS (Exact LearnersKart Structure, Branded as Certification Pilot)
// -----------------------------------------------------------------------------
function cp_page_home() {
    $home    = home_url('/');
    $courses = cp_courses_data();
    $blogs   = array_slice(cp_get_blogs(), 0, 3);
    $hero    = home_url('/wp-content/uploads/2026/11/hero-gemini-banner.jpg');
    cp_render_layout_start(
        'Certification Pilot — Learn, Certify, Lead with Confidence',
        'Empower yourself with globally recognized professional certifications. Join 18,000+ successful professionals who transformed their careers with Certification Pilot.',
        'home'
    ); ?>

    <!-- 1. Hero -->
    <section class="cp-hero">
      <div class="cp-container cp-hero-grid">
        <div>
          <h1 class="cp-hero-quote">&ldquo;Certification is a key to learners' success&rdquo;</h1>
          <p class="cp-lead" style="font-size:17px;max-width:540px;">Empower yourself with globally recognized professional certifications. Join over 18,000+ successful professionals who transformed their careers with Certification Pilot.</p>
          <div class="cp-hero-actions">
            <a href="<?php echo esc_url($home . 'courses/'); ?>" class="cp-btn cp-btn-primary">Explore Courses <?php echo cp_svg('arrow'); ?></a>
            <a href="<?php echo esc_url($home . 'about-us/'); ?>" class="cp-btn cp-btn-outline">Learn More</a>
          </div>
        </div>
        <div class="cp-hero-media">
          <img class="cp-hero-img" src="<?php echo esc_url($hero); ?>" alt="Certification Pilot — Your trusted Learning Partner" width="1400" height="781" fetchpriority="high" />
          <div class="cp-hero-float">
            <span class="cp-hero-score">4.95 &#9733;</span>
            <div><strong>Your trusted Learning Partner</strong><span>18,940+ Learners Reviews</span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Core Value Strip (6 Cards, 6 Distinct Icons) -->
    <section class="cp-section cp-section-soft" style="padding:48px 0;">
      <div class="cp-container cp-values-grid">
        <?php foreach ([
            ['check-sq', 'Guaranteed Training Classes', 'Always-on classes you can count on.'],
            ['award',    'Industry Expert Instructors', 'Pro instructors from top industries.'],
            ['trend',    'High Pass Rate', 'Proven success with high exam pass rates.'],
            ['target',   'Career-Focused Curriculum', 'Get practical training with industry-relevant skills.'],
            ['layers',   'Hands-On Training', 'Gain experience through real-world scenarios.'],
            ['clock',    'Flexible Learning', 'Acquire new skills with flexible learning options.'],
        ] as $v): ?>
          <div class="cp-value-card">
            <div class="cp-icon-box"><?php echo cp_svg($v[0]); ?></div>
            <div><h3><?php echo esc_html($v[1]); ?></h3><p><?php echo esc_html($v[2]); ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 3. Accreditation Partners Strip -->
    <section class="cp-section" style="padding:52px 0;">
      <div class="cp-container">
        <div class="cp-section-head" style="margin-bottom:28px;">
          <h2 class="cp-h2" style="font-size:clamp(22px,2.4vw,28px);">Advance your Career with Professional Certification</h2>
        </div>
        <div class="cp-partners-row">
          <?php foreach (['PeopleCert®', 'Scrum Alliance®', 'Scrum.org', 'ICAgile Member', 'PMI®'] as $p): ?>
            <div class="cp-partner-pill"><?php echo esc_html($p); ?></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 4. Courses Showcase (Interactive Category Tabs) -->
    <section class="cp-section cp-section-soft">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Our Courses</span>
          <h2 class="cp-h2">Explore Top <span class="cp-grad-text">Certification Programs</span></h2>
          <p class="cp-lead">Gain industry-recognized credentials with expert-led training courses tailored to help you succeed in today's competitive job market.</p>
        </div>
        <div class="cp-tabs">
          <?php foreach (['All', 'Project Management', 'Quality Management', 'Business Analysis', 'Agile', 'Digital Marketing'] as $i => $t): ?>
            <button type="button" class="cp-tab <?php echo $i === 0 ? 'active' : ''; ?>" data-home-cat="<?php echo esc_attr($t); ?>"><?php echo esc_html($t); ?></button>
          <?php endforeach; ?>
        </div>
        <div class="cp-courses-grid" id="cpHomeCoursesGrid">
          <?php foreach ($courses as $i => $c) echo cp_render_course_card($c, $i); ?>
        </div>
        <div style="text-align:center;margin-top:34px;">
          <a href="<?php echo esc_url($home . 'courses/'); ?>" class="cp-btn cp-btn-primary">View All 18 Courses <?php echo cp_svg('arrow'); ?></a>
        </div>
      </div>
    </section>

    <!-- 5. Stats Banner -->
    <section class="cp-stats">
      <div class="cp-container cp-stats-grid">
        <div><div class="cp-stat-num">32K+</div><div class="cp-stat-lbl">Enrolled Students</div></div>
        <div><div class="cp-stat-num">18K+</div><div class="cp-stat-lbl">Training Classes</div></div>
        <div><div class="cp-stat-num">99%</div><div class="cp-stat-lbl">Satisfaction Rate</div></div>
        <div><div class="cp-stat-num">200+</div><div class="cp-stat-lbl">Expert Instructors</div></div>
      </div>
    </section>

    <!-- 6. Tailored Training Formats (5 Interactive Tabs) -->
    <?php
    $formats = [
        ['live', 'Live Online Training', 'Live Online Interactive Training', 'Real-time learning from the comfort of your home.', 'laptop', 'Attend instructor-led live virtual classrooms with real-time Q&A, breakout exercises, and instant feedback.', ['Interactive virtual sessions with certified trainers', 'Recorded lectures for unlimited revision', 'Live case studies and exam simulation reviews', 'Flexible weekday and weekend batches', 'Global peer networking from anywhere']],
        ['class', 'Physical Classroom', 'In-Person Physical Classroom Training', 'Immersive, high-energy local learning environments.', 'building', 'Learn face-to-face in modern training centers across major global cities with hands-on group workshops.', ['Direct mentorship from senior industry trainers', 'Focused, distraction-free classroom experience', 'Printed workbooks and exam prep kits included', 'Real-world team workshops and discussions', 'Strong local professional networking']],
        ['prep', 'Training + Exam Prep', 'Integrated Training + Exam Preparation', 'Complete end-to-end certification assurance program.', 'award', 'Combine full coursework with mock tests, application support, and exam readiness coaching until you pass.', ['Full exam application review & assistance', '1,000+ realistic mock exam questions', 'Personal study roadmap & milestone tracking', 'Dedicated doubt-clearing sessions', 'High first-attempt exam pass rate']],
        ['self', 'Self-Study (E-Learning)', 'Self-Paced E-Learning & Study Material', 'Learn at your own pace, on your own terms.', 'book', 'Access structured HD video lessons, quizzes, and reference guides 24/7 from any device.', ['Lifetime/extended LMS access on web & mobile', 'Bite-sized, structured concept modules', 'Chapter quizzes and practice exams', 'Downloadable cheat sheets & templates', 'Learn around your work schedule']],
        ['corp', 'Corporate / Group', 'Tailored Corporate & Group Trainings', 'Custom learning roadmaps built for enterprise teams.', 'users', 'Upskill departments with customized curricula, private batches, progress analytics, and volume savings.', ['Custom content aligned to business goals', 'Dedicated enterprise account manager', 'Private onsite or virtual cohorts', 'Team progress & ROI reporting', 'Preferred corporate & group pricing']],
    ]; ?>
    <section class="cp-section">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Tailored Solutions</span>
          <h2 class="cp-h2">Tailored Training Formats <span class="cp-grad-text">for Every Learner</span></h2>
          <p class="cp-lead">Whether you thrive in interactive group classes, prefer self-paced studying, or need to upskill an entire corporate team, we have a learning format built for you.</p>
        </div>
        <div class="cp-tabs" data-tab-group="formats">
          <?php foreach ($formats as $i => $f): ?>
            <button type="button" class="cp-tab <?php echo $i === 0 ? 'active' : ''; ?>" data-tab-target="<?php echo esc_attr($f[0]); ?>"><?php echo esc_html($f[1]); ?></button>
          <?php endforeach; ?>
        </div>
        <?php foreach ($formats as $i => $f): ?>
          <div class="cp-format-panel" data-tab-panel="formats" data-tab-id="<?php echo esc_attr($f[0]); ?>" style="<?php echo $i === 0 ? '' : 'display:none;'; ?>">
            <div>
              <h3 class="cp-h2" style="font-size:26px;"><?php echo esc_html($f[2]); ?></h3>
              <p style="color:var(--c1);font-weight:700;margin:0 0 10px;"><?php echo esc_html($f[3]); ?></p>
              <p style="color:var(--muted);margin:0;"><?php echo esc_html($f[5]); ?></p>
              <ul class="cp-check-list">
                <?php foreach ($f[6] as $pt): ?>
                  <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($pt); ?></span></li>
                <?php endforeach; ?>
              </ul>
              <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-primary">Inquire Now <?php echo cp_svg('arrow'); ?></a>
            </div>
            <div class="cp-format-visual">
              <div class="cp-format-visual-icon"><?php echo cp_svg($f[4]); ?></div>
              <h3 class="cp-h3"><?php echo esc_html($f[1]); ?></h3>
              <p style="color:var(--muted);font-size:14px;margin:0;">Structured by certified global instructors with proven outcomes across 32,000+ learners.</p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- 7. Why Choose Us (12 Cards) -->
    <section class="cp-section cp-section-soft">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Why Choose Us</span>
          <h2 class="cp-h2">Why Professionals Choose <span class="cp-grad-text">Certification Pilot</span></h2>
          <p class="cp-lead">We are dedicated to providing premium, accessible, and highly effective certification training designed to propel your career.</p>
        </div>
        <div class="cp-why-grid">
          <?php foreach ([
              ['check-sq',   'Guaranteed Classes', 'Scheduled cohorts run reliably without sudden cancellations.'],
              ['shield',     'Quality Assurance', 'Curricula reviewed regularly to match the latest exam blueprints.'],
              ['award',      'Experienced Trainers', 'Learn directly from practitioners with 12+ years in leadership.'],
              ['globe',      'Recognized Credentials', 'Prepare for globally respected PMI®, PeopleCert® & IIBA® exams.'],
              ['layers',     'Structured Learning', 'Clear step-by-step modules from core concepts to exam mastery.'],
              ['clock',      'Flexible Learning', 'Weekday, weekend, and self-paced formats built for busy pros.'],
              ['target',     'Industry Relevance', 'Practical case studies drawn from real enterprise projects.'],
              ['users',      'Networking Events', 'Connect with a thriving global community of certified leaders.'],
              ['book',       'Rich Resources', 'Mock exams, templates, study guides, and cheatsheets included.'],
              ['compass',    'Global Delivery', 'Serving professionals across India, USA, UK, UAE, and beyond.'],
              ['zap',        'Post-Training Support', 'Guidance continues right up to exam day and beyond.'],
              ['headphones', '24/7 Team Support', 'Responsive learner advisors available whenever you need help.'],
          ] as $w): ?>
            <div class="cp-why-card">
              <div class="cp-icon-box"><?php echo cp_svg($w[0]); ?></div>
              <h3><?php echo esc_html($w[1]); ?></h3>
              <p><?php echo esc_html($w[2]); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 8. Alumni Employers Strip -->
    <section class="cp-section" style="padding:58px 0;">
      <div class="cp-container">
        <div class="cp-section-head" style="margin-bottom:28px;">
          <h2 class="cp-h2">Our Alumni Work at <span class="cp-grad-text">Leading Global Brands</span></h2>
          <p class="cp-lead">Certification Pilot empowers professionals inside the world's most innovative organizations.</p>
        </div>
        <div class="cp-partners-row">
          <?php foreach (['Google', 'Microsoft', 'IBM', 'JPMorgan', 'Bank of America', 'Deloitte', 'Amazon', 'Accenture', 'Infosys', 'Home Depot', 'Kroger', 'Coca-Cola'] as $b): ?>
            <span class="cp-partner-pill"><?php echo esc_html($b); ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 9. Testimonials Carousel -->
    <section class="cp-section cp-section-tint">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Students Say</span>
          <h2 class="cp-h2">Customer Satisfaction is <span class="cp-grad-text">Our Priority</span></h2>
          <p class="cp-lead">Discover how our certification training programs have helped professionals worldwide accelerate their career growth.</p>
        </div>
        <div class="cp-carousel-wrap">
          <button type="button" class="cp-carousel-btn cp-carousel-prev" id="cpTestiPrev" aria-label="Previous testimonial"><?php echo cp_svg('chev-l'); ?></button>
          <div class="cp-testi-viewport">
            <div class="cp-testi-track" id="cpTestiTrack">
              <?php foreach ([
                  ['TM', 'Tomas M. Melendez', 'Operations Manager', 'The depth of knowledge shared by the instructors was exceptional. Real-world project scenarios and mock exams helped me pass on my first attempt.'],
                  ['SS', 'Sanjna Sharma', 'Lead Business Analyst', 'Certification Pilot made my CBAP® journey smooth and practical. The live sessions, LMS recordings, and mentor feedback were worth every rupee.'],
                  ['RV', 'Rajesh Verma', 'Senior Project Manager', 'Highly structured PMP® bootcamp! The exam application support and 1,000+ practice questions gave me total confidence going into test day.'],
                  ['BK', 'Brian C. Kim', 'Sales Manager', 'Flexible weekend scheduling let me prepare without missing work. I earned my certification and secured a promotion two months later.'],
                  ['GD', 'Gerald I. Daubert', 'Team Leader', 'I found the case studies particularly insightful. They helped me understand how to apply Lean Six Sigma concepts immediately with my team.'],
              ] as $tm): ?>
                <div class="cp-testi-card">
                  <?php echo cp_stars(5); ?>
                  <p class="cp-testi-quote">&ldquo;<?php echo esc_html($tm[3]); ?>&rdquo;</p>
                  <div class="cp-testi-author">
                    <span class="cp-avatar"><?php echo esc_html($tm[0]); ?></span>
                    <div><strong style="display:block;color:var(--ink);font-size:14.5px;"><?php echo esc_html($tm[1]); ?></strong><span style="font-size:12.5px;color:var(--muted);"><?php echo esc_html($tm[2]); ?></span></div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <button type="button" class="cp-carousel-btn cp-carousel-next" id="cpTestiNext" aria-label="Next testimonial"><?php echo cp_svg('chev-r'); ?></button>
        </div>
        <div class="cp-dots" id="cpTestiDots"></div>
      </div>
    </section>

    <!-- 10. Dual Benefits -->
    <section class="cp-section">
      <div class="cp-container cp-dual-grid">
        <div class="cp-benefit-card">
          <span class="cp-eyebrow">For Professionals</span>
          <h3 class="cp-h2" style="font-size:26px;">Benefits for Individuals</h3>
          <p class="cp-benefit-sub">Gain valuable expert-led live sessions and recognized credentials.</p>
          <ul class="cp-check-list">
            <?php foreach (['Career Growth & Promotion', 'Higher Salary Potential', 'Flexible Learning Options', 'Enhanced Skill Set', 'Global Recognition', 'Exam Preparation Support'] as $b): ?>
              <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($b); ?></span></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-primary">Contact Course Advisor <?php echo cp_svg('arrow'); ?></a>
        </div>
        <div class="cp-benefit-card is-dark">
          <span class="cp-eyebrow" style="background:rgba(34,211,238,0.22);color:#e2e8f0;border-color:rgba(148,163,184,0.3);">For Enterprise</span>
          <h3 class="cp-h2" style="font-size:26px;">Benefits for Corporate Clients</h3>
          <p class="cp-benefit-sub">Personalized corporate training solutions built for modern teams.</p>
          <ul class="cp-check-list">
            <?php foreach (['Stronger Project Delivery', 'Customized Training Solutions', 'Scalable Learning for Teams', 'Employee Retention & Engagement', 'Compliance & Quality Standards', 'Measurable ROI'] as $b): ?>
              <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($b); ?></span></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?php echo esc_url($home . 'corporate-training/'); ?>" class="cp-btn cp-btn-primary">Skill Up Your Teams <?php echo cp_svg('arrow'); ?></a>
        </div>
      </div>
    </section>

    <!-- 11. Latest Blogs -->
    <section class="cp-section cp-section-soft">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Industry Insights</span>
          <h2 class="cp-h2">Our Latest <span class="cp-grad-text">Blogs &amp; Articles</span></h2>
          <p class="cp-lead">Stay ahead of the curve with expert tips, industry trends, and deep-dive guides on project and process management.</p>
        </div>
        <div class="cp-blogs-grid">
          <?php foreach ($blogs as $bl): ?>
            <article class="cp-blog-card">
              <a class="cp-blog-thumb" href="<?php echo esc_url($bl['url']); ?>">
                <?php echo cp_render_blog_thumb($bl); ?>
              </a>
              <div class="cp-blog-body">
                <div class="cp-blog-meta"><?php echo esc_html($bl['cat']); ?> &bull; <?php echo esc_html($bl['date']); ?> &bull; <?php echo esc_html($bl['read']); ?></div>
                <h3><a href="<?php echo esc_url($bl['url']); ?>"><?php echo esc_html($bl['title']); ?></a></h3>
                <p><?php echo esc_html($bl['excerpt']); ?></p>
                <a class="cp-blog-more" href="<?php echo esc_url($bl['url']); ?>">Read More <?php echo cp_svg('arrow'); ?></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:32px;">
          <a href="<?php echo esc_url($home . 'blog/'); ?>" class="cp-btn cp-btn-outline">View All Articles <?php echo cp_svg('arrow'); ?></a>
        </div>
      </div>
    </section>

    <!-- 12. PM Career Hub Banner -->
    <section class="cp-section">
      <div class="cp-container">
        <div class="cp-banner">
          <div>
            <span class="cp-eyebrow" style="background:rgba(255,255,255,0.18);color:#fff;border-color:rgba(255,255,255,0.35);">PM Career Hub &bull; Community &amp; Open Opportunities</span>
            <h2>Your Talent, Our Mission</h2>
            <p style="margin:0;opacity:0.92;font-size:15.5px;">Join a growing global EdTech team. Explore remote and hybrid roles for Project Managers, Certified Trainers, Developers, and Advisors.</p>
            <div class="cp-banner-chips">
              <span class="cp-banner-chip">Remote &amp; Hybrid Roles</span>
              <span class="cp-banner-chip">Free Certifications</span>
              <span class="cp-banner-chip">Global EdTech Team</span>
              <span class="cp-banner-chip">8+ Open Positions</span>
            </div>
          </div>
          <div style="text-align:center;">
            <a href="<?php echo esc_url($home . 'careers/'); ?>" class="cp-btn cp-btn-ghost-light" style="padding:15px 30px;font-size:15px;">Visit PM Career Hub <?php echo cp_svg('arrow'); ?></a>
          </div>
        </div>
      </div>
    </section>

    <!-- 13. Accredited Certification Tracks -->
    <section class="cp-section cp-section-soft">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Global Certifications</span>
          <h2 class="cp-h2">Accredited <span class="cp-grad-text">Certification Tracks</span></h2>
        </div>
        <div class="cp-tabs" data-tab-group="tracks">
          <?php foreach (['Project Management', 'Quality Management', 'Business Analysis', 'Agile'] as $i => $tc): ?>
            <button type="button" class="cp-tab <?php echo $i === 0 ? 'active' : ''; ?>" data-tab-target="<?php echo esc_attr($tc); ?>"><?php echo esc_html($tc); ?></button>
          <?php endforeach; ?>
        </div>
        <?php foreach (['Project Management', 'Quality Management', 'Business Analysis', 'Agile'] as $i => $tc):
            $subset = array_values(array_filter($courses, function($x) use ($tc) { return $x['cat'] === $tc; }));
        ?>
          <div class="cp-tracks-grid" data-tab-panel="tracks" data-tab-id="<?php echo esc_attr($tc); ?>" style="<?php echo $i === 0 ? '' : 'display:none;'; ?>">
            <?php foreach ($subset as $sc): ?>
              <div class="cp-track-card">
                <h4><?php echo esc_html($sc['title']); ?></h4>
                <div class="cp-track-meta"><?php echo (int) $sc['hours']; ?> Hrs &bull; Start from <span data-inr="4999">₹4,999</span></div>
                <div class="cp-track-links">
                  <a href="<?php echo esc_url($sc['url']); ?>">View Certification &rarr;</a>
                  <a href="<?php echo esc_url($sc['url']); ?>">Curriculum</a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
    cp_render_layout_end();
}

function cp_page_about() {
    $home = home_url('/');
    cp_render_layout_start('About Us — Certification Pilot', 'Empowering learners worldwide with globally recognized professional certifications.', 'about'); ?>
    <section class="cp-page-hero">
      <div class="cp-container" style="text-align:center;max-width:780px;">
        <span class="cp-eyebrow">Empowering Learners Worldwide</span>
        <h1 class="cp-h1">Welcome to <span class="cp-grad-text">Certification Pilot</span></h1>
        <p class="cp-lead">We are a leading online professional certification training platform helping ambitious individuals and global organizations build future-ready capabilities through expert-led learning.</p>
        <div class="cp-hero-actions" style="justify-content:center;">
          <a href="<?php echo esc_url($home . 'courses/'); ?>" class="cp-btn cp-btn-primary">Explore Courses <?php echo cp_svg('arrow'); ?></a>
          <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-outline">Contact Advisor</a>
        </div>
      </div>
    </section>

    <section class="cp-section">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Our Purpose</span>
          <h2 class="cp-h2">Our Mission &amp; Vision</h2>
        </div>
        <div class="cp-dual-grid">
          <div class="cp-benefit-card">
            <h3 class="cp-h2" style="font-size:24px;">Our Mission</h3>
            <ul class="cp-check-list">
              <?php foreach (['Empower individuals and organizations with globally respected certifications.', 'Foster a culture of continuous learning and professional mastery.', 'Bridge critical skill gaps with practical, exam-ready training.', 'Drive measurable organizational performance through skilled talent.'] as $m): ?>
                <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($m); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="cp-benefit-card">
            <h3 class="cp-h2" style="font-size:24px;">Our Vision</h3>
            <ul class="cp-check-list">
              <?php foreach (['Make world-class certification learning accessible and impactful everywhere.', 'Serve as a trusted catalyst for lifelong career advancement.', 'Leverage modern technology and innovation to elevate learner outcomes.', 'Drive global economic growth through a future-ready workforce.'] as $v): ?>
                <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($v); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="cp-stats">
      <div class="cp-container cp-stats-grid">
        <div><div class="cp-stat-num">32K+</div><div class="cp-stat-lbl">Enrolled Students</div></div>
        <div><div class="cp-stat-num">18K+</div><div class="cp-stat-lbl">Training Classes</div></div>
        <div><div class="cp-stat-num">99%</div><div class="cp-stat-lbl">Satisfaction Rate</div></div>
        <div><div class="cp-stat-num">200+</div><div class="cp-stat-lbl">Expert Instructors</div></div>
      </div>
    </section>

    <section class="cp-section cp-section-soft">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Why Choose Us</span>
          <h2 class="cp-h2">What We Offer</h2>
        </div>
        <div class="cp-values-grid">
          <?php foreach ([
              ['layers', 'Diverse Course Catalog', '18+ globally recognized programs across PM, Quality, BA, Agile & Marketing.'],
              ['award',  'Expert Instructors', 'Seasoned practitioners bringing real enterprise case studies into every session.'],
              ['clock',  'Flexible Learning', 'Live online, classroom, self-paced, and custom corporate delivery options.'],
              ['laptop', 'Interactive Experience', 'Hands-on exercises, mock simulations, Q&A, and live cohort discussions.'],
              ['users',  'Community Support', 'Join 32,000+ alumni and dedicated advisors supporting you to exam success.'],
              ['zap',    'Affordable Pricing', 'Transparent pricing, seasonal codes, and special discount programs.'],
          ] as $o): ?>
            <div class="cp-value-card">
              <div class="cp-icon-box"><?php echo cp_svg($o[0]); ?></div>
              <div><h3><?php echo esc_html($o[1]); ?></h3><p><?php echo esc_html($o[2]); ?></p></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="cp-section">
      <div class="cp-container">
        <div class="cp-banner" style="text-align:left;">
          <div>
            <span class="cp-eyebrow" style="background:rgba(255,255,255,0.18);color:#fff;border-color:rgba(255,255,255,0.35);">Start Today</span>
            <h2>Join the Certification Pilot Community</h2>
            <p style="margin:0;opacity:0.92;">Delivering excellence in every course with accredited partners including PeopleCert®, Scrum Alliance®, Scrum.org, ICAgile, and PMI®.</p>
          </div>
          <div style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;">
            <a href="<?php echo esc_url($home . 'courses/'); ?>" class="cp-btn cp-btn-ghost-light">Browse All Courses</a>
            <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-outline" style="color:var(--c1);">Contact Advisors</a>
          </div>
        </div>
      </div>
    </section>
    <?php
    cp_render_layout_end();
}

function cp_page_courses() {
    $home    = home_url('/');
    $courses = cp_courses_data();
    $cats    = ['Project Management', 'Quality Management', 'Business Analysis', 'Agile', 'Digital Marketing'];
    cp_render_layout_start('All Courses — Certification Pilot', 'Browse 18+ globally recognized certification courses in Project Management, Quality, Business Analysis, Agile, and Digital Marketing.', 'courses'); ?>
    <section class="cp-page-hero">
      <div class="cp-container">
        <div class="cp-breadcrumb"><a href="<?php echo esc_url($home); ?>">Home</a> / <span>Courses</span></div>
        <h1 class="cp-h1" style="margin-bottom:6px;">Explore <span class="cp-grad-text">Courses</span></h1>
        <p class="cp-lead">Industry-recognized credentials taught by certified global practitioners.</p>
      </div>
    </section>

    <section class="cp-section cp-section-soft" style="padding-top:38px;">
      <div class="cp-container cp-catalog-layout">
        <aside class="cp-sidebar">
          <div class="cp-sidebar-head">
            <strong style="color:var(--ink);font-size:15px;">Filters</strong>
            <button type="button" class="cp-clear-btn" id="cpCatClear">Clear All</button>
          </div>
          <div class="cp-field">
            <label for="cpCatSearch">Search Course</label>
            <input id="cpCatSearch" class="cp-input" type="search" placeholder="Search title, desc..." />
          </div>
          <div style="margin-top:16px;">
            <strong style="font-size:13px;color:var(--ink);">Category</strong>
            <div class="cp-filter-list">
              <?php foreach ($cats as $cat): ?>
                <label class="cp-filter-item"><input type="checkbox" class="cp-cat-check" value="<?php echo esc_attr($cat); ?>" /> <?php echo esc_html($cat); ?></label>
              <?php endforeach; ?>
            </div>
          </div>
        </aside>

        <div>
          <div class="cp-toolbar">
            <strong id="cpCatCount" style="color:var(--ink);font-size:14.5px;">Showing <?php echo count($courses); ?> courses</strong>
            <div class="cp-toolbar-right">
              <select id="cpCatSort" class="cp-select" style="width:auto;" aria-label="Sort courses">
                <option value="default">Sort By: Featured</option>
                <option value="az">Title A–Z</option>
                <option value="za">Title Z–A</option>
                <option value="low">Price Low &rarr; High</option>
                <option value="high">Price High &rarr; Low</option>
                <option value="pop">Most Popular</option>
                <option value="rating">Average Rating</option>
              </select>
              <button type="button" class="cp-view-btn active" id="cpViewGrid" aria-label="Grid view"><?php echo cp_svg('grid'); ?></button>
              <button type="button" class="cp-view-btn" id="cpViewList" aria-label="List view"><?php echo cp_svg('list'); ?></button>
            </div>
          </div>
          <div class="cp-courses-grid cols-3" id="cpCatalogGrid">
            <?php foreach ($courses as $i => $c) echo cp_render_course_card($c, $i); ?>
          </div>
        </div>
      </div>
    </section>
    <?php
    cp_render_layout_end();
}

function cp_page_blog() {
    $home  = home_url('/');
    $blogs = cp_get_blogs();
    $cat_counts = ['All' => count($blogs)];
    foreach ($blogs as $b) {
        $cat_counts[$b['cat']] = ($cat_counts[$b['cat']] ?? 0) + 1;
    }
    $popular = array_slice($blogs, 0, 5);
    cp_render_layout_start('Blog & Knowledge Center — Certification Pilot', 'Expert articles, exam prep guides, and career insights on Project Management, Quality, and Agile.', 'blog'); ?>
    <section class="cp-page-hero">
      <div class="cp-container">
        <div class="cp-breadcrumb"><a href="<?php echo esc_url($home); ?>">Home</a> / <span>Blog</span></div>
        <h1 class="cp-h1" style="margin-bottom:6px;">Blog &amp; <span class="cp-grad-text">Knowledge Center</span></h1>
        <p class="cp-lead">Actionable articles, exam prep guides, and leadership insights — strictly curated for professionals.</p>
      </div>
    </section>
    <section class="cp-section cp-section-soft" style="padding-top:38px;">
      <div class="cp-container cp-blog-layout">
        <div class="cp-blogs-grid" style="grid-template-columns:repeat(2,1fr);" id="cpBlogList">
          <?php foreach ($blogs as $bl): ?>
            <article class="cp-blog-card" data-cat="<?php echo esc_attr($bl['cat']); ?>">
              <a class="cp-blog-thumb" href="<?php echo esc_url($bl['url']); ?>"><?php echo cp_render_blog_thumb($bl); ?></a>
              <div class="cp-blog-body">
                <div class="cp-blog-meta"><?php echo esc_html($bl['cat']); ?> &bull; <?php echo esc_html($bl['date']); ?> &bull; <?php echo esc_html($bl['read']); ?></div>
                <h3><a href="<?php echo esc_url($bl['url']); ?>"><?php echo esc_html($bl['title']); ?></a></h3>
                <p><?php echo esc_html($bl['excerpt']); ?></p>
                <a class="cp-blog-more" href="<?php echo esc_url($bl['url']); ?>">Read Article <?php echo cp_svg('arrow'); ?></a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
        <aside class="cp-sidebar">
          <div class="cp-field"><label for="cpBlogSearch">Search Articles</label><input id="cpBlogSearch" class="cp-input" type="search" placeholder="Search topic..." /></div>
          <strong style="font-size:13.5px;color:var(--ink);display:block;margin:16px 0 8px;">Categories</strong>
          <?php $ci = 0; foreach ($cat_counts as $cat => $cnt): ?>
            <button type="button" class="cp-cat-btn <?php echo $ci === 0 ? 'active' : ''; ?>" data-cat="<?php echo esc_attr($cat); ?>"><span><?php echo esc_html($cat); ?></span><span>(<?php echo (int) $cnt; ?>)</span></button>
          <?php $ci++; endforeach; ?>
          <div style="margin-top:22px;padding-top:18px;border-top:1px solid var(--border);">
            <strong style="font-size:13.5px;color:var(--ink);display:block;margin-bottom:12px;">Popular Articles</strong>
            <div style="display:grid;gap:12px;">
              <?php foreach ($popular as $pp): ?>
                <a href="<?php echo esc_url($pp['url']); ?>" style="display:block;padding:10px 12px;border-radius:10px;border:1px solid var(--border);background:var(--bg-soft);transition:all 0.18s ease;">
                  <strong style="display:block;font-size:13px;line-height:1.35;color:var(--ink);margin-bottom:3px;"><?php echo esc_html($pp['title']); ?></strong>
                  <span style="font-size:11.5px;color:var(--muted);"><?php echo esc_html($pp['date']); ?> &bull; <?php echo esc_html($pp['read']); ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </aside>
      </div>
    </section>
    <?php
    cp_render_layout_end();
}

function cp_page_contact() {
    $home = home_url('/');
    cp_render_layout_start('Contact Us — Certification Pilot', 'Reach Certification Pilot advisors in India or the USA for course, corporate, and certification support.', 'contact'); ?>
    <section class="cp-page-hero">
      <div class="cp-container">
        <div class="cp-breadcrumb"><a href="<?php echo esc_url($home); ?>">Home</a> / <span>Contact</span></div>
        <h1 class="cp-h1" style="margin-bottom:6px;">Contact <span class="cp-grad-text">Us</span></h1>
        <p class="cp-lead">Our learning advisors typically respond within 12 hours.</p>
      </div>
    </section>
    <section class="cp-section cp-section-soft" style="padding-top:38px;">
      <div class="cp-container">
        <div class="cp-info-grid">
          <div class="cp-info-card"><div class="cp-icon-box" style="margin-bottom:12px;"><?php echo cp_svg('phone'); ?></div><h3 class="cp-h3" style="font-size:16px;">Call Us</h3><p style="margin:0;font-size:13.5px;color:var(--muted);">India: +91-984-459-1589<br>USA: +1 (307)-998-3816</p></div>
          <div class="cp-info-card"><div class="cp-icon-box" style="margin-bottom:12px;"><?php echo cp_svg('mail'); ?></div><h3 class="cp-h3" style="font-size:16px;">Email Us</h3><p style="margin:0;font-size:13.5px;color:var(--muted);"><a href="mailto:info@certificationpilot.com" style="color:var(--c1);font-weight:700;">info@certificationpilot.com</a><br>Replies within 12 hours.</p></div>
          <div class="cp-info-card"><div class="cp-icon-box" style="margin-bottom:12px;"><?php echo cp_svg('pin'); ?></div><h3 class="cp-h3" style="font-size:16px;">Visit Us (India)</h3><p style="margin:0;font-size:13.5px;color:var(--muted);">4th Floor, 207/189, 9th Main Rd, HSR Layout, Bengaluru 560102</p></div>
          <div class="cp-info-card"><div class="cp-icon-box" style="margin-bottom:12px;"><?php echo cp_svg('pin'); ?></div><h3 class="cp-h3" style="font-size:16px;">Visit Us (USA)</h3><p style="margin:0;font-size:13.5px;color:var(--muted);">Certification Pilot Americas LLC, 30 N Gould St Ste R, Sheridan, WY 82801</p></div>
        </div>

        <div class="cp-contact-grid">
          <div class="cp-card-box">
            <h2 class="cp-h2" style="font-size:24px;">Send a Message</h2>
            <form id="cpContactForm">
              <div class="cp-form-grid">
                <div class="cp-field"><label>Full Name *</label><input class="cp-input" name="name" required placeholder="Your full name" /></div>
                <div class="cp-field"><label>Email Address *</label><input class="cp-input" type="email" name="email" required placeholder="you@company.com" /></div>
              </div>
              <div class="cp-form-grid">
                <div class="cp-field"><label>Phone Number *</label><input class="cp-input" type="tel" name="phone" required placeholder="+91 / +1 ..." /></div>
                <div class="cp-field"><label>Select Course *</label>
                  <select class="cp-select" name="course" required>
                    <option value="">Choose a course...</option>
                    <option>PMP® Certification Training</option><option>CAPM® Certification Training</option>
                    <option>PRINCE2® Foundation / Practitioner</option><option>Lean Six Sigma Green Belt</option>
                    <option>Lean Six Sigma Black Belt</option><option>CBAP® / CCBA® / ECBA®</option>
                    <option>PMI-ACP® Agile Practitioner</option><option>Digital Marketing Training</option>
                    <option>General / Other Inquiries</option>
                  </select>
                </div>
              </div>
              <div class="cp-field"><label>Training Format</label>
                <select class="cp-select" name="format">
                  <option>Live Online Interactive</option><option>Physical Classroom</option>
                  <option>Self-Paced E-Learning</option><option>Corporate / Group Batch</option>
                </select>
              </div>
              <div class="cp-field"><label>Inquiry is for:</label>
                <input type="hidden" name="inquiry_for" id="cpInquiryType" value="Myself" />
                <div class="cp-toggle-group">
                  <button type="button" class="cp-toggle-btn active" data-inquiry-for="Myself">Myself</button>
                  <button type="button" class="cp-toggle-btn" data-inquiry-for="My Company">My Company</button>
                </div>
              </div>
              <div class="cp-field"><label>Your Message *</label><textarea class="cp-textarea" name="message" rows="4" required placeholder="Tell us about your certification goals..."></textarea></div>
              <button type="submit" class="cp-btn cp-btn-primary" style="width:100%;">Send Message <?php echo cp_svg('arrow'); ?></button>
              <div id="cpContactMsg" class="cp-alert-ok" style="display:none;"></div>
            </form>
          </div>

          <div class="cp-card-box">
            <h3 class="cp-h3">Business Hours</h3>
            <p style="font-size:14px;color:var(--muted);margin:0 0 10px;"><strong style="color:var(--ink);">India Support (IST)</strong><br>Mon–Fri: 9:00 AM – 8:00 PM &bull; Sat: 10:00 AM – 5:00 PM</p>
            <p style="font-size:14px;color:var(--muted);margin:0 0 18px;"><strong style="color:var(--ink);">USA Support (EST)</strong><br>Mon–Fri: 9:00 AM – 6:00 PM &bull; Sat–Sun: Email Support 24/7</p>
            <div class="cp-toggle-group">
              <button type="button" class="cp-toggle-btn active" data-map-office="in" data-map-src="https://maps.google.com/maps?q=HSR+Layout,+Bengaluru,+Karnataka+560102&output=embed">India Office</button>
              <button type="button" class="cp-toggle-btn" data-map-office="us" data-map-src="https://maps.google.com/maps?q=30+N+Gould+St+Sheridan+WY+82801&output=embed">USA Office</button>
            </div>
            <iframe id="cpOfficeMap" class="cp-map-frame" loading="lazy" src="https://maps.google.com/maps?q=HSR+Layout,+Bengaluru,+Karnataka+560102&output=embed" title="Certification Pilot Office Map"></iframe>
          </div>
        </div>

        <div class="cp-banner" style="margin-top:38px;">
          <div><h2>Have more questions about our coursework?</h2><p style="margin:0;opacity:0.92;">Browse answers on enrollment, live sessions, payments, exams, and certificates.</p></div>
          <div style="text-align:center;"><a href="<?php echo esc_url($home . 'faqs/'); ?>" class="cp-btn cp-btn-ghost-light">Read FAQs <?php echo cp_svg('arrow'); ?></a></div>
        </div>
      </div>
    </section>
    <?php
    cp_render_layout_end();
}

function cp_page_faqs() {
    $home = home_url('/');
    $faqs = [
        'General'       => [['Who is Certification Pilot?', 'Certification Pilot is a global professional certification training provider offering live online, classroom, self-paced, and corporate programs across Project Management, Quality, Business Analysis, Agile, and Digital Marketing.'], ['How do I use the ' . 'LEARN' . wp_date('Y') . ' promo code?', 'Apply code LEARN' . wp_date('Y') . ' on checkout to receive an instant 10% discount on eligible training courses.']],
        'Courses'       => [['Are classes recorded?', 'Yes. All live online sessions are recorded and available in your LMS dashboard for review at your convenience.'], ['Do courses include mock exams?', 'Yes — all exam-prep programs include realistic practice simulations, study guides, and instructor Q&A.']],
        'Payment'       => [['Which payment methods do you accept?', 'We support major credit/debit cards, UPI, Razorpay, PayPal, and Stripe depending on your region.'], ['Do you offer corporate or group discounts?', 'Yes! Contact our advisors for custom pricing on teams of 3 or more learners.']],
        'Certification' => [['Are training hours accepted for PMI® PDUs/contact hours?', 'Yes, our PMP®, CAPM®, PgMP®, PMI-ACP®, and PMI-RMP® courses meet official contact-hour requirements.'], ['What if I need to reschedule my batch?', 'You can reschedule to an upcoming cohort according to our flexible Rescheduling Policy.']],
        'Technical'     => [['What device do I need for live classes?', 'Any laptop, tablet, or desktop with a modern browser and stable internet connection works smoothly.']],
    ];
    cp_render_layout_start('FAQs — Certification Pilot', 'Answers to frequently asked questions about courses, payments, exams, and support.', 'home'); ?>
    <section class="cp-page-hero"><div class="cp-container" style="text-align:center;"><h1 class="cp-h1">Frequently Asked <span class="cp-grad-text">Questions</span></h1><p class="cp-lead">Everything you need to know before starting your certification journey.</p></div></section>
    <section class="cp-section cp-section-soft">
      <div class="cp-container">
        <div class="cp-tabs" data-tab-group="faqs">
          <?php $i = 0; foreach (array_keys($faqs) as $cat): ?>
            <button type="button" class="cp-tab <?php echo $i === 0 ? 'active' : ''; ?>" data-tab-target="<?php echo esc_attr($cat); ?>"><?php echo esc_html($cat); ?></button>
          <?php $i++; endforeach; ?>
        </div>
        <?php $i = 0; foreach ($faqs as $cat => $items): ?>
          <div class="cp-faq-list" data-tab-panel="faqs" data-tab-id="<?php echo esc_attr($cat); ?>" style="<?php echo $i === 0 ? '' : 'display:none;'; ?>">
            <?php foreach ($items as $qa): ?>
              <div class="cp-faq-item">
                <button type="button" class="cp-faq-q"><span><?php echo esc_html($qa[0]); ?></span><?php echo cp_svg('chev-d'); ?></button>
                <div class="cp-faq-a"><?php echo esc_html($qa[1]); ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php $i++; endforeach; ?>
      </div>
    </section>
    <?php
    cp_render_layout_end();
}

function cp_page_info($title, $eyebrow, $lead, $sections, $active = 'discounts') {
    $home = home_url('/');
    cp_render_layout_start($title . ' — Certification Pilot', $lead, $active); ?>
    <section class="cp-page-hero">
      <div class="cp-container" style="text-align:center;max-width:780px;">
        <span class="cp-eyebrow"><?php echo esc_html($eyebrow); ?></span>
        <h1 class="cp-h1"><?php echo esc_html($title); ?></h1>
        <p class="cp-lead"><?php echo esc_html($lead); ?></p>
      </div>
    </section>
    <section class="cp-section cp-section-soft">
      <div class="cp-container">
        <div class="cp-prose">
          <?php foreach ($sections as $sec): ?>
            <h2><?php echo esc_html($sec[0]); ?></h2>
            <p><?php echo esc_html($sec[1]); ?></p>
          <?php endforeach; ?>
          <div style="margin-top:28px;display:flex;gap:12px;flex-wrap:wrap;">
            <a href="<?php echo esc_url($home . 'courses/'); ?>" class="cp-btn cp-btn-primary">Explore Courses <?php echo cp_svg('arrow'); ?></a>
            <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-outline">Contact Advisor</a>
          </div>
        </div>
      </div>
    </section>
    <?php
    cp_render_layout_end();
}

// -----------------------------------------------------------------------------
// 6. Router — Override Marketing Pages Cleanly (Leaves Admin / Woo / Lessons Untouched)
// -----------------------------------------------------------------------------
add_action('template_redirect', function() {
    if (is_admin() || wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }
    $path = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');

    // Never intercept WooCommerce cart/checkout/account, auth, or WP core endpoints
    $bypass = ['wp-login.php', 'wp-admin', 'cart', 'checkout', 'my-account', 'user-register', 'user-login', 'account', 'lp-checkout', 'lp-profile', 'robots.txt', 'wp-sitemap.xml'];
    foreach ($bypass as $b) {
        if ($path === $b || strpos($path, $b . '/') === 0) return;
    }

    if ($path === '') {
        status_header(200); cp_page_home(); exit;
    }
    if ($path === 'about-us' || $path === 'about') {
        status_header(200); cp_page_about(); exit;
    }
    if ($path === 'courses') {
        status_header(200); cp_page_courses(); exit;
    }
    if ($path === 'blog' || $path === 'blogs') {
        status_header(200); cp_page_blog(); exit;
    }
    if ($path === 'contact' || $path === 'contact-us') {
        status_header(200); cp_page_contact(); exit;
    }
    if ($path === 'faqs') {
        status_header(200); cp_page_faqs(); exit;
    }

    // Full Free PMP® Resources Suite
    if (function_exists('cp_page_res_eligibility')) {
        if ($path === 'free-resources') { status_header(200); cp_page_res_eligibility(); exit; }
        if ($path === 'free-resources/application') { status_header(200); cp_page_res_application(); exit; }
        if ($path === 'free-resources/renewal') { status_header(200); cp_page_res_renewal(); exit; }
        if ($path === 'free-resources/success-guide') { status_header(200); cp_page_res_guide(); exit; }
        if ($path === 'free-resources/resume-job') { status_header(200); cp_page_res_resume(); exit; }
        if ($path === 'free-resources/mock-test') { status_header(200); cp_page_res_test('mock'); exit; }
        if ($path === 'free-resources/practice-test') { status_header(200); cp_page_res_test('practice'); exit; }
    }

    // Full PM Career Hub
    if ($path === 'careers' && function_exists('cp_page_careers')) {
        status_header(200); cp_page_careers(); exit;
    }

    // Full Scholarship / Special Discount Pages (exact % tiers & proof upload forms)
    if (function_exists('cp_page_discount')) {
        if ($path === 'alumni-offers' || $path === 'discounts/alumni') {
            status_header(200);
            cp_page_discount('15%', 'Alumni Loyalty Discount', 'Empowering returning Certification Pilot learners with exclusive loyalty savings across all major certification tracks.',
                ['Completed at least 1 training track with Certification Pilot', 'Provide Certificate ID or invoice receipt of previous enrollment', 'Non-transferable — applicable to alumni member only'],
                [['Complete the online form', 'Select your next certification track and share your enrollment details.'], ['Upload previous proof', 'Attach your previous Certification Pilot certificate or invoice (PDF/JPG/PNG).'], ['Receive your 15% code', 'Verification completes within 12 hours and your unique coupon arrives by email.']],
                'Previous Certificate / Invoice (PDF, JPEG, PNG — Max 5MB)');
            exit;
        }
        if ($path === 'students-discount' || $path === 'discounts/students') {
            status_header(200);
            cp_page_discount('20%', 'Academic Student Discount', 'Empowering students at accredited institutions to build globally recognized credentials before graduation.',
                ['Currently enrolled in an accredited university, college, or high school', 'Valid student photo ID showing active semester / academic dates', 'Applicable to standard live certification & e-learning tracks'],
                [['Fill out the student form', 'Choose your target certification program.'], ['Upload valid Student ID', 'Attach a clear photo/PDF of your active student ID card or enrollment letter.'], ['Receive your 20% code', 'Academic verification completes within 12 hours via email.']],
                'Valid Student ID Card / Enrollment Letter (PDF or Image — Max 5MB)');
            exit;
        }
        if ($path === 'unemployed-discount' || $path === 'discounts/unemployed') {
            status_header(200);
            cp_page_discount('25%', 'Career Re-Entry Scholarship', 'Supporting professionals between roles to upskill affordably and return to leadership stronger.',
                ['Currently unemployed, seeking employment, or transitioning careers', 'Provide termination letter, unemployment slip, or brief self-declaration note', 'Dedicated to earning PM, Quality, Agile, or Business Analysis credentials'],
                [['Complete the re-entry form', 'Share your background and preferred certification track.'], ['Upload supporting proof', 'Attach your resume + self-declaration letter or layoff notice.'], ['Receive your 25% voucher', 'Confidential advisor review completes within 12 hours.']],
                'Layoff Notice / Unemployment Slip / Self-Declaration (PDF — Max 5MB)');
            exit;
        }
        if ($path === 'veterans-military-discount' || $path === 'discounts/veterans') {
            status_header(200);
            cp_page_discount('30%', 'Military & Veterans Discount', 'Honoring active-duty personnel, veterans, and immediate families transitioning into global leadership roles.',
                ['Active-duty military, veterans, national guard, reserves, or direct dependents', 'Provide military ID card, discharge certificate (DD-214), or veteran service card', 'Applicable globally across all live online & classroom training formats'],
                [['Fill out the military form', 'Select your preferred certification program and format.'], ['Upload service verification', 'Attach your military ID, veteran card, or DD-214 proof.'], ['Receive your 30% voucher', 'Coordinator verification completes within 12 hours via email.']],
                'Military ID / Veteran Card / DD-214 (PDF or Image — Max 5MB)');
            exit;
        }
    }

    $info_pages = [
        'corporate-training'         => ['Corporate & Team Training', 'Enterprise Solutions', 'Tailored onsite and virtual certification cohorts designed to strengthen delivery across your entire organization.', [['Customized Curricula', 'Align training directly to your PMO, Agile, Quality, or Business Analysis maturity goals with measurable ROI reporting.'], ['Volume Pricing', 'Teams of 3 or more qualify for dedicated cohorts and preferred enterprise rates.']], 'discounts'],
        'group-discount'             => ['Group Discount', 'Special Discounts', 'Learn together and save more with flexible group rates for peers, departments, and study cohorts.', [['Cohort Savings', 'Enroll 3+ colleagues together to unlock tiered discounts and dedicated advisor support.']], 'discounts'],
        'become-instructor'          => ['Become an Instructor', 'Join Our Network', 'Share your real-world expertise with thousands of aspiring professionals worldwide.', [['Partner With Us', 'Certified practitioners in PMP®, PRINCE2®, Six Sigma, Agile, Cloud, or Digital Marketing can teach flexible live cohorts remotely.']], 'home'],
        'refer-and-earn'             => ['Refer & Earn', 'Join Our Network', 'Invite friends and colleagues to certify with Certification Pilot and earn rewards for every successful referral.', [['Simple Referral Rewards', 'Contact info@certificationpilot.com to get your personalized referral link.']], 'home'],
        'guest-blog'                 => ['Write a Guest Blog', 'Join Our Network', 'Publish practical project management, quality, and leadership insights to a global audience of learners.', [['Editorial Guidelines', 'Submit your topic pitch to info@certificationpilot.com for editorial review.']], 'blog'],
        'training-partner'           => ['Become a Training Partner', 'Join Our Network', 'Expand your training catalog by partnering with Certification Pilot for authorized delivery and LMS solutions.', [['Strategic Partnerships', 'Connect with our partnerships team via the Contact page to explore co-branded programs.']], 'home'],
        'cancellation-refund'        => ['Cancellation & Refund Policy', 'Support Policy', 'Clear, transparent policies governing cancellations, refunds, and enrollment changes.', [['Refund Requests', 'Refund eligibility depends on batch start date and course format. Contact info@certificationpilot.com before your cohort begins for prompt assistance.'], ['Processing Time', 'Approved refunds are processed back to the original payment method within 7–10 business days.']], 'home'],
        'rescheduling-policy'        => ['Rescheduling Policy', 'Support Policy', 'Life happens — flexibly move your enrollment to an upcoming batch when schedules shift.', [['Batch Transfers', 'Learners may request a transfer to the next available cohort at least 5 business days prior to start date.']], 'home'],
        'term-conditions'            => ['Terms and Conditions', 'Legal', 'Terms governing use of the Certification Pilot website, courses, LMS materials, and services.', [['Use of Materials', 'Course content, videos, mock exams, and templates are licensed solely for individual enrolled learner use.'], ['Trademarks', 'PMI®, PMP®, CAPM®, PgMP®, PMI-ACP®, and PMI-RMP® are registered marks of the Project Management Institute. PRINCE2® and ITIL® are registered trademarks of PeopleCert/AXELOS.']], 'home'],
        'privacy-policy'             => ['Privacy Policy', 'Legal', 'How Certification Pilot collects, protects, and uses your personal information.', [['Data Protection', 'We use your contact details solely to deliver purchased training, share requested course updates, and provide learner support. We never sell personal data to third parties.'], ['Contact', 'Questions about your data may be sent to info@certificationpilot.com.']], 'home'],
        'money-back-policy'          => ['Money Back Policy', 'Support Policy', 'Our commitment to learner satisfaction across every Certification Pilot training program.', [['Satisfaction Commitment', 'If a live cohort does not meet published curriculum expectations, reach out within the first session to request a batch transfer or refund review.']], 'home'],
    ];

    if (isset($info_pages[$path])) {
        $p = $info_pages[$path];
        status_header(200);
        cp_page_info($p[0], $p[1], $p[2], $p[3], $p[4]);
        exit;
    }
}, 1);
