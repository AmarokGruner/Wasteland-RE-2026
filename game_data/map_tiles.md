# Map Tiles - VZ3

## Tile Categories

### Province Types (p1-*)
| File | Type | Description |
|------|------|-------------|
| p1-0.gif | Empty | Unclaimed territory |
| p1-1.gif through p1-8.gif | Camp | Various camp types |
| p1-b.gif | Bunker | Underground facility |
| p1-r.gif | Ruinen | Abandoned ruins |

### Special Buildings
| File | Type | Description |
|------|------|-------------|
| pfh.png | Flughafen | Airport |
| pk.png | Kontor | Trading office |
| ph1.png | Anlegestelle | Dock |
| ph2.png | Hafen | Harbor |
| pr.png | Regierungssitz | Government seat |

### Walls (f1***)
| File | Type | Description |
|------|------|-------------|
| f108.gif | Pallisadenwall | Palisade wall (weak) |
| f109.gif | Steinwall | Stone wall (medium) |
| f110.gif | Befestigungswall | Fortification wall (strong) |

### Map Background Tiles
| Pattern | Description |
|---------|-------------|
| t0a.gif | Basic terrain (empty) |
| t1*.gif | Terrain type 1 variants |
| t2*.gif | Terrain type 2 variants |
| t4*.gif | Terrain type 4 variants |
| t7*.gif | Terrain type 7 variants |
| t8*.gif | Terrain type 8 variants |
| t17*.gif | Terrain type 17 variants |
| t18*.gif | Terrain type 18 variants |

### Player Crests (wappen.php)
| Pattern | Description |
|---------|-------------|
| wappen.php?spieler=NAME | Dynamic player crest image |

### Weather Icons (design/wet***)
| File | Description |
|------|-------------|
| wet4.gif | Leicht bewölkt (partly cloudy) |

## Map Coordinate System
- **Local view:** X: 20-26, Y: 4-10 (7x7 grid)
- **Full map:** Up to 2400 provinces
- **URL format:** `karte.php?p1=X&y=Y` for local view
- **Full map URL:** `karte.php?vollansicht=1&maptyp=1`

## Province Link Format
```html
<a href='open.php?provinz=X/Y&ap=1' target='info'>
```
