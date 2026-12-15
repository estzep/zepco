<?php
require_once __DIR__ . '/../../data/team.php';

$metadataJson = file_get_contents(__DIR__ . '/../../data/metadata.json');
$metadataData = json_decode($metadataJson, true);
$metadata = $metadataData['metadata'];
$site = $metadataData['site'];

$page = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (!isset($teamMember)) {
    $teamMember = team_member_from_path($page);
}

$title = $metadata[$page]['title'] ?? 'Zepeda & Torres Abogados';
$description = $metadata[$page]['description'] ?? '';
$robots = $metadata[$page]['robots'] ?? 'noindex, nofollow';
$ogType = 'website';

if ($teamMember !== null && !isset($metadata[$page])) {
    $title = $teamMember['name'] . ' — ' . $site['name'];
    $description = member_meta_description($teamMember, $site['name']);
    $robots = 'index, follow';
    $ogType = 'profile';
}

$canonicalUrl = 'https://zepco.mx' . $page;
$ogImageUrl = $site['url'] . $site['ogImage'];
$ogImageAlt = $site['ogImageAlt'] ?? '';
$logoUrl = $site['url'] . $site['logo'];
$isIndexable = stripos($robots, 'noindex') === false;

$structuredData = null;
if ($teamMember !== null && $isIndexable) {
    $structuredData = member_structured_data($teamMember, $site);
} elseif ($isIndexable) {
    $homeDescription = $metadata['/']['description'];
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $site['url'] . '/#organization',
                'name' => $site['name'],
                'legalName' => $site['legalName'],
                'url' => $site['url'] . '/',
                'logo' => $logoUrl,
                'email' => $site['email'],
                'telephone' => $site['telephone'],
                'address' => array_merge(['@type' => 'PostalAddress'], $site['address']),
            ],
            [
                '@type' => 'LegalService',
                '@id' => $site['url'] . '/#legalservice',
                'name' => $site['name'],
                'url' => $site['url'] . '/',
                'image' => $logoUrl,
                'description' => $homeDescription,
                'email' => $site['email'],
                'telephone' => $site['telephone'],
                'address' => array_merge(['@type' => 'PostalAddress'], $site['address']),
                'parentOrganization' => ['@id' => $site['url'] . '/#organization'],
            ],
        ],
    ];
}
?>

<head>
    <!-- General -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="<?php echo escape_html($robots); ?>">
    <meta name="author" content="Qarta Online">
    <title><?php echo escape_html($title); ?></title>
    <meta name="description" content="<?php echo escape_html($description); ?>">
    <link rel="canonical" href="<?php echo escape_html($canonicalUrl); ?>">
    <meta name="url" content="<?php echo escape_html($canonicalUrl); ?>">

    <!-- Open Graph -->
    <meta property="og:title" content="<?php echo escape_html($title); ?>">
    <meta property="og:description" content="<?php echo escape_html($description); ?>">
    <meta property="og:url" content="<?php echo escape_html($canonicalUrl); ?>">
    <meta property="og:type" content="<?php echo escape_html($ogType); ?>">
    <?php if ($ogType === 'profile' && $teamMember !== null): ?>
    <meta property="profile:username" content="<?php echo escape_html($teamMember['username']); ?>">
    <?php endif; ?>
    <meta property="og:image" content="<?php echo escape_html($ogImageUrl); ?>">
    <meta property="og:image:width" content="<?php echo (int) $site['ogImageWidth']; ?>">
    <meta property="og:image:height" content="<?php echo (int) $site['ogImageHeight']; ?>">
    <meta property="og:image:alt" content="<?php echo escape_html($ogImageAlt); ?>">
    <meta property="og:locale" content="<?php echo escape_html($site['locale']); ?>">
    <meta property="og:site_name" content="<?php echo escape_html($site['name']); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo escape_html($title); ?>">
    <meta name="twitter:description" content="<?php echo escape_html($description); ?>">
    <meta name="twitter:image" content="<?php echo escape_html($ogImageUrl); ?>">
    <meta name="twitter:image:alt" content="<?php echo escape_html($ogImageAlt); ?>">

    <?php if ($structuredData !== null): ?>
    <script type="application/ld+json"><?php echo json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG); ?></script>
    <?php endif; ?>
    
    <!-- Favicon and icons -->
    <link rel="icon" href="/favicon.ico">

    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="/src/assets/styles/fonts.css">
    <link rel="stylesheet" href="/src/assets/styles/buttons.css">
    <link rel="stylesheet" href="/src/assets/styles/globals.css">
</head>
