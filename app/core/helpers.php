<?php
function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
function url(string $page, array $q = []): string { return 'index.php?' . http_build_query(['page' => $page] + $q); }
function redirect(string $page, array $q = []): never { header('Location: ' . url($page, $q)); exit; }
function flash(string $msg, string $type = 'ok'): void { $_SESSION['flash'] = [$type, $msg]; }
function input(string $key, string $default = ''): string { $v = $_POST[$key] ?? $_GET[$key] ?? $default; return is_string($v) ? trim($v) : $default; }
function is_post(): bool { return $_SERVER['REQUEST_METHOD'] === 'POST'; }

function view(string $name, array $data = []): void
{
    extract($data);
    ob_start();
    require __DIR__ . "/../views/$name.php";
    $content = ob_get_clean();
    require __DIR__ . '/../views/layouts/main.php';
}

function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function csrf_field(): string { return '<input type="hidden" name="_token" value="' . csrf_token() . '">'; }
function csrf_check(): void
{
    if (!hash_equals(csrf_token(), input('_token'))) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Kembali lalu muat ulang halaman.');
    }
}

function num($v, int $d = 4): string { return number_format((float) $v, $d, '.', ''); }
function nilai($v): string
{
    $v = (float) $v;
    return number_format($v, floor($v) == $v ? 0 : 2, ',', '.');
}

function table(array $head, array $rows): string
{
    $h = '<div class="scroll"><table><thead><tr>';
    foreach ($head as $c) $h .= "<th>$c</th>";
    $h .= '</tr></thead><tbody>';
    foreach ($rows as $r) $h .= '<tr><td>' . implode('</td><td>', $r) . '</td></tr>';
    if (!$rows) $h .= '<tr><td colspan="' . count($head) . '">Belum ada data.</td></tr>';
    return $h . '</tbody></table></div>';
}

function bars(array $items): string
{
    $max = $items ? max(max($items), 1e-9) : 1;
    $h = '';
    foreach ($items as $label => $v) {
        $h .= '<div class="bar"><span title="' . e($label) . '">' . e($label) . '</span><div><i style="width:' . ($v / $max * 100) . '%"></i></div><em>' . num($v) . '</em></div>';
    }
    return $h;
}

function delete_button(string $page, int $id): string
{
    return '<form method="post" action="' . url($page) . '" class="inline" onsubmit="return confirm(\'Yakin ingin menghapus data ini?\')">'
        . csrf_field() . '<input type="hidden" name="id" value="' . $id . '"><button class="btn danger">Hapus</button></form>';
}
