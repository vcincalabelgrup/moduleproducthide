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

class HideproductConfiguration extends ObjectModel
{
    public $id_hideproduct_configuration;
    public $name;
    public $type;
    public $redirectionMode;
    public $redirectionValue;
    public $groups;
    public $customers;
    public $countries;
    public $zones;
    public $categories;
    public $products;
    public $manufacturers;
    public $suppliers;
    public $currencies;
    public $languages;
    public $features;
    public $attributes;
    public $active = true;
    public $filter_prices;
    public $threshold_min_price;
    public $threshold_max_price;
    public $threshold_price;
    public $filter_stock;
    public $min_stock;
    public $max_stock;
    public $filter_weight;
    public $min_weight;
    public $max_weight;
    public $date_from;
    public $date_to;
    public $schedule;
    public $priority;
    public $id_shop;
    public $date_add;
    public $date_upd;
    public $hide_no_discount;
    public $hide_no_image;
    public $hide_discount;
    public $hide_image;
    public $days_from;
    public $products_excluded;
    public $customers_excluded;
    public $cat_default;
    public $group_default;
    public $use_parameter;
    public $parameter_name;
    public $hide_deny_oos;
    public $categories_excluded;
    public $groups_excluded;
    public $manufacturers_excluded;
    public $states;   

