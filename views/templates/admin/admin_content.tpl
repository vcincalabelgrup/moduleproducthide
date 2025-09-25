{**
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
 *}

<script type="text/javascript">

jQuery(document).ready(function() {
    $("#type").change(function() {
        if (Number($(this).val()) < 2) {
            $('.form-group').each(function() {
                if ($(this).find('.toggle_redirectionMode').length > 0) {
                    if (!$(this).is(":visible")) {
                        $(this).slideDown();
                        $("#redirectionMode").trigger('change');
                    }
                }
            });
        } else {
            $('.form-group').each(function() {
                if ($(this).find('.toggle_redirectionMode').length > 0) {
                    $(this).slideUp();
                }
                if ($(this).find('.toggle_redirectionValue').length > 0) {
                    $(this).slideUp();
                }
            });
        }
    });

    redirectionValues = [1, 2, 3, 4, 5];
    $("#redirectionMode").change(function() {
        if (jQuery.inArray(Number($(this).val()), redirectionValues) != -1) {
            getRedirectionValues($(this).val());
            $('.form-group').each(function() {
                if ($(this).find('.toggle_redirectionValue').length > 0) {
                    $(this).slideDown();
                }
            });
        } else {
            $('.form-group').each(function() {
                if ($(this).find('.toggle_redirectionValue').length > 0) {
                    $(this).slideUp();
                }
            });
        }
    });
    {if isset($redirectionValueSelected)}
        if ($("#redirectionMode").val() != 99 && $("#redirectionMode").val() != "") {
            getRedirectionValues($("#redirectionMode").val());
        }
    {else}
        $('.form-group').each(function() {
            if ($(this).find('.toggle_redirectionValue').length > 0) {
                $(this).slideUp();
                return;
            }
        });
    {/if}
    $("#type").trigger('change');
});


function getRedirectionValues(redirection) {
    params = '';
    switch(Number(redirection)) {
        case 1:
            params += "method=getCategories";
            break;
        case 2:
            params += "method=getProducts";
            break;
        case 3:
            params += "method=getCMS";
            break;
        case 4:
            params += "method=getManufacturers";
            break;
        case 5:
            params += "method=getSuppliers";
            break;
    }

    $.ajax({
        type: 'POST',
        url: "{$managementURL|escape:'quotes'}",
        async: true,
        cache: false,
        dataType : "json",
        data: params,
        success: function(jsonData)
        {
            $("#redirectionValue").empty();
            var redirectionValues = [];
            switch(Number(redirection)) {
                case 1:
                    $.each(jsonData[0], function(index, value) {
                        redirectionValues.push('<option value='+value.id_category+'>'+value.id_category+' - '+value.name+'</option>');
                    });
                    break;
                case 2:
                    $.each(jsonData[0], function(index, value) {
                        redirectionValues.push('<option value='+value.id_product+'>'+value.id_product+' - '+value.name+'</option>');
                    });
                    break;
                case 3:
                    $.each(jsonData[0], function(index, value) {
                        redirectionValues.push('<option value='+value.id_cms+'>'+value.meta_title+'</option>');
                    });
                    break;
                case 4:
                    $.each(jsonData[0], function(index, value) {
                        redirectionValues.push('<option value='+value.id_manufacturer+'>'+value.name+'</option>');
                    });
                    break;
                case 5:
                    $.each(jsonData[0], function(index, value) {
                        redirectionValues.push('<option value='+value.id_supplier+'>'+value.name+'</option>');
                    });
                    break;
            }
            $("#redirectionValue").html(redirectionValues.join(''));
            {if isset($redirectionValueSelected)}
                $("#redirectionValue").val("{$redirectionValueSelected|escape:'htmlall':'UTF-8'}").attr("selected", "selected");
            {/if}
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
            if (textStatus != 'abort')
                alert("TECHNICAL ERROR: Details:\nError thrown: " + XMLHttpRequest + "\n" + 'Text status: ' + textStatus);
        }
    });
}
</script>