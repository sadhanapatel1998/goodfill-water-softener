<?php
ob_start();
include('include/data.php');

$gallery_dir = __DIR__ . '/assets/images/gallery';
$gallery_videos = [];

if (is_dir($gallery_dir)) {
    foreach (scandir($gallery_dir) as $file) {
        if ($file !== '.' && $file !== '..' && strtolower(pathinfo($file, PATHINFO_EXTENSION)) === 'mp4') {
            $gallery_videos[] = $file;
        }
    }
    natsort($gallery_videos);
    $gallery_videos = array_values($gallery_videos);
}
?>
<!--Page Title-->
<section class="page-title centred" style="background-image: url(assets/images/background/page-title.jpg);">
    <div class="auto-container">
        <div class="content-box">
            <h1>Gallery</h1>
            <ul class="bread-crumb clearfix d-flex align-center justify-content-center">
                <li style="color:#fff">
                    <a href="index.php" style="color:#fff">
                        <i class="fas fa-home"></i> Home
                    </a>
                    &nbsp; / &nbsp;
                </li>
                <li style="color:#fff">Gallery</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Title-->


<!-- Gallery Section -->
<section class="goodfill-gallery-section sec-pad">
    <div class="auto-container">

        <div class="sec-title centred mb-4">
            <span>Our Media Gallery</span>
            <h1 class="remove-before pb-0">Photos & Videos</h1>
        </div>

        <div class="gallery-tabs-nav" role="tablist" aria-label="Gallery Media Type">
            <button
                type="button"
                class="gallery-tab-btn active"
                id="tab-images"
                role="tab"
                aria-selected="true"
                aria-controls="panel-images"
                tabindex="0">
                <i class="fas fa-images" aria-hidden="true"></i>
                <span>Images</span>
                <span class="gallery-tab-count"><?php echo count($gallery_images); ?></span>
            </button>
            <button
                type="button"
                class="gallery-tab-btn"
                id="tab-videos"
                role="tab"
                aria-selected="false"
                aria-controls="panel-videos"
                tabindex="-1">
                <i class="fas fa-video" aria-hidden="true"></i>
                <span>Videos</span>
                <span class="gallery-tab-count"><?php echo count($gallery_videos); ?></span>
            </button>
        </div>

        <div
            class="gallery-tab-panel"
            id="panel-images"
            role="tabpanel"
            aria-labelledby="tab-images">
            <div class="row clearfix">
                <?php foreach ($gallery_images as $image) {
                    $safeImage = htmlspecialchars($image, ENT_QUOTES, 'UTF-8');
                ?>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-6 gallery-block">
                        <div class="gallery-item">
                            <a data-fancybox="goodfill-gallery" href="assets/images/gallery/<?php echo $safeImage; ?>">
                                <img src="assets/images/gallery/<?php echo $safeImage; ?>" alt="Goodfill Water Softener Gallery Image" loading="lazy">
                                <div class="overlay-box">
                                    <i class="fas fa-search-plus" aria-hidden="true"></i>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>

        <div
            class="gallery-tab-panel"
            id="panel-videos"
            role="tabpanel"
            aria-labelledby="tab-videos"
            hidden>
            <div class="row clearfix">
                <?php if (!empty($gallery_videos)) { ?>
                    <?php foreach ($gallery_videos as $video) {
                        $safeVideo = htmlspecialchars($video, ENT_QUOTES, 'UTF-8');
                        $videoPath = 'assets/images/gallery/' . rawurlencode($video);
                    ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-6 gallery-block">
                            <div class="gallery-item video-item">
                                <button
                                    type="button"
                                    class="video-trigger-btn"
                                    data-video-src="<?php echo htmlspecialchars($videoPath, ENT_QUOTES, 'UTF-8'); ?>"
                                    aria-label="Play video <?php echo $safeVideo; ?>">
                                    <video muted playsinline preload="metadata">
                                        <source src="<?php echo htmlspecialchars($videoPath, ENT_QUOTES, 'UTF-8'); ?>#t=0.5" type="video/mp4">
                                    </video>
                                    <div class="overlay-box">
                                        <i class="fas fa-play" aria-hidden="true"></i>
                                    </div>
                                </button>
                            </div>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <div class="col-12 text-center py-5">
                        <p class="text-muted mb-0">No videos available in the gallery right now.</p>
                    </div>
                <?php } ?>
            </div>
        </div>

    </div>
</section>

<dialog id="galleryVideoModal" class="gf-video-modal" aria-label="Video Player">
    <button type="button" class="gf-video-close" aria-label="Close video">
        <i class="fas fa-times" aria-hidden="true"></i>
    </button>
    <div class="gf-video-modal-inner">
        <video id="galleryModalVideo" controls playsinline preload="metadata"></video>
    </div>
</dialog>

<script>
    (function () {
        const tabs = Array.from(document.querySelectorAll('.gallery-tab-btn'));
        const panels = Array.from(document.querySelectorAll('.gallery-tab-panel'));

        function activateTab(tab) {
            const targetId = tab.getAttribute('aria-controls');

            tabs.forEach((btn) => {
                const isSelected = btn === tab;
                btn.classList.toggle('active', isSelected);
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.setAttribute('tabindex', isSelected ? '0' : '-1');
            });

            panels.forEach((panel) => {
                const isMatch = panel.id === targetId;
                panel.hidden = !isMatch;
            });
        }

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activateTab(tab));

            tab.addEventListener('keydown', (e) => {
                let nextIndex = null;
                if (e.key === 'ArrowRight') {
                    nextIndex = (index + 1) % tabs.length;
                } else if (e.key === 'ArrowLeft') {
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                } else if (e.key === 'Home') {
                    nextIndex = 0;
                } else if (e.key === 'End') {
                    nextIndex = tabs.length - 1;
                }

                if (nextIndex !== null) {
                    e.preventDefault();
                    activateTab(tabs[nextIndex]);
                    tabs[nextIndex].focus();
                }
            });
        });

        const videoModal = document.getElementById('galleryVideoModal');
        const modalVideo = document.getElementById('galleryModalVideo');
        const closeBtn = videoModal ? videoModal.querySelector('.gf-video-close') : null;
        const videoTriggers = document.querySelectorAll('.video-trigger-btn');

        function closeVideoModal() {
            if (!videoModal) return;
            if (typeof videoModal.close === 'function' && videoModal.open) {
                videoModal.close();
            } else {
                videoModal.removeAttribute('open');
            }
            if (modalVideo) {
                modalVideo.pause();
                modalVideo.removeAttribute('src');
                modalVideo.load();
            }
        }

        videoTriggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const src = trigger.getAttribute('data-video-src');
                if (!src || !videoModal || !modalVideo) return;

                modalVideo.src = src;
                if (typeof videoModal.showModal === 'function') {
                    videoModal.showModal();
                } else {
                    videoModal.setAttribute('open', 'open');
                }
                modalVideo.play().catch(() => {});
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeVideoModal);
        }

        if (videoModal) {
            videoModal.addEventListener('click', (e) => {
                if (e.target === videoModal) {
                    closeVideoModal();
                }
            });

            videoModal.addEventListener('close', () => {
                if (modalVideo) {
                    modalVideo.pause();
                    modalVideo.removeAttribute('src');
                    modalVideo.load();
                }
            });
        }
    })();
</script>

<?php
$content = ob_get_clean();
require 'layout.php';
?>
