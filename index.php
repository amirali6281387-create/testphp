<?php
/*
Plugin Name: ZzZstile Custom Registration
Description: فرم ثبت‌نام سفارشی برای پروژه مشتری
Version: 1.0
Author: AMIR
*/

function zzzstile_registration_form() {
    ob_start(); ?>
    <form method="post">
        <input type="text" name="zzz_username" placeholder="نام کاربری" required />
        <input type="email" name="zzz_email" placeholder="ایمیل" required />
        <input type="password" name="zzz_password" placeholder="رمز عبور" required />
        <input type="submit" name="zzz_register" value="ثبت‌نام" />
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('zzz_register_form', 'zzzstile_registration_form');

function zzzstile_register_user() {
    if (isset($_POST['zzz_register'])) {
        $username = sanitize_user($_POST['zzz_username']);
        $email = sanitize_email($_POST['zzz_email']);
        $password = $_POST['zzz_password'];

        $errors = register_new_user($username, $email);
        if (!is_wp_error($errors)) {
            wp_set_password($password, $errors);
            echo "<p>ثبت‌نام با موفقیت انجام شد!</p>";
        } else {
            echo "<p>خطا: " . $errors->get_error_message() . "</p>";
        }
    }
}
add_action('init', 'zzzstile_register_user');