<?php

$data = $args['data'];

?>

<section data-module="project-hero">

    <!-- Hero Background -->

    <?php if (!empty($data['image']['src'])) : ?>

        <img
            class="hero-image"
            src="<?= esc_url($data['image']['src']) ?>"
            alt="<?= esc_attr($data['image']['alt'] ?? '') ?>"
        >

    <?php endif; ?>


    <!-- Hero Title -->

    <h1 class="hero-title">
        <?= esc_html($data['title']) ?>
    </h1>

</section>