    protected static $_cache = false;
    protected static $_cacheCat = false;
    protected static $_cacheMf = false;

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'hideproduct_configuration',
        'primary' => 'id_hideproduct_configuration',
        'multilang' => false,
        'fields' => array(
            'name' =>                   array('type' => self::TYPE_STRING, 'validate' => 'isGenericName', 'size' => 100),
            'type' =>                   array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'redirectionMode' =>        array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'redirectionValue' =>       array('type' => self::TYPE_STRING),
            'groups' =>                 array('type' => self::TYPE_STRING),
            'countries' =>              array('type' => self::TYPE_STRING),
            'products' =>               array('type' => self::TYPE_STRING),
            'customers' =>              array('type' => self::TYPE_STRING),
            'zones' =>                  array('type' => self::TYPE_STRING),
            'categories' =>             array('type' => self::TYPE_STRING),
            'manufacturers' =>          array('type' => self::TYPE_STRING),
            'currencies' =>             array('type' => self::TYPE_STRING),
            'languages' =>              array('type' => self::TYPE_STRING),
            'suppliers' =>              array('type' => self::TYPE_STRING),
            'features' =>               array('type' => self::TYPE_STRING),
            'attributes' =>             array('type' => self::TYPE_STRING),
            'active' =>                 array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'copy_post' => false),
            'filter_prices' =>          array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'threshold_min_price' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'threshold_max_price' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'threshold_price' =>        array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'filter_stock' =>           array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'min_stock' =>              array('type' => self::TYPE_INT, 'copy_post' => false),
            'max_stock' =>              array('type' => self::TYPE_INT, 'copy_post' => false),
            'min_weight' =>             array('type' => self::TYPE_FLOAT, 'copy_post' => false),
            'max_weight' =>             array('type' => self::TYPE_FLOAT, 'copy_post' => false),
            'filter_weight' =>          array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'date_from' =>              array('type' => self::TYPE_DATE, 'copy_post' => false),
            'date_to' =>                array('type' => self::TYPE_DATE, 'copy_post' => false),
            'schedule' =>               array('type' => self::TYPE_STRING),
            'priority' =>               array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'id_shop' =>                array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'date_add' =>               array('type' => self::TYPE_DATE, 'validate' => 'isDate', 'copy_post' => false),
            'date_upd' =>               array('type' => self::TYPE_DATE, 'validate' => 'isDate', 'copy_post' => false),
            'hide_no_discount' =>       array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'copy_post' => false),
            'hide_no_image' =>          array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'copy_post' => false),
            'hide_discount' =>          array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'copy_post' => false),
            'hide_image' =>             array('type' => self::TYPE_BOOL, 'validate' => 'isBool', 'copy_post' => false),
            'days_from' =>              array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'products_excluded' =>      array('type' => self::TYPE_STRING),
            'customers_excluded' =>     array('type' => self::TYPE_STRING),
            'cat_default' =>            array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'group_default' =>          array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'use_parameter' =>          array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'parameter_name' =>         array('type' => self::TYPE_STRING),
            'hide_deny_oos' =>          array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'copy_post' => false),
            'categories_excluded' =>    array('type' => self::TYPE_STRING),
            'groups_excluded' =>        array('type' => self::TYPE_STRING),
            'manufacturers_excluded' => array('type' => self::TYPE_STRING),
            'states' =>                 array('type' => self::TYPE_STRING),
        ),
    );

    public function __construct($id = null, $id_lang = null)
    {
        parent::__construct($id, $id_lang);
    }

    public function add($autodate = true, $null_values = true)
    {
        $this->id_shop = ($this->id_shop) ? $this->id_shop : Context::getContext()->shop->id;
        $success = parent::add($autodate, $null_values);
        return $success;
    }

    public function toggleStatus()
    {
        parent::toggleStatus();
        return Db::getInstance()->executehideproduct('
        UPDATE `'._DB_PREFIX_.bqSQL($this->def['table']).'`
        SET `date_upd` = NOW()
        WHERE `'.bqSQL($this->def['primary']).'` = '.(int)$this->id);
    }

    public function delete()
    {
        if (parent::delete()) {
            return $this->deleteImage();
        }
    }
    public static function redirectProductURL()
    {
        $configs = HideproductConfiguration::getConfigs();
        if (empty($configs)) {
            return false;
        }

        $id_product = (int)Tools::getValue('id_product');
        foreach ($configs as $conf) {
            if ($id_products = HideproductConfiguration::getIdProducts($conf)) {
                if ($id_products == -1 || in_array($id_product, explode(',', $id_products))) {
                    $config = $conf;
                    break;
                }
            }
        }
        if (!isset($config) || empty($config)) {
            return false;
        }

        if ($config['use_parameter']) {
            $param_name = $config['parameter_name'];
            if (Tools::isSubmit($param_name)) {
                return false;
            }
        }
        $context = Context::getContext();
        $id_lang = $context->language->id;
        $redirectionLink = '';
        if ((int)$config['type'] < 2) {
            switch ($config['redirectionMode']) {
                case 0:
                    $product = new Product($id_product);
                    $id_category = $product->getDefaultCategory();
                    $link_rewrite = Category::getLinkRewrite((int)$id_category, (int)$id_lang);
                    $redirectionLink = $context->link->getCategoryLink((int)$id_category, $link_rewrite);
                    break;
                case 1:
                    $id_category = $config['redirectionValue'];
                    $link_rewrite = Category::getLinkRewrite((int)$id_category, (int)$id_lang);
                    $redirectionLink = $context->link->getCategoryLink((int)$id_category, $link_rewrite);
                    break;
                case 2:
                    $redirectionLink = $context->link->getProductLink((int)$config['redirectionValue']);
                    break;
                case 3:
                    $links = CMS::getLinks((int)$id_lang, explode(';', $config['redirectionValue']), true);
                    if (!empty($links)) {
                        $redirectionLink = $links[0]['link'];
                    }
                    break;
                case 4:
                    $redirectionLink = $context->link->getManufacturerLink((int)$config['redirectionValue'], null, (int)$id_lang);
                    break;
                case 5:
                    $redirectionLink = $context->link->getSupplierLink((int)$config['redirectionValue'], null, (int)$id_lang);
                    break;
                case 6:
                    $redirectionLink = $context->link->getPageLink('index');
                    break;
                case 7:
                    $redirectionLink = $context->link->getPageLink('prices-drop');
                    break;
            }
        }
        switch ($config['type']) {
            case 0:
                header('HTTP/1.1 301 Moved Permanently');
                header('Cache-Control: no-cache');
                Tools::redirect($redirectionLink);
                break;
            case 1:
                header('HTTP/1.1 302 Moved Temporarily');
                header('Cache-Control: no-cache');
                Tools::redirect($redirectionLink);
                break;
            case 2:
                header('HTTP/1.1 404 Not Found');
                header('Status: 404 Not Found');
                $redirectionLink = $context->link->getPageLink('404');
                Tools::redirect($redirectionLink);
                break;
            case 3:
                break;
            default:
                header('HTTP/1.1 404 Not Found');
                header('Status: 404 Not Found');
                return Tools::displayError('This product is no longer available.');
        }
    }


    public static function getIdCategories()
    {
        $context = Context::getContext();
        $id_shop = $context->shop->id;
        $query = '';
        $today = date("Y-m-d H:i:s");

        $query = '
                    SELECT h.* FROM `'._DB_PREFIX_.'hideproduct_configuration` h WHERE h.`id_shop` = '.(int)$id_shop.'
                    AND h.`active` = 1 AND categories <> ""';

        $datefilters = ' AND (date_from <= "'.pSQL($today). '" OR date_from = "0000-00-00 00:00:00") AND (date_to >= "'.pSQL($today).'" OR date_to = "0000-00-00 00:00:00")';

        $query = $query.$datefilters;

        $query .= ' ORDER BY h.`priority` ';        

        $configs = DbCore::getInstance()->executes($query);

        if ($configs === false) {
            return false;
        }

        $id_lang = $context->language->id;
        if (isset($context->currency) && !empty($context->currency)) {
            $id_currency = $context->currency->id;
        }

        $id_customer = 0;
        if (isset($context->customer) && !empty($context->customer)) {
            $id_customer = $context->customer->id;
        }

        $id_country = 0;
        $id_state = 0;

        if (isset($context->cart) && !empty($context->cart)) {
            $id_address_delivery = $context->cart->id_address_delivery;
            $address = new Address($id_address_delivery);
            $id_country = $address->id_country;
            $id_state = $address->id_state;
        }

        if ($id_country == 0) {
            $id_country = $context->country->id;
        }

        $customer = new Customer($id_customer);
        $customer_groups = $customer->getGroupsStatic($customer->id);

        $country = new Country($id_country);
        $zone = 0;
        if ($id_state > 0) {
            $zone = State::getIdZone($id_state);
        } else if ($id_country != null and $id_country > 0) {
            $zone = $country->getIdZone($id_country);
        }

        $array_confs_result = array();

        foreach ($configs as $conf) {
            if (!HideproductConfiguration::isShowableBySchedule($conf)) {
                continue;
            }

            if ($conf['countries'] !== '') {
                $countries_array = explode(';', $conf['countries']);
                if (!in_array($country->id, $countries_array)) {
                    continue;
                }
            }

            if ($conf['zones'] !== '') {
                $zones_array = explode(';', $conf['zones']);
                if (!in_array($zone, $zones_array)) {
                    continue;
                }
            }

            if ($conf['currencies'] !== '') {
                $currencies_array = explode(';', $conf['currencies']);
                if (!in_array($id_currency, $currencies_array)) {
                    continue;
                }
            }

            if ($conf['languages'] !== '') {
                $languages_array = explode(';', $conf['languages']);
                if (!in_array($id_lang, $languages_array)) {
                    continue;
                }
            }

            $filter_groups = true;
            $filter_customers = true;
            if ($conf['group_default'] == 1) {
                $customer_groups = $customer->getDefaultGroupId($id_customer);
            } else {
                $customer_groups = $customer->getGroupsStatic($id_customer);
            }

            if ($conf['groups'] !== '' && $conf['customers'] == '') {
                $groups_array = explode(';', $conf['groups']);
                foreach ($customer_groups as $group) {
                    if (!in_array($group, $groups_array)) {
                        $filter_groups = false;
                    } else {
                        $filter_groups = true;
                        break;
                    }
                }
                if (!$filter_groups) {
                    $filter_customers = false;
                }
            } else if ($conf['groups'] == '' && $conf['customers'] !== '') {
                $customers_array = explode(';', $conf['customers']);
                if (!in_array($id_customer, $customers_array)) {
                    $filter_customers = false;
                }
            } else if ($conf['groups'] !== '' && $conf['customers'] !== '') {
                $groups_array = explode(';', $conf['groups']);
                foreach ($customer_groups as $group) {
                    if (!in_array($group, $groups_array)) {
                        $filter_groups = false;
                    } else {
                        $filter_groups = true;
                    }
                }
                if (!$filter_groups) {
                    $customers_array = explode(';', $conf['customers']);
                    if (!in_array($id_customer, $customers_array)) {
                        $filter_customers = false;
                    } else {
                        $filter_customers = true;
                    }
                } else {
                    $customers_array = explode(';', $conf['customers']);
                    if (!in_array($id_customer, $customers_array)) {
                        $filter_customers = false;
                    }
                }
            }

            if ($filter_groups && $filter_customers) {
                $array_confs_result[] = $conf;
                continue;
            }
        }

        $idCategories = array();
        $returnCat = array();
        if (!empty($array_confs_result)) {
            foreach ($array_confs_result as $conf_results) {
                if (version_compare(_PS_VERSION_, '1.6', '>=')) {
                    $idCategories = json_decode($conf_results['categories']);
                } else {
                    $idCategories = explode(';', $conf_results['categories']);
                }
            }
        }
        return $idCategories;
    }

    public static function getIdManufacturers()
    {
        $context = Context::getContext();
        $id_shop = $context->shop->id;
        $query = '';
        $today = date("Y-m-d H:i:s");

        $query = '
                    SELECT h.* FROM `'._DB_PREFIX_.'hideproduct_configuration` h WHERE h.`id_shop` = '.(int)$id_shop.'
                    AND h.`active` = 1 AND manufacturers <> ""';

        $datefilters = ' AND (date_from <= "'.pSQL($today). '" OR date_from = "0000-00-00 00:00:00") AND (date_to >= "'.pSQL($today).'" OR date_to = "0000-00-00 00:00:00")';

        $query = $query.$datefilters;

        $query .= ' ORDER BY h.`priority` ';

        if (method_exists(Db::getInstance(), 'executeshideproduct')) {
            $configs = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeshideproduct($query);
        } else {
            $configs = DbCore::getInstance()->executes($query);
        }


        if ($configs === false) {
            return false;
        }

        $id_lang = $context->language->id;
        if (isset($context->currency) && !empty($context->currency)) {
            $id_currency = $context->currency->id;
        }

        $id_customer = 0;
        if (isset($context->customer) && !empty($context->customer)) {
            $id_customer = $context->customer->id;
        }

        $id_country = 0;
        $id_state = 0;

        if (isset($context->cart) && !empty($context->cart)) {
            $id_address_delivery = $context->cart->id_address_delivery;
            $address = new Address($id_address_delivery);
            $id_country = $address->id_country;
            $id_state = $address->id_state;
        }

        if ($id_country == 0) {
            $id_country = $context->country->id;
        }

        $customer = new Customer($id_customer);
        $customer_groups = $customer->getGroupsStatic($customer->id);

        $country = new Country($id_country);
        $zone = 0;
        if ($id_state > 0) {
            $zone = State::getIdZone($id_state);
        } else if ($id_country != null and $id_country > 0) {
            $zone = $country->getIdZone($id_country);
        }

        $array_confs_result = array();

        foreach ($configs as $conf) {
            if (!HideproductConfiguration::isShowableBySchedule($conf)) {
                continue;
            }

            if ($conf['countries'] !== '') {
                $countries_array = explode(';', $conf['countries']);
                if (!in_array($country->id, $countries_array)) {
                    continue;
                }
            }

            if ($conf['zones'] !== '') {
                $zones_array = explode(';', $conf['zones']);
                if (!in_array($zone, $zones_array)) {
                    continue;
                }
            }

            if ($conf['currencies'] !== '') {
                $currencies_array = explode(';', $conf['currencies']);
                if (!in_array($id_currency, $currencies_array)) {
                    continue;
                }
            }

            if ($conf['languages'] !== '') {
                $languages_array = explode(';', $conf['languages']);
                if (!in_array($id_lang, $languages_array)) {
                    continue;
                }
            }

            $filter_groups = true;
            $filter_customers = true;
            if ($conf['groups'] !== '' && $conf['customers'] == '') {
                $groups_array = explode(';', $conf['groups']);
                foreach ($customer_groups as $group) {
                    if (!in_array($group, $groups_array)) {
                        $filter_groups = false;
                    } else {
                        $filter_groups = true;
                        break;
                    }
                }
                if (!$filter_groups) {
                    $filter_customers = false;
                }
            } else if ($conf['groups'] == '' && $conf['customers'] !== '') {
                $customers_array = explode(';', $conf['customers']);
                if (!in_array($id_customer, $customers_array)) {
                    $filter_customers = false;
                }
            } else if ($conf['groups'] !== '' && $conf['customers'] !== '') {
                $groups_array = explode(';', $conf['groups']);
                foreach ($customer_groups as $group) {
                    if (!in_array($group, $groups_array)) {
                        $filter_groups = false;
                    } else {
                        $filter_groups = true;
                    }
                }
                if (!$filter_groups) {
                    $customers_array = explode(';', $conf['customers']);
                    if (!in_array($id_customer, $customers_array)) {
                        $filter_customers = false;
                    } else {
                        $filter_customers = true;
                    }
                } else {
                    $customers_array = explode(';', $conf['customers']);
                    if (!in_array($id_customer, $customers_array)) {
                        $filter_customers = false;
                    }
                }
            }

            if ($filter_groups && $filter_customers) {
                $array_confs_result[] = $conf;
                continue;
            }
        }
        $idManufacturers = array();

        if (!empty($array_confs_result)) {
            foreach ($array_confs_result as $conf_results) {
                $idManufacturers = explode(';', $conf_results['manufacturers']);
            }
        }
        return $idManufacturers;
    }

    public static function getConfigs()
    {
        $context = Context::getContext();
        $id_shop = $context->shop->id;
        $query = '';
        $today = date("Y-m-d H:i:s");

        $query = '
                    SELECT h.* FROM `'._DB_PREFIX_.'hideproduct_configuration` h WHERE h.`id_shop` = '.(int)$id_shop.'
                    AND h.`active` = 1';

        $datefilters = ' AND (date_from <= "'.pSQL($today). '" OR date_from = "0000-00-00 00:00:00") AND (date_to >= "'.pSQL($today).'" OR date_to = "0000-00-00 00:00:00")';

        $query .= ' ORDER BY h.`priority` ';

        $query = $query.$datefilters;

        $configs = Db::getInstance(_PS_USE_SQL_SLAVE_)->executes($query);

        if ($configs === false) {
            return false;
        }

        $id_lang = $context->language->id;
        if (isset($context->currency) && !empty($context->currency)) {
            $id_currency = $context->currency->id;
        }

        $id_customer = 0;
        if (isset($context->customer) && !empty($context->customer)) {
            $id_customer = $context->customer->id;
        }

        $id_country = 0;
        $id_state = 0;

        if (isset($context->cart) && !empty($context->cart)) {
            $id_address_delivery = $context->cart->id_address_delivery;
            $address = new Address($id_address_delivery);
            $id_country = $address->id_country;
            $id_state = $address->id_state;
        }

        if ($id_country == 0) {
            $id_country = $context->country->id;
        }

        $customer = new Customer($id_customer);
        $customer_groups = $customer->getGroupsStatic($customer->id);

        $country = new Country($id_country);
        $zone = 0;
        if ($id_state > 0) {
            $zone = State::getIdZone($id_state);
        } else if ($id_country != null and $id_country > 0) {
            $zone = $country->getIdZone($id_country);
        }

        $array_confs_result = array();

        foreach ($configs as $conf) {
            if (Configuration::get('HIDEPRODUCT_USE_EXCLUSION')) {
                if (!HideproductConfiguration::checkExclusions($conf, $id_customer, $customer_groups)) {
                    continue;
                }
            }

            if (!HideproductConfiguration::isShowableBySchedule($conf)) {
                continue;
            }

            $filter_currencies = true;
            if ($conf['currencies'] !== '') {
                $currencies_array = explode(';', $conf['currencies']);
                if (!in_array($id_currency, $currencies_array)) {
                    $filter_currencies = false;
                }
            }
            $filter_languages = true;
            if ($conf['languages'] !== '') {
                $languages_array = explode(';', $conf['languages']);
                if (!in_array($id_lang, $languages_array)) {
                    $filter_languages = false;
                }
            }

            $filter_groups = true;
            $filter_customers = true;

            if ($conf['group_default'] == 1) {
                $customer_groups = array($customer->getDefaultGroupId($id_customer));
            } else {
                $customer_groups = $customer->getGroupsStatic($id_customer);
            }

            if ($conf['groups'] !== '' && $conf['customers'] == '') {
                $groups_array = explode(';', $conf['groups']);
                foreach ($customer_groups as $group) {
                    if (!in_array($group, $groups_array)) {
                        $filter_groups = false;
                    } else {
                        $filter_groups = true;
                        break;
                    }
                }
                if (!$filter_groups) {
                    $filter_customers = false;
                }
            } else if ($conf['groups'] == '' && $conf['customers'] !== '') {
                $customers_array = explode(';', $conf['customers']);
                if (!in_array($id_customer, $customers_array)) {
                    $filter_customers = false;
                }
            } else if ($conf['groups'] !== '' && $conf['customers'] !== '') {
                $groups_array = explode(';', $conf['groups']);
                foreach ($customer_groups as $group) {
                    if (!in_array($group, $groups_array)) {
                        $filter_groups = false;
                    } else {
                        $filter_groups = true;
                    }
                }
                if (!$filter_groups) {
                    $customers_array = explode(';', $conf['customers']);
                    if (!in_array($id_customer, $customers_array)) {
                        $filter_customers = false;
                    } else {
                        $filter_customers = true;
                    }
                } else {
                    $customers_array = explode(';', $conf['customers']);
                    if (!in_array($id_customer, $customers_array)) {
                        $filter_customers = false;
                    }
                }
            }
            
            $filter_countries = true;
            if ($conf['countries'] !== '') {
                $countries_array = explode(';', $conf['countries']);

                if (!in_array($id_country, $countries_array)) {
                    $filter_countries = false;
                }
            }

            $filter_zones = true;
            if ($conf['zones'] !== '') {
                $zones_array = explode(';', $conf['zones']);
                if (!in_array($zone, $zones_array)) {
                    $filter_zones = false;
                }
            }

            $filter_states = true;
            if ($conf['states'] !== '') {
                $states_array = explode(';', $conf['states']);
                if (!in_array($id_state, $states_array)) {
                    $filter_states = false;
                }
            }            

            if ($filter_currencies && $filter_languages && $filter_groups && $filter_customers && $filter_countries && $filter_zones && $filter_states) {
                $array_confs_result[] = $conf;
                continue;
            }
        }

        if (!empty($array_confs_result)) {
            return $array_confs_result;
        }

        return false;
    }

/*    public static function getProductsLite($id_lang, $categories = false, $manufacturers = false, $suppliers = false, $products = false, $conf = false)
    {
        $context = Context::getContext();
        $id_shop = $context->shop->id;

        $id_country = $context->country->id;
        if (isset($context->cart) && !empty($context->cart) && $context->cart->id_address_delivery > 0) {
            $id_address_delivery = $context->cart->id_address_delivery;
            $address = new Address($id_address_delivery);
            $id_country = $address->id_country;
            $id_state = $address->id_state;
        } 

        $sql = 'SELECT p.`id_product`, CONCAT(p.`reference`, " - ", pl.`name`) as name ';

        if (isset($conf['filter_prices']) && $conf['filter_prices']) {
            $sql .= ', p.price, p.`wholesale_price` * (1 + (t.`rate` / 100)) as whole_with_taxes, p.`price` * (1 + (t.`rate` / 100)) as price_with_taxes, sp.`price` as sp_price, sp.`price` * (1 + (t.`rate` / 100)) as sp_price_wt, sp.reduction ';
        }

        if (isset($conf['filter_stock']) && $conf['filter_stock']) {
            $sql .= ', SUM(sa.quantity) as quant ';
        }

        if (isset($conf['filter_weight']) && $conf['filter_weight']) {
            $sql .= ', weight ';
        }

        $sql .= 'FROM `'._DB_PREFIX_.'product` p
                    LEFT JOIN `'._DB_PREFIX_.'product_lang` pl ON (p.`id_product` = pl.`id_product` '.Shop::addSqlRestrictionOnLang('pl').') ';

        if ($categories || (Configuration::get('HIDEPRODUCT_USE_EXCLUSION') && $conf['categories_excluded'])) {
            $sql .= ' LEFT JOIN `'._DB_PREFIX_.'category_product` cp ON p.`id_product` = cp.`id_product` ';
        }

        if (isset($conf['filter_prices']) && $conf['filter_prices']) {
            $sql .= ' LEFT JOIN `'._DB_PREFIX_.'tax_rules_group` trg ON p.`id_tax_rules_group` = trg.`id_tax_rules_group`
                    LEFT JOIN `'._DB_PREFIX_.'tax_rule` tr ON trg.`id_tax_rules_group` = tr.`id_tax_rules_group`
                    LEFT JOIN `'._DB_PREFIX_.'tax` t ON tr.`id_tax` = tr.`id_tax` ';

            $sql .= ' LEFT JOIN `'._DB_PREFIX_.'specific_price` sp ON p.`id_product` = sp.`id_product` AND (sp.reduction > 0 or sp.price > -1) ';         
        }

        if ((isset($conf['filter_stock']) && $conf['filter_stock']) || $conf['hide_deny_oos']) {
            $sql .= ' INNER JOIN `'._DB_PREFIX_.'stock_available` sa ON p.id_product = sa.id_product AND (sa.id_shop = '.$id_shop.' OR sa.id_shop = 0)';
        }

        if ($conf['hide_deny_oos']) {
            if (Configuration::get('PS_ORDER_OUT_OF_STOCK') == 1) {
                $sql .= ' AND sa.`out_of_stock` = 0 ';
            } else {
                $sql .= ' AND sa.`out_of_stock` <> 1 ';
            }
        }

        if ($conf['cat_default']) {
            $sql .= ' WHERE pl.`id_lang` = '.(int)$id_lang.
                    ($manufacturers ? ' AND p.`id_manufacturer` IN ('.$manufacturers.')' : '').
                    ($suppliers ? ' AND p.`id_supplier` IN ('.$suppliers.')' : '').
                    ($categories ? ' AND p.`id_category_default` IN ('.$categories.')' : '').
                    ($products ? ' AND p.`id_product` IN ('.$products.')' : '');
        } else {
            $sql .= ' WHERE pl.`id_lang` = '.(int)$id_lang.
                    ($manufacturers ? ' AND p.`id_manufacturer` IN ('.$manufacturers.')' : '').
                    ($suppliers ? ' AND p.`id_supplier` IN ('.$suppliers.')' : '').
                    ($categories ? ' AND cp.`id_category` IN ('.$categories.')' : '').
                    ($products ? ' AND p.`id_product` IN ('.$products.')' : '');
        }

        if (Configuration::get('HIDEPRODUCT_USE_EXCLUSION')) {
            if ($conf['categories_excluded']) {
                $categories_excl = implode(',', explode(';', $conf['categories_excluded']));
                $sql .= ' AND cp.`id_category` NOT IN ('.$categories_excl.') ';
            }

            if ($conf['manufacturers_excluded']) {
                $manuf_excl = implode(',', explode(';', $conf['manufacturers_excluded']));
                $sql .= ' AND p.`id_manufacturer` NOT IN ('.$manuf_excl.') ';
            }
        }

        /* no discount or discount and no image or image filters */
 /*       if (isset($conf['hide_no_discount']) && $conf['hide_no_discount']) {
            if (isset($conf['hide_no_image']) && $conf['hide_no_image']) {
                $sql .= ' AND p.id_product NOT IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp, `'._DB_PREFIX_.'image_shop` i WHERE i.id_product = sp.id_product)';
            } else if (isset($conf['hide_image']) && $conf['hide_image']) {
                $sql .= ' AND p.id_product NOT IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp WHERE sp.id_product NOT IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i) )';
            } else {
                $sql .= ' AND p.id_product NOT IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp)';
            }
        } else if (isset($conf['hide_discount']) && $conf['hide_discount']) {
            if (isset($conf['hide_image']) && $conf['hide_image']) {
                $sql .= '  AND (p.id_product IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp) OR p.id_product IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i) )';
            } else if (isset($conf['hide_no_image']) && $conf['hide_no_image']) {
                $sql .= ' AND p.id_product IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp WHERE sp.id_product NOT IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i) )';
            } else {
                $sql .= ' AND p.id_product IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp)';
            }
        } else if (isset($conf['hide_image']) && $conf['hide_image']) {
            $sql .= ' AND p.id_product IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i)';
        } else if (isset($conf['hide_no_image']) && $conf['hide_no_image']) {
            $sql .= ' AND p.id_product NOT IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i)';
        }

        if (isset($conf['filter_weight']) && $conf['filter_weight']) {
            $sql .= ' AND ( p.`weight` >= '.$conf['min_weight'].' AND p.`weight` <= '.$conf['max_weight'].' )';
        }

        if (isset($conf['features']) && $conf['features']) {
            $array_features = json_decode($conf['features'], true);
            //$features = implode(',', array_keys($array_features));
            //$feature_values = implode(',', $array_features);
            //$sql .= ' AND (fp.id_feature_value IN ('.$feature_values.') AND fp.id_feature IN ('.$features.')) ';
            foreach ($array_features as $key => $fv) {
                $fv = str_replace(';',',', $fv);
                
                $sql .= ' AND p.id_product in
                            (SELECT fp.id_product
                            FROM `'._DB_PREFIX_.'feature_product` fp
                            LEFT JOIN `'._DB_PREFIX_.'feature_value` fv ON fv.id_feature_value = fp.id_feature_value
                            WHERE fv.id_feature_value IN ('.pSQL($fv).') AND fv.id_feature = '.pSQL($key).') ';
            }
        }

        if (isset($conf['attributes']) && $conf['attributes']) {
            $array_attributes = json_decode($conf['attributes'], true);
            //$attributes = implode(',', array_keys($array_attributes));
            //$attribute_values = implode(',', $array_attributes);
            //$sql .= ' AND (fp.id_feature_value IN ('.$feature_values.') AND fp.id_feature IN ('.$features.')) ';
            foreach ($array_attributes as $key => $av) {
                $sql .= ' AND p.id_product in
                            (SELECT pa.id_product
                            FROM `'._DB_PREFIX_.'attribute_group` ag
                            LEFT JOIN `'._DB_PREFIX_.'attribute` a ON ag.id_attribute_group = a.id_attribute_group
                            LEFT JOIN `'._DB_PREFIX_.'product_attribute_combination` pac ON pac.id_attribute = a.id_attribute
                            LEFT JOIN `'._DB_PREFIX_.'product_attribute` pa ON pac.id_product_attribute = pa.id_product_attribute
                            WHERE a.id_attribute = '.pSQL($av).' AND a.id_attribute_group = '.pSQL($key).') ';
            }
        }

        if (isset($conf['filter_prices']) && $conf['filter_prices']) {
            $sql .= ' AND sp.id_currency IN (0, '.$context->currency->id.') AND sp.id_country IN (0, '.$id_country.') AND sp.id_shop = '.$id_shop;
        }

        if ($conf['days_from'] > 0) {
            $sql .= ' AND p.date_add < DATE_SUB(NOW(), INTERVAL '.$conf['days_from'].' DAY) AND NOW() ';
        }

        $sql .= ' GROUP BY p.id_product';

        if (isset($conf['filter_stock']) && $conf['filter_stock']) {
            $sql .= ' having quant >= '.$conf['min_stock'].' AND quant <= '.$conf['max_stock'];
        }

        /* price alias with HAVING after the group by */
 /*       if (isset($conf['filter_prices']) && $conf['filter_prices']) {
            if ($conf['threshold_price'] == 0) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( p.`wholesale_price` >= '.$conf['threshold_min_price'].' AND p.`wholesale_price` <= '.$conf['threshold_max_price'].' )';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having p.`wholesale_price` >= '.$conf['threshold_min_price'];
                } else {
                    $sql .= ' having p.`wholesale_price` <= '.$conf['threshold_max_price'];
                }
            }

            if ($conf['threshold_price'] == 1) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( p.`price` >= '.$conf['threshold_min_price'].' AND p.`price` <= '.$conf['threshold_max_price'].' ) OR ( sp_price >= '.$conf['threshold_min_price'].' AND `sp_price` <= '.$conf['threshold_max_price'].' AND sp_price > -1 ) OR (p.`price` / sp.reduction >= '.$conf['threshold_min_price'].' AND p.`price` / sp.reduction <= '.$conf['threshold_max_price'].')';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having p.`price` >= '.$conf['threshold_min_price'].' OR sp_price >= '.$conf['threshold_min_price'].' AND sp_price > -1 ';
                } else {
                    $sql .= ' having p.`price` <= '.$conf['threshold_max_price'].' OR sp_price <= '.$conf['threshold_max_price'].' AND sp_price > -1 ';
                }
            }

            if ($conf['threshold_price'] == 2) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( whole_with_taxes >= '.$conf['threshold_min_price'].' AND whole_with_taxes <= '.$conf['threshold_max_price'].' )';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having whole_with_taxes >= '.$conf['threshold_min_price'];
                } else {
                    $sql .= ' having whole_with_taxes <= '.$conf['threshold_max_price'];
                }
            }

            if ($conf['threshold_price'] == 3) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( price_with_taxes >= '.$conf['threshold_min_price'].' AND price_with_taxes <= '.$conf['threshold_max_price'].' ) OR ( sp_price_wt >= '.$conf['threshold_min_price'].' AND sp_price_wt <= '.$conf['threshold_max_price'].' AND sp_price_wt > -1 ) OR (price_with_taxes / sp.reduction >= '.$conf['threshold_min_price'].' AND price_with_taxes / sp.reduction <= '.$conf['threshold_max_price'].')';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having p.`price` >= '.$conf['threshold_min_price'].' OR sp_price_wt >= '.$conf['threshold_min_price'].' AND price_with_taxes / sp.reduction >= '.$conf['threshold_min_price'].' AND sp_price_wt > -1';
                } else {
                    $sql .= ' having p.`price` <= '.$conf['threshold_max_price'].' OR sp_price_wt <= '.$conf['threshold_max_price']. ' AND price_with_taxes / sp.reduction <= '.$conf['threshold_max_price'].' AND sp_price_wt > -1';
                }
            }
        }

        if (method_exists(Db::getInstance(), 'executeshideproduct')) {
            $rq = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeshideproduct($sql, true, true);
        } else {
            $rq = DbCore::getInstance()->executes($sql, true, true);            
        }

        return ($rq);
    }*/

    public static function getProductsLite($id_lang, $categories = false, $manufacturers = false, $suppliers = false, $products = false, $conf = false)
    {
        $context = Context::getContext();
        $id_shop = $context->shop->id;

        $sql = 'SELECT p.`id_product`, CONCAT(p.`reference`, " - ", pl.`name`) as name ';

        if (isset($conf['filter_prices']) && $conf['filter_prices']) {
            $sql .= ', p.`price` + pa.unit_price_impact, p.`wholesale_price`, p.`wholesale_price` * (1 + (t.`rate` / 100)) as whole_with_taxes, (p.`price` + pa.unit_price_impact) * (1 + (t.`rate` / 100)) as price_with_taxes ';
        }

        if (isset($conf['filter_stock']) && $conf['filter_stock']) {
            $sql .= ', SUM(sa.quantity) as quant ';
        }

        if (isset($conf['filter_weight']) && $conf['filter_weight']) {
            $sql .= ', weight ';
        }

        $sql .= 'FROM `'._DB_PREFIX_.'product` p
                    LEFT JOIN `'._DB_PREFIX_.'product_lang` pl ON (p.`id_product` = pl.`id_product` '.Shop::addSqlRestrictionOnLang('pl').') ';

        $sql .= ' LEFT JOIN `'._DB_PREFIX_.'product_attribute` pa ON pa.id_product = p.id_product ';

        if ($categories || (Configuration::get('HIDEPRODUCT_USE_EXCLUSION') && $conf['categories_excluded'])) {
            $sql .= ' LEFT JOIN `'._DB_PREFIX_.'category_product` cp ON p.`id_product` = cp.`id_product` ';
        }

        if (isset($conf['filter_prices']) && $conf['filter_prices']) {
            $sql .= ' LEFT JOIN `'._DB_PREFIX_.'tax_rules_group` trg ON p.`id_tax_rules_group` = trg.`id_tax_rules_group`
                    LEFT JOIN `'._DB_PREFIX_.'tax_rule` tr ON trg.`id_tax_rules_group` = tr.`id_tax_rules_group`
                    LEFT JOIN `'._DB_PREFIX_.'tax` t ON tr.`id_tax` = tr.`id_tax` ';
        }

        if ((isset($conf['filter_stock']) && $conf['filter_stock']) || $conf['hide_deny_oos']) {
            $sql .= ' INNER JOIN `'._DB_PREFIX_.'stock_available` sa ON p.id_product = sa.id_product AND (sa.id_shop = '.$id_shop.' OR sa.id_shop = 0)';
        }

        if ($conf['hide_deny_oos']) {
            if (Configuration::get('PS_ORDER_OUT_OF_STOCK') == 1) {
                $sql .= ' AND sa.`out_of_stock` = 0 ';
            } else {
                $sql .= ' AND sa.`out_of_stock` <> 1 ';
            }
        }

        if ($conf['cat_default']) {
            $sql .= ' WHERE pl.`id_lang` = '.(int)$id_lang.
                    ($manufacturers ? ' AND p.`id_manufacturer` IN ('.$manufacturers.')' : '').
                    ($suppliers ? ' AND p.`id_supplier` IN ('.$suppliers.')' : '').
                    ($categories ? ' AND p.`id_category_default` IN ('.$categories.')' : '').
                    ($products ? ' AND p.`id_product` IN ('.$products.')' : '');
        } else {
            $sql .= ' WHERE pl.`id_lang` = '.(int)$id_lang.
                    ($manufacturers ? ' AND p.`id_manufacturer` IN ('.$manufacturers.')' : '').
                    ($suppliers ? ' AND p.`id_supplier` IN ('.$suppliers.')' : '').
                    ($categories ? ' AND cp.`id_category` IN ('.$categories.')' : '').
                    ($products ? ' AND p.`id_product` IN ('.$products.')' : '');
        }

        if (Configuration::get('HIDEPRODUCT_USE_EXCLUSION')) {
            if ($conf['categories_excluded']) {
                $categories_excl = implode(',', explode(';', $conf['categories_excluded']));
                $sql .= ' AND cp.`id_category` NOT IN ('.$categories_excl.') ';
            }

            if ($conf['manufacturers_excluded']) {
                $manuf_excl = implode(',', explode(';', $conf['manufacturers_excluded']));
                $sql .= ' AND p.`id_manufacturer` NOT IN ('.$manuf_excl.') ';
            }
        }

        /* no discount or discount and no image or image filters */
        if (isset($conf['hide_no_discount']) && $conf['hide_no_discount']) {
            if (isset($conf['hide_no_image']) && $conf['hide_no_image']) {
                $sql .= ' AND p.id_product NOT IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp, `'._DB_PREFIX_.'image_shop` i WHERE i.id_product = sp.id_product)';
            } else if (isset($conf['hide_image']) && $conf['hide_image']) {
                $sql .= ' AND p.id_product NOT IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp WHERE sp.id_product NOT IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i) )';
            } else {
                $sql .= ' AND p.id_product NOT IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp)';
            }
        } else if (isset($conf['hide_discount']) && $conf['hide_discount']) {
            if (isset($conf['hide_image']) && $conf['hide_image']) {
                $sql .= '  AND (p.id_product IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp) OR p.id_product IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i) )';
            } else if (isset($conf['hide_no_image']) && $conf['hide_no_image']) {
                $sql .= ' AND p.id_product IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp WHERE sp.id_product NOT IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i) )';
            } else {
                $sql .= ' AND p.id_product IN (SELECT sp.id_product FROM `'._DB_PREFIX_.'specific_price` sp)';
            }
        } else if (isset($conf['hide_image']) && $conf['hide_image']) {
            $sql .= ' AND p.id_product IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i)';
        } else if (isset($conf['hide_no_image']) && $conf['hide_no_image']) {
            $sql .= ' AND p.id_product NOT IN (SELECT i.id_product FROM `'._DB_PREFIX_.'image_shop` i)';
        }

        if (isset($conf['filter_weight']) && $conf['filter_weight']) {
            $sql .= ' AND ( p.`weight` >= '.$conf['min_weight'].' AND p.`weight` <= '.$conf['max_weight'].' )';
        }

        if (isset($conf['features']) && $conf['features']) {
            $array_features = json_decode($conf['features'], true);
            //$features = implode(',', array_keys($array_features));
            //$feature_values = implode(',', $array_features);
            //$sql .= ' AND (fp.id_feature_value IN ('.$feature_values.') AND fp.id_feature IN ('.$features.')) ';
            foreach ($array_features as $key => $fv) {
                $fv = str_replace(';',',', $fv);
                
                $sql .= ' AND p.id_product in
                            (SELECT fp.id_product
                            FROM `'._DB_PREFIX_.'feature_product` fp
                            LEFT JOIN `'._DB_PREFIX_.'feature_value` fv ON fv.id_feature_value = fp.id_feature_value
                            WHERE fv.id_feature_value IN ('.pSQL($fv).') AND fv.id_feature = '.pSQL($key).') ';
            }
        }

        if (isset($conf['attributes']) && $conf['attributes']) {
            $array_attributes = json_decode($conf['attributes'], true);
            //$attributes = implode(',', array_keys($array_attributes));
            //$attribute_values = implode(',', $array_attributes);
            //$sql .= ' AND (fp.id_feature_value IN ('.$feature_values.') AND fp.id_feature IN ('.$features.')) ';
            foreach ($array_attributes as $key => $av) {
                $sql .= ' AND p.id_product in
                            (SELECT pa.id_product
                            FROM `'._DB_PREFIX_.'attribute_group` ag
                            LEFT JOIN `'._DB_PREFIX_.'attribute` a ON ag.id_attribute_group = a.id_attribute_group
                            LEFT JOIN `'._DB_PREFIX_.'product_attribute_combination` pac ON pac.id_attribute = a.id_attribute
                            LEFT JOIN `'._DB_PREFIX_.'product_attribute` pa ON pac.id_product_attribute = pa.id_product_attribute
                            WHERE a.id_attribute = '.pSQL($av).' AND a.id_attribute_group = '.pSQL($key).') ';
            }
        }

        if ($conf['days_from'] > 0) {
            $sql .= ' AND p.date_add < DATE_SUB(NOW(), INTERVAL '.$conf['days_from'].' DAY) AND NOW() ';
        }

        $sql .= ' GROUP BY p.id_product';

        if (isset($conf['filter_stock']) && $conf['filter_stock']) {
            $sql .= ' having quant >= '.$conf['min_stock'].' AND quant <= '.$conf['max_stock'];
        }

        /* price alias with HAVING after the group by */
        if (isset($conf['filter_prices']) && $conf['filter_prices']) {
            if ($conf['threshold_price'] == 0) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( p.`wholesale_price` >= '.$conf['threshold_min_price'].' AND p.`wholesale_price` <= '.$conf['threshold_max_price'].' )';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having p.`wholesale_price` >= '.$conf['threshold_min_price'];
                } else {
                    $sql .= ' having p.`wholesale_price` <= '.$conf['threshold_max_price'];
                }
            }

            if ($conf['threshold_price'] == 1) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( p.`price` >= '.$conf['threshold_min_price'].' AND p.`price` <= '.$conf['threshold_max_price'].' )';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having p.`price` >= '.$conf['threshold_min_price'];
                } else {
                    $sql .= ' having p.`price` <= '.$conf['threshold_max_price'];
                }
            }

            if ($conf['threshold_price'] == 2) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( whole_with_taxes >= '.$conf['threshold_min_price'].' AND whole_with_taxes <= '.$conf['threshold_max_price'].' )';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having whole_with_taxes >= '.$conf['threshold_min_price'];
                } else {
                    $sql .= ' having whole_with_taxes <= '.$conf['threshold_max_price'];
                }
            }

            if ($conf['threshold_price'] == 3) {
                if (($conf['threshold_max_price'] == 0 && $conf['threshold_min_price'] == 0) || ($conf['threshold_max_price'] > 0 && $conf['threshold_min_price'] > 0)) {
                    $sql .= ' having ( price_with_taxes >= '.$conf['threshold_min_price'].' AND price_with_taxes <= '.$conf['threshold_max_price'].' )';
                } else if ($conf['threshold_max_price'] == 0) {
                    $sql .= ' having price_with_taxes >= '.$conf['threshold_min_price'];
                } else {
                    $sql .= ' having price_with_taxes <= '.$conf['threshold_max_price'];
                }
            }
        }
        $rq = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeshideproduct($sql, true, true);
        return ($rq);
    }   

    public static function getIdProducts($conf, $id_category = 0)
    {
        $prods = array();

        /*if (!$conf['hide_discount'] && !$conf['hide_image'] && !$conf['hide_no_discount'] && !$conf['hide_no_image'] && $conf['products'] == '' && $conf['manufacturers'] == '' && $conf['categories'] == '' && $conf['suppliers'] == '' && $conf['attributes'] == '' && $conf['features'] == '' && !$conf['filter_stock'] && !$conf['filter_weight'] && !$conf['filter_prices']) {
            return -1;
        }*/

        $categories = false;
        $manufacturers = false;
        $suppliers = false;
        $products = false;

        if ($conf['products']) {
            $products = implode(',', explode(";", $conf['products']));
        }

        if ($conf['categories'] != '') {
            if (version_compare(_PS_VERSION_, '1.6', '>=')) {
                $categories = implode(',', json_decode($conf['categories']));
            } else {
                $categories = implode(',', explode(';', $conf['categories']));
            }
        } else {
            $categories = $id_category;
        }

        if ($conf['manufacturers'] != '') {
            $manufacturers = implode(',', explode(";", $conf['manufacturers']));
        }

        if ($conf['suppliers']) {
            $suppliers = implode(',', explode(";", $conf['suppliers']));
        }

        $prods = HideProductConfiguration::getProductsLite(Context::getContext()->language->id, $categories, $manufacturers, $suppliers, $products, $conf);

        if (Configuration::get('HIDEPRODUCT_USE_EXCLUSION')) {
            $prods = HideProductConfiguration::removeExcludedProducts($prods, $conf);
        }

        if (!empty($prods)) {
            return implode(',', array_map('intval', array_column($prods, 'id_product')));
        }
        return array();
    }

    public static function removeExcludedProducts($prods = false, $conf = false)
    {
        if (isset($conf['products_excluded']) && !empty($conf['products_excluded'])) {
            if (!empty($prods)) {
                $prods_excl = explode(';', $conf['products_excluded']);
                foreach ($prods as $key => $prod) {
                    if (in_array($prod['id_product'], $prods_excl)) {
                        unset($prods[$key]);
                    }
                }
            }
        }

        if (!empty($prods)) {
            return $prods;
        }
        return array();
    }

    public static function returnSQLModified($sql, $mf = false, $cat = false)
    {
        if ($sql instanceof DbQuery) {
            $sql = $sql->build();
        }

        if (isset($_SERVER['REQUEST_URI'])) {
            $url_name = $_SERVER['REQUEST_URI'];
        } else {
            $url_name = "";
        }

        if (strpos($url_name, 'Admin') !== false || strpos($url_name, 'fabfacebookpixel') !== false || strpos($url_name, 'massactions') !== false || strpos($url_name, 'dualpricedisplay') !== false || strpos($url_name, 'MassEditProduct') !== false || strpos($url_name, 'generatorcombination') !== false || strpos($url_name, 'quickupdate') !== false || strpos($url_name, '/pigui/index') !== false || strpos($url_name, 'Fastbay1') !== false || strpos($url_name, 'fastbay1') !== false || strpos($url_name, 'AdminCodebar') !== false || strpos($url_name, 'AdminTPVTienda') !== false || strpos($url_name, 'AdminSOP') !== false || strpos($url_name, 'statsbestproducts') !== false || strpos($url_name, '/api') !== false || strpos($url_name, 'fs2ps') !== false || strpos($url_name, 'simpleimportproduct') !== false) {
            return $sql;
        }
        $cname = "";
        $context = Context::getContext();
        if ($context->controller) {
            if (isset($context->controller) && in_array($context->controller->controller_type, array('admin'))) {
                return $sql;
            }

            $cname = Tools::getValue('controller');

            if (strpos($cname, 'product') !== false || strpos($cname, 'bestsales') !== false || strpos($cname, 'authentication') !== false || strpos($cname, 'pagenotfound') !== false || strpos($cname, 'popup') !== false || strpos($cname, 'actions') !== false || strpos($cname, 'account') !== false || strpos($cname, 'order-follow') !== false || strpos($cname, 'order-return') !== false || strpos($cname, 'order-confirmation') !== false || strpos($cname, 'order-detail') !== false || strpos($cname, 'my-account') !== false) {
                return $sql;
            }
        }

        if (isset($context->language) && !empty($context->language)) {
            $id_lang = $context->language->id;
        } else {
            $id_lang = 1;
        }

        if (isset($context->shop) && !empty($context->shop)) {
            $id_shop = $context->shop->id;
        } else {
            $id_shop = 1;
        }

        if (isset($context->currency) && !empty($context->currency)) {
            $id_currency = $context->currency->id;
        } else {
            $id_currency = 0;
        }

        if (isset($context->customer) && !empty($context->customer)) {
            $id_customer = $context->customer->id;
        } else {
            $id_customer = 0;
        }

        $id_country = 0;
        $id_state = 0;

        if (isset($context->cart) && !empty($context->cart)) {
            $id_address_delivery = $context->cart->id_address_delivery;
            $address = new Address($id_address_delivery);
            $id_country = $address->id_country;

            if ($id_country == 0) {
                $id_country = $context->country->id;
            }

            $id_state = $address->id_state;
        }

        $id_zone = 0;
        if ($id_state > 0) {
            $id_zone = State::getIdZone($id_state);
        } else if ($id_country != null && $id_country > 0) {
            $id_zone = Country::getIdZone($id_country);
        }



        $id_category = 0;
        if ($cname == 'category') {
            $id_category = Tools::getValue('id_category');
        }

        if ($mf) {
            $tableNames = array('/\b'._DB_PREFIX_.'manufacturer_shop\b/i',
                            '/\b`'._DB_PREFIX_.'manufacturer_shop`\b/i',
                            '/\b'._DB_PREFIX_.'manufacturer_shop\)/i',
                            '/\b'._DB_PREFIX_.'manufacturer\b/i',
                            '/\b`'._DB_PREFIX_.'manufacturer`\b/i',
                            '/\b'._DB_PREFIX_.'manufacturer\)/i'
                        );

            $tableNamesDest = array(_DB_PREFIX_.'manufacturer_shop_hide',
                            _DB_PREFIX_.'manufacturer_shop_hide`',
                            _DB_PREFIX_.'manufacturer_shop_hide)',
                            _DB_PREFIX_.'manufacturer_hide',
                            _DB_PREFIX_.'manufacturer_hide`',
                            _DB_PREFIX_.'manufacturer_hide)'
                        );
        } else if ($cat == 'iqit') {
            $tableNames = array(_DB_PREFIX_.'iqitmegamenu_tabs');

            $tableNamesDest = array(_DB_PREFIX_.'iqitmegamenu_tabs_hide');
        } else if ($cat == 'category') {
            $tableNames = array('/\b'._DB_PREFIX_.'category_shop\b/i',
                            '/\b`'._DB_PREFIX_.'category_shop`\b/i',
                            '/\b'._DB_PREFIX_.'category_shop\)/i',
                            '/\b'._DB_PREFIX_.'category\b/i',
                            '/\b`'._DB_PREFIX_.'category`\b/i',
                            '/\b'._DB_PREFIX_.'category\)/i'
                        );

            $tableNamesDest = array(_DB_PREFIX_.'category_shop_hide',
                            _DB_PREFIX_.'category_shop_hide`',
                            _DB_PREFIX_.'category_shop_hide)',
                            _DB_PREFIX_.'category_hide',
                            _DB_PREFIX_.'category_hide`',
                            _DB_PREFIX_.'category_hide)'
                        );
        } else {
            $tableNames = array('/\b'._DB_PREFIX_.'product_shop\b/i',
                                '/\b`'._DB_PREFIX_.'product_shop`\b/i',
                                '/\b'._DB_PREFIX_.'product_shop\)/i',
                                '/\b'._DB_PREFIX_.'product_shop as a\b/i',
                                '/\b`'._DB_PREFIX_.'product_shop` as a\b/i',
                                '/\b'._DB_PREFIX_.'product_shop as a\)/i',
                                '/\b'._DB_PREFIX_.'product\b/i',
                                '/\b`'._DB_PREFIX_.'product`\b/i',
                                '/\b'._DB_PREFIX_.'product\)/i'
                            );

            $tableNamesDest = array(_DB_PREFIX_.'product_shop_hide',
                                    _DB_PREFIX_.'product_shop_hide`',
                                    _DB_PREFIX_.'product_shop_hide)',
                                    _DB_PREFIX_.'product_shop_hide as b',
                                    _DB_PREFIX_.'product_shop_hide` as b',
                                    _DB_PREFIX_.'product_shop_hide as b)',
                                    _DB_PREFIX_.'product_hide',
                                    _DB_PREFIX_.'product_hide`',
                                    _DB_PREFIX_.'product_hide)'
                            );
        }

        $cont = 0;

        if ($cat == 'iqit') {
            $sqlReplace = str_replace(_DB_PREFIX_.'iqitmegamenu_tabs', _DB_PREFIX_.'iqitmegamenu_tabs_hide', $sql);
            $sqlReplace = str_replace(_DB_PREFIX_.'iqitmegamenu_tabs_hide_lang', _DB_PREFIX_.'iqitmegamenu_tabs_lang', $sqlReplace);
            $sqlReplace = str_replace(_DB_PREFIX_.'iqitmegamenu_tabs_hide_shop', _DB_PREFIX_.'iqitmegamenu_tabs_shop', $sqlReplace);
        } else {
            $sqlReplace = preg_replace($tableNames, $tableNamesDest, $sql, -1, $cont);
        }

        if (!$mf && !$cat) {
            $cache_key = 'Hideproduct::returnSQLModified_'.(int)$id_shop.'_'.(int)$id_customer.'_'.$id_country.'_'.$id_state.'_'.$id_zone.'_'.$id_currency.'_'.(int)$id_lang;
            if (Cache::isStored($cache_key)) {
                return $sqlReplace;
            }
        }
        $ret = false;
        if (strcmp($sql, $sqlReplace) !== 0) {
            if (!$mf && !$cat) {
                if (strcmp($sql, $sqlReplace) !== 0) {
                    $configs = HideProductConfiguration::getConfigs();

                    if (!empty($configs)) {
                        $idProducts = array();
                        foreach ($configs as $conf) {
                            $idProducts[] = HideProductConfiguration::getIdProducts($conf);
                        }
                        // remove empty values
                        $idProducts = array_filter($idProducts);
                        if (!empty($idProducts)) {
                            $id_cart = Context::getContext()->cart->id;
                            $products_in_cart = HideProductConfiguration::getProductsFromIdCart($id_cart);

                            foreach ($products_in_cart as $p) {
                                if (in_array($p['id_product'], $idProducts)) {
                                    $cart = new Cart($id_cart);
                                    if (isset($p['id_customization'])) {
                                        $id_customization = $p['id_customization'];
                                    } else {
                                        $id_customization = 0;
                                    }
                                    HideProductConfiguration::deleteProd($p['id_product'], $p['id_product_attribute'], $id_cart, $id_customization);
                                }
                            }
                            $idProductsStr = "";
                            if (!empty($idProducts)) {
                                $ret = false;
                                $idProductsStr = implode(',', $idProducts);

                                if ($idProductsStr != '') {
                                    if ($cname == "search") {
                                        HideProductConfiguration::createAndReplaceSearch($idProductsStr);
                                    } else {
                                        HideProductConfiguration::createAndReplace($idProductsStr);
                                    }
                                    Cache::store($cache_key, $sqlReplace);
                                    return $sqlReplace;
                                }   
                            }
                        }
                    }
                }
            } else {
                $sqlReplace_result = $sql;
                $numTables = $cont;
                if ($cont > 1) {
                    do {
                        $sqlReplace_result = preg_replace_callback($tableNames, function($match) use($cont) { return (($match[0].'_hide_'.$cont)); }, $sqlReplace_result, 1);
                        $cont--;
                    } while ($cont > 0);
                    
                    $sqlReplace = $sqlReplace_result;
                }   

                if ($mf) {
                    if (isset(self::$_cacheMf) && self::$_cacheMf) {
                        //return $sqlReplace;
                    }
                    $idManufacturers = implode(',', HideProductConfiguration::getIdManufacturers());
                    if (!empty($idManufacturers)) {
                        $ret = HideProductConfiguration::createAndReplaceMf($idManufacturers, $numTables);
                        if ($ret) {
                            return $sqlReplace;
                        }
                    }
                } else if ($cat == 'category' || $cat == 'iqit') {
                    
                    if (isset(self::$_cacheCat) && self::$_cacheCat) {
                       // return $sqlReplace;
                    }
                    $idCategories = implode(',', HideProductConfiguration::getIdCategories());
                    if (!empty($idCategories)) {
                        HideProductConfiguration::createAndReplaceCat($idCategories, $numTables, $cat);
                        return $sqlReplace;
                    }
                }
            }
        }
        return $sql;
    }

    public static function deleteProd($id_product, $id_product_attribute, $id_cart, $id_customization = 0)
    {
        $result = Db::getInstance()->execute('
            DELETE FROM `' . _DB_PREFIX_ . 'cart_product`
            WHERE `id_product` = ' . (int) $id_product . '
            AND `id_customization` = ' . (int) $id_customization .
                (null !== $id_product_attribute ? ' AND `id_product_attribute` = ' . (int) $id_product_attribute : '') . '
            AND `id_cart` = ' . (int) $this->id);
    }

    public static function getProductsFromIdCart($id_cart = 0, $id_product = 0)
    {
        if ($id_cart > 0) {
            $sql =
                'SELECT cp.*, p.`id_supplier`, p.`id_manufacturer` FROM `'._DB_PREFIX_.'cart_product` cp LEFT JOIN `'._DB_PREFIX_.'product` p ON cp.`id_product` = p.`id_product` WHERE id_cart = '.(int)$id_cart;

            if ($id_product > 0) {
                $sql .= ' AND cp.id_product = '.$id_product;
            }

            if (method_exists(Db::getInstance(), 'executeshideproduct')) {
                return Db::getInstance()->executeshideproduct($sql);
            } else {
                return DbCore::getInstance()->executes($sql);
            }
        }
        return array();
    }

    public static function getAllHiddenIDs()
    {
        $configs = HideProductConfiguration::getConfigs();

        if (!empty($configs)) {
            $idProducts = array();
            foreach ($configs as $conf) {
                $idProducts[] = HideProductConfiguration::getIdProducts($conf);
            }
            if (!empty($idProducts)) {
                return implode(",", $idProducts);
            }
        }
        return false;
    }

    public static function createAndReplaceCat($idCategories, $numTables, $cat)
    {
        if ($numTables > 1) {
            if ($cat == 'category') {
                do {         
                    $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'category_shop_hide_'.bqSQL($numTables).'` LIKE `'._DB_PREFIX_.'category_shop`;'; // CREATE  TABLE with schema empty
                    Db::getInstance()->executehideproduct($sql_create);
                    $sql_create = 'CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'category_hide_'.bqSQL($numTables).'` LIKE `'._DB_PREFIX_.'category`;'; // CREATE  TABLE with schema empty
                    Db::getInstance()->executehideproduct($sql_create);

                    $sql_create = ' INSERT INTO `'._DB_PREFIX_.'category_shop_hide_'.bqSQL($numTables).'` SELECT * FROM `'._DB_PREFIX_.'category_shop` where id_category NOT IN ('.pSQL($idCategories).');';
                    Db::getInstance()->executehideproduct($sql_create);
                    
                    $sql_create = ' INSERT INTO `'._DB_PREFIX_.'category_hide_'.bqSQL($numTables).'` SELECT * FROM `'._DB_PREFIX_.'category` where id_category NOT IN ('.pSQL($idCategories).');';
                    Db::getInstance()->executehideproduct($sql_create);
                    $numTables--;
                } while ($numTables > 0);
            }
        } else {
            if ($cat == 'category') {
                $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'category_shop_hide` LIKE `'._DB_PREFIX_.'category_shop`;'; // CREATE  TABLE with schema empty
                Db::getInstance()->executehideproduct($sql_create);
                
                $sql_create = 'CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'category_hide` LIKE `'._DB_PREFIX_.'category`;'; // CREATE  TABLE with schema empty
                Db::getInstance()->executehideproduct($sql_create);
                
                $sql_create = ' INSERT INTO `'._DB_PREFIX_.'category_shop_hide` SELECT * FROM `'._DB_PREFIX_.'category_shop` where id_category NOT IN ('.pSQL($idCategories).');';
                Db::getInstance()->executehideproduct($sql_create);

                $sql_create = ' INSERT INTO `'._DB_PREFIX_.'category_hide` SELECT * FROM `'._DB_PREFIX_.'category` where id_category NOT IN ('.pSQL($idCategories).');';
                Db::getInstance()->executehideproduct($sql_create);
            } elseif ($cat == 'iqit') {
                $sql_create = 'DROP TABLE IF EXISTS `'._DB_PREFIX_.'iqitmegamenu_tabs_hide`';
                Db::getInstance()->executehideproduct($sql_create);
                
                $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'iqitmegamenu_tabs_hide` LIKE `'._DB_PREFIX_.'iqitmegamenu_tabs`;';
                Db::getInstance()->executehideproduct($sql_create);

                $sql_create = ' INSERT INTO `'._DB_PREFIX_.'iqitmegamenu_tabs_hide` SELECT * FROM `'._DB_PREFIX_.'iqitmegamenu_tabs`';
                Db::getInstance()->executehideproduct($sql_create);

                $array_cats = explode(',', $idCategories);
                foreach ($array_cats as $cat) {
                    $caturl = 'CAT'.$cat;
                    $sql_delete = 'DELETE FROM `'._DB_PREFIX_.'iqitmegamenu_tabs_hide` WHERE `id_url` = "'.$caturl.'"'; 
                    $result = Db::getInstance()->executehideproduct($sql_delete);
                }
            }
        }
        return true;
    }

    public static function createAndReplaceMf($idManufacturers, $numTables)
    {
        if ($numTables > 1) {
            do {
                $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'manufacturer_shop_hide_'.bqSQL($numTables).'` LIKE `'._DB_PREFIX_.'manufacturer_shop`;'; // CREATE  TABLE with schema empty
                Db::getInstance()->executehideproduct($sql_create);

                $sql_create = 'CREATE TEMPORARY TABLE  IF NOT EXISTS `'._DB_PREFIX_.'manufacturer_hide_'.bqSQL($numTables).'` LIKE `'._DB_PREFIX_.'manufacturer`;'; // CREATE  TABLE with schema empty
                Db::getInstance()->executehideproduct($sql_create);

                $sql_create = ' INSERT INTO `'._DB_PREFIX_.'manufacturer_shop_hide_'.bqSQL($numTables).'` SELECT * FROM `'._DB_PREFIX_.'manufacturer_shop` where id_manufacturer NOT IN ('.pSQL($idManufacturers).');';
                Db::getInstance()->executehideproduct($sql_create);

                $sql_create = ' INSERT INTO `'._DB_PREFIX_.'manufacturer_hide_'.bqSQL($numTables).'` SELECT * FROM `'._DB_PREFIX_.'manufacturer` where id_manufacturer NOT IN ('.pSQL($idManufacturers).');';
                Db::getInstance()->executehideproduct($sql_create);
                $numTables--;
            } while ($numTables > 0);
            self::$_cacheMf = true;
        } else {
            if ($idManufacturers != '') {
                $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'manufacturer_shop_hide` LIKE `'._DB_PREFIX_.'manufacturer_shop`;'; // CREATE  TABLE with schema empty
                Db::getInstance()->executehideproduct($sql_create);

                $sql_create = 'CREATE TEMPORARY TABLE  IF NOT EXISTS `'._DB_PREFIX_.'manufacturer_hide` LIKE `'._DB_PREFIX_.'manufacturer`;'; // CREATE  TABLE with schema empty
                Db::getInstance()->executehideproduct($sql_create);
            }

            $sql_create = ' INSERT INTO `'._DB_PREFIX_.'manufacturer_shop_hide` SELECT * FROM `'._DB_PREFIX_.'manufacturer_shop` where id_manufacturer NOT IN ('.pSQL($idManufacturers).');';
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = ' INSERT INTO `'._DB_PREFIX_.'manufacturer_hide` SELECT * FROM `'._DB_PREFIX_.'manufacturer` where id_manufacturer NOT IN ('.pSQL($idManufacturers).');';
            Db::getInstance()->executehideproduct($sql_create);
        }
        return true;
    }

    public static function createAndReplace($idProducts)
    {
        if ($idProducts != -1) {
            $sql_create = ' DROP TEMPORARY TABLE IF EXISTS `'._DB_PREFIX_.'product_shop_hide` ';
            Db::getInstance()->executehideproduct($sql_create);
            $sql_create = ' DROP TEMPORARY TABLE IF EXISTS `'._DB_PREFIX_.'product_hide` ';
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = ' CREATE TEMPORARY TABLE  IF NOT EXISTS `'._DB_PREFIX_.'product_shop_hide` (PRIMARY KEY (`id_product`,`id_shop`),
                  KEY `id_category_default` (`id_category_default`),
                  KEY `date_add` (`date_add`,`active`,`visibility`),
                  KEY `indexed` (`indexed`,`active`,`id_product`)) ENGINE=Memory SELECT * FROM `'._DB_PREFIX_.'product_shop` where 1 = 0;'; // CREATE  TABLE with schema empty
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = 'CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'product_hide`  (PRIMARY KEY (`id_product`),
                  KEY `product_supplier` (`id_supplier`),
                  KEY `product_manufacturer` (`id_manufacturer`,`id_product`),
                  KEY `id_category_default` (`id_category_default`),
                  KEY `indexed` (`indexed`),
                  KEY `date_add` (`date_add`)) ENGINE=Memory SELECT * FROM `'._DB_PREFIX_.'product` where 1 = 0;'; // CREATE  TABLE with schema empty
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = ' INSERT INTO `'._DB_PREFIX_.'product_shop_hide` SELECT * FROM `'._DB_PREFIX_.'product_shop` where id_product NOT IN ('.pSQL($idProducts).'); ';
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = ' INSERT INTO `'._DB_PREFIX_.'product_hide` SELECT * FROM `'._DB_PREFIX_.'product` where id_product NOT IN ('.pSQL($idProducts).'); ';
            Db::getInstance()->executehideproduct($sql_create);
        } else if ($idProducts == -1) {
            $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'product_shop_hide` AS (SELECT * FROM `'._DB_PREFIX_.'product_shop` where 1 = 0);'; // CREATE TEMPORARY TABLE empty
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = 'CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'product_hide` AS (SELECT * FROM `'._DB_PREFIX_.'product` where 1 = 0);'; // CREATE TEMPORARY TABLE with schema empty
            Db::getInstance()->executehideproduct($sql_create);                
        }

        return true;
    }   

    public static function createAndReplaceSearch($idProducts)
    {
        if ($idProducts != -1) {
            $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'product_shop_hide` LIKE `'._DB_PREFIX_.'product_shop`; '; // CREATE TEMPORARY TABLE with schema empty
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'product_hide` LIKE `'._DB_PREFIX_.'product`;'; // CREATE TEMPORARY TABLE with schema empty
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = ' INSERT INTO `'._DB_PREFIX_.'product_shop_hide` SELECT * FROM `'._DB_PREFIX_.'product_shop` where id_product NOT IN ('.pSQL($idProducts).'); ';
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = ' INSERT INTO `'._DB_PREFIX_.'product_hide` SELECT * FROM `'._DB_PREFIX_.'product` where id_product NOT IN ('.pSQL($idProducts).'); ';
            Db::getInstance()->executehideproduct($sql_create);
        } else if ($idProducts == -1) {
            $sql_create = ' CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'product_shop_hide` AS (SELECT * FROM `'._DB_PREFIX_.'product_shop` where 1 = 0);'; // CREATE TEMPORARY TABLE empty
            Db::getInstance()->executehideproduct($sql_create);

            $sql_create = 'CREATE TEMPORARY TABLE IF NOT EXISTS `'._DB_PREFIX_.'product_hide` AS (SELECT * FROM `'._DB_PREFIX_.'product` where 1 = 0);'; // CREATE TEMPORARY TABLE with schema empty
            Db::getInstance()->executehideproduct($sql_create);                
        }

        return true;
    } 

    public static function getAttributeCombinationsById($id_product, $id_product_attribute, $id_lang)
    {
        if (!Combination::isFeatureActive()) {
            return array();
        }
        $sql = 'SELECT pa.*, product_attribute_shop.*, ag.`id_attribute_group`, ag.`is_color_group`, agl.`name` AS group_name, al.`name` AS attribute_name,
                    a.`id_attribute`
                FROM `'._DB_PREFIX_.'product_attribute` pa
                '.Shop::addSqlAssociation('product_attribute', 'pa').'
                LEFT JOIN `'._DB_PREFIX_.'product_attribute_combination` pac ON pac.`id_product_attribute` = pa.`id_product_attribute`
                LEFT JOIN `'._DB_PREFIX_.'attribute` a ON a.`id_attribute` = pac.`id_attribute`
                LEFT JOIN `'._DB_PREFIX_.'attribute_group` ag ON ag.`id_attribute_group` = a.`id_attribute_group`
                LEFT JOIN `'._DB_PREFIX_.'attribute_lang` al ON (a.`id_attribute` = al.`id_attribute` AND al.`id_lang` = '.(int)$id_lang.')
                LEFT JOIN `'._DB_PREFIX_.'attribute_group_lang` agl ON (ag.`id_attribute_group` = agl.`id_attribute_group` AND agl.`id_lang` = '.(int)$id_lang.')
                WHERE pa.`id_product` = '.(int)$id_product.'
                AND pa.`id_product_attribute` = '.(int)$id_product_attribute.'
                GROUP BY pa.`id_product_attribute`, ag.`id_attribute_group`
                ORDER BY pa.`id_product_attribute`';

        if (method_exists(Db::getInstance(), 'executeshideproduct')) {
            $res = Db::getInstance()->executeshideproduct($sql);
        } else {
            $res = DbCore::getInstance()->executes($sql);
        }        

        //Get quantity of each variations
        foreach ($res as $key => $row) {
            $cache_key = $row['id_product'].'_'.$row['id_product_attribute'].'_quantity';

            if (!Cache::isStored($cache_key)) {
                $result = StockAvailable::getQuantityAvailableByProduct($row['id_product'], $row['id_product_attribute']);
                Cache::store(
                    $cache_key,
                    $result
                );
                $res[$key]['quantity'] = $result;
            } else {
                $res[$key]['quantity'] = Cache::retrieve($cache_key);
            }
        }

        return $res;
    }

    protected static function checkExclusions($conf = false, $id_customer = false, $customer_groups = false)
    {
        if ($conf) {
            if ($conf['customers_excluded']) {
                $customers_excl_array = explode(';', $conf['customers_excluded']);
                if (in_array($id_customer, $customers_excl_array)) {
                    return false;
                }
            }
    
            if ($conf['groups_excluded']) {
                $g_excl = explode(';', $conf['groups_excluded']);
                foreach ($customer_groups as $group) {
                    if (in_array($group, $g_excl)) {
                        return false;
                    }
                }
            }
        }
        return true;
    }

    public static function isShowableBySchedule($configuration)
    {
        $schedule = json_decode($configuration['schedule']);
        $dayOfWeek = date('w') - 1;
        if ($dayOfWeek < 0) {
            $dayOfWeek = 6;
        }
        if (is_array($schedule)) {
            if (is_object($schedule[$dayOfWeek]) && $schedule[$dayOfWeek]->isActive === true) {
                if ($schedule[$dayOfWeek]->timeFrom <= date('H:i') && $schedule[$dayOfWeek]->timeTill >= date('H:i')) {
                    return true;
                } else {
                    return false;
                }
            } else {
                return false;
            }
        } else {
            return true;
        }
    }

    public static function getCMS()
    {
        return CMS::listCms(Context::getContext()->language->id, null, true);
    }

    public static function getSuppliers()
    {

        return Supplier::getSuppliers(false, Context::getContext()->language->id, true);
    }

    public static function getManufacturers()
    {

        return Manufacturer::getManufacturers(false, Context::getContext()->language->id, true);
    }

    public static function getProducts()
    {
        return HideProductConfiguration::getProductsLite(Context::getContext()->language->id);
    }

    public static function getCategories()
    {
        return Category::getCategories(Context::getContext()->language->id, false, false, '', 'ORDER BY c.`id_category`');
    }
}