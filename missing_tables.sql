-- =====================================================================
-- missing_tables.sql — 「住」展示版補齊資料表與測試資料
-- 匯入方式：phpMyAdmin → 左側選 rental_system → 上方「匯入」→ 選此檔 → 執行
-- （也可不選資料庫直接匯入，下方會自動建立／切換到 rental_system）
--
-- 可安全重複匯入：使用 CREATE TABLE IF NOT EXISTS 與 INSERT IGNORE，
-- 不會刪除或覆蓋你既有的資料（包含 rental_applications）。
--
-- 資料表 / 使用頁面：
--   houses        上傳房源、制訂電子契約、確認電子簽約、租期與繳費、審核租金繳費、評價與續租、決策分析結果
--   e_contracts   制訂電子契約、確認電子簽約、租期與繳費
--   rent_payments 租期與繳費、審核租金繳費、功能選單（待處理筆數）
--   reviews       評價與續租、房源決策分析（學長姐心得）
--
-- 關聯說明：e_contracts.tenant_id 與 rent_payments.tenant_id
--          都對應 rental_applications.application_id（申請人編號）
-- =====================================================================

SET NAMES utf8mb4;
SET time_zone = "+08:00";

CREATE DATABASE IF NOT EXISTS `rental_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `rental_system`;

-- ---------------------------------------------------------------------
-- 1. houses 房源
--    id 1~5 與 search.php 內建的 5 間房源（含學長姐心得）一一對應
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `houses` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `title`       varchar(255) NOT NULL                COMMENT '房源標題',
  `address`     varchar(255) DEFAULT NULL            COMMENT '房源地址',
  `price`       int(11)      NOT NULL DEFAULT 0      COMMENT '月租金',
  `type`        varchar(50)  DEFAULT NULL            COMMENT '房型',
  `description` text         DEFAULT NULL            COMMENT '描述',
  `equipment`   text         DEFAULT NULL            COMMENT '設備清單（逗號分隔）',
  `photos`      text         DEFAULT NULL            COMMENT '照片路徑',
  `trans_score` int(11)      NOT NULL DEFAULT 7      COMMENT '交通分 0-10',
  `mate_score`  int(11)      NOT NULL DEFAULT 8      COMMENT '學長姐推薦分 0-10',
  `equip_score` int(11)      NOT NULL DEFAULT 0      COMMENT '設備分 0-10',
  `created_at`  timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `houses`
  (`id`, `title`, `address`, `price`, `type`, `description`, `equipment`, `trans_score`, `mate_score`, `equip_score`) VALUES
  (1, '聯合栗寶',     '苗栗縣苗栗市恭敬里聯大2號旁',   4500, '雅房',     '離校區步行約 5 分鐘，採光佳，適合想多睡一點的同學。',       '冷氣, 書桌, 衣櫃, 網路, 熱水器, 床',                         9, 8,  6),
  (2, '聯合天地',     '苗栗縣苗栗市南勢里聯大路88號',   5200, '獨立套房', '生活機能佳，下樓就是宵夜街，公車站就在門口。',             '冷氣, 書桌, 衣櫃, 網路, 熱水器, 床, 冰箱',                  10, 8,  7),
  (3, '台糖苗栗學苑', '苗栗縣苗栗市嘉盛里台糖路12號',   4200, '雅房',     '有警衛代收包裹，安全性高，環境安靜。',                       '冷氣, 書桌, 衣櫃, 網路, 熱水器, 床',                         7, 9,  6),
  (4, '陽光比佛利',   '苗栗縣苗栗市新英里中正路520號', 8000, '獨立套房', '全新裝潢、變頻冷氣與全套家電，預算充足的首選。',             '冷氣, 書桌, 衣櫃, 網路, 熱水器, 床, 冰箱, 洗衣機, 電視, 陽台', 4, 9, 10),
  (5, '松園',         '苗栗縣苗栗市文山里松園街35號',   6500, '分租套房', '設備齊全、空間寬敞，附近有大型超市。',                       '冷氣, 書桌, 衣櫃, 網路, 熱水器, 床, 冰箱, 洗衣機, 陽台',       4, 8,  9);

-- ---------------------------------------------------------------------
-- 2. e_contracts 電子契約
--    status：0 = 待租客簽署、1 = 已簽署生效
--    l_signature / t_signature：簽名圖片（data URI 字串）
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `e_contracts` (
  `id`               int(11)      NOT NULL AUTO_INCREMENT,
  `house_id`         int(11)      NOT NULL               COMMENT '房源 houses.id',
  `tenant_id`        int(11)      DEFAULT NULL           COMMENT '承租人 rental_applications.application_id',
  `landlord_name`    varchar(50)  DEFAULT NULL,
  `landlord_phone`   varchar(20)  DEFAULT NULL,
  `landlord_address` varchar(255) DEFAULT NULL,
  `start_date`       date         NOT NULL,
  `end_date`         date         NOT NULL,
  `rent_amount`      int(11)      NOT NULL DEFAULT 0,
  `deposit_amount`   int(11)      NOT NULL DEFAULT 0,
  `fees_detail`      text         DEFAULT NULL,
  `special_terms`    text         DEFAULT NULL,
  `l_signature`      longtext     DEFAULT NULL           COMMENT '房東簽名',
  `t_signature`      longtext     DEFAULT NULL           COMMENT '租客簽名',
  `status`           tinyint(1)   NOT NULL DEFAULT 0     COMMENT '0=待簽署 1=已簽署',
  `signed_at`        datetime     DEFAULT NULL,
  `created_at`       timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `house_id` (`house_id`),
  KEY `tenant_id` (`tenant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `e_contracts`
  (`id`, `house_id`, `tenant_id`, `landlord_name`, `landlord_phone`, `landlord_address`, `start_date`, `end_date`,
   `rent_amount`, `deposit_amount`, `fees_detail`, `special_terms`, `l_signature`, `t_signature`, `status`, `signed_at`) VALUES
  -- 已簽署：王小美（申請編號 1）→ 「租期與繳費」會顯示這份合約
  (1, 1, 1, '王大明', '0912-345-678', '苗栗縣苗栗市恭敬里聯大1號', '2026-09-15', '2027-09-14',
   4500, 9000, '電費一度5元，含水費、網路及第四台', '室內全面禁菸、禁止飼養寵物，退租時需恢復原狀。',
   'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMTAwIj48cmVjdCB3aWR0aD0iMzAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2ZmZiIvPjx0ZXh0IHg9IjMwIiB5PSI2NSIgZm9udC1zaXplPSI0NCIgZm9udC1mYW1pbHk9IkRGS2FpLVNCLCBLYWlUaSwgc2VyaWYiIGZpbGw9IiMxYTFhMWEiPueOi+Wkp+aYjjwvdGV4dD48cGF0aCBkPSJNMjUgNzggQyA5MCA5MiwgMTkwIDcwLCAyNzAgODIiIHN0cm9rZT0iIzFhMWExYSIgc3Ryb2tlLXdpZHRoPSIyIiBmaWxsPSJub25lIi8+PC9zdmc+', 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMTAwIj48cmVjdCB3aWR0aD0iMzAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2ZmZiIvPjx0ZXh0IHg9IjMwIiB5PSI2NSIgZm9udC1zaXplPSI0NCIgZm9udC1mYW1pbHk9IkRGS2FpLVNCLCBLYWlUaSwgc2VyaWYiIGZpbGw9IiMxYTFhMWEiPumZs+etseeOsjwvdGV4dD48cGF0aCBkPSJNMjUgNzggQyA5MCA5MiwgMTkwIDcwLCAyNzAgODIiIHN0cm9rZT0iIzFhMWExYSIgc3Ryb2tlLXdpZHRoPSIyIiBmaWxsPSJub25lIi8+PC9zdmc+', 1, '2026-09-14 15:20:00'),
  -- 待簽署：吳家豪（申請編號 7）→ 「確認電子簽約」可現場示範手寫簽名
  (2, 1, 7, '王大明', '0912-345-678', '苗栗縣苗栗市恭敬里聯大1號', '2026-12-15', '2027-12-14',
   4500, 9000, '電費一度5元，含水費、網路及第四台', '室內全面禁菸、禁止飼養寵物，退租時需恢復原狀。',
   'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMTAwIj48cmVjdCB3aWR0aD0iMzAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2ZmZiIvPjx0ZXh0IHg9IjMwIiB5PSI2NSIgZm9udC1zaXplPSI0NCIgZm9udC1mYW1pbHk9IkRGS2FpLVNCLCBLYWlUaSwgc2VyaWYiIGZpbGw9IiMxYTFhMWEiPueOi+Wkp+aYjjwvdGV4dD48cGF0aCBkPSJNMjUgNzggQyA5MCA5MiwgMTkwIDcwLCAyNzAgODIiIHN0cm9rZT0iIzFhMWExYSIgc3Ryb2tlLXdpZHRoPSIyIiBmaWxsPSJub25lIi8+PC9zdmc+', NULL, 0, NULL);

-- ---------------------------------------------------------------------
-- 3. rent_payments 租金繳費紀錄
--    status：unpaid / pending（待房東審核）/ paid（已入帳）
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `rent_payments` (
  `id`                int(11)      NOT NULL AUTO_INCREMENT,
  `house_id`          int(11)      DEFAULT NULL,
  `tenant_id`         int(11)      DEFAULT NULL  COMMENT '承租人 rental_applications.application_id',
  `amount`            int(11)      DEFAULT NULL,
  `status`            enum('unpaid','pending','paid') NOT NULL DEFAULT 'pending',
  `pay_method`        enum('transfer','cash') DEFAULT NULL,
  `account_last_five` varchar(5)   DEFAULT NULL,
  `proof_img`         varchar(255) DEFAULT NULL,
  `created_at`        timestamp    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `rent_payments`
  (`id`, `house_id`, `tenant_id`, `amount`, `status`, `pay_method`, `account_last_five`, `proof_img`, `created_at`) VALUES
  (1, 1, 1, 4500, 'paid',    'transfer', '12345', 'uploads/demo_proof.svg', '2026-10-05 09:12:00'),
  (2, 1, 1, 4500, 'pending', 'transfer', '12345', 'uploads/demo_proof.svg', '2026-11-05 10:30:00'),
  (3, 1, 1, 4500, 'pending', 'cash',     NULL,    NULL,                     '2026-12-05 18:45:00');

-- ---------------------------------------------------------------------
-- 4. reviews 學長姐評價
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reviews` (
  `id`         int(11)     NOT NULL AUTO_INCREMENT,
  `house_id`   int(11)     NOT NULL,
  `user_name`  varchar(50) NOT NULL DEFAULT '匿名學長姐',
  `comment`    text        NOT NULL,
  `created_at` datetime    NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `house_id` (`house_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT IGNORE INTO `reviews` (`id`, `house_id`, `user_name`, `comment`, `created_at`) VALUES
  (1, 1, '匿名學長姐', '【評分：4 星 / 續租意願：會續租】\n離校區真的很近，每天可以多睡10分鐘。雖然設備普通但採光還不錯！', '2026-06-20 21:10:00'),
  (2, 2, '匿名學長姐', '【評分：4 星 / 續租意願：考慮中】\n生活機能超棒，下樓就是宵夜街。缺點是晚上偶爾會有摩托車聲。',     '2026-07-02 13:25:00'),
  (3, 4, '匿名學長姐', '【評分：5 星 / 續租意願：會續租】\n預算夠的話這間真的是首選，設備全都是變頻冷氣。除了貴沒有其他缺點。', '2026-07-15 19:40:00');
