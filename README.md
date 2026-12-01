<!-- readme-explicatif-fr -->

# Ma Galerie Automatique · Ouvrir les images en galerie

Enrichir des images et galeries WordPress avec une lightbox et un parcours de consultation agrandie.

*Version documentée sur la branche `main`, révision `c18c8872`.*

![Écran des réglages de la lightbox sur une installation de démonstration.](docs/readme/01-apercu.webp)

*Écran des réglages de la lightbox sur une installation de démonstration.* [Source](https://github.com/JLG-WOCFR-DEV/WP-ma-galerie-automatique-JLG/blob/c18c88729c8e2347f798cb699727198f08215a35/ma-galerie-automatique/ma-galerie-automatique.php)

## L’idée centrale

La détection identifie les contenus qui doivent recevoir le comportement. La couche frontend décide quels styles et scripts charger et les applique aux éléments sélectionnés.

## Suivre le code

- [`ma-galerie-automatique/ma-galerie-automatique.php`](https://github.com/JLG-WOCFR-DEV/WP-ma-galerie-automatique-JLG/blob/c18c88729c8e2347f798cb699727198f08215a35/ma-galerie-automatique/ma-galerie-automatique.php)
- [`ma-galerie-automatique/includes/Content/Detection.php`](https://github.com/JLG-WOCFR-DEV/WP-ma-galerie-automatique-JLG/blob/c18c88729c8e2347f798cb699727198f08215a35/ma-galerie-automatique/includes/Content/Detection.php)
- [`ma-galerie-automatique/includes/Frontend/Assets.php`](https://github.com/JLG-WOCFR-DEV/WP-ma-galerie-automatique-JLG/blob/c18c88729c8e2347f798cb699727198f08215a35/ma-galerie-automatique/includes/Frontend/Assets.php)
- [`ma-galerie-automatique/includes/Cli/DoctorCommand.php`](https://github.com/JLG-WOCFR-DEV/WP-ma-galerie-automatique-JLG/blob/c18c88729c8e2347f798cb699727198f08215a35/ma-galerie-automatique/includes/Cli/DoctorCommand.php)

## Stack technique

WordPress, PHP, CSS et JavaScript, avec diagnostics WP-CLI.

## Essayer

Créer une page avec une image seule et une galerie, puis examiner l’ouverture, la navigation et la fermeture de la lightbox au clavier.

Installer ou copier le dossier du plugin sur un site WordPress de test, puis activer l’extension dans l’administration.

## Pour aller plus loin

- [Guide d’origine](README-GUIDE.md)
- [Tutoriel Nodevember de yapitw, modèle éditorial](https://github.com/yapitw/nodevember/blob/main/2026/day02-furniture-v3-corner/tutorial/README.md)
