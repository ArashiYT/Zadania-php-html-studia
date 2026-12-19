<?php
    if (!defined('APP_INIT')) die('Access denied!');
    include 'libs/checkbox.php';
?>

<aside>
    <h3 class="poppins-regular">Search:</h3>
    <div class="search-input">
        <label for="search"><?php include 'icons/search.php' ?></label>
        <input type="'text" id="search" />
    </div>
    <h3 class="poppins-regular">Filters:</h3>
    <div class="search-date">
        <?= Checkbox('Today', 'today', 'date[]') ?>
        <?= Checkbox('Yesterday', 'yesterday', 'date[]') ?>
        <?= Checkbox('7 days ago', '7-days-ago', 'date[]') ?>
        <?= Checkbox('30 days ago', '30-days-ago', 'date[]') ?>
    </div>
    <h3 class="poppins-regular">Tags:</h3>
    <div class="search-tags" id="tags" data-template="<?= Checkbox('{name}', '{value}', 'tags[]') ?>"></div>
</aside>