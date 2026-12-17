CREATE TABLE `ssht_nutrition_order` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nutrition_order_idIHS` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `encounter_idIHS` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intent` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `patient_idIHS` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `petugas_idIHS` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dateTime` datetime DEFAULT NULL,
  `excludeFoodModifier` text COLLATE utf8mb4_unicode_ci,
  `oralDiet_nutrient` text COLLATE utf8mb4_unicode_ci,
  `oralDiet_type` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_nutrition_order_idIHS` (`nutrition_order_idIHS`),
  KEY `idx_encounter_idIHS` (`encounter_idIHS`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
