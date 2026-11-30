
<?php
$data = $args['data'];

/* Contact form status */

$status = isset($_GET['status']) && is_string($_GET['status'])
    ? sanitize_key(wp_unslash($_GET['status']))
    : '';

$notices = [
    'success' => 'Vielen Dank für deine Nachricht!',
    'error' => 'Deine Nachricht konnte nicht versendet werden. Bitte versuche es erneut.',
    'invalid' => 'Bitte überprüfe deine Eingaben.',
    'limit' => 'Bitte warte eine Minute, bevor du eine weitere Nachricht sendest.'
];
?>

<section data-module="contact-form">

    <!-- Contact Container -->
    <div class="contact-container">

        <!-- Title -->
        <h1 class="title">
            <?= esc_html($data['title']) ?>
        </h1>

        <!-- Optional Introduction -->
        <?php if (!empty($data['text'])) : ?>
            <p class="intro">
                <?= esc_html($data['text']) ?>
            </p>
        <?php endif; ?>

        <!-- Contact Form -->
        <form
            class="contact-form"
            method="post"
            action="<?= esc_url(admin_url('admin-post.php')) ?>"
        >

            <!-- Form Action -->
            <input
                type="hidden"
                name="action"
                value="portfolio_contact"
            >

            <!-- Security Token -->
            <?php wp_nonce_field('portfolio_contact', 'contact_nonce'); ?>

            <!-- Honeypot Spam Protection -->
            <div hidden aria-hidden="true">
                <label for="contact-website">Website</label>
                <input
                    type="text"
                    id="contact-website"
                    name="contact_website"
                    tabindex="-1"
                    autocomplete="off"
                >
            </div>

            <!-- Name -->
            <div class="form-field">
                <label for="contact-name">Name</label>
                <input
                    type="text"
                    id="contact-name"
                    name="contact_name"
                    autocomplete="name"
                    maxlength="100"
                    required
                >
            </div>

            <!-- Email -->
            <div class="form-field">
                <label for="contact-email">E-Mailadresse</label>
                <input
                    type="email"
                    id="contact-email"
                    name="contact_email"
                    autocomplete="email"
                    maxlength="254"
                    required
                >
            </div>

            <!-- Subject -->
            <div class="form-field">
                <label for="contact-subject">Betreff</label>
                <input
                    type="text"
                    id="contact-subject"
                    name="contact_subject"
                    maxlength="100"
                    aria-describedby="subject-counter"
                    required
                >

                <!-- Subject Character Counter -->
                <span
                    class="character-counter"
                    id="subject-counter"
                    data-counter-for="contact-subject"
                >
                    0 / 100 Zeichen
                </span>
            </div>

            <!-- Message -->
            <div class="form-field">
                <label for="contact-message">Nachricht</label>
                <textarea
                    id="contact-message"
                    name="contact_message"
                    rows="6"
                    maxlength="1500"
                    aria-describedby="message-counter"
                    required
                ></textarea>

                <!-- Message Character Counter -->
                <span
                    class="character-counter"
                    id="message-counter"
                    data-counter-for="contact-message"
                >
                    0 / 1500 Zeichen
                </span>
            </div>

            <!-- Submit Button -->
            <button class="submit-button" type="submit">
                Senden
            </button>

            <!-- Form Feedback -->
            <?php if (isset($notices[$status])) : ?>
                <p
                    class="form-notice <?= $status === 'success' ? 'is-success' : 'is-error' ?>"
                    role="status"
                >
                    <?= esc_html($notices[$status]) ?>
                </p>
            <?php endif; ?>

        </form>

    </div>

</section>
