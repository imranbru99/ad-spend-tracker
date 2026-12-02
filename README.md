# Adspend

Adspend logs a day's ad spend, the platform, and the clicks you paid for.

![List of Ad Spend Tracker records in Adspend](docs/screenshots/list.svg)

![New Ads form in Adspend](docs/screenshots/form.svg)

![Pocket view of Adspend](docs/screenshots/pocket.svg)

Adspend is the Ad Spend Tracker for a person in Edinburgh. The only working list in the admin is **Ads**. Records live in `ad_spends`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Adspend when they need date written down before the day moves on. Adspend logs a day's ad spend, the platform, and the clicks you paid for. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Ads, and add a row. Each row is one ad spend tracker entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Adspend screens, not a shared mock. The list shows saved rows. The form shows a new ads entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, Platform, Spend, Clicks.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `on_date` | date | free value |
| Platform | `platform` | string | free value |
| Spend | `spend` | decimal | free value |
| Clicks | `clicks` | int | free value |

- **Date** (`on_date`) is the date a person fills when they are working in Adspend. On the Ads screen it is not optional decoration. Example: 2026-12-02.
- **Platform** (`platform`) is the string a person fills when they are working in Adspend. On the Ads screen it is not optional decoration. Example: Platform 1.
- **Spend** (`spend`) is the decimal a person fills when they are working in Adspend. On the Ads screen it is not optional decoration. Example: 18.50.
- **Clicks** (`clicks`) is the int a person fills when they are working in Adspend. On the Ads screen it is not optional decoration. Example: 3.

## A worked week

| Date | Platform | Spend | Clicks |
| --- | --- | --- | --- |
| 2026-12-02 | Platform 1 | 18.50 | 3 |
| 2026-12-03 | Platform 2 | 36.50 | 7 |
| 2026-12-04 | Platform 3 | 54.50 | 11 |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many ads rows exist.
3. Open **Ads**.
4. Create a row. Start with **Date**.
5. Fill Platform, Spend, Clicks.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Adspend does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on ad spend tracker.

## Road ahead

- Export the `ad_spends` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Platform** falls due.
- Let two people share one Adspend login without overwriting each other's last edit.
- Add a quiet weekly email that lists open ads rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

