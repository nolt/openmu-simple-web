<?php
/** Registration form, sent by /js/register.js to /api/register. */
$page = ['title' => 'Registration', 'scripts' => ['/js/register.js'],
    'footerNav' => [['/', 'navHome', 'Home'], ['/changepass', 'navChangePass', 'Change Password']]];
?>
<h2><?= t('title') ?></h2>
<form id="regForm" method="post" action="/api/register">
    <div class="form-group">
        <label><?= t('login') ?></label>
        <input type="text" name="username" required minlength="3" maxlength="10" pattern="[a-zA-Z0-9]{3,10}"
               placeholder="<?= e(strip_tags(t('placeholderLogin'))) ?>">
    </div>
    <div class="form-group">
        <label><?= t('email') ?></label>
        <input type="email" name="email" required placeholder="<?= e(strip_tags(t('placeholderEmail'))) ?>">
    </div>
    <div class="form-group">
        <label><?= t('pass') ?></label>
        <input type="password" name="password" required minlength="8" maxlength="16"
               placeholder="<?= e(strip_tags(t('placeholderPass'))) ?>">
    </div>
    <div class="form-group">
        <label><?= t('confirmPass') ?></label>
        <input type="password" name="confirmPassword" required minlength="8" maxlength="16"
               placeholder="<?= e(strip_tags(t('placeholderConfirmPass'))) ?>">
    </div>
    <button type="submit" id="submitBtn">
        <span id="btnText"><?= t('btnReg') ?></span>
        <div id="btnLoader" class="spinner-loader"></div>
    </button>
</form>
<div id="message"></div>
