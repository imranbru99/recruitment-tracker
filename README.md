# Hirelog

Hirelog tracks a candidate, the role, the stage, and the next step.

![List of Recruitment Tracker records in Hirelog](docs/screenshots/list.svg)

![New Hiring form in Hirelog](docs/screenshots/form.svg)

![Pocket view of Hirelog](docs/screenshots/pocket.svg)

Hirelog is the Recruitment Tracker for a person in Colombo. The only working list in the admin is **Hiring**. Records live in `candidates`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Hirelog when they need candidate written down before the day moves on. Hirelog tracks a candidate, the role, the stage, and the next step. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Hiring, and add a row. Each row is one recruitment tracker entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Hirelog screens, not a shared mock. The list shows saved rows. The form shows a new hiring entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Candidate, Role, Stage, Next.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Candidate | `name` | string | free value |
| Role | `role` | string | free value |
| Stage | `stage` | select | applied, talk, offer, joined, no |
| Next | `next_step` | string | free value |

- **Candidate** (`name`) is the string a person fills when they are working in Hirelog. On the Hiring screen it is not optional decoration. Example: Candidate 1.
- **Role** (`role`) is the string a person fills when they are working in Hirelog. On the Hiring screen it is not optional decoration. Example: Role 1.
- **Stage** (`stage`) is the select a person fills when they are working in Hirelog. On the Hiring screen it is not optional decoration. Example: applied.
- **Next** (`next_step`) is the string a person fills when they are working in Hirelog. On the Hiring screen it is not optional decoration. Example: Next 1.

## Three saved records

| Candidate | Role | Stage | Next |
| --- | --- | --- | --- |
| Candidate 1 | Role 1 | applied | Next 1 |
| Candidate 2 | Role 2 | talk | Next 2 |
| Candidate 3 | Role 3 | offer | Next 3 |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many hiring rows exist.
3. Open **Hiring**.
4. Create a row. Start with **Candidate**.
5. Fill Role, Stage, Next.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Hirelog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on recruitment tracker.

## What ships next

- Export the `candidates` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Role** falls due.
- Let two people share one Hirelog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open hiring rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

