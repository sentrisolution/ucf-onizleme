<?php
/**
 * Admin paneldəki "Parametrlər" bölməsinin sahələri. setting('key') ilə oxunur.
 */
defined('ROOT') || exit;

return [
    'general' => [
        'label' => 'Ümumi',
        'fields' => [
            ['name' => 'site_name', 'label' => 'Sayt adı', 'type' => 'text'],
            ['name' => 'logo', 'label' => 'Loqo (header)', 'type' => 'image'],
            ['name' => 'ujar_logo', 'label' => 'Ujar loqosu (tünd fon üçün, ağ)', 'type' => 'image'],
            ['name' => 'favicon', 'label' => 'Favicon', 'type' => 'image'],
            ['name' => 'cta_label', 'label' => 'Header düyməsinin mətni', 'type' => 'text', 'i18n' => true],
            ['name' => 'cta_link', 'label' => 'Header düyməsinin linki', 'type' => 'link'],
            ['name' => 'footer_text', 'label' => 'Footer-də qısa mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'copyright', 'label' => 'Copyright mətni ({il} avtomatik cari il olur)', 'type' => 'text', 'i18n' => true],
        ],
    ],
    'contact' => [
        'label' => 'Əlaqə',
        'fields' => [
            ['name' => 'phone', 'label' => 'Əsas telefon (header və footer-də)', 'type' => 'text'],
            ['name' => 'phone_label', 'label' => 'Əsas telefonun izahı', 'type' => 'text', 'i18n' => true],
            ['name' => 'phone2', 'label' => 'İkinci telefon', 'type' => 'text'],
            ['name' => 'phone2_label', 'label' => 'İkinci telefonun izahı', 'type' => 'text', 'i18n' => true],
            ['name' => 'email', 'label' => 'E-poçt', 'type' => 'text'],
            ['name' => 'address', 'label' => 'Ünvan', 'type' => 'text', 'i18n' => true],
            ['name' => 'map_url', 'label' => 'Ünvanın xəritə linki (Google Maps, istəyə bağlı)', 'type' => 'url'],
            ['name' => 'hours', 'label' => 'İş saatları (hər sətir: Gün | Saat)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'whatsapp', 'label' => 'WhatsApp nömrəsi (yalnız rəqəmlər, məs. 994503341692; boş qalsa, düymə görünmür)', 'type' => 'text'],
            ['name' => 'notify_email', 'label' => 'Yeni sorğular bu e-poçta da göndərilsin (istəyə bağlı)', 'type' => 'text'],
        ],
    ],
    'social' => [
        'label' => 'Sosial şəbəkələr',
        'fields' => [
            ['name' => 'instagram', 'label' => 'Instagram', 'type' => 'url'],
            ['name' => 'facebook', 'label' => 'Facebook', 'type' => 'url'],
            ['name' => 'linkedin', 'label' => 'LinkedIn', 'type' => 'url'],
            ['name' => 'youtube', 'label' => 'YouTube', 'type' => 'url'],
            ['name' => 'tiktok', 'label' => 'TikTok', 'type' => 'url'],
        ],
    ],
    'hero' => [
        'label' => 'Mənşət',
        'fields' => [
            ['name' => 'hero_h1', 'label' => 'Gizli əsas başlıq (H1, axtarış sistemləri üçün)', 'type' => 'text', 'i18n' => true],
            ['name' => 'hero_autoplay', 'label' => 'Slaydların dəyişmə intervalı (saniyə, 0 = avtomatik dəyişməsin)', 'type' => 'number', 'default' => 6],
            ['name' => 'show_build', 'label' => '"Sorğunu qur" panelini göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'build_title', 'label' => 'Panelin başlığı', 'type' => 'text', 'i18n' => true],
            ['name' => 'build_who', 'label' => '"Kim üçün" seçimləri (hər sətir bir seçim, ilki seçili olur)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'build_vol', 'label' => '"Həcm" seçimləri', 'type' => 'lines', 'i18n' => true],
            ['name' => 'build_geo', 'label' => '"Çatdırılma" seçimləri', 'type' => 'lines', 'i18n' => true],
            ['name' => 'ticker', 'label' => 'Mənşətin altındakı axan yazılar (hər sətir bir söz)', 'type' => 'lines', 'i18n' => true],
        ],
    ],
    'sections' => [
        'label' => 'Bölmə mətnləri',
        'fields' => [
            ['name' => 'h_about', 'label' => 'Haqqımızda', 'type' => 'heading'],
            ['name' => 'show_about', 'label' => 'Bölməni göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'about_kicker', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'about_title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'about_title_em', 'label' => 'Başlığın rəngli hissəsi', 'type' => 'text', 'i18n' => true],
            ['name' => 'about_lead', 'label' => 'Giriş cümləsi (iri)', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'about_text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'about_image', 'label' => 'Əsas şəkil', 'type' => 'image'],
            ['name' => 'about_photo', 'label' => 'Kiçik foto (polaroid)', 'type' => 'image'],
            ['name' => 'about_photo_caption', 'label' => 'Kiçik fotonun yazısı', 'type' => 'text', 'i18n' => true],

            ['name' => 'h_lines', 'label' => 'Məhsul istiqamətləri', 'type' => 'heading'],
            ['name' => 'show_lines', 'label' => 'Bölməni göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'lines_kicker', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'lines_title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'lines_title_em', 'label' => 'Başlığın rəngli hissəsi', 'type' => 'text', 'i18n' => true],
            ['name' => 'lines_note', 'label' => 'Sağdakı qeyd', 'type' => 'textarea', 'i18n' => true],

            ['name' => 'h_ujar', 'label' => 'Ujar', 'type' => 'heading'],
            ['name' => 'show_ujar', 'label' => 'Bölməni göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'ujar_kicker', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'ujar_title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'ujar_title_em', 'label' => 'Başlığın rəngli hissəsi', 'type' => 'text', 'i18n' => true],
            ['name' => 'ujar_intro', 'label' => 'Giriş mətni', 'type' => 'textarea', 'i18n' => true],

            ['name' => 'h_frozen', 'label' => 'Donmuş seriya', 'type' => 'heading'],
            ['name' => 'show_frozen', 'label' => 'Bölməni göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'frozen_kicker', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'frozen_title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'frozen_title_em', 'label' => 'Başlığın rəngli hissəsi', 'type' => 'text', 'i18n' => true],
            ['name' => 'frozen_text', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'frozen_uses', 'label' => 'İstifadə yerləri (hər sətir bir söz)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'frozen_note', 'label' => 'Kiçik qeyd', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'frozen_img1', 'label' => 'Şəkil 1', 'type' => 'image'],
            ['name' => 'frozen_img2', 'label' => 'Şəkil 2', 'type' => 'image'],
            ['name' => 'frozen_img3', 'label' => 'Şəkil 3', 'type' => 'image'],

            ['name' => 'h_process', 'label' => 'İstehsal', 'type' => 'heading'],
            ['name' => 'show_process', 'label' => 'Bölməni göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'process_kicker', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'process_title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'process_title_em', 'label' => 'Başlığın rəngli hissəsi', 'type' => 'text', 'i18n' => true],

            ['name' => 'h_news', 'label' => 'Abunə bloku', 'type' => 'heading'],
            ['name' => 'show_news', 'label' => 'Bölməni göstər', 'type' => 'bool', 'default' => 1],
            ['name' => 'news_title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'news_text', 'label' => 'Mətn', 'type' => 'text', 'i18n' => true],
        ],
    ],
    'form' => [
        'label' => 'Əməkdaşlıq forması',
        'fields' => [
            ['name' => 'coop_kicker', 'label' => 'Üst yazı', 'type' => 'text', 'i18n' => true],
            ['name' => 'coop_title', 'label' => 'Başlıq', 'type' => 'text', 'i18n' => true],
            ['name' => 'coop_title_em', 'label' => 'Başlığın rəngli hissəsi', 'type' => 'text', 'i18n' => true],
            ['name' => 'coop_lede', 'label' => 'Mətn', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'form_topics', 'label' => '"Nə ilə maraqlanırsınız?" seçimləri (hər sətir bir seçim)', 'type' => 'lines', 'i18n' => true],
            ['name' => 'form_ok', 'label' => 'Göndərildikdən sonra çıxan mesaj', 'type' => 'textarea', 'i18n' => true],
        ],
    ],
    'seo' => [
        'label' => 'SEO və kodlar',
        'fields' => [
            ['name' => 'meta_title', 'label' => 'Ana səhifənin SEO başlığı', 'type' => 'text', 'i18n' => true],
            ['name' => 'meta_desc', 'label' => 'Ana səhifənin SEO təsviri', 'type' => 'textarea', 'i18n' => true],
            ['name' => 'og_image', 'label' => 'Sosial şəbəkədə paylaşım şəkli (1200x630)', 'type' => 'image'],
            ['name' => 'head_code', 'label' => '&lt;head&gt; daxilinə əlavə kod (Google Analytics, Meta Pixel və s.)', 'type' => 'code'],
            ['name' => 'body_code', 'label' => '&lt;/body&gt; öncəsi əlavə kod', 'type' => 'code'],
        ],
    ],
];
