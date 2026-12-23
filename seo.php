<?php

$currentPage = basename($_SERVER['PHP_SELF']);

/*
|--------------------------------------------------------------------------
| PAGE SEO DATA - GOODFILL
|--------------------------------------------------------------------------
*/

$seoData = [

    /* HOME PAGE */
    "index.php" => [
        "title" => "GoodFill | Advanced Water Purification Solutions",
        "description" => "GoodFill provides advanced water purification systems, water softeners, RO systems, industrial filters, and healthy water solutions for homes and industries.",
        "keywords" => "GoodFill, water purification, RO systems, water softeners, industrial filters, alkaline water",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* ABOUT PAGE */
    "about-us.php" => [
        "title" => "About GoodFill | Trusted Water Purification Brand",
        "description" => "Learn about GoodFill and our advanced water purification solutions designed for homes, offices, apartments, villas, and industries.",
        "keywords" => "about GoodFill, water purification company, water filter solutions",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* WATER SOFTENERS */
    "water-softeners.php" => [
        "title" => "Water Softeners | GoodFill",
        "description" => "Premium water softeners for flats, apartments, villas, and homes that help reduce hard water problems and improve water quality.",
        "keywords" => "water softeners, hard water filters, home water softener",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* INDUSTRIAL FILTERS */
    "industrial-filters.php" => [
        "title" => "Industrial Water Filters | GoodFill",
        "description" => "Advanced industrial water filtration systems including RO plants, sand filters, carbon filters, and industrial softeners.",
        "keywords" => "industrial water filters, industrial RO plant, industrial filtration systems",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* RO / ALKALINE WATER */
    "ro-alkaline-water.php" => [
        "title" => "RO & Alkaline Water Systems | GoodFill",
        "description" => "Explore RO purified, alkaline, ionized, and healthy drinking water systems designed for homes and commercial spaces.",
        "keywords" => "RO water purifier, alkaline water system, ionized water purifier",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* TAP FILTERS */
    "tap-filters.php" => [
        "title" => "Tap & Shower Filters | GoodFill",
        "description" => "Premium tap filters and shower filters designed to remove chlorine, sediments, and impurities for clean daily water use.",
        "keywords" => "tap filters, shower filters, bathroom water filter",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* APPLIANCE FILTERS */
    "appliance-filters.php" => [
        "title" => "Appliance Water Filters | GoodFill",
        "description" => "Smart appliance water filters for washing machines, refrigerators, coffee machines, dishwashers, and RO systems.",
        "keywords" => "appliance filters, washing machine filter, refrigerator water filter",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* BLOG PAGE */
    "blog.php" => [
        "title" => "Blogs | GoodFill Water Solutions",
        "description" => "Read the latest blogs, tips, and guides about water purification systems, healthy drinking water, and filtration technologies.",
        "keywords" => "water purification blogs, RO system guide, healthy water tips",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* GALLERY */
    "gallery.php" => [
        "title" => "Gallery | GoodFill",
        "description" => "Explore GoodFill product gallery including RO systems, industrial filters, water softeners, and purification installations.",
        "keywords" => "GoodFill gallery, water purifier gallery, industrial filter images",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* CONTACT */
    "contact-us.php" => [
        "title" => "Contact GoodFill | Water Purification Experts",
        "description" => "Contact GoodFill for advanced water purification systems, RO solutions, industrial filters, and expert consultation.",
        "keywords" => "contact GoodFill, water purifier support, RO consultation",
        "canonical" => "",
        "robots" => "index, follow"
    ],

    /* THANK YOU PAGE */
    "thankyou.php" => [
        "title" => "Thank You | GoodFill",
        "description" => "Thank you for contacting GoodFill. Our team will connect with you shortly regarding your inquiry.",
        "keywords" => "thank you page",
        "canonical" => "",
        "robots" => "noindex, nofollow"
    ],

    /* ERROR PAGE */
    "error.php" => [
        "title" => "Page Not Found | GoodFill",
        "description" => "The page you are looking for could not be found.",
        "keywords" => "404 error",
        "canonical" => "",
        "robots" => "noindex, nofollow"
    ]

];


/*
|--------------------------------------------------------------------------
| DEFAULT META
|--------------------------------------------------------------------------
*/

$defaultMeta = [
    "title" => "GoodFill | Advanced Water Purification Solutions",
    "description" => "GoodFill offers advanced water purification systems, water softeners, industrial filters, RO systems, and healthy water solutions.",
    "keywords" => "GoodFill, water purification, RO systems, industrial filters",
    "canonical" => "",
    "robots" => "index, follow"
];


/*
|--------------------------------------------------------------------------
| META SELECTOR
|--------------------------------------------------------------------------
*/

$pageMeta = $seoData[$currentPage] ?? $defaultMeta;

?>