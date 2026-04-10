<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Generated from bigskyrv_ci.sql
 * - Applies ONLY schema (CREATE TABLE ...)
 * - Does NOT import any data (no INSERT statements)
 * - Target: MySQL / MariaDB
 */
class ImportLegacySchema extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `brochure_request` (

          `brochure_request_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `customer_id` int(11) NOT NULL DEFAULT '0',
          `make` varchar(100) NOT NULL DEFAULT '',
          `model` varchar(100) NOT NULL DEFAULT '',
          `staff_id` int(11) NOT NULL DEFAULT '0',
          `date_insert` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
          PRIMARY KEY (`brochure_request_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=2645 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `core_domains` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `domain` varchar(100) NOT NULL,
          `site_id` int(11) NOT NULL,
          `type` enum('park','redirect') NOT NULL DEFAULT 'park',
          PRIMARY KEY (`id`),
          UNIQUE KEY `unique` (`domain`),
          KEY `domain` (`domain`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `core_settings` (

          `slug` varchar(30
        ) COLLATE utf8_unicode_ci NOT NULL,
          `default` text COLLATE utf8_unicode_ci NOT NULL,
          `value` text COLLATE utf8_unicode_ci NOT NULL,
          PRIMARY KEY (`slug`),
          UNIQUE KEY `unique - slug` (`slug`),
          KEY `index - slug` (`slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Stores settings for the multi-site interface';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `core_sites` (

          `id` int(5
        ) NOT NULL AUTO_INCREMENT,
          `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `ref` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
          `domain` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `active` tinyint(1) NOT NULL DEFAULT '1',
          `created_on` int(11) NOT NULL DEFAULT '0',
          `updated_on` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`),
          UNIQUE KEY `Unique ref` (`ref`),
          UNIQUE KEY `Unique domain` (`domain`),
          KEY `ref` (`ref`),
          KEY `domain` (`domain`)
        ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `core_users` (

          `id` smallint(5
        ) unsigned NOT NULL AUTO_INCREMENT,
          `email` varchar(60) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `password` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `salt` varchar(6) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `group_id` int(11) DEFAULT NULL,
          `ip_address` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
          `active` int(1) DEFAULT NULL,
          `activation_code` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
          `created_on` int(11) NOT NULL,
          `last_login` int(11) NOT NULL,
          `username` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
          `forgotten_password_code` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
          `remember_code` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `email` (`email`)
        ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Super User Information';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_descrips` (

          `RVID` varchar(20
        ) NOT NULL DEFAULT '',
          `descrip` text NOT NULL,
          PRIMARY KEY (`RVID`),
          KEY `RVID` (`RVID`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='RV Descriptions';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_images` (

          `RVID` varchar(20
        ) NOT NULL DEFAULT '',
          `image` varchar(100) NOT NULL DEFAULT '',
          `preview` char(1) NOT NULL DEFAULT 'N',
          KEY `RVID` (`RVID`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='RV Images';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_mfgopt` (

          `MFGID` varchar(20
        ) NOT NULL DEFAULT '',
          `opt` varchar(100) NOT NULL DEFAULT '',
          `model` varchar(20) NOT NULL DEFAULT '',
          `year` varchar(4) NOT NULL DEFAULT '',
          `UNUSED1` varchar(20) DEFAULT NULL,
          `UNUSED2` varchar(10) DEFAULT NULL,
          `UNUSED3` varchar(10) DEFAULT NULL
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Manufacter Options';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_options` (

          `RVID` varchar(20
        ) NOT NULL DEFAULT '',
          `MFGID` varchar(20) NOT NULL DEFAULT '',
          `opt` varchar(100) NOT NULL DEFAULT '',
          `UNKNOWN1` varchar(10) NOT NULL DEFAULT '',
          KEY `RVID` (`RVID`,`MFGID`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='RV Options';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_rvid_history` (

          `RVID` varchar(20
        ) NOT NULL DEFAULT '',
          `make` varchar(35) NOT NULL DEFAULT '',
          `model` varchar(35) NOT NULL DEFAULT '',
          `brand` varchar(35) NOT NULL DEFAULT '',
          `style` varchar(100) NOT NULL DEFAULT '',
          `date_insert` date DEFAULT NULL,
          `sold_pic` tinyint(1) DEFAULT '0',
          `used_toy` tinyint(1) DEFAULT '0',
          PRIMARY KEY (`RVID`),
          KEY `StockID` (`RVID`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Inventory Stock';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_specials` (

          `RVID` varchar(20
        ) NOT NULL DEFAULT '',
          `descrip` text NOT NULL,
          `price` float NOT NULL DEFAULT '0',
          PRIMARY KEY (`RVID`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Web Specials';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_specs` (

          `RVID` varchar(20
        ) NOT NULL DEFAULT '',
          `spec` varchar(100) NOT NULL DEFAULT '',
          `value` varchar(100) NOT NULL DEFAULT '',
          `extra1` varchar(10) DEFAULT NULL,
          KEY `RVID` (`RVID`),
          KEY `spec` (`spec`) USING BTREE
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='RV Specs';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_bigskyrv_inv_stock` (

          `RVID` varchar(20
        ) NOT NULL DEFAULT '',
          `status` varchar(20) NOT NULL DEFAULT '',
          `year` varchar(4) NOT NULL DEFAULT '',
          `make` varchar(35) NOT NULL DEFAULT '',
          `model` varchar(35) NOT NULL DEFAULT '',
          `brand` varchar(35) NOT NULL DEFAULT '',
          `UNKNOWN1` varchar(20) NOT NULL DEFAULT '',
          `style` varchar(100) NOT NULL DEFAULT '',
          `condition_rv` varchar(30) NOT NULL DEFAULT '',
          `UNKNOWN2` varchar(20) NOT NULL DEFAULT '',
          `color1` varchar(10) NOT NULL DEFAULT '',
          `color2` varchar(10) NOT NULL DEFAULT '',
          `price` float NOT NULL DEFAULT '0',
          `location` varchar(30) NOT NULL DEFAULT '',
          `webprice` float NOT NULL DEFAULT '0',
          `extra1` varchar(10) DEFAULT NULL,
          `extra2` varchar(10) DEFAULT NULL,
          `extra3` varchar(10) DEFAULT NULL,
          `extra4` varchar(10) DEFAULT NULL,
          `extra5` varchar(10) DEFAULT NULL,
          `extra6` varchar(10) DEFAULT NULL,
          `extra7` varchar(10) DEFAULT NULL,
          `extra8` varchar(10) DEFAULT NULL,
          `extra9` varchar(10) DEFAULT NULL,
          `extra10` varchar(10) DEFAULT NULL,
          `extra11` varchar(10) DEFAULT NULL,
          `extra12` varchar(10) DEFAULT NULL,
          `extra13` varchar(10) DEFAULT NULL,
          PRIMARY KEY (`RVID`),
          KEY `StockID` (`RVID`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 COMMENT='Inventory Stock';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_blog` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `intro` longtext COLLATE utf8_unicode_ci,
          `title` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
          `slug` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
          `category_id` int(11) NOT NULL,
          `body` text COLLATE utf8_unicode_ci NOT NULL,
          `parsed` text COLLATE utf8_unicode_ci NOT NULL,
          `keywords` varchar(32) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `author_id` int(11) NOT NULL DEFAULT '0',
          `created_on` int(11) NOT NULL,
          `updated_on` int(11) NOT NULL DEFAULT '0',
          `comments_enabled` enum('no','1 day','1 week','2 weeks','1 month','3 months','always') COLLATE utf8_unicode_ci NOT NULL DEFAULT '3 months',
          `status` enum('draft','live') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'draft',
          `type` set('html','markdown','wysiwyg-advanced','wysiwyg-simple') COLLATE utf8_unicode_ci NOT NULL,
          `preview_hash` char(32) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `blog_image` char(15) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_blog_categories` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `slug` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `title` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `unique_slug` (`slug`),
          UNIQUE KEY `unique_title` (`title`),
          KEY `slug` (`slug`)
        ) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_build` (

          `build_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `brand` varchar(25) DEFAULT NULL,
          `make` varchar(50) DEFAULT NULL,
          `model` varchar(100) DEFAULT NULL,
          `msrp` double(10,2) DEFAULT NULL,
          `image` varchar(100) DEFAULT NULL,
          `vehicle_weight` varchar(50) DEFAULT NULL,
          `dry_hitch` varchar(50) DEFAULT NULL,
          `vehicle_weight_rating` varchar(50) DEFAULT NULL,
          `carrying_capacity` varchar(50) DEFAULT NULL,
          `length` varchar(50) DEFAULT NULL,
          `width` varchar(50) DEFAULT NULL,
          `ext_height` varchar(50) DEFAULT NULL,
          `int_height` varchar(50) DEFAULT NULL,
          `water` varchar(50) DEFAULT NULL,
          `grey_water` varchar(50) DEFAULT NULL,
          `black_water` varchar(50) DEFAULT NULL,
          `int_colors` varchar(250) DEFAULT NULL,
          PRIMARY KEY (`build_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=309 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_build_cart` (

          `build_cart_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `build_cart_list_id` varchar(150) CHARACTER SET utf8 NOT NULL,
          `user_id` int(11) NOT NULL DEFAULT '0',
          `RVID` varchar(15) CHARACTER SET utf8 NOT NULL,
          `total` double(10,2) NOT NULL,
          PRIMARY KEY (`build_cart_id`),
          KEY `RVID` (`RVID`) USING BTREE,
          KEY `build_cart_list_id` (`build_cart_list_id`) USING BTREE
        ) ENGINE=InnoDB AUTO_INCREMENT=13945 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_build_int_color` (

          `build_int_color_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `title` varchar(150) DEFAULT NULL,
          `int_image` varchar(100) DEFAULT NULL,
          PRIMARY KEY (`build_int_color_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=112 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_build_option` (

          `build_option_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `build_id` int(11) NOT NULL,
          `type` varchar(15) DEFAULT NULL,
          `title` varchar(255) DEFAULT NULL,
          `description` text,
          `image` varchar(100) DEFAULT NULL,
          `cost` float(10,2) DEFAULT NULL,
          `pre_select` tinyint(1) DEFAULT NULL,
          PRIMARY KEY (`build_option_id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=15905 DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_ci_sessions` (

          `session_id` varchar(40
        ) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
          `ip_address` varchar(45) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
          `user_agent` varchar(120) COLLATE utf8_unicode_ci NOT NULL,
          `last_activity` int(10) unsigned NOT NULL DEFAULT '0',
          `user_data` text COLLATE utf8_unicode_ci,
          PRIMARY KEY (`session_id`),
          KEY `last_activity_idx` (`last_activity`)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_comment_blacklists` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `website` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `email` varchar(150) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_comments` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `is_active` int(1) NOT NULL DEFAULT '0',
          `user_id` int(11) NOT NULL DEFAULT '0',
          `user_name` varchar(40) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `user_email` varchar(40) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `user_website` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `comment` text COLLATE utf8_unicode_ci NOT NULL,
          `parsed` text COLLATE utf8_unicode_ci NOT NULL,
          `module` varchar(40) COLLATE utf8_unicode_ci NOT NULL,
          `entry_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
          `entry_title` char(255) COLLATE utf8_unicode_ci NOT NULL,
          `entry_key` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `entry_plural` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `uri` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `cp_uri` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `created_on` int(11) NOT NULL DEFAULT '0',
          `ip_address` varchar(45) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_contact_log` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `subject` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `message` text COLLATE utf8_unicode_ci NOT NULL,
          `sender_agent` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `sender_ip` varchar(45) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `sender_os` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `sent_at` int(11) NOT NULL DEFAULT '0',
          `attachments` text COLLATE utf8_unicode_ci NOT NULL,
          `email_template` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=7518 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_data_field_assignments` (

          `id` int(11
        ) unsigned NOT NULL AUTO_INCREMENT,
          `sort_order` int(11) NOT NULL,
          `stream_id` int(11) NOT NULL,
          `field_id` int(11) NOT NULL,
          `is_required` enum('yes','no') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'no',
          `is_unique` enum('yes','no') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'no',
          `instructions` text COLLATE utf8_unicode_ci,
          `field_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_data_fields` (

          `id` int(11
        ) unsigned NOT NULL AUTO_INCREMENT,
          `field_name` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
          `field_slug` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
          `field_namespace` varchar(60) COLLATE utf8_unicode_ci DEFAULT NULL,
          `field_type` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `field_data` blob,
          `view_options` blob,
          `is_locked` enum('yes','no') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'no',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_data_stream_searches` (

          `id` int(11
        ) unsigned NOT NULL AUTO_INCREMENT,
          `stream_slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `stream_namespace` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `search_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `search_term` text COLLATE utf8_unicode_ci,
          `ip_address` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `total_results` int(11) NOT NULL,
          `query_string` longtext COLLATE utf8_unicode_ci,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_data_streams` (

          `id` int(10
        ) unsigned NOT NULL AUTO_INCREMENT,
          `stream_name` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
          `stream_slug` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
          `stream_namespace` varchar(60) COLLATE utf8_unicode_ci DEFAULT NULL,
          `stream_prefix` varchar(60) COLLATE utf8_unicode_ci DEFAULT NULL,
          `about` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `view_options` blob NOT NULL,
          `title_column` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `sorting` enum('title','custom') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'title',
          `permissions` text COLLATE utf8_unicode_ci,
          `is_hidden` enum('yes','no') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'no',
          `menu_path` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_def_page_fields` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `body` longtext COLLATE utf8_unicode_ci,
          `static_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_email_templates` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `slug` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `description` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `subject` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `body` text COLLATE utf8_unicode_ci NOT NULL,
          `lang` varchar(2) COLLATE utf8_unicode_ci DEFAULT NULL,
          `is_default` int(1) NOT NULL DEFAULT '0',
          `module` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          PRIMARY KEY (`id`),
          UNIQUE KEY `slug_lang` (`slug`,`lang`)
        ) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_faq_categories` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `slug` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `description` longtext COLLATE utf8_unicode_ci,
          `published` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'no',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_faq_faq` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `slug` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `category` int(11) DEFAULT NULL,
          `description` longtext COLLATE utf8_unicode_ci,
          `published` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'no',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_file_folders` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `parent_id` int(11) DEFAULT '0',
          `slug` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `location` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'local',
          `remote_container` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `date_added` int(11) NOT NULL,
          `sort` int(11) NOT NULL DEFAULT '0',
          `hidden` tinyint(1) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=4347 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_files` (

          `id` char(15
        ) COLLATE utf8_unicode_ci NOT NULL,
          `folder_id` int(11) NOT NULL DEFAULT '0',
          `user_id` int(11) NOT NULL DEFAULT '1',
          `type` enum('a','v','d','i','o') COLLATE utf8_unicode_ci DEFAULT NULL,
          `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `filename` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `path` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `description` text COLLATE utf8_unicode_ci NOT NULL,
          `extension` varchar(10) COLLATE utf8_unicode_ci NOT NULL,
          `mimetype` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `keywords` char(32) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `width` int(5) DEFAULT NULL,
          `height` int(5) DEFAULT NULL,
          `filesize` int(11) NOT NULL DEFAULT '0',
          `alt_attribute` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `download_count` int(11) NOT NULL DEFAULT '0',
          `date_added` int(11) NOT NULL DEFAULT '0',
          `sort` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`),
          KEY `id` (`id`),
          KEY `name` (`folder_id`,`name`,`filename`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_forum_categories` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `title` varchar(100) NOT NULL DEFAULT '',
          `permission` mediumint(2) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COMMENT='Splits forums into categories';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_forum_posts` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `forum_id` int(11) NOT NULL DEFAULT '0',
          `author_id` int(11) NOT NULL DEFAULT '0',
          `parent_id` int(11) NOT NULL DEFAULT '0',
          `title` varchar(100) NOT NULL DEFAULT '',
          `content` text NOT NULL,
          `type` tinyint(1) NOT NULL DEFAULT '0',
          `is_locked` tinyint(1) NOT NULL DEFAULT '0',
          `is_hidden` tinyint(1) NOT NULL DEFAULT '0',
          `created_on` int(11) NOT NULL DEFAULT '0',
          `updated_on` int(11) NOT NULL DEFAULT '0',
          `view_count` int(11) NOT NULL DEFAULT '0',
          `sticky` tinyint(1) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_forum_subscriptions` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `topic_id` int(11) NOT NULL DEFAULT '0',
          `user_id` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_forums` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `title` varchar(100) NOT NULL DEFAULT '',
          `description` varchar(255) NOT NULL DEFAULT '',
          `category_id` int(11) NOT NULL DEFAULT '0',
          `permission` int(2) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COMMENT='Forums are the containers for threads and topics.';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_get_best_price` (

          `get_best_price_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `customer_id` int(11) NOT NULL DEFAULT '0',
          `staff_id` int(11) NOT NULL DEFAULT '0',
          `inv_num` varchar(20) NOT NULL DEFAULT '',
          `date_insert` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
          PRIMARY KEY (`get_best_price_id`),
          KEY `staff_id` (`staff_id`),
          KEY `staff_id_2` (`staff_id`),
          KEY `staff_id_3` (`staff_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=15332 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_groups` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `name` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `description` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_home_slider` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `title_pixels_left` int(11) DEFAULT NULL,
          `title_pixels_from_bottom` int(11) DEFAULT NULL,
          `description_wysiwyg` longtext COLLATE utf8_unicode_ci,
          `description_pixels_from_left` int(11) DEFAULT NULL,
          `description_pixels_from_bottom` int(11) DEFAULT NULL,
          `slider_background_image` char(15) COLLATE utf8_unicode_ci DEFAULT NULL,
          `go_to_url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `active` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'No',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_jobs` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `team_category` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `slug` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `description` longtext COLLATE utf8_unicode_ci,
          `location_checkbox` text COLLATE utf8_unicode_ci,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_keywords` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_keywords_applied` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `hash` char(32) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `keyword_id` int(11) NOT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=210 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_make_model_image` (

          `make_model_image_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `make` varchar(50) NOT NULL DEFAULT '',
          `model` varchar(50) NOT NULL DEFAULT '',
          `style` varchar(100) NOT NULL DEFAULT '',
          `photo` varchar(50) NOT NULL DEFAULT '',
          `photo1` varchar(50) NOT NULL DEFAULT '',
          `description1` text NOT NULL,
          `description2` text NOT NULL,
          PRIMARY KEY (`make_model_image_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=86 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_migrations` (

          `version` int(3
        ) DEFAULT NULL
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_mmi` (

          `mmi_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `make` varchar(50) DEFAULT '',
          `model` varchar(50) CHARACTER SET utf8 DEFAULT '',
          `style` varchar(100) NOT NULL DEFAULT '',
          `description` text NOT NULL,
          `starting_at` smallint(8) NOT NULL,
          PRIMARY KEY (`mmi_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=82 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_mmiss` (

          `mmiss_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `mmi_id` int(11) NOT NULL DEFAULT '0',
          `title` varchar(255) NOT NULL DEFAULT '',
          `image_name` varchar(255) NOT NULL DEFAULT '',
          `sort` mediumint(9) NOT NULL DEFAULT '0',
          PRIMARY KEY (`mmiss_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=310 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_mobile_home_page_slides` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `mobile_home_page_slide` char(15) COLLATE utf8_unicode_ci DEFAULT NULL,
          `go_to_url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `active` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'No',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_model` (

          `photo_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `make` varchar(100) NOT NULL DEFAULT '',
          `model` varchar(100) NOT NULL DEFAULT '',
          `style` varchar(100) NOT NULL DEFAULT '',
          `photo` varchar(100) NOT NULL DEFAULT '',
          `active` tinyint(4) NOT NULL DEFAULT '0',
          `sort` int(11) NOT NULL DEFAULT '0',
          `description` text NOT NULL,
          `title` varchar(100) NOT NULL DEFAULT '',
          `gvwr` varchar(100) DEFAULT NULL,
          `dry_weight` varchar(100) DEFAULT NULL,
          `sleeps` varchar(20) DEFAULT NULL,
          PRIMARY KEY (`photo_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=804 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_modules` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `name` text COLLATE utf8_unicode_ci NOT NULL,
          `slug` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `version` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
          `type` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
          `description` text COLLATE utf8_unicode_ci,
          `skip_xss` tinyint(1) NOT NULL,
          `is_frontend` tinyint(1) NOT NULL,
          `is_backend` tinyint(1) NOT NULL,
          `menu` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
          `enabled` tinyint(1) NOT NULL,
          `installed` tinyint(1) NOT NULL,
          `is_core` tinyint(1) NOT NULL,
          `updated_on` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`),
          UNIQUE KEY `slug` (`slug`),
          KEY `enabled` (`enabled`)
        ) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_navigation_groups` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `title` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `abbrev` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          PRIMARY KEY (`id`),
          KEY `abbrev` (`abbrev`)
        ) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_navigation_links` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `title` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `parent` int(11) DEFAULT NULL,
          `link_type` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'uri',
          `page_id` int(11) DEFAULT NULL,
          `module_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `url` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `uri` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `navigation_group_id` int(5) NOT NULL DEFAULT '0',
          `position` int(5) NOT NULL DEFAULT '0',
          `target` varchar(10) COLLATE utf8_unicode_ci DEFAULT NULL,
          `restricted_to` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `class` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          PRIMARY KEY (`id`),
          KEY `navigation_group_id` (`navigation_group_id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_next_sales` (

          `next_sales_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `staff_id` int(11) NOT NULL DEFAULT '0',
          `customer_id` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`next_sales_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=14790 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_page_types` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `title` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
          `description` text COLLATE utf8_unicode_ci,
          `stream_id` int(11) NOT NULL,
          `meta_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `meta_keywords` char(32) COLLATE utf8_unicode_ci DEFAULT NULL,
          `meta_description` text COLLATE utf8_unicode_ci,
          `body` text COLLATE utf8_unicode_ci NOT NULL,
          `css` text COLLATE utf8_unicode_ci,
          `js` text COLLATE utf8_unicode_ci,
          `theme_layout` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'default',
          `updated_on` int(11) NOT NULL,
          `save_as_files` char(1) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'n',
          `content_label` varchar(60) COLLATE utf8_unicode_ci DEFAULT NULL,
          `title_label` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_pages` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `slug` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `class` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `title` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `uri` text COLLATE utf8_unicode_ci,
          `parent_id` int(11) NOT NULL DEFAULT '0',
          `type_id` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `entry_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `css` text COLLATE utf8_unicode_ci,
          `js` text COLLATE utf8_unicode_ci,
          `meta_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `meta_keywords` char(32) COLLATE utf8_unicode_ci DEFAULT NULL,
          `meta_robots_no_index` tinyint(1) DEFAULT NULL,
          `meta_robots_no_follow` tinyint(1) DEFAULT NULL,
          `meta_description` text COLLATE utf8_unicode_ci,
          `rss_enabled` int(1) NOT NULL DEFAULT '0',
          `comments_enabled` int(1) NOT NULL DEFAULT '0',
          `status` enum('draft','live') COLLATE utf8_unicode_ci NOT NULL DEFAULT 'draft',
          `created_on` int(11) NOT NULL DEFAULT '0',
          `updated_on` int(11) NOT NULL DEFAULT '0',
          `restricted_to` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `is_home` int(1) NOT NULL DEFAULT '0',
          `strict_uri` tinyint(1) NOT NULL DEFAULT '1',
          `order` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`),
          KEY `slug` (`slug`),
          KEY `parent_id` (`parent_id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_pages_home` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `box_1` longtext COLLATE utf8_unicode_ci,
          `box_2` longtext COLLATE utf8_unicode_ci,
          `box_3` longtext COLLATE utf8_unicode_ci,
          `box_1_title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
          `box_2_title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
          `box_3_title` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_pages_section_parent_layout` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `main_image` char(15) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_1_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_1_body` longtext COLLATE utf8_unicode_ci,
          `column_1_button_url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_1_button_text` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_2_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_2_body` longtext COLLATE utf8_unicode_ci,
          `column_2_button_url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_2_button_text` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_3_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_3_body` longtext COLLATE utf8_unicode_ci,
          `column_3_button_url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_3_button_text` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_4_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_4_body` longtext COLLATE utf8_unicode_ci,
          `column_4_button_url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_4_button_text` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_5_title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_5_body` longtext COLLATE utf8_unicode_ci,
          `column_5_button_url` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `column_5_button_text` varchar(30) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_pages_static_page` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `page_html` longtext COLLATE utf8_unicode_ci,
          `static_page_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_parts_specials` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `active` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'No',
          `parts_special_image` char(15) COLLATE utf8_unicode_ci DEFAULT NULL,
          `parts_special_reg_price` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `parts_sale_price` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `stock_number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_parts_team` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `description` longtext COLLATE utf8_unicode_ci,
          `team_category` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `location` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'Bozeman',
          `teamimage` char(15) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_permissions` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `group_id` int(11) NOT NULL,
          `module` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `roles` text COLLATE utf8_unicode_ci,
          PRIMARY KEY (`id`),
          KEY `group_id` (`group_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_profiles` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime DEFAULT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `user_id` int(11) unsigned NOT NULL,
          `display_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `first_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `last_name` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `company` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `lang` varchar(2) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'en',
          `bio` text COLLATE utf8_unicode_ci,
          `dob` int(11) DEFAULT NULL,
          `gender` set('m','f','') COLLATE utf8_unicode_ci DEFAULT NULL,
          `phone` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
          `mobile` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
          `address_line1` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `address_line2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `address_line3` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `postcode` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
          `location_id` tinyint(1) DEFAULT NULL,
          `website` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `updated_on` int(11) unsigned DEFAULT NULL,
          `location` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'Bozeman',
          `staff_id` int(11) DEFAULT NULL,
          `state` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `user_id` (`user_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=3472 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_redirects` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `from` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
          `to` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
          `type` int(3) NOT NULL DEFAULT '302',
          PRIMARY KEY (`id`),
          KEY `from` (`from`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_sales_team` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `description` longtext COLLATE utf8_unicode_ci,
          `team_category` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `teamimage` char(15) COLLATE utf8_unicode_ci DEFAULT NULL,
          `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `location` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'Bozeman',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_search_index` (

          `id` int(10
        ) unsigned NOT NULL AUTO_INCREMENT,
          `title` char(255) COLLATE utf8_unicode_ci NOT NULL,
          `description` text COLLATE utf8_unicode_ci,
          `keywords` text COLLATE utf8_unicode_ci,
          `keyword_hash` char(32) COLLATE utf8_unicode_ci DEFAULT NULL,
          `module` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
          `entry_key` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `entry_plural` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `entry_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `uri` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `cp_edit_uri` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          `cp_delete_uri` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `unique` (`module`,`entry_key`,`entry_id`(190)),
          FULLTEXT KEY `full search` (`title`,`description`,`keywords`)
        ) ENGINE=MyISAM AUTO_INCREMENT=449 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_settings` (

          `slug` varchar(30
        ) COLLATE utf8_unicode_ci NOT NULL,
          `title` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `description` text COLLATE utf8_unicode_ci NOT NULL,
          `type` set('text','textarea','password','select','select-multiple','radio','checkbox') COLLATE utf8_unicode_ci NOT NULL,
          `default` text COLLATE utf8_unicode_ci NOT NULL,
          `value` text COLLATE utf8_unicode_ci NOT NULL,
          `options` text COLLATE utf8_unicode_ci NOT NULL,
          `is_required` int(1) NOT NULL,
          `is_gui` int(1) NOT NULL,
          `module` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          `order` int(10) NOT NULL DEFAULT '0',
          PRIMARY KEY (`slug`),
          UNIQUE KEY `unique_slug` (`slug`),
          KEY `slug` (`slug`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_special` (

          `special_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `RVID` varchar(10) NOT NULL,
          `title` varchar(255) NOT NULL,
          `description` text NOT NULL,
          `price_sale` varchar(30) NOT NULL,
          `price_msrp` varchar(30) NOT NULL,
          `image` varchar(80) NOT NULL,
          `sort` tinyint(4) NOT NULL,
          `active` tinyint(4) NOT NULL,
          PRIMARY KEY (`special_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=2730 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_states` (

          `state` varchar(20
        ) NOT NULL DEFAULT '',
          `state_extended` varchar(50) NOT NULL DEFAULT ''
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_testimonials` (

          `id` int(9
        ) NOT NULL AUTO_INCREMENT,
          `created` datetime NOT NULL,
          `updated` datetime DEFAULT NULL,
          `created_by` int(11) DEFAULT NULL,
          `ordering_count` int(11) DEFAULT NULL,
          `description` longtext COLLATE utf8_unicode_ci,
          `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_theme_options` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `slug` varchar(30) COLLATE utf8_unicode_ci NOT NULL,
          `title` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
          `description` text COLLATE utf8_unicode_ci NOT NULL,
          `type` set('text','textarea','password','select','select-multiple','radio','checkbox','colour-picker') COLLATE utf8_unicode_ci NOT NULL,
          `default` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `value` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
          `options` text COLLATE utf8_unicode_ci NOT NULL,
          `is_required` int(1) NOT NULL,
          `theme` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_tour` (

          `tour_id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `RVID` varchar(10) DEFAULT NULL,
          `tour` varchar(20) DEFAULT NULL,
          `youtube` text,
          `rv_trader` tinyint(1) DEFAULT NULL,
          `rvt` tinyint(1) DEFAULT NULL,
          `brand` varchar(30) DEFAULT NULL,
          `make` varchar(100) DEFAULT NULL,
          `model` varchar(100) DEFAULT NULL,
          `exterior_tour` varchar(20) DEFAULT NULL,
          PRIMARY KEY (`tour_id`)
        ) ENGINE=MyISAM AUTO_INCREMENT=3728 DEFAULT CHARSET=latin1;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_users` (

          `id` smallint(5
        ) unsigned NOT NULL AUTO_INCREMENT,
          `email` varchar(60) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `password` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `salt` varchar(6) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `group_id` int(11) DEFAULT NULL,
          `ip_address` varchar(45) COLLATE utf8_unicode_ci DEFAULT NULL,
          `active` int(1) DEFAULT NULL,
          `activation_code` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
          `created_on` int(11) NOT NULL,
          `last_login` int(11) NOT NULL,
          `username` varchar(20) COLLATE utf8_unicode_ci DEFAULT NULL,
          `forgotten_password_code` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
          `remember_code` varchar(40) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`),
          KEY `email` (`email`)
        ) ENGINE=InnoDB AUTO_INCREMENT=3477 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci COMMENT='Registered User Information';
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_variables` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `name` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
          `data` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_widget_areas` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `slug` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `title` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_widget_instances` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `title` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
          `widget_id` int(11) DEFAULT NULL,
          `widget_area_id` int(11) DEFAULT NULL,
          `options` text COLLATE utf8_unicode_ci NOT NULL,
          `order` int(10) NOT NULL DEFAULT '0',
          `created_on` int(11) NOT NULL DEFAULT '0',
          `updated_on` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );

        $this->db->query(<<<'SQL'
        CREATE TABLE IF NOT EXISTS `default_widgets` (

          `id` int(11
        ) NOT NULL AUTO_INCREMENT,
          `slug` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `title` text COLLATE utf8_unicode_ci NOT NULL,
          `description` text COLLATE utf8_unicode_ci NOT NULL,
          `author` varchar(100) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `website` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT '',
          `version` varchar(20) COLLATE utf8_unicode_ci NOT NULL DEFAULT '0',
          `enabled` int(1) NOT NULL DEFAULT '1',
          `order` int(10) NOT NULL DEFAULT '0',
          `updated_on` int(11) NOT NULL DEFAULT '0',
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
        SQL
        );
    }

    public function down()
    {
        $this->forge->dropTable('default_widgets', true);
        $this->forge->dropTable('default_widget_instances', true);
        $this->forge->dropTable('default_widget_areas', true);
        $this->forge->dropTable('default_variables', true);
        $this->forge->dropTable('default_users', true);
        $this->forge->dropTable('default_tour', true);
        $this->forge->dropTable('default_theme_options', true);
        $this->forge->dropTable('default_testimonials', true);
        $this->forge->dropTable('default_states', true);
        $this->forge->dropTable('default_special', true);
        $this->forge->dropTable('default_settings', true);
        $this->forge->dropTable('default_search_index', true);
        $this->forge->dropTable('default_sales_team', true);
        $this->forge->dropTable('default_redirects', true);
        $this->forge->dropTable('default_profiles', true);
        $this->forge->dropTable('default_permissions', true);
        $this->forge->dropTable('default_parts_team', true);
        $this->forge->dropTable('default_parts_specials', true);
        $this->forge->dropTable('default_pages_static_page', true);
        $this->forge->dropTable('default_pages_section_parent_layout', true);
        $this->forge->dropTable('default_pages_home', true);
        $this->forge->dropTable('default_pages', true);
        $this->forge->dropTable('default_page_types', true);
        $this->forge->dropTable('default_next_sales', true);
        $this->forge->dropTable('default_navigation_links', true);
        $this->forge->dropTable('default_navigation_groups', true);
        $this->forge->dropTable('default_modules', true);
        $this->forge->dropTable('default_model', true);
        $this->forge->dropTable('default_mobile_home_page_slides', true);
        $this->forge->dropTable('default_mmiss', true);
        $this->forge->dropTable('default_mmi', true);
        $this->forge->dropTable('default_migrations', true);
        $this->forge->dropTable('default_make_model_image', true);
        $this->forge->dropTable('default_keywords_applied', true);
        $this->forge->dropTable('default_keywords', true);
        $this->forge->dropTable('default_jobs', true);
        $this->forge->dropTable('default_home_slider', true);
        $this->forge->dropTable('default_groups', true);
        $this->forge->dropTable('default_get_best_price', true);
        $this->forge->dropTable('default_forums', true);
        $this->forge->dropTable('default_forum_subscriptions', true);
        $this->forge->dropTable('default_forum_posts', true);
        $this->forge->dropTable('default_forum_categories', true);
        $this->forge->dropTable('default_files', true);
        $this->forge->dropTable('default_file_folders', true);
        $this->forge->dropTable('default_faq_faq', true);
        $this->forge->dropTable('default_faq_categories', true);
        $this->forge->dropTable('default_email_templates', true);
        $this->forge->dropTable('default_def_page_fields', true);
        $this->forge->dropTable('default_data_streams', true);
        $this->forge->dropTable('default_data_stream_searches', true);
        $this->forge->dropTable('default_data_fields', true);
        $this->forge->dropTable('default_data_field_assignments', true);
        $this->forge->dropTable('default_contact_log', true);
        $this->forge->dropTable('default_comments', true);
        $this->forge->dropTable('default_comment_blacklists', true);
        $this->forge->dropTable('default_ci_sessions', true);
        $this->forge->dropTable('default_build_option', true);
        $this->forge->dropTable('default_build_int_color', true);
        $this->forge->dropTable('default_build_cart', true);
        $this->forge->dropTable('default_build', true);
        $this->forge->dropTable('default_blog_categories', true);
        $this->forge->dropTable('default_blog', true);
        $this->forge->dropTable('default_bigskyrv_inv_stock', true);
        $this->forge->dropTable('default_bigskyrv_inv_specs', true);
        $this->forge->dropTable('default_bigskyrv_inv_specials', true);
        $this->forge->dropTable('default_bigskyrv_inv_rvid_history', true);
        $this->forge->dropTable('default_bigskyrv_inv_options', true);
        $this->forge->dropTable('default_bigskyrv_inv_mfgopt', true);
        $this->forge->dropTable('default_bigskyrv_inv_images', true);
        $this->forge->dropTable('default_bigskyrv_inv_descrips', true);
        $this->forge->dropTable('core_users', true);
        $this->forge->dropTable('core_sites', true);
        $this->forge->dropTable('core_settings', true);
        $this->forge->dropTable('core_domains', true);
        $this->forge->dropTable('brochure_request', true);
    }
}
