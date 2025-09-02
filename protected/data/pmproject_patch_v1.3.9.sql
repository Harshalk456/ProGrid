-- change the existing database by adding new tables and changes existing ones
-- update the database on version 1.3.8 to version 1.3.9
-- remark:
-- Insert new KPI to model savings from projects for data transfer from ProGrid to TMO
-- Extend table projects with a TMO effective date and fill it with data

INSERT INTO `kpi` (`id`, `shortname`, `name`, `description`, `category`, `unit`, `type`) VALUES 
(211, 'tmo_savings_actual', 'Productivity Actual Savings TMO', 'monthly actual (DoI 5) savings to be reported from progrid into tmo based on progrid projects. this kpi is computed every month based on the as-is situation of projects and is one 12th of the annual saving.', 'tmo', 'eur', ''),
(212, 'tmo_savings_forecast', 'Productivity Forecast Savings TMO', 'monthly forecast (DoI 1-4) savings to be reported from progrid into tmo based on progrid projects. this kpi is computed every month based on the as-is situation of projects and is one 12th of the annual saving.', 'tmo', 'eur', '');

-- Extend the table projects with the tmo effective date 
ALTER TABLE `projects` 
    ADD `tmo_effective_date` DATE NULL AFTER `end_date`; 

-- By default the field is set to the end_date of each project
UPDATE `Projects` SET `tmo_effective_date`=end_date;

-- INSERT tmo_savings_actuals into PlantKpi table as extracted from Tmo on 21.04.2022
INSERT INTO `plant_kpi` (`plants_id`, `kpi_id`, `year`, `month`, `value`) VALUES 
(1, 211, 2021, 0, 210612.96),
(3, 211, 2021, 0, 200240.59),
(4, 211, 2021, 0, 27530.5),
(63, 211, 2021, 0, 0),
(5, 211, 2021, 0, 130688.04),
(6, 211, 2021, 0, 16244.92),
(8, 211, 2021, 0, 25189.98),
(7, 211, 2021, 0, 1091303.98),
(11, 211, 2021, 0, 162993.29),
(12, 211, 2021, 0, 57839.58),
(15, 211, 2021, 0, 481699.92),
(16, 211, 2021, 0, 33419.53),
(18, 211, 2021, 0, 218729.32),
(19, 211, 2021, 0, 117499.92),
(20, 211, 2021, 0, 96782.69),
(69, 211, 2021, 0, 0),
(21, 211, 2021, 0, 34724.78),
(22, 211, 2021, 0, 125288.76),
(23, 211, 2021, 0, 119280.58),
(24, 211, 2021, 0, 84268.79),
(26, 211, 2021, 0, 68001.92),
(27, 211, 2021, 0, 80366.22),
(28, 211, 2021, 0, 0),
(29, 211, 2021, 0, 15672.96),
(30, 211, 2021, 0, 12719.33),
(31, 211, 2021, 0, 79867.92),
(32, 211, 2021, 0, 7356),
(34, 211, 2021, 0, 1471.28),
(35, 211, 2021, 0, 0),
(36, 211, 2021, 0, 977819.04),
(37, 211, 2021, 0, 412977.64),
(38, 211, 2021, 0, 20394.51),
(39, 211, 2021, 0, 148003.11),
(41, 211, 2021, 0, 28618.14),
(42, 211, 2021, 0, 86328.08),
(43, 211, 2021, 0, 25715.22),
(44, 211, 2021, 0, 20350.12),
(45, 211, 2021, 0, 123687.23),
(46, 211, 2021, 0, 23949),
(62, 211, 2021, 0, 51438),
(47, 211, 2021, 0, 20707.54),
(50, 211, 2021, 0, 122686.65),
(64, 211, 2021, 0, 5350.09),
(65, 211, 2021, 0, 63511.72),
(51, 211, 2021, 0, 68458),
(67, 211, 2021, 0, 0),
(66, 211, 2021, 0, 0),
(52, 211, 2021, 0, 97479.44),
(53, 211, 2021, 0, 134466.81),
(54, 211, 2021, 0, 0),
(40, 211, 2021, 0, 38840.31),
(2, 211, 2021, 0, 165986.82),
(55, 211, 2021, 0, 131498.36),
(68, 211, 2021, 0, 4420),
(56, 211, 2021, 0, 221114.8),
(57, 211, 2021, 0, 434865),
(59, 211, 2021, 0, 38388.96),
(60, 211, 2021, 0, 65000.04);

