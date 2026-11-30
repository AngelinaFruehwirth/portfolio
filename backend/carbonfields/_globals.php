<?php
use Carbon_Fields\Container;
use Carbon_Fields\Field;

// -> Inhaltsfeld-Konfiguration der globalen Einstellungen des Themes
Container::make('theme_options', 'Globales')
    ->add_fields([
        Field::make('image', 'logo', 'Logo')->set_required(),

        Field::make('complex', 'socials', 'Socials')
            ->add_fields([
                Field::make('text', 'title', 'Titel')->set_required(),
                Field::make('text', 'link', 'Link')->set_required(),
                Field::make('image', 'icon', 'Icon')->set_required(),
            ])
            ->set_layout('tabbed-vertical')
            ->set_header_template('<% if (title) { %> <%- title %><% } %>'),

        // -> Kontaktformular
        Field::make('separator', 'contact_separator', 'Kontaktformular'),

        Field::make('text', 'contact_recipient', 'Empfänger E-Mail-Adresse')
            ->set_attribute('type', 'email')
            ->set_help_text('An diese E-Mail-Adresse werden Nachrichten aus dem Kontaktformular gesendet.')
            ->set_required(),
    ]);