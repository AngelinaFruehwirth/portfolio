<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;


// -> Konfiguration der verschiedenen Module

function create_modules_field(bool $is_project = false) {

    // -> Unterschiedliche Feldnamen für Seiten und Projekte

    $field_name = $is_project ? 'project_modules' : 'modules';

    $modules = Field::make('complex', $field_name, 'Inhaltsmodule')
        ->set_help_text('Module über das Pluszeichen hinzufügen und in die gewünschte Reihenfolge bringen. Felder mit einem Stern sind Pflichtfelder.');


    // -> Seitenspezifische Module

    if (!$is_project) {

        $modules

            // -> hero_front
            ->add_fields('hero_front', 'Hero Startseite', [
                Field::make('text', 'title', 'Überschrift')
                    ->set_required(),

                Field::make('textarea', 'subline', 'Untertitel')
                    ->set_rows(3)
                    ->set_help_text('Optional. Kurzer Text unterhalb der Überschrift.'),

                Field::make('image', 'image', 'Hintergrundbild')
                    ->set_required(),

                Field::make('image', 'foreground_image', 'Vordergrundbild')
                    ->set_help_text('Optional. Freigestelltes PNG oder WebP mit exakt denselben Bildabmessungen wie das Hintergrundbild.'),
            ])

            // -> overview_projects
            ->add_fields('overview_projects', 'Projektauswahl (Startseite)', [
                Field::make('text', 'title', 'Überschrift')
                    ->set_required(),

                Field::make('association', 'selection', 'Projekte auswählen')
                    ->set_types([
                        [
                            'type' => 'post',
                            'post_type' => 'project',
                        ]
                    ])
                    ->set_max(3)
                    ->set_help_text('Wähle maximal drei Projekte für die Startseite aus.'),
            ])

            // -> page_intro
            ->add_fields('page_intro', 'Seiteneinleitung', [
                Field::make('text', 'title', 'Überschrift')
                    ->set_required(),

                Field::make('textarea', 'text', 'Einleitungstext')
                    ->set_rows(5)
                    ->set_help_text('Optional. Einführung in die Seite.'),

                Field::make('image', 'image', 'Bild')
                    ->set_help_text('Optional. Über mich: normales Portraitfoto im Format 4:5. Projektübersicht: freigestelltes PNG oder WebP mit transparentem Hintergrund.'),
            ])

            // -> all_projects
            ->add_fields('all_projects', 'Projektübersicht (alle Projekte)', [
                Field::make('text', 'title', 'Überschrift')
                    ->set_help_text('Optional. Alle veröffentlichten Projekte werden automatisch angezeigt, die neuesten zuerst.'),
            ])

            // -> contact_form
            ->add_fields('contact_form', 'Kontaktformular', [
                Field::make('text', 'title', 'Überschrift')
                    ->set_required()
                    ->set_default_value('Kontakt'),

                Field::make('textarea', 'text', 'Einleitungstext')
                    ->set_rows(3)
                    ->set_help_text('Optional. Kurzer Text oberhalb des Kontaktformulars.'),
            ]);

    }


    // -> Projektspezifische Module

    if ($is_project) {

        $modules

            // -> project_hero
            ->add_fields('project_hero', 'Hero Projektseite', [
                Field::make('text', 'title', 'Überschrift')
                    ->set_required(),

                Field::make('image', 'image', 'Hintergrundbild')
                    ->set_required(),
            ])

            // -> project_intro
            ->add_fields('project_intro', 'Einleitung', [
                Field::make('textarea', 'text', 'Einleitungstext')
                    ->set_required()
                    ->set_rows(4),
            ])

            // -> project_details
            ->add_fields('project_details', 'Bild & Text', [
                Field::make('image', 'image', 'Bild')
                    ->set_required()
                    ->set_width(35),

                Field::make('text', 'title', 'Überschrift')
                    ->set_width(65)
                    ->set_help_text('Optional. Individuelle Überschrift für diesen Abschnitt.'),

                Field::make('rich_text', 'text', 'Text')
                    ->set_required(),

                Field::make('textarea', 'credits', 'Mitwirkende / Credits')
                    ->set_rows(3)
                    ->set_help_text('Optional. Beteiligte Personen oder Verantwortlichkeiten.'),
            ]);

    }


    // -> Universelle Module

    $modules

        // -> quote_block
        ->add_fields('quote_block', 'Zitat', [
            Field::make('textarea', 'quote', 'Zitat')
                ->set_required()
                ->set_rows(4)
                ->set_help_text('Zitat für den vinofarbenen Abschnitt.'),
        ])

        // -> marquee
        ->add_fields('marquee', 'Lauftext', [
            Field::make('text', 'text', 'Lauftext')
                ->set_required()
                ->set_help_text('Text eingeben, der sich fortlaufend über den Bildschirm bewegt.'),

            Field::make('select', 'speed', 'Animationsgeschwindigkeit')
                ->set_options([
                    'slow' => 'Langsam',
                    'normal' => 'Normal',
                    'fast' => 'Schnell',
                ])
                ->set_default_value('normal')
                ->set_width(50),

            Field::make('select', 'direction', 'Laufrichtung')
                ->set_options([
                    'left' => 'Von rechts nach links',
                    'right' => 'Von links nach rechts',
                ])
                ->set_default_value('left')
                ->set_width(50),
        ])

        // todo: add new modules here

        // -> text_block
        ->add_fields('text_block', 'Textabschnitt', [
            Field::make('text', 'title', 'Überschrift')
                ->set_help_text('Optional. Wird nur angezeigt, wenn das Feld ausgefüllt ist.'),

            Field::make('rich_text', 'text', 'Text')
                ->set_required(),
        ])

        // -> image_gallery
        ->add_fields('image_gallery', 'Bildergalerie', [
            Field::make('media_gallery', 'images', 'Bilder')
                ->set_type(['image'])
                ->set_required()
                ->set_help_text('Bilder auswählen und in die gewünschte Reihenfolge bringen.'),
        ])

        // -> video_embed
        ->add_fields('video_embed', 'YouTube-Video', [
            Field::make('text', 'video_url', 'YouTube-Link')
                ->set_required()
                ->set_help_text('Vollständigen YouTube-Link einfügen.'),
        ])

        // -> single_image
        ->add_fields('single_image', 'Einzelbild', [
            Field::make('image', 'image', 'Bild')
                ->set_required(),

            Field::make('text', 'caption', 'Bildunterschrift')
                ->set_help_text('Optional. Beschreibung oder Bildnachweis.'),
        ])

        // -> SETTINGS
        ->set_layout('tabbed-vertical');


    return $modules;
}


