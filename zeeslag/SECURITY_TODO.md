# Security & Privacy – Coördinatenzeeslag

Referentiekaders:
- AVG/GDPR
- OWASP ASVS Level 2 (streefdoel)
- ISO 27001 en ISO 27701 (inspiratie)

## P0 – Vóór ingebruikname
- [ ] Autorisatie bij iedere relevante serverrequest
- [ ] Controleren dat deelnemers bij hetzelfde spel horen
- [ ] Geldige beurtvolgorde afdwingen
- [ ] Server-side validatie van alle invoer
- [ ] Overlappende boten verhinderen
- [ ] Gelijktijdige requests veilig verwerken
- [ ] Veilig sessiebeheer
- [ ] Bescherming tegen SQL-injectie, XSS en CSRF
- [ ] HTTPS en veilig beheer van secrets
- [ ] Gegevenswissing en bewaartermijnen
- [ ] Veilige foutmeldingen in productie
- [ ] Migratie- en testbestanden afschermen
- [ ] Afstemming met de DPO voor gebruik op school
- [ ] Veilige JSON-foutafhandeling bij databaseproblemen.
- [ ] Controleren of de speler uit de sessie nog bestaat in de database.
- [ ] Gelijktijdige requests bij het aanmaken van actieve spellen transactioneel beveiligen. 
- [ ] CSRF-bescherming toevoegen.
- [ ] Technische foutmeldingen in productie uitschakelen en logging controleren.

## P1 – Verdere uitwerking
- [ ] Geautomatiseerde databasetests
- [ ] Verwijdering van deelnemers correct afhandelen
- [ ] Gescheiden databaserechten voor applicatie en migraties
- [ ] Rollback en retry bij spelcodebotsingen gericht testen.

## P2 – Verdieping
- [ ] Uitgebreide ASVS-verificatie
- [ ] Geautomatiseerde beveiligingsscans
- [ ] Uitgebreide risicodocumentatie