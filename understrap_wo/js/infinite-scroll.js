jQuery(function($){
    let page = parseInt(ajax_params.current_page);
    let max = parseInt(ajax_params.max_page);
    let loading = false;

    $(window).scroll(function() {
        if (page >= max || loading) return;

        if ($(window).scrollTop() + $(window).height() >= $(document).height() - 300) {
            loading = true;
            page++;

            $.ajax({
                url: ajax_params.ajaxurl,
                type: 'POST',
                data: {
                    action: 'load_more_products',
                    page: page,
                    query: ajax_params.query_vars
                },
                success: function(html){
                    $('.products').append(html);
                    loading = false;
                }
            });
        }
    });
});
