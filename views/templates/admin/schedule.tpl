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

<input type="hidden" id="schedule" name="schedule" value=""/>
<div id="scheduleContainer"></div>
<script>
    var businessHoursManager = $("#scheduleContainer").businessHours({
        {if $schedule != ''}operationTime:{$schedule|escape:'quotes':'UTF-8'},{/if}
        weekdays:[{l s="'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'" mod='hideproduct'}],
        defaultOperationTimeFrom:"00:00",
        defaultOperationTimeTill:"23:59",
        postInit:function(){
            $('.operationTimeFrom, .operationTimeTill').timepicker({
            'timeFormat': 'H:i',
            'step': 15
            });
        },
        dayTmpl:'<div class="dayContainer" style="width: 80px;"><div class="weekday"></div>' +
            '<div data-original-title="" class="colorBox"><input type="checkbox" class="invisible operationState"></div>' +
            '<div class="operationDayTimeContainer">' +
                '<div class="operationTime input-group"><span class="input-group-addon"><i class="icon icon-sun"></i></span><input type="text" name="startTime" class="mini-time form-control operationTimeFrom" value=""></div>' +
                '<div class="operationTime input-group"><span class="input-group-addon"><i class="icon icon-moon"></i></span><input type="text" name="endTime" class="mini-time form-control operationTimeTill" value=""></div>' +
                '</div></div>'
    });
    $('document').ready(function() {
        $("input#schedule").val(JSON.stringify(businessHoursManager.serialize()));

        $('.dayContainer .operationState').change(function() {
            $("input#schedule").val(JSON.stringify(businessHoursManager.serialize()));
        });

        $('.dayContainer .mini-time').change(function() {
            $("input#schedule").val(JSON.stringify(businessHoursManager.serialize()));
        });
    });
</script>
