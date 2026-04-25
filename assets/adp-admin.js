jQuery(document).ready(function ($) {

    $(document).on('click', '.adp-quick-duplicate', function (e) {
        e.preventDefault();

        var button = $(this);
        var postID = button.data('post');
        var nonce = button.data('nonce');

        button.text('Duplicating...');

        $.post(adp_ajax.ajax_url, {
            action: 'adp_quick_duplicate',
            post_id: postID,
            nonce: nonce
        }, function (response) {

            if (response.success) {
                // Update URL carefully and redirect to force a fresh pull from the server (bypassing cache)
                // and display the native success message.
                var url = new URL(window.location.href);
                url.searchParams.set('adp', '1');
                window.location.href = url.href;

            } else {
                alert(response.data.message);
                button.text('Quick Duplicate');
            }

        });

    });

});