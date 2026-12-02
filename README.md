# Plateplan

Plateplan names breakfast, lunch, and dinner for a date, plus a shop flag.

![List of Meal Planner records in Plateplan](docs/screenshots/list.svg)

![New Meals form in Plateplan](docs/screenshots/form.svg)

![Pocket view of Plateplan](docs/screenshots/pocket.svg)

Plateplan is the Meal Planner for a person in Medellin. The only working list in the admin is **Meals**. Records live in `meal_plans`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Plateplan when they need date written down before the day moves on. Plateplan names breakfast, lunch, and dinner for a date, plus a shop flag. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Meals, and add a row. Each row is one meal planner entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Plateplan screens, not a shared mock. The list shows saved rows. The form shows a new meals entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Breakfast, Lunch, Dinner.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Breakfast | `breakfast` | string | free value |
| Lunch | `lunch` | string | free value |
| Dinner | `dinner` | string | free value |
| Need to shop | `need_shop` | bool | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Plateplan. On the Meals screen it is not optional decoration. Example: 2026-12-02.
- **Breakfast** (`breakfast`) is the string a person fills when they are working in Plateplan. On the Meals screen it is not optional decoration. Example: Breakfast 1.
- **Lunch** (`lunch`) is the string a person fills when they are working in Plateplan. On the Meals screen it is not optional decoration. Example: Lunch 1.
- **Dinner** (`dinner`) is the string a person fills when they are working in Plateplan. On the Meals screen it is not optional decoration. Example: Dinner 1.
- **Need to shop** (`need_shop`) is the bool a person fills when they are working in Plateplan. On the Meals screen it is not optional decoration. Example: yes.

## Three saved records

| Date | Breakfast | Lunch | Dinner | Need to shop |
| --- | --- | --- | --- | --- |
| 2026-12-02 | Breakfast 1 | Lunch 1 | Dinner 1 | yes |
| 2026-12-03 | Breakfast 2 | Lunch 2 | Dinner 2 | no |
| 2026-12-04 | Breakfast 3 | Lunch 3 | Dinner 3 | yes |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many meals rows exist.
3. Open **Meals**.
4. Create a row. Start with **Date**.
5. Fill Breakfast, Lunch, Dinner, Need to shop.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Plateplan does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on meal planner.

## What ships next

- Export the `meal_plans` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **Breakfast** falls due.
- Let two people share one Plateplan login without overwriting each other's last edit.
- Add a quiet weekly email that lists open meals rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

