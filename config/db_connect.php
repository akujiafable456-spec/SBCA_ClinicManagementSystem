<?php
/**
 * Centralized database configuration and connection helpers.
 *
 * Supports either:
 *   - DATABASE_URL (e.g. mysql://user:pass@host:port/dbname?ssl-mode=REQUIRED)
 *   - Individual environment variables: DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS,
 *     DB_SSL, DB_SSL_CA, DB_SSL_VERIFY
 */

if (!function_exists('sbca_parse_bool')) {
    function sbca_parse_bool($value, bool $default = false): bool
    {
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        $normalized = strtolower(trim((string)$value));
        if (in_array($normalized, ['1', 'true', 'yes', 'on', 'required'], true)) {
            return true;
        }
        if (in_array($normalized, ['0', 'false', 'no', 'off', 'disabled'], true)) {
            return false;
        }
        return $default;
    }
}

if (!function_exists('sbca_resolve_ssl_ca_path')) {
    function sbca_resolve_ssl_ca_path(?string $caValue): ?string
    {
        if ($caValue === null || trim($caValue) === '') {
            $systemCa = '/etc/ssl/certs/ca-certificates.crt';
            return is_file($systemCa) ? $systemCa : null;
        }

        $trimmed = trim($caValue);
        if (strpos($trimmed, '-----BEGIN') === 0) {
            $pemPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sbca-db-ca.pem';
            if (!is_file($pemPath) || file_get_contents($pemPath) !== $trimmed) {
                file_put_contents($pemPath, $trimmed . PHP_EOL, LOCK_EX);
                @chmod($pemPath, 0600);
            }
            return $pemPath;
        }

        return is_file($trimmed) ? $trimmed : null;
    }
}

if (!function_exists('get_db_config')) {
    function get_db_config(): array
    {
        $host = getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost';
        $port = getenv('DB_PORT') !== false ? getenv('DB_PORT') : '3306';
        $dbname = getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'sbca_cms';
        $username = getenv('DB_USER') !== false ? getenv('DB_USER') : 'root';
        $password = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
        $sslEnv = getenv('DB_SSL');
        $sslCaEnv = getenv('DB_SSL_CA') !== false ? getenv('DB_SSL_CA') : '';
        $sslVerifyEnv = getenv('DB_SSL_VERIFY');

        $databaseUrl = getenv('DATABASE_URL');
        $urlSslRequired = null;

        if ($databaseUrl !== false && trim($databaseUrl) !== '') {
            $parsed = parse_url(trim($databaseUrl));
            if (is_array($parsed)) {
                if (!empty($parsed['host'])) {
                    $host = $parsed['host'];
                }
                if (!empty($parsed['port'])) {
                    $port = (string)$parsed['port'];
                }
                if (!empty($parsed['path'])) {
                    $dbname = ltrim($parsed['path'], '/');
                }
                if (isset($parsed['user'])) {
                    $username = rawurldecode($parsed['user']);
                }
                if (isset($parsed['pass'])) {
                    $password = rawurldecode($parsed['pass']);
                }
                if (!empty($parsed['query'])) {
                    parse_str($parsed['query'], $queryParams);
                    $sslMode = strtoupper((string)($queryParams['ssl-mode'] ?? $queryParams['sslmode'] ?? ''));
                    if (in_array($sslMode, ['REQUIRED', 'VERIFY_CA', 'VERIFY_IDENTITY'], true)) {
                        $urlSslRequired = true;
                    } elseif ($sslMode === 'DISABLED') {
                        $urlSslRequired = false;
                    }
                    if ($sslCaEnv === '' && !empty($queryParams['sslrootcert'])) {
                        $sslCaEnv = (string)$queryParams['sslrootcert'];
                    }
                }
            }
        }

        $isLocalHost = in_array(strtolower($host), ['localhost', '127.0.0.1', '::1'], true);
        if ($sslEnv !== false && trim($sslEnv) !== '') {
            $ssl = sbca_parse_bool($sslEnv, !$isLocalHost);
        } elseif ($urlSslRequired !== null) {
            $ssl = $urlSslRequired;
        } else {
            $ssl = !$isLocalHost;
        }

        $hasCustomCa = trim($sslCaEnv) !== '';
        $sslCa = $ssl ? sbca_resolve_ssl_ca_path($sslCaEnv) : null;

        if ($sslVerifyEnv !== false && trim($sslVerifyEnv) !== '') {
            $sslVerify = sbca_parse_bool($sslVerifyEnv, $hasCustomCa);
        } else {
            $sslVerify = $hasCustomCa;
        }

        return [
            'host' => $host,
            'port' => (int)$port,
            'dbname' => $dbname,
            'username' => $username,
            'password' => $password,
            'ssl' => $ssl,
            'ssl_ca' => $sslCa,
            'ssl_verify' => $sslVerify,
        ];
    }
}

if (!function_exists('get_pdo_connection')) {
    function get_pdo_connection(): PDO
    {
        $cfg = get_db_config();
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $cfg['host'],
            $cfg['port'],
            $cfg['dbname']
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        if ($cfg['ssl']) {
            if (!empty($cfg['ssl_ca'])) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $cfg['ssl_ca'];
            }
            if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = $cfg['ssl_verify'];
            }
        }

        return new PDO($dsn, $cfg['username'], $cfg['password'], $options);
    }
}

if (!function_exists('get_mysqli_connection')) {
    function get_mysqli_connection(): mysqli
    {
        $cfg = get_db_config();
        $mysqli = mysqli_init();
        if (!$mysqli) {
            throw new RuntimeException('Failed to initialize mysqli.');
        }

        $flags = 0;
        if ($cfg['ssl']) {
            if (defined('MYSQLI_OPT_SSL_VERIFY_SERVER_CERT')) {
                $mysqli->options(MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, $cfg['ssl_verify']);
            }
            $mysqli->ssl_set(null, null, $cfg['ssl_ca'], null, null);
            $flags |= MYSQLI_CLIENT_SSL;
        }

        mysqli_report(MYSQLI_REPORT_OFF);
        $connected = @$mysqli->real_connect(
            $cfg['host'],
            $cfg['username'],
            $cfg['password'],
            $cfg['dbname'],
            $cfg['port'],
            null,
            $flags
        );

        if (!$connected) {
            $err = $mysqli->connect_error ?: 'Unknown database connection error';
            error_log('MySQLi connection failed: ' . $err);
            throw new RuntimeException('Database connection failed.');
        }

        $mysqli->set_charset('utf8mb4');
        return $mysqli;
    }
}

if (!defined('DB_CONNECT_NO_AUTO_PDO')) {
    try {
        $conn = get_pdo_connection();
    } catch (Throwable $e) {
        error_log('PDO connection failed: ' . $e->getMessage());
        if (PHP_SAPI === 'cli') {
            throw $e;
        }
        http_response_code(500);
        exit('Database connection failed. Please check your database configuration.');
    }
}
