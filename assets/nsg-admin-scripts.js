(function($){
	'use strict';

	$(document).ready(function()
	{
        // Init NSG Meta Box tabs
        $( "#nsg-tabs" ).tabs();

        // Mark URL structure part when matching input field gets focus
        jQuery('#nsg-seo-page-base, #nsg-slug-placeholder').on('focus blur', function (e) {
            var for_label = $(this).attr('id');
            if(e.type === 'focus')
            {
                $('.nsg-url-structure label[for="' + for_label + '"').css('background-color', 'yellow');
            }
            else
            {
                $('.nsg-url-structure label[for="' + for_label + '"').css('background-color', '');
            }
        });

        // Live update the URL Structure when SEO Page Base and Slug placeholder are being updated to reflect new URL Structure
        jQuery('#nsg-seo-page-base, #nsg-slug-placeholder').on('input propertychange paste',function() {
            var for_label   = $(this).attr('id');
            var value       = $(this).val();
            if (value !== '' && for_label === 'nsg-seo-page-base')
            {
                value = "/" + value;
            }
            $('.nsg-url-structure label[for="' + for_label + '"').html(value);
        });

        // Add counter to the Search Term textarea to count number of lines
        jQuery(".nsg-search-terms .nsg-content").each(function() {
            var textarea_wrapper = jQuery(this);
            nsg_update_textarea_lines(textarea_wrapper, 'nsg-search-terms');
        });

        jQuery(".nsg-search-terms .nsg-content textarea").on('input propertychange paste', function() {
            var textarea_wrapper = jQuery(this).closest(".nsg-content");
            nsg_update_textarea_lines(textarea_wrapper, 'nsg-search-terms');
        });

        // Add counter to the Location textarea to count number of lines
		jQuery(".nsg-locations .nsg-content").each(function() {
            var textarea_wrapper = jQuery(this);
            nsg_update_textarea_lines(textarea_wrapper, 'nsg-locations');
        });

        jQuery(".nsg-locations .nsg-content textarea").on('input propertychange paste', function() {
            var textarea_wrapper = jQuery(this).closest(".nsg-content");
            nsg_update_textarea_lines(textarea_wrapper, 'nsg-locations');
        });

        // Update numb lines counter below textarea and mark if max lines has been exceeded
        function nsg_update_textarea_lines(textarea_wrapper, field_type)
        {
            var my_textarea     = textarea_wrapper.find("textarea");
            var text            = my_textarea.val();
            var lines           = text.split(/\r|\r\n|\n/);
            lines               = lines.filter(function(v){return v!==''}); // remove empty lines
            var count           = lines.length;
            var max_items       = field_type === 'nsg-search-terms' ? nsg.max_search_terms : nsg.max_locations;

            if (count > max_items)
            {
                textarea_wrapper.find('.num_lines').addClass('error');
            }
            else
            {
                textarea_wrapper.find('.num_lines').removeClass('error');
            }

            if (textarea_wrapper.find('.num_lines').length < 1)
            {
                $("<p class='num_lines'>" + nsg.lines + count + " (" + nsg.max + " " + max_items + ")</p>").insertAfter(textarea_wrapper.find('textarea'));
            }
            else
            {
                textarea_wrapper.find('.num_lines').html(nsg.lines + count + " (" + nsg.max + max_items + ")");
            }
        }

        // Add toggle on Settings options page
        if ($('.nsg-settings-meta-box-wrap').length > 0)
        {
            $('.if-js-closed').removeClass('if-js-closed').addClass('closed');
            postboxes.add_postbox_toggles( 'nw_seo_page_page_nsg-settings' );

            // display spinner
            $('#nsg-form').submit( function()
            {
                $('#publishing-action .spinner').css('visibility','initial');
            });
        }
    });

})(jQuery);
