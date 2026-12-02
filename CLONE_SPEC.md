# CLONE_SPEC.md - v3.verbranntezone.ch Clean-Room Specification

**Version:** 1.0  
**Date:** 2026-12-02  
**Author:** REA-Spezialist (Black Box Reverse Engineering)  
**Status:** Initial Analysis Complete

---

## 1. Overview

### 1.1 System Purpose
Verbrannte Zone 3 (VZ3) is a browser-based post-apocalyptic strategy game set in the year 3406. Players manage provinces, build infrastructure, trade resources, and interact with other players in a shared world map.

### 1.2 Target Audience
Single-player and multiplayer strategy game enthusiasts interested in resource management, base building, and economic simulation.

### 1.3 Core Game Loop
1. Login → View province dashboard
2. Manage resources (production/consumption)
3. Build/upgrade buildings
4. Trade with other provinces
5. Expand to new territories

---

## 2. User Interface Specification

### 2.1 Architecture: iframe-based Layout

The entire UI is built using nested iframes with a fixed background layout:

```
┌─────────────────────────────────────────────────────┐
│  Background Layer (CSS positioned divs with bg images) │
├───────────┬──────────────────────┬───────────────────┤
│ data.php  │   top.php            │   alert.php       │
│ (player)  │   (banner/ad)        │   (notifications) │
├───────────┼──────────────────────┤                   │
│ login-    │   aktprovinz.php     │   info.php (main) │
│ werbung   │   (current province) │   (dashboard)     │
├───────────┼──────────────────────┤                   │
│ provinz-  │   karte.php          │   (various pages) │
│ en.php    │   (map view)         │                   │
│ (nav)     ├──────────────────────┤                   │
│           │   Various links      │                   │
│           │   (bottom area)      │                   │
└───────────┴──────────────────────┴───────────────────┘
```

**Frame Names:**
- `data` - Player info (top-left)
- `info` - Login advertising/banner (left)
- `nav` - Province navigation (bottom-left)
- `upper` / `top` - Top banner/advertisement
- `main` - Main content area (center)
- `alert` - Notification panel (top-right)
- `akprov` - Active province indicator

### 2.2 Screens & Pages

#### 2.2.1 Login Screen
- **URL:** `index.php` (POST)
- **Fields:** `nick`, `passwort`, `lsguid` (boolean)
- **Session:** PHPSESSID cookie
- **Encoding:** ISO-8859-1

#### 2.2.2 Dashboard (info.php)
Shows province overview with:
- Weather icon
- Province name and type
- Owner, status, population
- Moral, health, money, tech level
- Population count
- Army strength
- Housing capacity
- Workplace capacity
- Free storage space
- Road network quality
- Work points

#### 2.2.3 Map View (karte.php)
- Grid-based map with coordinates X: 20-26, Y: 4-10 (local view)
- Province tiles with background images indicating terrain type
- Player crests overlaid on owned provinces
- Links to `open.php?provinz=X/Y` for province details

#### 2.2.4 Province Details (open.php)
- Basic info: weather, terrain type, province name
- Owner information with player link
- Status (bewohnt/verlassen)
- Population and army stats
- Housing and workplace capacity

#### 2.2.5 Storage/Inventory (lager.php)
- Table of resources with quantities
- Buy/Sell favorite checkboxes (favk_X, favv_X)
- Province selector dropdown

#### 2.2.6 Buildings (bebauung.php)
- List of buildings in province
- Disabled buildings indicator
- Province selector

#### 2.2.7 Trade Overview (handelsuebersicht.php)
- Trade routes by ID
- Price lists per route

#### 2.2.8 Forum (forumnew.php)
- Multiple forum categories
- Thread listings

### 2.3 State Machines

#### Authentication Flow
```
Guest → Login Form → POST index.php → Session Cookie → Dashboard
Session Expired → Redirect to Login
```

#### Province Navigation
```
Map View → Click Province → open.php → Details/Buildings/Storage
```

---

## 3. API Specification

