# Province Statistics - VZ3

## Statistic Categories (from open.php?vw=1)

### Basic Info
- **Weather:** Icon-based (design/wet*.gif), text description ("leer", "leicht bewölkt")
- **Terrain Type:** e.g., "Grasland"
- **Province Name:** e.g., "Bunker 0064"
- **Owner:** Player name with link to spielerinfo.php
- **Status:** "bewohnt" (inhabited) or "verlassen" (abandoned)
- **Volk (Population):** Number of citizens

### Economy & Development
- **Geld (Money):** Currency amount
- **Tech:** Technology level (integer)

### Population & Capacity
- **Volk:** Total population count
- **Armee:** Military strength with format `current(capacity/unused)`
- **Wohnraum:** Housing capacity with current usage `capacity (used)`
- **Arbeitsplätze:** Workplace capacity with current usage `current (-unused)`

### Resources & Infrastructure
- **Freier Lagerraum:** Free storage space (integer)
- **Strassennetz:** Road network quality (`---` to `+++`)
- **Arbeitspunkte:** Work points for construction (dynamic "...")

## Example: Province 23/7 (Bunker 0064)
```
Moral: 58
Gesundheit: 52
Geld: 0
Tech: 13
Volk: 80
Armee: 20(100/0)
Wohnraum: 100 (20)
Arbeitsplätze: 33 (-13)
Freier Lagerraum: 18936
Strassennetz: --- (sehr schlecht)
```

## Province Types (from map tiles)
- **Bunker:** p1-b.gif - Underground facility
- **Verlassene Ruinen:** p1-r.gif - Abandoned ruins
- **Camp:** p1-1.gif through p1-8.gif - Various camp types
- **Siedlung:** Settlement

## Special Buildings (from map legend)
- Flughafen (Airport): pfh.png
- Kontor (Office): pk.png
- Anlegestelle (Dock): ph1.png
- Hafen (Harbor): ph2.png
- Regierungssitz (Government Seat): pr.png

## Walls
- Pallisadenwall (Palisade Wall): f108.gif
- Steinwall (Stone Wall): f109.gif
- Befestigungswall (Fortification Wall): f110.gif
