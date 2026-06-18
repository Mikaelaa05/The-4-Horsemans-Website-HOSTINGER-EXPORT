<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <link rel="icon" type="image/png" href="/assets/img/eggsheld_logo.png">
        <title>EggSheld</title>
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/eggsheld.css">
        <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&family=Montserrat:wght@400;700&display=swap"
            rel="stylesheet">
    </head>

    <body>

        <?= $this->include('components/navbar') ?>

        <audio id="farm-ambient-player" loop>
            <source
                src="/assets/audio/Chicken Sounds, Sound of Chickens On The Farm  HD Video  HQ Audio by Robert's AV Productions.mp3"
                type="audio/mpeg">
        </audio>

        <div class="audio-control-panel">
            <div class="audio-icon-wrapper" id="audio-toggle-mute-btn">
                <img src="/assets/img/White Musical Note - NO BG.png" alt="Audio Note Indicator"
                    class="base-audio-note">
                <img src="/assets/img/Stop Sign Icon - NO BG.png" alt="Muted Indicator"
                    class="status-stop-icon hidden-mute">
            </div>
            <input type="range" id="audio-volume-slider" min="0" max="1" step="0.01" value="0.50"
                aria-label="Volume Slider Control">
        </div>

        <main class="home-main-wrapper" id="eggsheld-game-anchor">

            <section class="eggsheld-block green-theme has-decoration-grass">
                <div class="block-container">
                    <h2 class="block-heading text-yellow">What is EggSheld?</h2>
                    <div class="block-row">
                        <div class="figma-dark-card">
                            <p>EggSheld is an isometric strategy-survival tower defense game revolving around poultry farming
                                while defending the shelter (Shellter) from wandering Shellwalkers. EggSheld takes place in a world
                                of sentient eggs where calamity has struck, leading to the higher class to hoard the remaining food
                                supply and cause some eggs to go mad and eat each other, becoming Shellwalkers.</p>
                        </div>
                        <div class="block-asset-frame">
                            <img src="/assets/img/eggsheld_logo.png" alt="EggSheld Logo" class="block-img">
                        </div>
                    </div>
                </div>
                <div class="section-bottom-decoration grass-decor"></div>
            </section>

            <section class="eggsheld-block sand-theme has-decoration-chicken">
                <div class="block-container">
                    <h2 class="block-heading text-brown">Storyline</h2>
                    <div class="block-row row-reverse">
                        <div class="figma-dark-card">
                            <p>EggSheld is set in an alternate world where everyone is Egg people, with some going insane
                                and turning into Shellwalkers due to the lack of food from the hoarding of the higher ups.
                                The player takes on the role of Sheldon, a human turned into an egg, who must navigate the
                                broken society, using his farming skills to survive, to defend, and to teach other eggs how
                                to make food for themselves along the way.</p>
                        </div>
                        <div class="block-asset-frame">
                            <img src="/assets/img/portraits/Megg EggSheld Color No BG - CROPPED.png" alt="Megg"
                                class="block-img">
                        </div>
                    </div>
                </div>
                <div class="section-bottom-decoration chicken-decor"></div>
            </section>

            <section class="eggsheld-block green-theme has-decoration-grass">
                <div class="block-container">
                    <h2 class="block-heading text-yellow">Gallery</h2>

                    <div class="gallery-navigation">
                        <button class="nav-arrow" id="category-left">&lt;</button>
                        <h3 class="gallery-subheading text-yellow" id="current-category-label">Characters</h3>
                        <button class="nav-arrow" id="category-right">&gt;</button>
                    </div>

                    <div class="cards-slider-row">
                        <button class="slider-arrow" id="char-left">&#139;</button>
                        <div class="slider-viewports" id="character-carousel">
                        </div>
                        <button class="slider-arrow" id="char-right">&#155;</button>
                    </div>

                    <div class="character-details-split" id="character-details">
                    </div>
                </div>
                <div class="section-bottom-decoration grass-decor"></div>
            </section>

            <section class="eggsheld-block sand-theme has-decoration-chicken">
                <div class="block-container center-content">
                    <div class="video-container-frame">
                        <iframe src="https://www.youtube.com/embed/xzTIWQVpsNM" frameborder="0"
                            allowfullscreen></iframe>
                    </div>

                    <div class="download-container-box">
                        <h2 class="block-heading text-brown">Download the game!</h2>
                        <a href="/assets/downloads/eggsheld.zip" download="eggsheld.zip" class="figma-download-btn">Download here!</a>
                    </div>
                </div>
                <div class="section-bottom-decoration chicken-decor"></div>
            </section>

            <section class="eggsheld-block green-theme has-decoration-grass">
                <div class="block-container center-content">
                    <h2 class="block-heading text-yellow">We Value Your Feedback!</h2>
                    <div class="survey-showcase-box">
                        <img src="/assets/img/EggSheld Surveys.png" alt="EggSheld Game and Website QR Surveys" class="survey-qr-image">
                    </div>
                </div>
                <div class="section-bottom-decoration grass-decor"></div>
            </section>

        </main>

        <?= $this->include('components/footer') ?>

        <script>
            window.galleryData = <?= $galleryJson ?>;
        </script>
        <script src="/assets/js/gallery.js"></script>
        <script src="/assets/js/home_audio.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // Target all sand-themed chicken decoration containers
                const chickenContainers = document.querySelectorAll('.chicken-decor');

                chickenContainers.forEach(container => {
                    // Clear any fallback CSS background styles if present
                    container.style.backgroundImage = 'none';

                    const containerWidth = container.offsetWidth;
                    // Control chicken population (e.g., spawn a chicken roughly every 140px to 200px)
                    let currentX = 30;

                    while (currentX < (containerWidth - 60)) {
                        const chicken = document.createElement('img');
                        chicken.src = '/assets/img/Chicken Cartoon - NO BG.png';
                        chicken.classList.add('generated-chicken');

                        // 1. Random Size Variance (Width anywhere from 30px to 55px)
                        const randomWidth = Math.floor(Math.random() * (55 - 30 + 1)) + 30;
                        chicken.style.width = randomWidth + 'px';

                        // 2. Set horizontal coordinate positioning
                        chicken.style.left = currentX + 'px';

                        // 3. Random Direction Face Flip (50% chance to flip horizontally)
                        const faceLeft = Math.random() >= 0.5;
                        if (faceLeft) {
                            chicken.style.transform = 'scaleX(-1)';
                        }

                        container.appendChild(chicken);

                        // Advance position by a random gap so spacing feels natural and un-gridlike
                        const nextGap = Math.floor(Math.random() * (220 - 130 + 1)) + 130;
                        currentX += nextGap;
                    }
                });
            });
        </script>
    </body>

</html>