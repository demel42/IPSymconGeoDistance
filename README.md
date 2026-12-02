[![IPS-Version](https://img.shields.io/badge/Symcon_Version-7.0+-red.svg)](https://www.symcon.de/service/dokumentation/entwicklerbereich/sdk-tools/sdk-php/)
![Code](https://img.shields.io/badge/Code-PHP-blue.svg)
[![License](https://img.shields.io/badge/License-CC%20BY--NC--SA%204.0-green.svg)](https://creativecommons.org/licenses/by-nc-sa/4.0/)

## Dokumentation

**Inhaltsverzeichnis**

1. [Funktionsumfang](#1-funktionsumfang)
2. [Voraussetzungen](#2-voraussetzungen)
3. [Installation](#3-installation)
4. [Funktionsreferenz](#4-funktionsreferenz)
5. [Konfiguration](#5-konfiguration)
6. [Anhang](#6-anhang)

## 1. Funktionsumfang

Berechnung der Entfernung zwischen zwei geografischen Koordinaten.

## 2. Voraussetzungen

- IP-Symcon ab Version 7.0

## 3. Installation

### a. Installation des Moduls

Im [Module Store](https://www.symcon.de/service/dokumentation/komponenten/verwaltungskonsole/module-store/) ist das Modul unter dem Suchbegriff *GeoDistance* zu finden.<br>
Alternativ kann das Modul über [Module Control](https://www.symcon.de/service/dokumentation/modulreferenz/module-control/) unter Angabe der URL `https://github.com/demel42/IPSymconGeoDistance` installiert werden.

### b. Einrichtung in IPS

In IP-Symcon eine Instanz _GeoDistance_ anlegen; Einstellungen sind nicht nötig.

## 4. Funktionsreferenz

`GeoDistance_Calc(int $InstanzID, array $cur_loc, ?array $home_loc = null)`<br>
Berechnet den Abstand der beiden Koordinaten in Kilometern (Großkreis-Entfernung auf einer Kugel).

_cur_loc_ und _home_loc_ enthalten Breiten- und Längengrad (`latitude`, `longitude`, in Grad, Zahl oder numerischer String); ist _home_loc_ gleich **null**, wird die Position aus der _Location_-Instanz verwendet.
Fehlt eine Angabe oder ist sie nicht numerisch, wird **false** zurückgegeben.

Beispiel:
```
$dist = GeoDistance_Calc(50148, ['latitude' => 51.460924, 'longitude' => 7.158265], null);
```

## 5. Konfiguration

### GeoDistance

die Instanz hat keine Einstellungen oder Aktionen

## 6. Anhang

### GUIDs
- Modul: `{7A135929-CE1A-9C4A-A74A-8E9C427D6FBA}`
- Instanzen:
  - GeoDistance: `{DF7B375A-83ED-329E-B9D3-2D4240E5F99D}`

### Quellen

- Formel: http://phplernen.org/snippets/entfernung-zwischen-zwei-geokoordinaten-berechnen/
