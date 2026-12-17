# F.ITM202 Веб зохиомж - Лаб, бие даалтууд

**Оюутан:** Х.Дөлгөөн (B241940136), IT24-B24
**Сэдэв:** Хувийн танилцуулга сайт

## Агуулга

### edX (edx.eit.edu.mn)

| Хавтас | Даалгавар | Технологи |
|--------|-----------|-----------|
| [`edx/lab01-devtools`](edx/lab01-devtools) | Лаб 1 - Developer Tools | DevTools, Console |
| [`edx/lab02-html`](edx/lab02-html) | Лаб 2 - HTML үндсэн тагууд | HTML |
| [`edx/lab03-html2`](edx/lab03-html2) | Лаб 3 - Хүснэгт, форм, семантик таг, медиа | HTML |
| [`edx/lab04-css`](edx/lab04-css) | Лаб 4 - Selector, box model, Flexbox, Grid, responsive | CSS |
| [`edx/lab06-js`](edx/lab06-js) | Лаб 6 - Баавгайг W/A/S/D товчоор хөдөлгөх | JavaScript |
| [`edx/bie-daalt-1`](edx/bie-daalt-1) | Бие даалт 1 - 3 хуудастай танилцуулга сайт | HTML, CSS |
| [`edx/bie-daalt-2-bootstrap`](edx/bie-daalt-2-bootstrap) | Бие даалт 2 - 3 хуудастай Bootstrap сайт | Bootstrap 5 |
| [`edx/bie-daalt-3-php-get`](edx/bie-daalt-3-php-get) | Бие даалт 3 - GET-ээр 3 хуудсыг нэг PHP файлд | PHP |
| [`edx/lab12-cookie`](edx/lab12-cookie) | Лаб 12 - Cookie (нэр санах, зочилсон тоо, загвар) | PHP |
| [`edx/lab13-mysql`](edx/lab13-mysql) | Лаб 13 - MySQL өгөгдлийн сантай ажиллах | SQL |
| [`edx/lab-daalgavar-db`](edx/lab-daalgavar-db) | Лабораторийн даалгавар - 10 мөртэй хүснэгт + зураг | MySQL |
| [`edx/lab15-php-mysql`](edx/lab15-php-mysql) | Лаб 15 - PHP-MySQL CRUD (нэмэх, засах, устгах, хайх) | PHP, MySQL |

### Moodle (moodle.eit.edu.mn)

| Хавтас | Даалгавар |
|--------|-----------|
| [`moodle/lab09-admin`](moodle/lab09-admin) | **Лаб 9** - PHP, өгөгдлийн сан ашиглан танилцуулга сайтын админ хэсэг |
| [`moodle/lab10-functions`](moodle/lab10-functions) | **Лаб 10** - Лаб 9 дээр өөрийн зохиосон 12 функц нэмсэн ([`includes/functions.php`](moodle/lab10-functions/includes/functions.php)) |
| [`moodle/lab12-login`](moodle/lab12-login) | **Лаб-12** - Нэвтрэх, гарах, session, cookie бүхий 4 хуудас |

## Ажиллуулах заавар (XAMPP)

1. XAMPP Control Panel-оос **Apache**, **MySQL**-ийг асаана.
2. Энэ repo-г `C:\xampp\htdocs\` дотор хуулна.
   Жишээ: `C:\xampp\htdocs\F.ITM202-web-design`
3. PHP + MySQL ашигладаг лаб бүрийн `database.sql` (эсвэл `lab13.sql`) файлыг
   `http://localhost/phpmyadmin` → **Import** хэсгээс оруулна.
4. Хөтчөөр нээнэ:
   - `http://localhost/F.ITM202-web-design/moodle/lab09-admin/` (админ: `.../admin/`)
   - `http://localhost/F.ITM202-web-design/moodle/lab10-functions/`
   - `http://localhost/F.ITM202-web-design/moodle/lab12-login/login.php`
   - `http://localhost/F.ITM202-web-design/edx/lab15-php-mysql/`

HTML/CSS/JS лабуудыг (`lab02`, `lab03`, `lab04`, `lab06`, `bie-daalt-1`, `bie-daalt-2`) шууд `index.html` файлыг хөтчөөр нээж харж болно.

| Өгөгдлийн сан | Ашигладаг лаб |
|---------------|---------------|
| `portfolio_db` | Лабораторийн даалгавар, Лаб 15 |
| `lab13_portfolio` | Лаб 13 |
| `intro_site` | Лаб 9, Лаб 10 |
| `lab12_auth` | Лаб-12 |

MySQL-ийн тохиргоо нь XAMPP-ийн анхны утга: хэрэглэгч `root`, нууц үг хоосон.

## Лаб-12 туршилтын хэрэглэгч

| Хэрэглэгч | Нууц үг | Эрх |
|-----------|---------|-----|
| `dulguun` | `dulguun123` | user |
| `admin` | `admin123` | admin |

> И-мэйл, утас зэрэг хувийн мэдээлэл нь жишээ утга (`example@gmail.com`, `99000000`).
> Лаб 9/10-ийн админ хэсгийн **Хувийн мэдээлэл** цэснээс, бусад лабд HTML файлаас нь өөрчилнө үү.
