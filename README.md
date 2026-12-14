# Student_Job_Portal# Skill-Verified Online Job Portal with Automated Project Assessment & Hiring Workflow

A self-contained, three-role web recruitment platform engineered with **PHP 8 (PDO)**, **MySQL/MariaDB**, **Bootstrap 5.3**, and **Vanilla JavaScript**—designed without paid external job APIs.

Unlike conventional entry-level job boards that rely on unverified, self-declared resumes and leave applicants waiting indefinitely without updates, this portal integrates **automated skill-to-project assignment**, **100-point rubric evaluation with mandatory written evidence**, **stage-gated company assessments**, **employer verification**, and a **7-day hiring decision SLA** into a unified system.

---

## Core Features

### 1. Three-Role Authentication & Access Control (RBAC)
* **Student Workspace (`student/`):** Profile management with a 9-point completion meter, multi-resume manager, skill selection, project submissions, job search/bookmarking, 1-click applications, and live 7-day SLA tracking.
* **Company Workspace (`company/`):** Employer profile management, job lifecycle controls, custom job-linked assessment challenges, candidate verified skill inspection, inline PDF resume preview, and stage-gated applicant management.
* **Admin / Evaluator Workspace (`admin/`):** Portal project rubric grading workspace and employer verification management.

### 2. Automated Skill-to-Project Verification Pipeline
* Adding a technical skill (`student/skills.php`) automatically assigns a unique, non-duplicate practical project from a seeded **24-project repository** spanning 8 core domains (*HTML/CSS, JavaScript, PHP, Python, React, SQL, Excel, and Communication*).
* Each assigned project includes structured deliverables, rubric criteria, and a countdown deadline (`student/my_projects.php`).
* Submissions (GitHub/demo links or ZIP/PDF archives) are evaluated on a standardized **100-point rubric**:
  * **Functionality:** 40 marks
  * **Code Quality:** 30 marks
  * **Problem Solving:** 30 marks
  * **Passing Threshold:** $\ge 70/100$ with mandatory written evidence ($\ge 15$ characters)
* Recruiters see **Verified (Score/100)** vs. **Self-Claimed** skill tags alongside an automated **Role Suitability Assessment** (`assessStudentRoleSuitability()`).

### 3. Company Assessment Challenges & Hiring Stage-Lock Gate
* Employers can publish custom coding/assessment projects (`company/projects.php`) linked directly to active job roles.
* Linked challenges auto-assign to applicants upon submission, and **Shortlisted**, **Interview**, and **Selected/Hired** transitions remain locked in both the UI and server-side POST validation until the candidate passes.

### 4. 7-Day Hiring Decision SLA & Notification Engine
* Every submitted job application initializes a 7-day employer response deadline (`decision_due_at = applied_at + 7 days`).
* `syncApplicationDecisionSla()` automatically sends **48-hour reminder alerts** to companies for pending reviews and transitions unanswered applications past 7 days to **`No Response (7d SLA)`**, notifying both parties.

### 5. Admin Employer Verification & Hardened File Security
* Portal administrators audit employer websites and HR contacts (`admin/verify_companies.php`) to grant or revoke the **Verified Employer** badge across job listings and public company directories.
* Uploaded resumes (`uploads/resumes/`) and project archives (`uploads/submissions/`) undergo `finfo` binary MIME validation, cryptographic random hex renaming, Apache `.htaccess` (`Require all denied`) direct-access blocks, and role-authorized streaming via `download_resume.php`.

---

## Technology Stack

| Layer | Technologies |
| :--- | :--- |
| **Frontend** | HTML5, CSS3, Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Tom Select v2.3, Vanilla JavaScript (ES6+) |
| **Backend** | PHP 8.x (`PDO` Prepared Statements, `fileinfo`, Session Hardening, CSRF Token Protection) |
| **Database** | MySQL 8.0+ / MariaDB 10.4+ (`InnoDB`, 14 Normalized Tables, Foreign Key Cascades) |
| **Server** | Apache 2.4 HTTP Server (XAMPP) with `.htaccess` Directory Access Controls |

---

## Project Directory Structure

