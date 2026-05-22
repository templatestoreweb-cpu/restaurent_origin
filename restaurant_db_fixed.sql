-- ============================================================
--  Le Gourmet — Restaurant Template
--  Complete Database SQL
--  Compatible with: MySQL 8.0+
--  Generated: 2025
--
--  Includes:
--   • Full schema (all tables, indexes, foreign keys)
--   • Spatie Roles & Permissions tables
--   • Demo seed data (users, menu, branches, etc.)
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET time_zone = '+00:00';

-- ============================================================
--  CREATE DATABASE (optional — comment out if DB already exists)
-- ============================================================
-- CREATE DATABASE IF NOT EXISTS `restaurant_db`
--   CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE `restaurant_db`;

-- ============================================================
--  DROP EXISTING TABLES (clean slate)
-- ============================================================
DROP TABLE IF EXISTS `audit_logs`;
DROP TABLE IF EXISTS `coupon_usages`;
DROP TABLE IF EXISTS `wishlists`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `reservations`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `newsletter_subscribers`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `faqs`;
DROP TABLE IF EXISTS `gallery_items`;
DROP TABLE IF EXISTS `events`;
DROP TABLE IF EXISTS `blog_posts`;
DROP TABLE IF EXISTS `blog_categories`;
DROP TABLE IF EXISTS `testimonials`;
DROP TABLE IF EXISTS `chefs`;
DROP TABLE IF EXISTS `menu_item_addons`;
DROP TABLE IF EXISTS `menu_item_variants`;
DROP TABLE IF EXISTS `menu_items`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `opening_hours`;
DROP TABLE IF EXISTS `branches`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `model_has_roles`;
DROP TABLE IF EXISTS `model_has_permissions`;
DROP TABLE IF EXISTS `role_has_permissions`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `personal_access_tokens`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `users`;

