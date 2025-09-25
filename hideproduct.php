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

if (!defined('_CAN_LOAD_FILES_')) {
    exit;
}

include_once(_PS_MODULE_DIR_.'hideproduct/classes/HideproductConfiguration.php');

class Hideproduct extends Module
{
    private $errors = array();
    private $success;

    public function __construct()
    {
        $this->name = 'hideproduct';
        $this->tab = 'front_office_features';
        $this->version = '1.2.6';
        $this->author = 'idnovate';
        $this->author_address = '0xd89bcCAeb29b2E6342a74Bc0e9C82718Ac702160';
        $this->module_key = '72a3821a8e2f705c6911bf3b74817da7';
        $this->addons_id_product = '32668';
        $this->module_path = $this->_path;
        $this->ps_versions_compliancy = ['min' => '1.5', 'max' => _PS_VERSION_];

        parent::__construct();

        $this->displayName = $this->l('Hide Products (by stock, by price, by geolocation, ...)');
        $this->description = $this->l('Hide your catalog products massively with an absolute flexibility and configurable conditions (by price, by stock, by geolocation, by manufacturer, and more....)');

        $this->tabs[] = array(
            'class_name' => 'AdminHideproduct',
            'name' => $this->l('Hide products'),
            'visible' => false
        );

        $this->tabs[] = array(
            'class_name' => 'AdminHideproductManagement',
            'name' => $this->l('Hide products Management'),
            'visible' => false
        );

        /* Backward compatibility */
        if (version_compare(_PS_VERSION_, '1.5', '<')) {
            require(_PS_MODULE_DIR_.$this->name.'/backward_compatibility/backward.php');
        }
    }

    public function copyOverrideFolder()
    {
        if (!is_writable(_PS_MODULE_DIR_.$this->name)) {
            return false;
        }

        $override_folder_name = "override";

        if (version_compare(_PS_VERSION_, '8', '>=')) {
            $version = '8';
        } elseif (version_compare(_PS_VERSION_, '1.7', '>=')) {
            $version = '17';
        } elseif (version_compare(_PS_VERSION_, '1.6', '>=')) {
            $version = '16';
        } else {
            $version = '15';
        }

        $version_override_folder = _PS_MODULE_DIR_.$this->name.'/'.$override_folder_name.'_'.$version;
        $override_folder = _PS_MODULE_DIR_.$this->name.'/'.$override_folder_name;

        if (file_exists($override_folder) && is_dir($override_folder)) {
            $this->recursiveRmdir($override_folder);
        }

        if (is_dir($version_override_folder)) {
            $this->copyDir($version_override_folder, $override_folder);
        }

        return true;
    }

    protected function copyDir($src, $dst)
    {
        if (is_dir($src)) {
            $dir = opendir($src);
            @mkdir($dst);
            while (false !== ($file = readdir($dir))) {
                if (($file != '.') && ($file != '..')) {
                    if (is_dir($src.'/'.$file)) {
                        $this->copyDir($src.'/'.$file, $dst.'/'.$file);
                    } else {
                        copy($src.'/'.$file, $dst.'/'.$file);
                    }
                }
            }
            closedir($dir);
        }
    }

    protected function recursiveRmdir($dir)
    {
        if (is_dir($dir)) {
            $objects = scandir($dir);
            foreach ($objects as $object) {
                if ($object != "." && $object != "..") {
                    if (filetype($dir."/".$object) == "dir") {
                        $this->recursiveRmdir($dir."/".$object);
                    } else {
                        unlink($dir."/".$object);
                    }
                }
            }
            reset($objects);
            rmdir($dir);
        }
    }

    public function reset()
    {
        if (!$this->uninstall(false)) {
            return false;
        }

        if (!$this->install(false)) {
            return false;
        }

        return true;
    }

    public function install()
    {
        $this->copyOverrideFolder();

        return parent::install()
            && $this->initSQL()
            && $this->installTabs();
    }

    public function uninstall()
    {
        return parent::uninstall()
            && $this->uninstallTabs()
            && $this->uninstallSQL();
    }

    private function postValidation()
    {
        $replaced_array = array();
        foreach (Tools::getValue('reduction') as $key => $value) {
            $value = str_replace(',', '.', $value);
            if (is_numeric($value)) {
                $replaced_array[$key] = $value;
            } else {
                $replaced_array[$key] = 0;
                $this->errors[] = $this->l('Please define a correct percentage');
            }
        }

        if (!count($this->errors)) {
            $this->success = true;
        }

        /* clean cache to show all prices properly */
        if (class_exists(Tools::clearCache())) {
            Tools::clearCache();
        }
    }

    public function getContent()
    {
        $warnings_to_show = '';
        if (version_compare(_PS_VERSION_, '1.6', '>=')) {
            if (Configuration::get('PS_DISABLE_NON_NATIVE_MODULE')) {
                $warnings_to_show = $warnings_to_show . $this->displayError($this->l('You have to disable the option Disable non native modules at ADVANCED PARAMETERS - PERFORMANCE'));
            }

            if (Configuration::get('PS_DISABLE_OVERRIDES')) {
                $warnings_to_show = $warnings_to_show . $this->displayError($this->l('You have to disable the option Disable all overrides at ADVANCED PARAMETERS - PERFORMANCE'));
            }
        }

        if (!empty($warnings_to_show)) {
            $this->context->smarty->assign(array(
                'performance_link' => $this->context->link->getAdminLink('AdminPerformance'),
            ));
            return $warnings_to_show . $this->display(__FILE__, 'views/templates/admin/admin_warnings.tpl');
        }

        // check if the tab was not created in the installation
        foreach ($this->tabs as $myTab) {
            $id_tab = Tab::getIdFromClassName($myTab['class_name']);
            if (!$id_tab) {
                $this->addTab($myTab);
            }
        }

        return Tools::redirectAdmin('index.php?controller=' . $this->tabs[0]['class_name'] . '&token=' . Tools::getAdminTokenLite($this->tabs[0]['class_name']));
    }

