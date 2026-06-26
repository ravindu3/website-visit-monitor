#!/usr/bin/env python3
import http.server
import json
import urllib.parse
import pymysql
import configparser
import os

# Dynamically find the config file in the script's directory
config = configparser.ConfigParser()
script_dir = os.path.dirname(os.path.realpath(__file__))
config_path = os.path.join(script_dir, 'config.ini')

if os.path.exists(config_path):
    config.read(config_path)
    DB_CONFIG = {
        'host': config['database']['host'],
        'user': config['database']['user'],
        'password': config['database']['password'].strip('"'),
        'database': config['database']['name']
    }
else:
    # Fail gracefully if config isn't populated yet
    DB_CONFIG = {}

def categorize_url(url):
    url = url.lower()
    if "porn" in url or "xxx" in url:
        return "Porn"
    elif any(d in url for d in ["facebook.com", "reddit.com", "x.com", "instagram.com"]):
        return "Social Media"
    elif any(d in url for d in ["whatsapp.com", "telegram.org"]):
        return "Communication"
    elif any(d in url for d in ["github.com", "gemini.google.com", "chatgpt.com", "script.google.com"]):
        return "Productive"
    else:
        return "Other"

def log_url(url):
    if not DB_CONFIG:
        print("Database configuration missing.")
        return

    category = categorize_url(url)
    parsed_url = urllib.parse.urlparse(url)
    domain = parsed_url.netloc
    
    connection = None
    try:
        connection = pymysql.connect(**DB_CONFIG)
        with connection.cursor() as cursor:
            sql = "INSERT INTO web_history (url, domain, category) VALUES (%s, %s, %s)"
            cursor.execute(sql, (url, domain, category))
        connection.commit()
    except Exception as e:
        print(f"Database error: {e}")
    finally:
        if connection is not None:
            connection.close()

class RequestHandler(http.server.BaseHTTPRequestHandler):
    def do_POST(self):
        content_length = int(self.headers['Content-Length'])
        post_data = self.rfile.read(content_length)
        data = json.loads(post_data.decode('utf-8'))
        
        if 'url' in data:
            log_url(data['url'])
            
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Content-Type', 'application/json')
        self.end_headers()
        self.wfile.write(b'{"status": "success"}')

    def do_OPTIONS(self):
        self.send_response(200)
        self.send_header('Access-Control-Allow-Origin', '*')
        self.send_header('Access-Control-Allow-Methods', 'POST, OPTIONS')
        self.send_header('Access-Control-Allow-Headers', 'Content-Type')
        self.end_headers()

if __name__ == "__main__":
    server = http.server.HTTPServer(('127.0.0.1', 8000), RequestHandler)
    print("Listening for browser URLs on port 8000...")
    server.serve_forever()
