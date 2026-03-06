(function($) {
    'use strict';

    $(function() {
        // Initialize WordPress Color Picker
        $('.wptcp-color-picker').wpColorPicker({
            change: function(event, ui) {
                var elementId = $(this).attr('id');
                var color = ui.color.toString();
                updatePreview(elementId, color);
            },
            clear: function() {
                var elementId = $(this).attr('id');
                // When cleared, we might want to revert to a default or leave it.
                // For simplicity, we'll use the default color from data attribute if available
                var defaultColor = $(this).data('default-color');
                updatePreview(elementId, defaultColor);
            }
        });

        // Function to update the preview box in real-time
        function updatePreview(id, color) {
            switch(id) {
                case 'titles':
                    $('.preview-title').css('color', color);
                    break;
                case 'paragraphs':
                    $('.preview-text').css('color', color);
                    break;
                case 'links':
                    $('.preview-link').css('color', color);
                    break;
                case 'links_hover':
                    // We can't easily preview hover with .css() without complex logic,
                    // but we can update a style tag or just ignore for simple preview.
                    break;
                case 'buttons':
                    $('.preview-button').css('background-color', color);
                    break;
                case 'menu':
                    $('.preview-menu a').css('color', color);
                    break;
            }
        }

        // Initialize preview with current values
        $('.wptcp-color-picker').each(function() {
            var id = $(this).attr('id');
            var color = $(this).val();
            updatePreview(id, color);
        });
    });

})(jQuery);
