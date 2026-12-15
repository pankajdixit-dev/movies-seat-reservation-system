<?php
// Disable PHP 8.1+ mysqli exception throwing so optional MySQL fallback doesn't trigger fatal 500 errors
if (function_exists('mysqli_report')) {
    mysqli_report(MYSQLI_REPORT_OFF);
}

if (!function_exists('cf_get_env')) {
    function cf_get_env($key, $default = '') {
        $val = getenv($key);
        if ($val !== false && $val !== '') {
            return $val;
        }
        if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
            return $_ENV[$key];
        }
        if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
            return $_SERVER[$key];
        }
        return $default;
    }
}

if (!class_exists('DB_Result')) {
    class DB_Result {
        public $num_rows = 0;
        private $rows = [];
        private $index = 0;

        /**
         * @param array<int, array<string, mixed>> $assoc_rows
         */
        public function __construct($assoc_rows = []) {
            if (is_array($assoc_rows)) {
                foreach ($assoc_rows as $r) {
                    if (is_array($r)) {
                        $this->rows[] = $r;
                    }
                }
                $this->num_rows = count($this->rows);
            }
        }

        public static function fromSQLite3Result($res) {
            $rows = [];
            try {
                if ($res && is_object($res) && method_exists($res, 'fetchArray')) {
                    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
                        $rows[] = $row;
                    }
                }
            } catch (Throwable $e) {}
            return new self($rows);
        }

        public function fetch_assoc() {
            if ($this->index < $this->num_rows) {
                return $this->rows[$this->index++];
            }
            return null;
        }

        public function fetch_row() {
            if ($this->index < $this->num_rows) {
                return array_values($this->rows[$this->index++]);
            }
            return null;
        }

        public function fetch_array($mode = 3) {
            if ($this->index < $this->num_rows) {
                $assoc = $this->rows[$this->index++];
                if ($mode === 1) { // MYSQLI_ASSOC
                    return $assoc;
                }
                if ($mode === 2) { // MYSQLI_NUM
                    return array_values($assoc);
                }
                // MYSQLI_BOTH (default)
                $both = $assoc;
                $i = 0;
                foreach ($assoc as $v) {
                    $both[$i++] = $v;
                }
                return $both;
            }
            return null;
        }
    }
}

if (!function_exists('translate_mysql_to_sqlite')) {
    function translate_mysql_to_sqlite($sql) {
        $sql = trim((string)$sql);
        if ($sql === '') {
            return '';
        }

        // Convert INSERT IGNORE INTO -> INSERT OR IGNORE INTO
        $sql = preg_replace('/^INSERT\s+IGNORE\s+INTO\b/i', 'INSERT OR IGNORE INTO', $sql);

        // Convert ORDER BY RAND() -> ORDER BY RANDOM()
        $sql = preg_replace('/\bORDER\s+BY\s+RAND\(\)/i', 'ORDER BY RANDOM()', $sql);

        // Convert SHOW TABLES [LIKE '...']
        if (preg_match('/^SHOW\s+TABLES(?:\s+LIKE\s+\'([^\']*)\')?/i', $sql, $m)) {
            $filt = isset($m[1]) ? str_replace('%', '', $m[1]) : '';
            $q = "SELECT name AS Tables_in_db FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'";
            if ($filt !== '') {
                $filt_esc = str_replace("'", "''", $filt);
                $q .= " AND name = '{$filt_esc}'";
            }
            return $q;
        }

        // Convert MySQL INSERT [OR IGNORE] INTO table SET col1=val1, col2=val2
        if (preg_match('/^INSERT\s+(OR\s+IGNORE\s+)?INTO\s+([`\w]+)\s+SET\s+(.*)$/is', $sql, $m)) {
            $or_ignore = !empty($m[1]) ? 'OR IGNORE ' : '';
            $tbl = str_replace('`', '', $m[2]);
            $assigns = $m[3];
            $cols = [];
            $vals = [];
            $in_q = false;
            $buf = '';
            $items = [];
            $len = strlen($assigns);

            for ($i = 0; $i < $len; $i++) {
                $c = $assigns[$i];
                if ($c === "'") {
                    if ($in_q) {
                        if ($i + 1 < $len && $assigns[$i + 1] === "'") {
                            $buf .= "''";
                            $i++;
                            continue;
                        }
                        if ($i > 0 && $assigns[$i - 1] === '\\') {
                            $buf .= "'";
                            continue;
                        }
                        $in_q = false;
                    } else {
                        $in_q = true;
                    }
                    $buf .= $c;
                } elseif ($c === ',' && !$in_q) {
                    $items[] = trim($buf);
                    $buf = '';
                } else {
                    $buf .= $c;
                }
            }
            if (trim($buf) !== '') {
                $items[] = trim($buf);
            }

            foreach ($items as $it) {
                $eq = strpos($it, '=');
                if ($eq !== false) {
                    $cols[] = trim(str_replace('`', '', substr($it, 0, $eq)));
                    $vals[] = trim(substr($it, $eq + 1));
                }
            }

            if (!empty($cols)) {
                $sql = "INSERT {$or_ignore}INTO {$tbl} (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $vals) . ")";
            }
        }

        return $sql;
    }
}

