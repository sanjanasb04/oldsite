<?php
/**
 * Certification Pilot — Mega-Menu & Rich Subpages Module
 * Includes: 3-column All Courses Mega-Menu, 5 Free PMP® Resources pages,
 * PM Career Hub (/careers), and 4 Scholarship/Discount Request pages.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Remove orphaned legacy duplicate file if still present on server (caused 500 Cannot redeclare)
if (file_exists(__DIR__ . '/cp-pages-ext.php')) {
    @unlink(__DIR__ . '/cp-pages-ext.php');
}

// Guard against duplicate load on symlinked cPanel paths or coexisting legacy file
if (defined('CP_SUBPAGES_LOADED') || function_exists('cp_render_mega_menu') || function_exists('cp_page_free_resources') || function_exists('cp_page_careers')) {
    return;
}
define('CP_SUBPAGES_LOADED', true);

// -----------------------------------------------------------------------------
// 1. 3-Column "All Courses" Mega-Menu
// -----------------------------------------------------------------------------
function cp_render_mega_menu($home) {
    $cats = [
        'agile' => ['Agile', 'Instructor-Led Live Interactive Online Batches', [
            ['PMI-ACP® (Agile Certified Practitioner)', '3 Days | Live Classes', 'POPULAR', $home . 'agile-certified-practitioner-certification-training/'],
            ['Certified ScrumMaster® (CSM®)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?category=Agile'],
            ['Certified Scrum Product Owner (CSPO®)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?category=Agile'],
            ['Professional Scrum Master™ (PSM I)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/?category=Agile'],
            ['Advanced Certified ScrumMaster (A-CSM®)', '2 Days | Live Classes', 'ADVANCED', $home . 'courses/?category=Agile'],
            ['Advanced CSPO (A-CSPO®)', '2 Days | Live Classes', 'ADVANCED', $home . 'courses/?category=Agile'],
        ]],
        'project' => ['Project', 'Globally Recognized Project & Program Leadership', [
            ['PMP® Certification Training', '4 Days | 35 PDUs', 'POPULAR', $home . 'pmp-certification-training/'],
            ['CAPM® Certification Training', '3 Days | 23 PDUs', 'POPULAR', $home . 'capm-certification-training/'],
            ['PRINCE2® Foundation', '2 Days | Live Classes', 'POPULAR', $home . 'prince2-foundation-certification-training/'],
            ['PRINCE2® Practitioner', '2 Days | Live Classes', 'ADVANCED', $home . 'prince2-practitioner-training/'],
            ['PRINCE2® Foundation & Practitioner', '4 Days | Combo', 'COMBO', $home . 'prince2-foundation-and-practitioner-training/'],
            ['PgMP® Program Management', '4 Days | Executive', 'ADVANCED', $home . 'program-management-professional-certification-training/'],
            ['PMI-RMP® Risk Management', '3 Days | 30 PDUs', 'ADVANCED', $home . 'risk-management-professional-certification-training/'],
        ]],
        'quality' => ['Quality', 'Lean Six Sigma & Operational Excellence', [
            ['Lean Six Sigma Green Belt', '4 Days | DMAIC', 'POPULAR', $home . 'lean-six-sigma-green-belt-certification-training/'],
            ['Lean Six Sigma Black Belt', '5 Days | Live Classes', 'ADVANCED', $home . 'lean-six-sigma-black-belt-certification-training/'],
            ['LSSGB & LSSBB Combo', '6 Days | Best Value', 'COMBO', $home . 'lssgb-lssbb-combo-certification-training/'],
            ['Lean Six Sigma Yellow Belt', '2 Days | Fundamentals', 'POPULAR', $home . 'lean-six-sigma-yellow-belt-certification-training/'],
        ]],
        'business' => ['Business', 'IIBA® Accredited Business Analysis Tracks', [
            ['CBAP® Certification Training', '4 Days | 35 PDUs', 'POPULAR', $home . 'cbap-training/'],
            ['CCBA® Certification Training', '3 Days | 21 PDUs', 'POPULAR', $home . 'ccba-certification-training/'],
            ['ECBA® Entry Certificate', '3 Days | Beginner', 'POPULAR', $home . 'ecba-certification-training/'],
            ['Digital Marketing Certification', '4 Days | Hands-On', 'TRENDING', $home . 'digital-marketing-training/'],
        ]],
        'safe' => ['SAFe', 'Scaled Agile Framework Enterprise Credentials', [
            ['Leading SAFe® (SA)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/'],
            ['SAFe® Scrum Master (SSM)', '2 Days | Live Classes', 'POPULAR', $home . 'courses/'],
            ['SAFe® Product Owner / PM', '2 Days | Live Classes', 'ADVANCED', $home . 'courses/'],
        ]],
        'genai' => ['Generative AI', 'Next-Gen AI for Project & Business Leaders', [
            ['PMI-CPMAI™ Certification Training', '3 Days | AI PM', 'TRENDING', $home . 'courses/'],
            ['AI Automation for Project Managers', '2 Days | Practical', 'POPULAR', $home . 'courses/'],
        ]],
    ];
    ob_start(); ?>
    <div class="cp-mega" role="region" aria-label="Course Categories Mega Menu">
      <div class="cp-mega-left">
        <div class="cp-mega-kicker">Explore Categories</div>
        <?php $i = 0; foreach ($cats as $key => $c): ?>
          <button type="button" class="cp-mega-cat <?php echo $i === 0 ? 'active' : ''; ?>" data-mega-target="<?php echo esc_attr($key); ?>">
            <span><?php echo esc_html($c[0]); ?></span><?php echo cp_svg('chev-r'); ?>
          </button>
        <?php $i++; endforeach; ?>
        <a class="cp-mega-all" href="<?php echo esc_url($home . 'courses/'); ?>">View All Courses &rarr;</a>
      </div>

      <div class="cp-mega-mid">
        <?php $i = 0; foreach ($cats as $key => $c): ?>
          <div class="cp-mega-panel" data-mega-id="<?php echo esc_attr($key); ?>" style="display:<?php echo $i === 0 ? 'flex' : 'none'; ?>;flex-direction:column;height:100%;">
            <div class="cp-mega-mid-head">
              <div><h4><?php echo esc_html($c[0]); ?></h4><span><?php echo esc_html($c[1]); ?></span></div>
              <a href="<?php echo esc_url($home . 'courses/'); ?>">View all Courses &rarr;</a>
            </div>
            <div class="cp-mega-cards">
              <?php foreach ($c[2] as $item): ?>
                <a class="cp-mega-card" href="<?php echo esc_url($item[3]); ?>">
                  <div class="cp-mega-card-meta"><span><?php echo esc_html($item[1]); ?></span><span class="cp-mega-pill"><?php echo esc_html($item[2]); ?></span></div>
                  <strong><?php echo esc_html($item[0]); ?></strong>
                </a>
              <?php endforeach; ?>
            </div>
            <div class="cp-mega-foot">
              <span>&#10003; Real-Time Exam Simulator Included</span>
              <span>&#10003; Official Certificate on Completion</span>
            </div>
          </div>
        <?php $i++; endforeach; ?>
      </div>

      <div class="cp-mega-right">
        <div>
          <div class="cp-mega-kicker" style="padding:0 0 8px;">Accreditation Partners</div>
          <div class="cp-mega-partners">
            <div class="cp-mega-partner">PMI&reg;</div>
            <div class="cp-mega-partner">Scrum Alliance</div>
            <div class="cp-mega-partner">PeopleCert</div>
            <div class="cp-mega-partner">ICAgile</div>
          </div>
        </div>
        <div class="cp-mega-adv">
          <div class="cp-mega-kicker" style="padding:0 0 4px;">Learning Advantages</div>
          <ul>
            <li><?php echo cp_svg('check'); ?> 100% Exam Pass Support</li>
            <li><?php echo cp_svg('check'); ?> Live Interactive Batches</li>
            <li><?php echo cp_svg('check'); ?> Official Courseware &amp; Mocks</li>
            <li><?php echo cp_svg('check'); ?> 35 Contact Hours / PDUs</li>
          </ul>
        </div>
        <div class="cp-mega-trust">Trusted by 18,000+ certified alumni &bull; <strong>4.95/5</strong></div>
      </div>
    </div>
    <?php return ob_get_clean();
}

// -----------------------------------------------------------------------------
// 2. Shared Free Resources Shell
// -----------------------------------------------------------------------------
function cp_fr_shell_start($title, $sub, $active_key) {
    $home = home_url('/');
    $nav = [
        'eligibility' => ['PMP® Eligibility Check', 'free-resources/'],
        'application' => ['PMP® Application Guidance', 'free-resources/application/'],
        'renewal'     => ['PMP® Renewal (PDUs) Guide', 'free-resources/renewal/'],
        'success'     => ['PMP® Exam Success Guide', 'free-resources/success-guide/'],
        'resume'      => ['Resume & Job Assistance', 'free-resources/resume-job/'],
    ];
    cp_render_layout_start($title . ' — Certification Pilot', $sub, 'resources'); ?>
    <section class="cp-page-hero">
      <div class="cp-container">
        <div class="cp-breadcrumb"><a href="<?php echo esc_url($home); ?>">Home</a> / <a href="<?php echo esc_url($home . 'free-resources/'); ?>">Free Resources</a> / <span><?php echo esc_html($title); ?></span></div>
        <h1 class="cp-h1" style="margin-bottom:6px;">Free PMP&reg; <span class="cp-grad-text">Resources</span></h1>
        <p class="cp-lead">Everything you need to start, prepare, and succeed in your project management journey — completely free.</p>
      </div>
    </section>
    <section class="cp-section cp-section-soft" style="padding-top:36px;">
      <div class="cp-container cp-res-layout">
        <aside class="cp-sidebar">
          <strong style="display:block;font-size:13px;letter-spacing:0.06em;text-transform:uppercase;color:var(--muted);margin-bottom:10px;">PMP&reg; Resources</strong>
          <nav class="cp-res-nav">
            <?php foreach ($nav as $k => $n): ?>
              <a class="cp-res-link <?php echo $active_key === $k ? 'active' : ''; ?>" href="<?php echo esc_url($home . $n[1]); ?>"><?php echo esc_html($n[0]); ?></a>
            <?php endforeach; ?>
          </nav>
          <div style="margin-top:20px;padding:18px;border-radius:14px;background:var(--grad);color:#fff;">
            <span style="font-size:10.5px;font-weight:800;letter-spacing:0.08em;text-transform:uppercase;opacity:0.9;">Pass Guaranteed</span>
            <h4 style="margin:6px 0;font-size:16px;color:#fff;">Want Live Training?</h4>
            <p style="font-size:12.5px;opacity:0.92;margin:0 0 12px;">Get certified on your first attempt with our structured instructor-led program.</p>
            <a class="cp-btn cp-btn-ghost-light cp-btn-sm" style="width:100%;" href="<?php echo esc_url($home . 'courses/'); ?>">Explore Courses</a>
          </div>
        </aside>
        <div class="cp-card-box">
<?php }

function cp_fr_shell_end() {
    echo '</div></div></section>';
    cp_render_layout_end();
}

function cp_fr_faqs($items) {
    echo '<h3 class="cp-h3" style="margin-top:28px;">Frequently Asked Questions</h3><div class="cp-faq-list" style="max-width:none;margin-top:12px;">';
    foreach ($items as $qa) {
        echo '<div class="cp-faq-item"><button type="button" class="cp-faq-q"><span>' . esc_html($qa[0]) . '</span>' . cp_svg('chev-d') . '</button><div class="cp-faq-a">' . esc_html($qa[1]) . '</div></div>';
    }
    echo '</div>';
}

// -----------------------------------------------------------------------------
// 3. Five Free PMP® Resource Pages
// -----------------------------------------------------------------------------
function cp_page_free_resources() {
    cp_fr_shell_start('PMP Eligibility Check', 'Check your PMP® exam eligibility in under 2 minutes with Certification Pilot.', 'eligibility'); ?>
    <h2 class="cp-h2" style="font-size:26px;">Check Your PMP&reg; Eligibility</h2>
    <p class="cp-lead" style="margin-bottom:20px;">Find out if you qualify to apply for the PMP&reg; exam in under 2 minutes.</p>

    <div id="cpEligChecker" style="padding:24px;border-radius:16px;background:var(--grad-tint);border:1px solid var(--border);margin-bottom:28px;">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
        <span class="cp-eyebrow" style="margin:0;">Interactive Checker</span>
        <strong id="cpEligProgress" style="font-size:13px;color:var(--c1);">Step 1 of 3</strong>
      </div>
      <div data-elig-step="1">
        <p style="font-weight:700;color:var(--ink);margin:0 0 12px;">1. What is your highest level of completed education?</p>
        <div style="display:grid;gap:10px;margin-bottom:16px;">
          <label class="cp-radio-card"><input type="radio" name="elig_edu" value="bachelor" checked /><div><strong style="display:block;color:var(--ink);">Bachelor's Degree (4-year)</strong><span style="font-size:13px;color:var(--muted);">Or global equivalent university degree</span></div></label>
          <label class="cp-radio-card"><input type="radio" name="elig_edu" value="hs" /><div><strong style="display:block;color:var(--ink);">High School / Associate's Degree</strong><span style="font-size:13px;color:var(--muted);">Secondary diploma, associate's degree, or equivalent</span></div></label>
        </div>
        <button type="button" class="cp-btn cp-btn-primary cp-btn-sm" data-elig-next>Next &rarr;</button>
      </div>
      <div data-elig-step="2" style="display:none;">
        <p style="font-weight:700;color:var(--ink);margin:0 0 12px;">2. How many months of project leadership experience do you have (in the last 8 years)?</p>
        <div style="display:grid;gap:10px;margin-bottom:16px;">
          <label class="cp-radio-card"><input type="radio" name="elig_exp" value="under36" /><div><strong style="display:block;color:var(--ink);">Less than 36 months</strong><span style="font-size:13px;color:var(--muted);">Under 3 years leading projects</span></div></label>
          <label class="cp-radio-card"><input type="radio" name="elig_exp" value="36plus" checked /><div><strong style="display:block;color:var(--ink);">36 – 59 months (3–5 years)</strong><span style="font-size:13px;color:var(--muted);">Qualifies with a 4-year degree</span></div></label>
          <label class="cp-radio-card"><input type="radio" name="elig_exp" value="60plus" /><div><strong style="display:block;color:var(--ink);">60+ months (5+ years)</strong><span style="font-size:13px;color:var(--muted);">Qualifies with either degree tier</span></div></label>
        </div>
        <div style="display:flex;gap:8px;"><button type="button" class="cp-btn cp-btn-outline cp-btn-sm" data-elig-prev>&larr; Back</button><button type="button" class="cp-btn cp-btn-primary cp-btn-sm" data-elig-next>Next &rarr;</button></div>
      </div>
      <div data-elig-step="3" style="display:none;">
        <p style="font-weight:700;color:var(--ink);margin:0 0 12px;">3. Have you completed 35 contact hours of formal PM training (or hold an active CAPM&reg;)?</p>
        <div style="display:grid;gap:10px;margin-bottom:16px;">
          <label class="cp-radio-card"><input type="radio" name="elig_hrs" value="yes" checked /><div><strong style="display:block;color:var(--ink);">Yes, I have 35 hours or CAPM&reg;</strong></div></label>
          <label class="cp-radio-card"><input type="radio" name="elig_hrs" value="no" /><div><strong style="display:block;color:var(--ink);">Not yet — I need 35 contact hours</strong></div></label>
        </div>
        <div style="display:flex;gap:8px;"><button type="button" class="cp-btn cp-btn-outline cp-btn-sm" data-elig-prev>&larr; Back</button><button type="button" class="cp-btn cp-btn-primary cp-btn-sm" data-elig-next>Check Result &rarr;</button></div>
      </div>
      <div data-elig-step="4" style="display:none;">
        <div id="cpEligResult"></div>
        <button type="button" id="cpEligReset" class="cp-clear-btn" style="margin-top:12px;padding:0;">Start Over</button>
      </div>
    </div>

    <h3 class="cp-h3">PMP&reg; Eligibility Requirements at a Glance</h3>
    <div class="cp-table-wrap">
      <table class="cp-table">
        <thead><tr><th>Requirement</th><th>With Bachelor's Degree</th><th>With High School Diploma</th></tr></thead>
        <tbody>
          <tr><td>Education</td><td>4-year degree (or equivalent)</td><td>High school / associate's degree</td></tr>
          <tr><td>PM Experience</td><td><strong>36 months (3 years)</strong></td><td><strong>60 months (5 years)</strong></td></tr>
          <tr><td>Experience Type</td><td>Leading &amp; directing project tasks</td><td>Leading &amp; directing project tasks</td></tr>
          <tr><td>Experience Window</td><td>Within last 8 years</td><td>Within last 8 years</td></tr>
          <tr><td>Contact Hours</td><td>35 hours (waived with CAPM&reg;)</td><td>35 hours (waived with CAPM&reg;)</td></tr>
          <tr><td>Ethics Agreement</td><td>Agree to PMI Code of Ethics</td><td>Agree to PMI Code of Ethics</td></tr>
        </tbody>
      </table>
    </div>

    <h3 class="cp-h3" style="margin-top:24px;">What Qualifies as Project Management Experience?</h3>
    <div class="cp-dual-grid" style="margin:14px 0 24px;">
      <div style="padding:18px;border-radius:14px;border:1px solid var(--border);background:var(--grad-tint);">
        <h4 style="margin:0 0 10px;color:var(--c1);">&#10003; COUNTS</h4>
        <ul style="margin:0;padding-left:18px;font-size:13.5px;display:grid;gap:6px;">
          <li>Leading cross-functional project teams</li><li>Managing budgets, resources &amp; scope</li>
          <li>Directing execution &amp; scheduling</li><li>Managing stakeholders &amp; identifying risks</li>
          <li>Delivering end-to-end project outcomes</li>
        </ul>
      </div>
      <div style="padding:18px;border-radius:14px;border:1px solid var(--border);background:var(--bg-soft);">
        <h4 style="margin:0 0 10px;color:var(--ink);">&times; DOES NOT COUNT</h4>
        <ul style="margin:0;padding-left:18px;font-size:13.5px;display:grid;gap:6px;">
          <li>Individual contributor work with no leadership</li><li>Purely administrative / support duties</li>
          <li>Technical coding with no PM accountability</li><li>Experience older than 8 years</li>
          <li>Overlapping months (cannot double-count)</li>
        </ul>
      </div>
    </div>

    <div class="cp-metric-grid">
      <div class="cp-metric-card"><span>Exam Fee</span><strong>₹35,417</strong><span>Members / ₹56,250 Non</span></div>
      <div class="cp-metric-card"><span>Duration</span><strong>230 Mins</strong><span>180 Qs &bull; 2 Breaks</span></div>
      <div class="cp-metric-card"><span>Validity</span><strong>3 Years</strong><span>From passing date</span></div>
      <div class="cp-metric-card"><span>Renewal</span><strong>60 PDUs</strong><span>Every 3 years</span></div>
    </div>
    <?php cp_fr_faqs([
        ['Can I use volunteer experience for PMP eligibility?', 'Yes, if you led and directed project tasks within the past 8 years, volunteer projects qualify just like paid employment.'],
        ['Does my PMP experience need to be in a specific industry?', 'No. Project leadership across IT, construction, healthcare, finance, manufacturing, and marketing all qualify.'],
        ['What if I have an active CAPM® certification?', 'An active CAPM® automatically satisfies the 35 contact hours formal education requirement for PMP®.'],
        ['Can part-time project management experience count?', 'Yes, you can count the calendar months in which you led project deliverables (without double-counting overlapping months).'],
        ['How do I verify my project management hours?', 'You list a manager, sponsor, or colleague who can confirm your role only if randomly selected for a PMI audit.'],
    ]);
    cp_fr_shell_end();
}

function cp_page_fr_application() {
    cp_fr_shell_start('PMP Application Guidance', 'Step-by-step guide to completing your PMI PMP® application with zero confusion.', 'application'); ?>
    <h2 class="cp-h2" style="font-size:26px;">How to Apply for the PMP&reg; Exam</h2>
    <p class="cp-lead">A step-by-step guide to completing your PMI application with zero confusion.</p>
    <div class="cp-step-list">
      <?php foreach ([
          ['Create a PMI Account', 'Register on pmi.org. Pro tip: PMI membership costs ~₹13,667/yr and saves ₹20,833 on exam registration.'],
          ['Gather Your Documentation', 'Collect degree certificates, 35 contact-hour training details, and project summaries (client, role, budget, timeline, verifier contact).'],
          ['Fill in the Application Form', 'Enter education, training hours, and project history written with clear PM action verbs.'],
          ['Submit & Await Review', 'PMI reviews your application typically within 5 business days.'],
          ['Handle the Audit (If Selected)', 'About 5% of applications are randomly audited. You get 90 days to submit transcripts, training certificate, and verifier signatures.'],
          ['Schedule Your Exam', 'Your Eligibility ID is valid for 1 year. Book via Pearson VUE (test center or online proctored).'],
          ['Pay the Registration Fee', '₹35,417 for PMI Members / ₹56,250 Non-members. Up to 3 attempts are allowed within 1 year.'],
      ] as $i => $s): ?>
        <div class="cp-step-item"><span class="cp-step-num"><?php echo $i + 1; ?></span><div><h4><?php echo esc_html($s[0]); ?></h4><p><?php echo esc_html($s[1]); ?></p></div></div>
      <?php endforeach; ?>
    </div>
    <h3 class="cp-h3">Application Readiness Checklist</h3>
    <ul class="cp-check-list">
      <?php foreach (['Copy of degree certificate / educational credentials', 'Summarized project details (roles, timelines, outcomes)', '35 contact hours training certificate from an accredited provider', 'PMI account registration and login details', 'Sponsor/Manager contact information (in case of audit)'] as $c): ?>
        <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($c); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <h3 class="cp-h3">PMI Membership — Is It Worth It?</h3>
    <div class="cp-dual-grid" style="margin:14px 0;">
      <div style="padding:20px;border-radius:14px;border:1.5px solid var(--c1);background:var(--grad-tint);">
        <h4 style="margin:0 0 8px;color:var(--c1);">PMI Member (₹13,667/yr)</h4>
        <p style="margin:0;font-size:13.5px;">Exam Fee: <strong>₹35,417</strong> &bull; Renewal: ₹5,000<br>PMBOK&reg; Guide PDF: <strong>FREE</strong> &bull; Net Savings: <strong>₹26,333+</strong></p>
      </div>
      <div style="padding:20px;border-radius:14px;border:1px solid var(--border);background:var(--bg-soft);">
        <h4 style="margin:0 0 8px;color:var(--ink);">Non-Member</h4>
        <p style="margin:0;font-size:13.5px;">Exam Fee: <strong>₹56,250</strong> &bull; Renewal: ₹12,500<br>PMBOK&reg; Guide: Sold separately &bull; Paid Webinars</p>
      </div>
    </div>
    <?php cp_fr_faqs([
        ['How long does the PMP application take to complete?', 'If your project summaries are prepared in advance, completing the online form takes roughly 45–60 minutes.'],
        ['How many projects do I need to list?', 'As many as needed to reach 36 months (degree) or 60 months (diploma) of non-overlapping project leadership.'],
        ['What happens if I am audited?', 'An audit is random and routine. Simply submit your transcripts, 35-hour certificate, and signed experience forms within 90 days.'],
        ['Can I edit my application after submitting?', 'You can edit freely before submission, or during a draft save; once submitted, contact PMI support for updates.'],
        ['How long is my exam eligibility valid?', 'One full year from the date your application is approved.'],
    ]);
    cp_fr_shell_end();
}

function cp_page_fr_renewal() {
    cp_fr_shell_start('PMP Renewal (PDUs) Guide', 'Understand your 60 PDU renewal cycle, Talent Triangle, and CCRS reporting steps.', 'renewal'); ?>
    <h2 class="cp-h2" style="font-size:26px;">PMP&reg; Certification Renewal — PDU Guide</h2>
    <div class="cp-metric-grid">
      <div class="cp-metric-card"><span>Cycle Duration</span><strong>3 Years</strong><span>From passing date</span></div>
      <div class="cp-metric-card"><span>Total PDUs</span><strong>60 PDUs</strong><span>Per 3-year cycle</span></div>
      <div class="cp-metric-card"><span>Renewal Fee</span><strong>$100–$150</strong><span>$200 Non-members</span></div>
      <div class="cp-metric-card"><span>Suspension</span><strong>1 Year</strong><span>Lapse buffer period</span></div>
    </div>
    <h3 class="cp-h3">Understanding Your 60 PDU Requirement</h3>
    <div class="cp-dual-grid" style="margin:14px 0 22px;">
      <div style="padding:20px;border-radius:14px;border:1px solid var(--border);background:var(--grad-tint);">
        <h4 style="margin:0 0 8px;color:var(--c1);">EDUCATION (Min. 35 PDUs)</h4>
        <ul style="margin:0;padding-left:18px;font-size:13.5px;display:grid;gap:6px;">
          <li><strong>Ways of Working:</strong> Min. 8 PDUs</li><li><strong>Power Skills:</strong> Min. 8 PDUs</li>
          <li><strong>Business Acumen:</strong> Min. 8 PDUs</li><li><strong>Remaining 11 PDUs:</strong> Any Education category</li>
        </ul>
      </div>
      <div style="padding:20px;border-radius:14px;border:1px solid var(--border);background:var(--bg-soft);">
        <h4 style="margin:0 0 8px;color:var(--ink);">GIVING BACK (Max. 25 PDUs)</h4>
        <ul style="margin:0;padding-left:18px;font-size:13.5px;display:grid;gap:6px;">
          <li><strong>Working as Practitioner:</strong> Max. 8 PDUs</li><li><strong>Volunteering / Pro-bono:</strong> Up to 25 PDUs</li>
          <li><strong>Creating Content / Talks:</strong> Up to 25 PDUs</li><li><strong>Mentoring / Coaching:</strong> Up to 25 PDUs</li>
        </ul>
      </div>
    </div>
    <h3 class="cp-h3">The PMI Talent Triangle&reg;</h3>
    <div class="cp-values-grid" style="margin:14px 0 22px;">
      <div class="cp-value-card"><div><h3>Ways of Working</h3><p>Technical PM, predictive, agile &amp; hybrid methods.</p></div></div>
      <div class="cp-value-card"><div><h3>Power Skills</h3><p>Leadership, communication &amp; collaborative influence.</p></div></div>
      <div class="cp-value-card"><div><h3>Business Acumen</h3><p>Strategy, alignment &amp; organizational value delivery.</p></div></div>
    </div>
    <div style="padding:18px 20px;border-radius:14px;background:var(--grad);color:#fff;margin-bottom:20px;">
      <strong>PDU Carryover Rule:</strong> Carry forward up to <strong>20 PDUs</strong> earned in the final 12 months of your cycle into your next 3-year renewal period.
    </div>
    <?php cp_fr_faqs([
        ['Can I earn all 60 PDUs from Education alone?', 'Yes! Giving Back is optional — you can fulfill all 60 PDUs via qualifying Education activities.'],
        ['Do PDUs from Certification Pilot courses count?', 'Yes, qualifying training hours from Certification Pilot programs apply toward your continuing education PDUs.'],
        ['What happens if I miss the renewal deadline?', 'Your credential enters a 1-year suspended status during which you can still report PDUs to reinstate it.'],
        ['Can I use the same PDUs for multiple PMI certifications?', 'Yes, relevant PDUs can often be applied simultaneously across multiple active PMI credentials.'],
    ]);
    cp_fr_shell_end();
}

function cp_page_fr_success_guide() {
    cp_fr_shell_start('PMP Exam Success Guide', '12-week PMP® study plan, exam domains, 11 essential formulas, and exam day checklist.', 'success'); ?>
    <h2 class="cp-h2" style="font-size:26px;">PMP&reg; Exam Success Guide</h2>
    <div class="cp-metric-grid">
      <div class="cp-metric-card"><span>Total Questions</span><strong>180 Qs</strong><span>Multiple choice &amp; more</span></div>
      <div class="cp-metric-card"><span>Duration</span><strong>230 Mins</strong><span>3 hrs 50 min total</span></div>
      <div class="cp-metric-card"><span>Breaks</span><strong>2 Breaks</strong><span>10-min optional breaks</span></div>
      <div class="cp-metric-card"><span>Approach Mix</span><strong>50 / 50</strong><span>Agile / Predictive-Hybrid</span></div>
    </div>
    <h3 class="cp-h3">Exam Domains &amp; 12-Week Study Plan</h3>
    <div class="cp-values-grid" style="margin:14px 0 22px;">
      <div class="cp-value-card"><div><h3>People Domain — 33%</h3><p>Leading teams, conflict resolution &amp; stakeholder engagement.</p></div></div>
      <div class="cp-value-card"><div><h3>Process Domain — 41%</h3><p>Planning, executing, risk, quality &amp; hybrid delivery.</p></div></div>
      <div class="cp-value-card"><div><h3>Business Env — 26%</h3><p>Compliance, value delivery &amp; strategic alignment.</p></div></div>
    </div>
    <div class="cp-values-grid" style="margin-bottom:24px;">
      <?php foreach ([
          ['Weeks 1–2', 'PM Foundations & core terminology'],
          ['Weeks 3–4', 'People Domain & team leadership'],
          ['Weeks 5–6', 'Agile & Scrum Frameworks'],
          ['Weeks 7–8', 'Process Domain & integration'],
          ['Weeks 9–10', 'Hybrid models & 100 situational Qs/day'],
          ['Weeks 11–12', '3–5 full 180-Q mocks (target 75%+)'],
      ] as $wk): ?>
        <div class="cp-value-card"><div><h3 style="color:var(--c1);"><?php echo esc_html($wk[0]); ?></h3><p><?php echo esc_html($wk[1]); ?></p></div></div>
      <?php endforeach; ?>
    </div>
    <h3 class="cp-h3">Essential PMP&reg; Formulas to Memorize (11 Formulas)</h3>
    <div class="cp-table-wrap">
      <table class="cp-table">
        <thead><tr><th>Metric</th><th>Formula</th><th>Meaning</th></tr></thead>
        <tbody>
          <tr><td><strong>EV</strong></td><td>% Complete &times; BAC</td><td>Earned Value</td></tr>
          <tr><td><strong>CV</strong></td><td>EV &minus; AC</td><td>Cost Variance (&gt;0 under budget)</td></tr>
          <tr><td><strong>SV</strong></td><td>EV &minus; PV</td><td>Schedule Variance (&gt;0 ahead)</td></tr>
          <tr><td><strong>CPI</strong></td><td>EV / AC</td><td>Cost Performance Index (&gt;1 good)</td></tr>
          <tr><td><strong>SPI</strong></td><td>EV / PV</td><td>Schedule Performance Index (&gt;1 good)</td></tr>
          <tr><td><strong>EAC</strong></td><td>BAC / CPI</td><td>Estimate at Completion</td></tr>
          <tr><td><strong>ETC</strong></td><td>EAC &minus; AC</td><td>Estimate to Complete</td></tr>
          <tr><td><strong>TCPI</strong></td><td>(BAC &minus; EV) / (BAC &minus; AC)</td><td>To-Complete Performance Index</td></tr>
          <tr><td><strong>PERT Beta</strong></td><td>(O + 4M + P) / 6</td><td>Weighted estimate</td></tr>
          <tr><td><strong>PERT SD</strong></td><td>(P &minus; O) / 6</td><td>Standard deviation</td></tr>
          <tr><td><strong>Comm. Channels</strong></td><td>n(n &minus; 1) / 2</td><td>Total team channels</td></tr>
        </tbody>
      </table>
    </div>
    <h3 class="cp-h3" style="margin-top:22px;">Exam Day Checklist</h3>
    <ul class="cp-check-list">
      <?php foreach (['Sleep 7–8 hours and eat a balanced meal before the test', 'Log in / arrive 30 minutes early with 2 valid photo IDs', 'Keep phones, notes, and scratch paper away during proctored exams', 'Take both 10-minute breaks to stay sharp across all 180 questions', 'Flag tough situational questions and return calmly at the end'] as $d): ?>
        <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($d); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <?php cp_fr_shell_end();
}

function cp_page_fr_resume_job() {
    cp_fr_shell_start('Resume & Job Assistance', 'Upgrade your PM resume, benchmark salaries, and request placement support from Certification Pilot.', 'resume'); ?>
    <h2 class="cp-h2" style="font-size:26px;">Resume Update &amp; Job Assistance</h2>
    <h3 class="cp-h3" style="margin-top:18px;">PMI Action Verbs for Resume Bullets</h3>
    <div class="cp-chip-cloud">
      <?php foreach (['Led', 'Directed', 'Managed', 'Delivered', 'Coordinated', 'Facilitated', 'Executed', 'Monitored', 'Controlled', 'Initiated', 'Planned', 'Budgeted', 'Mitigated', 'Escalated', 'Implemented', 'Optimized', 'Streamlined', 'Negotiated'] as $v): ?>
        <span class="cp-verb-chip"><?php echo esc_html($v); ?></span>
      <?php endforeach; ?>
    </div>
    <h3 class="cp-h3" style="margin-top:24px;">Salary Benchmark (India)</h3>
    <div class="cp-table-wrap">
      <table class="cp-table">
        <thead><tr><th>Experience Level</th><th>Without PMP&reg;</th><th>With PMP&reg;</th><th>Avg. Increase</th></tr></thead>
        <tbody>
          <tr><td>0–3 years (Junior PM)</td><td>₹4,50,000</td><td><strong>₹6,20,000</strong></td><td>~37%</td></tr>
          <tr><td>4–7 years (Mid PM)</td><td>₹9,80,000</td><td><strong>₹13,50,000</strong></td><td>~38%</td></tr>
          <tr><td>8+ years (Senior PM)</td><td>₹16,50,000</td><td><strong>₹22,00,000</strong></td><td>~33%</td></tr>
        </tbody>
      </table>
    </div>
    <h3 class="cp-h3" style="margin-top:26px;">PMP&reg; Placement &amp; Job Assistance Form</h3>
    <form data-cp-ajax-form="cp_resume_submit" style="margin-top:14px;">
      <div class="cp-form-grid">
        <div class="cp-field"><label>Full Name *</label><input class="cp-input" name="name" required placeholder="e.g. John Smith" /></div>
        <div class="cp-field"><label>Email Address *</label><input class="cp-input" type="email" name="email" required placeholder="e.g. john@example.com" /></div>
      </div>
      <div class="cp-form-grid">
        <div class="cp-field"><label>Phone Number *</label><input class="cp-input" type="tel" name="phone" required placeholder="e.g. +91 9876543210" /></div>
        <div class="cp-field"><label>Current PMP Status</label>
          <select class="cp-select" name="pmp_status"><option>Interested in PMP Training</option><option>Preparing for PMP Exam</option><option>PMP Certified Professional</option></select>
        </div>
      </div>
      <div class="cp-field"><label>Short Cover Note / Message</label><textarea class="cp-textarea" name="message" rows="3" placeholder="Mention any target roles or career interests..."></textarea></div>
      <button type="submit" class="cp-btn cp-btn-primary">Submit Request <?php echo cp_svg('arrow'); ?></button>
      <div class="cp-alert-ok cp-form-status" style="display:none;"></div>
    </form>
    <?php cp_fr_shell_end();
}

// -----------------------------------------------------------------------------
// 4. Rich PM Career Hub (/careers)
// -----------------------------------------------------------------------------
function cp_page_careers() {
    $home = home_url('/');
    $jobs = [
        ['Senior Project Manager / IT Delivery Lead', 'Certification Pilot Enterprise Client Network', 'Bengaluru, India', '6–12 Years', 'Hybrid'],
        ['Agile Project Manager & Scrum Master', 'Global Agile Practice • Corporate Partner', 'Remote / All India', '4–8 Years', 'Remote'],
        ['Technical Project Manager (TPM)', 'Cloud & Digital Platform Services', 'Bengaluru / Remote', '5–10 Years', 'Remote'],
        ['Associate Project Manager / PMO Coordinator', 'Certification Pilot Enterprise PMO Practice', 'Bengaluru, India', '2–5 Years', 'Hybrid'],
        ['Senior Corporate Faculty — PMP® & PM', 'Certification Pilot Global Faculty Network', 'Remote (India / Global)', '8–15 Years', 'Remote'],
        ['Enterprise Agile Coach & Program Lead', 'Agile Transformation Practice', 'Mumbai, India', '10–16 Years', 'Hybrid'],
    ];
    cp_render_layout_start('PM Career Hub — Certification Pilot', 'Accelerate your project management journey with open PM roles, mentorship, and referral networks.', 'careers'); ?>
    <section class="cp-page-hero">
      <div class="cp-container" style="text-align:center;max-width:820px;">
        <span class="cp-eyebrow">Certification Pilot Global Ecosystem</span>
        <h1 class="cp-h1">Accelerate Your <span class="cp-grad-text">Project Management Journey</span></h1>
        <p class="cp-lead">Join 10,000+ professionals advancing into high-impact PM, Scrum, PMO, and leadership roles.</p>
        <div class="cp-hero-actions" style="justify-content:center;">
          <a href="#open-roles" class="cp-btn cp-btn-primary">Explore PM Openings <?php echo cp_svg('arrow'); ?></a>
          <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-outline">Talk to Career Mentor</a>
        </div>
      </div>
    </section>
    <section class="cp-stats">
      <div class="cp-container cp-stats-grid">
        <div><div class="cp-stat-num">10K+</div><div class="cp-stat-lbl">Professionals Advanced</div></div>
        <div><div class="cp-stat-num">500+</div><div class="cp-stat-lbl">Annual Hiring Referrals</div></div>
        <div><div class="cp-stat-num">2 Active</div><div class="cp-stat-lbl">Community Groups</div></div>
        <div><div class="cp-stat-num">4.9/5</div><div class="cp-stat-lbl">Mentorship Rating</div></div>
      </div>
    </section>
    <section class="cp-section cp-section-soft" id="open-roles">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Open Positions</span>
          <h2 class="cp-h2">Explore PM Roles &amp; <span class="cp-grad-text">Career Opportunities</span></h2>
        </div>
        <div class="cp-card-box" style="padding:18px;margin-bottom:24px;display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:12px;">
          <input id="cpJobSearch" class="cp-input" type="search" placeholder="Search by role, PMP, Scrum, city..." />
          <select id="cpJobMode" class="cp-select"><option value="All">All Work Modes</option><option value="Remote">Remote</option><option value="Hybrid">Hybrid</option></select>
          <select id="cpJobLoc" class="cp-select"><option value="All">All Locations</option><option value="Bengaluru">Bengaluru</option><option value="Mumbai">Mumbai</option><option value="Remote">Remote</option></select>
        </div>
        <strong id="cpJobCount" style="display:block;margin-bottom:14px;color:var(--ink);">Showing 6 open positions</strong>
        <div class="cp-dual-grid" id="cpJobsGrid">
          <?php foreach ($jobs as $j): ?>
            <div class="cp-job-card" data-mode="<?php echo esc_attr($j[4]); ?>" data-loc="<?php echo esc_attr($j[2]); ?>">
              <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;">
                <h3 class="cp-h3" style="margin:0;font-size:17px;"><?php echo esc_html($j[0]); ?></h3>
                <span class="cp-mega-pill"><?php echo esc_html($j[4]); ?></span>
              </div>
              <p style="margin:0;font-size:13px;color:var(--muted);"><?php echo esc_html($j[1]); ?></p>
              <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:12.5px;color:var(--ink);font-weight:600;">
                <span><?php echo esc_html($j[2]); ?></span><span>&bull; <?php echo esc_html($j[3]); ?></span>
              </div>
              <div style="margin-top:6px;"><a class="cp-btn cp-btn-primary cp-btn-sm" href="<?php echo esc_url($home . 'contact/'); ?>">Apply / Refer <?php echo cp_svg('arrow'); ?></a></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <section class="cp-section">
      <div class="cp-container">
        <div class="cp-section-head"><h2 class="cp-h2">How Certification Pilot Drives <span class="cp-grad-text">Career Advancement</span></h2></div>
        <div class="cp-values-grid">
          <?php foreach ([
              ['users', 'Direct Recruiter Referral Pipeline', 'Warm introductions to hiring managers at global MNCs.'],
              ['check-sq', 'PMP® Application & Audit Support', 'Step-by-step guidance from eligibility to exam approval.'],
              ['book', 'ATS-Optimized PM Resume Check', 'Action-verb framing aligned to PMI® & Fortune 500 standards.'],
              ['trend', 'Salary Negotiation Roadmaps', 'Benchmark data to maximize post-certification compensation.'],
              ['globe', 'Active Community Masterminds', 'Peer networking and interview prep circles worldwide.'],
              ['award', 'Corporate Trainer Pathway', 'Transition into high-impact global instruction and coaching.'],
          ] as $f): ?>
            <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg($f[0]); ?></div><div><h3><?php echo esc_html($f[1]); ?></h3><p><?php echo esc_html($f[2]); ?></p></div></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php cp_render_layout_end();
}

// -----------------------------------------------------------------------------
// 5. Four Scholarship / Discount Request Pages (15%, 20%, 25%, 30% OFF)
// -----------------------------------------------------------------------------
function cp_page_discount($key) {
    $map = [
        'alumni' => [
            'Alumni Loyalty Discount', '15% OFF',
            ['Completed at least one Certification Pilot training track.', 'Provide Certificate ID or invoice receipt of previous enrollment.', 'Non-transferable; valid for alumni members only.'],
            ['Complete the Discount Request Form below.', 'Upload your previous certificate or invoice receipt.', 'Receive your unique 15% OFF coupon code via email within 12 hours.'],
            'Previous Certificate / Invoice Receipt (PDF or Image) *',
        ],
        'students' => [
            'Academic Student Discount', '20% OFF',
            ['Currently enrolled in an accredited university, college, or high school.', 'Valid student photo ID card with active academic dates.', 'Applicable to standard certification and e-learning tracks.'],
            ['Fill out the Discount Request Form below.', 'Upload a photo/PDF scan of your active Student ID card.', 'Approved by our academic team & custom 20% OFF coupon emailed.'],
            'Valid Student ID Card / Enrollment Letter (PDF or Image) *',
        ],
        'unemployed' => [
            'Career Re-Entry Scholarship', '25% OFF',
            ['Currently unemployed, seeking employment, or transitioning careers.', 'Provide layoff notice, unemployment slip, or self-declaration letter.', 'Dedicated to acquiring PM, Agile, BA, or Quality credentials.'],
            ['Complete the Discount Request Form below.', 'Upload your resume + self-declaration letter or layoff notice.', 'Reviewed confidentially & custom 25% OFF voucher code emailed.'],
            'Layoff Notice / Unemployment Slip / Self-Declaration (PDF or Image) *',
        ],
        'veterans' => [
            'Military & Veterans Discount', '30% OFF',
            ['Active-duty military, veterans, national guard, reserves, or direct dependents.', 'Provide military ID card, discharge certificate (DD-214), or service proof.', 'Applicable globally across live online and classroom formats.'],
            ['Fill out the Discount Request Form below.', 'Upload military ID, veteran card, or service declaration.', 'Verified by our coordinators & custom 30% OFF voucher dispatched.'],
            'Military ID / Veteran Card / DD-214 / Service Proof (PDF or Image) *',
        ],
    ];
    $d = $map[$key];
    $home = home_url('/');
    cp_render_layout_start($d[0] . ' — Certification Pilot', 'Empowering career transitions with ' . $d[0] . ' (' . $d[1] . ').', 'discounts'); ?>
    <section class="cp-page-hero">
      <div class="cp-container" style="text-align:center;max-width:780px;">
        <span class="cp-eyebrow">Special Scholarship</span>
        <h1 class="cp-h1"><?php echo esc_html($d[0]); ?></h1>
        <div class="cp-discount-hero-val"><?php echo esc_html($d[1]); ?></div>
        <p class="cp-lead">Applicable globally across all major Certification Pilot certification tracks.</p>
      </div>
    </section>
    <section class="cp-section cp-section-soft" style="padding-top:38px;">
      <div class="cp-container cp-contact-grid">
        <div class="cp-card-box">
          <h3 class="cp-h3">Eligibility Criteria</h3>
          <ul class="cp-check-list">
            <?php foreach ($d[2] as $el): ?>
              <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($el); ?></span></li>
            <?php endforeach; ?>
          </ul>
          <h3 class="cp-h3" style="margin-top:26px;">How to Apply</h3>
          <div class="cp-step-list">
            <?php foreach ($d[3] as $i => $st): ?>
              <div class="cp-step-item"><span class="cp-step-num"><?php echo $i + 1; ?></span><div><p style="color:var(--ink);font-weight:600;margin:0;"><?php echo esc_html($st); ?></p></div></div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="cp-card-box">
          <h3 class="cp-h3">Discount Request Form</h3>
          <form data-cp-ajax-form="cp_discount_submit" enctype="multipart/form-data">
            <input type="hidden" name="discount_type" value="<?php echo esc_attr($d[0] . ' (' . $d[1] . ')'); ?>" />
            <div class="cp-field"><label>Full Name *</label><input class="cp-input" name="name" required placeholder="John Doe" /></div>
            <div class="cp-form-grid">
              <div class="cp-field"><label>Email Address *</label><input class="cp-input" type="email" name="email" required placeholder="john@company.com" /></div>
              <div class="cp-field"><label>Phone Number *</label><input class="cp-input" type="tel" name="phone" required placeholder="+91 98765 43210" /></div>
            </div>
            <div class="cp-field"><label>Select Course *</label>
              <select class="cp-select" name="course" required>
                <option value="">Choose a course...</option>
                <option>PMP® Certification Training</option><option>PMP® Certification – E-Learning</option>
                <option>CAPM® Certification Training</option><option>PRINCE2® Foundation Certification</option>
                <option>Lean Six Sigma Green Belt</option><option>Lean Six Sigma Black Belt</option>
                <option>CBAP® Certification Training</option><option>Agile Certified Practitioner (PMI-ACP®)</option>
                <option>Digital Marketing Certification Training</option>
              </select>
            </div>
            <div class="cp-field"><label><?php echo esc_html($d[4]); ?></label><input class="cp-input" type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png" required /></div>
            <div class="cp-field"><label>Additional Message (Optional)</label><textarea class="cp-textarea" name="message" rows="3" placeholder="Provide additional details or class schedule preferences..."></textarea></div>
            <button type="submit" class="cp-btn cp-btn-primary" style="width:100%;">Submit Application <?php echo cp_svg('arrow'); ?></button>
            <div class="cp-alert-ok cp-form-status" style="display:none;"></div>
          </form>
        </div>
      </div>
    </section>
    <?php cp_render_layout_end();
}
