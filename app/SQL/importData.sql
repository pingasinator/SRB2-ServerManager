START TRANSACTION;

-- import the gametypes

INSERT INTO gametype (name,identifier) Values ('Co-op','Co-op');
INSERT INTO gametype (name,identifier) Values ('Competition','Competition');
INSERT INTO gametype (name,identifier) Values ('Race','Race');
INSERT INTO gametype (name,identifier) Values ('Match','Match');
INSERT INTO gametype (name,identifier) Values ('Tag','Tag');
INSERT INTO gametype (name,identifier) Values ('Capture the flag','Ctf');

-- Import the gametypes types of level
INSERT INTO typeoflevel (typeoflevel,gametype_id) VALUE ('Co-op',1);
INSERT INTO typeoflevel (typeoflevel,gametype_id) VALUE ('Competition',2);
INSERT INTO typeoflevel (typeoflevel,gametype_id) VALUE ('Race',3);
INSERT INTO typeoflevel (typeoflevel,gametype_id) VALUE ('Match',4);
INSERT INTO typeoflevel (typeoflevel,gametype_id) VALUE ('Tag',5);
INSERT INTO typeoflevel (typeoflevel,gametype_id) VALUE ('CTF',6);

-- import the maps

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('1','Greenflower',1,'2');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('2','Greenflower',2,'3');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('3','Greenflower',3,'4');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('4','Techno Hill',1,'5');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('5','Techno Hill',2,'6');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('6','Techno Hill',3,'7');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('7','Deep Sea',1,'8');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('8','Deep Sea',2,'9');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('9','Deep Sea',3,'10');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('10','Castle Eggman',1,'11');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('11','Castle Eggman',2,'12');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('12','Castle Eggman',3,'13');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('13','Arid Canyon',1,'14');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('14','Arid Canyon',2,'15');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('15','Arid Canyon',3,'16');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('16','Red Volcano',1,'22');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('22','Egg Rock',1,'23');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('23','Egg Rock',2,'25');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('25','Black Core',1,'26');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('26','Black Core',2,'27');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('27','Black Core',3,'ENDING');

-- Bonus Levels

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('30','Frozen Hillside',0,'1100');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('31','Pipe Towers',NULL,'1100');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('32','Forest Fortress',NULL,'1100');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('33','Final Demo',0,'1100');

-- Challenge Stages

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('40','Haunted Heights',NULL,'41');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('41','Aerial Garden',NULL,'42');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('42','Azure Temple',NULL,'1100');

-- Special Stages

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('50','Floral Field',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('51','Toxic Plateau',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('52','Flooded Cove',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('53','Cavern Fortress',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('54','Dusty Wasteland',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('55','Magma Caves',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('56','Egg Satellite',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('57','Black Hole',NULL,NULL);

-- Multiplayer

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('60','MP Special Stage 1',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('61','MP Special Stage 2',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('62','MP Special Stage 3',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('63','MP Special Stage 4',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('64','MP Special Stage 5',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('65','MP Special Stage 6',NULL,NULL);
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('66','MP Special Stage 7',NULL,NULL);

-- NiGHTs Stages

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('70','Christmas Chime',NULL,'1100');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('71','Dream Hill',0,'1100');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('72','Alpine Paradise',1,'1100');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('73','Alpine Paradise',2,'1100');

-- Capture the Flag

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F0','Lime Forest',NULL,'F1');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F1','Lost Palace',NULL,'F2');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F2','Silver Cascade',NULL,'F3');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F3','Icicle Falls',NULL,'F4');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F4','Twisted Terminal',NULL,'F5');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F5','Clockwork Towers',NULL,'F6');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F6','Iron Turret',NULL,'F7');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F7','Dual Fortress',NULL,'F8');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F8','Nimbus Ruins',NULL,'F9');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('F9','Blazing Precipice',NULL,'FA');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('FA','Meadow Match',NULL,'F0');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('FB','Sapphire Rapids',NULL,'FA');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('G0','Metal Star',NULL,'G1');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('G1','Conveyor Conflict',NULL,'G2');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('G2','Isolated Canyon',NULL,'G0');

-- Match

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M0','Jade Valley',NULL,'M1');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M1','Noxious Factory',NULL,'M2');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M2','Tidal Palace',NULL,'M3');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M3','Thunder Citadel',NULL,'M4');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M4','Desolate Twilight',NULL,'M5');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M5','Frigid Mountain',NULL,'M6');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M6','Orbital Hangar',NULL,'M7');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M7','Sapphire Falls',NULL,'M8');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M8','Diamond Blizzard',NULL,'M9');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('M9','Celestial Sanctuary',NULL,'MA');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('MA','Frost Columns',NULL,'MB');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('MB','Meadow Match',NULL,'MC');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('MC','Granite Lake',NULL,'MD');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('MD','Summit Showdown',NULL,'ME');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('ME','Silver Shiver',NULL,'MF');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('MF','Uncharted Badlands',NULL,'MG');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('MG','Pristine Shores',NULL,'MH');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('MH','Crystalline Heights',NULL,'M0');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('N0','Starlit Warehouse',NULL,'N1');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('N1','Midnight Abyss',NULL,'N2');
INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('N2','Airborne Temple',NULL,'N0');

-- Tutorial

INSERT INTO map (id,levelName,ACT,NextLevel) VALUES ('Z0','Tutorial',0,'1');

-- Import types of level

-- Greenflower ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',1);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',1);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',1);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',1);

-- Greenflower ACT 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',2);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',2);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',2);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',2);

