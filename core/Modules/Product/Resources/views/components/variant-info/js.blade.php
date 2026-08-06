<script>
    (function ($) {
        "use strict"

        $(document).on('change', '.item_attribute_name', function () {
            // Get the parent inventory item container
            let $container = $(this).closest('.inventory_item');

            // Get the selected terms for the attribute value dropdown
            let terms = $(this).find('option:selected').data('terms') || [];

            // Generate HTML for attribute value options
            let terms_html = '<option value="">Select variant value</option>';
            terms.forEach(function (term) {
                terms_html += `<option value="${term}">${term}</option>`;
            });

            // Update the item_attribute_value dropdown with new options
            $container.find('.item_attribute_value').html(terms_html);

            // Collect all selected attribute names within this inventory item
            let selectedAttributes = [];
            $container.find('.item_selected_attributes input[name^="item_attribute_name"]').each(function() {
                let value = $(this).val();
                if (value) {
                    // Map the text value to the corresponding option value
                    selectedAttributes.push($container.find('.item_attribute_name option').filter(function() {
                        return $(this).text() === value;
                    }).val());
                }
            });

            // Get the item_attribute_name select dropdown
            let $attributeTypeSelect = $container.find('.item_attribute_name');

            // Enable all options first to reset previous restrictions
            $attributeTypeSelect.find('option').prop('disabled', false);

            // Disable options that are already selected
            $attributeTypeSelect.find('option').each(function() {
                let optionValue = $(this).val();
                if (optionValue && selectedAttributes.includes(optionValue)) {
                    $(this).prop('disabled', true);
                }
            });
        });
        /** ABOVE CODE ARE COME FROM EDIT PAGE **/

        function initializeAttributeRestrictions() {
            $('.inventory_item').each(function() {
                let $container = $(this);

                // Collect all selected attribute names within this inventory item
                let selectedAttributes = [];
                $container.find('.item_selected_attributes input[name^="item_attribute_name"]').each(function() {
                    let value = $(this).val();
                    if (value) {
                        // Map the text value to the corresponding option value
                        selectedAttributes.push($container.find('.item_attribute_name option').filter(function() {
                            return $(this).text() === value;
                        }).val());
                    }
                });

                // Get the item_attribute_name select dropdown
                let $attributeSelect = $container.find('.item_attribute_name');

                // Enable all options first to reset any previous state
                $attributeSelect.find('option').prop('disabled', false);

                // Disable options that are already selected
                $attributeSelect.find('option').each(function() {
                    let optionValue = $(this).val();
                    if (optionValue && selectedAttributes.includes(optionValue)) {
                        $(this).prop('disabled', true);
                    }
                });
            });
        }

        $(document).ready(function () {

            initializeAttributeRestrictions();

            $(document).on('click', '.add_variant_info_btn', function () {
                $(this).closest('.variant_info').append(`<x-product::variant-info.repeater :is-first="false" :colors="$colors" :sizes="$sizes" :all-available-attributes="$allAttributes" />`);
            });

            $(document).on('click', '.remove_this_variant_info_btn', function () {
                $(this).closest('.variant_info_repeater').remove();
            });
        });
        $(document).on('click', '.add_item_attribute', function (e) {
            /* Main culprit for the custom attribute not storing properly in product create/update */

            let container = $(this).closest('.inventory_item');
            let attribute_name_field = container.find('.item_attribute_name');
            let attribute_value_field = container.find('.item_attribute_value');
            let attribute_name = attribute_name_field.find('option:selected').text();
            let attribute_value = attribute_value_field.find('option:selected').text();

            let container_id = container.data('id');

            if (!container_id) {
                container_id = 0;
            }

            if (attribute_name_field.val().length && attribute_value_field.val().length) {
                let attribute_repeater = '';
                attribute_repeater += '<div class="flex items-center gap-3 mb-2">';
                attribute_repeater += '<input type="hidden" name="item_attribute_id[' + container_id + '][]" value="">';
                attribute_repeater += '<div class="flex-1">';
                attribute_repeater += '<input type="text" class="form-control w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" name="item_attribute_name[' + container_id + '][]" value="' + attribute_name + '" readonly />';
                attribute_repeater += '</div>';
                attribute_repeater += '<div class="flex-1">';
                attribute_repeater += '<input type="text" class="form-control w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" name="item_attribute_value[' + container_id + '][]" value="' + attribute_value + '" readonly />';
                attribute_repeater += '</div>';
                attribute_repeater += '<div class="flex-shrink-0">';
                attribute_repeater += '<button class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-colors remove_details_attribute">&times;</button>';
                attribute_repeater += '</div>';
                attribute_repeater += '</div>';

                container.find('.item_selected_attributes').append(attribute_repeater);

                attribute_name_field.val('');
                attribute_value_field.val('');
            } else {
                toastr.warning('<?php echo e(__("Select both variant name and value")); ?>');
            }

            initializeAttributeRestrictions();
        });



        let inventory_item_id = 0;

        $(document).on('click', '.repeater_button .add', function (e) {

            let inventory_item = `<x-product::variant-info.repeater :colors="$colors" :sizes="$sizes" :all-available-attributes="$allAttributes" />`;

            /* 2nd culprit for appending multiple repeater and not maintaining the serial */

            if (inventory_item_id < 1) {
                inventory_item_id = $('.inventory_items_container .inventory_item').length;
            }
            let newId = inventory_item_id++;

            $('.inventory_items_container').append(inventory_item);

            // Set data-id and fix media upload wrapper with unique ID
            let $newItem = $('.inventory_items_container .inventory_item:last-child');
            $newItem.attr('data-id', newId);

            let uniqueMediaId = 'item_image_' + newId + '_' + Date.now() + '_section';
            let $mediaWrapper = $newItem.find('.variant-media-upload');
            $mediaWrapper.attr('id', uniqueMediaId);
            $mediaWrapper.find('.tw-media-open-btn').attr('data-target', uniqueMediaId);
        });

    })(jQuery);
</script>