    public function installTabs()
    {
        if (version_compare(_PS_VERSION_, '1.7.1', '>=')) {
            return true;
        }

        foreach ($this->tabs as $myTab) {
            $this->addTab($myTab);
        }
        return true;
    }

    public function addTab($myTab)
    {
        $id_tab = Tab::getIdFromClassName($myTab['class_name']);
        if (!$id_tab) {
            $tab = new Tab();
            $tab->class_name = $myTab['class_name'];
            $tab->module = $this->name;

            if (isset($myTab['parent_class_name'])) {
                $tab->id_parent = Tab::getIdFromClassName($myTab['parent_class_name']);
            } else {
                $tab->id_parent = -1;
            }

            $languages = Language::getLanguages(false);
            foreach ($languages as $lang) {
                $tab->name[$lang['id_lang']] = $myTab['name'];
            }

            $tab->add();
        }
    }

    public function uninstallTabs()
    {
        if (version_compare(_PS_VERSION_, '1.7.1', '>=')) {
            return true;
        }

        foreach ($this->tabs as $myTab) {
            $idTab = Tab::getIdFromClassName($myTab['class_name']);
            if ($idTab) {
                $tab = new Tab($idTab);
                $tab->delete();
            }
        }

        return true;
    }

    protected function initSQL()
    {
        Db::getInstance()->Execute('
            CREATE TABLE IF NOT EXISTS `'.pSQL(_DB_PREFIX_.$this->name).'_configuration` (
                `id_hideproduct_configuration` int(10) unsigned NOT NULL auto_increment,
                `name` VARCHAR(100) NULL,
                `type` int(1) unsigned NOT NULL DEFAULT "0",
                `redirectionMode` int(1) unsigned NOT NULL DEFAULT "0",
                `redirectionValue` TEXT NULL,
                `groups` TEXT NULL,
                `customers` TEXT NULL,
                `products` TEXT NULL,
                `countries` TEXT NULL,
                `zones` TEXT NULL,
                `categories` TEXT NULL,
                `manufacturers` TEXT NULL,
                `suppliers` TEXT NULL,
                `languages` TEXT NULL,
                `currencies` TEXT NULL,
                `features` TEXT NULL,
                `attributes` TEXT NULL,
                `active` tinyint(1) unsigned NOT NULL DEFAULT "0",
                `filter_prices` tinyint(1) unsigned DEFAULT "0",
                `threshold_min_price` decimal(10,3) NULL DEFAULT "0.000",
                `threshold_max_price` decimal(10,3) NULL DEFAULT "0.000",
                `threshold_price` int(1) unsigned NOT NULL DEFAULT "1",
                `filter_stock` tinyint(1) unsigned,
                `min_stock` int(10) NULL,
                `max_stock` int(10) NULL,
                `filter_weight` tinyint(1) unsigned,
                `min_weight` decimal(10,3) NULL DEFAULT "0.000",
                `max_weight` decimal(10,3) NULL DEFAULT "0.000",
                `priority` int(1) unsigned DEFAULT "0",
                `date_from` DATETIME,
                `date_to` DATETIME,
                `schedule` TEXT NULL DEFAULT "",
                `id_shop` tinyint(1) unsigned NOT NULL DEFAULT "0",
                `date_add` DATETIME,
                `date_upd` DATETIME,
                `hide_no_discount` tinyint(1) unsigned NULL DEFAULT "0",
                `hide_discount` tinyint(1) unsigned NULL DEFAULT "0",
                `hide_no_image` tinyint(1) unsigned NULL DEFAULT "0",
                `hide_image` tinyint(1) unsigned NULL DEFAULT "0",
                `days_from` tinyint(1) unsigned NULL DEFAULT "0",
                `products_excluded` TEXT NULL,
                `customers_excluded` TEXT NULL,
                `cat_default` tinyint(1) unsigned,
                `group_default` tinyint(1) unsigned,
                `use_parameter` tinyint(1) unsigned,
                `parameter_name` VARCHAR(100) NULL,
                `hide_deny_oos` tinyint(1) unsigned,
                `categories_excluded` TEXT NULL,
                `groups_excluded` TEXT NULL,
                `manufacturers_excluded` TEXT NULL,
                `states` TEXT NULL,    
            PRIMARY KEY (`id_hideproduct_configuration`),
            KEY `id_hideproduct_configuration` (`id_hideproduct_configuration`)
            ) ENGINE=InnoDB  DEFAULT CHARSET=utf8;');

        return true;
    }

    protected function uninstallSQL()
    {
        return Db::getInstance()->Execute('DROP TABLE IF EXISTS `'.pSQL(_DB_PREFIX_.$this->name).'_configuration`');
    }

    protected function checkRulesExist()
    {
        $id_shop = Context::getContext()->shop->id;

        $query = '
                SELECT hi.* FROM `'._DB_PREFIX_.'hideproduct_configuration` hi WHERE hi.`id_shop` = '.(int)$id_shop.'
                AND hi.`active` = 1';
        $rules = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($query);

        return ($rules == false) ? false : true;
    }
}