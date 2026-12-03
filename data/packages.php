<?php
/**
 * Pricing packages. EDIT prices and inclusions to match your real offers.
 * 'old' shows a struck-through price — only use it for a genuine previous price.
 */
return [
    [
        'name' => 'Starter', 'price' => 699, 'old' => null, 'tag' => 'Get Published',
        'desc' => 'Ideal for authors with a finished, edited manuscript.',
        'features' => ['Professional proofreading', 'Custom ebook & print cover', 'Interior formatting (print + ebook)', 'ISBN assignment', 'Amazon KDP publishing', 'Paperback & ebook formats', 'Dedicated project manager', '100% rights & royalties'],
    ],
    [
        'name' => 'Professional', 'price' => 1499, 'old' => null, 'tag' => 'Most Popular', 'featured' => true,
        'desc' => 'Editing, design and wide distribution for a polished launch.',
        'features' => ['Everything in Starter', 'Copyediting (up to 60k words)', 'Premium cover with 3D mockups', 'Hardcover format', 'Barnes & Noble, Apple Books, Kobo', 'IngramSpark bookstore distribution', 'Copyright registration guidance', 'Author proof copy'],
    ],
    [
        'name' => 'Elite', 'price' => 2999, 'old' => null, 'tag' => 'Publish & Market',
        'desc' => 'A complete publishing and launch campaign for maximum reach.',
        'features' => ['Everything in Professional', 'Developmental & line editing', 'Author website (5 pages)', 'Amazon A+ content', 'Launch marketing campaign', 'Press release distribution', 'Social media launch kit', 'Book trailer video'],
    ],
    [
        'name' => 'Ghostwriting', 'price' => null, 'old' => null, 'tag' => 'Custom Quote',
        'desc' => 'From idea to published book — written for you, in your voice.',
        'features' => ['Dedicated genre-matched ghostwriter', 'Discovery interviews & outline', 'Chapter-by-chapter approvals', 'Unlimited revisions', 'Full editing & proofreading', 'Cover design & formatting', 'Publishing on major platforms', 'Strict NDA — you own everything'],
    ],
];
