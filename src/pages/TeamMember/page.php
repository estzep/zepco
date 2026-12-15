<?php
require_once __DIR__ . '/../../data/team.php';

$photo = trim((string) ($teamMember['image'] ?? ''));
$email = trim((string) ($teamMember['email'] ?? ''));
$bio = member_bio($teamMember);
?>

<link rel="stylesheet" href="/src/pages/TeamMember/styles.css">

<section class="memberHero">
    <img src="/src/assets/img/heroSection2.png" alt="">
    <div class="container">
        <div class="content">
            <p class="back"><a href="/team/">Volver al equipo</a></p>
            <h1><?php echo escape_html($teamMember['name']); ?></h1>
            <p class="position"><?php echo escape_html($teamMember['position']); ?></p>
        </div>
    </div>
</section>

<section class="memberProfile">
    <div class="container">
        <div class="content">
            <?php if ($photo !== ''): ?>
            <div class="image">
                <div class="frame">
                    <img src="<?php echo escape_html($photo); ?>" alt="<?php echo escape_html($teamMember['name']); ?>">
                    <div class="square"></div>
                </div>
            </div>
            <?php endif; ?>
            <div class="details">
                <div class="detailsMain">
                    <?php if ($email !== ''): ?>
                    <p class="email">
                        <a href="mailto:<?php echo escape_html($email); ?>">
                            <img src="/src/assets/icons/mail.svg" alt="" class="icon">
                            <?php echo escape_html($email); ?>
                        </a>
                    </p>
                    <?php endif; ?>
                    <?php if ($bio !== ''): ?>
                    <div class="bio">
                        <h2>Semblanza</h2>
                        <?php echo format_member_bio($teamMember); ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="cta">
                    <p>Para contactarnos, llena el formulario y nos pondremos en contacto a la brevedad.</p>
                    <a href="/#contact" class="btn btnType1">Ponte en contacto</a>
                </div>
            </div>
        </div>
    </div>
</section>
