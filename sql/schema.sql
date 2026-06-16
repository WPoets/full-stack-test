-- =====================================================================
--  DelphianLogic in Action — database schema + seed data
--  Engine: MySQL 5.7+/8.0 (InnoDB, utf8mb4)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `delphianlogic`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `delphianlogic`;

-- ---------------------------------------------------------------------
--  tabs : Column 1 entries (Learning / Technology / Communication).
--         Each tab owns its own slider in Column 2.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `tabs` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120)  NOT NULL,
  `icon`       VARCHAR(255)  NOT NULL DEFAULT '',   -- relative path to svg icon
  `sort_order` INT           NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
                             ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_tabs_sort` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  slides : Column 2 content. Each slide belongs to one tab and carries
--           the synced 1:1 image rendered in Column 3.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `slides` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tab_id`      INT UNSIGNED NOT NULL,
  `eyebrow`     VARCHAR(180)  NOT NULL DEFAULT '',  -- small uppercase label
  `title`       VARCHAR(255)  NOT NULL,
  `description` TEXT          NOT NULL,
  `link_text`   VARCHAR(120)  NOT NULL DEFAULT 'Learn More',
  `link_url`    VARCHAR(512)  NOT NULL DEFAULT '#',
  `image`       VARCHAR(512)  NOT NULL DEFAULT '',  -- Column 3 image (1:1)
  `sort_order`  INT           NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
                              ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_slides_tab` (`tab_id`, `sort_order`),
  CONSTRAINT `fk_slides_tab`
    FOREIGN KEY (`tab_id`) REFERENCES `tabs` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================================
--  Seed data (idempotent: clears then repopulates)
-- =====================================================================
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE `slides`;
TRUNCATE TABLE `tabs`;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO `tabs` (`id`, `name`, `icon`, `sort_order`) VALUES
  (1, 'Learning',      'assets/images/DL-learning.svg',      1),
  (2, 'Technology',    'assets/images/DL-technology.svg',    2),
  (3, 'Communication', 'assets/images/DL-communication.svg', 3);

INSERT INTO `slides`
  (`tab_id`, `eyebrow`, `title`, `description`, `link_text`, `link_url`, `image`, `sort_order`)
VALUES
  -- Learning
  (1, 'Digital Learning Infrastructure',
      'Usability enhancement and Training for Transaction Portal for Customers',
      'Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Aenean commodo ligula eget dolor.',
      'Learn More', '#', 'assets/images/DL-Learning-1.jpg', 1),
  (1, 'Digital Learning Infrastructure',
      'Blended Learning Programs that Scale Across Teams',
      'Curabitur ullamcorper ultricies nisi. Nam eget dui. Etiam rhoncus maecenas tempus.',
      'Learn More', '#', 'assets/images/DL-Learning-1.jpg', 2),
  (1, 'Digital Learning Infrastructure',
      'Measurable Outcomes with Continuous Assessment',
      'Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem nulla consequat.',
      'Learn More', '#', 'assets/images/DL-Learning-1.jpg', 3),

  -- Technology
  (2, 'Enterprise Technology',
      'Cloud-native Platforms Built for Scale and Resilience',
      'Aenean massa. Cum sociis natoque penatibus et magnis dis parturient montes nascetur.',
      'Learn More', '#', 'assets/images/DL-Technology.jpg', 1),
  (2, 'Enterprise Technology',
      'Secure Integrations Across Your Digital Ecosystem',
      'Nulla consequat massa quis enim. Donec pede justo, fringilla vel, aliquet nec vulputate.',
      'Learn More', '#', 'assets/images/DL-Technology.jpg', 2),
  (2, 'Enterprise Technology',
      'Automation that Reduces Operational Overhead',
      'Vivamus elementum semper nisi. Aenean vulputate eleifend tellus aenean leo ligula.',
      'Learn More', '#', 'assets/images/DL-Technology.jpg', 3),

  -- Communication
  (3, 'Connected Communication',
      'Unified Messaging for Distributed Customer Teams',
      'Phasellus viverra nulla ut metus varius laoreet. Quisque rutrum aenean imperdiet.',
      'Learn More', '#', 'assets/images/DL-Communication.jpg', 1),
  (3, 'Connected Communication',
      'Real-time Collaboration Without the Friction',
      'Etiam ultricies nisi vel augue. Curabitur ullamcorper ultricies nisi nam eget dui.',
      'Learn More', '#', 'assets/images/DL-Communication.jpg', 2),
  (3, 'Connected Communication',
      'Engagement Insights that Drive Better Decisions',
      'Maecenas tempus, tellus eget condimentum rhoncus, sem quam semper libero sit amet.',
      'Learn More', '#', 'assets/images/DL-Communication.jpg', 3);
