<div align="center">

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="./docs/assets/banner-dark.png" />
  <source media="(prefers-color-scheme: light)" srcset="./docs/assets/banner-light.png" />
  <img alt="Qui sont-ils ? — Jeu de déduction multijoueur" src="./docs/assets/banner-light.png" width="100%" />
</picture>

<br /><br />

<a href="#"><img src="./docs/assets/badge-jouer.svg" alt="Jouer : Infra en construction" height="20" /></a>
<a href="https://github.com/qui-sont-ils-iut/web/actions/workflows/main.yml"><img src="https://github.com/qui-sont-ils-iut/web/actions/workflows/main.yml/badge.svg?branch=main" alt="Main CI/CD" /></a>
<a href="https://github.com/qui-sont-ils-iut/web/actions/workflows/dev.yml"><img src="https://github.com/qui-sont-ils-iut/web/actions/workflows/dev.yml/badge.svg?branch=dev" alt="Dev CI" /></a>
<a href="https://sonarcloud.io/summary/new_code?id=QuiEstCe-IUT_BUT-R3.01-SAE"><img src="https://sonarcloud.io/api/project_badges/measure?project=QuiEstCe-IUT_BUT-R3.01-SAE&metric=alert_status" alt="Quality Gate Status" /></a>
<a href="https://sonarcloud.io/summary/new_code?id=QuiEstCe-IUT_BUT-R3.01-SAE"><img src="https://sonarcloud.io/api/project_badges/measure?project=QuiEstCe-IUT_BUT-R3.01-SAE&metric=security_rating" alt="Security Rating" /></a>
<a href="https://sonarcloud.io/summary/new_code?id=QuiEstCe-IUT_BUT-R3.01-SAE"><img src="https://sonarcloud.io/api/project_badges/measure?project=QuiEstCe-IUT_BUT-R3.01-SAE&metric=coverage" alt="Coverage" /></a>

<br /><br />

<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=php&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=php&theme=light" />
  <img alt="PHP" src="https://skillicons.dev/icons?i=php&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=postgres&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=postgres&theme=light" />
  <img alt="PostgreSQL" src="https://skillicons.dev/icons?i=postgres&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=html&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=html&theme=light" />
  <img alt="HTML5" src="https://skillicons.dev/icons?i=html&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=css&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=css&theme=light" />
  <img alt="CSS3" src="https://skillicons.dev/icons?i=css&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=docker&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=docker&theme=light" />
  <img alt="Docker" src="https://skillicons.dev/icons?i=docker&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=nginx&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=nginx&theme=light" />
  <img alt="Nginx" src="https://skillicons.dev/icons?i=nginx&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=redis&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=redis&theme=light" />
  <img alt="Redis" src="https://skillicons.dev/icons?i=redis&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=githubactions&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=githubactions&theme=light" />
  <img alt="GitHub Actions" src="https://skillicons.dev/icons?i=githubactions&theme=light" height="48" />
</picture>
<picture>
  <source media="(prefers-color-scheme: dark)" srcset="https://skillicons.dev/icons?i=linux&theme=dark" />
  <source media="(prefers-color-scheme: light)" srcset="https://skillicons.dev/icons?i=linux&theme=light" />
  <img alt="Linux" src="https://skillicons.dev/icons?i=linux&theme=light" height="48" />
</picture>

</div>

---

## Documentation

| Document | Contenu |
|---|---|
| [`docs/conception.md`](./docs/conception.md) | Architecture MVC, routage, arborescence, conventions, routes et sécurité |
| [`docs/command.md`](./docs/command.md) | Prérequis, installation, migrations SQL, qualité de code et workflow Git |
| [`docs/database.md`](./docs/database.md) | Schéma de la base de données (Mermaid) et pattern Active Record |
| [`docs/workflow_ci_cd.md`](./docs/workflow_ci_cd.md) | Détail des pipelines GitHub Actions (`pr`, `dev`, `main`, `ci`, `cd`) |

---

## Démarrage rapide

<details>
<summary><strong>Afficher les commandes d'installation locale</strong></summary>

<br />

**Prérequis :** PHP 8.4, [Composer](https://getcomposer.org/), PostgreSQL.

```bash
git clone https://github.com/qui-sont-ils-iut/web.git
cd web
composer install
cp config/database.example.php config/database.php
# Éditer config/database.php avec vos identifiants (jamais commité)
php -S localhost:8000 -t public
```

Le site est accessible sur `http://localhost:8000`.
Pour les migrations SQL, les tests (`composer test`, `composer stan`, `composer cs`) et le workflow Git complet, voir [`docs/command.md`](./docs/command.md).

</details>

---

## Équipe de réalisation

<div align="center">

![Contributors](https://img.shields.io/github/contributors/qui-sont-ils-iut/web?style=flat&color=blue)

<br /><br />

<table>
  <tr>
    <td align="center">
      <a href="https://github.com/AmadeusTdev">
        <img src="https://github.com/AmadeusTdev.png?size=72" width="72" height="72" alt="Audren METERY-DROUIN" /><br />
        <sub><b>Audren<br />METERY-DROUIN</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/eabc2318">
        <img src="https://github.com/eabc2318.png?size=72" width="72" height="72" alt="Mathias MALLET" /><br />
        <sub><b>Mathias<br />MALLET</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/Nguyen-Thomas1">
        <img src="https://github.com/Nguyen-Thomas1.png?size=72" width="72" height="72" alt="Vinh Tan Thomas Nguyen" /><br />
        <sub><b>Vinh Tan Thomas<br />NGUYEN</b></sub>
      </a>
    </td>
    <td align="center">
      <a href="https://github.com/FRANCESCHI-PINSON-Lucas-25008772">
        <img src="https://github.com/FRANCESCHI-PINSON-Lucas-25008772.png?size=72" width="72" height="72" alt="Lucas Franceschi--Pinson" /><br />
        <sub><b>Lucas<br />FRANCESCHI--PINSON</b></sub>
      </a>
    </td>
  </tr>
</table>

<br />

<sub>
  <b>Ancien contributeur &amp; remerciements :</b>
  <a href="https://github.com/Mathis-LAURIOL-TORCQ">Mathis LAURIOL-TORCQ</a> — socle MVC initial, DevOps, mise en production et conseils techniques.
</sub>

</div>
