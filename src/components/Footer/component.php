<?php
require_once __DIR__ . '/../../lib/services.php';
$footerServices = public_services();
?>
<link rel="stylesheet" href="/src/components/Footer/styles.css">

<footer class="footer">
    <div class="container">
        <div class="content">
            <div class="about">
                <a href="/#home"><img src="/src/assets/img/zepco-logo.svg" alt="Zepeda & Torres Abogados"></a>
                <p>
                    Somos un despacho de abogados en la Ciudad de México con más de 50 años de experiencia en consultoría legal y litigio en todo el país y corresponsales internacionales.
                </p>
            </div>
            <div class="link-columns">
                <div class="link-column">
                    <h3>Navegación</h3>
                    <ul>
                        <li><a href="/#home">Inicio</a></li>
                        <li><a href="/#about">Nosotros</a></li>
                        <li><a href="/#services">Servicios Jurídicos</a></li>
                        <li><a href="/team/">Equipo</a></li>
                        <li><a href="/#contact">Contacto</a></li>
                    </ul>
                </div>
                <div class="link-column">
                    <h3>Servicios Jurídicos</h3>
                    <ul>
                        <?php foreach ($footerServices as $footerService): ?>
                        <li><a href="/servicios/<?php echo h($footerService['name']); ?>/"><?php echo h($footerService['title']); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="link-column">
                    <h3>Información</h3>
                    <ul>
                        <li><a href="mailto:contacto@zepco.mx"><img src="/src/assets/icons/mail.svg" alt="Correo electrónico" class="icon">contacto@zepco.mx</a></li>
                        <li><a href="tel:+525552606244,0"><img src="/src/assets/icons/phone.svg" alt="Teléfono" class="icon">+52 (55) 5260 6244 ext. 0</a></li>
                        <li><a href="https://maps.app.goo.gl/XER4Q3CTpkLnfZWn6" target="_blank"><img src="/src/assets/icons/map-pin.svg" alt="Ubicación" class="icon">Calle Bahía de la Concepción #14 Cuarto Piso, Colonia Verónica Anzures, 11300, Ciudad de México</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>Copyright (C) 2025. Zepeda Abogados, S.C. Derechos Reservados</p>
                <p><a href="/">Aviso de privacidad</a></p>
            </div>
        </div>
    </div>
</footer>
