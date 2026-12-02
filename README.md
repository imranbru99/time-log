# Timenote

Timenote writes what the hour was for, after the hour has passed.

![List of Time Log records in Timenote](docs/screenshots/list.svg)

![New Log form in Timenote](docs/screenshots/form.svg)

![Pocket view of Timenote](docs/screenshots/pocket.svg)

Timenote is the Time Log for a person in Helsinki. The only working list in the admin is **Log**. Records live in `time_notes`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Timenote when they need date written down before the day moves on. Timenote writes what the hour was for, after the hour has passed. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Log, and add a row. Each row is one time log entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Timenote screens, not a shared mock. The list shows saved rows. The form shows a new log entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Hour, Spent on, Worth it.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| Hour | `hour_block` | string | free value |
| Spent on | `spent_on` | string | free value |
| Worth it | `worth` | bool | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Timenote. On the Log screen it is not optional decoration. Example: 2026-12-02.
- **Hour** (`hour_block`) is the string a person fills when they are working in Timenote. On the Log screen it is not optional decoration. Example: Hour 1.
- **Spent on** (`spent_on`) is the string a person fills when they are working in Timenote. On the Log screen it is not optional decoration. Example: Spent on 1.
- **Worth it** (`worth`) is the bool a person fills when they are working in Timenote. On the Log screen it is not optional decoration. Example: yes.

## Three saved records

| Date | Hour | Spent on | Worth it |
| --- | --- | --- | --- |
| 2026-12-02 | Hour 1 | Spent on 1 | yes |
| 2026-12-03 | Hour 2 | Spent on 2 | no |
| 2026-12-04 | Hour 3 | Spent on 3 | yes |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many log rows exist.
3. Open **Log**.
4. Create a row. Start with **Date**.
5. Fill Hour, Spent on, Worth it.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Timenote does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on time log.

## What ships next

- Export the `time_notes` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Hour** falls due.
- Let two people share one Timenote login without overwriting each other's last edit.
- Add a quiet weekly email that lists open log rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