// -> Module für normale Seiten

Container::make('post_meta', 'Flexible Inhaltsmodule')
    ->where('post_type', '=', 'page')
    ->add_fields([
        create_modules_field(false),
    ]);


// -> Module für Projekte

Container::make('post_meta', '02 – Seiteninhalt')
    ->where('post_type', '=', 'project')
    ->set_priority('low')
    ->add_fields([
        create_modules_field(true),
    ]);


// -> Funktion, um die Module und die entsprechenden Templates auf der Seite zu laden

function render_modules(): void {

    // -> Passenden Feldnamen anhand des Seitentyps bestimmen

    $field_name = get_post_type() === 'project'
        ? 'project_modules'
        : 'modules';


    // -> Gespeicherte Module abrufen

    $modules = carbon_get_the_post_meta($field_name);

    if (empty($modules)) {
        return;
    }

    foreach ($modules as $module) {

        // -> Modifiziere die Daten des Moduls, falls nötig, basierend auf dem Modultyp

        switch ($module['_type']) {

            case 'hero_front':
                $module['image'] = get_media_by_id(
                    $module['image'],
                    'full'
                );

                $module['foreground_image'] = !empty($module['foreground_image'])
                    ? get_media_by_id((int) $module['foreground_image'], 'full')
                    : [];
                break;

            case 'project_hero':
            case 'project_details':
            case 'single_image':
                $module['image'] = get_media_by_id(
                    $module['image'],
                    'full'
                );
                break;

            case 'page_intro':
                $module['image'] = !empty($module['image'])
                    ? get_media_by_id((int) $module['image'], 'full')
                    : [];
                break;

            case 'overview_projects':
                $module['selection'] = array_map(function($item) {
                    return (int) $item['id'];
                }, $module['selection'] ?? []);
                break;

            case 'all_projects':
                $module['selection'] = get_posts([
                    'post_type' => 'project',
                    'post_status' => 'publish',
                    'posts_per_page' => -1,
                    'orderby' => 'date',
                    'order' => 'DESC',
                    'fields' => 'ids',
                ]);
                break;

            case 'image_gallery':
                $module['images'] = array_map(function($image_id) {
                    return get_media_by_id((int) $image_id, 'full');
                }, $module['images'] ?? []);
                break;

            case 'video_embed':
                $module['video'] = wp_oembed_get(
                    $module['video_url']
                );
                break;

            // todo: add data modifications for modules here as a new case

        }


        // -> Laden des Templates basierend auf dem Modultyp und weitergeben der Daten

        get_template_part(
            'frontend/views/modules/' . $module['_type'],
            null,
            [
                'data' => $module
            ]
        );

    }
}