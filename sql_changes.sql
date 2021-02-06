
/***:- 19-05-2020  -:****/
ALTER TABLE `admin_masters` ADD `remember_token` VARCHAR(191) NULL AFTER `password`;

/***:-  27-05-2020  -:****/
ALTER TABLE `group_masters` ADD `ordering` INT NULL AFTER `id`;

/***:-  28-05-2020  -:****/

ALTER TABLE `activity_masters` ADD `ordering` INT NULL AFTER `id`;
ALTER TABLE `topic_masters` ADD `ordering` INT NULL AFTER `id`;


/****:- 01-06-2020 -:****/

ALTER TABLE `patient_masters` CHANGE `lastname` `lastname` CHAR(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;

/****:- 24-06-2020 -:****/

ALTER TABLE `meeting_rosters` ADD `joinURL` VARCHAR(191) NULL AFTER `meeting_code`, ADD `startURL` VARCHAR(191) NULL AFTER `joinURL`;

ALTER TABLE `meeting_rosters` ADD `password` VARCHAR(191) NULL AFTER `startURL`;

ALTER TABLE `meeting_rosters` CHANGE `joinURL` `joinURL` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL, CHANGE `startURL` `startURL` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;

/*****:- 03-07-2020 -:*****/
ALTER TABLE `meeting_rosters` CHANGE `meeting_code` `meeting_code` VARCHAR(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL;

ALTER TABLE `meeting_rosters` CHANGE `startURL` `meetingUri` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;
ALTER TABLE `meeting_rosters` CHANGE `password` `responseEncode` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL;


/*****:- 06-07-2020  -:*****/
ALTER TABLE `meeting_rosters` ADD `call_status` BOOLEAN NOT NULL DEFAULT FALSE COMMENT '1=>call ended, 0=>call not start' AFTER `responseEncode`;

/*****:- 08-07-2020  -:*****/
ALTER TABLE `meeting_rosters` ADD `end_time` TIMESTAMP NULL AFTER `datetime`;
ALTER TABLE `meeting_rosters` CHANGE `call_status` `call_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '0=>call not start 1=>call ended, 2=>regenerated link';

ALTER TABLE `meeting_rosters` CHANGE `call_status` `call_status` TINYINT(1) NOT NULL DEFAULT '0' COMMENT '\"Pending\" untill a meeting join url is generated. [0] \"Ended\" if the moderator has ended a meeting.[1] \"Meeting link generted\" after meeting url is generated.[2] \"Meeting link regenerted\" after meeting url is generated.[3]';



/***:- 14-07-2020 -:****/
ALTER TABLE `admin_masters` ADD `phone_number` VARCHAR(191) NULL AFTER `email`;

/****:- 22-07-2020 -:***/
ALTER TABLE `meeting_rosters` ADD `call_attendance` BOOLEAN NOT NULL DEFAULT FALSE COMMENT '0=not received, 1=received' AFTER `call_status`;
