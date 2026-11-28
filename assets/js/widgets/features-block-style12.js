(function($) {
    'use strict';


    var WidgetFeatureBlock3Handler = function ($scope) {
        $(".features-block-style12").on("mouseenter", function () {
            $(".features-block-style12").removeClass("active");
            $(this).addClass("active");
        });
    };

    //elementor front start
    $(window).on("elementor/frontend/init", function () {
        elementorFrontend.hooks.addAction(
            "frontend/element_ready/tm-ele-features-block.skin-style12",
            WidgetFeatureBlock3Handler
        );
    });


})(jQuery);