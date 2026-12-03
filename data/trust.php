<?php
/**
 * Trust signals used in the hero, inner-page badges and the author video section.
 *
 * IMPORTANT: PLACEHOLDER values so the layout can be reviewed. Before launch,
 * replace them with your real review rating/count and real author videos
 * (with each author's permission), or remove them. Publishing invented review
 * counts or testimonials is misleading and breaks FTC and platform rules.
 */
return [
    'rating'       => 'Excellent',
    'reviews'      => '100+',          // e.g. '120+' — your real total review count
    'authors'      => '100+',          // shown as "Loved by 100+ authors"
    'review_sites' => ['Trustpilot', 'Google', 'Facebook', 'Bark'],

    // Author video testimonials. 'video' = YouTube/Vimeo embed URL or .mp4 path; leave '' to hide the play button.
    'videos' => [
        ['name' => 'Author Name', 'role' => 'Christian Nonfiction', 'book' => 'the-narrow-road-home',  'video' => ''],
        ['name' => 'Author Name', 'role' => 'Devotional',           'book' => 'morning-mercies',       'video' => ''],
        ['name' => 'Author Name', 'role' => "Children's Book",      'book' => 'pip-and-the-brave-lamb', 'video' => ''],
        ['name' => 'Author Name', 'role' => 'Memoir',                'book' => 'letters-to-my-daughter', 'video' => ''],
        ['name' => 'Author Name', 'role' => 'Leadership',            'book' => 'faithful-leadership',   'video' => ''],
    ],
];
