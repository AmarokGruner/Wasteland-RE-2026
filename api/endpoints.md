# API Endpoints - VZ3

## Authentication

| Endpoint | Method | Description |
|----------|--------|-------------|
| `index.php` | POST | Login with nick/passwort/lsguid |

## Core Game Pages

| Endpoint | Method | Description | iframe target |
|----------|--------|-------------|---------------|
| `info.php` | GET | Province dashboard/main view | main |
| `karte.php` | GET | Map view with province grid | main |
| `lager.php` | POST | Storage/inventory management | main |
| `bebauung.php` | GET/POST | Building management | main |
| `open.php` | GET | Province details | info/nav |
| `mapi.php` | GET | Province info (AJAX hover) | - |

## Trade & Economy

| Endpoint | Method | Description |
|----------|--------|-------------|
| `handelsuebersicht.php` | GET | Trade overview |
| `handelsuebersicht2.php?id=X` | GET | Trade route prices (X=1-8) |
| `preisliste.php` | GET | Complete price list (44 resources) |

## Social & Communication

| Endpoint | Method | Description |
|----------|--------|-------------|
| `forumnew.php` | GET | Forum listing |
| `inbox.php` | GET | Player messages |
| `schreiben.php` | GET | Send message form |
| `chat.php` | GET | Chat interface |

## Administration

| Endpoint | Method | Description |
|----------|--------|-------------|
| `diplomatie.php` | GET | Diplomacy management |
| `allianzen.php` | GET | Alliance management |
| `gamelog.php` | GET | Game history/events |
| `statistiknavi.php` | GET | Statistics navigation |

## Navigation & Utility

| Endpoint | Method | Description | iframe target |
|----------|--------|-------------|---------------|
| `data.php` | GET | Player info display | data |
| `aktprovinz.php` | GET | Active province indicator | akprov |
| `alert.php` | GET | Notifications (AJAX polling) | alert |
| `top.php` | GET | Top banner/advertisement | upper |
| `loginwerbung.php` | GET | Login advertisement | info |
| `provinzen.php` | GET | Province list navigation | nav |
| `routenmenu.php` | GET | Route menu | main |

## AJAX Endpoints

| Endpoint | Parameters | Description |
|----------|------------|-------------|
| `alert.php` | `ayax=1`, `counter=N` | Notification polling (every 10s) |
| `mapi.php` | `provinz=X/Y` | Province info for hover tooltips |