### 3.1 Endpoints

All endpoints return HTML (not JSON). Data is embedded in table structures.

| Endpoint | Method | Description | Auth Required |
|----------|--------|-------------|---------------|
| `index.php` | POST | Login | No |
| `info.php` | GET | Dashboard | Yes |
| `karte.php` | GET | Map view | Yes |
| `lager.php` | POST | Storage management | Yes |
| `bebauung.php` | GET/POST | Building management | Yes |
| `open.php` | GET | Province details | Yes |
| `mapi.php` | GET | Province info (AJAX) | Yes |
| `handelsuebersicht.php` | GET | Trade overview | Yes |
| `handelsuebersicht2.php?id=X` | GET | Trade route prices | Yes |
| `preisliste.php` | GET | Price list | Yes |
| `forumnew.php` | GET | Forum listing | Yes |
| `inbox.php` | GET | Messages | Yes |
| `diplomatie.php` | GET | Diplomacy | Yes |
| `allianzen.php` | GET | Alliances | Yes |
| `gamelog.php` | GET | Game history | Yes |
| `statistiknavi.php` | GET | Statistics | Yes |

### 3.2 Authentication
- **Method:** Session-based (PHPSESSID cookie)
- **Login POST fields:** `nick`, `passwort`, `lsguid=false`
- **Session expiry:** ~2 days (Löschlevel increases with inactivity)
- **Cookie file:** Save with `curl -c cookies.txt`

### 3.3 AJAX Endpoints
- `alert.php?ayax=1&counter=N` - Notification polling (every 10s)
- `mapi.php?provinz=X/Y` - Province info for hover tooltips

---

## 4. Data Formats & Protocols

### 4.1 Character Encoding
- **All pages:** ISO-8859-1 (Latin-1)
- **Content-Type header:** `text/html; charset=ISO-8859-1`

### 4.2 Response Format
- **HTML tables** with CSS classes for styling
- **CSS classes indicate categories:** `Baustoff`, `Nahrung`, `Getränk`, etc.
- **No JSON API** - all data embedded in HTML

### 4.3 Image Assets
- **Location:** `design/`, `map/<number>/` directories
- **Formats:** GIF, PNG
- **Types:** Background tiles, building icons, player crests, weather icons

---

## 5. Game Data & Mechanics

### 5.1 Resources (44 total)

| Category | Count | Examples |
|----------|-------|----------|
| Baustoff (Building Material) | 8 | Bauholz, Eisen, Kupfer, Stein, Kies, Seile, Werkzeug, Edelholz |
| Nahrung (Food) | 12 | Wasser, Mais, Beeren, Datteln, Fisch, Fleisch, Honig, Kartoffeln, Reis, Orangen, Weintrauben, Äpfel |
| Getränk (Drink) | 1 | Wasser |
| Industriegut (Industrial Good) | 9 | Flachs, Getreide, Gummi, Häute, Rattanfasern, Schilf, Stroh, Wachs, Wolle, Zuckerrüben |
| Verbrauchsgut (Consumable) | 7 | Fell, Handelsgüter, Kerzen, Kräuter, Leder, Stoffe, Tee |
| Transport | 2 | Handelskarren |
| Tier (Animal) | 2 | Nuggrets, Wollspinnen |
| Waffe (Weapon) | 1 | Holzspeer |
| Genussgut (Luxury Good) | 2 | Hanf, Tabak |

### 5.2 Price System
Each resource has:
- **Karte Ø** - Average market price across all provinces
- **Staatspreise** - Provincial state prices
- **Eigene Staatspreise** - Player's own province prices
- **Percentage indicator** - Price deviation from average

