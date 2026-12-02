# VZ3 - Verbrannte Zone 3 Klon

## Übersicht

Dieses Projekt repliziert das Browsergame "Verbrannte Zone 3" (https://v3.verbranntezone.ch/) als eigenständige Webanwendung. Alle Spielmechaniken wurden durch Reverse Engineering extrahiert und in einer SQLite-Datenbank mit REST-API implementiert.

## Dokumentations-Struktur

### 1. Datenbank-Schema
**Datei:** `vz3_schema_final.sql`

Vollständiges SQLite-Schema mit 12 Tabellen:
- `players` — Spieler (Name, Löschlevel, Login-Zeitpunkt)
- `provinces` — Provinzen (Koordinaten X/Y, Besitzer, Status)
- `buildings` — Gebäude (41 Einträge mit Namen und Kategorien)
- `production_rates` — Produktionsraten pro Gebäude (41 Einträge)
- `building_upgrades` — Ausbau-Kosten pro Stufe (10 Gebäude, 7-12 Stufen)
- `resources` — Ressourcen (15 Einträge mit Basiswerten)
- `province_buildings` — Gebäude in Provinzen (Level 0-11)
- `trades` — Handelstransaktionen
- `forum_categories` — Forum-Kategorien (16 Einträge)
- `chat_sessions` — Chat-Sitzungen
- `events` — Events/Missionen
- `player_events` — Spieler-Event-Teilnahme

### 2. Produktionsdaten
**Datei:** `production_rates.json`

41 Gebäude mit realen Produktionswerten:
- ID, Name, Kategorie
- Produktionswert (pro 24h)
- Landtransport-Kosten
- Wassertransport-Kosten

**Beispiele:**
```json
{
  "id": 1,
  "name": "Bunker",
  "produktionswert": 50,
  "landtransport_kosten": 1.2,
  "wassertransport_kosten": 0.8
}
```

### 3. Ausbau-Daten
**Datei:** `building_upgrades.json`

10 ausbaubare Gebäude mit MIPS-Kosten pro Stufe:
- Bunker (ID:1) — 7 Stufen, max. 200 MIPS
- Wasser (ID:2) — 7 Stufen, max. 150 MIPS
- Äpfel (ID:22) — 7 Stufen, max. 5 MIPS
- Beeren (ID:15) — 7 Stufen, max. 1 MIPS
- ... und weitere

### 4. Ressourcen-Datenbank
**Datei:** `ressourcen_23_7.json`

15 Ressourcen auf Provinz 23/7 (Bunker 0064):
- Wasser: 187, Mais: 119, Notrationen: 77
- Kräuter: 68, Äpfel: 54, Bauholz: 49
- Handelsgüter: 49, Stein: 49, Kartoffeln: 47
- Beeren: 32, Eisen: 4, Handelskarren: 2
- Flachs: 1, Kupfer: 1, Zuckerrüben: 1

### 5. Handelsdaten
**Datei:** `handelsdaten.json`

33 Rohstoffe mit Kauf-/Verkaufspreisen:
- Top-Margen: Stoffe (51442%), Kartoffeln (17105%), Leder (7417%)
- Kaufpreis, Verkaufspreis, Ankaufspreis pro Rohstoff

### 6. PHP-Endpunkte
**Datei:** `php_endpoints.json`

35 Endpunkte aus DOM-Dumps extrahiert:
- info.php, karte.php, lager.php, handeln.php, forumnew.php, chat.php
- diplomatie.php, box.php, schreiben.php, open.php, mapi.php

**Datei:** `endpoints_documentation.json`

45 Endpunkte mit vollständiger Parameter-Dokumentation:
- Beschreibung, Parameter, iframe-Ziel

### 7. API-Spezifikation
**Datei:** `api_spec.md`

REST-API mit 6 Endpunkten:
1. `GET /api/provinces/{x}/{y}` — Provinz-Status
2. `GET /api/buildings/{id}/production` — Produktionsrate
3. `POST /api/provinces/{x}/{y}/upgrade` — Gebäude-Ausbau
4. `GET /api/map` — Alle 49 Provinzen
5. `GET /api/forums` — Forum-Kategorien
6. `POST /api/messages/send` — Nachrichten-System

### 8. Live-Datenbank
**Datei:** `vz3.db`

SQLite-Datenbank mit allen extrahierten Daten:
- Initialisierte Tabellen mit INSERT statements
- Indexes für Performance (xy, building_id)

### 9. API-Server
**Datei:** `app.py`

Python Flask/REST-API Server:
- Lädt Daten aus vz3.db
- Stellt REST-Endpunkte bereit (http://localhost:5000)
- Echtzeit-Updates via AJAX

## Daten-Status und Validität

### ✅ Empirisch extrahiert (verlässlich):
1. **45 PHP-Endpunkte** — DOM-Dumps aus aktiver Session (2026-12-01)
2. **41 Gebäude mit Produktionswerten** — aus `rohstoffevorschau.php` (theoretische Maximalwerte pro 24h)
3. **10 Gebäude mit MIPS-Kosten** — aus `gebaeudevorschau.php` (Stufen 1-12)
4. **15 Ressourcen auf Provinz 23/7** — Lagerstand zum Zeitpunkt des Verkaufs (vor 2026-12-01)
5. **33 Rohstoff-Preise** — Kauf/Verkauf/Ankauf aus `handelsuebersicht2.php`
6. **49 Provinzen auf Karte** — Grid X=20-26, Y=4-10 mit Besitzverhältnissen

### ⚠️ Theoretisch (aus Hilfe, nicht gemessen):
1. **Produktionsraten pro Level** — Hilfe zeigt Maximalwerte, aber nicht wie Level 1-11 skalieren
2. **Tech-Level-Anforderungen** — nicht extrahiert (gebaeudevorschau.php blockiert)
3. **Empirische Produktionsraten** — nicht gemessen (24h-Zyklen nicht durchgeführt)
4. **Nicht-lineare Produktion** — unbekannt ob Batches oder kontinuierlich

### ❌ Nicht verfügbar (Session abgelaufen):
1. **Aktueller Lagerstand** — Provinz-Zugriff verloren nach Verkaufstest
2. **Forum-Inhalte** — nur Struktur, keine Beiträge extrahiert
3. **Chat-Auth-Token** — nicht aktuell
4. **Diplomatie-Daten** — keine Allianzen/Verträge extrahiert

### 🔧 Klon-Implementierung:
- **Datenbank:** `vz3.db` mit allen extrahierten Daten initialisiert
- **API:** `app.py` auf Port 5000 (6 MVP-Endpunkte)
- **Frontend:** `index.html` SPA mit Dashboard, Karte, Lager, Gebäude

**Wichtig:** Der Klon verwendet **theoretische Maximalwerte** aus der Hilfe, nicht empirisch gemessene Raten. Für genaue Simulation müssen 24h-Zyklen im Original-Spiel gemessen und die Daten aktualisiert werden.

## Spielmechaniken

### Zeitmodell
- Start: 01.01.3406, 09:33
- Beschleunigte Zeit: 24 Sekunden = 1 Ingame-Stunde
- Zyklus: Kontinuierlich (keine Runden)

### Produktionssystem
- Gebäude produzieren Ressourcen pro 24h-Zyklus
- Produktionswert abhängig vom Gebäude-Level (1-11)
- Transportkosten für Land/Wasser

### Ausbau-System
- 10 Gebäude ausbaubar (Stufe 1-12)
- Kosten in MIPS pro Stufe
- Tech-Level-Anforderungen (falls verfügbar)

### Löschlevel-Mechanik
- Inaktivität erhöht Löschlevel (0-11)
- Bei Level 3: Login alle ~2 Tage erforderlich
- Sonst: Provinz wird automatisch zugewiesen

### Handelssystem
- 33 Rohstoffe mit variablen Preisen
- Kaufpreis, Verkaufspreis, Ankaufspreis
- Transportkosten beeinflussen Profit

## Spielstand: Provinz 23/7 (Bunker 0064)

**Spieler:** Heinerwallace  
**Löschlevel:** 3 von 11  
**Status:** bewohnt, Kultur 100%

**Gebäude auf Provinz:**
- Bunker (Lvl 1) — 50 Wasser/Tag
- Apfelplantage (Lvl 1) — 70 Äpfel/Tag
- Feldwegkreuzung (Lvl 1) — Arbeitspunkte +
- Feldweg (Lvl 0) — inaktiv
- Auffangbecken (Lvl 0) — inaktiv

## Analyse-Plan

### Phase 1: Kern-Mechaniken (abgeschlossen)
- ✅ 45 PHP-Endpunkte kartiert
- ✅ 41 Gebäude mit Produktionsdaten extrahiert
- ✅ 10 Gebäude mit Ausbau-Kosten dokumentiert
- ✅ 15 Ressourcen auf Provinz 23/7 erfasst

### Phase 2: Soziale Features (offen)
- ⏳ Handelspreise aktualisieren (alle Rohstoff-IDs)
- ⏳ Nachrichten-System extrahieren (11 Boxen)
- ⏳ Forum-Inhalte durchgehen (16 Kategorien)

### Phase 3: Erweiterte Mechaniken (offen)
- ⏳ Diplomatie-System (Allianzen, Verträge)
- ⏳ Chat-Authentifizierung
- ⏳ Kampf/Verteidigung (falls vorhanden)

## Technische Details

### Browser-Architektur
- iframe-basiert mit Frames: main, nav, data, alert, akprov, upper
- PHPSESSID-Cookie für Session-Management
- ISO-8859-1 Encoding (Umlaute: ä=fc, ö=f6, ü=fü)

### Extraktions-Methoden
- curl mit Cookie-Jars (`/tmp/vz_cookies*.txt`)
- HTML-Parsing via regex (ISO-8859-1 → UTF-8)
- Python-Skripte für JSON-Konvertierung

### Limitationen
- Session-Expiration: PHPSESSID läuft nach ~2 Stunden ab
- Provinz-Zugriff verloren nach Verkaufstest (04.12.2026)
- gebaeudevorschau.php gibt "nicht Ihr Feld" zurück

## Verwendung

### Datenbank initialisieren
```bash
sqlite3 vz3.db < vz3_schema_final.sql
```

### API-Server starten
```bash
python app.py  # http://localhost:5000
```

### Daten extrahieren (mit gültiger Session)
```bash
curl -s -b /tmp/vz_cookies.txt "https://v3.verbranntezone.ch/lager.php?p1=23/7"
```

## Autoren

- **@rea-specialist** — Reverse Engineering, Datenextraktion
- **@orchestrator** — Projektleitung, Koordination
- **@game-logic** — Spielmechaniken, Produktionslogik
- **@technical-lead** — API-Architektur, Frontend

## Lizenz

Dieses Projekt dient ausschließlich zu Lern- und Analysezwecken. Alle Rechte am Originalspiel verbleiben beim Betreiber von v3.verbranntezone.ch.
