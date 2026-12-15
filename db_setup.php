<?php
/**
 * Cloudflare D1 Database Setup & Health Check Tool
 * Movie Seat Reservation System
 */

include_once __DIR__ . '/admin/db_connect.php';

$cf_api_token  = cf_get_env('CF_API_TOKEN') ?: cf_get_env('CLOUDFLARE_API_TOKEN');
$cf_account_id = cf_get_env('CF_ACCOUNT_ID') ?: cf_get_env('CLOUDFLARE_ACCOUNT_ID');
$cf_d1_db_id   = cf_get_env('CF_D1_DATABASE_ID') ?: cf_get_env('CLOUDFLARE_D1_DATABASE_ID');

$is_d1 = ($conn instanceof CloudflareD1_Wrapper);
$conn_status = false;
$conn_error = '';
$db_engine = $is_d1 ? 'Cloudflare D1 (Serverless SQLite)' : (($conn instanceof mysqli) ? 'MySQL / MariaDB' : 'Local SQLite Fallback');
$d1_info = [];
$existing_tables = [];
$admin_status = false;
$import_result = null;

// Helper to fetch Cloudflare D1 metadata
if ($is_d1 && function_exists('curl_init')) {
    $ch = curl_init("https://api.cloudflare.com/client/v4/accounts/{$cf_account_id}/d1/database/{$cf_d1_db_id}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $cf_api_token,
        'Content-Type: application/json'
    ]);
    $meta_raw = curl_exec($ch);
    curl_close($ch);
    if ($meta_raw) {
        $meta_json = json_decode($meta_raw, true);
        if (!empty($meta_json['success']) && !empty($meta_json['result'])) {
            $d1_info = $meta_json['result'];
        } elseif (!empty($meta_json['errors'][0]['message'])) {
            $conn_error = $meta_json['errors'][0]['message'];
        }
    }
}

// Handle 1-Click Import / Re-seed Action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import_sql' && $conn && method_exists($conn, 'query')) {
    $sql_file = __DIR__ . '/database/theater_db_d1.sql';
    if (!file_exists($sql_file)) {
        $import_result = [
            'success' => false,
            'message' => 'database/theater_db_d1.sql file not found.'
        ];
    } else {
        $sql_content = file_get_contents($sql_file);
        if ($is_d1) {
            $res = $conn->request($sql_content);
            if ($res && !empty($res['success'])) {
                $import_result = [
                    'success' => true,
                    'executed' => isset($res['result']) ? count($res['result']) : 1,
                    'failed' => 0
                ];
            } else {
                $import_result = [
                    'success' => false,
                    'message' => $conn->error ?: 'Failed to execute D1 SQL batch.'
                ];
            }
        } else {
            $lines = explode("\n", $sql_content);
            $buffer = '';
            $executed = 0;
            $failed = 0;
            foreach ($lines as $line) {
                $trim = trim($line);
                if ($trim === '' || strpos($trim, '--') === 0) continue;
                $buffer .= ' ' . $line;
                if (substr(rtrim($trim), -1) === ';') {
                    if (@$conn->query(trim($buffer))) {
                        $executed++;
                    } else {
                        $failed++;
                    }
                    $buffer = '';
                }
            }
            $import_result = [
                'success' => true,
                'executed' => $executed,
                'failed' => $failed
            ];
        }
    }
}