### 5.3 Province Statistics (from open.php?vw=1)
- **Moral:** 0-100 scale (example: 58)
- **Gesundheit (Health):** 0-100 scale (example: 52)
- **Geld (Money):** Currency amount
- **Tech:** Technology level (example: 13)
- **Volk (Population):** Number of citizens (example: 80)
- **Armee:** Military strength with capacity (example: 20(100/0))
- **Wohnraum:** Housing capacity with current usage (example: 100 (20))
- **Arbeitsplätze:** Workplace capacity with current usage (example: 33 (-13))
- **Freier Lagerraum:** Free storage space (example: 18936)
- **Strassennetz:** Road network quality (--- to +++)
- **Arbeitspunkte:** Work points for construction

### 5.4 Map System
- **Coordinate system:** X (20-26 local, full map larger), Y (4-10)
- **Tile types:** 84 unique tile images
- **Province types:** Bunker, Verlassene Ruinen, Camp, Siedlung
- **Special buildings:** Flughafen, Kontor, Anlegestelle, Hafen, Regierungssitz
- **Walls:** Pallisadenwall, Steinwall, Befestigungswall

### 5.5 Weather System
- Icons in `design/wet*.gif`
- Types: leer, leicht bewölkt, etc.

---

## 6. Settings & Persistence

### 6.1 Server-Side Storage
- **Session:** PHPSESSID cookie
- **Player data:** Stored in server database (inferred)

### 6.2 Client-Side
- **No LocalStorage/IndexedDB detected** - all state server-side
- **Cookies:** PHPSESSID only

---

## 7. Error Handling

### 7.1 Known States
- **Login failure:** Shows error message on login page
- **Session expired:** Redirects to login
- **Invalid province:** Shows error or default view

### 7.2 Edge Cases
- **Empty provinces:** Shown as "leer" with terrain type
- **Inactive players:** Löschlevel increases (3/11 for HeinerWallace)
- **No alliance:** Shows "keine"

---

## 8. Security Considerations

### 8.1 Authentication
- Session-based with PHPSESSID
- Passwords hashed server-side (inferred)

### 8.2 Input Validation
- Province coordinates validated as integers
- Form submissions use POST with specific field names

### 8.3 CSRF Protection
- Not explicitly detected in HTML forms
- Session cookie required for all actions

---


### 5.4 Gebäude-System (90 Gebäude)

**18 Kategorien:** Wohnhaus, Weg, Vorgabe, Tierzucht, Start, Speziell, Schmiede, Rüstungsindustrie, Mission, Lager, Küste, Industrie, Grube, Forschung, Farm, Ausbildung, Ausbau, Abbau

**Beispiele:**
| ID | Name | Kategorie | Typ | Stufen | Tech-Kosten | Baukosten |
|----|------|-----------|-----|--------|-------------|-----------|
| 173 | Blockhaus | Wohnhaus | Stadt | 10 | 40 | 5000(2000) |
| 172 | Steueramt | Speziell | Stadt | 1 | 40 | - |
| 156 | Beisser-Werkstatt | Industrie | Stadt | 10 | 35 | - |
| 98 | Lehmgrube | Grube | Land | 1 | 30 | - |
| 389 | Leuchtturm | Küste | Land | 1 | 28 | - |

Siehe `game_data/buildings.json` für alle 90 Gebäude.


### 5.5 Einheiten-System (7 Einheiten)

| ID | Name | Kategorie | Typ |
|----|------|-----------|-----|
| 1 | Rekrut(en) | Infanterie | Infanterie |
| 2 | Handelskarren | Handelsfahrzeug | Handelsfahrzeug |
| 10 | Speerkämpfer | Infanterie | Infanterie |
| 21 | Siedler | Zivilist | Zivilist |
| 34 | Handelskarren | Handelsfahrzeug | Handelsfahrzeug |
| 120 | Handelskarren | Handelsfahrzeug | Handelsfahrzeug |
| 133 | Pionier | Infanterie | Infanterie |

Siehe `game_data/units.json` für alle Einheiten.


### 5.6 Regierungsformen

| ID | Name | Tech-Kosten | Sitz-Größe | Max. Provinzen |
|----|------|-------------|------------|----------------|
| 1 | Stamm | 0 | 0 | 2 |
| 2 | Anarchie | 0 | 0 | 0 |

