<?php
/*
 * Лаб 10 - PHP функцууд
 * Лаб 9-ийн танилцуулга сайт, админ хэсэгт давтагдаж байсан кодыг
 * дараах өөрийн зохиосон функцуудад шилжүүлэв (нийт 12 функц).
 */

// Зөвшөөрөгдсөн хүснэгтүүд ба эрэмбэлэх дараалал (SQL injection-оос хамгаална)
const TABLES = [
    'skills'   => 'sort_order, id',
    'projects' => 'year DESC, id DESC',
    'messages' => 'created_at DESC, id DESC',
];

/**
 * 1. HTML тусгай тэмдэгтүүдийг аюулгүй болгох (XSS-ээс хамгаална).
 */
function e($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/**
 * 2. Өөр хуудас руу шилжүүлээд скриптийг зогсоох.
 */
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

/**
 * 3. Нэг удаа харагдах мэдэгдэл (flash message).
 *    flash('success', 'Хадгалагдлаа') - хадгалах
 *    flash()                           - уншаад устгах
 */
function flash($type = null, $message = null)
{
    if ($type !== null && $message !== null) {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
        return null;
    }
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * 4. Хувийн мэдээллийг (profile хүснэгтийн 1-р мөр) авах.
 */
function get_profile(mysqli $conn)
{
    return $conn->query('SELECT * FROM profile WHERE id = 1')->fetch_assoc();
}

/**
 * 5. Хүснэгтийн бүх мөрийг эрэмбэлж авах.
 */
function get_all(mysqli $conn, $table)
{
    if (!isset(TABLES[$table])) {
        throw new InvalidArgumentException('Буруу хүснэгт: ' . $table);
    }
    return $conn->query("SELECT * FROM `$table` ORDER BY " . TABLES[$table])->fetch_all(MYSQLI_ASSOC);
}

/**
 * 6. id-аар нэг мөр хайх. Олдохгүй бол null буцаана.
 */
function find_by_id(mysqli $conn, $table, $id)
{
    if (!isset(TABLES[$table])) {
        throw new InvalidArgumentException('Буруу хүснэгт: ' . $table);
    }
    $stmt = $conn->prepare("SELECT * FROM `$table` WHERE id = ?");
    $id = (int) $id;
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

/**
 * 7. id-аар нэг мөр устгах. Устгасан эсэхийг буцаана.
 */
function delete_by_id(mysqli $conn, $table, $id)
{
    if (!isset(TABLES[$table])) {
        throw new InvalidArgumentException('Буруу хүснэгт: ' . $table);
    }
    $stmt = $conn->prepare("DELETE FROM `$table` WHERE id = ?");
    $id = (int) $id;
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

/**
 * 8. Хүснэгтийн мөрийн тоог олох.
 */
function count_rows(mysqli $conn, $table)
{
    if (!isset(TABLES[$table])) {
        throw new InvalidArgumentException('Буруу хүснэгт: ' . $table);
    }
    return (int) $conn->query("SELECT COUNT(*) FROM `$table`")->fetch_row()[0];
}

/**
 * 9. И-мэйл хаяг зөв эсэхийг шалгах.
 */
function is_valid_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * 10. Ур чадварын түвшнээс хамаарч Bootstrap өнгө, нэр буцаах.
 */
function level_info($level)
{
    $level = (int) $level;
    if ($level >= 80) {
        return ['class' => 'bg-success', 'label' => 'Сайн'];
    }
    if ($level >= 60) {
        return ['class' => 'bg-primary', 'label' => 'Дунд'];
    }
    return ['class' => 'bg-warning', 'label' => 'Анхан'];
}

/**
 * 11. Огноог "5 минутын өмнө" гэх мэт хэлбэрээр харуулах.
 */
function time_ago($datetime)
{
    $diff = time() - strtotime($datetime);
    if ($diff < 60) {
        return 'Саяхан';
    }
    if ($diff < 3600) {
        return floor($diff / 60) . ' минутын өмнө';
    }
    if ($diff < 86400) {
        return floor($diff / 3600) . ' цагийн өмнө';
    }
    if ($diff < 86400 * 30) {
        return floor($diff / 86400) . ' өдрийн өмнө';
    }
    return date('Y-m-d', strtotime($datetime));
}

/**
 * 12. Урт текстийг товчлох (кирилл үсэгтэй ажиллахын тулд mb_ функц ашиглана).
 */
function excerpt($text, $length = 80)
{
    $text = trim((string) $text);
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '...';
}
