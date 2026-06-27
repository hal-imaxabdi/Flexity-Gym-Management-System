USE `my-gym`;

-- ------------------------------------------------------------
-- 1) 50 TEST USERS (skips any that already exist)
-- ------------------------------------------------------------
INSERT IGNORE INTO `users` (`name`, `email`, `password`, `role`) VALUES
('James Smith', 'test_user_01@flexitytest.com', '$2y$10$mt7yW5uFVP81TbS2hZmsZedfxIM3LbVlufmyFdwqpOHKYVpKON4Ia', 'user'),
('Mary Johnson', 'test_user_02@flexitytest.com', '$2y$10$whoUIfX68z9NJtSOmQKmouFDEBYk2qPju./IJutnCUDkCM17kvMW.', 'user'),
('John Williams', 'test_user_03@flexitytest.com', '$2y$10$OxYP/aEk4TcGbL7Az4snquR0E5XWhOGoIVxXazHVyB8byZNbKPB9G', 'user'),
('Patricia Brown', 'test_user_04@flexitytest.com', '$2y$10$lUrNq.hVnvBwyMF4GH7iy.hXYH7MePgT8iI.d76NhjrIBtTFCCDFq', 'user'),
('Robert Jones', 'test_user_05@flexitytest.com', '$2y$10$sEQ8QYdUpqmcW4NW4/xAhetq9UoD1WBBZTCFO9dlLrsYrDO1Z3nBq', 'user'),
('Jennifer Garcia', 'test_user_06@flexitytest.com', '$2y$10$2PXaafAOoo9i5fLUd6vpX.3qefZt0YukmKA3h6COa4dPAyYiE/NsG', 'user'),
('Michael Miller', 'test_user_07@flexitytest.com', '$2y$10$0XYPcKi0wwDm/POoy9RryuPSK.HU0JcMFVXS/X/ceie8wCh0r6u6O', 'user'),
('Linda Davis', 'test_user_08@flexitytest.com', '$2y$10$DdSki3B3wU770bNAavkdWeNZOONG3fRDADFpftXd5dcE4/Lcaf6tS', 'user'),
('William Rodriguez', 'test_user_09@flexitytest.com', '$2y$10$s1hlft7vBymGEurEr3DFcOvtZrbv56OGMgx.p6.fjk6sCyZTBrKvG', 'user'),
('Elizabeth Martinez', 'test_user_10@flexitytest.com', '$2y$10$yDS1swDLV1YQHIL6ufJqTuVJJPYL1XkcN6enfaKUcsZsc7R9avic.', 'user'),
('David Hernandez', 'test_user_11@flexitytest.com', '$2y$10$F/rOGXYhWQQkapoSjxol5e9cX5ThtINooKu8DCbZv7/wWszX8H6WC', 'user'),
('Barbara Lopez', 'test_user_12@flexitytest.com', '$2y$10$L6t8Zfg6m4LazclaLUJifeyxYgZBkwldDpb.BnRkwqhUo0EASNh82', 'user'),
('Richard Gonzalez', 'test_user_13@flexitytest.com', '$2y$10$shqwUTXH3DCOeXuI9KkZs.h49n.330Jfp4dMBAOd1OvYhR018dpbe', 'user'),
('Susan Wilson', 'test_user_14@flexitytest.com', '$2y$10$CACVNp0ZasMf2RhVocxRv.UO0x8Ky9WAL2jqxyy.GN.gI7GEvB9lK', 'user'),
('Joseph Anderson', 'test_user_15@flexitytest.com', '$2y$10$9WrnQj2k1UKy8I8oT/WI8O3D99usmjEJHr6lWeUM0CJtmuLYuJyVa', 'user'),
('Jessica Thomas', 'test_user_16@flexitytest.com', '$2y$10$TfPAAuw/8YDc9yuWLHY.U.a0H.HrIEUWhtRMhwA9iXht3C1fG24Fq', 'user'),
('Thomas Taylor', 'test_user_17@flexitytest.com', '$2y$10$Ny0H9H32pG7DfLQIdfaYCujeQyZqavurfw4o6XzzpICQc4ilN7lqu', 'user'),
('Sarah Moore', 'test_user_18@flexitytest.com', '$2y$10$nDk2F1LWHWayibGuOw2dJuZrGB4aDbJBbd/rMNYjE9F3bXAlY9cx6', 'user'),
('Charles Jackson', 'test_user_19@flexitytest.com', '$2y$10$TEHCRBlmJyjC8BYIuEerferID28ZxDjbCY9/UexFCJLnfoxzHuO2q', 'user'),
('Karen Martin', 'test_user_20@flexitytest.com', '$2y$10$tFg79OHikhT.w/3cbMlPouzFTi8zrcKsLzHAY6ybF85ds0Ca8k0Bi', 'user'),
('Daniel Lee', 'test_user_21@flexitytest.com', '$2y$10$bRAzq6vMAlNC9OeSDKyXDO3dfmI3lVKeVDmc4ShezP7QP1wze1p.y', 'user'),
('Nancy Perez', 'test_user_22@flexitytest.com', '$2y$10$1RfZboG2dSlZ5xBYOQo02.xBMf87TDRaTCyOcBvPQ8pzJT8.u2d.K', 'user'),
('Matthew Thompson', 'test_user_23@flexitytest.com', '$2y$10$yGZlZ6JFNUHXWzpLXPFo9eK.ZDaHsqsErE/uW.osqlNRO9ExtG8ii', 'user'),
('Lisa White', 'test_user_24@flexitytest.com', '$2y$10$5n8D4qqpb1GUDK52xniXVu3cWrJOQIbBmrzX7O.FuIs4fDHwDEkHq', 'user'),
('Anthony Harris', 'test_user_25@flexitytest.com', '$2y$10$bCu9ykNNJDjQkhPmdJ43ZOr0IDEokCyJZ5Q.et82M18TbNQ2UYEre', 'user'),
('Margaret Sanchez', 'test_user_26@flexitytest.com', '$2y$10$QLqACiHtYBTvXc6NMeH4SexzL07R6IsBtg2Z2VbuVanzsR1VRvk56', 'user'),
('Mark Clark', 'test_user_27@flexitytest.com', '$2y$10$NGJ9UjkK63btnDNge5QgYu17cceFvd/ygy2PCC5.LUNLdsPQuT3Wi', 'user'),
('Betty Ramirez', 'test_user_28@flexitytest.com', '$2y$10$1jDXv5agBwcIBGFuSpxwVO7pdXGrsgzFSl3fDUam8u3anOkBKUqvu', 'user'),
('Donald Lewis', 'test_user_29@flexitytest.com', '$2y$10$b4p.u8BDX9PdEg9A7NCC.ur3kBuf7Bma7s.K5.jH9qNuse7NZqEhG', 'user'),
('Sandra Robinson', 'test_user_30@flexitytest.com', '$2y$10$qkxxoAhXOx/SssoYrSrdeejD.GIIzW31RtlRCI2cXpvWOEuyvBlim', 'user'),
('Steven Walker', 'test_user_31@flexitytest.com', '$2y$10$vE9dAQOneXTR.ZK0NtYfsuXVi3je8ZJ0UfyqxukjPh14IPqOLMPP.', 'user'),
('Ashley Young', 'test_user_32@flexitytest.com', '$2y$10$ARM3PEYWlNyr6vbsvRjw3u9I.4tNvcjP3hvma7cWkqlR/OvAPFpBe', 'user'),
('Paul Allen', 'test_user_33@flexitytest.com', '$2y$10$oTn48DpJrTr2Gf6Q91vncuLEccQSfMmEg.5VvB57Bvg0cW7wne7wy', 'user'),
('Dorothy King', 'test_user_34@flexitytest.com', '$2y$10$g0AZkBZbRiSe.Ea6I43NMu008BXFPRljgnFkRoxwj63ablblLedmq', 'user'),
('Andrew Wright', 'test_user_35@flexitytest.com', '$2y$10$iD1D8ZRqPpmTYwC8kgb5POPSsyvlJ9xleFrkZ/8IqEqLEm/l3h2k2', 'user'),
('Kimberly Scott', 'test_user_36@flexitytest.com', '$2y$10$DYbrU1GGpfPE6FuxcY3gjOVTivh5WzU6h.fd.JXCCue/5PyGaTmEC', 'user'),
('Joshua Torres', 'test_user_37@flexitytest.com', '$2y$10$S5u2jWXw5j07TtPYsiNeSeJkal2vgD8EHIA5P.NAr7JxjO90frQZi', 'user'),
('Emily Nguyen', 'test_user_38@flexitytest.com', '$2y$10$Wawefapd/ucMfYwYWS/.w.jcAr5KYNww9ErBwBxR9wcvG36YZscse', 'user'),
('Kenneth Hill', 'test_user_39@flexitytest.com', '$2y$10$dDtuJayLads/XFUJkVg3y.79owTkUXV0CvXg7YNJlJqmmXQF6fPAy', 'user'),
('Donna Flores', 'test_user_40@flexitytest.com', '$2y$10$GEXbpLc6x8JceIY2LZpeOe9enN6A3W7i4QinKH4qUDWqJnxWMhZO2', 'user'),
('Kevin Green', 'test_user_41@flexitytest.com', '$2y$10$1z4sOMbfw1xGLk8PAQOYiOn.biCg.ADb7/w6niiDr8eRXzycg3ffW', 'user'),
('Michelle Adams', 'test_user_42@flexitytest.com', '$2y$10$9Xm7j0bwlHtaplPyh5.f2uvtaJYjXeQOzpL.dF4pO0E9goYJ3rMW2', 'user'),
('Brian Nelson', 'test_user_43@flexitytest.com', '$2y$10$.4i5IT49eeHJmxSDhhjwh.y5o0XvIUjgrDTAEiFHzD/MvllqgUgGi', 'user'),
('Carol Baker', 'test_user_44@flexitytest.com', '$2y$10$B9nfCULd/qxf/DzzOX2/f.YBuq/xJtF/WKuTsSc8H1llXN4Y5szm6', 'user'),
('George Hall', 'test_user_45@flexitytest.com', '$2y$10$AZxUMqN2OLVkY3GOzEi67evjP5NEX1OBoT4WcSYUxKEFQXsy4Mdey', 'user'),
('Amanda Rivera', 'test_user_46@flexitytest.com', '$2y$10$BVBgzEwlI.GHpgqrLiiETO4xhafsLu6KpFMOkIB9VpAuvmk.PCCZG', 'user'),
('Edward Campbell', 'test_user_47@flexitytest.com', '$2y$10$/A.y0lvsg1udgQlMbtOCG.zDR3S0Rsq1nwbBQiCP0ycXrQg5Dff8a', 'user'),
('Melissa Mitchell', 'test_user_48@flexitytest.com', '$2y$10$bUFLon.QsaXEyt6vAfp7aepbSmzoveYwEJDg/Fa8VZNsXklPtWZvC', 'user'),
('Ronald Carter', 'test_user_49@flexitytest.com', '$2y$10$a4Ts28DOsBlSQ/L9Xp35VeQvwJmKIxaFEhR9MpM/7h/yJhmVJWIw6', 'user'),
('Deborah Roberts', 'test_user_50@flexitytest.com', '$2y$10$2z3RAYulD1J7EDZHiSrkBu/f78ZXfwldm7H0wuj2bOI0OgrFadPHS', 'user');

