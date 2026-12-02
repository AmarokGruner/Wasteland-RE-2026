# Verbrannte Zone 3 - Klon API-Spezifikation

## Übersicht
RESTful API für die Simulation von Verbrannte Zone 3 basierend auf Reverse Engineering-Daten.

---

## Endpunkte

### 1. GET /api/provinces/{x}/{y}
**Beschreibung:** Provinz-Status mit Gebäuden und Ressourcen

**Parameter:**
- `x` (integer): X-Koordinate (20-26)
- `y` (integer): Y-Koordinate (4-10)

**Response 200 OK:**
```json
{
  "province_id": "23/7",
  "x": 23,
  "y": 7,
  "owner": "Heinerwallace",
  "province_name": "Bunker 0064",
  "delete_level": 3,
  "buildings": [
    {"id": 1, "name": "Bunker", "level": 1},
    {"id": 11, "name": "Apfelplantage", "level": 1},
    {"id": 45, "name": "Feldweg", "level": 0},
    {"id": 46, "name": "Feldwegkreuzung", "level": 1},
    {"id": 93, "name": "Auffangbecken", "level": 0}
  ],
  "resources": [
    {"name": "Wasser", "resource_id": 2, "quantity": 187.0},
    {"name": "Mais", "resource_id": 24, "quantity": 119.0},
    {"name": "Notrationen", "resource_id": 53, "quantity": 77.0},
    {"name": "Kräuter", "resource_id": 31, "quantity": 68.0},
    {"name": "Äpfel", "resource_id": 22, "quantity": 54.0},
    {"name": "Bauholz", "resource_id": 67, "quantity": 49.0},
    {"name": "Handelsgüter", "resource_id": 6, "quantity": 49.0},
    {"name": "Stein", "resource_id": 4, "quantity": 49.0},
    {"name": "Kartoffeln", "resource_id": 13, "quantity": 47.0},
    {"name": "Beeren", "resource_id": 15, "quantity": 32.0},
    {"name": "Eisen", "resource_id": 5, "quantity": 4.0},
    {"name": "Handelskarren", "resource_id": 1, "quantity": 2.0},
    {"name": "Flachs", "resource_id": 119, "quantity": 1.0},
    {"name": "Kupfer", "resource_id": 83, "quantity": 1.0},
    {"name": "Zuckerrüben", "resource_id": 26, "quantity": 1.0}
  ]
}
```

**Response 403 Forbidden:**
```json
{
  "error": "nicht Ihr Feld",
  "message": "Kein Zugriff auf diese Provinz"
}
```

**Datenquelle:** `ressourcen_23_7.json`, `gebaeude_23_7.json`

---

### 2. GET /api/buildings/{id}/production
**Beschreibung:** Produktionsrate pro Gebäude (24 Stunden)

**Parameter:**
- `id` (integer): Gebäude-ID (1-406)

**Response 200 OK:**
```json
{
  "building_id": 1,
  "name": "Bunker",
  "category": "Start",
  "production_per_day": {
    "Wasser": {"resource_id": 2, "quantity": 50.0}
  },
  "transport_costs": {
    "land": 50,
    "water": 50
  }
}
```

**Response 404 Not Found:**
```json
{
  "error": "Gebäude nicht gefunden",
  "building_id": 999
}
```

**Datenquelle:** `production_rates.json` (41 Einträge)

---

### 3. POST /api/provinces/{x}/{y}/upgrade
**Beschreibung:** Gebäude-Ausbau auf höhere Stufe

**Parameter:**
- `x` (integer): X-Koordinate (20-26)
- `y` (integer): Y-Koordinate (4-10)

**Request Body:**
```json
{
  "building_id": 11,
  "target_level": 2
}
```

**Response 200 OK:**
```json
{
  "success": true,
  "building_id": 11,
  "building_name": "Apfelplantage",
  "previous_level": 1,
  "new_level": 2,
  "cost_mips": 15,
  "tech_level_required": 2,
  "message": "Gebäude erfolgreich ausgebaut"
}
```

