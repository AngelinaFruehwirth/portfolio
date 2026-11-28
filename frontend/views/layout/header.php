<?php
$menu = get_menu_by_slug(slug:'main');
$logo = get_globals_logo();
?>

<header data-layout="header">

    <!-- Logo -->
    <a class="logo-link" href="<?= esc_url(home_url('/')) ?>">
        <img class="logo" 
            src="<?= esc_url($logo['src']) ?>" 
            alt="<?= esc_attr($logo['alt']) ?>">
    </a>

    <!-- Mobile Menu Button -->
    <button class="menu-toggle"
        type="button"
        aria-label="Menü öffnen"
        aria-expanded="false"
        aria-controls="main-navigation">

        <span></span>
        <span></span>
        <span></span>

    </button>

    <!-- Navigation -->
    <nav class="nav-container" id="main-navigation">
        <ul class="nav">

            <?php foreach ($menu as $item) : ?>

                <?php
                $is_contact = strtolower(trim($item['title'])) === 'kontakt';
                ?>

                <li class="nav-item<?= $is_contact ? ' nav-contact' : '' ?>">

                    <a target="<?= esc_attr($item['target']) ?>"
                        href="<?= esc_url($item['url']) ?>">
                        <?= esc_html($item['title']) ?>
                    </a>

                </li>

            <?php endforeach; ?>

        </ul>
    </nav>

</header>