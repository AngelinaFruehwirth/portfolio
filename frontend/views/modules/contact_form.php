<?php
$data = $args['data'];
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
        <form class="contact-form" method="post">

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
                    maxlength="150"
                    required
                >
            </div>

            <!-- Message -->
            <div class="form-field">
                <label for="contact-message">Nachricht</label>
                <textarea
                    id="contact-message"
                    name="contact_message"
                    rows="6"
                    maxlength="5000"
                    required
                ></textarea>
            </div>

            <!-- Submit Button -->
            <button class="submit-button" type="submit" disabled>
                Senden
            </button>

            <p class="form-notice">
                Das Kontaktformular ist noch nicht aktiv.
            </p>

        </form>

    </div>

</section>