```text
portal_project/
├── .htaccess                          # Protects config/includes & disables directory indexing
├── index.php                          # Public landing page with live DB KPIs & featured jobs
├── jobs.php                           # Public searchable active jobs directory
├── companies.php                      # Public registered & verified employers directory
├── company_details.php                # Public single employer profile & active openings
├── login.php                          # Unified 3-role sign-in (student | company | admin)
├── register.php                       # Atomic PDO registration for students & companies
├── logout.php                         # Secure session & cookie destruction
├── download_resume.php                # Role-authorized inline PDF preview & file download streamer
├── student_job_portal.sql             # Complete 14-table database schema & 24-project seed data
├── includes/
│   ├── config.php                     # Local database credentials
│   ├── db.php                         # PDO singleton connection (ERRMODE_EXCEPTION)
│   ├── functions.php                  # Suitability engine, 7-day SLA engine, upload & UI helpers
│   ├── header.php / footer.php        # Public layout shell
│   ├── student_header.php             # Student sidebar & topbar navigation
│   └── company_header.php             # Company sidebar & topbar navigation
├── student/
│   ├── dashboard.php                  # Student KPIs, 9-point profile meter & recent openings
│   ├── profile.php                    # Academic, personal & portfolio links management
│   ├── resume.php                     # Multi-resume upload, primary flag & PDF preview/delete
│   ├── skills.php                     # Skill selection + automatic unique project assignment
│   ├── my_projects.php                # Assigned projects, deadlines, deliverables & ZIP submission
│   ├── view_jobs.php                  # Multi-filter job search with Verified badges & bookmarks
│   ├── job_details.php                # Full role spec, company gate notice, 7-day SLA & 1-click apply
│   ├── my_applications.php            # Live stage & 7-day SLA countdown tracker + withdraw
│   ├── saved_jobs.php                 # Bookmarked jobs management
│   └── notifications.php              # Student alert center
├── company/
│   ├── dashboard.php                  # Employer KPIs & recent applications overview
│   ├── profile.php                    # Company profile & secure logo upload
│   ├── post_job.php / manage_jobs.php # Job creation & active/closed lifecycle controls
│   ├── projects.php                   # Publish job-linked challenges, auto-assign & rubric grading
│   ├── view_applications.php          # Stage-locked applicant pipeline, SLA & skill evidence
│   ├── browse_students.php            # Searchable candidate directory
│   ├── student_profile.php            # Verified vs. Self-Claimed skills, rubric evidence & PDF preview
│   └── notifications.php              # Employer alerts & 48-hour SLA warnings
├── admin/
│   ├── evaluate_projects.php          # Portal Evaluator Workspace (40/30/30 rubric + evidence log)
│   └── verify_companies.php           # Employer Verification Directory (Approve / Revoke badges)
└── uploads/
    ├── resumes/.htaccess              # Blocks direct HTTP access (403 Forbidden)
    └── submissions/.htaccess          # Blocks direct HTTP access (403 Forbidden)
```

---

## Database Architecture (14 Tables)

* **Authentication & Profiles:** `users`, `students`, `companies`
* **Master Lookups & Job Discovery:** `skills`, `job_categories`, `jobs`, `saved_jobs`
* **Skill Verification & Rubric Grading:** `student_skills`, `projects`, `student_projects`, `project_evaluations`
* **Applications, Resumes & Alerts:** `student_resumes`, `applications`, `notifications`

---

## Local Setup & Installation (XAMPP)

1. **Copy Project Files:**
   Place the `portal_project` folder inside your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\portal_project`).

2. **Start Apache & MySQL:**
   Open **XAMPP Control Panel** and start both **Apache** and **MySQL**.

3. **Import the Database:**
   * Open `http://localhost/phpmyadmin` in your browser.
   * Click the **Import** tab (or **SQL** tab), select `student_job_portal.sql`, and execute it.
   * This automatically creates the `student_job_portal` database with all 14 tables, 8 default skills, 9 job categories, and 24 seeded projects.

4. **Verify Database Configuration (`includes/config.php`):**
   ```php
   <?php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'student_job_portal');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Default XAMPP MySQL password is empty
   ?>
   ```

5. **Create an Admin / Evaluator Account:**
   * Open `http://localhost/portal_project/register.php` and register a new account.
   * In **phpMyAdmin** $\rightarrow$ `student_job_portal` $\rightarrow$ `users`, edit that user's `role` column from `student` to **`admin`**.
   * Sign in at `http://localhost/portal_project/login.php` to access the **Evaluator Workspace** (`admin/evaluate_projects.php`) and **Company Verification** (`admin/verify_companies.php`).

---

## End-to-End Demo Workflow

1. **Student Skill Verification:** Register as a Student $\rightarrow$ add a skill in **Manage Skills** $\rightarrow$ submit the auto-assigned project in **My Projects**.
2. **Admin Evaluation & Verification:** Log in as Admin $\rightarrow$ grade the submission on the 40/30/30 rubric with written evidence in **Project Evaluations** $\rightarrow$ approve registered companies in **Verify Companies**.
3. **Company Stage-Gated Hiring:** Log in as Company $\rightarrow$ publish a job-linked challenge in **Assessment Projects** $\rightarrow$ review candidate verified skill evidence, inline PDF resume, stage locks, and 7-day SLA countdowns in **Applications**.