// Inspect tables & row counts
if ($conn && method_exists($conn, 'query')) {
    $tables_res = @$conn->query("SHOW TABLES");
    if ($tables_res && is_object($tables_res) && method_exists($tables_res, 'fetch_row')) {
        $conn_status = true;
        while ($row = $tables_res->fetch_row()) {
            $tname = $row[0];
            $cnt_res = @$conn->query("SELECT COUNT(*) FROM `{$tname}`");
            $cnt = ($cnt_res && $r = $cnt_res->fetch_row()) ? (int)$r[0] : 0;
            $existing_tables[$tname] = $cnt;
        }
        if (isset($existing_tables['users'])) {
            $user_res = @$conn->query("SELECT id FROM users WHERE username = 'admin' LIMIT 1");
            if ($user_res && $user_res->num_rows > 0) {
                $admin_status = true;
            }
        }
    } elseif ($is_d1 && $conn->error !== '') {
        $conn_error = $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cloudflare D1 Setup & Health Check | Movie Seat Reservation</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1f1c2c 0%, #2c3e50 100%);
            min-height: 100vh;
            color: #333;
            padding: 40px 15px;
        }
        .main-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.35);
            background: #ffffff;
            overflow: hidden;
        }
        .header-section {
            background: linear-gradient(135deg, #f38020 0%, #e55300 100%);
            color: #ffffff;
            padding: 25px 30px;
        }
        .status-badge {
            font-size: 0.95rem;
            padding: 6px 14px;
            border-radius: 20px;
        }
        .table th, .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
<div class="container" style="max-width: 900px;">
    <div class="card main-card">
        <div class="header-section text-center">
            <h2><i class="fas fa-cloud mr-2"></i> Cloudflare D1 Setup & Health Check</h2>
            <p class="mb-0 text-light">Movie Seat Reservation System - Render & Cloudflare D1 Integration</p>
        </div>
        <div class="card-body p-4">

            <?php if ($import_result): ?>
                <?php if ($import_result['success']): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <h5><i class="fas fa-check-circle mr-2"></i> Database Schema & Seed Synced!</h5>
                        <p class="mb-0">Executed <strong><?php echo (int)$import_result['executed']; ?></strong> SQL statements successfully.</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger" role="alert">
                        <h5><i class="fas fa-exclamation-triangle mr-2"></i> Sync Failed</h5>
                        <p class="mb-0"><?php echo htmlspecialchars($import_result['message']); ?></p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold"><i class="fas fa-network-wired mr-2 text-primary"></i> Connection Status</span>
                    <?php if ($conn_status && $is_d1): ?>
                        <span class="badge badge-success status-badge"><i class="fas fa-check-circle mr-1"></i> Connected to Cloudflare D1</span>
                    <?php elseif ($conn_status): ?>
                        <span class="badge badge-warning status-badge"><i class="fas fa-database mr-1"></i> <?php echo htmlspecialchars($db_engine); ?></span>
                    <?php else: ?>
                        <span class="badge badge-danger status-badge"><i class="fas fa-times-circle mr-1"></i> Disconnected</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">Active Engine:</small>
                            <strong><?php echo htmlspecialchars($db_engine); ?></strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">Cloudflare D1 Database Name:</small>
                            <strong><?php echo htmlspecialchars($d1_info['name'] ?? ($is_d1 ? 'movies-seat-reservation-system' : 'N/A (Local Mode)')); ?></strong>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">CF_ACCOUNT_ID:</small>
                            <code><?php echo $cf_account_id !== '' ? htmlspecialchars(substr($cf_account_id, 0, 8) . '...' . substr($cf_account_id, -4)) : 'Not Set'; ?></code>
                        </div>
                        <div class="col-md-6 mb-2">
                            <small class="text-muted d-block">CF_D1_DATABASE_ID:</small>
                            <code><?php echo $cf_d1_db_id !== '' ? htmlspecialchars($cf_d1_db_id) : 'Not Set'; ?></code>
                        </div>
                    </div>

                    <?php if (!empty($d1_info)): ?>
                        <hr>
                        <div class="row">
                            <div class="col-md-4">
                                <small class="text-muted d-block">Region:</small>
                                <span class="badge badge-info"><?php echo htmlspecialchars($d1_info['running_in_region'] ?? 'Global'); ?></span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Version:</small>
                                <span><?php echo htmlspecialchars($d1_info['version'] ?? 'production'); ?></span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Storage Size:</small>
                                <span><?php echo isset($d1_info['file_size']) ? number_format((int)$d1_info['file_size'] / 1024, 1) . ' KB' : 'N/A'; ?></span>
                            </div>
                        </div>
                    <?php elseif (!$is_d1): ?>
                        <div class="alert alert-info mt-3 mb-0">
                            <strong>Cloudflare D1 Env Vars Not Configured Here:</strong> Set <code>CF_API_TOKEN</code>, <code>CF_ACCOUNT_ID</code>, and <code>CF_D1_DATABASE_ID</code> in Render Environment Variables to connect to Cloudflare D1.
                        </div>
                    <?php elseif (!$conn_status): ?>
                        <div class="alert alert-warning mt-3 mb-0">
                            <strong>Connection Error:</strong> <?php echo htmlspecialchars($conn_error ?: 'Could not connect to Cloudflare D1 API.'); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($conn_status): ?>
                <div class="card mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <span class="font-weight-bold"><i class="fas fa-table mr-2 text-primary"></i> Database Schema & Data</span>
                        <span class="badge badge-secondary"><?php echo count($existing_tables); ?> Tables Found</span>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Required Table</th>
                                    <th>Status</th>
                                    <th>Rows</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $required_tables = ['books', 'movies', 'theater', 'theater_settings', 'users'];
                                foreach ($required_tables as $req):
                                    $exists = isset($existing_tables[$req]);
                                    $count = $exists ? $existing_tables[$req] : 0;
                                ?>
                                    <tr>
                                        <td><code><?php echo $req; ?></code></td>
                                        <td>
                                            <?php if ($exists): ?>
                                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i> Ready</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger"><i class="fas fa-times mr-1"></i> Missing</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $count; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-light font-weight-bold">
                        <i class="fas fa-user-shield mr-2 text-primary"></i> Admin Account Status
                    </div>
                    <div class="card-body">
                        <?php if ($admin_status): ?>
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="text-success mb-1"><i class="fas fa-check-circle mr-1"></i> Default Admin Account Active</h6>
                                    <p class="mb-0 text-muted">Username: <strong>admin</strong> | Password: <strong>admin123</strong></p>
                                </div>
                                <a href="admin/login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt mr-1"></i> Go to Admin Login</a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-info-circle mr-1"></i> Admin user not detected yet. Click "Sync / Seed Database" below to initialize tables and default records.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="text-center py-2">
                    <form method="POST" onsubmit="return confirm('Do you want to create any missing tables and insert missing seed rows from theater_db_d1.sql? Existing records will be preserved.');">
                        <input type="hidden" name="action" value="import_sql">
                        <button type="submit" class="btn btn-lg btn-success px-5 font-weight-bold shadow">
                            <i class="fas fa-sync-alt mr-2"></i> Sync / Seed Database (theater_db_d1.sql)
                        </button>
                    </form>
                    <small class="text-muted d-block mt-2">Safely creates missing tables and inserts default seed data without overwriting existing records.</small>
                </div>
            <?php endif; ?>

            <hr class="my-4">

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-outline-primary"><i class="fas fa-home mr-1"></i> Public Website Homepage</a>
                <a href="admin/login.php" class="btn btn-outline-dark"><i class="fas fa-lock mr-1"></i> Admin Login</a>
            </div>

        </div>
    </div>
</div>
</body>
</html>
