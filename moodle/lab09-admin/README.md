# Лаб 9 - Танилцуулга сайтын админ

**Даалгавар:** PHP болон өгөгдлийн сан ашиглан өөрийн танилцуулга сайтын админыг хийнэ үү.

## Бүтэц

```
lab09-admin/
├── database.sql      # intro_site өгөгдлийн сан (profile, skills, projects, messages)
├── config.php        # MySQL холболт
├── index.php         # Нийтийн танилцуулга хуудас (өгөгдлийг DB-ээс уншина, холбоо барих форм)
└── admin/
    ├── index.php     # Хяналтын самбар: тоон үзүүлэлт, сүүлийн зурвас
    ├── profile.php   # Хувийн мэдээлэл засах (UPDATE)
    ├── skills.php    # Ур чадвар нэмэх, засах, устгах (INSERT, UPDATE, DELETE)
    ├── projects.php  # Төсөл нэмэх, засах, устгах
    ├── messages.php  # Холбоо барих формоор ирсэн зурвас харах, устгах
    ├── header.php
    └── footer.php
```

## Ажиллуулах

1. phpMyAdmin → Import → `database.sql`
2. `http://localhost/.../lab09-admin/` - сайт
3. `http://localhost/.../lab09-admin/admin/` - админ хэсэг

Бүх SQL query-г `prepare()` / `bind_param()` ашиглан бичсэн тул SQL injection-оос хамгаалагдсан. Дэлгэцэнд гарах текстийг `htmlspecialchars()`-аар шүүсэн.
