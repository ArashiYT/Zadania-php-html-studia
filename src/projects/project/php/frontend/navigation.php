<?php if(!defined('APP_INIT')) die('Access denied!') ?>

<nav>

    <div class="nav">
        <div class="nav-element">
            <div class="nav-image">
                <img src="assets/img/logo.png" />
                <span class="poppins-regular">Programing Blog</span>
            </div>
            <div class="poppins-regular nav-links">
                <ul class="nav-desktop">
                    <?php include 'libs/navigation-links.php' ?>
                    <li>
                        <button>
                            <?php include 'icons/external-link.php' ?>
                            Get Started
                        </button>
                    </li>
                </ul>
                <div class="nav-mobile">
                    <button id="menu-button">
                        <span id="open" class="show"><?php include 'icons/hamburger.php'; ?></span>
                        <span id="close"><?php include 'icons/x.php'; ?></span>
                    </button>

                </div>
            </div>
        </div>
    </div>
    <div class="nav-mobile-content" id="menu-content">
        <ul>
            <?php include '/libs/navigation-links.php' ?>
        </ul>
    </div>
</nav>