# Wasteland Vault - Index

**Created:** 2026-12-02  
**Source:** v3.verbranntezone.ch Reverse Engineering

## Directory Structure

```
Wasteland-Vault/
├── 00_INDEX.md                    ← This file
├── screens/                       ← UI screenshots (to be captured)
│   ├── 01_login.md
│   ├── 02_dashboard.md
│   └── ...
├── api/                           ← API documentation
│   ├── endpoints.md
│   ├── auth.md
│   └── schemas/
├── network/                       ← Network analysis
│   ├── requests.md
│   └── protocols.md
├── game_data/                     ← Game mechanics data
│   ├── resources.json             ← 44 resources with prices
│   ├── buildings.md
│   ├── map_tiles.md
│   └── province_stats.md
├── assets/                        ← Asset references
│   ├── buildings/
│   ├── characters/
│   └── items/
├── data/                          ← Technical data
│   ├── storage.md
│   └── formats.md
├── errors/                        ← Error handling
│   ├── codes.md
│   └── edge_cases.md
└── evidence/                      ← RE evidence
    ├── functions.md
    └── addresses.md
```

## Quick Links

- [CLONE_SPEC.md](../CLONE_SPEC.md) - Main specification document
- [Game Data Resources](game_data/resources.json) - All 44 resources

## Analysis Status

| Phase | Status | Notes |
|-------|--------|-------|
| Login System | ✅ Complete | POST-based, PHPSESSID session |
| Dashboard/UI | ✅ Complete | iframe architecture documented |
| Map System | ✅ Complete | 2400 provinces, 84 tile types |
| Resource System | ✅ Complete | 44 resources with prices |
| Building System | ⚠️ Partial | UI found, mechanics need testing |
| Trade System | ⚠️ Partial | Price lists extracted |
| Combat/Diplomacy | ❌ Unknown | Not yet analyzed |
