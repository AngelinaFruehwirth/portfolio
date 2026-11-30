<?php
$data = $args['data'];

$text = trim($data['text'] ?? '');

$speed = $data['speed'] ?? 'normal';
$direction = $data['direction'] ?? 'left';

if ($text === '') {
    return;
}


/* Split text into individual words */

$words = preg_split('/\s+/u', $text);
?>

<section
    data-module="marquee"
    data-speed="<?= esc_attr($speed) ?>"
    data-direction="<?= esc_attr($direction) ?>"
>

    <!-- Accessible Text -->
    <p class="marquee-accessible">
        <?= esc_html($text) ?>
    </p>

    <!-- Marquee Track -->
    <div class="marquee-track" aria-hidden="true">

        <?php for ($i = 0; $i < 2; $i++) : ?>

            <!-- Marquee Group -->
            <div class="marquee-group">

                <?php for ($j = 0; $j < 4; $j++) : ?>

                    <?php foreach ($words as $word) : ?>

                        <span class="marquee-text">
                            <?= esc_html($word) ?>
                        </span>

                        <span class="marquee-separator">
                            ✳
                        </span>

                    <?php endforeach; ?>

                <?php endfor; ?>

            </div>

        <?php endfor; ?>

    </div>

</section>