if (!class_exists('CloudflareD1_Wrapper')) {
    class CloudflareD1_Wrapper {
        private $account_id;
        private $database_id;
        private $api_token;
        private $endpoint;
        public $insert_id = 0;
        public $affected_rows = 0;
        public $error = '';
        public $connect_error = null;
        public $last_meta = [];

        public function __construct($account_id, $database_id, $api_token) {
            $this->account_id = trim((string)$account_id);
            $this->database_id = trim((string)$database_id);
            $this->api_token = trim((string)$api_token);
            $this->endpoint = "https://api.cloudflare.com/client/v4/accounts/{$this->account_id}/d1/database/{$this->database_id}/query";
            $this->ensure_schema();
        }

        public function real_escape_string($str) {
            return str_replace(["\0", "'"], ["", "''"], (string)$str);
        }

        public function set_charset($charset) {
            return true;
        }

        public function close() {
            return true;
        }

        public function request($sql, $params = []) {
            $this->error = '';
            $payload = ['sql' => (string)$sql];
            if (!empty($params)) {
                $payload['params'] = array_values($params);
            }
            $json_body = json_encode($payload);

            $raw = false;
            $http_code = 0;

            if (function_exists('curl_init')) {
                $ch = curl_init($this->endpoint);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $json_body);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                curl_setopt($ch, CURLOPT_TIMEOUT, 15);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Authorization: Bearer ' . $this->api_token,
                    'Content-Type: application/json'
                ]);
                $raw = curl_exec($ch);
                $http_code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                if ($raw === false) {
                    $this->error = 'cURL error: ' . curl_error($ch);
                }
                curl_close($ch);
            } else {
                $ctx = stream_context_create([
                    'http' => [
                        'method' => 'POST',
                        'header' => "Authorization: Bearer {$this->api_token}\r\nContent-Type: application/json\r\n",
                        'content' => $json_body,
                        'timeout' => 15,
                        'ignore_errors' => true
                    ]
                ]);
                $raw = @file_get_contents($this->endpoint, false, $ctx);
                if ($raw === false) {
                    $this->error = 'HTTP request to Cloudflare D1 failed.';
                }
            }

            if ($raw === false || $raw === '') {
                if ($this->error === '') {
                    $this->error = "Empty response from Cloudflare D1 (HTTP {$http_code})";
                }
                return null;
            }

            $data = json_decode($raw, true);
            if (!is_array($data)) {
                $this->error = "Invalid JSON response from Cloudflare D1 (HTTP {$http_code})";
                return null;
            }

            if (empty($data['success'])) {
                $err_msg = 'Cloudflare D1 query failed';
                if (!empty($data['errors'][0]['message'])) {
                    $err_msg = $data['errors'][0]['message'];
                }
                $this->error = $err_msg;
                return null;
            }

            return $data;
        }

        public function query($sql, $params = []) {
            $sql = translate_mysql_to_sqlite($sql);
            if ($sql === '') {
                return false;
            }

            $data = $this->request($sql, $params);
            if (!$data || empty($data['result']) || !is_array($data['result'])) {
                return false;
            }

            $first = $data['result'][0];
            if (empty($first['success'])) {
                $this->error = 'D1 statement execution failed.';
                return false;
            }

            $meta = isset($first['meta']) && is_array($first['meta']) ? $first['meta'] : [];
            $this->last_meta = $meta;
            $this->insert_id = isset($meta['last_row_id']) ? (int)$meta['last_row_id'] : 0;
            $this->affected_rows = isset($meta['changes']) ? (int)$meta['changes'] : 0;

            if (preg_match('/^(SELECT|PRAGMA|WITH|EXPLAIN)\b/i', $sql)) {
                $rows = isset($first['results']) && is_array($first['results']) ? $first['results'] : [];
                return new DB_Result($rows);
            }

            return true;
        }

        private function ensure_schema() {
            $flag = sys_get_temp_dir() . '/cf_d1_ready_' . md5($this->database_id);
            if (file_exists($flag)) {
                return;
            }

            try {
                $chk = $this->request("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
                if ($chk && !empty($chk['result'][0]['results'])) {
                    @file_put_contents($flag, '1');
                    return;
                }

                $sql_file = __DIR__ . '/../database/theater_db_d1.sql';
                if (file_exists($sql_file)) {
                    $seed_sql = file_get_contents($sql_file);
                    if ($seed_sql !== false && trim($seed_sql) !== '') {
                        $res = $this->request($seed_sql);
                        if ($res && !empty($res['success'])) {
                            @file_put_contents($flag, '1');
                        }
                    }
                }
            } catch (Throwable $e) {}
        }
    }
}

