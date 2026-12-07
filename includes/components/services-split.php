<?php
/** Home services: sticky book mockup on the left, outlined service cards on the right. */
$services = data('services'); $books = showcase_books();
$overview = [
    'ghostwriting-services' => ['Ghostwriting', 'Have a story, ministry message, or guide in mind, but lack the time to write it? We work directly with you to turn your ideas and outlines into a finished manuscript written in your natural voice.'],
    'book-editing-services' => ['Book Editing', 'Before you publish, your manuscript needs a thorough, honest review. Whether you need structural feedback on pacing or a clean line-by-line check for grammar and clarity, we polish your draft while keeping your voice intact.'],
    'book-cover-design' => ['Book Cover Design', 'Readers really do judge a book by its cover, especially when browsing online. We design custom covers tailored to your genre so your book looks credible and stands out next to bestsellers.'],
    'book-formatting' => ['Book Formatting & Layout', 'Good formatting is invisible, while bad formatting makes readers close the book. We prepare clean, properly spaced interior files for both print and e-books so your pages look crisp on every screen.'],
    'book-publishing-services' => ['Book Publishing', 'Uploading files, sorting out ISBNs, and configuring store listings can get confusing fast. We walk you through getting your book live on Amazon, Barnes & Noble, Apple Books, and thousands of global retailers while you keep full control of your accounts.'],
    'book-marketing-services' => ['Book Marketing', 'Getting published is just the beginning, and the real challenge is getting discovered. We help optimize your store listings and run targeted campaigns to put your book in front of the right readers.'],
    'audiobook-production' => ['Audiobook Production', 'More people are listening to books than ever before. We turn your manuscript into a clean, well-paced audiobook, formatted and ready for platforms like Audible, Apple Books, and Spotify.'],
];
?>
<section class="sec services-split">
    <div class="container">
        <div class="sec-head">
            <p class="kicker kicker--caps">OUR SERVICES</p>
            <h2>All-in-One Book Publishing Services</h2>
            <p>Why juggle separate freelancers when one team can handle the entire process? From ghostwriting and editing to publishing and promotion, we manage every detail so you can stay focused on your message.</p>
        </div>
        <div class="services-split__grid">
            <div class="services-split__visual" aria-hidden="true">
                <div class="device-pair">
                    <img class="device-pair__book" src="<?= e(book_image($books[9])) ?>" alt="" width="400" height="600" loading="lazy">
                    <div class="tablet"><img src="<?= e(book_image($books[9])) ?>" alt="" width="400" height="600" loading="lazy"></div>
                </div>
            </div>
            <div class="services-split__list">
                <?php foreach ($overview as $slug => [$name, $description]): ?>
                    <a href="/<?= e($slug) ?>" class="ocard ocard--link">
                        <span class="ocard__icon"><?= icon($services[$slug]['icon']) ?></span>
                        <div><h3><?= e($name) ?></h3><p><?= e($description) ?></p><span class="ocard__more">Learn more <?= icon('arrow', 'icon icon--xs') ?></span></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
