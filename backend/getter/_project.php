
<?php

function get_project_by_id(int $id): array {

    // -> Teaser Title

    $title = carbon_get_post_meta($id, 'teaser_title');

    if (empty($title)) {
        $title = get_the_title($id);
    }


    // -> Teaser Image

    $image_id = carbon_get_post_meta($id, 'image');
    $image = get_media_by_id($image_id);


    // -> Teaser Description

    $description = carbon_get_post_meta($id, 'description');


    // -> Project Link

    $link = get_permalink($id);


    // -> Project Categories

    $terms = get_the_terms($id, 'project_category');

    $project_categories = is_array($terms)
        ? array_map(function($item) {
            return $item->name;
        }, $terms)
        : [];


    // -> Return Project Data

    return [
        'title' => $title,
        'image' => $image,
        'description' => $description,
        'project_categories' => $project_categories,
        'link' => $link,
    ];

}
