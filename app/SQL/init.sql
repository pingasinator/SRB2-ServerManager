START TRANSACTION;

CREATE TABLE IF NOT EXISTS `server`(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE,
    displayName VARCHAR(100),
    motd VARCHAR(255),
    maxPlayers INT,
    gameType VARCHAR(20),
    map VARCHAR(10) NOT NULL,
    timeLimit INT,
    pointLimit INT,
    forceCharacter VARCHAR(25),
    port INT,
    password VARCHAR(50),
    room VARCHAR(2),
    masterServer VARCHAR(100),
    allowDownload BOOLEAN,
    downloadSize INT
);

CREATE TABLE IF NOT EXISTS `gametype`(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(25),
    identifier VARCHAR(25),
    addon_id INT
);

CREATE TABLE IF NOT EXISTS `map`(
    db_id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    id VARCHAR(10) NOT NULL,
    levelName VARCHAR(100),
    ACT INT,
    NextLevel VARCHAR(10),
    addon_id INT
);

CREATE TABLE IF NOT EXISTS `typeoflevel`(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    typeoflevel VARCHAR(25),
    map_db_id INT,
    gametype_id INT
);

CREATE TABLE IF NOT EXISTS `addon`(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) UNIQUE,
    size INT,
    icon VARCHAR(100),
    description VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS `command`(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    command VARCHAR(50),
    server_id INT NOT NULL
);

CREATE TABLE IF NOT EXISTS `character`(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    skinName VARCHAR(25),
    displayName VARCHAR(25),
    addon_id INT
);

-- Associations

CREATE TABLE IF NOT EXISTS `server_load_addon`(
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    server_id INT NOT NULL,
    addon_id INT NOT NULL
);

-- FOREIGN KEYS

ALTER TABLE `command`
    ADD CONSTRAINT fk_command_server FOREIGN KEY (server_id) REFERENCES `server`(id) ON DELETE CASCADE;

ALTER TABLE `character`
    ADD CONSTRAINT fk_character_addon FOREIGN KEY (addon_id) REFERENCES `addon`(id) ON DELETE CASCADE;

ALTER TABLE `gametype`
    ADD CONSTRAINT fk_gametype_addon FOREIGN KEY (addon_id) REFERENCES `addon`(id) ON DELETE CASCADE;

ALTER TABLE `map`
    ADD CONSTRAINT fk_map_addon FOREIGN KEY (addon_id) REFERENCES `addon`(id) ON DELETE CASCADE;

ALTER TABLE `typeoflevel`
    ADD CONSTRAINT fk_typeoflevel_map FOREIGN KEY (map_db_id) REFERENCES `map`(db_id) ON DELETE CASCADE,
    ADD CONSTRAINT fk_typeoflevel_gametype FOREIGN KEY (gametype_id) REFERENCES `gametype`(id) ON DELETE CASCADE;

ALTER TABLE `server_load_addon`
    ADD CONSTRAINT fk_server_load_addon_server FOREIGN KEY (server_id) REFERENCES `server`(id) ON DELETE CASCADE;

COMMIT;