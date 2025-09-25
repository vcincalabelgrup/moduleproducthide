<?php
/**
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
if (!defined('_PS_VERSION_')) {
    exit;
}

class AdminHideproductManagementController extends ModuleAdminController
{
    public function init()
    {
        if (Tools::isSubmit('method')) {
            switch (Tools::getValue('method')) {
                case 'getProducts':
                    $return = array(
                        HideProductConfiguration::getProducts(),
                    );
                    die(json_encode($return));
                case 'getCategories':
                    $return = array(
                        HideProductConfiguration::getCategories(),
                    );
                    die(json_encode($return));
                case 'getCMS':
                    $return = array(
                        HideProductConfiguration::getCMS(),
                    );
                    die(json_encode($return));
                case 'getManufacturers':
                    $return = array(
                        HideProductConfiguration::getManufacturers(),
                    );
                    die(json_encode($return));
                case 'getSuppliers':
                    $return = array(
                        HideProductConfiguration::getSuppliers(),
                    );
                    die(json_encode($return));
                default:
                    throw new PrestaShopException('Unknown method "'.Tools::getValue('method').'"');
            }
        }
    }
}
