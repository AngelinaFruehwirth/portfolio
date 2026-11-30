<?php

$data = $args['data'];

?>

<section data-module="project-details">

    <!-- Project Image -->

    <?php if (!empty($data['image']['src'])) : ?>

        <img
            class="image"
            src="<?= esc_url($data['image']['src']) ?>"
            alt="<?= esc_attr($data['image']['alt'] ?? '') ?>"
            loading="lazy"
        >

    <?php endif; ?>


    <!-- Project Information -->

    <div class="project-info">

        <!-- Title -->

        <?php if (!empty($data['title'])) : ?>

            <h2 class="title">
                <?= esc_html($data['title']) ?>
            </h2>

        <?php endif; ?>


        <!-- Description -->

        <div class="description">
            <?= wp_kses_post(wpautop($data['text'])) ?>
        </div>


        <!-- Projektdetails -->

        <?php if (!empty($data['credits'])) : ?>

            <div class="credits">

                <h3 class="credits-title">Projektdetails</h3>

                <p class="credits-text">
                    <?= nl2br(esc_html($data['credits'])) ?>
                </p>

            </div>

        <?php endif; ?>

    </div>

</section>