-- the following data set has been generated from an analysis of
-- existing data transfer files from ProGrid to TMO as executed 
-- by OpEx team. It defines proper distribution of projects savings
-- for the time between 04/2021 and 04/2022 based on booking dates.
-- older projects are out of scope of the TMO reporting anyway.
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=3;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=5;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=8;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=9;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=11;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=12;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=13;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=15;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=16;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=17;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=18;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=19;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=21;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=22;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=23;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=24;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=25;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=26;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=27;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=28;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=29;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=30;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=31;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=32;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=33;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=34;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=35;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=36;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=37;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=38;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=39;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=40;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=41;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=43;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=44;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=46;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=47;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=48;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=49;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=50;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=51;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=52;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=53;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=54;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=55;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=62;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=64;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=65;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=66;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=68;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=69;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=73;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=74;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=75;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=76;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=77;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=78;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=79;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=80;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=81;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=82;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=83;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=86;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=87;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=88;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=89;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=90;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=91;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=92;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=93;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=94;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=95;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=96;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=97;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=100;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=103;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=104;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=109;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=111;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=112;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=113;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=114;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=115;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=116;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=118;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=119;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=121;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=122;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=123;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=124;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=125;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=130;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=131;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=132;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=147;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=148;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=149;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=150;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=152;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=154;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=155;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=157;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=160;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=161;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=162;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=163;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=165;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=166;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=167;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=168;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=170;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=171;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=172;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=173;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=175;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=176;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=179;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=181;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=182;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=184;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=185;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=186;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=187;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=189;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=190;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=191;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=193;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=194;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=195;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=198;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=199;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=200;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=201;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=202;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=205;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=207;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=209;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=211;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=212;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=213;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=215;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=216;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=217;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=218;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=219;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=225;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=227;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=228;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=229;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=233;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=237;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=239;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=240;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=241;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=242;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=243;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=244;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=245;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=246;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=248;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=251;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=253;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=254;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=256;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=257;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=259;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=260;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=261;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=263;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=267;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=268;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=275;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=279;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=283;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=284;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=286;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=302;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=303;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=307;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=309;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=310;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=311;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=317;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=328;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=356;
UPDATE `projects` set tmo_effective_date = '2021-4-01' WHERE id=358;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=84;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=108;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=110;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=127;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=143;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=145;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=150;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=179;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=187;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=257;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=264;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=281;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=324;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=335;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=347;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=364;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=366;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=367;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=370;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=371;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=392;
UPDATE `projects` set tmo_effective_date = '2021-5-01' WHERE id=393;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=131;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=133;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=150;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=227;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=277;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=278;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=299;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=318;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=319;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=359;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=364;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=368;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=390;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=392;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=394;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=416;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=419;
UPDATE `projects` set tmo_effective_date = '2021-7-01' WHERE id=424;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=45;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=61;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=67;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=132;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=175;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=211;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=233;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=291;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=293;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=354;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=394;
UPDATE `projects` set tmo_effective_date = '2021-8-01' WHERE id=419;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=1;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=58;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=59;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=106;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=229;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=281;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=347;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=355;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=385;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=399;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=426;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=430;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=432;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=433;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=434;
UPDATE `projects` set tmo_effective_date = '2021-9-01' WHERE id=439;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=20;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=179;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=193;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=199;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=204;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=281;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=330;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=362;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=365;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=386;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=400;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=410;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=415;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=430;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=435;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=441;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=442;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=443;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=444;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=446;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=447;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=449;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=456;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=458;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=459;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=460;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=461;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=462;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=463;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=464;
UPDATE `projects` set tmo_effective_date = '2021-10-01' WHERE id=465;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=103;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=104;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=115;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=154;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=165;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=206;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=304;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=327;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=331;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=332;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=334;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=340;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=341;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=349;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=367;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=379;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=420;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=466;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=467;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=470;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=471;
UPDATE `projects` set tmo_effective_date = '2021-11-01' WHERE id=472;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=63;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=135;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=173;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=200;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=254;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=263;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=264;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=268;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=295;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=307;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=326;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=335;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=339;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=358;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=363;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=366;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=403;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=410;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=413;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=418;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=467;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=471;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=473;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=474;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=476;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=477;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=478;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=482;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=14;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=60;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=258;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=282;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=308;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=336;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=375;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=400;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=401;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=417;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=438;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=449;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=451;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=472;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=479;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=480;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=483;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=484;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=485;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=486;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=487;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=488;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=489;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=490;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=491;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=492;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=493;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=494;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=495;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=496;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=497;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=498;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=499;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=500;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=501;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=502;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=503;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=504;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=505;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=506;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=507;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=508;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=509;
UPDATE `projects` set tmo_effective_date = '2021-12-01' WHERE id=510;
UPDATE `projects` set tmo_effective_date = '2022-1-01' WHERE id=518;
UPDATE `projects` set tmo_effective_date = '2022-2-01' WHERE id=152;
UPDATE `projects` set tmo_effective_date = '2022-2-01' WHERE id=280;
UPDATE `projects` set tmo_effective_date = '2022-2-01' WHERE id=290;
UPDATE `projects` set tmo_effective_date = '2022-2-01' WHERE id=322;
UPDATE `projects` set tmo_effective_date = '2022-2-01' WHERE id=324;
UPDATE `projects` set tmo_effective_date = '2022-2-01' WHERE id=404;
UPDATE `projects` set tmo_effective_date = '2022-2-01' WHERE id=443;
UPDATE `projects` set tmo_effective_date = '2022-3-01' WHERE id=427;
UPDATE `projects` set tmo_effective_date = '2022-3-01' WHERE id=468;
UPDATE `projects` set tmo_effective_date = '2022-3-01' WHERE id=507;
UPDATE `projects` set tmo_effective_date = '2022-3-01' WHERE id=542;
UPDATE `projects` set tmo_effective_date = '2022-3-01' WHERE id=572;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=247;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=279;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=376;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=415;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=438;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=533;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=570;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=572;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=579;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=605;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=606;
UPDATE `projects` set tmo_effective_date = '2022-4-01' WHERE id=607;
