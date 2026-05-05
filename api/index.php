<?php
// ============================================================
// AquaSense DZ — API Endpoint
// All AJAX requests come here via POST with action param
// ============================================================

require_once __DIR__ . '/../includes/config.php';
startSecureSession();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {

        // ==================== AUTH ====================

        case 'set_lang':
            $lang = $_POST['lang'] ?? 'fr';
            if (in_array($lang, SUPPORTED_LANGS)) {
                $_SESSION['lang'] = $lang;
                setcookie('lang', $lang, time() + 86400 * 30, '/', '', false, true);
            }
            jsonResponse(['ok' => true]);

        case 'send_otp':
            $email = trim($_POST['email'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                jsonResponse(['ok' => false, 'msg' => 'Adresse email invalide'], 400);
            }
            // Generate 6-digit OTP
            $otp     = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expires = date('Y-m-d H:i:s', time() + OTP_LIFETIME);
            // Delete old tokens for this email
            DB::query('DELETE FROM otp_tokens WHERE email = ?', [$email]);
            DB::insert('INSERT INTO otp_tokens (email, token, expires_at) VALUES (?, ?, ?)', [$email, $otp, $expires]);

            // Send OTP via email (free — PHP mail())
            $subject = 'AquaSense DZ — Code de vérification';
            $body    = "Bonjour,\n\n"
                     . "Votre code de vérification AquaSense DZ est :\n\n"
                     . "    $otp\n\n"
                     . "Ce code est valable 5 minutes.\n"
                     . "Ne le partagez avec personne.\n\n"
                     . "— AquaSense DZ\n"
                     . "Biskra, Algérie";
            $headers = implode("\r\n", [
                'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM_EMAIL . '>',
                'Reply-To: ' . MAIL_FROM_EMAIL,
                'Content-Type: text/plain; charset=UTF-8',
                'X-Mailer: AquaSense-DZ',
            ]);
            $sent = mail($email, $subject, $body, $headers);
            if (!$sent) {
                error_log("Email OTP failed to: $email");
                jsonResponse(['ok' => false, 'msg' => 'Échec de l\'envoi de l\'email. Réessayez.'], 500);
            }
            jsonResponse(['ok' => true, 'msg' => 'Code envoyé à ' . $email]);

        case 'verify_otp':
            $email = trim($_POST['email'] ?? '');
            $token = trim($_POST['token'] ?? '');
            $row = DB::one(
                'SELECT * FROM otp_tokens WHERE email = ? AND token = ? AND used = 0 AND expires_at > NOW()',
                [$email, $token]
            );
            if (!$row) {
                jsonResponse(['ok' => false, 'msg' => 'Code OTP invalide ou expiré'], 401);
            }
            DB::query('UPDATE otp_tokens SET used = 1 WHERE id = ?', [$row['id']]);
            // Find or create citizen user
            $user = DB::one('SELECT * FROM users WHERE email = ? AND role = "citizen"', [$email]);
            if (!$user) {
                jsonResponse(['ok' => false, 'need_register' => true, 'email' => $email]);
            }
            $_SESSION['user'] = $user;
            DB::query('UPDATE users SET last_login = NOW() WHERE id = ?', [$user['id']]);
            jsonResponse(['ok' => true, 'user' => sanitizeUser($user)]);

        case 'register_citizen':
            $name         = trim($_POST['name'] ?? '');
            $email        = trim($_POST['email'] ?? '');
            $neighborhood = trim($_POST['neighborhood'] ?? '');
            $password     = $_POST['password'] ?? '';
            if (!$name || !$email || !$neighborhood || !$password) {
                jsonResponse(['ok' => false, 'msg' => 'Champs requis manquants'], 400);
            }
            if (strlen($password) < 6) {
                jsonResponse(['ok' => false, 'msg' => 'Mot de passe trop court (min 6 caractères)'], 400);
            }
            $exists = DB::one('SELECT id FROM users WHERE email = ? AND role = "citizen"', [$email]);
            if ($exists) {
                jsonResponse(['ok' => false, 'msg' => 'Cet email est déjà enregistré'], 409);
            }
            $initial = mb_substr($name, 0, 1, 'UTF-8');
            $hash    = password_hash($password, PASSWORD_BCRYPT);
            $id = DB::insert(
                'INSERT INTO users (full_name, email, password_hash, role, neighborhood, avatar_initial) VALUES (?, ?, ?, "citizen", ?, ?)',
                [$name, $email, $hash, $neighborhood, $initial]
            );
            $user = DB::one('SELECT * FROM users WHERE id = ?', [$id]);
            $_SESSION['user'] = $user;
            jsonResponse(['ok' => true, 'user' => sanitizeUser($user)]);

        case 'check_role_registered':
            $role = trim($_POST['role'] ?? '');
            $allowed = ['employee','director','admin','analyst'];
            if (!in_array($role, $allowed)) {
                jsonResponse(['ok' => false, 'msg' => 'Rôle invalide'], 400);
            }
            $exists = DB::one('SELECT id FROM users WHERE role = ? LIMIT 1', [$role]);
            jsonResponse(['ok' => true, 'registered' => (bool)$exists]);

        case 'register_staff':
            $name  = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $role  = trim($_POST['role'] ?? '');
            $allowed = ['employee','director','admin','analyst'];
            if (!$name || !$email || !$pass || !in_array($role, $allowed)) {
                jsonResponse(['ok' => false, 'msg' => 'Champs requis manquants ou rôle invalide'], 400);
            }
            // Only one account per role allowed
            $exists = DB::one('SELECT id FROM users WHERE role = ?', [$role]);
            if ($exists) {
                jsonResponse(['ok' => false, 'msg' => 'Un compte existe déjà pour ce rôle'], 409);
            }
            if (strlen($pass) < 6) {
                jsonResponse(['ok' => false, 'msg' => 'Mot de passe trop court (min 6 caractères)'], 400);
            }
            $emailExists = DB::one('SELECT id FROM users WHERE email = ?', [$email]);
            if ($emailExists) {
                jsonResponse(['ok' => false, 'msg' => 'Cet email est déjà utilisé'], 409);
            }
            $hash    = password_hash($pass, PASSWORD_BCRYPT);
            $initial = mb_substr($name, 0, 1, 'UTF-8');
            $id = DB::insert(
                'INSERT INTO users (full_name, email, password_hash, role, avatar_initial, is_active) VALUES (?, ?, ?, ?, ?, 1)',
                [$name, $email, $hash, $role, $initial]
            );
            $user = DB::one('SELECT * FROM users WHERE id = ?', [$id]);
            $_SESSION['user'] = $user;
            DB::query('UPDATE users SET last_login = NOW() WHERE id = ?', [$id]);
            jsonResponse(['ok' => true, 'user' => sanitizeUser($user)]);

        case 'login_citizen':
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            if (!$email || !$pass) {
                jsonResponse(['ok' => false, 'msg' => 'Email et mot de passe requis'], 400);
            }
            $user = DB::one('SELECT * FROM users WHERE email = ? AND role = "citizen"', [$email]);
            if (!$user || !$user['password_hash'] || !password_verify($pass, $user['password_hash'])) {
                jsonResponse(['ok' => false, 'msg' => 'Email ou mot de passe incorrect'], 401);
            }
            if (!$user['is_active']) {
                jsonResponse(['ok' => false, 'msg' => 'Compte désactivé'], 403);
            }
            $_SESSION['user'] = $user;
            DB::query('UPDATE users SET last_login = NOW() WHERE id = ?', [$user['id']]);
            jsonResponse(['ok' => true, 'user' => sanitizeUser($user)]);

        case 'login_staff':
            $email = trim($_POST['email'] ?? '');
            $pass  = $_POST['password'] ?? '';
            $user  = DB::one('SELECT * FROM users WHERE email = ? AND role IN ("employee","director","admin","analyst")', [$email]);
            if (!$user || !password_verify($pass, $user['password_hash'])) {
                jsonResponse(['ok' => false, 'msg' => 'Identifiants incorrects'], 401);
            }
            if (!$user['is_active']) {
                jsonResponse(['ok' => false, 'msg' => 'Compte désactivé'], 403);
            }
            $_SESSION['user'] = $user;
            DB::query('UPDATE users SET last_login = NOW() WHERE id = ?', [$user['id']]);
            jsonResponse(['ok' => true, 'user' => sanitizeUser($user)]);

        case 'logout':
            session_destroy();
            jsonResponse(['ok' => true]);

        case 'check_session':
            $user = currentUser();
            if ($user) {
                // Refresh from DB
                $fresh = DB::one('SELECT * FROM users WHERE id = ?', [$user['id']]);
                if ($fresh) {
                    $_SESSION['user'] = $fresh;
                    jsonResponse(['ok' => true, 'user' => sanitizeUser($fresh)]);
                }
            }
            jsonResponse(['ok' => false]);

        // ==================== REPORTS ====================

        case 'get_reports':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false, 'msg' => 'Non authentifié'], 401);
            $role = $user['role'];
            if ($role === 'citizen') {
                $rows = DB::all(
                    'SELECT r.*, u.full_name as user_name FROM reports r JOIN users u ON r.user_id = u.id WHERE r.user_id = ? ORDER BY r.created_at DESC',
                    [$user['id']]
                );
            } else {
                $rows = DB::all(
                    'SELECT r.*, u.full_name as user_name FROM reports r JOIN users u ON r.user_id = u.id ORDER BY r.created_at DESC'
                );
            }
            jsonResponse(['ok' => true, 'data' => $rows]);

        case 'submit_report':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false, 'msg' => 'Non authentifié'], 401);
            $type  = trim($_POST['problem_type'] ?? '');
            $hood  = trim($_POST['neighborhood'] ?? '');
            $desc  = trim($_POST['description'] ?? '');
            if (!$type || !$hood || !$desc) {
                jsonResponse(['ok' => false, 'msg' => 'Champs requis manquants'], 400);
            }
            // Handle photo upload
            $photoPath = null;
            if (!empty($_FILES['photo']['tmp_name'])) {
                $uploadDir = __DIR__ . '/../uploads/reports/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $filename = 'report_' . time() . '_' . random_int(1000, 9999) . '.' . strtolower($ext);
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
                    $photoPath = 'uploads/reports/' . $filename;
                }
            }
            $id = DB::insert(
                'INSERT INTO reports (user_id, problem_type, neighborhood, description, photo_path) VALUES (?, ?, ?, ?, ?)',
                [$user['id'], $type, $hood, $desc, $photoPath]
            );
            jsonResponse(['ok' => true, 'id' => $id]);

        case 'update_report_status':
            $user = currentUser();
            if (!$user || !in_array($user['role'], ['employee', 'director', 'admin'])) {
                jsonResponse(['ok' => false, 'msg' => 'Non autorisé'], 403);
            }
            $id     = (int)($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';
            $notes  = trim($_POST['notes'] ?? '');
            $validStatuses = ['new', 'progress', 'done', 'deferred'];
            if (!$id || !in_array($status, $validStatuses)) {
                jsonResponse(['ok' => false, 'msg' => 'Données invalides'], 400);
            }
            DB::query('UPDATE reports SET status = ?, notes = ?, assigned_to = ? WHERE id = ?',
                [$status, $notes, $user['id'], $id]);
            jsonResponse(['ok' => true]);

        case 'rate_report':
            $user = currentUser();
            if (!$user || $user['role'] !== 'citizen') {
                jsonResponse(['ok' => false, 'msg' => 'Non autorisé'], 403);
            }
            $id     = (int)($_POST['id'] ?? 0);
            $rating = (int)($_POST['rating'] ?? 0);
            if (!$id || $rating < 1 || $rating > 5) {
                jsonResponse(['ok' => false, 'msg' => 'Note invalide'], 400);
            }
            DB::query('UPDATE reports SET rating = ? WHERE id = ? AND user_id = ? AND status = "done"',
                [$rating, $id, $user['id']]);
            jsonResponse(['ok' => true]);

        case 'get_report_stats':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false], 401);
            $where = $user['role'] === 'citizen' ? 'WHERE user_id = ' . (int)$user['id'] : '';
            $stats = DB::one("SELECT
                COUNT(*) as total,
                SUM(status='done') as done,
                SUM(status='progress') as progress,
                SUM(status='new') as new_count,
                SUM(status='deferred') as deferred,
                ROUND(AVG(CASE WHEN status='done' AND updated_at > created_at
                    THEN TIMESTAMPDIFF(HOUR, created_at, updated_at) END), 1) as avg_resolution_hours
                FROM reports $where");
            $byType = DB::all("SELECT problem_type, COUNT(*) as cnt FROM reports $where GROUP BY problem_type ORDER BY cnt DESC");
            $byHood = DB::all("SELECT neighborhood, COUNT(*) as cnt FROM reports $where GROUP BY neighborhood ORDER BY cnt DESC LIMIT 10");
            $byStatus = DB::all("SELECT neighborhood,
                SUM(status='done') as done, SUM(status='new') as new_count,
                SUM(status='progress') as progress, SUM(status='deferred') as deferred,
                COUNT(*) as total
                FROM reports $where GROUP BY neighborhood ORDER BY total DESC");
            jsonResponse(['ok' => true, 'stats' => $stats, 'byType' => $byType, 'byHood' => $byHood, 'byStatus' => $byStatus]);

        // ==================== NOTIFICATIONS ====================

        case 'get_notifications':
            $notifs = DB::all('SELECT * FROM notifications ORDER BY created_at DESC');
            jsonResponse(['ok' => true, 'data' => $notifs]);

        case 'create_notification':
            $user = currentUser();
            if (!$user || !in_array($user['role'], ['director', 'admin', 'employee'])) {
                jsonResponse(['ok' => false, 'msg' => 'Non autorisé'], 403);
            }
            $titleAr = trim($_POST['title_ar'] ?? '');
            $titleFr = trim($_POST['title_fr'] ?? '');
            $msgAr   = trim($_POST['message_ar'] ?? '');
            $msgFr   = trim($_POST['message_fr'] ?? '');
            $type    = $_POST['type'] ?? 'info';
            $hoods   = json_encode(json_decode($_POST['neighborhoods'] ?? '[]'));
            if (!$titleAr || !$msgAr) {
                jsonResponse(['ok' => false, 'msg' => 'Champs requis manquants'], 400);
            }
            DB::insert(
                'INSERT INTO notifications (title_ar, title_fr, message_ar, message_fr, type, neighborhoods, created_by) VALUES (?,?,?,?,?,?,?)',
                [$titleAr, $titleFr, $msgAr, $msgFr, $type, $hoods, $user['id']]
            );
            jsonResponse(['ok' => true]);

        case 'delete_notification':
            $user = currentUser();
            if (!$user || !in_array($user['role'], ['director', 'admin'])) {
                jsonResponse(['ok' => false], 403);
            }
            $id = (int)($_POST['id'] ?? 0);
            DB::query('DELETE FROM notifications WHERE id = ?', [$id]);
            jsonResponse(['ok' => true]);

        // ==================== NEIGHBORHOOD DATA ====================

        case 'get_neighborhood_data':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false], 401);
            $hood = $_GET['neighborhood'] ?? null;
            if ($hood) {
                $rows = DB::all('SELECT * FROM neighborhood_data WHERE neighborhood = ? ORDER BY sample_date DESC LIMIT 30', [$hood]);
            } else {
                $rows = DB::all('SELECT nd.*, u.full_name as recorded_by_name FROM neighborhood_data nd LEFT JOIN users u ON nd.recorded_by = u.id ORDER BY nd.created_at DESC LIMIT 50');
            }
            jsonResponse(['ok' => true, 'data' => $rows]);

        case 'save_neighborhood_data':
            $user = currentUser();
            if (!$user || !in_array($user['role'], ['analyst', 'director', 'admin'])) {
                jsonResponse(['ok' => false, 'msg' => 'Non autorisé'], 403);
            }
            $hood     = trim($_POST['neighborhood'] ?? '');
            $ph       = (float)($_POST['ph'] ?? 0);
            $turb     = (float)($_POST['turbidity'] ?? 0);
            $chlorine = (float)($_POST['chlorine'] ?? 0);
            $pressure = (float)($_POST['pressure'] ?? 0);
            $flow     = (float)($_POST['flow_rate'] ?? 0);
            $date     = $_POST['sample_date'] ?? date('Y-m-d');
            $notes    = trim($_POST['notes'] ?? '');
            if (!$hood) jsonResponse(['ok' => false, 'msg' => 'Quartier requis'], 400);
            DB::insert(
                'INSERT INTO neighborhood_data (neighborhood, ph, turbidity, chlorine, pressure, flow_rate, sample_date, recorded_by, notes) VALUES (?,?,?,?,?,?,?,?,?)',
                [$hood, $ph, $turb, $chlorine, $pressure, $flow, $date, $user['id'], $notes]
            );
            jsonResponse(['ok' => true]);

        // ==================== STAFF (ADMIN) ====================

        case 'get_staff':
            $user = currentUser();
            if (!$user || $user['role'] !== 'admin') jsonResponse(['ok' => false], 403);
            $staff = DB::all("SELECT id, full_name, email, phone, role, is_active, created_at, last_login FROM users WHERE role != 'citizen' ORDER BY created_at DESC");
            jsonResponse(['ok' => true, 'data' => $staff]);

        case 'add_staff':
            $user = currentUser();
            if (!$user || $user['role'] !== 'admin') jsonResponse(['ok' => false], 403);
            $name  = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $role  = $_POST['role'] ?? 'employee';
            $pass  = $_POST['password'] ?? '';
            if (!$name || !$email || !$pass) {
                jsonResponse(['ok' => false, 'msg' => 'Champs requis manquants'], 400);
            }
            if (!in_array($role, ['employee', 'analyst', 'director'])) {
                jsonResponse(['ok' => false, 'msg' => 'Rôle invalide'], 400);
            }
            $exists = DB::one('SELECT id FROM users WHERE email = ?', [$email]);
            if ($exists) jsonResponse(['ok' => false, 'msg' => 'Email déjà utilisé'], 409);
            $hash = password_hash($pass, PASSWORD_BCRYPT, ['cost' => 12]);
            $initial = mb_substr($name, 0, 1, 'UTF-8');
            $id = DB::insert(
                'INSERT INTO users (full_name, email, phone, password_hash, role, avatar_initial) VALUES (?,?,?,?,?,?)',
                [$name, $email, $phone, $hash, $role, $initial]
            );
            jsonResponse(['ok' => true, 'id' => $id]);

        case 'toggle_staff_status':
            $user = currentUser();
            if (!$user || $user['role'] !== 'admin') jsonResponse(['ok' => false], 403);
            $id = (int)($_POST['id'] ?? 0);
            $target = DB::one('SELECT is_active FROM users WHERE id = ?', [$id]);
            if (!$target) jsonResponse(['ok' => false], 404);
            $newStatus = $target['is_active'] ? 0 : 1;
            DB::query('UPDATE users SET is_active = ? WHERE id = ?', [$newStatus, $id]);
            jsonResponse(['ok' => true, 'is_active' => $newStatus]);

        case 'delete_staff':
            $user = currentUser();
            if (!$user || $user['role'] !== 'admin') jsonResponse(['ok' => false], 403);
            $id = (int)($_POST['id'] ?? 0);
            if ($id === $user['id']) jsonResponse(['ok' => false, 'msg' => 'Vous ne pouvez pas vous supprimer vous-même'], 400);
            DB::query('DELETE FROM users WHERE id = ? AND role != "citizen"', [$id]);
            jsonResponse(['ok' => true]);

        // ==================== ANALYST NEIGHBORHOOD DATA ====================

        case 'save_analyst_data':
            $user = currentUser();
            if (!$user || !in_array($user['role'], ['analyst', 'director', 'admin'])) {
                jsonResponse(['ok' => false, 'msg' => 'Non autorisé'], 403);
            }
            $hood       = trim($_POST['neighborhood'] ?? '');
            if (!$hood) jsonResponse(['ok' => false, 'msg' => 'Quartier requis'], 400);

            $fields = [
                'neighborhood'    => $hood,
                'hood_type'       => $_POST['hood_type'] ?? 'new',
                'population'      => (int)($_POST['population'] ?? 0),
                'reading_current' => strlen($_POST['reading_current'] ?? '') ? (float)$_POST['reading_current'] : null,
                'reading_previous'=> strlen($_POST['reading_previous'] ?? '') ? (float)$_POST['reading_previous'] : null,
                'reading_date1'   => $_POST['reading_date1'] ?? null,
                'reading_date2'   => $_POST['reading_date2'] ?? null,
                'demand'          => strlen($_POST['demand'] ?? '') ? (float)$_POST['demand'] : null,
                'distributed'     => strlen($_POST['distributed'] ?? '') ? (float)$_POST['distributed'] : null,
                'input_quantity'  => strlen($_POST['input_quantity'] ?? '') ? (float)$_POST['input_quantity'] : null,
                'pressure'        => strlen($_POST['pressure'] ?? '') ? (float)$_POST['pressure'] : null,
                'flow_rate'       => strlen($_POST['flow_rate'] ?? '') ? (float)$_POST['flow_rate'] : null,
                'pipe_capacity'   => strlen($_POST['pipe_capacity'] ?? '') ? (float)$_POST['pipe_capacity'] : null,
                'is_connected'    => isset($_POST['is_connected']) ? (int)$_POST['is_connected'] : 1,
                'k_factor'        => strlen($_POST['k_factor'] ?? '') ? (float)$_POST['k_factor'] : 1.35,
                'water_quality'   => $_POST['water_quality'] ?? 'good',
                'gps_coordinates' => trim($_POST['gps_coordinates'] ?? '') ?: null,
                'notes'           => trim($_POST['notes'] ?? '') ?: null,
                'sample_date'     => $_POST['reading_date2'] ?? date('Y-m-d'),
                'recorded_by'     => $user['id'],
            ];

            $id = DB::insert(
                'INSERT INTO neighborhood_data
                 (neighborhood, hood_type, population, reading_current, reading_previous,
                  reading_date1, reading_date2, demand, distributed, input_quantity,
                  pressure, flow_rate, pipe_capacity, is_connected, k_factor,
                  water_quality, gps_coordinates, notes, sample_date, recorded_by)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                array_values($fields)
            );
            jsonResponse(['ok' => true, 'id' => $id]);

        case 'get_analyst_data':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false], 401);
            $hood = $_GET['neighborhood'] ?? null;
            if ($hood) {
                $rows = DB::all(
                    'SELECT nd.*, u.full_name as recorded_by_name
                     FROM neighborhood_data nd
                     LEFT JOIN users u ON nd.recorded_by = u.id
                     WHERE nd.neighborhood = ?
                     ORDER BY nd.created_at DESC LIMIT 30',
                    [$hood]
                );
            } else {
                $rows = DB::all(
                    'SELECT nd.*, u.full_name as recorded_by_name
                     FROM neighborhood_data nd
                     LEFT JOIN users u ON nd.recorded_by = u.id
                     ORDER BY nd.created_at DESC LIMIT 100'
                );
            }
            jsonResponse(['ok' => true, 'data' => $rows]);

        case 'save_sustainability':
            $user = currentUser();
            if (!$user || !in_array($user['role'], ['analyst', 'director', 'admin'])) {
                jsonResponse(['ok' => false, 'msg' => 'Non autorisé'], 403);
            }
            $hood    = trim($_POST['neighborhood'] ?? '');
            $score   = (float)($_POST['score'] ?? 0);
            $class   = $_POST['class'] ?? 'unsustainable';
            $data    = $_POST['analysis_data'] ?? '{}';
            $ht      = $_POST['hood_type'] ?? 'new';
            $waste   = strlen($_POST['waste_index'] ?? '') ? (float)$_POST['waste_index'] : null;
            $cov     = strlen($_POST['coverage'] ?? '') ? (float)$_POST['coverage'] : null;
            $pres    = strlen($_POST['pressure'] ?? '') ? (float)$_POST['pressure'] : null;
            $flow    = strlen($_POST['flow_rate'] ?? '') ? (float)$_POST['flow_rate'] : null;
            $dev     = strlen($_POST['deviation_rate'] ?? '') ? (float)$_POST['deviation_rate'] : null;
            $conn    = isset($_POST['is_connected']) ? (int)$_POST['is_connected'] : 1;
            $wq      = $_POST['water_quality'] ?? 'good';

            if (!$hood) jsonResponse(['ok' => false, 'msg' => 'Quartier requis'], 400);
            $valid_classes = ['sustainable','semi','unsustainable'];
            if (!in_array($class, $valid_classes)) $class = 'unsustainable';

            // Upsert
            $existing = DB::one('SELECT id FROM sustainability_results WHERE neighborhood = ?', [$hood]);
            if ($existing) {
                DB::query(
                    'UPDATE sustainability_results SET
                     hood_type=?, sustainability_score=?, sustainability_class=?,
                     waste_index=?, coverage=?, pressure=?, flow_rate=?, deviation_rate=?,
                     is_connected=?, water_quality=?, analysis_data=?, computed_by=?
                     WHERE neighborhood=?',
                    [$ht, $score, $class, $waste, $cov, $pres, $flow, $dev, $conn, $wq, $data, $user['id'], $hood]
                );
            } else {
                DB::insert(
                    'INSERT INTO sustainability_results
                     (neighborhood, hood_type, sustainability_score, sustainability_class,
                      waste_index, coverage, pressure, flow_rate, deviation_rate,
                      is_connected, water_quality, analysis_data, computed_by)
                     VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',
                    [$hood, $ht, $score, $class, $waste, $cov, $pres, $flow, $dev, $conn, $wq, $data, $user['id']]
                );
            }
            jsonResponse(['ok' => true]);

        case 'get_sustainability':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false], 401);
            $rows = DB::all(
                'SELECT sr.*, u.full_name as analyst_name
                 FROM sustainability_results sr
                 LEFT JOIN users u ON sr.computed_by = u.id
                 ORDER BY sr.sustainability_score DESC'
            );
            jsonResponse(['ok' => true, 'data' => $rows]);

        case 'get_water_quality_reports':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false], 401);
            // Filter for water quality related reports
            $rows = DB::all(
                "SELECT r.*, u.full_name as user_name
                 FROM reports r
                 JOIN users u ON r.user_id = u.id
                 WHERE r.problem_type IN ('مياه ملوثة أو غير صالحة للشرب','تسرب مياه الشرب','انقطاع المياه','ضغط منخفض جداً','عطل في الضخ','تلف أنبوب رئيسي','المياه الصالحة للشرب')
                 ORDER BY r.created_at DESC LIMIT 50"
            );
            jsonResponse(['ok' => true, 'data' => $rows]);

        // ==================== SUGGESTIONS ====================

        case 'submit_suggestion':
            $user = currentUser();
            if (!$user || $user['role'] !== 'citizen') jsonResponse(['ok' => false], 403);
            $content  = trim($_POST['content'] ?? '');
            $category = trim($_POST['category'] ?? '');
            if (!$content) jsonResponse(['ok' => false, 'msg' => 'Contenu requis'], 400);
            DB::insert('INSERT INTO suggestions (user_id, content, category) VALUES (?,?,?)', [$user['id'], $content, $category]);
            jsonResponse(['ok' => true]);

        case 'get_suggestions':
            $user = currentUser();
            if (!$user) jsonResponse(['ok' => false], 401);
            if ($user['role'] === 'citizen') {
                $rows = DB::all('SELECT * FROM suggestions WHERE user_id = ? ORDER BY created_at DESC', [$user['id']]);
            } else {
                $rows = DB::all('SELECT s.*, u.full_name FROM suggestions s JOIN users u ON s.user_id = u.id ORDER BY s.created_at DESC');
            }
            jsonResponse(['ok' => true, 'data' => $rows]);

        // ==================== CONTACT FORM ====================

        case 'send_contact':
            $name    = htmlspecialchars(trim($_POST['name'] ?? ''));
            $email   = htmlspecialchars(trim($_POST['email'] ?? ''));
            $message = htmlspecialchars(trim($_POST['message'] ?? ''));
            if (!$name || !$email || !$message) {
                jsonResponse(['ok' => false, 'msg' => 'Champs requis manquants'], 400);
            }
            // Send email
            $to      = APP_EMAIL;
            $subject = "AquaSense DZ — Message de $name";
            $body    = "Nom: $name\nEmail: $email\n\nMessage:\n$message";
            $headers = "From: noreply@aquasensedz.dz\r\nReply-To: $email";
            mail($to, $subject, $body, $headers);
            jsonResponse(['ok' => true]);

        default:
            jsonResponse(['ok' => false, 'msg' => 'Action inconnue'], 404);
    }
} catch (\PDOException $e) {
    error_log('DB Error: ' . $e->getMessage());
    jsonResponse(['ok' => false, 'msg' => 'Erreur de base de données'], 500);
} catch (\Throwable $e) {
    error_log('Error: ' . $e->getMessage());
    jsonResponse(['ok' => false, 'msg' => 'Erreur serveur'], 500);
}

// ============================================================
// Helpers
// ============================================================
function sanitizeUser(array $user): array {
    unset($user['password_hash']);
    return $user;
}