-- ------------------------------------------------------------
-- 2) TRAINERS (skips any whose email already exists)
-- ------------------------------------------------------------
INSERT INTO `trainers` (`name`, `specialization`, `phone`, `email`)
SELECT 'Jordan Blake', 'Yoga & Pilates', '555-0102', 'jordan.blake@flexitygym.com'
WHERE NOT EXISTS (SELECT 1 FROM `trainers` WHERE `email` = 'jordan.blake@flexitygym.com');
INSERT INTO `trainers` (`name`, `specialization`, `phone`, `email`)
SELECT 'Morgan Reyes', 'Cardio & HIIT', '555-0103', 'morgan.reyes@flexitygym.com'
WHERE NOT EXISTS (SELECT 1 FROM `trainers` WHERE `email` = 'morgan.reyes@flexitygym.com');
INSERT INTO `trainers` (`name`, `specialization`, `phone`, `email`)
SELECT 'Taylor Brooks', 'Spin & Cycling', '555-0104', 'taylor.brooks@flexitygym.com'
WHERE NOT EXISTS (SELECT 1 FROM `trainers` WHERE `email` = 'taylor.brooks@flexitygym.com');
INSERT INTO `trainers` (`name`, `specialization`, `phone`, `email`)
SELECT 'Casey Nguyen', 'Boxing & Kickboxing', '555-0105', 'casey.nguyen@flexitygym.com'
WHERE NOT EXISTS (SELECT 1 FROM `trainers` WHERE `email` = 'casey.nguyen@flexitygym.com');

