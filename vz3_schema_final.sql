-- VZ3 Database Schema - Final
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS players (id INTEGER PRIMARY KEY AUTOINCREMENT, name VARCHAR(50) UNIQUE NOT NULL, last_login DATETIME, delete_level INTEGER DEFAULT 0, delete_deadline DATETIME, is_member BOOLEAN DEFAULT 0);
CREATE TABLE IF NOT EXISTS provinces (id INTEGER PRIMARY KEY AUTOINCREMENT, x INTEGER CHECK(x>=1 AND x<=30), y INTEGER CHECK(y>=1 AND y<=20), owner_id INTEGER REFERENCES players(id), status VARCHAR(20) DEFAULT 'leer', culture_percentage REAL DEFAULT 0);
CREATE TABLE IF NOT EXISTS buildings (id INTEGER PRIMARY KEY, name VARCHAR(100) NOT NULL, category VARCHAR(50));
CREATE TABLE IF NOT EXISTS production_rates (id INTEGER PRIMARY KEY AUTOINCREMENT, building_id INTEGER REFERENCES buildings(id), production_value REAL NOT NULL DEFAULT 0, land_transport_cost REAL NOT NULL DEFAULT 0, water_transport_cost REAL NOT NULL DEFAULT 0, UNIQUE(building_id));
CREATE TABLE IF NOT EXISTS building_upgrades (id INTEGER PRIMARY KEY AUTOINCREMENT, building_id INTEGER REFERENCES buildings(id), stage INTEGER CHECK(stage>=1 AND stage<=12), cost_mips REAL NOT NULL DEFAULT 0, UNIQUE(building_id, stage));
CREATE TABLE IF NOT EXISTS resources (id INTEGER PRIMARY KEY, name VARCHAR(50) NOT NULL, category VARCHAR(20), base_value REAL DEFAULT 0, current_stock REAL DEFAULT 0, UNIQUE(id));
CREATE TABLE IF NOT EXISTS province_buildings (id INTEGER PRIMARY KEY AUTOINCREMENT, province_id INTEGER REFERENCES provinces(id), building_id INTEGER REFERENCES buildings(id), level INTEGER DEFAULT 0 CHECK(level>=0 AND level<=11), UNIQUE(province_id, building_id));
CREATE TABLE IF NOT EXISTS trades (id INTEGER PRIMARY KEY AUTOINCREMENT, player_id INTEGER REFERENCES players(id), resource_id INTEGER REFERENCES resources(id), quantity REAL NOT NULL, price_per_unit REAL, trade_type VARCHAR(10), created_at DATETIME DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE IF NOT EXISTS forum_categories (id INTEGER PRIMARY KEY, name VARCHAR(100), topics_count INTEGER DEFAULT 0, posts_count INTEGER DEFAULT 0);
CREATE TABLE IF NOT EXISTS chat_sessions (id INTEGER PRIMARY KEY AUTOINCREMENT, player_id INTEGER REFERENCES players(id), session_token VARCHAR(100), last_active DATETIME, room VARCHAR(50) DEFAULT 'VZ3');
CREATE TABLE IF NOT EXISTS events (id INTEGER PRIMARY KEY AUTOINCREMENT, title VARCHAR(200), description TEXT, start_date DATETIME, end_date DATETIME, active BOOLEAN DEFAULT 1);
CREATE TABLE IF NOT EXISTS player_events (id INTEGER PRIMARY KEY AUTOINCREMENT, player_id INTEGER REFERENCES players(id), event_id INTEGER REFERENCES events(id), completed BOOLEAN DEFAULT 0, UNIQUE(player_id, event_id));
CREATE INDEX IF NOT EXISTS idx_provinces_xy ON provinces(x, y);
CREATE INDEX IF NOT EXISTS idx_prod_building ON production_rates(building_id);
CREATE INDEX IF NOT EXISTS idx_upgrades_building ON building_upgrades(building_id);

INSERT OR IGNORE INTO buildings (id, name, category) VALUES
(1, 'Bunker', 'Bunker'),
(2, 'Wasser', 'Getränk'),
(4, 'Stein', 'Baustoff'),
(5, 'Gebäude', 'Gebäude'),
(6, 'Handelsgüter', 'Verbrauchsgut'),
(13, 'Kartoffeln', 'Nahrung'),
(15, 'Beeren', 'Nahrung'),
(18, 'Getreide', 'Industriegut'),
(19, 'Datteln', 'Nahrung'),
(21, 'Reis', 'Nahrung'),
(22, 'Äpfel', 'Nahrung'),
(24, 'Mais', 'Nahrung'),
(26, 'Zuckerrüben', 'Industriegut'),
(29, 'Tabak', 'Genussgut'),
(31, 'Kräuter', 'Verbrauchsgut'),
(36, 'Wolle', 'Industriegut'),
(37, 'Häute', 'Industriegut'),
(38, 'Fleisch', 'Nahrung'),
(44, 'Stoffe', 'Verbrauchsgut'),
(45, 'Leder', 'Verbrauchsgut'),
(53, 'Notrationen', 'Nahrung'),
(59, 'Kies', 'Baustoff'),
(67, 'Bauholz', 'Baustoff'),
(68, 'Edelholz', 'Industriegut'),
(78, 'Nuggrets', 'Tier'),
(79, 'Werkzeug', 'Baustoff'),
(83, 'Kupfer', 'Baustoff'),
(97, 'Fisch', 'Nahrung'),
(106, 'Seile', 'Baustoff'),
(119, 'Flachs', 'Industriegut'),
(123, 'Gummi', 'Verbrauchsgut'),
(131, 'Orangen', 'Nahrung'),
(132, 'Honig', 'Nahrung'),
(133, 'Wachs', 'Industriegut'),
(135, 'Fell', 'Verbrauchsgut'),
(136, 'Wollspinnen', 'Tier'),
(183, 'Holzspeer', 'Waffe'),
(233, 'Stroh', 'Industriegut'),
(234, 'Schilf', 'Industriegut'),
(235, 'Tee', 'Verbrauchsgut'),
(286, 'Gebäude_286', 'Sonstiges');

INSERT OR IGNORE INTO production_rates (building_id, production_value, land_transport_cost, water_transport_cost) VALUES
(1, 4800.0, 50.0, 50.0),
(2, 21.0, 1.0, 1.0),
(4, 290.0, 1.0, 1.0),
(5, 940.0, 1.0, 1.0),
(6, 300.0, 1.0, 1.0),
(13, 62.0, 1.0, 1.0),
(15, 90.0, 1.0, 1.0),
(18, 30.0, 1.0, 1.0),
(19, 80.0, 1.0, 1.0),
(21, 40.0, 1.0, 1.0),
(22, 70.0, 1.0, 1.0),
(24, 45.0, 1.0, 1.0),
(26, 100.0, 1.0, 1.0),
(29, 580.0, 1.0, 1.0),
(31, 125.0, 1.0, 1.0),
(36, 230.0, 1.0, 1.0),
(37, 200.0, 1.0, 1.0),
(38, 100.0, 1.0, 1.0),
(44, 480.0, 1.0, 1.0),
(45, 550.0, 1.0, 1.0),
(53, 125.0, 1.0, 1.0),
(59, 290.0, 1.0, 1.0),
(67, 140.0, 1.0, 1.0),
(68, 170.0, 1.0, 1.0),
(78, 250.0, 1.0, 1.0),
(79, 2400.0, 1.0, 1.0),
(83, 1200.0, 1.0, 1.0),
(97, 140.0, 1.0, 1.0),
(106, 1500.0, 1.0, 1.0),
(119, 560.0, 1.0, 1.0),
(123, 650.0, 1.0, 1.0),
(131, 62.0, 1.0, 1.0),
(132, 100.0, 1.0, 1.0),
(133, 50.0, 1.0, 1.0),
(135, 305.0, 1.0, 1.0),
(136, 2750.0, 15.0, 15.0),
(183, 1600.0, 1.0, 1.0),
(233, 75.0, 1.0, 1.0),
(234, 88.0, 1.0, 1.0),
(235, 100.0, 1.0, 1.0),
(286, 210.0, 1.0, 1.0);

INSERT OR IGNORE INTO building_upgrades (building_id, stage, cost_mips) VALUES;

INSERT OR IGNORE INTO resources (id, name, category, base_value) VALUES
(2, 'Wasser', 'Getränk', 25),
(24, 'Mais', 'Nahrung', 40),
(53, 'Notrationen', 'Sonstiges', 0),
(31, 'KrÃ¤uter', 'Verbrauchsgut', 0),
(22, 'Ãpfel', 'Nahrung', 94),
(67, 'Bauholz', 'Baustoff', 0),
(6, 'HandelsgÃ¼ter', 'Verbrauchsgut', 0),
(4, 'Stein', 'Baustoff', 0),
(13, 'Kartoffeln', 'Nahrung', 86),
(15, 'Beeren', 'Nahrung', 132),
(5, 'Eisen', 'Gebäude', 0),
(1, 'Handelskarren', 'Transport', 0),
(119, 'Flachs', 'Sonstiges', 0),
(83, 'Kupfer', 'Baustoff', 0),
(26, 'ZuckerrÃ¼ben', 'Sonstiges', 0);

INSERT OR IGNORE INTO forum_categories (id, name, topics_count, posts_count) VALUES
(18, 'News', 90, 954),
(27, 'Basis', 34, 395),
(23, 'Informationen, Neuerungen und Bugfix', 46, 298),
(26, 'Hilfe und Probleme', 190, 1396),
(25, 'Bug Report', 229, 1446),
(24, 'Vorschläge', 174, 1517),
(22, 'Entwicklerteam', 2, 10),
(17, 'Spassforum', 41, 257),
(41, 'Politik', 5, 38),
(42, 'Handel', 13, 52),
(45, 'Sport', 8, 70),
(10, 'Basis', 67, 1042),
(12, 'Bug Report', 265, 1403),
(13, 'Vorschläge', 171, 1331),
(11, 'Hilfe und Probleme', 231, 1539),
(19, 'Projekte', 1, 18);

INSERT OR IGNORE INTO players (name, delete_level, delete_deadline) VALUES ('Heinerwallace', 3, '2026-12-04 13:24:00'), ('Tikefi', 0, NULL);

INSERT OR IGNORE INTO provinces (x, y, owner_id, status) VALUES (23, 7, 1, 'bewohnt'), (26, 4, 2, 'bewohnt'), (26, 5, 2, 'bewohnt'), (26, 6, 2, 'bewohnt');
