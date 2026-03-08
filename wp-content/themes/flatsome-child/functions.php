<?php
// Add custom Theme Functions here
add_filter( 'woocommerce_account_menu_items', function( $items ) {

return array(
   
    'edit-account' => 'Thông tin tài khoản', 
    'orders' => 'Đơn hàng',
    'customer-logout' => 'Đăng xuất',
);

});
add_filter( 'gettext', 'translate_woocommerce_strings', 20, 3 );
function translate_woocommerce_strings( $translated, $text, $domain ) {

    if ($text == 'Display name') {
        $translated = 'Tên hiển thị';
    }

    if ($text == 'Email address') {
        $translated = 'Địa chỉ email';
    }

    if ($text == 'Password change') {
        $translated = 'Đổi mật khẩu';
    }
    if ($text == 'Current password (leave blank to leave unchanged)') {
        $translated = 'Mật khẩu hiện tại';
    }

    if ($text == 'New password (leave blank to leave unchanged)') {
        $translated = 'Mật khẩu mới';
    }

    if ($text == 'Confirm new password') {
        $translated = 'Xác nhận mật khẩu';
    }
        if ($text == 'Save changes') {
        $translated = 'Lưu thay đổi';
    }


    return $translated;
}
