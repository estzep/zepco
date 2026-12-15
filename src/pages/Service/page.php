<?php
require_once __DIR__ . '/../../lib/services.php';

if (!isset($service) || !is_array($service)) {
    $service = service_from_path(request_path());
}

if ($service === null) {
    include __DIR__ . '/../Error/page.php';
    return;
}

$paragraphs = [];
if (isset($service['paragraphs']) && is_array($service['paragraphs'])) {
    foreach ($service['paragraphs'] as $paragraph) {
        if (is_string($paragraph) && trim($paragraph) !== '') {
            $paragraphs[] = $paragraph;
        }
    }
}

$title = $service['title'] ?? '';
$description = $service['description'] ?? '';
$image = $service['image'] ?? '';
?>

<link rel="stylesheet" href="/src/pages/Service/styles.css">

<section class="serviceHero">
    <?php if ($image !== ''): ?>
    <img src="<?php echo h($image); ?>" alt="">
    <?php endif; ?>
    <div class="overlay"></div>
    <div class="container">
        <div class="content">
            <h1><?php echo h($title); ?></h1>
            <?php if ($description !== ''): ?>
            <p class="subtitle"><?php echo h($description); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php if (count($paragraphs) > 0): ?>
<section class="serviceBody">
    <div class="container">
        <div class="content">
            <?php foreach ($paragraphs as $paragraph): ?>
            <p><?php echo h($paragraph); ?></p>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="serviceCta">
    <div class="container">
        <div class="content">
            <h2>Ponte en Contacto</h2>
            <p>Para contactarnos, llena el formulario y nos pondremos en contacto a la brevedad o bien llama al <a href="tel:+525552606244,0">+52 (55) 5260 6244 ext. 0</a>.</p>
            <a href="/#contact" class="btn btnType1">Ponte en contacto</a>
        </div>
    </div>
</section>
