<?php
// =============================
// CONFIGURATION ESMB AUTOMOBILE
// =============================

// ---- 1. BASE DE DONNÉES ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'esmb_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// ---- 2. SMTP (PHPMailer + Gmail) ----
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'mbowtidiane013@gmail.com');  // ton adresse Gmail
define('SMTP_PASS', 'Tidiane031103');  // ⚠️ à remplacer par ton mot de passe d’application Gmail
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');

// ---- 3. ADMIN ----
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'ChangeMe123!');

// ---- 4. AUTRES ----
define('SITE_NAME', 'ESMB AUTOMOBILE');
define('UPLOAD_DIR', __DIR__ . '/uploads');

// Fuseau horaire
date_default_timezone_set('Africa/Dakar');
