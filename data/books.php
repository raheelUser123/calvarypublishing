<?php
/**
 * Books: used by the Portfolio, the Bookstore, each book page (/bookstore/{slug})
 * and the scrolling book rows on the home and service pages.
 *
 * NOTE: These are SAMPLE / PLACEHOLDER books. Replace them before launch.
 * Run `php tools/check-books.php` to list anything still left to replace.
 *
 * HOW TO REPLACE A BOOK (one line each):
 *   1. Edit its line below: slug, title, author, genre, blurb.
 *      The slug is the page address: /bookstore/{slug} (lowercase, hyphens).
 *   2. Put the real cover in assets/img/books/ named {slug}.jpg
 *      (or .png / .webp). Portrait, about 800x1200 px. It is picked up automatically.
 *   3. Optional: 'buy_url' => 'https://www.amazon.com/...' shows a
 *      "Buy Now" button instead of "Request a Copy".
 *   'motif' and 'palette' only style the generated sample cover; real covers ignore them.
 *
 * To add a book, copy a line. To remove one, delete its line.
 *
 * Genres: christian, fiction, memoir, children, self-help, poetry, business
 */
return [
    ['slug' => 'the-narrow-road-home',     'title' => 'The Narrow Road Home',      'author' => 'Daniel Whitaker',  'genre' => 'christian', 'motif' => 'road',     'palette' => ['#0b1f3f', '#e30b1f', '#f4efe6'], 'blurb' => 'A returning prodigal, a small-town church and the long walk back to grace. A gentle story about forgiveness, family and the God who waits on the road.'],
    ['slug' => 'morning-mercies',          'title' => 'Morning Mercies',           'author' => 'Grace Holloway',   'genre' => 'christian', 'motif' => 'sun',      'palette' => ['#f3e7d3', '#c8553d', '#1d2b4f'], 'blurb' => 'Thirty short morning devotions for busy seasons. Each day pairs a passage of Scripture with a reflection, a prayer and one small step of faith.'],
    ['slug' => 'still-waters',             'title' => 'Still Waters',              'author' => 'Ruth Ellington',   'genre' => 'christian', 'motif' => 'waves',    'palette' => ['#16425b', '#f0c987', '#ffffff'], 'blurb' => 'Quiet meditations on Psalm 23 for anxious hearts, written for readers who need rest more than another to-do list.'],
    ['slug' => 'the-lantern-keeper',       'title' => 'The Lantern Keeper',        'author' => 'Elias Monroe',     'genre' => 'fiction',   'motif' => 'stars',    'palette' => ['#111827', '#f59e0b', '#fef3c7'], 'blurb' => 'On a storm-battered island, a young keeper inherits a lighthouse and a secret her grandfather kept for fifty years.'],
    ['slug' => 'beneath-the-olive-tree',   'title' => 'Beneath the Olive Tree',    'author' => 'Miriam Castell',   'genre' => 'fiction',   'motif' => 'tree',     'palette' => ['#3f4f2a', '#e9d8a6', '#ffffff'], 'blurb' => 'Three generations of women, one family grove and a summer that changes everything. A warm novel about roots, loss and new beginnings.'],
    ['slug' => 'ashes-to-gold',            'title' => 'Ashes to Gold',             'author' => 'Marcus Reed',      'genre' => 'memoir',    'motif' => 'flame',    'palette' => ['#1c1917', '#eab308', '#fafaf9'], 'blurb' => 'After losing his business and nearly his family, Marcus Reed tells the honest story of how faith rebuilt his life from the ground up.'],
    ['slug' => 'letters-to-my-daughter',   'title' => 'Letters to My Daughter',    'author' => 'Linda Prescott',   'genre' => 'memoir',    'motif' => 'circle',   'palette' => ['#fbeee6', '#9d4edd', '#2b2d42'], 'blurb' => 'A mother\'s collection of letters on love, courage, failure and faith, written for her daughter and for every reader who needs a mother\'s wisdom.'],
    ['slug' => 'pip-and-the-brave-lamb',   'title' => 'Pip and the Brave Lamb',    'author' => 'Anna Brooks',      'genre' => 'children',  'motif' => 'hills',    'palette' => ['#a7d8f0', '#ff7b54', '#1f3a5f'], 'blurb' => 'Pip the lamb is the smallest in the flock, until the day the shepherd needs someone small and brave. A picture book for ages 3–7.'],
    ['slug' => 'noahs-starry-night',       'title' => "Noah's Starry Night",       'author' => 'Caleb Turner',     'genre' => 'children',  'motif' => 'moon',     'palette' => ['#24305e', '#ffd166', '#ffffff'], 'blurb' => 'A bedtime story about counting stars, God\'s promises and the comfort of knowing you are never alone in the dark.'],
    ['slug' => 'rooted-and-rising',        'title' => 'Rooted & Rising',           'author' => 'Dr. Naomi Grant',  'genre' => 'self-help', 'motif' => 'tree',     'palette' => ['#e30b1f', '#ffffff', '#0b1f3f'], 'blurb' => 'A practical, faith-based guide to building resilience, healthy habits and purpose after a difficult season.'],
    ['slug' => 'the-purpose-blueprint',    'title' => 'The Purpose Blueprint',     'author' => 'James Okafor',     'genre' => 'self-help', 'motif' => 'grid',     'palette' => ['#f8fafc', '#0b1f3f', '#e30b1f'], 'blurb' => 'A step-by-step workbook to discover your gifts, set meaningful goals and build a life that matches your calling.'],
    ['slug' => 'psalms-of-the-valley',     'title' => 'Psalms of the Valley',      'author' => 'Hannah Lowe',      'genre' => 'poetry',    'motif' => 'hills',    'palette' => ['#5b4b8a', '#f6d6ad', '#ffffff'], 'blurb' => 'Poems of lament and hope, written in the valleys of grief and illness and the slow return of light.'],
    ['slug' => 'whispers-in-the-wheat',    'title' => 'Whispers in the Wheat',     'author' => 'Samuel Price',     'genre' => 'poetry',    'motif' => 'wheat',    'palette' => ['#f2e8cf', '#bc6c25', '#283618'], 'blurb' => 'Rural poems about seasons, harvest and the quiet ways God speaks in ordinary days.'],
    ['slug' => 'faithful-leadership',      'title' => 'Faithful Leadership',       'author' => 'Robert Kingsley',  'genre' => 'business',  'motif' => 'mountain', 'palette' => ['#0f172a', '#38bdf8', '#ffffff'], 'blurb' => 'Leadership lessons for pastors, managers and founders who want to lead with integrity, humility and courage.'],
    ['slug' => 'kingdom-minded-business',  'title' => 'Kingdom-Minded Business',   'author' => 'Teresa Alvarez',   'genre' => 'business',  'motif' => 'circle',   'palette' => ['#ffffff', '#0b1f3f', '#d4a017'], 'blurb' => 'How to build a profitable business without leaving your faith at the door. Real stories, practical tools and biblical principles.'],
    ['slug' => 'the-sparrow-and-the-storm','title' => 'The Sparrow & the Storm',   'author' => 'Leah Donovan',     'genre' => 'fiction',   'motif' => 'dove',     'palette' => ['#334155', '#f8fafc', '#e30b1f'], 'blurb' => 'A young woman flees a storm-wrecked town and finds an unexpected refuge, and an unexpected calling, in a stranger\'s kindness.'],
];
