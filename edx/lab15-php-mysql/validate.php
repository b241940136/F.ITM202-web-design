<?php
// Формын өгөгдлийг шалгаж, цэвэрлэх
function validate_skill(array $input, array $categories)
{
    $skill = [
        'name'        => trim($input['name'] ?? ''),
        'category'    => $input['category'] ?? '',
        'level'       => (int) ($input['level'] ?? 0),
        'years'       => (float) ($input['years'] ?? 0),
        'description' => trim($input['description'] ?? ''),
    ];
    $errors = [];

    if ($skill['name'] === '') {
        $errors[] = 'Нэрийг заавал оруулна.';
    } elseif (mb_strlen($skill['name']) > 50) {
        $errors[] = 'Нэр 50 тэмдэгтээс хэтрэхгүй.';
    }
    if (!in_array($skill['category'], $categories, true)) {
        $errors[] = 'Ангилал буруу байна.';
    }
    if ($skill['level'] < 0 || $skill['level'] > 100) {
        $errors[] = 'Түвшин 0-100 хооронд байна.';
    }
    if ($skill['years'] < 0 || $skill['years'] > 50) {
        $errors[] = 'Туршлагын жил буруу байна.';
    }
    if (mb_strlen($skill['description']) > 255) {
        $errors[] = 'Тайлбар 255 тэмдэгтээс хэтрэхгүй.';
    }

    return [$skill, $errors];
}
