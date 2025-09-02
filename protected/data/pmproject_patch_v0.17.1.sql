-- change the existing database by adding new tables and changes existing ones
-- update the database on version 0.16.3 to version 0.17.1
-- remark: 
-- Update plants master data to comply with GPR fields and add new selector fields

-- Extend the existing plants table by data derived from GPR
ALTER TABLE `plants`
    ADD `L2ID` int(11) NOT NULL AFTER `ru`;
ALTER TABLE `plants`
   ADD `country_code` text NOT NULL AFTER `country`;
ALTER TABLE `plants`
    ADD `local_currency` text NOT NULL AFTER `country_code`;
ALTER TABLE `plants`
   ADD `active` int NOT NULL DEFAULT "1";
ALTER TABLE `plants`
   ADD `valid_from` date NOT NULL DEFAULT "1900-01-01";
ALTER TABLE `plants`
   ADD `valid_until` date NOT NULL DEFAULT "2100-12-31";
ALTER TABLE `plants`
  ADD `order_type` text NOT NULL AFTER `local_currency`;
ALTER TABLE `plants`
  ADD `cost_level` text NOT NULL AFTER `order_type`;


-- Update master data according to the Global Controlling data on SharePoint
UPDATE `plants` SET `L2ID`="805" WHERE	id=1;
UPDATE `plants` SET `L2ID`="702" WHERE	id=2;
UPDATE `plants` SET `L2ID`="306" WHERE	id=3;
UPDATE `plants` SET `L2ID`="209" WHERE	id=4;
UPDATE `plants` SET `L2ID`="501" WHERE	id=5;
UPDATE `plants` SET `L2ID`="605" WHERE	id=6;
UPDATE `plants` SET `L2ID`="301" WHERE	id=7;
UPDATE `plants` SET `L2ID`="601" WHERE	id=8;
UPDATE `plants` SET `L2ID`="834" WHERE	id=9;
UPDATE `plants` SET `L2ID`="811" WHERE	id=10;
UPDATE `plants` SET `L2ID`="802" WHERE	id=11;
UPDATE `plants` SET `L2ID`="503" WHERE	id=12;
UPDATE `plants` SET `L2ID`="815" WHERE	id=13;
UPDATE `plants` SET `L2ID`="302" WHERE	id=14;
UPDATE `plants` SET `L2ID`="102" WHERE	id=15;
UPDATE `plants` SET `L2ID`="812" WHERE	id=16;
UPDATE `plants` SET `L2ID`="505" WHERE	id=17;
UPDATE `plants` SET `L2ID`="101" WHERE	id=18;
UPDATE `plants` SET `L2ID`="701" WHERE	id=19;
UPDATE `plants` SET `L2ID`="810" WHERE	id=20;
UPDATE `plants` SET `L2ID`="825" WHERE	id=21;
UPDATE `plants` SET `L2ID`="206" WHERE	id=22;
UPDATE `plants` SET `L2ID`="831" WHERE	id=23;
UPDATE `plants` SET `L2ID`="806" WHERE	id=24;
UPDATE `plants` SET `L2ID`="104" WHERE	id=25;
UPDATE `plants` SET `L2ID`="307" WHERE	id=26;
UPDATE `plants` SET `L2ID`="603" WHERE	id=27;
UPDATE `plants` SET `L2ID`="804" WHERE	id=28;
UPDATE `plants` SET `L2ID`="835" WHERE	id=29;
UPDATE `plants` SET `L2ID`="303" WHERE	id=30;
UPDATE `plants` SET `L2ID`="602" WHERE	id=31;
UPDATE `plants` SET `L2ID`="836" WHERE	id=32;
UPDATE `plants` SET `L2ID`="304" WHERE	id=33;
UPDATE `plants` SET `L2ID`="705" WHERE	id=34;
UPDATE `plants` SET `L2ID`="707" WHERE	id=35;
UPDATE `plants` SET `L2ID`="403" WHERE	id=36;
UPDATE `plants` SET `L2ID`="401" WHERE	id=37;
UPDATE `plants` SET `L2ID`="402" WHERE	id=38;
UPDATE `plants` SET `L2ID`="310" WHERE	id=39;
UPDATE `plants` SET `L2ID`="703" WHERE	id=40;
UPDATE `plants` SET `L2ID`="809" WHERE	id=41;
UPDATE `plants` SET `L2ID`="507" WHERE	id=42;
UPDATE `plants` SET `L2ID`="704" WHERE	id=43;
UPDATE `plants` SET `L2ID`="832" WHERE	id=44;
UPDATE `plants` SET `L2ID`="801" WHERE	id=45;
UPDATE `plants` SET `L2ID`="822" WHERE	id=46;
UPDATE `plants` SET `L2ID`="813" WHERE	id=47;
UPDATE `plants` SET `L2ID`="506" WHERE	id=48;
UPDATE `plants` SET `L2ID`="208" WHERE	id=49;
UPDATE `plants` SET `L2ID`="202" WHERE	id=50;
UPDATE `plants` SET `L2ID`="807" WHERE	id=51;
UPDATE `plants` SET `L2ID`="201" WHERE	id=52;
UPDATE `plants` SET `L2ID`="803" WHERE	id=53;
UPDATE `plants` SET `L2ID`="305" WHERE	id=54;
UPDATE `plants` SET `L2ID`="821" WHERE	id=55;
UPDATE `plants` SET `L2ID`="308" WHERE	id=56;
UPDATE `plants` SET `L2ID`="309" WHERE	id=57;
UPDATE `plants` SET `L2ID`="103" WHERE	id=58;
UPDATE `plants` SET `L2ID`="814" WHERE	id=59;
UPDATE `plants` SET `L2ID`="833" WHERE	id=60;

