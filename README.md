# Stewardbox

Stewardbox tracks one budget line, the amount the vestry set, the amount already spent, and the ministry that owns it.

![List in Stewardbox](docs/screenshots/list.svg)

![Form in Stewardbox](docs/screenshots/form.svg)

![Pocket view of Stewardbox](docs/screenshots/pocket.svg)

Stewardbox is a Christianity desk for **Church Budget Simple**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Budget** and **Households**.

## The work this week

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Stewardbox, that week is not a banner. You open **Budget** and write **Line** while the date is still true. Stewardbox tracks one budget line, the amount the vestry set, the amount already spent, and the ministry that owns it.

## Screens

The three pictures are this product. The list shows saved budget rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Line | `line_name` | string | written by the steward |
| Amount set | `set_amount` | decimal | written by the steward |
| Spent | `spent_amount` | decimal | written by the steward |
| Ministry | `ministry` | string | written by the steward |
| As of | `as_of` | date | written by the steward |
| Over budget | `over` | bool | written by the steward |
| Vestry note | `vestry_note` | text | written by the steward |

**Line.** On the Budget form this is the string a steward fills for Stewardbox. A saved example from the seeder looks like: Line 1.

**Amount set.** On the Budget form this is the decimal a steward fills for Stewardbox. A saved example from the seeder looks like: 18.50.

**Spent.** On the Budget form this is the decimal a steward fills for Stewardbox. A saved example from the seeder looks like: 18.50.

**Ministry.** On the Budget form this is the string a steward fills for Stewardbox. A saved example from the seeder looks like: Ministry 1.

**As of.** On the Budget form this is the date a steward fills for Stewardbox. A saved example from the seeder looks like: 2026-12-02.

**Over budget.** On the Budget form this is the bool a steward fills for Stewardbox. A saved example from the seeder looks like: yes.

**Vestry note.** On the Budget form this is the text a steward fills for Stewardbox. A saved example from the seeder looks like: Notes for vestry note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Line | Amount set | Spent | Ministry | As of | Over budget | Vestry note |
| --- | --- | --- | --- | --- | --- | --- |
| Line 1 | 18.50 | 18.50 | Ministry 1 | 2026-12-02 | yes | Notes for vestry note on record 1. |
| Line 2 | 36.50 | 36.50 | Ministry 2 | 2026-12-03 | no | Notes for vestry note on record 2. |
| Line 3 | 54.50 | 54.50 | Ministry 3 | 2026-12-04 | yes | Notes for vestry note on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Budget can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts budget rows and households.
3. Open **Budget**. Edit a seeded row or create one.
4. Fill Line, Amount set, Spent, Ministry, As of, Over budget, Vestry note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Stewardbox does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `budget_lines` when a household asks for its own copy.
- Remind stewards the day before a dated **Amount set** falls due.
- Let two people edit the same Stewardbox row without overwriting each other’s last note.
- Keep a weekly digest that lists open budget rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

