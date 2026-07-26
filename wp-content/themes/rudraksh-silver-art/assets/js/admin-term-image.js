(function ($) {
    'use strict';

    function bindTermImageField($field) {
        var $input = $field.find('input[type="hidden"]');
        var $preview = $field.find('.rsa-term-image-preview');
        var $remove = $field.find('.rsa-term-image-remove');
        var frame;

        $field.find('.rsa-term-image-upload').on('click', function (event) {
            event.preventDefault();

            if (frame) {
                frame.open();
                return;
            }

            frame = wp.media({
                title: 'Select Category Image',
                button: { text: 'Use Image' },
                multiple: false,
                library: { type: 'image' }
            });

            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                $input.val(attachment.id);
                $preview.html('<img src="' + attachment.url + '" alt="" style="max-width:180px;height:auto;border-radius:4px;">');
                $remove.show();
            });

            frame.open();
        });

        $remove.on('click', function (event) {
            event.preventDefault();
            $input.val('');
            $preview.empty();
            $remove.hide();
        });
    }

    $(function () {
        $('.rsa-term-image-field').each(function () {
            bindTermImageField($(this));
        });
    });
})(jQuery);