Siehe `game_data/governments.json`.



### 5.7 Spielereignisse (Gamelog)

**0 events recorded**, 0 event types:



Siehe `game_data/gamelog_events.json` für alle Events.



### 5.7 Spielereignisse (Gamelog)

**100 events recorded**, 9 event types:

- **Kultur** (36 occurrences) - Cultural influence changes, territory expansion/contraction
- **Feldkämpfe** (31 occurrences) - Radioactive rain, droughts, strikes, water depletion
- **Provinz Infos** (12 occurrences) - Building special structures (nuclear plants, treatment facilities, baths, parks)
- **Staatsformen** (9 occurrences) - Government changes, anarchy declarations
- **Ausbauen von Provinzen** (7 occurrences) - Province upgrades (Camp → Settlement → Town → City)
- **Bau von Festigungsanlagen** (2 occurrences) - Wall construction (palisade, stone, fortification)
- **Bunker Öffnungen** (1 occurrence) - Bunker activation
- **Umbenennen von Provinzen** (1 occurrence) - Province renaming
- **Provinz wieder leer** (1 occurrence) - Province abandonment after uprising

See `game_data/gamelog_events.json` for all events.


## 9. Unknowns & Assumptions

### UNKNOWN (Requires Further Investigation)
- [ ] Crafting recipes and mechanics
- [ ] Building upgrade costs and requirements
- [ ] Combat/diplomacy system details
- [ ] Alliance mechanics
- [ ] Quest/event system
- [ ] Player-to-player trading mechanics
- [ ] Resource production rates per building type

### Assumptions
1. Database is MySQL (standard PHP stack)
2. Game world regenerates periodically
3. Resource prices fluctuate based on supply/demand
4. Buildings produce/consume resources over time

---

## 10. Evidence Index

### Key Files Analyzed
| File | Size | Content |
|------|------|---------|
| `gebaeudelist.php` | 61,088 B | All 90 buildings with stats |
| `gamelog.php` | 49,158 B | Game history/events |
| `regierungenlist.php` | 10,730 B | Government types |
| `einheitenlist.php` | 14,861 B | Unit types |
| `faq.php` | 97,713 B | FAQ documentation
| File | Size | Content |
|------|------|---------|
| `info_dashboard.html` | 8,741 B | Main layout with iframe structure |
| `karte_iframe.php` | 30,739 B | Map view with province grid |
| `preisliste.php` | 60,914 B | All 44 resource prices |
| `gamelog.php` | 49,158 B | Game history/events |
| `open_23_7_vw1.php` | 3,476 B | Province statistics |
| `bebauung_23_7.php` | 12,498 B | Building management UI |
| `lager_iframe.php` | 12,562 B | Storage/inventory UI |

### JavaScript Functions Identified
- `openInfoBox(URL)` - Opens info popup windows
- `openHelpBox(URL)` - Opens help popup windows
- `openDynaBox(URL, TARGET, width, height, left, top)` - Dynamic popup
- `overObjectUrl(objname, title, url)` - AJAX hover tooltips
- `callServer(url)` - XMLHttpRequest polling for alerts
- `zaehlen()` - Game clock updater (setInterval 1s)

### Game Clock
- **Year:** 3406
- **Hourly updates** via JavaScript setInterval

---

## Appendix A: Complete Resource Price Table

See `game_data/resources.json` for all 44 resources with prices.

## Appendix B: Map Tile Reference

See `karte_vollansicht.php` for full map with 2400 provinces and 84 tile types.

## Appendix C: iframe Architecture Diagram

```
index.php (outer frame)
├── data.php → name="data" (player info)
├── loginwerbung.php → name="info" (ad banner)
├── provinz.php → name="nav" (province nav)
├── top.php?halfbanner=1 → name="upper" (ad banner)
├── info.php → name="main" (dashboard content)
├── alert.php → name="alert" (notifications, AJAX polling)
└── aktprovinz.php → name="akprov" (current province indicator)
```
