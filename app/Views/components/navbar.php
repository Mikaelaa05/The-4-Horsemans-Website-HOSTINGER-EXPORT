<?php
$currentPath = uri_string(); // e.g., '' for home, 'eggsheld' for EggSheld
$session = session();
$isLoggedIn = $session->get('isLoggedIn');
$accountType = $session->get('account_type');
?>

<script>
    (function () {
        let loopInterval = null;
        let isMailtoClicked = false; // Flag to track mailto clicks across events

        // Sequence assets matching frame logic
        const frames = [
            { img: "Shelldon EggSheld Color No BG - HEAD.png", text: "Loading." },
            { img: "Eggsy EggSheld Color No BG - HEAD.png", text: "Loading.." },
            { img: "Eggward EggSheld Color No BG - HEAD.png", text: "Loading..." },
            { img: "Eggwin EggSheld Color No BG - HEAD.png", text: "Loading." },
            { img: "Megg EggSheld Color No BG - HEAD.png", text: "Loading.." },
            { img: "Eggatha EggSheld New No BG - HEAD.png", text: "Loading..." }
        ];

        function startLoadingSequence() {
            const screen = document.getElementById('global-loading-screen');
            const characterImg = document.getElementById('loading-character');
            const loadingText = document.getElementById('loading-text');
            if (!screen || !characterImg || !loadingText) return;

            if (loopInterval) clearInterval(loopInterval);

            let currentFrame = 0;

            characterImg.src = "/assets/img/loading_screen/" + frames[currentFrame].img;
            loadingText.textContent = frames[currentFrame].text;
            screen.classList.add('active');

            loopInterval = setInterval(() => {
                currentFrame = (currentFrame + 1) % frames.length;
                characterImg.src = "/assets/img/loading_screen/" + frames[currentFrame].img;
                loadingText.textContent = frames[currentFrame].text;
            }, 450);
        }

        function endLoadingSequence() {
            const screen = document.getElementById('global-loading-screen');
            if (screen) screen.classList.remove('active');
            if (loopInterval) {
                clearInterval(loopInterval);
                loopInterval = null;
            }
            document.body.classList.add('fade-in');
        }

        // Run immediately to trap the native page loading rendering state
        startLoadingSequence();

        // Safe hooks to ensure the loading screen turns off when resources are ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', endLoadingSequence);
        } else {
            endLoadingSequence();
        }
        window.addEventListener('load', endLoadingSequence);

        // Click interceptor rules for normal link transitions
        document.addEventListener('click', function (e) {
            const anchor = e.target.closest('a');
            if (anchor) {
                const hrefAttr = anchor.getAttribute('href') || '';
                
                // If it is a mailto link, set flag and prevent loading screen execution
                if (/^mailto:/i.test(hrefAttr)) {
                    isMailtoClicked = true;
                    // Reset flag after a brief window once beforeunload checks clear
                    setTimeout(() => { isMailtoClicked = false; }, 1000);
                    return;
                }

                // EXCLUSION CHECKS: Skip triggering if link is empty, an anchor link, a download, or javascript
                if (!hrefAttr || 
                    hrefAttr.includes('#') || 
                    anchor.getAttribute('target') !== '_blank' || 
                    anchor.hasAttribute('download') || 
                    /^javascript:/i.test(hrefAttr)) {
                    return; 
                }
                
                startLoadingSequence();
            }
        });

        document.addEventListener('submit', function (e) {
            const form = e.target;

            if (form.hasAttribute('data-no-auto-load') || form.classList.contains('no-auto-load')) {
                return;
            }

            if (e.defaultPrevented) {
                return;
            }

            startLoadingSequence();
        });

        window.addEventListener('beforeunload', function () {
            // Bypass loading screens if a mailto link kicked off this process
            if (isMailtoClicked) {
                return;
            }
            startLoadingSequence();
        });

        window.EggSheld = window.EggSheld || {};
        window.EggSheld.startLoading = startLoadingSequence;
        window.EggSheld.endLoading = endLoadingSequence;
    })();
</script>

<div id="global-loading-screen" class="loading-overlay">
    <div class="loading-content">
        <img id="loading-character" src="" alt="Loading Character" class="loading-sprite">
        <div id="loading-text" class="loading-caption">Loading.</div>
    </div>
</div>

<nav class="navbar">
    <div class="navbar-left">
        <a href="/" class="navbar-brand-link">
            <img src="/assets/img/eggsheld_logo.png" alt="Team Logo" class="navbar-logo">
            <span class="navbar-title">EggSheld</span>
        </a>
    </div>
    <div class="navbar-links">
        <a href="/" class="navbar-link<?= $currentPath === '' ? ' active' : '' ?>">Home</a>
        <a href="/about_us" class="navbar-link<?= $currentPath === 'about_us' ? ' active' : '' ?>">About Us</a>
        <a href="/forums" class="navbar-link<?= $currentPath === 'forums' ? ' active' : '' ?>">Forums</a>
        
        <div class="navbar-account-dropdown">
            <span class="navbar-link<?= $currentPath === 'my_account_management' ? ' active' : '' ?>" style="cursor: default; pointer-events: none; display: inline-block;">
                My Account
                <span class="arrow" style="pointer-events: none;">&#9650;</span>
            </span>
            <div class="dropdown-menu">
                <?php if (!$isLoggedIn): ?>
                    <a href="/sign_up" class="dropdown-item">Sign Up</a>
                    <a href="/login" class="dropdown-item">Login</a>
                <?php else: ?>
                    <a href="/my_account_management" class="dropdown-item">Manage</a>
                    <a href="/logout" class="dropdown-item">Logout</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($isLoggedIn && $accountType === 'admin'): ?>
            <a href="/admin_panel" class="navbar-link<?= $currentPath === 'admin_panel' ? ' active' : '' ?>">Admin Panel</a>
        <?php endif; ?>
    </div>
</nav>