-- ------------------------------------------------------------
-- 3) CLASSES (4 weeks of recurring sessions: 2 weeks back, 2 ahead)
-- ------------------------------------------------------------
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Morning Yoga Flow', 'A calming flow to start the day right.', '2026-06-15', '07:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Morning Yoga Flow' AND date = '2026-06-15' AND time = '07:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Morning Yoga Flow', 'A calming flow to start the day right.', '2026-06-22', '07:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Morning Yoga Flow' AND date = '2026-06-22' AND time = '07:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Morning Yoga Flow', 'A calming flow to start the day right.', '2026-06-29', '07:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Morning Yoga Flow' AND date = '2026-06-29' AND time = '07:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Morning Yoga Flow', 'A calming flow to start the day right.', '2026-07-06', '07:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Morning Yoga Flow' AND date = '2026-07-06' AND time = '07:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'HIIT Blast', 'High intensity interval training for all levels.', '2026-06-16', '18:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'HIIT Blast' AND date = '2026-06-16' AND time = '18:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'HIIT Blast', 'High intensity interval training for all levels.', '2026-06-23', '18:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'HIIT Blast' AND date = '2026-06-23' AND time = '18:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'HIIT Blast', 'High intensity interval training for all levels.', '2026-06-30', '18:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'HIIT Blast' AND date = '2026-06-30' AND time = '18:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'HIIT Blast', 'High intensity interval training for all levels.', '2026-07-07', '18:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'HIIT Blast' AND date = '2026-07-07' AND time = '18:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Spin Cycle Express', '30-minute high energy indoor cycling.', '2026-06-17', '06:30:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Spin Cycle Express' AND date = '2026-06-17' AND time = '06:30:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Spin Cycle Express', '30-minute high energy indoor cycling.', '2026-06-24', '06:30:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Spin Cycle Express' AND date = '2026-06-24' AND time = '06:30:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Spin Cycle Express', '30-minute high energy indoor cycling.', '2026-07-01', '06:30:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Spin Cycle Express' AND date = '2026-07-01' AND time = '06:30:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Spin Cycle Express', '30-minute high energy indoor cycling.', '2026-07-08', '06:30:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Spin Cycle Express' AND date = '2026-07-08' AND time = '06:30:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Strength Foundations', 'Barbell basics: squat, bench, deadlift.', '2026-06-18', '17:00:00', t.id FROM `trainers` t WHERE t.email = 'alex.carter@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Strength Foundations' AND date = '2026-06-18' AND time = '17:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Strength Foundations', 'Barbell basics: squat, bench, deadlift.', '2026-06-25', '17:00:00', t.id FROM `trainers` t WHERE t.email = 'alex.carter@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Strength Foundations' AND date = '2026-06-25' AND time = '17:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Strength Foundations', 'Barbell basics: squat, bench, deadlift.', '2026-07-02', '17:00:00', t.id FROM `trainers` t WHERE t.email = 'alex.carter@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Strength Foundations' AND date = '2026-07-02' AND time = '17:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Strength Foundations', 'Barbell basics: squat, bench, deadlift.', '2026-07-09', '17:00:00', t.id FROM `trainers` t WHERE t.email = 'alex.carter@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Strength Foundations' AND date = '2026-07-09' AND time = '17:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Boxing Fundamentals', 'Footwork, combos, and pad work.', '2026-06-19', '19:00:00', t.id FROM `trainers` t WHERE t.email = 'casey.nguyen@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Boxing Fundamentals' AND date = '2026-06-19' AND time = '19:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Boxing Fundamentals', 'Footwork, combos, and pad work.', '2026-06-26', '19:00:00', t.id FROM `trainers` t WHERE t.email = 'casey.nguyen@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Boxing Fundamentals' AND date = '2026-06-26' AND time = '19:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Boxing Fundamentals', 'Footwork, combos, and pad work.', '2026-07-03', '19:00:00', t.id FROM `trainers` t WHERE t.email = 'casey.nguyen@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Boxing Fundamentals' AND date = '2026-07-03' AND time = '19:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Boxing Fundamentals', 'Footwork, combos, and pad work.', '2026-07-10', '19:00:00', t.id FROM `trainers` t WHERE t.email = 'casey.nguyen@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Boxing Fundamentals' AND date = '2026-07-10' AND time = '19:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Pilates Core', 'Low-impact core and posture strengthening.', '2026-06-20', '09:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Pilates Core' AND date = '2026-06-20' AND time = '09:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Pilates Core', 'Low-impact core and posture strengthening.', '2026-06-27', '09:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Pilates Core' AND date = '2026-06-27' AND time = '09:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Pilates Core', 'Low-impact core and posture strengthening.', '2026-07-04', '09:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Pilates Core' AND date = '2026-07-04' AND time = '09:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Pilates Core', 'Low-impact core and posture strengthening.', '2026-07-11', '09:00:00', t.id FROM `trainers` t WHERE t.email = 'jordan.blake@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Pilates Core' AND date = '2026-07-11' AND time = '09:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Cardio Circuit', 'Station-based full body cardio circuit.', '2026-06-14', '12:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Cardio Circuit' AND date = '2026-06-14' AND time = '12:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Cardio Circuit', 'Station-based full body cardio circuit.', '2026-06-21', '12:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Cardio Circuit' AND date = '2026-06-21' AND time = '12:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Cardio Circuit', 'Station-based full body cardio circuit.', '2026-06-28', '12:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Cardio Circuit' AND date = '2026-06-28' AND time = '12:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Cardio Circuit', 'Station-based full body cardio circuit.', '2026-07-05', '12:00:00', t.id FROM `trainers` t WHERE t.email = 'morgan.reyes@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Cardio Circuit' AND date = '2026-07-05' AND time = '12:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Evening Spin', 'Sunset ride with playlist-driven intervals.', '2026-06-16', '20:00:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Evening Spin' AND date = '2026-06-16' AND time = '20:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Evening Spin', 'Sunset ride with playlist-driven intervals.', '2026-06-23', '20:00:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Evening Spin' AND date = '2026-06-23' AND time = '20:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Evening Spin', 'Sunset ride with playlist-driven intervals.', '2026-06-30', '20:00:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Evening Spin' AND date = '2026-06-30' AND time = '20:00:00');
INSERT INTO `classes` (`class_name`, `description`, `date`, `time`, `trainer_id`)
SELECT 'Evening Spin', 'Sunset ride with playlist-driven intervals.', '2026-07-07', '20:00:00', t.id FROM `trainers` t WHERE t.email = 'taylor.brooks@flexitygym.com'
AND NOT EXISTS (SELECT 1 FROM `classes` WHERE class_name = 'Evening Spin' AND date = '2026-07-07' AND time = '20:00:00');

-- ------------------------------------------------------------
-- 4) MEMBERSHIPS (one active/expired plan per test user)
-- ------------------------------------------------------------
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-04-07', '2026-05-07', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_01@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-30', '2027-05-28', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_02@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-22', '2025-10-22', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_03@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-12-18', '2026-01-18', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_04@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-10-07', '2025-11-07', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_05@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-06-04', '2026-07-04', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_06@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-11-13', '2025-12-13', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_07@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-19', '2027-05-19', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_08@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-08', '2026-06-08', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_09@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-24', '2027-05-24', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_10@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-03-01', '2026-04-01', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_11@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-01', '2025-10-01', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_12@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-29', '2027-05-28', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_13@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-31', '2026-06-28', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_14@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-01-26', '2026-02-26', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_15@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-04-11', '2027-04-11', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_16@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-04', '2025-10-04', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_17@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-10', '2025-10-10', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_18@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-02', '2026-06-02', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_19@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-12-15', '2026-01-15', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_20@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-16', '2025-10-16', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_21@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-08', '2025-10-08', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_22@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-03-10', '2026-04-10', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_23@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-24', '2026-09-24', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_24@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-01-14', '2027-01-14', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_25@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-11-03', '2026-11-03', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_26@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-01-21', '2026-02-21', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_27@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-03-23', '2026-04-23', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_28@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-13', '2026-06-13', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_29@flexitytest.com' AND mt.name = 'Standard';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-09-28', '2025-10-28', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_30@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-12-30', '2026-12-28', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_31@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-01-27', '2027-01-27', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_32@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-04-24', '2026-05-24', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_33@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-03-31', '2027-03-28', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_34@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-04-07', '2026-05-07', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_35@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-11-20', '2026-11-20', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_36@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-15', '2026-06-15', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_37@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-12-31', '2026-01-28', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_38@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-10-12', '2025-11-12', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_39@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-19', '2027-05-19', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_40@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-02-05', '2026-03-05', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_41@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-05-21', '2027-05-21', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_42@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-01-16', '2026-02-16', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_43@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-01-29', '2027-01-28', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_44@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-12-28', '2026-12-28', 'active'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_45@flexitytest.com' AND mt.name = 'Annual';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-10-30', '2025-11-28', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_46@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-03-29', '2026-04-28', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_47@flexitytest.com' AND mt.name = 'Premium';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2025-10-14', '2025-11-14', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_48@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-03-04', '2026-04-04', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_49@flexitytest.com' AND mt.name = 'Basic';
INSERT INTO `memberships` (`user_id`, `membership_type_id`, `start_date`, `end_date`, `status`)
SELECT u.id, mt.id, '2026-04-18', '2026-05-18', 'expired'
FROM `users` u, `membership_types` mt
WHERE u.email = 'test_user_50@flexitytest.com' AND mt.name = 'Premium';

