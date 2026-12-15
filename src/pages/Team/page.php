<?php
require_once __DIR__ . '/../../data/team.php';
$team = load_team();
?>

<link rel="stylesheet" href="/src/pages/Team/styles.css">

<?php include("src/components/TeamHeroSection/component.php");?>
<section id="team" class="team">
    <div class="container">
        <div class="content">
            <h4>Socios</h4>
            <div class="teamMembers">
                <?php foreach ($team as $member): ?>
                <div class="teamMember" style="order: <?php echo (int) $member['order']; ?>;">
                    <div class="image">
                        <img src="<?php echo escape_html($member['image']); ?>" alt="<?php echo escape_html($member['name']); ?>">
                    </div>
                    <div class="info">
                        <h5><?php echo escape_html($member['name']); ?></h5>
                        <p class="position"><?php echo escape_html($member['position']); ?></p>
                        <?php if (member_bio($member) !== ''): ?>
                        <p class="description"><?php echo escape_html($member['description']); ?></p>
                        <?php endif; ?>
                        <a href="/team/<?php echo escape_html(rawurlencode($member['username'])); ?>/">Más información</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php include("src/components/ContactSection/component.php");?>
