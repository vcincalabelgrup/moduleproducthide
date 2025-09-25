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

abstract class Db extends DbCore
{
    public function executeshideproduct($sql, $array = true, $use_cache = true)
    {
        if ($sql instanceof DbQuery) {
            $sql = $sql->build();
        }
        $this->result = false;
        $this->last_query = $sql;
        if ($use_cache && $this->is_cache_enabled && $array) {
            $this->last_query_hash = Tools::encryptIV($sql);
            if (($result = Cache::getInstance()->get($this->last_query_hash)) !== false) {
                $this->last_cached = true;
                return $result;
            }
        }
        if (!preg_match('#^\s*\(?\s*(select|show|explain|describe|desc)\s#i', $sql)) {
            if (defined('_PS_MODE_DEV_') && _PS_MODE_DEV_) {
                throw new PrestaShopDatabaseException('Db->executeS() must be used only with select, show, explain or describe queries');
            }
            return parent::execute($sql, $use_cache);
        }
        $this->result = parent::query($sql);
        if (!$this->result) {
            $result = false;
        } else {
            if (!$array) {
                $use_cache = false;
                $result = $this->result;
            } else {
                $result = array();
                while ($row = $this->nextRow($this->result)) {
                    $result[] = $row;
                }
            }
        }
        $this->last_cached = false;
        if ($use_cache && $this->is_cache_enabled && $array) {
            Cache::getInstance()->setQuery($sql, $result);
        }
        return $result;
    }

    public function query($sql)
    {
        if (!preg_match('#^\s*\(?\s*(select|create|show|explain|describe|desc)\s#i', $sql)) {
            return parent::query($sql);
        }
        if (file_exists(_PS_MODULE_DIR_.'hideproduct/classes/HideproductConfiguration.php')) {
            include_once(_PS_MODULE_DIR_.'hideproduct/classes/HideproductConfiguration.php');
            $query_iqit = 'iqitmegamenu_tabs';
            if (strpos($sql, $query_iqit) !== false) {
                $sql = HideproductConfiguration::returnSQLModified($sql, false, 'iqit');
            }

            $query_category = "category";
            if (strpos($sql, $query_category) !== false) {
                $sql = HideproductConfiguration::returnSQLModified($sql, false, 'category');
            }

            $query_product = "product";
            if (strpos($sql, $query_product) !== false) {
                $sql = HideproductConfiguration::returnSQLModified($sql, false, false);
            }
        }        
        return parent::query($sql);
    }

    public function executehideproduct($sql, $use_cache = true)
    {
        if ($sql instanceof DbQuery) {
            $sql = $sql->build();
        }

        $this->result = parent::query($sql);
        if ($use_cache && $this->is_cache_enabled) {
            Cache::getInstance()->deleteQuery($sql);
        }
        return (bool)$this->result;
    }
}