**Response 400 Bad Request:**
```json
{
  "error": "Ungültige Anfrage",
  "message": "Gebäude kann nicht auf diese Stufe ausgebaut werden"
}
```

**Datenquelle:** `building_upgrades.json` (10 Gebäude, Stufen 1-10)

---

### 4. GET /api/map
**Beschreibung:** Alle Provinzen auf Karte (Grid X=20-26, Y=4-10)

**Response 200 OK:**
```json
{
  "provinces": [
    {"x": 23, "y": 7, "owner": "Heinerwallace", "name": "Bunker 0064"},
    {"x": 26, "y": 4, "owner": "Tikefi"},
    {"x": 26, "y": 5, "owner": "Tikefi"},
    {"x": 26, "y": 10, "owner": "Tikefi"}
  ],
  "total_provinces": 49,
  "grid_range": {"x_min": 20, "x_max": 26, "y_min": 4, "y_max": 10}
}
```

**Datenquelle:** DOM-Dump von `karte.php` (49 Provinzen)

---

### 5. GET /api/forums
**Beschreibung:** Alle Forum-Kategorien

**Response 200 OK:**
```json
{
  "categories": [
    {"id": 1, "name": "Allgemein", "forum_area": "VZ 3.5"},
    {"id": 2, "name": "Handel", "forum_area": "VZ 3.5"},
    {"id": 3, "name": "Rebirth", "forum_area": "Rebirth"}
  ],
  "total_categories": 16,
  "forum_areas": ["VZ 3.5", "Rebirth", "VZ 3.0 Archiv"]
}
```

**Datenquelle:** `forum_data.json` (16 Kategorien)

---

### 6. POST /api/messages/send
**Beschreibung:** Nachricht an anderen Spieler senden

**Request Body:**
```json
{
  "recipient": "Tikefi",
  "subject": "Handelsangebot",
  "content": "Ich biete 50 Äpfel für 100 MIPS"
}
```

**Response 200 OK:**
```json
{
  "success": true,
  "message_id": 12345,
  "sent_to": "Tikefi",
  "timestamp": "2026-12-01T17:30:00Z"
}
```

**Datenquelle:** Nachrichten-System (11 Boxen)

---

## Fehlerbehandlung

| Status | Bedeutung | Beispiel |
|--------|-----------|----------|
| 200 OK | Erfolg | Normale Response |
| 400 Bad Request | Ungültige Anfrage | Invalid building_id |
| 403 Forbidden | Kein Zugriff | "nicht Ihr Feld" |
| 404 Not Found | Nicht gefunden | Ungültige Koordinaten |
| 500 Internal Error | Server-Fehler | Unerwarteter Fehler |

---

## Datenquellen-Übersicht

| Datei | Inhalt | Einträge |
|-------|--------|----------|
| `production_rates.json` | Produktionsraten pro Gebäude | 41 |
| `building_upgrades.json` | Ausbau-Kosten pro Stufe | 10 Gebäude |
| `ressourcen_23_7.json` | Ressourcen auf Provinz 23/7 | 15 |
| `gebaeude_23_7.json` | Gebäude auf Provinz 23/7 | 5 |
| `handelsdaten.json` | Rohstoff-Preise (kaufen/verkaufen) | 33 |
| `forum_data.json` | Forum-Kategorien | 16 |

---

## Datenbank-Schema

Vollständiges Schema: `vz3_schema_final.sql`

**Tabellen:**
- `players` — Spieler-Daten
- `provinces` — Provinzen (Grid X=20-26, Y=4-10)
- `buildings` — Gebäude auf Provinzen
- `resources` — Ressourcen-Lagerbestand
- `production_rates` — Produktionsraten (24h)
- `building_upgrades` — Ausbau-Kosten pro Stufe
- `player_activity` — Login-Historie, Löschlevel
- `forum_categories` — Forum-Kategorien
- `chat_messages` — Chat-Nachrichten
- `events` — Events
- `missions` — Missionen
- `trades` — Handelshistorie
