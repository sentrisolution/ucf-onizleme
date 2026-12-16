<?php
/**
 * Dillər. Azərbaycan dili əsas dildir (prefikssiz), ingilis dili /en/ ilə açılır.
 * Məzmun (slaydlar, məhsullar, bölmə mətnləri) admin paneldə hər dil üçün ayrıca yazılır.
 * Aşağıdakı STR siyahısı şablonlardakı sabit interfeys yazılarının ingilis qarşılığıdır.
 */
defined('ROOT') || exit;

const LANGS = ['az' => 'Azərbaycan', 'en' => 'English'];
const DEFAULT_LANG = 'az';

const STR = [
    'Əsas məzmuna keç' => 'Skip to main content',
    'ana səhifə' => 'home',
    'Əsas menyu' => 'Main menu',
    'Menyunu aç' => 'Open menu',
    'Dil' => 'Language',
    'Əməkdaşlıq' => 'Partnership',
    'Səhifələr' => 'Pages',
    'Əlaqə' => 'Contact',
    'Ujar məhsulları' => 'Ujar products',
    'WhatsApp ilə yazın' => 'Message us on WhatsApp',
    '© {il} UCF. Bütün hüquqlar qorunur.' => '© {il} UCF. All rights reserved.',
    'karusel' => 'carousel',
    'Məhsullar' => 'Products',
    'Sorğunu qur' => 'Quick request',
    'Sorğu qur' => 'Build a request',
    'Kim üçün' => 'For',
    'Həcm' => 'Volume',
    'Çatdırılma' => 'Delivery',
    'Azalt' => 'Decrease',
    'Artır' => 'Increase',
    'Sorğuya əlavə et' => 'Add to request',
    'Əvvəlki məhsul' => 'Previous product',
    'Növbəti məhsul' => 'Next product',
    'Məhsul seç' => 'Choose a product',
    'Sürüşdürün' => 'Swipe',
    'İstifadə yerləri' => 'Ways to use',
    'E-poçt ünvanı' => 'Email address',
    'E-poçt ünvanınız' => 'Your email address',
    'Abunə olun' => 'Subscribe',
    'E-poçt' => 'Email',
    'Ünvan' => 'Address',
    'Nə ilə maraqlanırsınız?' => 'What are you interested in?',
    'Adınız' => 'Your name',
    'Ad, soyad' => 'First and last name',
    'Şirkət' => 'Company',
    'İstəyə bağlı' => 'Optional',
    'Telefon' => 'Phone',
    'ad@sirket.az' => 'name@company.com',
    'Mesaj' => 'Message',
    'Həcm, qablaşdırma, çatdırılma yeri...' => 'Volume, packaging, delivery location...',
    'Sorğunu göndər' => 'Send request',
    'Təşəkkür edirik! Sorğunuz qəbul olundu, tezliklə sizinlə əlaqə saxlayacağıq.' => 'Thank you! Your request has been received and we will contact you shortly.',
    'Səhifə tapılmadı' => 'Page not found',
    'Axtardığınız səhifə yoxdur və ya köçürülüb.' => 'The page you are looking for does not exist or has been moved.',
    'Ana səhifəyə qayıt' => 'Back to home page',
    // formlardan gələn cavablar
    'Yanlış sorğu.' => 'Invalid request.',
    'Ad və telefon mütləqdir.' => 'Name and phone are required.',
    'E-poçt ünvanı düzgün deyil.' => 'The email address is not valid.',
    'Çox sayda sorğu göndərildi. Bir az sonra yenidən cəhd edin.' => 'Too many requests. Please try again later.',
    'Bir az sonra yenidən cəhd edin.' => 'Please try again later.',
];