-- Greenflower ACT 3

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',3);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',3);

-- Techno Hill ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',4);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',4);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',4);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',4);

-- Techno Hill ACT 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',5);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',5);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',5);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',5);

-- Techno Hill ACT 3

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',6);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',6);

-- Deep Sea ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',7);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',7);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',7);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',7);

-- Deep Sea ACT 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',8);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',8);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',8);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',8);

-- Deep Sea ACT 3

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',9);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',9);

-- Castle Eggman ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',10);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',10);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',10);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',10);

-- Castle Eggman ACT 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',11);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',11);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',11);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',11);

-- Castle Eggman ACT 3

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',12);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',12);

-- Arid Canyon ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',13);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',13);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',13);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',13);

-- Arid Canyon ACT 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',14);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',14);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',14);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',14);

-- Arid Canyon ACT 3

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',15);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',15);

-- Red Volcano ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',16);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',16);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',16);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',16);

-- Egg Rock ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',17);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',17);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',17);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',17);

-- Egg Rock ACT 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',18);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',18);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',18);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',18);

-- Black Core ACT 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',19);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',19);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',19);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',19);

-- Black Core ACT 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',20);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',20);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',20);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',20);

-- Black Core ACT 3

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',21);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',21);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',21);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',21);

-- Frozen Hillside

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',22);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',22);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',22);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',22);

-- Pipe Towers

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',23);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',23);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',23);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',23);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Mario',23);

-- Forest Fortress

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',24);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',24);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',24);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',24);

-- Final Demo

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',25);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',25);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',25);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',25);

-- Haunted Heights

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',26);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',26);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',26);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',26);

-- Aerial Garden

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',27);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',27);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',27);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',27);

-- Azure Temple

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',28);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',28);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Competition',28);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Race',28);

-- Floral Field

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',29);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',29);

-- Toxic Plateau

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',30);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',30);

-- Flooded Cove

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',31);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',31);

-- Cavern Fortress

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',32);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',32);

-- Dusty Wasteland

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',33);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',33);

-- Magma Caves

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',34);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',34);

-- Egg Satellite

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',35);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',35);

-- Black Hole

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',36);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',36);

-- MP Special Stage 1

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',37);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',37);

-- MP Special Stage 2

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',38);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',38);

-- MP Special Stage 3

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',39);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',39);

-- MP Special Stage 4

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',40);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',40);

-- MP Special Stage 5

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',41);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',41);

-- MP Special Stage 6

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',42);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',42);

-- MP Special Stage 7

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',43);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',43);

-- Christmas Chime

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',44);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Xmas',44);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',44);

-- Dream Hill

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',45);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',45);

-- Alpine Paradise

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',46);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',46);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',46);

-- Alpine Paradise

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',47);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Co-op',47);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('NiGHTS',47);

-- Lime Forest

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',48);

-- Lost Palace

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',49);

-- Silver Cascade

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',50);

-- Icicle Falls

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',51);

-- Twisted Terminal

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',52);

-- Clockwork Towers

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',53);

-- Iron Turret

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',54);

-- Dual Fortress

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',55);

-- Nimbus Ruins

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',56);

-- Blazing Precipice

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',57);

-- Meadow Match

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',58);

-- Sapphire Rapids

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',59);

-- Metal Star

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',60);

-- Conveyor Conflict

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',61);

-- Isolated Canyon

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('CTF',62);

-- Jade Valley

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',63);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',63);
-- Noxious Factory

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',64);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',64);

-- Tidal Palace

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',65);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',65);

-- Thunder Citadel

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',66);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',66);

-- Desolate Twilight

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',67);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',67);

-- Frigid Mountain

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',68);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',68);

-- Orbital Hangar

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',69);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',69);

-- Sapphire Falls

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',70);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',70);

-- Diamond Blizzard

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',71);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',71);

-- Celestial Sanctuary

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',72);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',72);

-- Frost Columns

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',73);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',73);

-- Meadow Match

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',74);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',74);

-- Granite Lake

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',75);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',75);

-- Summit Showdown

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',76);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',76);

-- Silver Shiver

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',77);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',77);

-- Uncharted Badlands

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',78);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',78);

-- Pristine Shores

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',79);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',79);

-- Crystalline Heights

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',80);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',80);

-- Starlit Warehouse

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',81);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',81);

-- Midnight Abyss

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',82);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',82);

-- Airborne Temple

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Match',83);
INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Tag',83);

-- Tutorial

INSERT INTO typeoflevel (typeoflevel,map_db_id) VALUES ('Singleplayer',84);

COMMIT;