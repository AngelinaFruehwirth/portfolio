<?php

$data = $args['data'];

?>

<section data-module="page-intro">

    <!-- Intro Content -->

    <div class="intro-content">

        <h1 class="title">
            <?= esc_html($data['title']) ?>
        </h1>

        <?php if (!empty($data['text'])) : ?>

            <div class="text">
                <?= wpautop(esc_html($data['text'])) ?>
            </div>

        <?php endif; ?>

    </div>


    <!-- Intro Image -->

    <?php if (!empty($data['image']['src'])) : ?>

        <div class="intro-image-wrapper">

            <img
                class="intro-image"
                src="<?= esc_url($data['image']['src']) ?>"
                alt="<?= esc_attr($data['image']['alt'] ?? '') ?>"
            >

        </div>

    <?php endif; ?>

</section>