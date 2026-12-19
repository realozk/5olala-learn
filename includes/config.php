<?php
// Site-wide settings that are the same on every computer.
// Database details differ per computer, so they live in db.local.php instead.

const SITE_NAME = '5olala Learn';

// The ten pages from CONTRACT section 2. The header, the footer site map and
// safe_next() all read this list, so a page name is written in one place only.
const PAGES = [
    'home'        => ['file' => 'index.php',       'label' => 'Home'],
    'catalog'     => ['file' => 'catalog.php',     'label' => 'Catalog'],
    'course'      => ['file' => 'course.php',      'label' => 'Course'],
    'lesson'      => ['file' => 'lesson.php',      'label' => 'Lesson'],
    'help'        => ['file' => 'help.php',        'label' => 'Help'],
    'register'    => ['file' => 'register.php',    'label' => 'Register'],
    'login'       => ['file' => 'login.php',       'label' => 'Log in'],
    'dashboard'   => ['file' => 'dashboard.php',   'label' => 'Dashboard'],
    'leaderboard' => ['file' => 'leaderboard.php', 'label' => 'Leaderboard'],
    'settings'    => ['file' => 'settings.php',    'label' => 'Settings'],
];
