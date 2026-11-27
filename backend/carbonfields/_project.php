<?php

use Carbon_Fields\Container;
use Carbon_Fields\Field;


/* Project Teaser */

Container::make('post_meta', '01 – Projektteaser')
    ->where('post_type', '=', 'project')
    ->set_priority('high')
    ->add_fields([

        Field::make('text', 'teaser_title', 'Teaser-Titel')
            ->set_required(),

        Field::make('image', 'image', 'Teaser-Bild')
            ->set_required()
            ->set_width(35),

        Field::make('textarea', 'description', 'Teaser-Beschreibung')
            ->set_required()
            ->set_width(65)
            ->set_rows(4),

    ]);