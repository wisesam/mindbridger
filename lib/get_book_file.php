<?php
// Compatibility redirect; all file authorization is performed by Laravel.
$rid = filter_input(INPUT_GET, 'rid', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$rf = $_GET['rf'] ?? null;
if (!$rid || !is_string($rf) || !preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]{0,254}\z/', $rf)) {
    http_response_code(400); exit;
}
$params = ['rid' => $rid, 'rf' => $rf];
foreach (['start', 'end', 'page'] as $key) {
    if (!isset($_GET[$key])) continue;
    $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    if ($value === false || $value === null) { http_response_code(400); exit; }
    $params[$key] = $value;
}
header('Cache-Control: no-store');
header('Location: ../book/ebook-file?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986), true, 307);
exit;
