# Versions-Historie

- 1.4 @ 02.12.2026 13:50
  - Fix: `Calc()` lieferte bei (nahezu) identischen Koordinaten durch Rundung gelegentlich `NAN`
  - Fix: `Calc()` mit Koordinaten als String (z. B. aus Variablen) führte zu einem TypeError; nicht numerische Angaben ergeben jetzt `false`
  - Änderung: `Calc()` liefert `false`, wenn _home_loc_ angegeben, aber unvollständig ist (statt stillschweigend die Position der Location-Instanz zu verwenden)
  - Änderung: Versions-Historie aus dem README nach CHANGELOG.md verschoben, README korrigiert
  - interne Änderungen
    - GitHub-Action (style.yml) entfernt
  - update submodule CommonStubs
    - GetArrayElem() korrigiert
    - MaskSecrets() mit optional unmaskierter Ausgabe, OAuth-state-Funktionen, UnregisterOAuth(), Fix UnregisterHook()
    - Submodul .style und GitHub-Action entfernt

- 1.3 @ 09.05.2026 11:36
  - Fix: Änderung von deprecated php code
  - update submodule CommonStubs

- 1.2 @ 27.03.2026 09:45
  - Fix: Anpassung für IPS 9
  - update submodule CommonStubs

- 1.1 @ 02.01.2025 14:28
  - Fix: Link zur Dokumentation korrigiert
  - update submodule CommonStubs

- 1.0 @ 10.06.2024 08:15
  - Initiale Version
