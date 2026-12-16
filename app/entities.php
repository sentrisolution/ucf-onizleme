<?php
/**
 * İdarə olunan məzmun növləri. Bu fayl həm verilənlər bazası sxemini (installer),
 * həm də admin paneldəki siyahı/redaktə formalarını avtomatik qurur.
 *
 * 'i18n' => true olan sahələr hər dil üçün sütun yaradır: title (AZ) və title_en.
 *
 * Sahə tipləri: text, textarea, html, image, file, number, bool, select, slug,
 *               datetime, url, link, lines, color, heading
 */
defined('ROOT') || exit;

const STEP_ICONS = ['sprout' => 'Fidan', 'select' => 'Seçim (yoxlama)', 'drop' => 'Damla', 'box' => 'Qutu', 'truck' => 'Yük maşını', 'leaf' => 'Yarpaq', 'flask' => 'Laboratoriya', 'snow' => 'Qar dənəsi', 'sun' => 'Günəş', 'heart' => 'Ürək'];

return [
    'slides' => [
        'label' => 'Mənşət slaydları', 'icon' => 'image', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['shot', 'name', 'bg', 'sort', 'status'],
        'hint' => 'Ana səhifənin ən üstündəki tam ekran rəngli səhnələr. Hər slayd bir məhsuldur.',
        'fields' => [
            ['name' => 'name', 'label' => 'Qısa ad (seçicidə və sorğu panelində)', 'type' => 'text', 'required' => true, 'i18n' => true],
            ['name' => 'kicker', 'label' => 'Üst yazı (məs. "Ujar | soyuq sıxılmış")', 'type' => 'text', 'i18n' => true],
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'required' => true, 'i18n' => true],
            ['name' => 'tagline', 'label' => 'Şüar (başlığın altındakı qalın sətir)', 'type' => 'text', 'i18n' => true],
            ['name' => 'text', 'label' => 'Təsvir', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'pills', 'label' => 'Xüsusiyyətlər (hər sətir bir bənd)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'volume', 'label' => 'Həcm / qablaşdırma (məs. "750 ml | 1 L")', 'type' => 'text', 'i18n' => true],
            ['name' => 'word', 'label' => 'Arxa fondakı iri söz (məs. NAR)', 'type' => 'text', 'i18n' => true],
            ['name' => 'h_colors', 'label' => 'Rənglər', 'type' => 'heading'],
            ['name' => 'bg', 'label' => 'Fon rəngi', 'type' => 'color', 'default' => '#8e0f24'],
            ['name' => 'word_color', 'label' => 'İri sözün rəngi', 'type' => 'color', 'default' => '#7b0b1e'],
            ['name' => 'tone', 'label' => 'Mətn rəngi', 'type' => 'select', 'options' => ['light' => 'Ağ mətn (tünd fon üçün)', 'dark' => 'Tünd mətn (açıq fon üçün)']],
            ['name' => 'h_images', 'label' => 'Şəkillər', 'type' => 'heading'],
            ['name' => 'shot', 'label' => 'Əsas şəkil (fonu şəffaf PNG/WebP)', 'type' => 'image', 'required' => true],
            ['name' => 'shot_tall', 'label' => 'Əsas şəkil şaquli butulkadır', 'type' => 'bool'],
            ['name' => 'swatch', 'label' => 'Seçici dairəsindəki kiçik şəkil (boş qalsa, əsas şəkil)', 'type' => 'image'],
            ['name' => 'h_fl', 'label' => 'Uçan meyvə parçaları (istəyə bağlı, en piksellə)', 'type' => 'heading'],
            ['name' => 'fl1', 'label' => 'Parça 1 (yuxarı, ortada)', 'type' => 'image'],
            ['name' => 'fl1_w', 'label' => 'Parça 1 eni', 'type' => 'number', 'default' => 110],
            ['name' => 'fl2', 'label' => 'Parça 2 (aşağı, sağda)', 'type' => 'image'],
            ['name' => 'fl2_w', 'label' => 'Parça 2 eni', 'type' => 'number', 'default' => 100],
            ['name' => 'fl3', 'label' => 'Parça 3 (yuxarı, sağda)', 'type' => 'image'],
            ['name' => 'fl3_w', 'label' => 'Parça 3 eni', 'type' => 'number', 'default' => 120],
            ['name' => 'fl4', 'label' => 'Parça 4 (aşağı, solda, bulanıq)', 'type' => 'image'],
            ['name' => 'fl4_w', 'label' => 'Parça 4 eni', 'type' => 'number', 'default' => 280],
            ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1],
        ],
    ],
    'product_lines' => [
        'label' => 'Məhsul istiqamətləri', 'icon' => 'grid', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'title', 'tag', 'sort', 'status'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'required' => true, 'i18n' => true],
            ['name' => 'tag', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'image', 'label' => 'Şəkil', 'type' => 'image'],
            ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1],
        ],
    ],
    'products' => [
        'label' => 'Ujar məhsulları', 'icon' => 'star', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['image', 'title', 'badge', 'sort', 'status'],
        'fields' => [
            ['name' => 'title', 'label' => 'Ad', 'type' => 'text', 'required' => true, 'i18n' => true],
            ['name' => 'badge', 'label' => 'Nişan (məs. "Soyuq sıxılmış")', 'type' => 'text', 'i18n' => true],
            ['name' => 'badge_style', 'label' => 'Nişanın rəngi', 'type' => 'select', 'options' => ['wine' => 'Tünd qırmızı', 'ice' => 'Buz mavisi']],
            ['name' => 'text', 'label' => 'Təsvir', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'meta', 'label' => 'Kiçik etiketlər (hər sətir bir etiket: həcm, tərkib və s.)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'image', 'label' => 'Şəkil', 'type' => 'image', 'required' => true],
            ['name' => 'in_footer', 'label' => 'Footer-də göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1],
        ],
    ],
    'steps' => [
        'label' => 'İstehsal mərhələləri', 'icon' => 'layers', 'group' => 'home',
        'order' => 'sort ASC, id ASC',
        'list' => ['title', 'icon', 'sort', 'status'],
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'required' => true, 'i18n' => true],
            ['name' => 'text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'icon', 'label' => 'İkon', 'type' => 'select', 'options' => STEP_ICONS],
            ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1],
        ],
    ],
    'pages' => [
        'label' => 'Səhifələr', 'icon' => 'file', 'group' => 'content',
        'order' => 'sort ASC, id ASC',
        'list' => ['title', 'slug', 'status'],
        'hint' => 'Əlavə səhifələr (məs. Keyfiyyət siyasəti, Vakansiyalar). Menyuya "Menyu" bölməsindən əlavə edin.',
        'fields' => [
            ['name' => 'title', 'label' => 'Başlıq', 'type' => 'text', 'required' => true, 'i18n' => true],
            ['name' => 'slug', 'label' => 'URL (slug)', 'type' => 'slug', 'from' => 'title'],
            ['name' => 'excerpt', 'label' => 'Qısa təsvir (başlığın altında)', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'content', 'label' => 'Məzmun', 'type' => 'html', 'i18n' => true],
            ['name' => 'image', 'label' => 'Üst şəkil', 'type' => 'image'],
            ['name' => 'meta_title', 'label' => 'SEO başlıq', 'type' => 'text', 'tab' => 'seo', 'i18n' => true],
            ['name' => 'meta_desc', 'label' => 'SEO təsvir', 'type' => 'textarea', 'tab' => 'seo', 'i18n' => true],
            ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1],
        ],
    ],
    'menu_items' => [
        'label' => 'Menyu', 'icon' => 'menu', 'group' => 'site',
        'order' => 'sort ASC, id ASC',
        'list' => ['label', 'link', 'in_header', 'in_footer', 'sort', 'status'],
        'fields' => [
            ['name' => 'label', 'label' => 'Ad', 'type' => 'text', 'required' => true, 'i18n' => true],
            ['name' => 'link', 'label' => 'Link', 'type' => 'link', 'required' => true],
            ['name' => 'in_header', 'label' => 'Yuxarı menyuda', 'type' => 'bool', 'default' => 1],
            ['name' => 'in_footer', 'label' => 'Footer-də', 'type' => 'bool', 'default' => 1],
            ['name' => 'new_tab', 'label' => 'Yeni pəncərədə aç', 'type' => 'bool'],
            ['name' => 'sort', 'label' => 'Sıra', 'type' => 'number'],
            ['name' => 'status', 'label' => 'Aktiv', 'type' => 'bool', 'default' => 1],
        ],
    ],
    'subscribers' => [
        'label' => 'Abunəçilər', 'icon' => 'mail', 'group' => 'inbox',
        'order' => 'id DESC',
        'list' => ['email', 'created'],
        'export' => true,
        'fields' => [
            ['name' => 'email', 'label' => 'E-poçt', 'type' => 'text', 'required' => true],
            ['name' => 'created', 'label' => 'Tarix', 'type' => 'datetime'],
        ],
    ],
];
