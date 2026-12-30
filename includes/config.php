<?php
/**
 * Shared site configuration, institutional contacts, and navigation structure
 * for PCCOE Department of Information Technology.
 */

if (!defined('SITE_BASE_URL')) {
    define('SITE_BASE_URL', 'https://it.pccoepune.com');
}
if (!defined('SITE_URL')) {
    define('SITE_URL', SITE_BASE_URL . '/');
}
if (!defined('ASSET_VERSION')) {
    define('ASSET_VERSION', '20261230');
}
if (!defined('DEFAULT_OG_IMAGE')) {
    define('DEFAULT_OG_IMAGE', SITE_BASE_URL . '/assets/images/common/logo/pccoe-logo.webp');
}
if (!defined('DEFAULT_FAVICON')) {
    define('DEFAULT_FAVICON', 'assets/images/common/logo/favicon-32x32.png');
}
if (!defined('TRUST_NAME')) {
    define('TRUST_NAME', "PIMPRI CHINCHWAD EDUCATION TRUST's");
}
if (!defined('COLLEGE_NAME')) {
    define('COLLEGE_NAME', 'PIMPRI CHINCHWAD COLLEGE OF ENGINEERING');
}
if (!defined('DEPT_NAME')) {
    define('DEPT_NAME', 'INFORMATION TECHNOLOGY');
}
if (!defined('DEPT_EMAIL')) {
    define('DEPT_EMAIL', 'Pccoeitdept@gmail.com');
}
if (!defined('DEPT_PHONE')) {
    define('DEPT_PHONE', '020-27600061-2222');
}
if (!defined('INSTITUTE_PHONE')) {
    define('INSTITUTE_PHONE', '+91 - 9960984347');
}
if (!defined('INSTITUTE_PHONE_TEL')) {
    define('INSTITUTE_PHONE_TEL', '+91-9960984347');
}
if (!defined('INSTITUTE_EMAIL')) {
    define('INSTITUTE_EMAIL', 'pccoeadmin@gmail.com');
}

$SOCIAL_LINKS = [
    [
        'id'    => 'facebook',
        'label' => 'Facebook',
        'icon'  => 'fa-brands fa-facebook-f',
        'href'  => 'https://www.facebook.com/pages/PCCOE/725095680876531',
    ],
    [
        'id'    => 'linkedin',
        'label' => 'LinkedIn',
        'icon'  => 'fa-brands fa-linkedin-in',
        'href'  => 'https://www.linkedin.com/company/pccoe-pune',
    ],
    [
        'id'    => 'twitter',
        'label' => 'X (Twitter)',
        'icon'  => 'fa-brands fa-x-twitter',
        'href'  => 'https://twitter.com/pccoe_pune',
    ],
    [
        'id'    => 'instagram',
        'label' => 'Instagram',
        'icon'  => 'fa-brands fa-instagram',
        'href'  => 'https://www.instagram.com/pccoepune/',
    ],
    [
        'id'    => 'youtube',
        'label' => 'YouTube',
        'icon'  => 'fa-brands fa-youtube',
        'href'  => 'https://www.youtube.com/channel/UCQiPDETOiteTLmAvvPk1WjA',
    ],
];

