jQuery(document).ready(function($) {

    var $adminNotices = $( ".acfw-admin-notice" );

    $adminNotices.on( "click", "button.notice-dismiss,.acfw-notice-dismiss", function() {
        var $notice = $(this).closest( ".acfw-admin-notice" );
        $notice.fadeOut( "fast" );
        $.post( ajaxurl, {  action : 'acfw_dismiss_admin_notice' , notice : $notice.data( "notice" ) } );
    } );

});