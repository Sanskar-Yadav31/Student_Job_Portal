<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';

$page_title = 'JobPortal - Find Jobs & Hire Talent';
$role = $_SESSION['role'] ?? null;
$is_student = ($role === 'student');
$is_company = ($role === 'company');

$total_companies = 0;
$total_active_jobs = 0;
$total_students = 0;
$total_applications = 0;
$featured_jobs = [];
$featured_companies = [];
$trending_fields = [];

try {
    $total_companies = (int) $pdo->query("SELECT COUNT(*) FROM companies")->fetchColumn();
    $total_active_jobs = (int) $pdo->query("SELECT COUNT(*) FROM jobs WHERE status = 'active'")->fetchColumn();
    $total_students = (int) $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $total_applications = (int) $pdo->query("SELECT COUNT(*) FROM applications")->fetchColumn();

    $trending_fields = $pdo->query("SELECT DISTINCT COALESCE(NULLIF(job_category,''), job_field) AS cat FROM jobs WHERE status = 'active' HAVING cat IS NOT NULL AND cat != '' ORDER BY cat ASC LIMIT 5")->fetchAll(PDO::FETCH_COLUMN);

    $stmt_jobs = $pdo->query("
        SELECT j.*, c.id AS comp_id, COALESCE(c.company_name, 'Hiring Company') AS company_name, c.industry, c.logo
        FROM jobs j
        LEFT JOIN companies c ON j.company_id = c.id
        WHERE j.status = 'active'
        ORDER BY j.posted_at DESC
        LIMIT 6
    ");
    $featured_jobs = $stmt_jobs->fetchAll();

    $stmt_comps = $pdo->query("
        SELECT c.*, COUNT(CASE WHEN j.status = 'active' THEN 1 END) AS active_jobs
        FROM companies c
        LEFT JOIN jobs j ON c.id = j.company_id
        GROUP BY c.id
        ORDER BY active_jobs DESC, c.id DESC
        LIMIT 4
    ");
    $featured_companies = $stmt_comps->fetchAll();
} catch (PDOException $e) {
    // skip stats if tables aren't ready yet
}

$has_real_stats = ($total_companies + $total_active_jobs + $total_students) > 0;
$search_action = $is_student ? 'student/view_jobs.php' : 'jobs.php';

include 'includes/header.php';
?>

<!-- Hero -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 fade-up">
                <span class="hero-eyebrow">
                    <i class="bi bi-stars"></i> Student &amp; Fresher Job Portal
                </span>
                <h1 class="hero-title">
                    Find Your <span class="text-teal">Dream Job</span> &amp; Start Your Career.
                </h1>
                <p class="hero-subtitle">
                    Browse openings from registered companies, upload your resume once, and track your application status from one place.
                </p>

                <form action="<?= e($search_action) ?>" method="GET" class="hero-search-bar mb-4">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-5">
                            <div class="input-icon-group">
                                <i class="bi bi-search input-icon"></i>
                                <input type="text" name="search" class="form-control" placeholder="Job title, skill, or company...">
                            </div>
                        </div>
                        <div class="col-md-4 border-md-start position-relative">
                            <div class="input-icon-group">
                                <i class="bi bi-geo-alt input-icon"></i>
                                <input type="text" name="city" class="form-control" placeholder="Location (e.g. Mumbai, Remote)"
                                       data-location-autocomplete data-list-target="heroLocList" autocomplete="off">
                            </div>
                            <div id="heroLocList" class="list-group autocomplete-dropdown d-none"></div>
                        </div>
                        <div class="col-md-3 d-grid">
                            <button type="submit" class="btn btn-teal py-2.5">
                                Search Jobs
                            </button>
                        </div>
                    </div>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                    <a href="<?= $is_student ? 'student/view_jobs.php' : 'jobs.php' ?>" class="btn btn-navy btn-lg px-4">
                        <i class="bi bi-briefcase me-2"></i>Find Jobs
                    </a>
                    <a href="<?= $is_company ? 'company/post_job.php' : 'register.php?role=company' ?>" class="btn btn-outline-navy btn-lg px-4">
                        <i class="bi bi-building-add me-2"></i>Hire Talent
                    </a>
                </div>

                <?php if (!empty($trending_fields)): ?>
                    <div class="d-flex flex-wrap align-items-center gap-2 small">
                        <span class="text-muted fw-semibold">Popular Categories:</span>
                        <?php foreach ($trending_fields as $tf): ?>
                            <a href="<?= $is_student ? 'student/view_jobs.php?field=' . urlencode($tf) : 'jobs.php?category=' . urlencode($tf) ?>" class="skill-pill text-decoration-none">
                                <?= e($tf) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-lg-5 d-none d-lg-block fade-up">
                <div class="position-relative ps-3">
                    <div class="hero-visual-card">
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle"><i class="bi bi-briefcase-fill"></i></div>
                                <div>
                                    <h6 class="fw-bold mb-0">JobPortal Dashboard</h6>
                                    <small class="text-muted">Companies &amp; Resume Matching</small>
                                </div>
                            </div>
                            <span class="status-badge status-active"><i class="bi bi-check-circle"></i> Live</span>
                        </div>

                        <div class="p-3 rounded-3 mb-3" style="background: #F8FAFC; border: 1px solid #E2E8F0;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold small text-dark">Application Status</span>
                                <span class="badge rounded-pill" style="background: #CCFBF1; color: #0D9488;">Live Updates</span>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="status-badge status-applied">Pending</span>
                                <span class="status-badge status-shortlisted">Shortlisted</span>
                                <span class="status-badge status-interview">Interview</span>
                                <span class="status-badge status-hired">Selected</span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 rounded-3 border bg-white">
                                    <div class="text-muted small mb-1">Resume Formats</div>
                                    <div class="fw-bold fs-6 text-navy">PDF / DOC / DOCX</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3 border bg-white">
                                    <div class="text-muted small mb-1">Quick Search</div>
                                    <div class="fw-bold fs-6" style="color: var(--teal-600);">City &amp; College Filter</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="floating-badge-card d-flex align-items-center gap-2" style="bottom: -18px; left: -10px;">
                        <span class="kpi-icon-box kpi-teal" style="width: 36px; height: 36px; font-size: 1rem;">
                            <i class="bi bi-file-earmark-check-fill"></i>
                        </span>
                        <div class="lh-sm">
                            <div class="fw-bold small text-dark">Easy Apply</div>
                            <small class="text-muted">Upload once, apply to any role</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<?php if ($has_real_stats): ?>
<section class="stats-strip">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-6 col-md-3">
                <h3 class="mb-1"><?= number_format($total_active_jobs) ?></h3>
                <p>Active Jobs</p>
            </div>
            <div class="col-6 col-md-3">
                <h3 class="mb-1"><?= number_format($total_companies) ?></h3>
                <p>Companies</p>
            </div>
            <div class="col-6 col-md-3">
                <h3 class="mb-1"><?= number_format($total_students) ?></h3>
                <p>Students</p>
            </div>
            <div class="col-6 col-md-3">
                <h3 class="mb-1"><?= number_format($total_applications) ?></h3>
                <p>Applications</p>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Latest Jobs -->
<section id="featured-jobs" class="section-pad bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
            <div>
                <span class="section-tag">Opportunities</span>
                <h2 class="fw-bold mb-1">Latest Job Openings</h2>
                <p class="text-muted mb-0">Recently posted roles from registered employers</p>
            </div>
            <a href="<?= $is_student ? 'student/view_jobs.php' : 'jobs.php' ?>" class="btn btn-outline-navy">
                View All Jobs <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <?php if (!empty($featured_jobs)): ?>
            <div class="row g-4">
                <?php foreach ($featured_jobs as $job): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="portal-card card-hover p-4 h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <?= renderCompanyLogo($job['logo'] ?? '', $job['company_name'], '') ?>
                                    <div class="min-w-0">
                                        <h6 class="fw-bold mb-0 text-dark text-truncate"><?= e($job['title']) ?></h6>
                                        <a href="company_details.php?id=<?= (int)$job['comp_id'] ?>" class="small text-muted text-decoration-none text-truncate d-block">
                                            <?= e($job['company_name']) ?>
                                        </a>
                                    </div>
                                </div>
                                <span class="badge bg-light text-dark border"><?= e($job['job_type'] ?? 'Full-Time') ?></span>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="skill-pill"><i class="bi bi-geo-alt text-teal"></i> <?= e($job['city']) ?></span>
                                <span class="skill-pill skill-pill-teal"><?= e($job['work_mode'] ?? 'On-Site') ?></span>
                                <span class="skill-pill"><i class="bi bi-briefcase"></i> <?= e($job['job_category'] ?: $job['job_field']) ?></span>
                            </div>

                            <p class="text-secondary small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= e($job['description']) ?>
                            </p>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold small" style="color: var(--navy-800);">
                                        <?= !empty($job['salary_range']) ? e($job['salary_range']) : 'Not Disclosed' ?>
                                    </div>
                                    <small class="text-muted" style="font-size: 0.76rem;">Posted <?= date('M d, Y', strtotime($job['posted_at'])) ?></small>
                                </div>
                                <?php if ($is_student): ?>
                                    <a href="student/job_details.php?id=<?= (int)$job['id'] ?>" class="btn btn-teal btn-sm">Apply Now</a>
                                <?php else: ?>
                                    <a href="jobs.php?search=<?= urlencode($job['title']) ?>" class="btn btn-teal btn-sm">View Details</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="portal-card p-5 text-center">
                <div class="kpi-icon-box kpi-navy mx-auto mb-3"><i class="bi bi-briefcase"></i></div>
                <h5 class="fw-bold">No Jobs Posted Yet</h5>
                <p class="text-muted mb-3">No active openings right now. Register as a company to post a job.</p>
                <a href="register.php?role=company" class="btn btn-teal">Post a Job</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Companies -->
<section class="section-pad" style="background: var(--bg-light);">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="section-tag">Employers</span>
                <h2 class="fw-bold mb-1">Hiring Companies</h2>
                <p class="text-muted mb-0">Companies currently recruiting on JobPortal</p>
            </div>
            <a href="companies.php" class="btn btn-outline-navy">
                All Companies <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <?php if (!empty($featured_companies)): ?>
            <div class="row g-4">
                <?php foreach ($featured_companies as $comp): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="portal-card card-hover p-4 h-100 d-flex flex-column">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <?= renderCompanyLogo($comp['logo'] ?? '', $comp['company_name'], '') ?>
                                <div class="min-w-0">
                                    <h6 class="fw-bold mb-0 text-truncate"><?= e($comp['company_name']) ?></h6>
                                    <small class="text-muted d-block text-truncate"><?= e($comp['industry']) ?></small>
                                </div>
                            </div>
                            <p class="small text-secondary mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                <?= e($comp['description'] ?: 'Hiring students and freshers in ' . $comp['city'] . '.') ?>
                            </p>
                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <span class="skill-pill skill-pill-teal"><?= (int)$comp['active_jobs'] ?> Open Role<?= (int)$comp['active_jobs'] === 1 ? '' : 's' ?></span>
                                <a href="company_details.php?id=<?= (int)$comp['id'] ?>" class="small fw-semibold text-decoration-none" style="color: var(--navy-800);">
                                    Profile &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="portal-card p-4 text-center text-muted">
                No companies registered yet. <a href="register.php?role=company" class="fw-semibold">Create a Company Profile</a>.
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- External Remote Jobs -->
<section class="section-pad bg-white">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <span class="section-tag">Remote Feed</span>
                <h3 class="fw-bold mb-1">Remote Tech Openings</h3>
                <p class="text-muted small mb-0">External remote listings pulled from Remotive</p>
            </div>
            <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-cloud-check text-teal me-1"></i>Live Feed</span>
        </div>
        <div id="externalJobsFeed" data-query="software"></div>
    </div>
</section>

<!-- How It Works -->
<section id="how-it-works" class="section-pad" style="background: var(--bg-light);">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 620px;">
            <span class="section-tag">How It Works</span>
            <h2 class="fw-bold">Get Started in 3 Steps</h2>
            <p class="text-muted mb-0">Create your profile, apply for roles, and track updates directly from your dashboard.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="portal-card p-4 h-100">
                    <div class="step-number">01</div>
                    <h5 class="fw-bold mb-2">Create Profile &amp; Upload Resume</h5>
                    <p class="text-muted small mb-0">Add your education, skills, and upload a PDF or DOCX resume. Companies can set up their profile and post openings.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="portal-card p-4 h-100">
                    <div class="step-number">02</div>
                    <h5 class="fw-bold mb-2">Search &amp; Apply</h5>
                    <p class="text-muted small mb-0">Filter jobs by city, salary, category, and work mode, then apply directly with your saved resume.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="portal-card p-4 h-100">
                    <div class="step-number">03</div>
                    <h5 class="fw-bold mb-2">Track Status &amp; Get Hired</h5>
                    <p class="text-muted small mb-0">Employers review applications and update your status as you move from shortlisted to interview and selection.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <a class="brand-logo text-white mb-3" href="index.php">
                    <span class="brand-logo-icon"><i class="bi bi-briefcase-fill"></i></span>
                    <span>Job<span class="accent">Portal</span></span>
                </a>
                <p class="small mb-0" style="color: #94A3B8;">
                    Helping students and fresh graduates connect with hiring companies and manage job applications easily.
                </p>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h6>Explore</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="jobs.php">Browse Jobs</a></li>
                    <li><a href="companies.php">Companies</a></li>
                    <li><a href="register.php?role=student">Student Sign Up</a></li>
                    <li><a href="register.php?role=company">Company Sign Up</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Account</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="login.php">Sign In</a></li>
                    <li><a href="student/dashboard.php">Student Dashboard</a></li>
                    <li><a href="company/dashboard.php">Company Dashboard</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>Quick Info</h6>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><i class="bi bi-shield-check text-teal me-2"></i>Verified Employer Profiles</li>
                    <li><i class="bi bi-file-earmark-lock text-teal me-2"></i>Secure Resume Uploads</li>
                    <li><i class="bi bi-bell text-teal me-2"></i>Application Status Updates</li>
                </ul>
            </div>
        </div>

        <hr style="border-color: rgba(255,255,255,0.1);">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small" style="color: #94A3B8;">
            <span>&copy; <?= date('Y') ?> JobPortal. All rights reserved.</span>
            <span>Student Job Portal</span>
        </div>
    </div>
</footer>

<?php include 'includes/footer.php'; ?>