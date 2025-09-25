/*
 * ISC License
 *
 * Copyright (c) 2025 idnovate.com
 * idnovate is a Registered Trademark & Property of idnovate.com, innovación y desarrollo SCP
 *
 * Permission to use, copy, modify, and/or distribute this software for any
 * purpose with or without fee is hereby granted, provided that the above
 * copyright notice and this permission notice appear in all copies.
 *
 * THE SOFTWARE IS PROVIDED "AS IS" AND THE AUTHOR DISCLAIMS ALL WARRANTIES WITH
 * REGARD TO THIS SOFTWARE INCLUDING ALL IMPLIED WARRANTIES OF MERCHANTABILITY
 * AND FITNESS. IN NO EVENT SHALL THE AUTHOR BE LIABLE FOR ANY SPECIAL, DIRECT,
 * INDIRECT, OR CONSEQUENTIAL DAMAGES OR ANY DAMAGES WHATSOEVER RESULTING FROM
 * LOSS OF USE, DATA OR PROFITS, WHETHER IN AN ACTION OF CONTRACT, NEGLIGENCE OR
 * OTHER TORTIOUS ACTION, ARISING OUT OF OR IN CONNECTION WITH THE USE OR
 * PERFORMANCE OF THIS SOFTWARE.
 *
 * @author    idnovate
 * @copyright 2025 idnovate
 * @license   https://www.isc.org/licenses/ https://opensource.org/licenses/ISC ISC License
 */

jQuery('document').ready(function() {
	if (jQuery('#groupinc_configuration_form #type').val() == 1) {
		jQuery('#price_calculation').parent().slideDown();
		jQuery('#price_calculation').parent().prev().slideDown();

		jQuery('#percentage').parent().slideDown();
		jQuery('#percentage').parent().prev().slideDown();

		jQuery('#fix').parent().slideUp();
		jQuery('#fix').parent().prev().slideUp();
		jQuery('#fix').val('');
	} else if (jQuery('#groupinc_configuration_form #type').val() == 0) {
		jQuery('#price_calculation').parent().slideUp();
		jQuery('#price_calculation').parent().prev().slideUp();

		jQuery('#percentage').parent().slideUp();
		jQuery('#percentage').parent().prev().slideUp();
		jQuery('#percentage').val('');

		jQuery('#fix').parent().slideDown();
		jQuery('#fix').parent().prev().slideDown();
	} else {
		jQuery('#price_calculation').parent().slideDown();
		jQuery('#price_calculation').parent().prev().slideDown();

		jQuery('#percentage').parent().slideDown();
		jQuery('#percentage').parent().prev().slideDown();

		jQuery('#fix').parent().slideDown();
		jQuery('#fix').parent().prev().slideDown();
	}

	jQuery('#groupinc_configuration_form #type').change(function() {
		if (jQuery(this).val() == 1) {
			jQuery('#price_calculation').parent().slideDown();
		jQuery('#price_calculation').parent().prev().slideDown();

		jQuery('#percentage').parent().slideDown();
		jQuery('#percentage').parent().prev().slideDown();

		jQuery('#fix').parent().slideUp();
		jQuery('#fix').parent().prev().slideUp();
		jQuery('#fix').val('');
		} else if (jQuery(this).val() == 0) {
			jQuery('#price_calculation').parent().slideUp();
			jQuery('#price_calculation').parent().prev().slideUp();

			jQuery('#percentage').parent().slideUp();
			jQuery('#percentage').parent().prev().slideUp();
			jQuery('#percentage').val('');

			jQuery('#fix').parent().slideDown();
			jQuery('#fix').parent().prev().slideDown();
		}
		else {
			jQuery('#price_calculation').parent().slideDown();
			jQuery('#price_calculation').parent().prev().slideDown();

			jQuery('#percentage').parent().slideDown();
			jQuery('#percentage').parent().prev().slideDown();

			jQuery('#fix').parent().slideDown();
			jQuery('#fix').parent().prev().slideDown();
		}
	});

	jQuery('.multiple_select').multiselect();

});

jQuery('document').ready(function() {
	$("input:radio[name=filter_prices], input:radio[name=filter_stock], input:radio[name=filter_store]").click(function() {
		toggleFields($(this).attr('name'));
	});

	toggleFields('filter_prices');
	toggleFields('filter_stock');
});

function toggleFields(fieldName)
{
    if ($('#'+fieldName+'_on').is(':checked')) {
        $('.form-group').each(function() {
            if ($(this).find('.toggle_'+fieldName).length > 0) {
                if (!$(this).hasClass('translatable-field')) {
                    $(this).slideDown('slow');
                }

                if (id_language) {
                    if ($(this).hasClass('lang-'+id_language)) {
                        $(this).slideDown('slow');
                    }
                } else {
                    if ($(this).hasClass('lang-1')) {
                        $(this).slideDown('slow');
                    }
                }
            }
        });
        if (fieldName == 'filter_store') {
    		$('.tree-panel-heading-controls').closest('.panel').closest('.form-group').slideDown('slow');
    	}
    } else {
        $('.form-group').each(function() {
            if ($(this).find('.toggle_'+fieldName).length > 0) {
                $(this).slideUp();
            }
        });
		if (fieldName == 'filter_store') {
    		$('.tree-panel-heading-controls').closest('.panel').closest('.form-group').slideUp();
    	}
    }
}