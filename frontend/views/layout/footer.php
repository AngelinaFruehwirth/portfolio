<?php
$menu = get_menu_by_slug('legals');
$logo = get_globals_logo();
$socials = get_globals_socials();
?>

<footer data-layout="footer">

    <!-- Logo & Copyright -->

    <div class="footer-brand">

        <a href="<?= esc_url(home_url('/')) ?>">
            <img class="logo"
                 src="<?= esc_url($logo['src']) ?>"
                 alt="<?= esc_attr($logo['alt']) ?>">
        </a>

        <p class="copyright">
            &copy; <?= wp_date('Y') ?> Angelina Frühwirth
        </p>

    </div>


    <!-- Navigation & Social Media -->

    <div class="footer-links">

        <!-- Navigation -->

        <nav class="nav-container">
            <ul class="nav">

                <?php foreach ($menu as $item) : ?>

                    <li class="nav-item">
                        <a target="<?= esc_attr($item['target']) ?>"
                           href="<?= esc_url($item['url']) ?>">
                            <?= esc_html($item['title']) ?>
                        </a>
                    </li>

                <?php endforeach; ?>

            </ul>
        </nav>


        <!-- Social Media -->

        <div class="socials">

            <?php foreach ($socials as $item) : ?>

                <a target="_blank"
                   rel="noopener noreferrer"
                   href="<?= esc_url($item['link']) ?>"
                   aria-label="Link zu <?= esc_attr($item['title']) ?>">

                    <img src="<?= esc_url($item['icon']['src']) ?>"
                         alt="<?= esc_attr($item['icon']['alt']) ?>">

                </a>

            <?php endforeach; ?>

        </div>

    </div>

</footer>