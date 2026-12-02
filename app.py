#!/usr/bin/env python3
"""Verbrannte Zone 3 - Klon API Server (ohne externe Dependencies)"""

import sqlite3
import json
from http.server import HTTPServer, BaseHTTPRequestHandler
from urllib.parse import urlparse

DB_PATH = '/home/fabian/workspace/vz3.db'

def get_db():
    conn = sqlite3.connect(DB_PATH)
    conn.row_factory = sqlite3.Row
    return conn

class APIHandler(BaseHTTPRequestHandler):
    
    def send_json(self, data, status=200):
        self.send_response(status)
        self.send_header('Content-Type', 'application/json')
        self.end_headers()
        self.wfile.write(json.dumps(data, ensure_ascii=False).encode('utf-8'))
    
    def do_GET(self):
        parsed = urlparse(self.path)
        path = parsed.path
        
        # 1. GET /api/provinces/<x>/<y>
        if path.startswith('/api/provinces/'):
            parts = path.split('/')
            if len(parts) == 5 and parts[3].isdigit() and parts[4].isdigit():
                x, y = int(parts[3]), int(parts[4])
                self.handle_get_province(x, y)
                return
        
        # 2. GET /api/buildings/<id>/production
        if path.startswith('/api/buildings/') and path.endswith('/production'):
            parts = path.split('/')
            if len(parts) == 5 and parts[3].isdigit():
                building_id = int(parts[3])
                self.handle_get_building_production(building_id)
                return
        
        # 4. GET /api/map
        if path == '/api/map':
            self.handle_get_map()
            return
        
        # 5. GET /api/resources
        if path == '/api/resources':
            self.handle_get_resources()
            return
        
        # 6. GET /api/tech_levels
        if path == '/api/tech_levels':
            self.handle_get_tech_levels()
            return
        
        self.send_json({"error": "Not Found", "path": path}, 404)
    
    def do_POST(self):
        parsed = urlparse(self.path)
        path = parsed.path
        
        # 3. POST /api/provinces/<x>/<y>/upgrade
        if path.startswith('/api/provinces/') and path.endswith('/upgrade'):
            parts = path.split('/')
            if len(parts) == 6 and parts[3].isdigit() and parts[4].isdigit():
                x, y = int(parts[3]), int(parts[4])
                content_length = int(self.headers.get('Content-Length', 0))
                body = self.rfile.read(content_length)
                data = json.loads(body.decode('utf-8')) if body else {}
                self.handle_upgrade_province(x, y, data)
                return
        
        self.send_json({"error": "Method Not Allowed"}, 405)
    
    def handle_get_province(self, x, y):
        conn = get_db()
        province = conn.execute(
            'SELECT * FROM provinces WHERE x_coord = ? AND y_coord = ?', (x, y)
        ).fetchone()
        
        if not province:
            conn.close()
            self.send_json({"error": "Provinz nicht gefunden", "x": x, "y": y}, 404)
            return
        
        buildings = conn.execute(
            'SELECT * FROM buildings WHERE province_id = ?', (province['id'],)
        ).fetchall()
        
        resources = conn.execute(
            'SELECT * FROM resources WHERE province_id = ?', (province['id'],)
        ).fetchall()
        
        result = {
            "province_id": f"{x}/{y}",
            "x": x,
            "y": y,
            "owner": province['owner_id'],
            "province_name": province['province_name'],
            "delete_level": province['delete_level'],
            "buildings": [dict(b) for b in buildings],
            "resources": [dict(r) for r in resources]
        }
        
        conn.close()
        self.send_json(result)
    
    def handle_get_building_production(self, building_id):
        conn = get_db()
        
        building_row = conn.execute(
            'SELECT * FROM buildings WHERE building_id = ?', (building_id,)
        ).fetchone()
        
        if not building_row:
            conn.close()
            self.send_json({"error": "Gebäude nicht gefunden", "building_id": building_id}, 404)
            return
        
        building = dict(building_row)
        
        productions = conn.execute(
            'SELECT * FROM production_rates WHERE building_id = ?', (building_id,)
        ).fetchall()
        
        result = {
            "building_id": building_id,
            "name": building['building_type'],
            "category": building.get('building_type', ''),
            "production_per_day": {p['resource_type']: {"resource_id": p['resource_id'], "quantity": p['quantity_per_day']} for p in productions},
            "transport_costs": {"land": 0, "water": 0}
        }
        
        conn.close()
        self.send_json(result)
    
    def handle_upgrade_province(self, x, y, data):
        if not data or 'building_id' not in data or 'target_level' not in data:
            self.send_json({"error": "Ungültige Anfrage", "message": "building_id und target_level erforderlich"}, 400)
            return
        
        building_id = data['building_id']
        target_level = data['target_level']
        
        conn = get_db()
        
        province = conn.execute(
            'SELECT * FROM provinces WHERE x_coord = ? AND y_coord = ?', (x, y)
        ).fetchone()
        
        if not province:
            conn.close()
            self.send_json({"error": "Provinz nicht gefunden", "x": x, "y": y}, 404)
            return
        
        building = conn.execute(
            'SELECT * FROM buildings WHERE province_id = ? AND building_id = ?', 
            (province['id'], building_id)
        ).fetchone()
        
        if not building:
            conn.close()
            self.send_json({"error": "Gebäude nicht in dieser Provinz", "building_id": building_id}, 404)
            return
        
        upgrades = conn.execute(
            'SELECT * FROM building_upgrades WHERE building_id = ? AND stage = ?', 
            (building_id, target_level)
        ).fetchall()
        
        if not upgrades:
            conn.close()
            self.send_json({"error": "Ungültige Anfrage", "message": f"Gebäude {building_id} kann nicht auf Stufe {target_level} ausgebaut werden"}, 400)
            return
        
        upgrade = upgrades[0]
        
        conn.execute(
            'UPDATE buildings SET level = ? WHERE id = ?', 
            (target_level, building['id'])
        )
        conn.commit()
        
        result = {
            "success": True,
            "building_id": building_id,
            "building_name": building['building_type'],
            "previous_level": building['level'],
            "new_level": target_level,
            "cost_mips": upgrade['cost_mips'],
            "tech_level_required": upgrade.get('tech_level_required', 0),
            "message": "Gebäude erfolgreich ausgebaut"
        }
        
        conn.close()
        self.send_json(result)
    
    def handle_get_map(self):
        conn = get_db()
        provinces = conn.execute(
            'SELECT * FROM provinces ORDER BY x_coord, y_coord'
        ).fetchall()
        
        result = {
            "provinces": [dict(p) for p in provinces],
            "total_provinces": len(provinces),
            "grid_range": {"x_min": 20, "x_max": 26, "y_min": 4, "y_max": 10}
        }
        
        conn.close()
        self.send_json(result)
    
    def handle_get_resources(self):
        conn = get_db()
        resources = conn.execute(
            'SELECT * FROM resources ORDER BY resource_type'
        ).fetchall()
        
        result = [dict(r) for r in resources]
        conn.close()
        self.send_json(result)
    
    def handle_get_tech_levels(self):
        conn = get_db()
        upgrades = conn.execute(
            'SELECT * FROM building_upgrades ORDER BY building_id, stage'
        ).fetchall()
        
        result = [dict(u) for u in upgrades]
        conn.close()
        self.send_json(result)
    
    def log_message(self, format, *args):
        pass  # Suppress logs

if __name__ == '__main__':
    server = HTTPServer(('0.0.0.0', 5000), APIHandler)
    print("VZ3 Klon API Server läuft auf http://localhost:5000")
    server.serve_forever()
