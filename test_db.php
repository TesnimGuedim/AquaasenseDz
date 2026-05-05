<?php
// AquaSense DZ — Database connection tester
// Visit: http://localhost/aquasense/test_db.php
// DELETE this file after everything works!

require_once __DIR__ . '/includes/config.php';

echo "<h2>AquaSense DZ — DB Test</h2>";

// 1. Test connection
try {
    $pdo = DB::get();
    echo "<p style='color:green'>✅ Database connection: OK</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ DB Connection failed: " . $e->getMessage() . "</p>";
    exit;
}

// 2. Check tables
$tables = ['users','reports','notifications','neighborhood_data','sustainability_results','suggestions','otp_tokens','user_sessions'];
foreach ($tables as $t) {
    try {
        $count = DB::one("SELECT COUNT(*) as n FROM `$t`");
        echo "<p style='color:green'>✅ Table <b>$t</b>: {$count['n']} rows</p>";
    } catch (Exception $e) {
        echo "<p style='color:red'>❌ Table <b>$t</b> missing or broken: " . $e->getMessage() . "</p>";
    }
}

// 3. Check columns on otp_tokens
try {
    $cols = DB::all("SHOW COLUMNS FROM otp_tokens");
    $colNames = array_column($cols, 'Field');
    echo "<p>otp_tokens columns: " . implode(', ', $colNames) . "</p>";
    if (in_array('email', $colNames)) {
        echo "<p style='color:green'>✅ otp_tokens.email column: EXISTS</p>";
    } else {
        echo "<p style='color:red'>❌ otp_tokens.email column: MISSING — run database.sql again</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>❌ " . $e->getMessage() . "</p>";
}

// 4. Check sessions table
try {
    $cols = DB::all("SHOW COLUMNS FROM user_sessions");
    $colNames = array_column($cols, 'Field');
    echo "<p>user_sessions columns: " . implode(', ', $colNames) . "</p>";
    echo "<p style='color:green'>✅ user_sessions table: OK</p>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ user_sessions: " . $e->getMessage() . "</p>";
}

// 5. Check users
try {
    $users = DB::all("SELECT id, full_name, email, role FROM users");
    echo "<h3>Users in DB:</h3><ul>";
    foreach ($users as $u) {
        echo "<li>{$u['role']}: {$u['full_name']} — {$u['email']}</li>";
    }
    echo "</ul>";
} catch (Exception $e) {
    echo "<p style='color:red'>❌ " . $e->getMessage() . "</p>";
}

echo "<hr><p style='color:orange'>⚠️ Delete test_db.php after debugging!</p>";
