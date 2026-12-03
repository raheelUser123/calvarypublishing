<?php
$page = ['title' => 'Page Not Found | Calvary Publishers', 'description' => 'The page you are looking for could not be found.', 'robots' => 'noindex, follow'];
require BASE_PATH . '/includes/header.php';
?>
<section class="section thanks">
    <div class="container narrow center">
        <p class="error-code">404</p>
        <h1 class="section-title">This Page Is <span>Still Unwritten</span></h1>
        <p class="section-lead">The page you are looking for may have moved or no longer exists.</p>
        <div class="btn-row btn-row--center">
            <a href="/" class="btn btn--navy">Go to Home</a>
            <a href="/services" class="btn btn--outline-red">View Services</a>
        </div>
    </div>
</section>
<?php require BASE_PATH . '/includes/footer.php'; ?>
