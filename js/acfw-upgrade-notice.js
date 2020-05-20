jQuery(document).ready(function($) {

    var $upgradeNotice = $( ".acfwf-upgrade-premium" );

    $upgradeNotice.on( "click", "button.notice-dismiss", function() {
        $upgradeNotice.fadeOut("fast");
        $.post( ajaxurl, {  action : 'acfwf_dismiss_upgrade_notice' } );
    } );

});