$NAV_MENU = [
    [
        'key'   => 'home',
        'label' => 'HOME',
        'icon'  => 'fa-solid fa-house-chimney',
        'href'  => 'index.php',
        'items' => [],
    ],
    [
        'key'   => 'about',
        'label' => 'About us',
        'icon'  => 'fa-solid fa-building-columns',
        'href'  => '#',
        'items' => [
            ['label' => 'About Department', 'href' => 'about.php'],
            ['label' => 'Vision and Mission', 'href' => 'vision-mission.php'],
            ['label' => 'HOD Desk', 'href' => 'hod.php'],
            ['label' => "PO's/PSO/PEO's", 'href' => 'pso.php'],
            ['label' => 'Board of Studies', 'href' => 'bos.php'],
        ],
    ],
    [
        'key'   => 'people',
        'label' => 'People',
        'icon'  => 'fa-solid fa-users',
        'href'  => '#',
        'items' => [
            ['label' => 'Faculty Profile', 'href' => 'faculty-profile.php'],
            ['label' => 'Admin Staff Profile', 'href' => 'admin-staff-profile.php'],
        ],
    ],
    [
        'key'   => 'academics',
        'label' => 'Academics',
        'icon'  => 'fa-solid fa-graduation-cap',
        'href'  => '#',
        'items' => [
            ['label' => 'B.Tech Information Technology', 'href' => 'b-tech-it.php'],
            ['label' => 'M.Tech(AI & DS) IT Engineering', 'href' => 'm-tech-it.php'],
            ['label' => 'Syllabus', 'href' => 'btechsyllabus.php'],
            ['label' => 'Syllabi Archives', 'href' => 'archives_syllabi.php'],
            ['label' => 'Examination', 'href' => 'https://www.pccoepune.com/timetable-examinations.php', 'external' => true],
            ['label' => 'Timetable', 'href' => 'timetables.php'],
            ['label' => 'Academic Calendar', 'href' => 'acalender.php'],
        ],
    ],
    [
        'key'   => 'research',
        'label' => 'Research',
        'icon'  => 'fa-solid fa-microscope',
        'href'  => '#',
        'items' => [
            ['label' => 'Research Coordinator Desk', 'href' => 'research-coordinator-desk.php'],
            ['label' => 'Research Areas - SIGs', 'href' => 'research-area-sigs.php'],
            ['label' => 'Intellectual Property Rights', 'href' => 'patents-and-copyrights.php'],
            ['label' => 'Publication', 'href' => 'publication.php'],
            ['label' => 'Research Funding', 'href' => 'research-grants-publications.php'],
            ['label' => 'Books Published', 'href' => 'books-published.php'],
            ['label' => 'Workshops Conferences', 'href' => 'workshops-conferences.php'],
            ['label' => 'Entrepreneurship Activities', 'href' => 'entrepreneurship-activities.php'],
            ['label' => 'Consultancy Work', 'href' => 'consultancy-work.php'],
            ['label' => 'Center of Excellence', 'href' => 'center-of-excellence.php'],
        ],
    ],
    [
        'key'   => 'student',
        'label' => 'Student Corner',
        'icon'  => 'fa-solid fa-user-graduate',
        'href'  => '#',
        'items' => [
            ['label' => 'Professional Body Student Chapter', 'href' => 'professional-chapters.php'],
            ['label' => 'Student Development & Welfare', 'href' => 'student-dev-welfare.php'],
            ['label' => 'Student Satisfaction Index', 'href' => 'stud_satisfaction.php'],
            ['label' => 'Student Achievement', 'href' => 'stud-achievements.php'],
            ['label' => 'Events Conducted', 'href' => 'pdc.php'],
            ['label' => 'IT Student Association (ITSA)', 'href' => 'itsa.php'],
            ['label' => 'NSS & ISR', 'href' => 'nss-and-isr.php'],
            ['label' => 'Higher Studies', 'href' => 'higher-studies.php'],
            ['label' => 'Student Activities', 'href' => 'stud-activities.php'],
        ],
    ],
    [
        'key'   => 'placements',
        'label' => 'Placements',
        'icon'  => 'fa-solid fa-briefcase',
        'href'  => '#',
        'items' => [
            ['label' => 'Placements', 'href' => 'placements.php'],
            ['label' => 'Internships', 'href' => 'internships.php'],
            ['label' => 'Alumni', 'href' => 'alumini.php'],
            ['label' => 'Industrial Visit & Training Program', 'href' => 'training.php'],
            ['label' => 'MOU', 'href' => 'mou.php'],
        ],
    ],
    [
        'key'   => 'facilities',
        'label' => 'Facilities',
        'icon'  => 'fa-solid fa-laptop-code',
        'href'  => '#',
        'items' => [
            ['label' => 'Infrastructure', 'href' => 'infrastructure.php'],
            ['label' => 'Research Facilities', 'href' => 'research_facilities.php'],
            ['label' => 'Library', 'href' => 'library.php'],
        ],
    ],
    [
        'key'   => 'activities',
        'label' => 'Activities',
        'icon'  => 'fa-solid fa-calendar-check',
        'href'  => '#',
        'items' => [
            ['label' => 'Department Activities', 'href' => 'activities.php'],
            ['label' => 'Workshops', 'href' => 'workshops.php'],
            ['label' => 'Notices & Announcements', 'href' => 'notices.php'],
        ],
    ],
    [
        'key'   => 'contact',
        'label' => 'Contact',
        'icon'  => 'fa-solid fa-envelope',
        'href'  => 'contact.php',
        'items' => [],
    ],
];

$HOME_PORTAL_LINKS = [
    ['label' => 'Home', 'href' => 'index.php'],
    ['label' => 'About Department', 'href' => 'about.php'],
    ['label' => 'HOD Desk', 'href' => 'hod.php'],
    ['label' => 'Faculty Profile', 'href' => 'faculty-profile.php'],
    ['label' => 'B.Tech Information Technology', 'href' => 'b-tech-it.php'],
    ['label' => 'M.Tech(AI & DS) IT Engineering', 'href' => 'm-tech-it.php'],
    ['label' => 'Syllabus', 'href' => 'btechsyllabus.php'],
    ['label' => 'Research Areas - SIGs', 'href' => 'research-area-sigs.php'],
    ['label' => 'Placements', 'href' => 'placements.php'],
    ['label' => 'Student Development & Welfare', 'href' => 'student-dev-welfare.php'],
    ['label' => 'Contact us', 'href' => 'contact.php'],
];

function pccoe_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function pccoe_normalize_page(string $raw): string
{
    $raw = strtolower(trim(strtok($raw, '?#')));
    if ($raw === '' || $raw === '/') {
        return 'index.php';
    }
    $raw = basename($raw);
    if (substr($raw, -4) === '.php') {
        return $raw;
    }
    if (substr($raw, -5) === '.html') {
        return substr($raw, 0, -5) . '.php';
    }
    return $raw . '.php';
}

function pccoe_current_page(): string
{
    $script = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? 'index.php';
    return pccoe_normalize_page(basename($script));
}

function pccoe_resolved_active_page(?string $override = null): string
{
    if ($override !== null && trim($override) !== '') {
        return pccoe_normalize_page($override);
    }
    return pccoe_current_page();
}

function pccoe_link_is_active(string $href, string $currentPage, string $activePage): bool
{
    if ($href === '#' || strpos($href, 'http') === 0) {
        return false;
    }
    $target = pccoe_normalize_page($href);
    return $target === $currentPage || $target === $activePage;
}

function pccoe_group_is_active(array $group, string $currentPage, string $activePage, string $sidebarSection = ''): bool
{
    if (!empty($group['href']) && $group['href'] !== '#') {
        if (pccoe_link_is_active($group['href'], $currentPage, $activePage)) {
            return true;
        }
    }
    foreach ($group['items'] ?? [] as $sub) {
        if (pccoe_link_is_active($sub['href'], $currentPage, $activePage)) {
            return true;
        }
    }
    if ($sidebarSection !== '' && strtolower($sidebarSection) === strtolower($group['key'])) {
        return true;
    }
    return false;
}