-- Set the inital values for local_currency and country_code
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="701";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="705";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="704";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="703";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="702";
UPDATE `plants` SET `country_code`="NL", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="306";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="307";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="308";
UPDATE `plants` SET `country_code`="NL", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="309";
UPDATE `plants` SET `country_code`="BE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="810";
UPDATE `plants` SET `country_code`="BE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="814";
UPDATE `plants` SET `country_code`="CA", `local_currency`="CAD", `cost_level`="HC"  WHERE `L2ID`="832";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="806";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="802";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="803";
UPDATE `plants` SET `country_code`="UK", `local_currency`="GBP", `cost_level`="HC"  WHERE `L2ID`="812";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="301";
UPDATE `plants` SET `country_code`="FR", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="302";
UPDATE `plants` SET `country_code`="CA", `local_currency`="CAD", `cost_level`="HC"  WHERE `L2ID`="102";
UPDATE `plants` SET `country_code`="US", `local_currency`="USD", `cost_level`="HC"  WHERE `L2ID`="101";
UPDATE `plants` SET `country_code`="NZ", `local_currency`="NZD", `cost_level`="HC"  WHERE `L2ID`="206";
UPDATE `plants` SET `country_code`="BR", `local_currency`="BRL", `cost_level`="HC"  WHERE `L2ID`="104";
UPDATE `plants` SET `country_code`="RU", `local_currency`="RUB", `cost_level`="HC"  WHERE `L2ID`="303";
UPDATE `plants` SET `country_code`="NL", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="304";
UPDATE `plants` SET `country_code`="DK", `local_currency`="DKK", `cost_level`="HC"  WHERE `L2ID`="305";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="805";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="804";
UPDATE `plants` SET `country_code`="DK", `local_currency`="DKK", `cost_level`="HC"  WHERE `L2ID`="813";
UPDATE `plants` SET `country_code`="DK", `local_currency`="DKK", `cost_level`="HC"  WHERE `L2ID`="807";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="809";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="801";
UPDATE `plants` SET `country_code`="NZ", `local_currency`="NZD", `cost_level`="HC"  WHERE `L2ID`="825";
UPDATE `plants` SET `country_code`="SI", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="836";
UPDATE `plants` SET `country_code`="US", `local_currency`="USD", `cost_level`="HC"  WHERE `L2ID`="831";
UPDATE `plants` SET `country_code`="IN", `local_currency`="INR", `cost_level`="HC"  WHERE `L2ID`="209";
UPDATE `plants` SET `country_code`="PL", `local_currency`="PLN", `cost_level`="HC"  WHERE `L2ID`="602";
UPDATE `plants` SET `country_code`="CN", `local_currency`="CNY", `cost_level`="HC"  WHERE `L2ID`="208";
UPDATE `plants` SET `country_code`="CN", `local_currency`="CNY", `cost_level`="HC"  WHERE `L2ID`="202";
UPDATE `plants` SET `country_code`="CN", `local_currency`="CNY", `cost_level`="HC"  WHERE `L2ID`="201";
UPDATE `plants` SET `country_code`="CN", `local_currency`="CNY", `cost_level`="HC"  WHERE `L2ID`="823";
UPDATE `plants` SET `country_code`="CN", `local_currency`="CNY", `cost_level`="HC"  WHERE `L2ID`="822";
UPDATE `plants` SET `country_code`="IN", `local_currency`="INR", `cost_level`="HC"  WHERE `L2ID`="821";
UPDATE `plants` SET `country_code`="RU", `local_currency`="RUB", `cost_level`="HC"  WHERE `L2ID`="835";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="501";
UPDATE `plants` SET `country_code`="NL", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="503";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="505";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="507";
UPDATE `plants` SET `country_code`="CZ", `local_currency`="CZK", `cost_level`="HC"  WHERE `L2ID`="506";
UPDATE `plants` SET `country_code`="US", `local_currency`="USD", `cost_level`="HC"  WHERE `L2ID`="833";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="605";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="601";
UPDATE `plants` SET `country_code`="CH", `local_currency`="CHF", `cost_level`="HC"  WHERE `L2ID`="603";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="403";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="401";
UPDATE `plants` SET `country_code`="DE", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="402";
UPDATE `plants` SET `country_code`="IT", `local_currency`="EUR", `cost_level`="HC"  WHERE `L2ID`="310";