if (!class_exists('SQLiteDB_Wrapper')) {
    class SQLiteDB_Wrapper {
        private $db;
        public $insert_id = 0;
        public $error = '';
        public $connect_error = null;

        public function __construct($path) {
            try {
                $dir = dirname($path);
                if (!is_dir($dir)) @mkdir($dir, 0777, true);
                $this->db = new SQLite3($path);
                $this->db->busyTimeout(5000);
                $this->init_schema();
            } catch (Throwable $e) {
                $this->db = null;
            }
        }

        public function real_escape_string($str) {
            if ($this->db) {
                return $this->db->escapeString((string)$str);
            }
            return str_replace(["\0", "'"], ["", "''"], (string)$str);
        }

        public function set_charset($charset) {
            return true;
        }

        private function init_schema() {
            if (!$this->db) return;
            try {
                $chk = @$this->db->querySingle("SELECT name FROM sqlite_master WHERE type='table' AND name='users'");
                if (!$chk) {
                    $sql_file = __DIR__ . '/../database/theater_db_d1.sql';
                    if (file_exists($sql_file)) {
                        @$this->db->exec(file_get_contents($sql_file));
                    }
                }
            } catch (Throwable $e) {}
        }

        public function query($sql) {
            if (!$this->db) return false;
            $this->error = '';
            $sql = translate_mysql_to_sqlite($sql);
            if ($sql === '') return false;

            try {
                if (preg_match('/^(SELECT|PRAGMA|WITH|EXPLAIN)\b/i', $sql)) {
                    $res = @$this->db->query($sql);
                    if ($res === false) {
                        $this->error = $this->db->lastErrorMsg();
                        return false;
                    }
                    return DB_Result::fromSQLite3Result($res);
                } else {
                    $ok = @$this->db->exec($sql);
                    if ($ok) {
                        $this->insert_id = $this->db->lastInsertRowID();
                        return true;
                    } else {
                        $this->error = $this->db->lastErrorMsg();
                        return false;
                    }
                }
            } catch (Throwable $e) {
                $this->error = $e->getMessage();
                return false;
            }
        }

        public function close() {
            if ($this->db) {
                return @$this->db->close();
            }
            return true;
        }
    }
}