-- ------------------------------------------------------------
-- 5) PAYMENTS (membership purchase + some extra one-off charges)
-- ------------------------------------------------------------
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2026-04-07 10:00:00'
FROM `users` u WHERE u.email = 'test_user_01@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-05-30 10:00:00'
FROM `users` u WHERE u.email = 'test_user_02@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-09-22 10:00:00'
FROM `users` u WHERE u.email = 'test_user_03@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-12-18 10:00:00'
FROM `users` u WHERE u.email = 'test_user_04@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-10-07 10:00:00'
FROM `users` u WHERE u.email = 'test_user_05@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2026-06-04 10:00:00'
FROM `users` u WHERE u.email = 'test_user_06@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-11-13 10:00:00'
FROM `users` u WHERE u.email = 'test_user_07@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-05-19 10:00:00'
FROM `users` u WHERE u.email = 'test_user_08@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2026-05-08 10:00:00'
FROM `users` u WHERE u.email = 'test_user_09@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-05-24 10:00:00'
FROM `users` u WHERE u.email = 'test_user_10@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2026-03-01 10:00:00'
FROM `users` u WHERE u.email = 'test_user_11@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-09-01 10:00:00'
FROM `users` u WHERE u.email = 'test_user_12@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-05-29 10:00:00'
FROM `users` u WHERE u.email = 'test_user_13@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2026-05-31 10:00:00'
FROM `users` u WHERE u.email = 'test_user_14@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2026-01-26 10:00:00'
FROM `users` u WHERE u.email = 'test_user_15@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-04-11 10:00:00'
FROM `users` u WHERE u.email = 'test_user_16@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-09-04 10:00:00'
FROM `users` u WHERE u.email = 'test_user_17@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2025-09-10 10:00:00'
FROM `users` u WHERE u.email = 'test_user_18@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2026-05-02 10:00:00'
FROM `users` u WHERE u.email = 'test_user_19@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2025-12-15 10:00:00'
FROM `users` u WHERE u.email = 'test_user_20@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-09-16 10:00:00'
FROM `users` u WHERE u.email = 'test_user_21@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-09-08 10:00:00'
FROM `users` u WHERE u.email = 'test_user_22@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2026-03-10 10:00:00'
FROM `users` u WHERE u.email = 'test_user_23@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2025-09-24 10:00:00'
FROM `users` u WHERE u.email = 'test_user_24@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-01-14 10:00:00'
FROM `users` u WHERE u.email = 'test_user_25@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2025-11-03 10:00:00'
FROM `users` u WHERE u.email = 'test_user_26@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2026-01-21 10:00:00'
FROM `users` u WHERE u.email = 'test_user_27@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2026-03-23 10:00:00'
FROM `users` u WHERE u.email = 'test_user_28@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 39.99, 'paid', 'Standard membership', '2026-05-13 10:00:00'
FROM `users` u WHERE u.email = 'test_user_29@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2025-09-28 10:00:00'
FROM `users` u WHERE u.email = 'test_user_30@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2025-12-30 10:00:00'
FROM `users` u WHERE u.email = 'test_user_31@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-01-27 10:00:00'
FROM `users` u WHERE u.email = 'test_user_32@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2026-04-24 10:00:00'
FROM `users` u WHERE u.email = 'test_user_33@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-03-31 10:00:00'
FROM `users` u WHERE u.email = 'test_user_34@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2026-04-07 10:00:00'
FROM `users` u WHERE u.email = 'test_user_35@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2025-11-20 10:00:00'
FROM `users` u WHERE u.email = 'test_user_36@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2026-05-15 10:00:00'
FROM `users` u WHERE u.email = 'test_user_37@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2025-12-31 10:00:00'
FROM `users` u WHERE u.email = 'test_user_38@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2025-10-12 10:00:00'
FROM `users` u WHERE u.email = 'test_user_39@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-05-19 10:00:00'
FROM `users` u WHERE u.email = 'test_user_40@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2026-02-05 10:00:00'
FROM `users` u WHERE u.email = 'test_user_41@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-05-21 10:00:00'
FROM `users` u WHERE u.email = 'test_user_42@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2026-01-16 10:00:00'
FROM `users` u WHERE u.email = 'test_user_43@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2026-01-29 10:00:00'
FROM `users` u WHERE u.email = 'test_user_44@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 499.99, 'paid', 'Annual membership', '2025-12-28 10:00:00'
FROM `users` u WHERE u.email = 'test_user_45@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-10-30 10:00:00'
FROM `users` u WHERE u.email = 'test_user_46@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2026-03-29 10:00:00'
FROM `users` u WHERE u.email = 'test_user_47@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2025-10-14 10:00:00'
FROM `users` u WHERE u.email = 'test_user_48@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 19.99, 'paid', 'Basic membership', '2026-03-04 10:00:00'
FROM `users` u WHERE u.email = 'test_user_49@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 59.99, 'paid', 'Premium membership', '2026-04-18 10:00:00'
FROM `users` u WHERE u.email = 'test_user_50@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 77.04, 'paid', 'Protein supplement pack', '2026-06-08 11:00:00'
FROM `users` u WHERE u.email = 'test_user_48@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 56.1, 'paid', 'Personal training session', '2026-04-13 10:00:00'
FROM `users` u WHERE u.email = 'test_user_16@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 28.39, 'paid', 'Personal training session', '2026-04-20 13:00:00'
FROM `users` u WHERE u.email = 'test_user_26@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 52.69, 'failed', 'Gym merchandise', '2026-03-31 16:00:00'
FROM `users` u WHERE u.email = 'test_user_50@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 76.52, 'paid', 'Personal training session', '2026-04-01 20:00:00'
FROM `users` u WHERE u.email = 'test_user_32@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 49.15, 'paid', 'Locker rental', '2026-06-14 15:00:00'
FROM `users` u WHERE u.email = 'test_user_06@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 54.4, 'paid', 'Personal training session', '2026-06-01 15:00:00'
FROM `users` u WHERE u.email = 'test_user_11@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 21.36, 'paid', 'Gym merchandise', '2026-06-14 08:00:00'
FROM `users` u WHERE u.email = 'test_user_29@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 49.67, 'paid', 'Guest pass fee', '2026-05-12 17:00:00'
FROM `users` u WHERE u.email = 'test_user_47@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 11.79, 'paid', 'Protein supplement pack', '2026-06-08 18:00:00'
FROM `users` u WHERE u.email = 'test_user_36@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 27.66, 'paid', 'Gym merchandise', '2026-04-28 09:00:00'
FROM `users` u WHERE u.email = 'test_user_18@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 18.07, 'failed', 'Locker rental', '2026-04-29 15:00:00'
FROM `users` u WHERE u.email = 'test_user_09@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 43.87, 'paid', 'Personal training session', '2026-05-15 19:00:00'
FROM `users` u WHERE u.email = 'test_user_28@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 28.53, 'paid', 'Protein supplement pack', '2026-06-01 16:00:00'
FROM `users` u WHERE u.email = 'test_user_41@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 35.32, 'failed', 'Guest pass fee', '2026-04-21 12:00:00'
FROM `users` u WHERE u.email = 'test_user_40@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 78.5, 'paid', 'Personal training session', '2026-05-25 16:00:00'
FROM `users` u WHERE u.email = 'test_user_27@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 35.67, 'paid', 'Protein supplement pack', '2026-05-30 16:00:00'
FROM `users` u WHERE u.email = 'test_user_23@flexitytest.com';
INSERT INTO `payments` (`user_id`, `amount`, `status`, `description`, `date`)
SELECT u.id, 47.91, 'paid', 'Guest pass fee', '2026-05-30 17:00:00'
FROM `users` u WHERE u.email = 'test_user_25@flexitytest.com';

