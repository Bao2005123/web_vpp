<?php
// Add custom Theme Functions here

/**
 * Nút Xem nhanh chuyển sang link sản phẩm (cùng link như WooCommerce loop)
 */
add_action( 'after_setup_theme', function() {
	remove_action( 'flatsome_product_box_actions', 'flatsome_lightbox_button', 50 );
	add_action( 'flatsome_product_box_actions', 'flatsome_child_quick_view_button', 50 );
}, 20 );
function flatsome_child_quick_view_button() {
	if ( get_theme_mod( 'disable_quick_view', 0 ) ) {
		return;
	}
	global $product;
	if ( ! $product ) {
		return;
	}
	// Cùng link như wc-template-functions.php (woocommerce_loop_product_link)
	$link = apply_filters( 'woocommerce_loop_product_link', get_the_permalink(), $product );
	echo '  <a href="' . esc_url( $link ) . '" class="quick-view-link woocommerce-LoopProduct-link">' . esc_html__( 'Quick View', 'flatsome' ) . '</a>';
}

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
