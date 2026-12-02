# Gurpurabplan

Gurpurabplan plans a gurpurab at your gurdwara: the nagar kirtan, the langar, and the sevadars still needed.

![List in Gurpurabplan](docs/screenshots/list.svg)

![Form in Gurpurabplan](docs/screenshots/form.svg)

![Pocket view of Gurpurabplan](docs/screenshots/pocket.svg)

Gurpurabplan is a Sikhism desk for **Sikh Festival Planner**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Gurpurabs** and **Families**.

## The practice

Guru Nanak Gurpurab was observed on 24 November 2026 in many Nanakshahi listings, with remembrance of Guru Tegh Bahadur beside it. December falls in Poh, after Gurpurab and before Maghi. Congregations that read the hukamnama from Sri Harmandir Sahib keep that reading with the date.

In Gurpurabplan, that week is not a banner. You open **Gurpurabs** and write **Gurpurab** while the date is still true. Gurpurabplan plans a gurpurab at your gurdwara: the nagar kirtan, the langar, and the sevadars still needed.

## Visuals

The three pictures are this product. The list shows saved gurpurabs rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Gurpurab | `gurpurab_name` | string | written by the steward |
| Date | `falls_on` | date | written by the steward |
| Gurdwara | `gurdwara_name` | string | written by the steward |
| Nagar kirtan | `nagar_kirtan` | bool | written by the steward |
| Langar | `langar_menu` | string | written by the steward |
| Sevadars needed | `sevadars_needed` | int | written by the steward |
| Plan | `plan` | text | written by the steward |

**Gurpurab.** On the Gurpurabs form this is the string a steward fills for Gurpurabplan. A saved example from the seeder looks like: Gurpurab 1.

**Date.** On the Gurpurabs form this is the date a steward fills for Gurpurabplan. A saved example from the seeder looks like: 2026-12-02.

**Gurdwara.** On the Gurpurabs form this is the string a steward fills for Gurpurabplan. A saved example from the seeder looks like: Gurdwara 1.

**Nagar kirtan.** On the Gurpurabs form this is the bool a steward fills for Gurpurabplan. A saved example from the seeder looks like: yes.

**Langar.** On the Gurpurabs form this is the string a steward fills for Gurpurabplan. A saved example from the seeder looks like: Langar 1.

**Sevadars needed.** On the Gurpurabs form this is the int a steward fills for Gurpurabplan. A saved example from the seeder looks like: 3.

**Plan.** On the Gurpurabs form this is the text a steward fills for Gurpurabplan. A saved example from the seeder looks like: Notes for plan on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Gurpurab | Date | Gurdwara | Nagar kirtan | Langar | Sevadars needed | Plan |
| --- | --- | --- | --- | --- | --- | --- |
| Gurpurab 1 | 2026-12-02 | Gurdwara 1 | yes | Langar 1 | 3 | Notes for plan on record 1. |
| Gurpurab 2 | 2026-12-03 | Gurdwara 2 | no | Langar 2 | 7 | Notes for plan on record 2. |
| Gurpurab 3 | 2026-12-04 | Gurdwara 3 | yes | Langar 3 | 11 | Notes for plan on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Families** keeps the people around the practice: name, role, gurdwara, a way to reach them, whether they are active, and a short note. Roles for this faith are member, granthi, sevadar, student, guest. A record in Gurpurabs can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts gurpurabs rows and families.
3. Open **Gurpurabs**. Edit a seeded row or create one.
4. Fill Gurpurab, Date, Gurdwara, Nagar kirtan, Langar, Sevadars needed, Plan.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Kept local

Nanakshahi civil dates and some lunar gurpurabs are published on different lists. Store the observance your gurdwara announced.

Gurpurabplan does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `gurpurab_plans` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Gurpurabplan row without overwriting each other’s last note.
- Keep a weekly digest that lists open gurpurabs rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