-- ------------------------------------------------------------
-- 6) HEALTH STATS (3 weight/BMI/heart-rate check-ins per user)
-- ------------------------------------------------------------
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 88.0, 30.8, 88, '2026-05-17 13:30:00'
FROM `users` u WHERE u.email = 'test_user_01@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 86.8, 30.6, 78, '2026-06-07 14:30:00'
FROM `users` u WHERE u.email = 'test_user_01@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 86.5, 30.6, 62, '2026-06-28 19:30:00'
FROM `users` u WHERE u.email = 'test_user_01@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.3, 22.1, 76, '2026-05-17 19:30:00'
FROM `users` u WHERE u.email = 'test_user_02@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.9, 21.6, 73, '2026-06-07 08:30:00'
FROM `users` u WHERE u.email = 'test_user_02@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 67.2, 21.7, 68, '2026-06-28 12:30:00'
FROM `users` u WHERE u.email = 'test_user_02@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 65.6, 26.5, 77, '2026-05-17 17:30:00'
FROM `users` u WHERE u.email = 'test_user_03@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.9, 26.1, 88, '2026-06-07 17:30:00'
FROM `users` u WHERE u.email = 'test_user_03@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.7, 26.0, 84, '2026-06-28 19:30:00'
FROM `users` u WHERE u.email = 'test_user_03@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 65.4, 29.7, 64, '2026-05-17 19:30:00'
FROM `users` u WHERE u.email = 'test_user_04@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.0, 29.3, 76, '2026-06-07 13:30:00'
FROM `users` u WHERE u.email = 'test_user_04@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 63.0, 29.4, 67, '2026-06-28 09:30:00'
FROM `users` u WHERE u.email = 'test_user_04@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 94.7, 19.3, 82, '2026-05-17 09:30:00'
FROM `users` u WHERE u.email = 'test_user_05@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 93.7, 19.0, 77, '2026-06-07 17:30:00'
FROM `users` u WHERE u.email = 'test_user_05@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 91.9, 19.0, 79, '2026-06-28 09:30:00'
FROM `users` u WHERE u.email = 'test_user_05@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 58.8, 28.6, 85, '2026-05-17 09:30:00'
FROM `users` u WHERE u.email = 'test_user_06@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 58.0, 28.2, 88, '2026-06-07 10:30:00'
FROM `users` u WHERE u.email = 'test_user_06@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 58.1, 28.2, 78, '2026-06-28 10:30:00'
FROM `users` u WHERE u.email = 'test_user_06@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 86.3, 22.9, 63, '2026-05-17 18:30:00'
FROM `users` u WHERE u.email = 'test_user_07@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 85.6, 22.6, 80, '2026-06-07 15:30:00'
FROM `users` u WHERE u.email = 'test_user_07@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 84.7, 22.0, 78, '2026-06-28 09:30:00'
FROM `users` u WHERE u.email = 'test_user_07@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 77.7, 25.3, 67, '2026-05-17 16:30:00'
FROM `users` u WHERE u.email = 'test_user_08@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 77.4, 24.9, 67, '2026-06-07 09:30:00'
FROM `users` u WHERE u.email = 'test_user_08@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 76.0, 24.5, 79, '2026-06-28 07:30:00'
FROM `users` u WHERE u.email = 'test_user_08@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 70.1, 25.2, 65, '2026-05-17 15:30:00'
FROM `users` u WHERE u.email = 'test_user_09@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 69.7, 25.0, 63, '2026-06-07 19:30:00'
FROM `users` u WHERE u.email = 'test_user_09@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 69.3, 24.6, 62, '2026-06-28 19:30:00'
FROM `users` u WHERE u.email = 'test_user_09@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 91.1, 19.8, 81, '2026-05-17 15:30:00'
FROM `users` u WHERE u.email = 'test_user_10@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 90.6, 19.6, 78, '2026-06-07 15:30:00'
FROM `users` u WHERE u.email = 'test_user_10@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 88.6, 19.2, 69, '2026-06-28 18:30:00'
FROM `users` u WHERE u.email = 'test_user_10@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 77.4, 29.5, 68, '2026-05-17 14:30:00'
FROM `users` u WHERE u.email = 'test_user_11@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 76.9, 29.4, 76, '2026-06-07 12:30:00'
FROM `users` u WHERE u.email = 'test_user_11@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 76.6, 29.1, 64, '2026-06-28 10:30:00'
FROM `users` u WHERE u.email = 'test_user_11@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 82.8, 28.4, 84, '2026-05-17 17:30:00'
FROM `users` u WHERE u.email = 'test_user_12@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 81.7, 28.2, 66, '2026-06-07 14:30:00'
FROM `users` u WHERE u.email = 'test_user_12@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 81.7, 27.4, 74, '2026-06-28 14:30:00'
FROM `users` u WHERE u.email = 'test_user_12@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.0, 27.0, 78, '2026-05-17 13:30:00'
FROM `users` u WHERE u.email = 'test_user_13@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 63.3, 26.8, 72, '2026-06-07 08:30:00'
FROM `users` u WHERE u.email = 'test_user_13@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 61.7, 26.8, 79, '2026-06-28 14:30:00'
FROM `users` u WHERE u.email = 'test_user_13@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 74.3, 19.2, 78, '2026-05-17 08:30:00'
FROM `users` u WHERE u.email = 'test_user_14@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 73.9, 18.7, 69, '2026-06-07 08:30:00'
FROM `users` u WHERE u.email = 'test_user_14@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 73.5, 18.8, 86, '2026-06-28 09:30:00'
FROM `users` u WHERE u.email = 'test_user_14@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.0, 20.6, 88, '2026-05-17 11:30:00'
FROM `users` u WHERE u.email = 'test_user_15@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 67.2, 20.3, 78, '2026-06-07 16:30:00'
FROM `users` u WHERE u.email = 'test_user_15@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.2, 20.1, 70, '2026-06-28 07:30:00'
FROM `users` u WHERE u.email = 'test_user_15@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 87.6, 21.2, 62, '2026-05-17 17:30:00'
FROM `users` u WHERE u.email = 'test_user_16@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 87.2, 21.0, 81, '2026-06-07 10:30:00'
FROM `users` u WHERE u.email = 'test_user_16@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 86.8, 20.3, 76, '2026-06-28 07:30:00'
FROM `users` u WHERE u.email = 'test_user_16@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 70.5, 25.6, 66, '2026-05-17 07:30:00'
FROM `users` u WHERE u.email = 'test_user_17@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 69.6, 25.4, 65, '2026-06-07 09:30:00'
FROM `users` u WHERE u.email = 'test_user_17@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 69.3, 25.3, 71, '2026-06-28 17:30:00'
FROM `users` u WHERE u.email = 'test_user_17@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 69.3, 28.1, 67, '2026-05-17 11:30:00'
FROM `users` u WHERE u.email = 'test_user_18@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.6, 28.0, 70, '2026-06-07 07:30:00'
FROM `users` u WHERE u.email = 'test_user_18@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.7, 27.3, 79, '2026-06-28 10:30:00'
FROM `users` u WHERE u.email = 'test_user_18@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 77.0, 21.9, 82, '2026-05-17 13:30:00'
FROM `users` u WHERE u.email = 'test_user_19@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 75.9, 21.6, 74, '2026-06-07 15:30:00'
FROM `users` u WHERE u.email = 'test_user_19@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 75.7, 21.5, 69, '2026-06-28 12:30:00'
FROM `users` u WHERE u.email = 'test_user_19@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 65.3, 29.6, 73, '2026-05-17 07:30:00'
FROM `users` u WHERE u.email = 'test_user_20@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.0, 29.5, 82, '2026-06-07 18:30:00'
FROM `users` u WHERE u.email = 'test_user_20@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 62.6, 29.1, 63, '2026-06-28 08:30:00'
FROM `users` u WHERE u.email = 'test_user_20@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 82.6, 23.6, 81, '2026-05-17 10:30:00'
FROM `users` u WHERE u.email = 'test_user_21@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 81.5, 23.5, 67, '2026-06-07 09:30:00'
FROM `users` u WHERE u.email = 'test_user_21@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 81.4, 23.4, 73, '2026-06-28 12:30:00'
FROM `users` u WHERE u.email = 'test_user_21@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 94.0, 25.6, 71, '2026-05-17 10:30:00'
FROM `users` u WHERE u.email = 'test_user_22@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 93.3, 25.5, 74, '2026-06-07 08:30:00'
FROM `users` u WHERE u.email = 'test_user_22@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 92.3, 25.0, 68, '2026-06-28 10:30:00'
FROM `users` u WHERE u.email = 'test_user_22@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 76.7, 19.1, 74, '2026-05-17 16:30:00'
FROM `users` u WHERE u.email = 'test_user_23@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 76.3, 19.0, 71, '2026-06-07 17:30:00'
FROM `users` u WHERE u.email = 'test_user_23@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 75.5, 18.4, 78, '2026-06-28 19:30:00'
FROM `users` u WHERE u.email = 'test_user_23@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 63.7, 29.7, 86, '2026-05-17 12:30:00'
FROM `users` u WHERE u.email = 'test_user_24@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 62.5, 29.4, 71, '2026-06-07 18:30:00'
FROM `users` u WHERE u.email = 'test_user_24@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 61.6, 29.4, 88, '2026-06-28 18:30:00'
FROM `users` u WHERE u.email = 'test_user_24@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 91.0, 26.5, 66, '2026-05-17 15:30:00'
FROM `users` u WHERE u.email = 'test_user_25@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 89.8, 26.2, 88, '2026-06-07 19:30:00'
FROM `users` u WHERE u.email = 'test_user_25@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 90.4, 25.8, 87, '2026-06-28 18:30:00'
FROM `users` u WHERE u.email = 'test_user_25@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 83.3, 27.3, 66, '2026-05-17 17:30:00'
FROM `users` u WHERE u.email = 'test_user_26@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 82.6, 27.2, 88, '2026-06-07 14:30:00'
FROM `users` u WHERE u.email = 'test_user_26@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 81.4, 26.6, 82, '2026-06-28 15:30:00'
FROM `users` u WHERE u.email = 'test_user_26@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 83.2, 24.9, 85, '2026-05-17 15:30:00'
FROM `users` u WHERE u.email = 'test_user_27@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 81.8, 24.8, 78, '2026-06-07 08:30:00'
FROM `users` u WHERE u.email = 'test_user_27@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 80.8, 24.3, 87, '2026-06-28 08:30:00'
FROM `users` u WHERE u.email = 'test_user_27@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 89.3, 21.8, 82, '2026-05-17 14:30:00'
FROM `users` u WHERE u.email = 'test_user_28@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 88.4, 21.5, 77, '2026-06-07 17:30:00'
FROM `users` u WHERE u.email = 'test_user_28@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 88.0, 21.6, 82, '2026-06-28 17:30:00'
FROM `users` u WHERE u.email = 'test_user_28@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 65.3, 26.2, 84, '2026-05-17 11:30:00'
FROM `users` u WHERE u.email = 'test_user_29@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.3, 26.0, 77, '2026-06-07 07:30:00'
FROM `users` u WHERE u.email = 'test_user_29@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 63.5, 25.2, 65, '2026-06-28 18:30:00'
FROM `users` u WHERE u.email = 'test_user_29@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.1, 24.9, 76, '2026-05-17 14:30:00'
FROM `users` u WHERE u.email = 'test_user_30@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.9, 24.4, 79, '2026-06-07 10:30:00'
FROM `users` u WHERE u.email = 'test_user_30@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.8, 24.6, 77, '2026-06-28 07:30:00'
FROM `users` u WHERE u.email = 'test_user_30@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.7, 19.9, 70, '2026-05-17 13:30:00'
FROM `users` u WHERE u.email = 'test_user_31@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.1, 19.4, 68, '2026-06-07 08:30:00'
FROM `users` u WHERE u.email = 'test_user_31@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.7, 19.6, 78, '2026-06-28 11:30:00'
FROM `users` u WHERE u.email = 'test_user_31@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 93.3, 20.6, 65, '2026-05-17 18:30:00'
FROM `users` u WHERE u.email = 'test_user_32@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 92.6, 20.3, 77, '2026-06-07 13:30:00'
FROM `users` u WHERE u.email = 'test_user_32@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 92.6, 20.4, 77, '2026-06-28 17:30:00'
FROM `users` u WHERE u.email = 'test_user_32@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 74.7, 22.6, 72, '2026-05-17 08:30:00'
FROM `users` u WHERE u.email = 'test_user_33@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 73.4, 22.5, 86, '2026-06-07 12:30:00'
FROM `users` u WHERE u.email = 'test_user_33@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 72.1, 22.3, 68, '2026-06-28 18:30:00'
FROM `users` u WHERE u.email = 'test_user_33@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 58.4, 27.9, 74, '2026-05-17 16:30:00'
FROM `users` u WHERE u.email = 'test_user_34@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 58.0, 27.4, 86, '2026-06-07 11:30:00'
FROM `users` u WHERE u.email = 'test_user_34@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 55.7, 27.5, 63, '2026-06-28 17:30:00'
FROM `users` u WHERE u.email = 'test_user_34@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.6, 30.2, 78, '2026-05-17 12:30:00'
FROM `users` u WHERE u.email = 'test_user_35@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.1, 30.0, 75, '2026-06-07 07:30:00'
FROM `users` u WHERE u.email = 'test_user_35@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.1, 29.5, 79, '2026-06-28 15:30:00'
FROM `users` u WHERE u.email = 'test_user_35@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 65.5, 20.0, 81, '2026-05-17 19:30:00'
FROM `users` u WHERE u.email = 'test_user_36@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 65.0, 19.6, 77, '2026-06-07 07:30:00'
FROM `users` u WHERE u.email = 'test_user_36@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 62.7, 19.4, 67, '2026-06-28 14:30:00'
FROM `users` u WHERE u.email = 'test_user_36@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 73.4, 22.4, 82, '2026-05-17 11:30:00'
FROM `users` u WHERE u.email = 'test_user_37@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 72.6, 22.2, 77, '2026-06-07 15:30:00'
FROM `users` u WHERE u.email = 'test_user_37@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 71.2, 22.1, 82, '2026-06-28 09:30:00'
FROM `users` u WHERE u.email = 'test_user_37@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 60.8, 25.0, 76, '2026-05-17 12:30:00'
FROM `users` u WHERE u.email = 'test_user_38@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 59.3, 24.7, 66, '2026-06-07 15:30:00'
FROM `users` u WHERE u.email = 'test_user_38@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 59.7, 24.7, 72, '2026-06-28 15:30:00'
FROM `users` u WHERE u.email = 'test_user_38@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 61.4, 21.9, 62, '2026-05-17 18:30:00'
FROM `users` u WHERE u.email = 'test_user_39@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 60.1, 21.6, 85, '2026-06-07 15:30:00'
FROM `users` u WHERE u.email = 'test_user_39@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 60.3, 21.5, 86, '2026-06-28 07:30:00'
FROM `users` u WHERE u.email = 'test_user_39@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 76.4, 25.9, 78, '2026-05-17 17:30:00'
FROM `users` u WHERE u.email = 'test_user_40@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 75.2, 25.5, 64, '2026-06-07 11:30:00'
FROM `users` u WHERE u.email = 'test_user_40@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 73.6, 25.4, 82, '2026-06-28 14:30:00'
FROM `users` u WHERE u.email = 'test_user_40@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 74.0, 22.7, 66, '2026-05-17 07:30:00'
FROM `users` u WHERE u.email = 'test_user_41@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 73.2, 22.3, 87, '2026-06-07 14:30:00'
FROM `users` u WHERE u.email = 'test_user_41@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 71.1, 22.1, 64, '2026-06-28 13:30:00'
FROM `users` u WHERE u.email = 'test_user_41@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 92.4, 30.1, 76, '2026-05-17 10:30:00'
FROM `users` u WHERE u.email = 'test_user_42@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 91.2, 29.9, 66, '2026-06-07 15:30:00'
FROM `users` u WHERE u.email = 'test_user_42@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 89.5, 29.8, 88, '2026-06-28 18:30:00'
FROM `users` u WHERE u.email = 'test_user_42@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 83.9, 29.2, 86, '2026-05-17 07:30:00'
FROM `users` u WHERE u.email = 'test_user_43@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 83.6, 29.0, 80, '2026-06-07 07:30:00'
FROM `users` u WHERE u.email = 'test_user_43@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 81.8, 28.8, 66, '2026-06-28 17:30:00'
FROM `users` u WHERE u.email = 'test_user_43@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 67.3, 26.6, 64, '2026-05-17 11:30:00'
FROM `users` u WHERE u.email = 'test_user_44@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.4, 26.3, 74, '2026-06-07 11:30:00'
FROM `users` u WHERE u.email = 'test_user_44@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.2, 25.9, 62, '2026-06-28 15:30:00'
FROM `users` u WHERE u.email = 'test_user_44@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 69.2, 24.5, 69, '2026-05-17 14:30:00'
FROM `users` u WHERE u.email = 'test_user_45@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 68.3, 24.2, 62, '2026-06-07 13:30:00'
FROM `users` u WHERE u.email = 'test_user_45@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 66.9, 24.1, 62, '2026-06-28 10:30:00'
FROM `users` u WHERE u.email = 'test_user_45@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 76.4, 27.1, 83, '2026-05-17 13:30:00'
FROM `users` u WHERE u.email = 'test_user_46@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 75.0, 26.9, 63, '2026-06-07 18:30:00'
FROM `users` u WHERE u.email = 'test_user_46@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 75.0, 26.6, 83, '2026-06-28 13:30:00'
FROM `users` u WHERE u.email = 'test_user_46@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 65.3, 28.6, 68, '2026-05-17 14:30:00'
FROM `users` u WHERE u.email = 'test_user_47@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 63.8, 28.4, 88, '2026-06-07 10:30:00'
FROM `users` u WHERE u.email = 'test_user_47@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 64.1, 28.2, 86, '2026-06-28 11:30:00'
FROM `users` u WHERE u.email = 'test_user_47@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 62.0, 26.5, 77, '2026-05-17 13:30:00'
FROM `users` u WHERE u.email = 'test_user_48@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 60.6, 26.4, 81, '2026-06-07 09:30:00'
FROM `users` u WHERE u.email = 'test_user_48@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 59.2, 26.3, 62, '2026-06-28 16:30:00'
FROM `users` u WHERE u.email = 'test_user_48@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 63.3, 19.6, 84, '2026-05-17 12:30:00'
FROM `users` u WHERE u.email = 'test_user_49@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 62.1, 19.1, 67, '2026-06-07 12:30:00'
FROM `users` u WHERE u.email = 'test_user_49@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 62.2, 18.9, 78, '2026-06-28 18:30:00'
FROM `users` u WHERE u.email = 'test_user_49@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 75.3, 22.7, 72, '2026-05-17 14:30:00'
FROM `users` u WHERE u.email = 'test_user_50@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 74.8, 22.6, 70, '2026-06-07 08:30:00'
FROM `users` u WHERE u.email = 'test_user_50@flexitytest.com';
INSERT INTO `health_stats` (`user_id`, `weight`, `bmi`, `heart_rate`, `recorded_at`)
SELECT u.id, 73.9, 21.7, 65, '2026-06-28 15:30:00'
FROM `users` u WHERE u.email = 'test_user_50@flexitytest.com';

