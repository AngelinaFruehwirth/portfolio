
<?php

/* Contact Form Processing */

add_action('admin_post_nopriv_portfolio_contact', 'portfolio_handle_contact');
add_action('admin_post_portfolio_contact', 'portfolio_handle_contact');


function portfolio_handle_contact() {


    /* Redirect back to contact page */

    $redirect = home_url('/kontakt/');


    /* Check request method */

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        wp_safe_redirect($redirect);
        exit;
    }


    /* Verify security token */

    if (
        !isset($_POST['contact_nonce']) ||
        !is_string($_POST['contact_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['contact_nonce'])),
            'portfolio_contact'
        )
    ) {
        wp_safe_redirect(add_query_arg('status', 'error', $redirect));
        exit;
    }


    /* Honeypot spam protection */

    if (!empty($_POST['contact_website'])) {
        wp_safe_redirect(add_query_arg('status', 'success', $redirect));
        exit;
    }


    /* Validate field types */

    $fields = [
        'contact_name',
        'contact_email',
        'contact_subject',
        'contact_message'
    ];

    foreach ($fields as $field) {

        if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
            wp_safe_redirect(add_query_arg('status', 'invalid', $redirect));
            exit;
        }

    }


    /* Sanitize form fields */

    $name = sanitize_text_field(wp_unslash($_POST['contact_name']));
    $email = sanitize_email(wp_unslash($_POST['contact_email']));
    $subject = sanitize_text_field(wp_unslash($_POST['contact_subject']));
    $message = sanitize_textarea_field(wp_unslash($_POST['contact_message']));


    /* Validate form fields */

    if (
        empty($name) ||
        !is_email($email) ||
        empty($subject) ||
        empty($message) ||
        mb_strlen($name) > 100 ||
        mb_strlen($email) > 254 ||
        mb_strlen($subject) > 100 ||
        mb_strlen($message) > 1500
    ) {
        wp_safe_redirect(add_query_arg('status', 'invalid', $redirect));
        exit;
    }


    /* Get recipient from global theme settings */

    $recipient = sanitize_email(
        carbon_get_theme_option('contact_recipient')
    );

    if (!is_email($recipient)) {
        wp_safe_redirect(add_query_arg('status', 'error', $redirect));
        exit;
    }


    /* Rate limiting */

    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $rate_key = 'portfolio_contact_' . hash_hmac(
        'sha256',
        $ip,
        wp_salt('nonce')
    );

    if (get_transient($rate_key)) {
        wp_safe_redirect(add_query_arg('status', 'limit', $redirect));
        exit;
    }

    set_transient($rate_key, 1, 60);


    /* Prepare email */

    $mail_subject = 'Portfolio – ' . $subject;

    $mail_message =
        "Neue Nachricht über dein Portfolio\n\n" .
        "Name: " . $name . "\n" .
        "E-Mail: " . $email . "\n" .
        "Betreff: " . $subject . "\n\n" .
        "Nachricht:\n" . $message;

    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $email
    ];


    /* Send email */

    $sent = wp_mail(
        $recipient,
        $mail_subject,
        $mail_message,
        $headers
    );


    /* Redirect with status message */

    $status = $sent ? 'success' : 'error';

    wp_safe_redirect(
        add_query_arg('status', $status, $redirect)
    );

    exit;

}
