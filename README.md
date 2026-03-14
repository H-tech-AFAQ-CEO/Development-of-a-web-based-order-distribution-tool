# MediaAV Auftragsportal

Ein webbasiertes Tool zur Verteilung von Aufträgen an Techniker mit PHP-Backend und MySQL-Datenbank.

## Features

### Login-System
- Sichere Authentifizierung mit PHP Sessions
- Zwei Benutzerrollen: Admin und Mitarbeiter
- Passwort-Hashing mit bcrypt

### Admin-Funktionen
- **Benutzerverwaltung**: Benutzer anlegen, bearbeiten, löschen
- **Auftragsverwaltung**: Aufträge erstellen, bearbeiten, löschen
- **Antwortübersicht**: Alle Mitarbeiterantworten einsehen
- **CSV-Export**: Antworten als CSV exportieren

### Mitarbeiter-Funktionen
- **Auftragsansicht**: Alle aktuellen Aufträge sehen
- **Rückmeldung**: Ja/Eventuell/Nein Antworten
- **Mobile Optimierung**: Perfekt für Smartphones geeignet

## Installation

### 1. Voraussetzungen
- PHP 7.4+ 
- MySQL 5.7+ oder MariaDB 10.2+
- Webserver (Apache/Nginx)

### 2. Datenbank einrichten
```sql
-- Importiere die Datenbank-Schema
mysql -u root -p < database.sql
```

### 3. Konfiguration
1. Kopiere `.env` Datei und passe die Datenbank-Zugangsdaten an:
```env
DB_HOST=localhost
DB_NAME=mediaav_orders
DB_USER=root
DB_PASS=dein_passwort
```

### 4. Dateien hochladen
Lade alle Dateien in ein Web-Verzeichnis hoch (z.B. `/var/www/html/auftragsportal/`).

### 5. Berechtigungen setzen
```bash
chmod 755 index.php api.php config.php
chmod 644 .env
```

## Standard-Benutzer

Nach der Installation steht folgender Admin-Benutzer zur Verfügung:
- **Benutzername**: admin
- **Passwort**: admin123

⚠️ **Wichtig**: Ändere das Passwort des Admin-Benutzers sofort nach der ersten Anmeldung!

## Datenbank-Struktur

### users
- `id`: Eindeutige Benutzer-ID
- `name`: Anzeigename
- `username`: Login-Name (eindeutig)
- `password`: Gehashtes Passwort
- `role`: 'admin' oder 'user'

### orders
- `id`: Eindeutige Auftrags-ID
- `title`: Auftrags-Titel
- `desc`: Detaillierte Beschreibung
- `start_date`, `end_date`: Auftragszeitraum
- `hourly`, `travel`, `meal`: Kostenfelder
- `free1_label`, `free1_val`: Freitext-Feld 1
- `free2_label`, `free2_val`: Freitext-Feld 2

### responses
- `id`: Eindeutige Antwort-ID
- `user_id`: Verweis auf Benutzer
- `order_id`: Verweis auf Auftrag
- `response`: 'yes', 'maybe' oder 'no'
- `date`: Antwortdatum

## API-Endpunkte

Alle API-Aufrufe erfolgen über `api.php?action=<action>`:

### Authentication
- `login` - Benutzeranmeldung
- `logout` - Abmeldung
- `check_session` - Session prüfen

### Users (Admin)
- `get_users` - Benutzerliste
- `save_user` - Benutzer speichern
- `delete_user` - Benutzer löschen

### Orders (Admin)
- `get_orders` - Auftragsliste
- `save_order` - Auftrag speichern
- `delete_order` - Auftrag löschen

### Responses
- `get_responses` - Antwortliste
- `save_response` - Antwort speichern

## Sicherheit

- Alle Eingaben werden serverseitig validiert und gesäubert
- Passwörter werden mit bcrypt gehasht
- SQL-Injection-Schutz durch Prepared Statements
- Session-Hijacking-Schutz
- CORS-Header für API-Zugriff

## Mobile Optimierung

Die Anwendung ist vollständig für mobile Geräte optimiert:
- Responsive Design
- Touch-optimierte Buttons
- Mobile Navigation
- Schnelle Ladezeiten

## Styling

- Modernes UI mit runden Cards und Buttons
- Farbschema: Weiß, Hellblau, Dunkelblau
- CSS-Variablen für einfache Anpassung
- Smooth Animations

## Support

Bei Problemen oder Fragen:
1. Überprüfe die PHP-Error-Logs
2. Prüfe die Datenbank-Verbindung
3. Kontrolliere die Dateiberechtigungen

## Lizenz

Internes Projekt von MediaAV