-- ------------------------------------------------------------
-- 7) CLASS BOOKINGS / ATTENDANCE (past = attended, future = upcoming)
-- ------------------------------------------------------------
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-11 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_01@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-14' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_01@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-14' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_02@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-07-05' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_02@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-07-05' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-19 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_02@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-23' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_02@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-23' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_03@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-07-11' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_03@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-07-11' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-17 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_04@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-06-20' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_04@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-06-20' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_05@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-30' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_05@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-30' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-18 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_05@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-22' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_05@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-22' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_05@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-28' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_05@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-28' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_06@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-29' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_06@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-29' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-22 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_06@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-23' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_06@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-23' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-13 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_07@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-18' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_07@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-18' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-13 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_07@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-16' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_07@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-16' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-21 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_08@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-06-26' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_08@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-06-26' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_08@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-06-27' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_08@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-06-27' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-17 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_09@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-06-20' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_09@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-06-20' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_09@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-06-26' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_09@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-06-26' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-15 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_10@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-16' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_10@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-16' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-18 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_10@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-22' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_10@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-22' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_10@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-07-02' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_10@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-07-02' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-15 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_11@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-06-19' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_11@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-06-19' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_11@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-07-05' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_11@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-07-05' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_12@flexitytest.com' AND c.class_name = 'Spin Cycle Express' AND c.date = '2026-07-08' AND c.time = '06:30:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_12@flexitytest.com' AND c2.class_name = 'Spin Cycle Express' AND c2.date = '2026-07-08' AND c2.time = '06:30:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-13 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_12@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-15' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_12@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-15' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_13@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-07-09' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_13@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-07-09' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-15 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_13@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-06-20' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_13@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-06-20' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-22 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_13@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-23' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_13@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-23' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-16 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_14@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-18' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_14@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-18' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-17 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_14@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-21' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_14@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-21' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_14@flexitytest.com' AND c.class_name = 'Spin Cycle Express' AND c.date = '2026-07-01' AND c.time = '06:30:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_14@flexitytest.com' AND c2.class_name = 'Spin Cycle Express' AND c2.date = '2026-07-01' AND c2.time = '06:30:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_15@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-29' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_15@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-29' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_15@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-30' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_15@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-30' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-19 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_15@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-06-20' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_15@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-06-20' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-14 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_16@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-06-19' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_16@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-06-19' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-24 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_17@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-25' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_17@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-25' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_18@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-07-07' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_18@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-07-07' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-14 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_18@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-16' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_18@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-16' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_19@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-28' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_19@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-28' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_20@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-07-09' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_20@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-07-09' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_20@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-07-07' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_20@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-07-07' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_20@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-07-03' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_20@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-07-03' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-15 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_21@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-06-19' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_21@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-06-19' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-16 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_21@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-18' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_21@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-18' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_22@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-07-09' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_22@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-07-09' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_23@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-07-03' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_23@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-07-03' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-13 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_24@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-16' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_24@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-16' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-19 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_24@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-21' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_24@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-21' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_25@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-07-02' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_25@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-07-02' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_25@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-30' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_25@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-30' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-22 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_25@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-23' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_25@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-23' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_26@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-07-02' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_26@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-07-02' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-15 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_26@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-16' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_26@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-16' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_27@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-07-02' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_27@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-07-02' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_27@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-07-07' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_27@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-07-07' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-13 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_28@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-18' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_28@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-18' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-14 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_28@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-16' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_28@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-16' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_28@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-07-11' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_28@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-07-11' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-14 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_29@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-06-19' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_29@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-06-19' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-10 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_29@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-15' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_29@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-15' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_29@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-30' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_29@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-30' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_30@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-29' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_30@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-29' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-22 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_31@flexitytest.com' AND c.class_name = 'Spin Cycle Express' AND c.date = '2026-06-24' AND c.time = '06:30:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_31@flexitytest.com' AND c2.class_name = 'Spin Cycle Express' AND c2.date = '2026-06-24' AND c2.time = '06:30:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_31@flexitytest.com' AND c.class_name = 'Morning Yoga Flow' AND c.date = '2026-06-29' AND c.time = '07:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_31@flexitytest.com' AND c2.class_name = 'Morning Yoga Flow' AND c2.date = '2026-06-29' AND c2.time = '07:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-24 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_32@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-25' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_32@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-25' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_33@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-28' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_33@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-28' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_33@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-07-11' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_33@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-07-11' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-24 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_34@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-25' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_34@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-25' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_35@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-30' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_35@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-30' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-15 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_35@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-16' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_35@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-16' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-22 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_36@flexitytest.com' AND c.class_name = 'Spin Cycle Express' AND c.date = '2026-06-24' AND c.time = '06:30:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_36@flexitytest.com' AND c2.class_name = 'Spin Cycle Express' AND c2.date = '2026-06-24' AND c2.time = '06:30:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-19 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_36@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-23' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_36@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-23' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-23 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_37@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-06-26' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_37@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-06-26' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_37@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-28' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_37@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-28' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_37@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-07-03' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_37@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-07-03' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_38@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-07-04' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_38@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-07-04' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_38@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-28' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_38@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-28' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-14 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_39@flexitytest.com' AND c.class_name = 'Strength Foundations' AND c.date = '2026-06-18' AND c.time = '17:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_39@flexitytest.com' AND c2.class_name = 'Strength Foundations' AND c2.date = '2026-06-18' AND c2.time = '17:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-19 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_39@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-21' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_39@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-21' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_40@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-07-05' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_40@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-07-05' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-25 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_41@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-07-07' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_41@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-07-07' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-18 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_41@flexitytest.com' AND c.class_name = 'HIIT Blast' AND c.date = '2026-06-23' AND c.time = '18:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_41@flexitytest.com' AND c2.class_name = 'HIIT Blast' AND c2.date = '2026-06-23' AND c2.time = '18:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-21 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_42@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-23' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_42@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-23' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_42@flexitytest.com' AND c.class_name = 'Spin Cycle Express' AND c.date = '2026-07-01' AND c.time = '06:30:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_42@flexitytest.com' AND c2.class_name = 'Spin Cycle Express' AND c2.date = '2026-07-01' AND c2.time = '06:30:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-20 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_43@flexitytest.com' AND c.class_name = 'Spin Cycle Express' AND c.date = '2026-06-24' AND c.time = '06:30:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_43@flexitytest.com' AND c2.class_name = 'Spin Cycle Express' AND c2.date = '2026-06-24' AND c2.time = '06:30:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_44@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-07-11' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_44@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-07-11' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_45@flexitytest.com' AND c.class_name = 'Pilates Core' AND c.date = '2026-07-04' AND c.time = '09:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_45@flexitytest.com' AND c2.class_name = 'Pilates Core' AND c2.date = '2026-07-04' AND c2.time = '09:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-28 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_46@flexitytest.com' AND c.class_name = 'Spin Cycle Express' AND c.date = '2026-07-01' AND c.time = '06:30:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_46@flexitytest.com' AND c2.class_name = 'Spin Cycle Express' AND c2.date = '2026-07-01' AND c2.time = '06:30:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-10 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_47@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-14' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_47@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-14' AND c2.time = '12:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-27 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_48@flexitytest.com' AND c.class_name = 'Boxing Fundamentals' AND c.date = '2026-07-10' AND c.time = '19:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_48@flexitytest.com' AND c2.class_name = 'Boxing Fundamentals' AND c2.date = '2026-07-10' AND c2.time = '19:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-26 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_49@flexitytest.com' AND c.class_name = 'Evening Spin' AND c.date = '2026-06-30' AND c.time = '20:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_49@flexitytest.com' AND c2.class_name = 'Evening Spin' AND c2.date = '2026-06-30' AND c2.time = '20:00:00'
);
INSERT INTO `class_bookings` (`user_id`, `class_id`, `booked_at`)
SELECT u.id, c.id, '2026-06-13 09:00:00'
FROM `users` u, `classes` c
WHERE u.email = 'test_user_50@flexitytest.com' AND c.class_name = 'Cardio Circuit' AND c.date = '2026-06-14' AND c.time = '12:00:00'
AND NOT EXISTS (
  SELECT 1 FROM class_bookings cb2 JOIN users u2 ON cb2.user_id = u2.id JOIN classes c2 ON cb2.class_id = c2.id
  WHERE u2.email = 'test_user_50@flexitytest.com' AND c2.class_name = 'Cardio Circuit' AND c2.date = '2026-06-14' AND c2.time = '12:00:00'
);

-- ============================================================
-- CLEANUP: removes the test users AND (via ON DELETE CASCADE)
-- their memberships, payments, health_stats, bookings & notifications.
-- Run this later whenever you want the test data gone:
--
--   DELETE FROM users WHERE email LIKE 'test_user_%@flexitytest.com';
--
-- OPTIONAL: also remove the demo trainers and demo classes created above
-- (only do this if no real bookings depend on them):
--
--   DELETE FROM classes WHERE class_name IN
--     ('Morning Yoga Flow','HIIT Blast','Spin Cycle Express','Strength Foundations',
--      'Boxing Fundamentals','Pilates Core','Cardio Circuit','Evening Spin');
--   DELETE FROM trainers WHERE email IN
--     ('jordan.blake@flexitygym.com','morgan.reyes@flexitygym.com',
--      'taylor.brooks@flexitygym.com','casey.nguyen@flexitygym.com');
-- ============================================================