-- ============================================================
--  USERS
-- ============================================================
CREATE TABLE `users` (
  `id`                 BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`               VARCHAR(255)    NOT NULL,
  `email`              VARCHAR(255)    NOT NULL,
  `email_verified_at`  TIMESTAMP       NULL DEFAULT NULL,
  `password`           VARCHAR(255)    NOT NULL,
  `phone`              VARCHAR(20)     NULL DEFAULT NULL,
  `avatar`             VARCHAR(255)    NULL DEFAULT NULL,
  `status`             ENUM('active','inactive','banned') NOT NULL DEFAULT 'active',
  `preferred_language` VARCHAR(5)      NOT NULL DEFAULT 'en',
  `stripe_customer_id` VARCHAR(255)    NULL DEFAULT NULL,
  `marketing_emails`   TINYINT(1)      NOT NULL DEFAULT 1,
  `notes`              TEXT            NULL DEFAULT NULL,
  `remember_token`     VARCHAR(100)    NULL DEFAULT NULL,
  `created_at`         TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`         TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`         TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_email_status_index` (`email`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  PASSWORD RESET TOKENS
-- ============================================================
CREATE TABLE `password_reset_tokens` (
  `email`      VARCHAR(255) NOT NULL,
  `token`      VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP    NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  PERSONAL ACCESS TOKENS (Sanctum)
-- ============================================================
CREATE TABLE `personal_access_tokens` (
  `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255)    NOT NULL,
  `tokenable_id`   BIGINT UNSIGNED NOT NULL,
  `name`           VARCHAR(255)    NOT NULL,
  `token`          VARCHAR(64)     NOT NULL,
  `abilities`      TEXT            NULL DEFAULT NULL,
  `last_used_at`   TIMESTAMP       NULL DEFAULT NULL,
  `expires_at`     TIMESTAMP       NULL DEFAULT NULL,
  `created_at`     TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`     TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`, `tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  SESSIONS
-- ============================================================
CREATE TABLE `sessions` (
  `id`            VARCHAR(255)    NOT NULL,
  `user_id`       BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address`    VARCHAR(45)     NULL DEFAULT NULL,
  `user_agent`    TEXT            NULL DEFAULT NULL,
  `payload`       LONGTEXT        NOT NULL,
  `last_activity` INT             NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  JOBS & FAILED JOBS (Queue)
-- ============================================================
CREATE TABLE `jobs` (
  `id`           BIGINT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `queue`        VARCHAR(255)       NOT NULL,
  `payload`      LONGTEXT           NOT NULL,
  `attempts`     TINYINT UNSIGNED   NOT NULL,
  `reserved_at`  INT UNSIGNED       NULL DEFAULT NULL,
  `available_at` INT UNSIGNED       NOT NULL,
  `created_at`   INT UNSIGNED       NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid`       VARCHAR(255)    NOT NULL,
  `connection` TEXT            NOT NULL,
  `queue`      TEXT            NOT NULL,
  `payload`    LONGTEXT        NOT NULL,
  `exception`  LONGTEXT        NOT NULL,
  `failed_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- ============================================================
--  CACHE (Laravel Database Cache Driver)
-- ============================================================
CREATE TABLE `cache` (
  `key`        VARCHAR(255) NOT NULL,
  `value`      MEDIUMTEXT   NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key`        VARCHAR(255) NOT NULL,
  `owner`      VARCHAR(255) NOT NULL,
  `expiration` INT          NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



-- ============================================================
--  SPATIE ROLES & PERMISSIONS
-- ============================================================
CREATE TABLE `permissions` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255)    NOT NULL,
  `guard_name` VARCHAR(255)    NOT NULL,
  `created_at` TIMESTAMP       NULL DEFAULT NULL,
  `updated_at` TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(255)    NOT NULL,
  `guard_name` VARCHAR(255)    NOT NULL,
  `created_at` TIMESTAMP       NULL DEFAULT NULL,
  `updated_at` TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `model_type`    VARCHAR(255)    NOT NULL,
  `model_id`      BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `model_id`, `model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign`
    FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_roles` (
  `role_id`    BIGINT UNSIGNED NOT NULL,
  `model_type` VARCHAR(255)    NOT NULL,
  `model_id`   BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`, `model_id`, `model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_has_permissions` (
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `role_id`       BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`, `role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign`
    FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  BRANCHES
-- ============================================================
CREATE TABLE `branches` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`            VARCHAR(255)    NOT NULL,
  `slug`            VARCHAR(255)    NOT NULL,
  `description`     TEXT            NULL DEFAULT NULL,
  `phone`           VARCHAR(20)     NULL DEFAULT NULL,
  `email`           VARCHAR(255)    NULL DEFAULT NULL,
  `address`         TEXT            NOT NULL,
  `city`            VARCHAR(255)    NULL DEFAULT NULL,
  `state`           VARCHAR(255)    NULL DEFAULT NULL,
  `country`         VARCHAR(255)    NOT NULL DEFAULT 'US',
  `zip_code`        VARCHAR(20)     NULL DEFAULT NULL,
  `latitude`        DECIMAL(10,8)   NULL DEFAULT NULL,
  `longitude`       DECIMAL(11,8)   NULL DEFAULT NULL,
  `google_maps_url` VARCHAR(255)    NULL DEFAULT NULL,
  `is_main`         TINYINT(1)      NOT NULL DEFAULT 0,
  `is_active`       TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order`      INT             NOT NULL DEFAULT 0,
  `created_at`      TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`      TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `branches_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  OPENING HOURS
-- ============================================================
CREATE TABLE `opening_hours` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `branch_id`   BIGINT UNSIGNED NOT NULL,
  `day`         ENUM('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
  `is_closed`   TINYINT(1)      NOT NULL DEFAULT 0,
  `open_time`   TIME            NULL DEFAULT NULL,
  `close_time`  TIME            NULL DEFAULT NULL,
  `break_start` TIME            NULL DEFAULT NULL,
  `break_end`   TIME            NULL DEFAULT NULL,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `opening_hours_branch_id_day_unique` (`branch_id`, `day`),
  CONSTRAINT `opening_hours_branch_id_foreign`
    FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  CATEGORIES
-- ============================================================
CREATE TABLE `categories` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(255)    NOT NULL,
  `slug`        VARCHAR(255)    NOT NULL,
  `description` TEXT            NULL DEFAULT NULL,
  `image`       VARCHAR(255)    NULL DEFAULT NULL,
  `icon`        VARCHAR(255)    NULL DEFAULT NULL,
  `parent_id`   BIGINT UNSIGNED NULL DEFAULT NULL,
  `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
  `show_on_nav` TINYINT(1)      NOT NULL DEFAULT 0,
  `sort_order`  INT             NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  CONSTRAINT `categories_parent_id_foreign`
    FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  MENU ITEMS
-- ============================================================
CREATE TABLE `menu_items` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id`       BIGINT UNSIGNED NOT NULL,
  `name`              VARCHAR(255)    NOT NULL,
  `slug`              VARCHAR(255)    NOT NULL,
  `short_description` TEXT            NULL DEFAULT NULL,
  `description`       LONGTEXT        NULL DEFAULT NULL,
  `price`             DECIMAL(10,2)   NOT NULL,
  `sale_price`        DECIMAL(10,2)   NULL DEFAULT NULL,
  `image`             VARCHAR(255)    NULL DEFAULT NULL,
  `gallery_images`    JSON            NULL DEFAULT NULL,
  `is_featured`       TINYINT(1)      NOT NULL DEFAULT 0,
  `is_available`      TINYINT(1)      NOT NULL DEFAULT 1,
  `is_vegetarian`     TINYINT(1)      NOT NULL DEFAULT 0,
  `is_vegan`          TINYINT(1)      NOT NULL DEFAULT 0,
  `is_gluten_free`    TINYINT(1)      NOT NULL DEFAULT 0,
  `is_spicy`          TINYINT(1)      NOT NULL DEFAULT 0,
  `is_new`            TINYINT(1)      NOT NULL DEFAULT 0,
  `is_popular`        TINYINT(1)      NOT NULL DEFAULT 0,
  `allergens`         JSON            NULL DEFAULT NULL,
  `nutritional_info`  JSON            NULL DEFAULT NULL,
  `preparation_time`  VARCHAR(255)    NULL DEFAULT NULL,
  `serving_size`      VARCHAR(255)    NULL DEFAULT NULL,
  `availability`      ENUM('all_day','breakfast','lunch','dinner','brunch') NOT NULL DEFAULT 'all_day',
  `sort_order`        INT             NOT NULL DEFAULT 0,
  `total_orders`      INT             NOT NULL DEFAULT 0,
  `average_rating`    DECIMAL(3,2)    NOT NULL DEFAULT 0.00,
  `reviews_count`     INT             NOT NULL DEFAULT 0,
  `seo_meta`          JSON            NULL DEFAULT NULL,
  `created_at`        TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`        TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `menu_items_slug_unique` (`slug`),
  KEY `menu_items_category_available_featured` (`category_id`, `is_available`, `is_featured`),
  KEY `menu_items_popular_featured` (`is_popular`, `is_featured`),
  CONSTRAINT `menu_items_category_id_foreign`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  MENU ITEM VARIANTS
-- ============================================================
CREATE TABLE `menu_item_variants` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_item_id` BIGINT UNSIGNED NOT NULL,
  `name`         VARCHAR(255)    NOT NULL,
  `price`        DECIMAL(10,2)   NOT NULL,
  `is_default`   TINYINT(1)      NOT NULL DEFAULT 0,
  `is_available` TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order`   INT             NOT NULL DEFAULT 0,
  `created_at`   TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `menu_item_variants_menu_item_id_foreign`
    FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  MENU ITEM ADD-ONS
-- ============================================================
CREATE TABLE `menu_item_addons` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `menu_item_id` BIGINT UNSIGNED NOT NULL,
  `name`         VARCHAR(255)    NOT NULL,
  `price`        DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `is_available` TINYINT(1)      NOT NULL DEFAULT 1,
  `created_at`   TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `menu_item_addons_menu_item_id_foreign`
    FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  CHEFS
-- ============================================================
CREATE TABLE `chefs` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`             VARCHAR(255)    NOT NULL,
  `slug`             VARCHAR(255)    NOT NULL,
  `title`            VARCHAR(255)    NOT NULL,
  `bio`              TEXT            NULL DEFAULT NULL,
  `image`            VARCHAR(255)    NULL DEFAULT NULL,
  `specialty`        VARCHAR(255)    NULL DEFAULT NULL,
  `experience_years` INT             NULL DEFAULT NULL,
  `social_links`     JSON            NULL DEFAULT NULL,
  `is_featured`      TINYINT(1)      NOT NULL DEFAULT 0,
  `is_active`        TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order`       INT             NOT NULL DEFAULT 0,
  `created_at`       TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`       TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chefs_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  TESTIMONIALS
-- ============================================================
CREATE TABLE `testimonials` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `customer_name`   VARCHAR(255)    NOT NULL,
  `customer_title`  VARCHAR(255)    NULL DEFAULT NULL,
  `customer_avatar` VARCHAR(255)    NULL DEFAULT NULL,
  `content`         TEXT            NOT NULL,
  `rating`          INT             NOT NULL DEFAULT 5,
  `is_featured`     TINYINT(1)      NOT NULL DEFAULT 0,
  `is_active`       TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order`      INT             NOT NULL DEFAULT 0,
  `created_at`      TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  GALLERY ITEMS
-- ============================================================
CREATE TABLE `gallery_items` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`           VARCHAR(255)    NULL DEFAULT NULL,
  `description`     TEXT            NULL DEFAULT NULL,
  `image`           VARCHAR(255)    NOT NULL,
  `image_thumbnail` VARCHAR(255)    NULL DEFAULT NULL,
  `category`        ENUM('food','ambiance','events','team','other') NOT NULL DEFAULT 'food',
  `is_featured`     TINYINT(1)      NOT NULL DEFAULT 0,
  `is_active`       TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order`      INT             NOT NULL DEFAULT 0,
  `created_at`      TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`      TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  EVENTS
-- ============================================================
CREATE TABLE `events` (
  `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`             VARCHAR(255)    NOT NULL,
  `slug`              VARCHAR(255)    NOT NULL,
  `short_description` TEXT            NULL DEFAULT NULL,
  `description`       LONGTEXT        NULL DEFAULT NULL,
  `image`             VARCHAR(255)    NULL DEFAULT NULL,
  `start_date`        DATETIME        NOT NULL,
  `end_date`          DATETIME        NULL DEFAULT NULL,
  `price`             DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `capacity`          INT             NULL DEFAULT NULL,
  `available_seats`   INT             NULL DEFAULT NULL,
  `location`          VARCHAR(255)    NULL DEFAULT NULL,
  `branch_id`         BIGINT UNSIGNED NULL DEFAULT NULL,
  `status`            ENUM('upcoming','ongoing','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  `is_featured`       TINYINT(1)      NOT NULL DEFAULT 0,
  `seo_meta`          JSON            NULL DEFAULT NULL,
  `created_at`        TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`        TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `events_slug_unique` (`slug`),
  KEY `events_status_start_date_index` (`status`, `start_date`),
  CONSTRAINT `events_branch_id_foreign`
    FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  BLOG CATEGORIES
-- ============================================================
CREATE TABLE `blog_categories` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(255)    NOT NULL,
  `slug`        VARCHAR(255)    NOT NULL,
  `description` TEXT            NULL DEFAULT NULL,
  `image`       VARCHAR(255)    NULL DEFAULT NULL,
  `is_active`   TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order`  INT             NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  BLOG POSTS
-- ============================================================
CREATE TABLE `blog_posts` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `blog_category_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `author_id`        BIGINT UNSIGNED NOT NULL,
  `title`            VARCHAR(255)    NOT NULL,
  `slug`             VARCHAR(255)    NOT NULL,
  `excerpt`          TEXT            NULL DEFAULT NULL,
  `content`          LONGTEXT        NOT NULL,
  `featured_image`   VARCHAR(255)    NULL DEFAULT NULL,
  `tags`             JSON            NULL DEFAULT NULL,
  `status`           ENUM('draft','published','scheduled','archived') NOT NULL DEFAULT 'draft',
  `published_at`     TIMESTAMP       NULL DEFAULT NULL,
  `views_count`      INT             NOT NULL DEFAULT 0,
  `allow_comments`   TINYINT(1)      NOT NULL DEFAULT 1,
  `is_featured`      TINYINT(1)      NOT NULL DEFAULT 0,
  `seo_meta`         JSON            NULL DEFAULT NULL,
  `created_at`       TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`       TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_posts_slug_unique` (`slug`),
  KEY `blog_posts_status_published_at_index` (`status`, `published_at`),
  KEY `blog_posts_blog_category_id_status_index` (`blog_category_id`, `status`),
  CONSTRAINT `blog_posts_blog_category_id_foreign`
    FOREIGN KEY (`blog_category_id`) REFERENCES `blog_categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `blog_posts_author_id_foreign`
    FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  NEWSLETTER SUBSCRIBERS
-- ============================================================
CREATE TABLE `newsletter_subscribers` (
  `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email`           VARCHAR(255)    NOT NULL,
  `name`            VARCHAR(255)    NULL DEFAULT NULL,
  `is_active`       TINYINT(1)      NOT NULL DEFAULT 1,
  `token`           VARCHAR(255)    NULL DEFAULT NULL,
  `subscribed_at`   TIMESTAMP       NULL DEFAULT NULL,
  `unsubscribed_at` TIMESTAMP       NULL DEFAULT NULL,
  `created_at`      TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`      TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  CONTACT MESSAGES
-- ============================================================
CREATE TABLE `contact_messages` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(255)    NOT NULL,
  `email`       VARCHAR(255)    NOT NULL,
  `phone`       VARCHAR(20)     NULL DEFAULT NULL,
  `subject`     VARCHAR(255)    NULL DEFAULT NULL,
  `message`     TEXT            NOT NULL,
  `status`      ENUM('unread','read','replied','archived') NOT NULL DEFAULT 'unread',
  `admin_reply` TEXT            NULL DEFAULT NULL,
  `replied_at`  TIMESTAMP       NULL DEFAULT NULL,
  `ip_address`  VARCHAR(45)     NULL DEFAULT NULL,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `contact_messages_status_created_at_index` (`status`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  FAQS
-- ============================================================
CREATE TABLE `faqs` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `question`   VARCHAR(255)    NOT NULL,
  `answer`     TEXT            NOT NULL,
  `category`   VARCHAR(255)    NULL DEFAULT NULL,
  `is_active`  TINYINT(1)      NOT NULL DEFAULT 1,
  `sort_order` INT             NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP       NULL DEFAULT NULL,
  `updated_at` TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  SETTINGS
-- ============================================================
CREATE TABLE `settings` (
  `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `key`         VARCHAR(255)    NOT NULL,
  `value`       LONGTEXT        NULL DEFAULT NULL,
  `type`        VARCHAR(255)    NOT NULL DEFAULT 'text',
  `group`       VARCHAR(255)    NOT NULL DEFAULT 'general',
  `label`       VARCHAR(255)    NULL DEFAULT NULL,
  `description` TEXT            NULL DEFAULT NULL,
  `created_at`  TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`  TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`),
  KEY `settings_group_index` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  COUPONS
-- ============================================================
CREATE TABLE `coupons` (
  `id`                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code`                  VARCHAR(255)    NOT NULL,
  `name`                  VARCHAR(255)    NOT NULL,
  `description`           TEXT            NULL DEFAULT NULL,
  `type`                  ENUM('percentage','fixed','free_delivery') NOT NULL DEFAULT 'percentage',
  `value`                 DECIMAL(10,2)   NOT NULL,
  `minimum_order`         DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `maximum_discount`      DECIMAL(10,2)   NULL DEFAULT NULL,
  `usage_limit`           INT             NULL DEFAULT NULL,
  `usage_count`           INT             NOT NULL DEFAULT 0,
  `usage_per_user`        INT             NOT NULL DEFAULT 1,
  `is_active`             TINYINT(1)      NOT NULL DEFAULT 1,
  `first_order_only`      TINYINT(1)      NOT NULL DEFAULT 0,
  `starts_at`             TIMESTAMP       NULL DEFAULT NULL,
  `expires_at`            TIMESTAMP       NULL DEFAULT NULL,
  `applicable_categories` JSON            NULL DEFAULT NULL,
  `applicable_items`      JSON            NULL DEFAULT NULL,
  `created_at`            TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`            TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`            TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`),
  KEY `coupons_code_is_active_index` (`code`, `is_active`),
  KEY `coupons_expires_at_is_active_index` (`expires_at`, `is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  ORDERS
-- ============================================================
CREATE TABLE `orders` (
  `id`                     BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number`           VARCHAR(255)    NOT NULL,
  `user_id`                BIGINT UNSIGNED NULL DEFAULT NULL,
  `branch_id`              BIGINT UNSIGNED NULL DEFAULT NULL,
  `coupon_id`              BIGINT UNSIGNED NULL DEFAULT NULL,
  `customer_name`          VARCHAR(255)    NOT NULL,
  `customer_email`         VARCHAR(255)    NOT NULL,
  `customer_phone`         VARCHAR(20)     NULL DEFAULT NULL,
  `type`                   ENUM('delivery','pickup','dine_in') NOT NULL DEFAULT 'delivery',
  `delivery_address`       TEXT            NULL DEFAULT NULL,
  `delivery_city`          VARCHAR(255)    NULL DEFAULT NULL,
  `delivery_state`         VARCHAR(255)    NULL DEFAULT NULL,
  `delivery_zip`           VARCHAR(20)     NULL DEFAULT NULL,
  `delivery_instructions`  VARCHAR(255)    NULL DEFAULT NULL,
  `scheduled_for`          DATETIME        NULL DEFAULT NULL,
  `subtotal`               DECIMAL(10,2)   NOT NULL,
  `tax_amount`             DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `delivery_fee`           DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `discount_amount`        DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `tip_amount`             DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `total`                  DECIMAL(10,2)   NOT NULL,
  `currency`               VARCHAR(3)      NOT NULL DEFAULT 'USD',
  `payment_method`         ENUM('stripe','cash','card_on_delivery') NOT NULL DEFAULT 'stripe',
  `payment_status`         ENUM('pending','paid','failed','refunded','partially_refunded') NOT NULL DEFAULT 'pending',
  `stripe_payment_intent_id` VARCHAR(255)  NULL DEFAULT NULL,
  `stripe_charge_id`       VARCHAR(255)    NULL DEFAULT NULL,
  `status`                 ENUM('pending','confirmed','preparing','ready','out_for_delivery','delivered','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `special_instructions`   TEXT            NULL DEFAULT NULL,
  `cancellation_reason`    TEXT            NULL DEFAULT NULL,
  `cancelled_at`           TIMESTAMP       NULL DEFAULT NULL,
  `delivered_at`           TIMESTAMP       NULL DEFAULT NULL,
  `admin_notes`            TEXT            NULL DEFAULT NULL,
  `created_at`             TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`             TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`             TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_user_id_status_index` (`user_id`, `status`),
  KEY `orders_status_created_at_index` (`status`, `created_at`),
  KEY `orders_payment_status_index` (`payment_status`),
  CONSTRAINT `orders_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_branch_id_foreign`
    FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_coupon_id_foreign`
    FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  ORDER ITEMS
-- ============================================================
CREATE TABLE `order_items` (
  `id`                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`             BIGINT UNSIGNED NOT NULL,
  `menu_item_id`         BIGINT UNSIGNED NOT NULL,
  `variant_id`           BIGINT UNSIGNED NULL DEFAULT NULL,
  `name`                 VARCHAR(255)    NOT NULL,
  `variant_name`         VARCHAR(255)    NULL DEFAULT NULL,
  `quantity`             INT             NOT NULL,
  `unit_price`           DECIMAL(10,2)   NOT NULL,
  `total_price`          DECIMAL(10,2)   NOT NULL,
  `selected_addons`      JSON            NULL DEFAULT NULL,
  `special_instructions` TEXT            NULL DEFAULT NULL,
  `created_at`           TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`           TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_menu_item_id_index` (`order_id`, `menu_item_id`),
  CONSTRAINT `order_items_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_menu_item_id_foreign`
    FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `order_items_variant_id_foreign`
    FOREIGN KEY (`variant_id`) REFERENCES `menu_item_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  RESERVATIONS
-- ============================================================
CREATE TABLE `reservations` (
  `id`                     BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reservation_number`     VARCHAR(255)    NOT NULL,
  `user_id`                BIGINT UNSIGNED NULL DEFAULT NULL,
  `branch_id`              BIGINT UNSIGNED NULL DEFAULT NULL,
  `guest_name`             VARCHAR(255)    NOT NULL,
  `guest_email`            VARCHAR(255)    NOT NULL,
  `guest_phone`            VARCHAR(20)     NOT NULL,
  `reservation_date`       DATE            NOT NULL,
  `reservation_time`       TIME            NOT NULL,
  `party_size`             INT             NOT NULL,
  `occasion`               VARCHAR(255)    NULL DEFAULT NULL,
  `special_requests`       TEXT            NULL DEFAULT NULL,
  `high_chair_needed`      TINYINT(1)      NOT NULL DEFAULT 0,
  `wheelchair_accessible`  TINYINT(1)      NOT NULL DEFAULT 0,
  `seating_preference`     VARCHAR(255)    NULL DEFAULT NULL,
  `status`                 ENUM('pending','confirmed','seated','completed','cancelled','no_show') NOT NULL DEFAULT 'pending',
  `cancellation_reason`    TEXT            NULL DEFAULT NULL,
  `confirmed_at`           TIMESTAMP       NULL DEFAULT NULL,
  `cancelled_at`           TIMESTAMP       NULL DEFAULT NULL,
  `deposit_required`       TINYINT(1)      NOT NULL DEFAULT 0,
  `deposit_amount`         DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  `deposit_status`         ENUM('not_required','pending','paid','refunded') NOT NULL DEFAULT 'not_required',
  `stripe_payment_intent_id` VARCHAR(255)  NULL DEFAULT NULL,
  `admin_notes`            TEXT            NULL DEFAULT NULL,
  `table_number`           VARCHAR(255)    NULL DEFAULT NULL,
  `created_at`             TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`             TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`             TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_reservation_number_unique` (`reservation_number`),
  KEY `reservations_reservation_date_status_index` (`reservation_date`, `status`),
  KEY `reservations_user_id_status_index` (`user_id`, `status`),
  CONSTRAINT `reservations_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_branch_id_foreign`
    FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  REVIEWS
-- ============================================================
CREATE TABLE `reviews` (
  `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`             BIGINT UNSIGNED NOT NULL,
  `menu_item_id`        BIGINT UNSIGNED NULL DEFAULT NULL,
  `order_id`            BIGINT UNSIGNED NULL DEFAULT NULL,
  `rating`              INT             NOT NULL,
  `title`               VARCHAR(255)    NULL DEFAULT NULL,
  `content`             TEXT            NULL DEFAULT NULL,
  `images`              JSON            NULL DEFAULT NULL,
  `status`              ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_reply`         TEXT            NULL DEFAULT NULL,
  `replied_at`          TIMESTAMP       NULL DEFAULT NULL,
  `is_verified_purchase` TINYINT(1)     NOT NULL DEFAULT 0,
  `helpful_count`       INT             NOT NULL DEFAULT 0,
  `created_at`          TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`          TIMESTAMP       NULL DEFAULT NULL,
  `deleted_at`          TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_menu_item_id_status_rating_index` (`menu_item_id`, `status`, `rating`),
  UNIQUE KEY `reviews_user_order_item_unique` (`user_id`, `order_id`, `menu_item_id`),
  CONSTRAINT `reviews_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_menu_item_id_foreign`
    FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reviews_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  WISHLISTS
-- ============================================================
CREATE TABLE `wishlists` (
  `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`      BIGINT UNSIGNED NOT NULL,
  `menu_item_id` BIGINT UNSIGNED NOT NULL,
  `created_at`   TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`   TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_id_menu_item_id_unique` (`user_id`, `menu_item_id`),
  CONSTRAINT `wishlists_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlists_menu_item_id_foreign`
    FOREIGN KEY (`menu_item_id`) REFERENCES `menu_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  COUPON USAGES
-- ============================================================
CREATE TABLE `coupon_usages` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `coupon_id`        BIGINT UNSIGNED NOT NULL,
  `user_id`          BIGINT UNSIGNED NULL DEFAULT NULL,
  `order_id`         BIGINT UNSIGNED NULL DEFAULT NULL,
  `discount_applied` DECIMAL(10,2)   NOT NULL,
  `created_at`       TIMESTAMP       NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `coupon_usages_coupon_id_foreign`
    FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `coupon_usages_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `coupon_usages_order_id_foreign`
    FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
--  AUDIT LOGS
-- ============================================================
CREATE TABLE `audit_logs` (
  `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    BIGINT UNSIGNED NULL DEFAULT NULL,
  `action`     VARCHAR(255)    NOT NULL,
  `model_type` VARCHAR(255)    NULL DEFAULT NULL,
  `model_id`   BIGINT UNSIGNED NULL DEFAULT NULL,
  `old_values` JSON            NULL DEFAULT NULL,
  `new_values` JSON            NULL DEFAULT NULL,
  `ip_address` VARCHAR(45)     NULL DEFAULT NULL,
  `user_agent` VARCHAR(255)    NULL DEFAULT NULL,
  `created_at` TIMESTAMP       NULL DEFAULT NULL,
  `updated_at` TIMESTAMP       NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_action_index` (`user_id`, `action`),
  KEY `audit_logs_model_type_model_id_index` (`model_type`, `model_id`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ============================================================
--  SEED DATA
-- ============================================================

-- Roles (Spatie)
INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super-admin', 'web', NOW(), NOW()),
(2, 'admin',       'web', NOW(), NOW()),
(3, 'manager',     'web', NOW(), NOW()),
(4, 'staff',       'web', NOW(), NOW()),
(5, 'customer',    'web', NOW(), NOW());

-- Users
-- Passwords are bcrypt of "password"
INSERT INTO `users` (`id`,`name`,`email`,`email_verified_at`,`password`,`status`,`created_at`,`updated_at`) VALUES
(1, 'Super Admin',        'admin@restaurant.com',   NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active', NOW(), NOW()),
(2, 'Restaurant Manager', 'manager@restaurant.com', NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active', NOW(), NOW()),
(3, 'John Smith',         'john@example.com',       NOW(), '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'active', NOW(), NOW());

-- Assign roles
INSERT INTO `model_has_roles` (`role_id`,`model_type`,`model_id`) VALUES
(1, 'App\\Models\\User', 1),
(3, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 3);

-- Branch
INSERT INTO `branches` (`id`,`name`,`slug`,`description`,`phone`,`email`,`address`,`city`,`state`,`country`,`zip_code`,`latitude`,`longitude`,`is_main`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES
(1,'Fifth Avenue','fifth-avenue','Our flagship location in the heart of Midtown Manhattan.','+1 (212) 555-0198','fifthave@legourmet.com','123 Fifth Avenue','New York','NY','US','10001',40.75800000,-73.98550000,1,1,0,NOW(),NOW());

-- Opening Hours
INSERT INTO `opening_hours` (`branch_id`,`day`,`is_closed`,`open_time`,`close_time`,`created_at`,`updated_at`) VALUES
(1,'monday',   0,'11:00:00','22:30:00',NOW(),NOW()),
(1,'tuesday',  0,'11:00:00','22:30:00',NOW(),NOW()),
(1,'wednesday',0,'11:00:00','22:30:00',NOW(),NOW()),
(1,'thursday', 0,'11:00:00','22:30:00',NOW(),NOW()),
(1,'friday',   0,'11:00:00','23:30:00',NOW(),NOW()),
(1,'saturday', 0,'11:00:00','23:30:00',NOW(),NOW()),
(1,'sunday',   0,'11:00:00','22:00:00',NOW(),NOW());

-- Menu Categories
INSERT INTO `categories` (`id`,`name`,`slug`,`icon`,`is_active`,`show_on_nav`,`sort_order`,`created_at`,`updated_at`) VALUES
(1,'Starters',       'starters',        '🥗',1,1,1,NOW(),NOW()),
(2,'Soups & Salads', 'soups-salads',    '🥣',1,1,2,NOW(),NOW()),
(3,'Main Courses',   'main-courses',    '🍽️',1,1,3,NOW(),NOW()),
(4,'Seafood',        'seafood',         '🦞',1,1,4,NOW(),NOW()),
(5,'Pasta & Risotto','pasta-risotto',   '🍝',1,0,5,NOW(),NOW()),
(6,'Grills',         'grills',          '🥩',1,0,6,NOW(),NOW()),
(7,'Desserts',       'desserts',        '🍮',1,1,7,NOW(),NOW()),
(8,'Beverages',      'beverages',       '🍷',1,1,8,NOW(),NOW());

-- Menu Items
INSERT INTO `menu_items` (`id`,`category_id`,`name`,`slug`,`short_description`,`price`,`sale_price`,`is_featured`,`is_available`,`is_vegetarian`,`is_vegan`,`is_gluten_free`,`is_new`,`is_popular`,`preparation_time`,`availability`,`sort_order`,`image`,`created_at`,`updated_at`) VALUES
(1, 1,'Seared Scallops',         'seared-scallops',          'Pan-seared scallops with cauliflower purée, crispy capers and brown butter.',         24.00, NULL, 1,1,0,0,0,0,1,'25-30 min','all_day',0,'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800',NOW(),NOW()),
(2, 1,'Foie Gras Torchon',       'foie-gras-torchon',        'Silky foie gras with brioche toast, fig compote and Sauternes gel.',                  32.00, NULL, 1,1,0,0,0,0,0,'30-35 min','all_day',1,'https://images.unsplash.com/photo-1540189549336-e6e99eb4b896?auto=format&fit=crop&w=800',NOW(),NOW()),
(3, 1,'Burrata & Heirloom Tomato','burrata-heirloom-tomato', 'Creamy burrata, heirloom tomatoes, basil oil and aged balsamic.',                    18.00,15.00, 0,1,1,1,1,0,1,'15-20 min','all_day',2,'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?auto=format&fit=crop&w=800',NOW(),NOW()),
(4, 1,'Tuna Tartare',            'tuna-tartare',             'Yellowfin tuna, avocado, cucumber, sesame oil and tobiko caviar.',                    26.00, NULL, 1,1,0,0,1,1,0,'20-25 min','all_day',3,'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=800',NOW(),NOW()),
(5, 2,'French Onion Soup',       'french-onion-soup',        'Classic French onion soup with Comté crouton and caramelized onions.',                16.00, NULL, 0,1,1,0,0,0,1,'20-25 min','all_day',0,'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800',NOW(),NOW()),
(6, 2,'Caesar Salad',            'caesar-salad',             'Romaine, house-made Caesar dressing, shaved Parmesan and house croutons.',            17.00, NULL, 0,1,1,0,0,0,1,'10-15 min','all_day',1,'https://images.unsplash.com/photo-1551218808-d2b5a9b2b2b2?auto=format&fit=crop&w=800',NOW(),NOW()),
(7, 3,'Beef Tenderloin',         'beef-tenderloin',          '8oz beef tenderloin, roasted bone marrow, truffle jus and seasonal vegetables.',     68.00, NULL, 1,1,0,0,1,0,1,'35-40 min','dinner',0,'https://images.unsplash.com/photo-1604329760661-99b0a37b5f09?auto=format&fit=crop&w=800',NOW(),NOW()),
(8, 3,'Duck Confit',             'duck-confit',              'Slow-cooked duck leg, cherry gastrique, pommes sarladaises and haricots verts.',     48.00, NULL, 1,1,0,0,0,0,0,'45-50 min','dinner',1,'https://images.unsplash.com/photo-1519864d87eee0?auto=format&fit=crop&w=800',NOW(),NOW()),
(9, 3,'Lamb Rack',               'lamb-rack',                'Herb-crusted rack of lamb with rosemary jus, potato gratin and ratatouille.',        56.00, NULL, 1,1,0,0,0,0,0,'40-45 min','dinner',2,'https://images.unsplash.com/photo-1559847372-788a6e28c2b1?auto=format&fit=crop&w=800',NOW(),NOW()),
(10,3,'Wild Mushroom Risotto',   'wild-mushroom-risotto',    'Arborio rice, wild mushrooms, truffle oil, Parmesan and fresh thyme.',               36.00, NULL, 0,1,1,1,0,0,1,'25-30 min','all_day',3,'https://images.unsplash.com/photo-1536489885935-5d5a81bfcb04?auto=format&fit=crop&w=800',NOW(),NOW()),
(11,4,'Lobster Thermidor',       'lobster-thermidor',        'Atlantic lobster in classic thermidor sauce with gruyère, served with saffron rice.',78.00, NULL, 1,1,0,0,0,0,1,'40-45 min','dinner',0,'https://images.unsplash.com/photo-1565958011703-44f9829ba187?auto=format&fit=crop&w=800',NOW(),NOW()),
(12,4,'Grilled Sea Bass',        'grilled-sea-bass',         'Chilean sea bass, lemon beurre blanc, asparagus and fingerling potatoes.',           52.00, NULL, 1,1,0,0,0,1,0,'30-35 min','dinner',1,'https://images.unsplash.com/photo-1571167566000-3f15c2b9c0e1?auto=format&fit=crop&w=800',NOW(),NOW()),
(13,7,'Chocolate Fondant',       'chocolate-fondant',        'Warm Valrhona chocolate lava cake with vanilla bean ice cream and raspberry coulis.',16.00, NULL, 1,1,1,0,0,0,1,'20-25 min','all_day',0,'https://images.unsplash.com/photo-1549388604-817d15aa0110?auto=format&fit=crop&w=800',NOW(),NOW()),
(14,7,'Crème Brûlée',           'creme-brulee',             'Classic vanilla custard with caramelized sugar crust and seasonal berries.',         14.00, NULL, 0,1,1,0,1,0,1,'15-20 min','all_day',1,'https://images.unsplash.com/photo-1488477181-6e9f4b5b3b3b?auto=format&fit=crop&w=800',NOW(),NOW()),
(15,7,'Tarte Tatin',             'tarte-tatin',              'Upside-down caramelized apple tart with Calvados crème fraîche.',                   15.00, NULL, 0,1,1,0,0,0,0,'20-25 min','all_day',2,'https://images.unsplash.com/photo-1502741338772-89b88b729f18?auto=format&fit=crop&w=800',NOW(),NOW()),
(16,8,'Château Margaux 2018',    'chateau-margaux-2018',     'Premier Grand Cru Classé from Bordeaux. Full-bodied with notes of cassis and cedar.',320.00,NULL, 0,1,1,0,0,0,0,'instant','all_day',0,'https://images.unsplash.com/photo-1548567285-acf8c7e949c5?auto=format&fit=crop&w=800',NOW(),NOW()),
(17,8,'Signature Cocktail',      'signature-cocktail',       'House-infused gin, elderflower liqueur, fresh cucumber and tonic water.',            24.00, NULL, 0,1,1,1,0,1,1,'5-10 min','all_day',1,'https://images.unsplash.com/photo-1514362453360-8f94243c9996?auto=format&fit=crop&w=800',NOW(),NOW());

-- Menu Item Variants (for mains & seafood)
INSERT INTO `menu_item_variants` (`menu_item_id`,`name`,`price`,`is_default`,`is_available`,`sort_order`,`created_at`,`updated_at`) VALUES
(7, 'Regular',88.40,1,1,0,NOW(),NOW()),(7,'Large',88.40,0,1,1,NOW(),NOW()),
(8, 'Regular',48.00,1,1,0,NOW(),NOW()),(8,'Large',62.40,0,1,1,NOW(),NOW()),
(9, 'Regular',56.00,1,1,0,NOW(),NOW()),(9,'Large',72.80,0,1,1,NOW(),NOW()),
(11,'Half',   78.00,1,1,0,NOW(),NOW()),(11,'Whole',140.00,0,1,1,NOW(),NOW()),
(12,'Regular',52.00,1,1,0,NOW(),NOW()),(12,'Large', 67.60,0,1,1,NOW(),NOW());

-- Menu Item Add-ons
INSERT INTO `menu_item_addons` (`menu_item_id`,`name`,`price`,`is_available`,`created_at`,`updated_at`) VALUES
(7,'Truffle Supplement',18.00,1,NOW(),NOW()),(7,'Bone Marrow Extra',8.00,1,NOW(),NOW()),
(13,'Extra Sauce',3.00,1,NOW(),NOW()),(13,'Vanilla Ice Cream',4.00,1,NOW(),NOW()),
(6,'Grilled Chicken',9.00,1,NOW(),NOW()),(6,'Anchovies',4.00,1,NOW(),NOW());

-- Chefs
INSERT INTO `chefs` (`id`,`name`,`slug`,`title`,`specialty`,`experience_years`,`is_featured`,`is_active`,`sort_order`,`bio`,`image`,`created_at`,`updated_at`) VALUES
(1,'Alexandre Dubois','alexandre-dubois','Executive Chef','French Cuisine',20,1,1,0,'With over 20 years of culinary experience at Michelin-starred restaurants across Europe and New York, Alexandre Dubois brings passion, creativity and technical excellence to every dish.','https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=400',NOW(),NOW()),
(2,'Sofia Marchetti','sofia-marchetti','Pastry Chef','Fine Patisserie',12,1,1,1,'With over 12 years of culinary experience at Michelin-starred restaurants across Europe and New York, Sofia Marchetti brings passion, creativity and technical excellence to every dish.','https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=400',NOW(),NOW()),
(3,'James Chen','james-chen','Sous Chef','Asian Fusion',8,1,1,2,'With over 8 years of culinary experience at Michelin-starred restaurants across Europe and New York, James Chen brings passion, creativity and technical excellence to every dish.','https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?auto=format&fit=crop&w=400',NOW(),NOW()),
(4,'Maria Rodriguez','maria-rodriguez','Head Sommelier','Wine & Pairings',15,1,1,3,'With over 15 years of culinary experience at Michelin-starred restaurants across Europe and New York, Maria Rodriguez brings passion, creativity and technical excellence to every dish.','https://images.unsplash.com/photo-1594824476967-48c8b964273f?auto=format&fit=crop&w=400',NOW(),NOW());

-- Testimonials
INSERT INTO `testimonials` (`customer_name`,`customer_title`,`content`,`rating`,`is_featured`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES
('Michael & Sarah Johnson','Anniversary Dinner','An absolutely magical evening. The tasting menu was extraordinary — each course told its own story. The service was impeccable and the atmosphere was perfect for our anniversary.',5,1,1,0,NOW(),NOW()),
('James Whitfield','Business Client','Took important clients here and couldn''t be happier. The private dining room was elegant, the food exceptional and the staff perfectly professional. It sealed the deal!',5,1,1,1,NOW(),NOW()),
('Emma Thornton','Food Blogger','As someone who reviews restaurants professionally, I can say Le Gourmet sets the standard. The sourcing, execution and presentation are all flawless.',5,1,1,2,NOW(),NOW()),
('Robert & Patricia Lee','Regular Guests','We''ve been coming here every month for three years. The consistency is what sets Le Gourmet apart — every visit feels like the first time.',5,1,1,3,NOW(),NOW()),
('Dr. Amanda Chen','Verified Guest','The tasting menu with wine pairings is a true culinary journey. Maria''s sommelier suggestions were spot-on and took each course to another level.',5,1,1,4,NOW(),NOW()),
('David & Claire Williams','Birthday Celebration','They made our special day truly unforgettable. The personalized menu, the surprise dessert with candles and the warm, attentive staff made it magical.',5,1,1,5,NOW(),NOW());

-- Gallery Items
INSERT INTO `gallery_items` (`title`,`image`,`category`,`is_featured`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES
('Seared Scallops',     'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800','food',    1,1,0,NOW(),NOW()),
('Chef''s Tasting Plate','https://images.unsplash.com/photo-1540189549336-e6e99eb4b896?auto=format&fit=crop&w=800','food',    1,1,1,NOW(),NOW()),
('Main Dining Room',    'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800','ambiance',1,1,2,NOW(),NOW()),
('Evening Ambiance',    'https://images.unsplash.com/photo-1424847651672-bf20a4b0982b?auto=format&fit=crop&w=800','ambiance',0,1,3,NOW(),NOW()),
('Lobster Thermidor',   'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=800','food',    0,1,4,NOW(),NOW()),
('Our Team',            'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=800','team',    0,1,5,NOW(),NOW()),
('Private Dining',      'https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=800','ambiance',0,1,6,NOW(),NOW()),
('Chocolate Fondant',   'https://images.unsplash.com/photo-1549388604-817d15aa0110?auto=format&fit=crop&w=800','food',    0,1,7,NOW(),NOW()),
('Wine Evening',        'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=800','events',  0,1,8,NOW(),NOW());

-- Events
INSERT INTO `events` (`title`,`slug`,`short_description`,`description`,`price`,`capacity`,`available_seats`,`branch_id`,`start_date`,`status`,`is_featured`,`image`,`created_at`,`updated_at`) VALUES
('Bordeaux Wine Tasting Evening','bordeaux-wine-tasting-evening','An exclusive evening exploring the finest Bordeaux vintages.','<p>Join us for this exclusive event featuring the finest ingredients and exceptional hospitality.</p>',95.00,30,30,1,DATE_ADD(NOW(), INTERVAL 14 DAY),'upcoming',1,'https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&w=800',NOW(),NOW()),
('Chef''s Table: Farm to Fork','chefs-table-farm-to-fork','An intimate dining experience with our Executive Chef.','<p>An intimate 12-seat dinner where Chef Alexandre takes you on a journey through seasonal ingredients.</p>',185.00,12,12,1,DATE_ADD(NOW(), INTERVAL 21 DAY),'upcoming',1,'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800',NOW(),NOW()),
('Valentine''s Day Special Menu','valentines-day-special-menu','A romantic evening for two with our special Valentine''s menu.','<p>Celebrate love with a bespoke five-course menu, champagne on arrival and live music.</p>',0.00,80,80,1,DATE_ADD(NOW(), INTERVAL 30 DAY),'upcoming',0,'https://images.unsplash.com/photo-1559847372-788a6e28c2b1?auto=format&fit=crop&w=800',NOW(),NOW()),
('Sunday Jazz Brunch','sunday-jazz-brunch','Live jazz, free-flowing Champagne and seasonal brunch dishes.','<p>Start your Sunday in style with live jazz, seasonal brunch dishes and free-flowing Champagne.</p>',65.00,50,50,1,DATE_ADD(NOW(), INTERVAL 7 DAY),'upcoming',0,'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800',NOW(),NOW());

-- Coupons
INSERT INTO `coupons` (`code`,`name`,`description`,`type`,`value`,`minimum_order`,`usage_limit`,`is_active`,`expires_at`,`created_at`,`updated_at`) VALUES
('WELCOME15','Welcome Discount','15% off your first order','percentage',15.00,30.00,500,1,DATE_ADD(NOW(), INTERVAL 6 MONTH),NOW(),NOW()),
('SAVE10','$10 Off','$10 off orders over $60','fixed',10.00,60.00,NULL,1,DATE_ADD(NOW(), INTERVAL 3 MONTH),NOW(),NOW()),
('FREESHIP','Free Delivery','Free delivery on any order','free_delivery',0.00,0.00,NULL,1,DATE_ADD(NOW(), INTERVAL 1 MONTH),NOW(),NOW());

-- Blog Categories
INSERT INTO `blog_categories` (`id`,`name`,`slug`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES
(1,'Culinary Stories','culinary-stories',1,0,NOW(),NOW()),
(2,'Wine & Pairings', 'wine-pairings',   1,1,NOW(),NOW()),
(3,'Chef''s Notes',   'chefs-notes',     1,2,NOW(),NOW());

-- Blog Posts
INSERT INTO `blog_posts` (`blog_category_id`,`author_id`,`title`,`slug`,`excerpt`,`content`,`status`,`published_at`,`is_featured`,`tags`,`featured_image`,`created_at`,`updated_at`) VALUES
(1,1,'The Art of the Perfect Tasting Menu','the-art-of-the-perfect-tasting-menu','An exploration of culinary excellence and the stories behind our kitchen.','<p>At Le Gourmet, every dish is a journey. Our chefs source only the finest seasonal ingredients from trusted local farms and international purveyors.</p><p>The process begins weeks in advance, with our culinary team visiting farmers markets, meeting with suppliers, and tasting hundreds of ingredients to find the exceptional few that make it onto our plates.</p>','published',DATE_SUB(NOW(), INTERVAL 0 DAY),1,'["fine dining","culinary arts","tasting menu"]','https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=800',NOW(),NOW()),
(1,1,'Sourcing Our Seasonal Ingredients','sourcing-our-seasonal-ingredients','How we work with local farmers and artisan producers to bring the best to your plate.','<p>Seasonality is at the heart of everything we do at Le Gourmet. Each season brings with it a new palette of flavors, textures, and inspirations.</p><p>We partner with over 30 local farms and artisan producers who share our commitment to quality and sustainability.</p>','published',DATE_SUB(NOW(), INTERVAL 7 DAY),0,'["farm to table","seasonal","ingredients"]','https://images.unsplash.com/photo-1540189549336-e6e99eb4b896?auto=format&fit=crop&w=800',NOW(),NOW()),
(2,1,'Burgundy vs Bordeaux: A Sommelier''s Guide','burgundy-vs-bordeaux-sommeliers-guide','Maria Rodriguez demystifies two of France''s greatest wine regions.','<p>Few debates in the wine world are as enduring — or as passionately fought — as Burgundy versus Bordeaux. Both regions produce some of the world''s most coveted wines, yet they could hardly be more different.</p><p>As our Head Sommelier, I''ve spent years exploring both regions and curating our cellar to reflect the very best of each.</p>','published',DATE_SUB(NOW(), INTERVAL 14 DAY),0,'["wine","burgundy","bordeaux","sommelier"]','https://images.unsplash.com/photo-1516594798947-e65505dbb29d?auto=format&fit=crop&w=800',NOW(),NOW());

-- FAQs
INSERT INTO `faqs` (`question`,`answer`,`category`,`is_active`,`sort_order`,`created_at`,`updated_at`) VALUES
('Do you accept walk-ins?','Yes, we do accept walk-ins based on availability. However, we strongly recommend reservations, especially for weekends and special occasions.','Reservations',1,0,NOW(),NOW()),
('What is your cancellation policy?','We ask for at least 24 hours notice for cancellations. Late cancellations or no-shows may incur a fee equal to the deposit amount.','Reservations',1,1,NOW(),NOW()),
('Do you cater to dietary requirements?','Absolutely. Please inform us of any allergies or dietary requirements when booking. Our kitchen team will do everything possible to accommodate you.','Menu',1,2,NOW(),NOW()),
('Is there a dress code?','We maintain a smart casual dress code. Jacket required for gentlemen in our main dining room on weekends and holidays.','General',1,3,NOW(),NOW()),
('Do you offer private dining?','Yes, our private dining room accommodates up to 20 guests and is ideal for business dinners, celebrations and special events. Contact us for details.','General',1,4,NOW(),NOW()),
('What payment methods do you accept?','We accept all major credit cards (Visa, Mastercard, American Express), Apple Pay, Google Pay, and cash.','Payments',1,5,NOW(),NOW()),
('Can you accommodate large groups?','Yes, for groups of 8 or more, please contact us directly to discuss menu options, pricing and reservations.','Reservations',1,6,NOW(),NOW()),
('Is parking available?','Street parking is available nearby. We recommend nearby parking garages on 5th Ave. Valet parking is available on Friday and Saturday evenings.','General',1,7,NOW(),NOW());

-- Settings
INSERT INTO `settings` (`key`,`value`,`type`,`group`,`created_at`,`updated_at`) VALUES
('restaurant_name',       'Le Gourmet',                          'text','general',NOW(),NOW()),
('restaurant_phone',      '+1 (212) 555-0198',                   'text','general',NOW(),NOW()),
('restaurant_email',      'hello@legourmet.com',                 'text','general',NOW(),NOW()),
('restaurant_address',    '123 Fifth Avenue, New York, NY 10001','text','general',NOW(),NOW()),
('restaurant_city',       'New York',                            'text','general',NOW(),NOW()),
('restaurant_state',      'NY',                                  'text','general',NOW(),NOW()),
('restaurant_country',    'US',                                  'text','general',NOW(),NOW()),
('restaurant_zip',        '10001',                               'text','general',NOW(),NOW()),
('restaurant_cuisine',    'Contemporary American',               'text','general',NOW(),NOW()),
('restaurant_price_range','$$$$',                                'text','general',NOW(),NOW()),
('tax_rate',              '8.5',                                 'text','orders', NOW(),NOW()),
('delivery_fee',          '4.99',                                'text','orders', NOW(),NOW()),
('free_delivery_minimum', '50',                                  'text','orders', NOW(),NOW()),
('reservation_deposit_required','0',                             'text','reservations',NOW(),NOW()),
('reservation_deposit_amount','25',                              'text','reservations',NOW(),NOW()),
('max_table_capacity',    '100',                                 'text','reservations',NOW(),NOW()),
('seo_site_title',        'Le Gourmet — Fine Dining NYC',        'text','seo',    NOW(),NOW()),
('seo_meta_description',  'Experience contemporary American cuisine at its finest. Award-winning chefs, seasonal ingredients, and an atmosphere of elegant sophistication.','text','seo',NOW(),NOW()),
('hero_title',            "Where Every\nMeal Tells\na Story",    'text','general',NOW(),NOW()),
('hero_eyebrow',          'Fine Dining Experience',              'text','general',NOW(),NOW()),
('hero_subtitle',         'Savor the finest ingredients crafted by award-winning chefs in an atmosphere of timeless elegance.','text','general',NOW(),NOW()),
('about_years',           '15',                                  'text','general',NOW(),NOW()),
('stat_years',            '15+',                                 'text','general',NOW(),NOW()),
('stat_dishes',           '200+',                                'text','general',NOW(),NOW()),
('stat_awards',           '12',                                  'text','general',NOW(),NOW()),
('stat_guests',           '50K+',                                'text','general',NOW(),NOW()),
('social_facebook',       'https://facebook.com',               'text','social', NOW(),NOW()),
('social_instagram',      'https://instagram.com',              'text','social', NOW(),NOW()),
('social_twitter',        'https://twitter.com',                'text','social', NOW(),NOW()),
('footer_tagline',        'Where every meal is a masterpiece. Experience fine dining crafted with passion and the finest ingredients.','text','appearance',NOW(),NOW());

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  DONE
--  Default credentials:
--    admin@restaurant.com   / password
--    manager@restaurant.com / password
--    john@example.com       / password
-- ============================================================
