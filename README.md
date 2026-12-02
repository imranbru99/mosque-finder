# Masjidnear

Masjidnear lists a masjid, the city, the jumuah time, and whether sisters have a prayer space of their own.

![List in Masjidnear](docs/screenshots/list.svg)

![Form in Masjidnear](docs/screenshots/form.svg)

![Pocket view of Masjidnear](docs/screenshots/pocket.svg)

Masjidnear is a Islam desk for **Mosque Finder**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Masjids** and **Households**.

## The practice

3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.

In Masjidnear, that week is not a banner. You open **Masjids** and write **Masjid** while the date is still true. Masjidnear lists a masjid, the city, the jumuah time, and whether sisters have a prayer space of their own.

## Visuals

The three pictures are this product. The list shows saved masjids rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Masjid | `masjid_name` | string | written by the steward |
| City | `city_name` | string | written by the steward |
| Jumuah | `jumuah_time` | string | written by the steward |
| Sisters space | `sisters_space` | bool | written by the steward |
| Khutbah | `madhhab` | select | hanafi, maliki, shafii, hanbali, mixed |
| Last visit | `visited_on` | date | written by the steward |
| Directions | `directions` | text | written by the steward |

**Masjid.** On the Masjids form this is the string a steward fills for Masjidnear. A saved example from the seeder looks like: Masjid 1.

**City.** On the Masjids form this is the string a steward fills for Masjidnear. A saved example from the seeder looks like: City 1.

**Jumuah.** On the Masjids form this is the string a steward fills for Masjidnear. A saved example from the seeder looks like: Jumuah 1.

**Sisters space.** On the Masjids form this is the bool a steward fills for Masjidnear. A saved example from the seeder looks like: yes.

**Khutbah.** On the Masjids form this is the select a steward fills for Masjidnear. A saved example from the seeder looks like: hanafi.

**Last visit.** On the Masjids form this is the date a steward fills for Masjidnear. A saved example from the seeder looks like: 2026-12-02.

**Directions.** On the Masjids form this is the text a steward fills for Masjidnear. A saved example from the seeder looks like: Notes for directions on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Masjid | City | Jumuah | Sisters space | Khutbah | Last visit | Directions |
| --- | --- | --- | --- | --- | --- | --- |
| Masjid 1 | City 1 | Jumuah 1 | yes | hanafi | 2026-12-02 | Notes for directions on record 1. |
| Masjid 2 | City 2 | Jumuah 2 | no | maliki | 2026-12-03 | Notes for directions on record 2. |
| Masjid 3 | City 3 | Jumuah 3 | yes | shafii | 2026-12-04 | Notes for directions on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, masjid, a way to reach them, whether they are active, and a short note. Roles for this faith are household, imam, teacher, student, guest. A record in Masjids can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts masjids rows and households.
3. Open **Masjids**. Edit a seeded row or create one.
4. Fill Masjid, City, Jumuah, Sisters space, Khutbah, Last visit, Directions.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Moon sighting can move Ramadan, Shawwal, and Dhul Hijjah by a day. Calculation methods for salah differ by city. This desk stores the method and the time you used. It does not issue a fatwa.

Masjidnear does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `masjid_cards` when a household asks for its own copy.
- Remind stewards the day before a dated **City** falls due.
- Let two people edit the same Masjidnear row without overwriting each other’s last note.
- Keep a weekly digest that lists open masjids rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

