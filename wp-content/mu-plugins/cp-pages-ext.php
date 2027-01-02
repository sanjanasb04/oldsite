<?php
/**
 * Extended Certification Pilot Pages:
 * - Free PMP® Resources Suite (5 full pages + mock/practice test tabs)
 * - PM Career Hub (/careers/) with live job filter
 * - Special Discount / Scholarship pages (15% Alumni, 20% Students, 25% Unemployed, 30% Veterans)
 * - AJAX handler for Discount & Placement forms
 */

if (!defined('ABSPATH')) {
    exit;
}

// AJAX handler for discount scholarship & placement forms (handles optional file attachment metadata)
add_action('wp_ajax_cp_form_submit', 'cp_handle_generic_form_submit');
add_action('wp_ajax_nopriv_cp_form_submit', 'cp_handle_generic_form_submit');
function cp_handle_generic_form_submit() {
    $type    = sanitize_text_field($_POST['form_type'] ?? 'Application');
    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $course  = sanitize_text_field($_POST['course'] ?? '');
    $status  = sanitize_text_field($_POST['status'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if ($name && $email) {
        $body = "Type: $type\nName: $name\nEmail: $email\nPhone: $phone\nCourse/Track: $course\nStatus: $status\n\nNotes:\n$message";
        $attachments = [];
        if (!empty($_FILES['proof']['tmp_name']) && is_uploaded_file($_FILES['proof']['tmp_name']) && $_FILES['proof']['size'] <= 5242880) {
            $attachments[] = $_FILES['proof']['tmp_name'];
        }
        @wp_mail('info@certificationpilot.com', "[$type] $name — Certification Pilot", $body, ['Reply-To: ' . $email], $attachments);
    }
    wp_send_json(['ok' => true, 'message' => 'Thank you, ' . ($name ?: 'applicant') . '! Our team will review your ' . strtolower($type) . ' and reply via email within 12 hours.']);
}

// -----------------------------------------------------------------------------
// Shared Free Resources Shell (7-Tab Sidebar + Promo Card)
// -----------------------------------------------------------------------------
function cp_res_shell_start($title, $desc, $active_tab) {
    $home = home_url('/');
    $tabs = [
        ['elig',     'free-resources/',               'target',   'PMP® Eligibility Check'],
        ['app',      'free-resources/application/',   'check-sq', 'PMP® Application Guidance'],
        ['renewal',  'free-resources/renewal/',       'clock',    'PMP® Renewal (PDUs)'],
        ['guide',    'free-resources/success-guide/', 'book',     'PMP® Exam Success Guide'],
        ['mock',     'free-resources/mock-test/',     'zap',      'Free PMP® Mock Test'],
        ['practice', 'free-resources/practice-test/', 'layers',   'Free PMP® Practice Test'],
        ['resume',   'free-resources/resume-job/',    'briefcase','Resume & Job Assistance'],
    ];
    cp_render_layout_start($title . ' — Certification Pilot', $desc, 'resources'); ?>
    <section class="cp-page-hero">
      <div class="cp-container">
        <div class="cp-breadcrumb"><a href="<?php echo esc_url($home); ?>">Home</a> / <a href="<?php echo esc_url($home . 'free-resources/'); ?>">Free Resources</a> / <span><?php echo esc_html($title); ?></span></div>
        <h1 class="cp-h1" style="margin-bottom:6px;">Free <span class="cp-grad-text">PMP&reg; Resources</span></h1>
        <p class="cp-lead">Everything you need to start, prepare, and succeed in your project management journey &mdash; completely free.</p>
      </div>
    </section>
    <section class="cp-section cp-section-soft" style="padding-top:34px;">
      <div class="cp-container cp-res-layout">
        <aside class="cp-res-sidebar">
          <nav class="cp-res-nav" aria-label="Free Resources Navigation">
            <?php foreach ($tabs as $t): ?>
              <a class="cp-res-link <?php echo $active_tab === $t[0] ? 'active' : ''; ?>" href="<?php echo esc_url($home . $t[1]); ?>">
                <?php echo cp_svg($t[2]); ?> <span><?php echo esc_html($t[3]); ?></span>
              </a>
            <?php endforeach; ?>
          </nav>
          <div class="cp-res-promo">
            <span class="cp-eyebrow" style="background:rgba(255,255,255,0.16);color:#fff;border-color:rgba(255,255,255,0.35);">Want Live Training?</span>
            <h3>Pass Guaranteed</h3>
            <p>Join our 100% money-back pass guarantee instructor-led PMP&reg; cohort.</p>
            <a href="<?php echo esc_url($home . 'courses/'); ?>" class="cp-btn cp-btn-ghost-light cp-btn-sm" style="width:100%;">Explore Courses <?php echo cp_svg('arrow'); ?></a>
          </div>
        </aside>
        <div class="cp-res-main">
<?php }

function cp_res_shell_end() {
    echo '</div></div></section>';
    cp_render_layout_end();
}

function cp_render_faqs_block($items) { ?>
    <div class="cp-faq-list" style="margin-top:16px;max-width:none;">
      <?php foreach ($items as $qa): ?>
        <div class="cp-faq-item">
          <button type="button" class="cp-faq-q"><span><?php echo esc_html($qa[0]); ?></span><?php echo cp_svg('chev-d'); ?></button>
          <div class="cp-faq-a"><?php echo esc_html($qa[1]); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
<?php }

// -----------------------------------------------------------------------------
// 1. /free-resources/ — PMP® Eligibility Check
// -----------------------------------------------------------------------------
function cp_page_res_eligibility() {
    cp_res_shell_start('PMP® Eligibility Check', 'Check your PMP certification eligibility in 3 quick steps.', 'elig'); ?>
    <div class="cp-res-card">
      <h2 class="cp-h2" style="font-size:26px;">Check Your PMP&reg; Eligibility</h2>
      <p class="cp-lead" style="margin-bottom:22px;">Answer 3 quick questions to find out if you qualify to sit for the PMI&reg; PMP&reg; exam right now.</p>

      <div class="cp-checker" id="cpEligChecker">
        <div class="cp-checker-step active" data-step="1">
          <span class="cp-eyebrow">Step 1 of 3</span>
          <h3 class="cp-h3">What is your highest completed education?</h3>
          <div class="cp-choice-grid">
            <button type="button" class="cp-choice-btn" data-edu="degree"><strong>Bachelor&rsquo;s Degree (4-year)</strong><span>Or global equivalent &mdash; requires 36 months PM experience</span></button>
            <button type="button" class="cp-choice-btn" data-edu="diploma"><strong>High School / Associate&rsquo;s Degree</strong><span>Or equivalent diploma &mdash; requires 60 months PM experience</span></button>
          </div>
        </div>
        <div class="cp-checker-step" data-step="2" style="display:none;">
          <span class="cp-eyebrow">Step 2 of 3</span>
          <h3 class="cp-h3">How many months of project leadership experience do you have (in the last 8 years)?</h3>
          <input type="number" id="cpEligMonths" class="cp-input" min="0" max="300" value="36" style="max-width:220px;margin:10px 0 16px;" />
          <div style="display:flex;gap:10px;">
            <button type="button" class="cp-btn cp-btn-outline cp-btn-sm" data-step-go="1">&larr; Back</button>
            <button type="button" class="cp-btn cp-btn-primary cp-btn-sm" data-step-go="3">Next &rarr;</button>
          </div>
        </div>
        <div class="cp-checker-step" data-step="3" style="display:none;">
          <span class="cp-eyebrow">Step 3 of 3</span>
          <h3 class="cp-h3">Have you completed 35 hours of formal PM education (or hold an active CAPM&reg;)?</h3>
          <div class="cp-choice-grid">
            <button type="button" class="cp-choice-btn" data-hours="yes"><strong>Yes, completed 35 hrs / CAPM&reg;</strong><span>Ready to apply</span></button>
            <button type="button" class="cp-choice-btn" data-hours="no"><strong>Not yet</strong><span>Need 35 contact hours</span></button>
          </div>
          <button type="button" class="cp-btn cp-btn-outline cp-btn-sm" style="margin-top:12px;" data-step-go="2">&larr; Back</button>
        </div>
        <div id="cpEligResult" style="display:none;margin-top:18px;"></div>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">PMP&reg; Eligibility Requirements at a Glance</h3>
      <div class="cp-table-wrap">
        <table class="cp-table">
          <thead><tr><th>Requirement</th><th>With 4-Year Bachelor&rsquo;s Degree</th><th>With High School / Associate&rsquo;s</th></tr></thead>
          <tbody>
            <tr><td><strong>PM Experience (last 8 yrs)</strong></td><td>36 months (3 years)</td><td>60 months (5 years)</td></tr>
            <tr><td><strong>PM Education</strong></td><td>35 contact hours (exempt w/ CAPM&reg;)</td><td>35 contact hours (exempt w/ CAPM&reg;)</td></tr>
            <tr><td><strong>Ethics Commitment</strong></td><td>PMI&reg; Code of Ethics</td><td>PMI&reg; Code of Ethics</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cp-dual-grid">
      <div class="cp-res-card" style="margin:0;">
        <h3 class="cp-h3" style="color:var(--c1);">&#10003; What Counts as Experience</h3>
        <ul class="cp-check-list">
          <?php foreach (['Leading cross-functional teams', 'Managing budgets, resources & scope', 'Directing execution & scheduling', 'Stakeholder & risk management', 'End-to-end project delivery'] as $ok): ?>
            <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($ok); ?></span></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="cp-res-card" style="margin:0;">
        <h3 class="cp-h3">&times; What Does NOT Count</h3>
        <ul class="cp-simple-list">
          <li>Individual contributor work only</li>
          <li>Purely administrative or support roles</li>
          <li>Technical/dev tasks with no leadership</li>
          <li>Experience older than 8 years</li>
          <li>Overlapping project timelines counted twice</li>
        </ul>
      </div>
    </div>

    <div class="cp-metric-grid">
      <div class="cp-metric-card"><strong data-inr="35417">₹35,417</strong><span>Exam Fee (PMI&reg; Members)</span></div>
      <div class="cp-metric-card"><strong>230 Mins</strong><span>180 Questions &bull; 2 Breaks</span></div>
      <div class="cp-metric-card"><strong>3 Years</strong><span>Certification Validity</span></div>
      <div class="cp-metric-card"><strong>60 PDUs</strong><span>Renewal Every 3 Years</span></div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Frequently Asked Questions</h3>
      <?php cp_render_faqs_block([
          ['Does volunteer project experience count?', 'Yes &mdash; if you led deliverables, teams, or scope in a non-overlapping timeframe within the last 8 years.'],
          ['Do I need to work in a specific industry?', 'No. PMI welcomes project leaders from IT, construction, healthcare, finance, operations, marketing, and more.'],
          ['How does CAPM&reg; help with PMP&reg;?', 'An active CAPM&reg; certification satisfies the 35-hour formal project management education requirement automatically.'],
          ['Does part-time PM experience count?', 'Yes, provided you accurately document total non-overlapping months spent leading project tasks.'],
          ['How are my project hours verified?', 'If randomly selected for a PMI&reg; audit, a manager, sponsor, or colleague verifies your submitted project summary.'],
      ]); ?>
    </div>
<?php cp_res_shell_end(); }

// -----------------------------------------------------------------------------
// 2. /free-resources/application/ — PMP® Application Guidance
// -----------------------------------------------------------------------------
function cp_page_res_application() {
    cp_res_shell_start('PMP® Application Guidance', 'Step-by-step guide to completing and submitting your PMI PMP application without audit delays.', 'app'); ?>
    <div class="cp-res-card">
      <h2 class="cp-h2" style="font-size:26px;">How to Apply for the PMP&reg; Exam</h2>
      <p class="cp-lead" style="margin-bottom:20px;">Follow this 7-step application lifecycle to get approved quickly and save significantly on exam fees.</p>
      <div class="cp-steps">
        <?php foreach ([
            ['1', 'Create a PMI&reg; Account', 'Joining PMI (₹13,667/yr) saves ₹20,833 on your exam fee alone.'],
            ['2', 'Gather Your Documentation', 'Collect education certificates, project dates, summaries, and manager/verifier contact details.'],
            ['3', 'Fill in the Application Form', 'Document academic history, 35 contact hours, and leadership-focused project descriptions.'],
            ['4', 'Submit &amp; Await Review', 'PMI typically reviews applications within 5 business days.'],
            ['5', 'Handle the Audit (If Selected)', '~5% of applications are randomly audited; you get 90 days to submit transcripts and signatures.'],
            ['6', 'Schedule Your Exam', 'Receive a 1-year Eligibility ID and book via Pearson VUE (test center or online proctored).'],
            ['7', 'Pay the Registration Fee', '₹35,417 (Members) / ₹56,250 (Non-members) &mdash; includes up to 3 attempts within your 1-year window.'],
        ] as $st): ?>
          <div class="cp-step-row"><span class="cp-step-num"><?php echo $st[0]; ?></span><div><strong><?php echo $st[1]; ?></strong><p><?php echo $st[2]; ?></p></div></div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Application Readiness Checklist</h3>
      <p style="font-size:13.5px;color:var(--muted);margin:0 0 12px;">Click items as you prepare them:</p>
      <div class="cp-checklist-interactive">
        <?php foreach (['Scanned copy of degree / diploma certificate', 'Summary of project titles, dates & team roles (36 or 60 months)', '35-hour formal PM training certificate', 'Active PMI.org login credentials', 'Manager / sponsor email & phone for audit verification'] as $ci): ?>
          <label class="cp-check-toggle"><input type="checkbox" /><span><?php echo esc_html($ci); ?></span></label>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="cp-dual-grid">
      <div class="cp-res-card" style="margin:0;">
        <h3 class="cp-h3" style="color:var(--c1);">&#10003; Approved Writing Style</h3>
        <p style="font-size:13.5px;color:var(--text);">"Led a 12-member cross-functional team to deliver a cloud ERP rollout on budget. Developed the charter (Initiating), WBS &amp; risk register (Planning), managed sprints &amp; vendors (Executing), tracked CPI/SPI KPIs (Monitoring &amp; Controlling), and conducted lessons learned sign-off (Closing)."</p>
      </div>
      <div class="cp-res-card" style="margin:0;">
        <h3 class="cp-h3">&times; Weak Style (Avoid)</h3>
        <p style="font-size:13.5px;color:var(--muted);">"Worked as a developer on an ERP project and attended weekly meetings. Helped the manager finish reports and fixed bugs before release."</p>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">PMI&reg; Membership &mdash; Is It Worth It?</h3>
      <div class="cp-table-wrap">
        <table class="cp-table">
          <thead><tr><th>Item</th><th>PMI&reg; Member (₹13,667/yr)</th><th>Non-Member</th></tr></thead>
          <tbody>
            <tr><td>Exam Fee</td><td><strong>₹35,417</strong></td><td>₹56,250</td></tr>
            <tr><td>Renewal Fee (every 3 yrs)</td><td><strong>₹5,000</strong></td><td>₹12,500</td></tr>
            <tr><td>PMBOK&reg; PDF &amp; Webinars</td><td><strong>Included Free</strong></td><td>Paid separately</td></tr>
          </tbody>
        </table>
      </div>
      <div class="cp-alert-ok" style="margin-top:14px;">Net savings with PMI&reg; Membership: <strong>₹26,333+</strong> across exam, renewal &amp; official resources.</div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Frequently Asked Questions</h3>
      <?php cp_render_faqs_block([
          ['How long does it take to fill out the application?', 'Most applicants complete it in 45–90 minutes if project descriptions are drafted beforehand.'],
          ['How many projects can I list?', 'You can list as many non-overlapping projects as needed to reach 36 or 60 total months.'],
          ['What happens during a PMI audit?', 'PMI asks for copies of your degree, 35-hr certificate, and signed verification from project contacts.'],
          ['Can I edit my application after submitting?', 'No, once submitted it enters review. Make sure dates and contact emails are accurate beforehand.'],
          ['How long is my exam eligibility valid?', 'You have 1 full year from approval date to schedule and take up to 3 attempts.'],
      ]); ?>
    </div>
<?php cp_res_shell_end(); }

// -----------------------------------------------------------------------------
// 3. /free-resources/renewal/ — PMP® Renewal & PDU Guide
// -----------------------------------------------------------------------------
function cp_page_res_renewal() {
    cp_res_shell_start('PMP® Renewal (PDUs) Guidance', 'Complete guide to earning 60 PDUs and maintaining your PMP certification.', 'renewal'); ?>
    <div class="cp-res-card">
      <h2 class="cp-h2" style="font-size:26px;">PMP&reg; Certification Renewal &mdash; PDU Guide</h2>
      <p class="cp-lead">Keep your credential active by earning and reporting 60 Professional Development Units (PDUs) every 3 years.</p>
    </div>

    <div class="cp-metric-grid">
      <div class="cp-metric-card"><strong>3 Years</strong><span>Cycle Duration</span></div>
      <div class="cp-metric-card"><strong>60 PDUs</strong><span>Required per Cycle</span></div>
      <div class="cp-metric-card"><strong>$100–$150</strong><span>Members ($200 Non-members)</span></div>
      <div class="cp-metric-card"><strong>1 Year</strong><span>Suspension Buffer</span></div>
    </div>

    <div class="cp-dual-grid">
      <div class="cp-res-card" style="margin:0;">
        <h3 class="cp-h3">Education (Min. 35 PDUs)</h3>
        <ul class="cp-check-list">
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Ways of Working:</strong> Min. 8 PDUs</span></li>
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Power Skills:</strong> Min. 8 PDUs</span></li>
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Business Acumen:</strong> Min. 8 PDUs</span></li>
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Remaining 11 PDUs:</strong> Any Education category</span></li>
        </ul>
      </div>
      <div class="cp-res-card" style="margin:0;">
        <h3 class="cp-h3">Giving Back (Max. 25 PDUs)</h3>
        <ul class="cp-check-list">
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Working as PM Practitioner:</strong> Max. 8 PDUs</span></li>
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Volunteering / Pro-bono:</strong> Up to 25 PDUs</span></li>
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Creating Content / Talks:</strong> Up to 25 PDUs</span></li>
          <li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><strong>Mentoring / Coaching:</strong> Up to 25 PDUs</span></li>
        </ul>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">The PMI Talent Triangle&reg;</h3>
      <div class="cp-values-grid" style="margin-top:12px;">
        <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg('layers'); ?></div><div><h3>Ways of Working</h3><p>Predictive, Agile, Hybrid &amp; technical delivery methods.</p></div></div>
        <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg('users'); ?></div><div><h3>Power Skills</h3><p>Leadership, communication, empathy &amp; negotiation.</p></div></div>
        <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg('trend'); ?></div><div><h3>Business Acumen</h3><p>Strategy, finance, value delivery &amp; industry alignment.</p></div></div>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">How to Report PDUs in CCRS (7 Steps)</h3>
      <div class="cp-steps">
        <?php foreach ([
            ['1', 'Log in to PMI.org', 'Open your certification dashboard.'],
            ['2', 'Launch CCRS', 'Click "Report PDUs" inside the Continuing Certification Requirements System.'],
            ['3', 'Select Activity Type', 'Choose Course/Training, Webinar, Volunteering, or Work as a Practitioner.'],
            ['4', 'Enter Activity Details', 'Add provider name, course title, completion date, and description.'],
            ['5', 'Assign Talent Triangle&reg; Split', 'Allocate hours across Ways of Working, Power Skills, and Business Acumen.'],
            ['6', 'Submit for Approval', 'Most PDU submissions are verified within 24–48 hours.'],
            ['7', 'Complete Renewal', 'Once you reach 60 PDUs, pay the renewal fee to extend 3 more years.'],
        ] as $st): ?>
          <div class="cp-step-row"><span class="cp-step-num"><?php echo $st[0]; ?></span><div><strong><?php echo $st[1]; ?></strong><p><?php echo $st[2]; ?></p></div></div>
        <?php endforeach; ?>
      </div>
      <div class="cp-alert-ok" style="margin-top:14px;"><strong>Carryover Rule:</strong> Up to <strong>20 PDUs</strong> earned in the final 12 months of your cycle roll over into your next cycle.</div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Frequently Asked Questions</h3>
      <?php cp_render_faqs_block([
          ['Can I earn all 60 PDUs through Education alone?', 'Yes! Giving Back is optional; you may earn up to all 60 PDUs through Education activities.'],
          ['Do Certification Pilot courses count toward PDUs?', 'Yes &mdash; every eligible hour of live or self-paced PM education counts as 1 PDU.'],
          ['What if I miss my renewal deadline?', 'You enter a 1-year suspension window during which you can still earn PDUs and renew.'],
          ['Can I share PDUs across multiple PMI credentials?', 'Yes, relevant courses can apply across PMP®, PMI-ACP®, PgMP®, and PMI-RMP® simultaneously.'],
      ]); ?>
    </div>
<?php cp_res_shell_end(); }

// -----------------------------------------------------------------------------
// 4. /free-resources/success-guide/ — PMP® Exam Success Guide
// -----------------------------------------------------------------------------
function cp_page_res_guide() {
    $home = home_url('/');
    cp_res_shell_start('PMP® Exam Success Guide', '12-week study plan, exam domains, 11 essential formulas, and exam day checklist.', 'guide'); ?>
    <div class="cp-res-card">
      <h2 class="cp-h2" style="font-size:26px;">PMP&reg; Exam Success Guide</h2>
      <p class="cp-lead">Your structured blueprint to clear the 180-question PMP&reg; exam on your very first attempt.</p>
    </div>

    <div class="cp-metric-grid">
      <div class="cp-metric-card"><strong>180</strong><span>Total Questions</span></div>
      <div class="cp-metric-card"><strong>230 Mins</strong><span>3 hrs 50 mins Total</span></div>
      <div class="cp-metric-card"><strong>2 Breaks</strong><span>10-min Optional Breaks</span></div>
      <div class="cp-metric-card"><strong>50 / 50</strong><span>Agile vs Predictive/Hybrid</span></div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">What the PMP&reg; Exam Tests</h3>
      <div class="cp-values-grid" style="margin-top:12px;">
        <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg('users'); ?></div><div><h3>People Domain &mdash; 33%</h3><p>Team leadership, conflict, coaching, emotional intelligence &amp; empowerment.</p></div></div>
        <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg('layers'); ?></div><div><h3>Process Domain &mdash; 41%</h3><p>Scope, schedule, budget, quality, risk, procurement &amp; agile execution.</p></div></div>
        <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg('trend'); ?></div><div><h3>Business Environment &mdash; 26%</h3><p>Compliance, benefits realization, strategy &amp; organizational change.</p></div></div>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Recommended 12-Week Study Plan</h3>
      <div class="cp-table-wrap">
        <table class="cp-table">
          <thead><tr><th>Weeks</th><th>Focus Area</th><th>Goal</th></tr></thead>
          <tbody>
            <tr><td><strong>Weeks 1–2</strong></td><td>Foundations</td><td>Complete 35-hr course core &amp; PMI mindset.</td></tr>
            <tr><td><strong>Weeks 3–4</strong></td><td>People Domain</td><td>Master servant leadership, conflict &amp; team performance.</td></tr>
            <tr><td><strong>Weeks 5–6</strong></td><td>Agile &amp; Scrum</td><td>Sprint ceremonies, backlogs, velocity &amp; hybrid tailoring.</td></tr>
            <tr><td><strong>Weeks 7–8</strong></td><td>Process Domain</td><td>EVM formulas, risk responses, quality &amp; procurement.</td></tr>
            <tr><td><strong>Weeks 9–10</strong></td><td>Integration &amp; Hybrid</td><td>Practice 100 scenario questions daily &amp; review weak areas.</td></tr>
            <tr><td><strong>Weeks 11–12</strong></td><td>Full Mock Exams</td><td>Take 3–5 timed 180-question mocks targeting <strong>75%+</strong>.</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">11 Essential PMP&reg; Formulas to Memorize</h3>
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
            <tr><td><strong>PERT Estimate</strong></td><td>(O + 4M + P) / 6</td><td>Beta weighted duration estimate</td></tr>
            <tr><td><strong>PERT Std Dev</strong></td><td>(P &minus; O) / 6</td><td>Estimate uncertainty</td></tr>
            <tr><td><strong>Comm. Channels</strong></td><td>n(n &minus; 1) / 2</td><td>Stakeholder communication paths</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cp-banner" style="padding:34px;">
      <div><h2 style="font-size:24px;">Ready to Test Your Knowledge?</h2><p style="margin:0;opacity:0.9;">Practice with timed scenario questions built on the latest exam blueprint.</p></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
        <a href="<?php echo esc_url($home . 'free-resources/mock-test/'); ?>" class="cp-btn cp-btn-ghost-light cp-btn-sm">Take Free Mock Test</a>
        <a href="<?php echo esc_url($home . 'free-resources/practice-test/'); ?>" class="cp-btn cp-btn-outline cp-btn-sm">Start Practice Exam</a>
      </div>
    </div>
<?php cp_res_shell_end(); }

// -----------------------------------------------------------------------------
// 5. /free-resources/resume-job/ — Resume Update & Job Assistance
// -----------------------------------------------------------------------------
function cp_page_res_resume() {
    $verbs = ['Led', 'Directed', 'Managed', 'Delivered', 'Orchestrated', 'Spearheaded', 'Accelerated', 'Optimized', 'Negotiated', 'Mitigated', 'Standardized', 'Transformed', 'Streamlined', 'Aligned', 'Executed', 'Governed', 'Mentored', 'Championed'];
    cp_res_shell_start('Resume & Job Assistance', 'Upgrade your PM resume, benchmark salaries, and request placement support.', 'resume'); ?>
    <div class="cp-res-card">
      <h2 class="cp-h2" style="font-size:26px;">Resume Update &amp; Job Assistance</h2>
      <p class="cp-lead">Translate your PMP&reg; credential into interviews, leadership roles, and measurable compensation growth.</p>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">How PMP&reg; Upgrades Your Resume</h3>
      <div class="cp-table-wrap">
        <table class="cp-table">
          <thead><tr><th>Before PMP&reg;</th><th>After PMP&reg;</th></tr></thead>
          <tbody>
            <tr><td>"Handled team tasks and meetings"</td><td>"Directed 12-person cross-functional team to deliver $1.2M initiative 3 weeks early"</td></tr>
            <tr><td>"Managed budgets"</td><td>"Governed ₹85L annual program budget with 1.08 CPI variance control"</td></tr>
            <tr><td>"Resolved project issues"</td><td>"Mitigated 18+ critical delivery risks using proactive RAID governance"</td></tr>
            <tr><td>"Tracked deadlines"</td><td>"Maintained 96% on-time sprint predictability across hybrid Agile/Waterfall teams"</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">PMI Action Verbs for Resume Bullets</h3>
      <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
        <?php foreach ($verbs as $vb): ?><span class="cp-eyebrow" style="margin:0;text-transform:none;font-size:12.5px;"><?php echo esc_html($vb); ?></span><?php endforeach; ?>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Salary Benchmark (India)</h3>
      <div class="cp-table-wrap">
        <table class="cp-table">
          <thead><tr><th>Experience Level</th><th>Non-Certified Avg.</th><th>PMP&reg; Certified Avg.</th><th>Avg. Uplift</th></tr></thead>
          <tbody>
            <tr><td><strong>0–3 yrs (Junior PM)</strong></td><td>₹4,50,000</td><td><strong>₹6,20,000</strong></td><td><strong>~37%</strong></td></tr>
            <tr><td><strong>4–7 yrs (Mid PM)</strong></td><td>₹9,80,000</td><td><strong>₹13,50,000</strong></td><td><strong>~38%</strong></td></tr>
            <tr><td><strong>8+ yrs (Senior PM)</strong></td><td>₹16,50,000</td><td><strong>₹22,00,000</strong></td><td><strong>~33%</strong></td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Top Platforms for PMP&reg; Job Hunts</h3>
      <div style="display:flex;flex-wrap:wrap;gap:12px;margin-top:10px;">
        <a href="https://www.linkedin.com/jobs/" target="_blank" rel="noopener" class="cp-btn cp-btn-outline cp-btn-sm">LinkedIn Jobs &rarr;</a>
        <a href="https://www.pmi.org/career-central" target="_blank" rel="noopener" class="cp-btn cp-btn-outline cp-btn-sm">PMI&reg; Career Central &rarr;</a>
        <a href="https://www.naukri.com/" target="_blank" rel="noopener" class="cp-btn cp-btn-outline cp-btn-sm">Indeed / Naukri &rarr;</a>
      </div>
    </div>

    <div class="cp-res-card">
      <h3 class="cp-h3">Request Placement &amp; Resume Support</h3>
      <form class="cp-ajax-form" style="margin-top:14px;">
        <input type="hidden" name="form_type" value="Placement Request" />
        <div class="cp-form-grid">
          <div class="cp-field"><label>Full Name *</label><input class="cp-input" name="name" required /></div>
          <div class="cp-field"><label>Email Address *</label><input class="cp-input" type="email" name="email" required /></div>
        </div>
        <div class="cp-form-grid">
          <div class="cp-field"><label>Phone Number *</label><input class="cp-input" name="phone" required /></div>
          <div class="cp-field"><label>Current PMP&reg; Status</label>
            <select class="cp-select" name="status"><option>Preparing for Exam</option><option>Application Approved</option><option>Recently Certified</option><option>Experienced PMP®</option></select>
          </div>
        </div>
        <div class="cp-field"><label>Short Cover Note</label><textarea class="cp-textarea" name="message" rows="3" placeholder="Share target role, experience & preferred locations..."></textarea></div>
        <button type="submit" class="cp-btn cp-btn-primary">Submit Request <?php echo cp_svg('arrow'); ?></button>
        <div class="cp-alert-ok cp-form-msg" style="display:none;"></div>
      </form>
    </div>
<?php cp_res_shell_end(); }

function cp_page_res_test($kind = 'mock') {
    $home = home_url('/');
    $is_mock = ($kind === 'mock');
    cp_res_shell_start($is_mock ? 'Free PMP® Mock Test' : 'Free PMP® Practice Test', 'Test your PMP readiness with realistic scenario questions.', $is_mock ? 'mock' : 'practice'); ?>
    <div class="cp-res-card">
      <h2 class="cp-h2" style="font-size:26px;"><?php echo $is_mock ? 'Free PMP&reg; Mock Test' : 'Free PMP&reg; Practice Test'; ?></h2>
      <p class="cp-lead" style="margin-bottom:20px;">Evaluate your readiness across People (33%), Process (41%), and Business Environment (26%) before exam day.</p>
      <div class="cp-metric-grid">
        <div class="cp-metric-card"><strong><?php echo $is_mock ? '180' : '60'; ?></strong><span>Questions</span></div>
        <div class="cp-metric-card"><strong><?php echo $is_mock ? '230 Min' : '75 Min'; ?></strong><span>Timed Simulation</span></div>
        <div class="cp-metric-card"><strong>75%+</strong><span>Target Pass Score</span></div>
        <div class="cp-metric-card"><strong>Instant</strong><span>Score Breakdown</span></div>
      </div>
      <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
        <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-primary">Request Full Simulator Access <?php echo cp_svg('arrow'); ?></a>
        <a href="<?php echo esc_url($home . 'free-resources/success-guide/'); ?>" class="cp-btn cp-btn-outline">View Study Guide</a>
      </div>
    </div>
<?php cp_res_shell_end(); }

// -----------------------------------------------------------------------------
// 6. /careers/ — PM Career Hub
// -----------------------------------------------------------------------------
function cp_page_careers() {
    $home = home_url('/');
    $jobs = [
        ['Senior Project Manager / IT Delivery Lead', 'Bengaluru', 'Hybrid', '6–12 Yrs', 'IT Delivery', 'Lead enterprise cloud & digital transformation programs across global stakeholders.'],
        ['Agile Project Manager & Scrum Master', 'Remote', 'Remote', '4–8 Yrs', 'Agile & Scrum', 'Facilitate Scrum ceremonies, unblock cross-functional squads, and optimize velocity.'],
        ['Technical Project Manager (TPM)', 'Bengaluru', 'Remote', '5–10 Yrs', 'Technical PM', 'Bridge engineering, product, and executive sponsors across complex SaaS releases.'],
        ['Associate Project Manager / PMO Coordinator', 'Bengaluru', 'Hybrid', '2–5 Yrs', 'PMO', 'Coordinate schedules, RAID logs, governance dashboards, and executive status reports.'],
        ['Senior Corporate Faculty — PMP® & PM', 'Remote', 'Remote', '8–15 Yrs', 'Training', 'Deliver engaging live virtual cohorts and mentor aspiring certified project managers.'],
        ['Enterprise Agile Coach & Program Lead', 'Mumbai', 'Hybrid', '10–16 Yrs', 'Agile Coaching', 'Drive multi-team Agile transformations and executive lean portfolio governance.'],
    ];
    cp_render_layout_start('PM Career Hub — Certification Pilot', 'Explore open project management roles, community referrals, and career mentorship with Certification Pilot.', 'careers'); ?>
    <section class="cp-page-hero">
      <div class="cp-container cp-hero-grid" style="grid-template-columns:1.15fr 0.85fr;">
        <div>
          <span class="cp-eyebrow">Certification Pilot Global Ecosystem</span>
          <h1 class="cp-h1">Accelerate Your <span class="cp-grad-text">Project Management Journey</span></h1>
          <p class="cp-lead">Connect with 10,000+ project leaders, explore curated hiring roles, and unlock direct recruiter referrals.</p>
          <div class="cp-hero-actions">
            <a href="#openRoles" class="cp-btn cp-btn-primary">Explore PM Openings <?php echo cp_svg('arrow'); ?></a>
            <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-outline">Connect with Mentor</a>
          </div>
        </div>
        <div class="cp-metric-grid" style="margin:0;grid-template-columns:1fr 1fr;">
          <div class="cp-metric-card"><strong>10,000+</strong><span>Professionals Advanced</span></div>
          <div class="cp-metric-card"><strong>500+</strong><span>Annual Referrals</span></div>
          <div class="cp-metric-card"><strong>35–60%</strong><span>Avg. Career Hike</span></div>
          <div class="cp-metric-card"><strong>4.9 / 5</strong><span>Mentorship Rating</span></div>
        </div>
      </div>
    </section>

    <section class="cp-section cp-section-soft" id="openRoles">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Open Positions</span>
          <h2 class="cp-h2">Explore PM Roles &amp; <span class="cp-grad-text">Career Opportunities</span></h2>
        </div>
        <div class="cp-job-filters">
          <input id="cpJobSearch" class="cp-input" type="search" placeholder="Search role or skill..." />
          <select id="cpJobMode" class="cp-select"><option value="">All Work Modes</option><option value="Remote">Remote</option><option value="Hybrid">Hybrid</option></select>
          <select id="cpJobLoc" class="cp-select"><option value="">All Locations</option><option value="Bengaluru">Bengaluru</option><option value="Mumbai">Mumbai</option><option value="Remote">Remote</option></select>
        </div>
        <div class="cp-courses-grid cols-3" id="cpJobGrid" style="grid-template-columns:repeat(2,1fr);">
          <?php foreach ($jobs as $j): ?>
            <div class="cp-job-card" data-mode="<?php echo esc_attr($j[2]); ?>" data-loc="<?php echo esc_attr($j[1]); ?>">
              <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:8px;">
                <span class="cp-eyebrow" style="margin:0;"><?php echo esc_html($j[4]); ?></span>
                <span style="font-size:12px;font-weight:700;color:var(--c1);"><?php echo esc_html($j[2]); ?> &bull; <?php echo esc_html($j[1]); ?></span>
              </div>
              <h3 class="cp-h3"><?php echo esc_html($j[0]); ?></h3>
              <p style="font-size:13.5px;color:var(--muted);margin:0 0 12px;"><?php echo esc_html($j[5]); ?></p>
              <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid var(--border);font-size:13px;">
                <strong style="color:var(--ink);">Exp: <?php echo esc_html($j[3]); ?></strong>
                <a href="<?php echo esc_url($home . 'contact/'); ?>" class="cp-btn cp-btn-primary cp-btn-sm">Apply / Refer <?php echo cp_svg('arrow'); ?></a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="cp-section">
      <div class="cp-container">
        <div class="cp-section-head">
          <span class="cp-eyebrow">Proven Outcomes</span>
          <h2 class="cp-h2">How Certification Pilot Drives <span class="cp-grad-text">Career Advancement</span></h2>
        </div>
        <div class="cp-values-grid">
          <?php foreach ([
              ['users',     'Direct Recruiter Referral Pipeline', 'Warm introductions to hiring managers at leading MNCs.'],
              ['check-sq',  'PMP® Application & Audit Support', 'Complete review before you hit submit on PMI.org.'],
              ['book',      'ATS-Optimized PM Resume Check', 'Actionable bullet upgrades built around PMI terminology.'],
              ['trend',     'Salary Negotiation Roadmaps', 'Data-backed guidance to secure 35–60% career hikes.'],
              ['globe',     'Active Global Community', 'Peer learning, case reviews, and leadership masterminds.'],
              ['award',     'Corporate Trainer Pathway', 'Grow from certified practitioner into global faculty.'],
          ] as $f): ?>
            <div class="cp-value-card"><div class="cp-icon-box"><?php echo cp_svg($f[0]); ?></div><div><h3><?php echo esc_html($f[1]); ?></h3><p><?php echo esc_html($f[2]); ?></p></div></div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
<?php cp_render_layout_end(); }

// -----------------------------------------------------------------------------
// 7. Special Discount / Scholarship Pages (15%, 20%, 25%, 30% OFF)
// -----------------------------------------------------------------------------
function cp_page_discount($pct, $title, $subtitle, $eligibility, $steps, $proof_label) {
    $home = home_url('/');
    cp_render_layout_start($title . ' — Certification Pilot', $subtitle, 'discounts'); ?>
    <section class="cp-page-hero">
      <div class="cp-container" style="text-align:center;max-width:780px;">
        <span class="cp-eyebrow">Special Scholarship &bull; <?php echo esc_html($pct); ?> OFF</span>
        <h1 class="cp-h1"><?php echo esc_html($title); ?></h1>
        <p class="cp-lead"><?php echo esc_html($subtitle); ?></p>
      </div>
    </section>
    <section class="cp-section cp-section-soft" style="padding-top:38px;">
      <div class="cp-container cp-contact-grid">
        <div>
          <div class="cp-res-card" style="text-align:center;background:var(--grad);color:#fff;border:none;">
            <span style="font-size:12px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;opacity:0.9;">Scholarship Value</span>
            <div style="font-size:52px;font-weight:800;line-height:1.1;margin:6px 0;"><?php echo esc_html($pct); ?> OFF</div>
            <p style="margin:0;opacity:0.92;font-size:14.5px;">Applicable globally across all major certification tracks.</p>
          </div>
          <div class="cp-res-card">
            <h3 class="cp-h3">Eligibility Criteria</h3>
            <ul class="cp-check-list">
              <?php foreach ($eligibility as $e): ?><li><span class="cp-check-dot"><?php echo cp_svg('check'); ?></span><span><?php echo esc_html($e); ?></span></li><?php endforeach; ?>
            </ul>
          </div>
          <div class="cp-res-card">
            <h3 class="cp-h3">How to Apply (3 Simple Steps)</h3>
            <div class="cp-steps">
              <?php foreach ($steps as $i => $s): ?>
                <div class="cp-step-row"><span class="cp-step-num"><?php echo $i + 1; ?></span><div><strong><?php echo esc_html($s[0]); ?></strong><p><?php echo esc_html($s[1]); ?></p></div></div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <div class="cp-card-box">
          <h2 class="cp-h2" style="font-size:24px;">Apply for <?php echo esc_html($pct); ?> OFF</h2>
          <form class="cp-ajax-form" enctype="multipart/form-data">
            <input type="hidden" name="form_type" value="<?php echo esc_attr($title); ?>" />
            <div class="cp-field"><label>Full Name *</label><input class="cp-input" name="name" required placeholder="Your full name" /></div>
            <div class="cp-field"><label>Email Address *</label><input class="cp-input" type="email" name="email" required placeholder="you@example.com" /></div>
            <div class="cp-field"><label>Phone Number *</label><input class="cp-input" type="tel" name="phone" required placeholder="+91 / +1 ..." /></div>
            <div class="cp-field"><label>Select Course *</label>
              <select class="cp-select" name="course" required>
                <option value="">Choose certification...</option>
                <option>PMP® Certification Training</option><option>PMI-CPMAI Certification Training</option>
                <option>CAPM® Certification Training</option><option>PRINCE2® Foundation &amp; Practitioner</option>
                <option>Lean Six Sigma Green Belt</option><option>Lean Six Sigma Black Belt</option>
                <option>CBAP® / CCBA® / ECBA®</option><option>PMI-ACP® Agile Practitioner</option>
                <option>Digital Marketing Training</option>
              </select>
            </div>
            <div class="cp-field"><label><?php echo esc_html($proof_label); ?></label><input class="cp-input" type="file" name="proof" accept=".pdf,.png,.jpg,.jpeg" /></div>
            <div class="cp-field"><label>Optional Message</label><textarea class="cp-textarea" name="message" rows="3" placeholder="Any notes or preferred batch timing..."></textarea></div>
            <button type="submit" class="cp-btn cp-btn-primary" style="width:100%;">Submit Application <?php echo cp_svg('arrow'); ?></button>
            <div class="cp-alert-ok cp-form-msg" style="display:none;"></div>
          </form>
        </div>
      </div>
    </section>
<?php cp_render_layout_end(); }
