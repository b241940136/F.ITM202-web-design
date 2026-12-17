# Лаб 10 - PHP функцууд

**Даалгавар:** edX дээрх PHP function-ийг үзэж, өмнөх долоо хоногийн лаб дээр (Лаб 9) зохиосон функцуудаа нэмж оруулна уу. Багадаа 5 функц агуулах шаардлагатай.

Лаб 9-ийн кодыг авч, давтагдаж байсан хэсгүүдийг [`includes/functions.php`](includes/functions.php) файлд **12 функц** болгон гаргасан.

| № | Функц | Үүрэг | Ашигласан газар |
|---|-------|-------|-----------------|
| 1 | `e($text)` | HTML тэмдэгтийг аюулгүй болгох | Бүх хуудас |
| 2 | `redirect($url)` | Хуудас шилжүүлэх | admin/*.php, index.php |
| 3 | `flash($type, $message)` | Нэг удаа харагдах мэдэгдэл (session) | admin/header.php, index.php |
| 4 | `get_profile($conn)` | Хувийн мэдээлэл авах | index.php, admin/profile.php |
| 5 | `get_all($conn, $table)` | Хүснэгтийн бүх мөрийг эрэмбэлж авах | index.php, admin/*.php |
| 6 | `find_by_id($conn, $table, $id)` | id-аар нэг мөр хайх | admin/skills.php, projects.php |
| 7 | `delete_by_id($conn, $table, $id)` | id-аар устгах | admin/skills.php, projects.php, messages.php |
| 8 | `count_rows($conn, $table)` | Мөрийн тоо | admin/index.php |
| 9 | `is_valid_email($email)` | И-мэйл шалгах | index.php, admin/profile.php |
| 10 | `level_info($level)` | Түвшнээс хамаарсан өнгө, нэр (Сайн / Дунд / Анхан) | index.php, admin/skills.php |
| 11 | `time_ago($datetime)` | "5 минутын өмнө" хэлбэрээр огноо харуулах | admin/index.php, messages.php |
| 12 | `excerpt($text, $length)` | Урт текстийг товчлох | index.php, admin/*.php |

`get_all`, `find_by_id`, `delete_by_id`, `count_rows` функцууд хүснэгтийн нэрийг зөвшөөрөгдсөн жагсаалтаар (`TABLES`) шалгадаг тул SQL injection-д өртөхгүй.

## Ажиллуулах

Лаб 9-тэй ижил `intro_site` өгөгдлийн санг ашиглана (`database.sql`).
