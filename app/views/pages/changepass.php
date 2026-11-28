<?php
/** Password change form, sent by /js/changepass.js to /api/change-password. */
$page = ['title' => 'Change Password', 'scripts' => ['/js/changepass.js'],
    'footerNav' => [['/', 'navHome', 'Home']]];
?>
<h2><?= t('titleChange') ?></h2>
<form id="changePassForm" method="post" action="/api/change-password">
    <div class="form-group">
        <label><?= t('login') ?></label>
        <input type="text" name="username" required maxlength="10" placeholder="<?= e(strip_tags(t('placeholderLogin'))) ?>">
    </div>
    <div class="form-group">
        <label><?= t('oldPass') ?></label>
        <input type="password" name="oldPassword" required maxlength="20" placeholder="<?= e(strip_tags(t('placeholderPass'))) ?>">
    </div>
    <div class="form-group">
        <label><?= t('newPass') ?></label>
        <input type="password" name="newPassword" required minlength="8" maxlength="16"
               placeholder="<?= e(strip_tags(t('placeholderPass'))) ?>">
    </div>
    <button type="submit" id="submitBtn">
        <span id="btnText"><?= t('btnChange') ?></span>
        <div id="btnLoader" class="spinner-loader"></div>
    </button>
</form>
<div id="message"></div>
