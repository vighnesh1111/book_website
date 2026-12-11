<?php
// Shared database connection and helpers. Every page includes this file.

const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'obsw';

const CATEGORY_ORDER = ['Autobiography', 'Science Fiction', 'Adventure', 'Horror Fiction', 'Mystery'];

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function db(): mysqli
{
    static $con = null;
    if ($con === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $con = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $con->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            $pageTitle = 'Database unavailable';
            require __DIR__ . '/header.php';
            echo '<main class="container narrow"><div class="empty-state">'
                . '<h1>We can&rsquo;t reach the database</h1>'
                . '<p>Make sure MySQL is running in Laragon and that the <code>obsw</code> database exists '
                . '(load <code>schema.sql</code>).</p></div></main>';
            require __DIR__ . '/footer.php';
            exit;
        }
    }
    return $con;
}

/** Escape text for HTML output. */
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function money($amount): string
{
    return '₹' . number_format((float) $amount);
}

function get_book(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM obsw WHERE num = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: null;
}

function all_books(): array
{
    return db()->query('SELECT * FROM obsw ORDER BY num')->fetch_all(MYSQLI_ASSOC);
}

function related_books(array $book, int $limit = 4): array
{
    $stmt = db()->prepare('SELECT * FROM obsw WHERE category = ? AND num <> ? ORDER BY num LIMIT ?');
    $stmt->bind_param('sii', $book['category'], $book['num'], $limit);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/** Keep digits only; accept +91 / 0 prefixes; return a 10-digit number or null. */
function normalize_phone(string $raw): ?string
{
    $digits = preg_replace('/\D+/', '', $raw);
    if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
        $digits = substr($digits, 2);
    } elseif (strlen($digits) === 11 && str_starts_with($digits, '0')) {
        $digits = substr($digits, 1);
    }
    return preg_match('/^\d{10}$/', $digits) ? $digits : null;
}

function order_number(int $id): string
{
    return 'OBS-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
}

function not_found(string $message = 'We couldn’t find that book.'): void
{
    http_response_code(404);
    $pageTitle = 'Not found';
    require __DIR__ . '/header.php';
    echo '<main class="container narrow"><div class="empty-state">'
        . '<h1>' . h($message) . '</h1>'
        . '<p>It may have been removed, or the link is wrong.</p>'
        . '<a class="btn btn-primary" href="index.php#shop">Browse all books</a>'
        . '</div></main>';
    require __DIR__ . '/footer.php';
    exit;
}

function icon(string $name): string
{
    $paths = [
        'book'   => '<path d="M4 19.5V5a2 2 0 0 1 2-2h13v16H6.5a2.5 2.5 0 0 0 0 5H19"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'truck'  => '<path d="M3 6h11v10H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
        'cash'   => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9.5v5M18 9.5v5"/>',
        'phone'  => '<rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M11 18h2"/>',
        'check'  => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'arrow'  => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'back'   => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'box'    => '<path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/>',
        'minus'  => '<path d="M5 12h14"/>',
        'plus'   => '<path d="M12 5v14M5 12h14"/>',
        'mail'   => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 7 8.5-7"/>',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">'
        . ($paths[$name] ?? '') . '</svg>';
}