// Prevent duplicate initialization
if (!isset($conn) || !$conn) {
    $cf_api_token  = cf_get_env('CF_API_TOKEN') ?: cf_get_env('CLOUDFLARE_API_TOKEN');
    $cf_account_id = cf_get_env('CF_ACCOUNT_ID') ?: cf_get_env('CLOUDFLARE_ACCOUNT_ID');
    $cf_d1_db_id   = cf_get_env('CF_D1_DATABASE_ID') ?: cf_get_env('CLOUDFLARE_D1_DATABASE_ID');

    // Primary: Cloudflare D1 Database
    if ($cf_api_token !== '' && $cf_account_id !== '' && $cf_d1_db_id !== '') {
        $conn = new CloudflareD1_Wrapper($cf_account_id, $cf_d1_db_id, $cf_api_token);
    }

    // Secondary (optional explicit MySQL env override)
    if (!isset($conn) || !$conn) {
        $db_url  = cf_get_env('DATABASE_URL') ?: cf_get_env('MYSQL_URL');
        $db_host = cf_get_env('DB_SERVER') ?: cf_get_env('DB_HOST');

        if ($db_url !== '' || ($db_host !== '' && $db_host !== '127.0.0.1' && $db_host !== 'localhost')) {
            $db_port = cf_get_env('DB_PORT', 3306);
            $db_user = cf_get_env('DB_USERNAME') ?: cf_get_env('DB_USER', 'root');
            $db_pass = cf_get_env('DB_PASSWORD') ?: cf_get_env('DB_PASS', '');
            $db_name = cf_get_env('DB_NAME') ?: cf_get_env('DB_DATABASE', 'theater_db');
            $db_ssl  = cf_get_env('DB_SSL');

            if ($db_url !== '') {
                $parsed = parse_url($db_url);
                if ($parsed) {
                    if (!empty($parsed['host'])) $db_host = $parsed['host'];
                    if (!empty($parsed['port'])) $db_port = (int)$parsed['port'];
                    if (!empty($parsed['user'])) $db_user = urldecode($parsed['user']);
                    if (isset($parsed['pass'])) $db_pass = urldecode($parsed['pass']);
                    if (!empty($parsed['path'])) $db_name = ltrim($parsed['path'], '/');
                    if ($db_ssl === '') $db_ssl = 'true';
                }
            }

            $use_ssl = ($db_ssl === 'true' || $db_ssl === '1' || (int)$db_port !== 3306);
            try {
                if (function_exists('mysqli_init')) {
                    $c = mysqli_init();
                    if ($c) {
                        $c->options(MYSQLI_OPT_CONNECT_TIMEOUT, 3);
                        $flags = 0;
                        if ($use_ssl) {
                            $c->ssl_set(NULL, NULL, NULL, NULL, NULL);
                            $flags = MYSQLI_CLIENT_SSL;
                        }
                        if (@$c->real_connect($db_host, $db_user, $db_pass, $db_name, (int)$db_port, null, $flags)) {
                            @$c->set_charset("utf8mb4");
                            $conn = $c;
                        }
                    }
                }
            } catch (Throwable $e) {}
        }
    }

    // Fallback: Local SQLite Engine (for local dev when CF credentials are not set)
    if (!isset($conn) || !$conn) {
        try {
            $sqlite_file = __DIR__ . '/../database/theater_db.sqlite';
            $conn = new SQLiteDB_Wrapper($sqlite_file);
        } catch (Throwable $e) {
            $conn = null;
        }
    }
}
