# Dental Clinic Appointment System (Laravel)

Group project for the **Database Management Lab** (Spring 2026, 6th semester).
It is a web app for running a dental clinic: patients book appointments, dentists manage their time slots and
write medical records, and the admin staff handle billing and reminders.
The main goal of the project was the database design (EERD, normalization to 3NF, SQL), and the Laravel app is the
implementation on top of it.

**Group 9:** Syed Hamza, Abubakar Bangash, Suleman Majeed

I did most of the implementation of this app (the Laravel code, views and the database seeding).

## What it does
- Three roles: **Patient**, **Dentist** and **Admin staff**, each with their own dashboard
- Patients can register themselves, book appointments and see their records
- Dentists create availability slots and write medical records, treatment plans, procedures and prescriptions
- Admin staff manage patients, dentists, staff, invoices and reminders, and can open the reports page
- An artisan command (`SendReminders`) for appointment reminders
- Business rules from the design are checked in the controllers / form requests and also in the database (unique keys, foreign keys), for example:
  - no double booking of a slot
  - an invoice can only be created for a completed appointment
  - one medical record per appointment
  - a treatment plan needs at least one procedure
  - a prescription's issue date can't be in the future
  - appointment status goes Scheduled -> Confirmed -> Completed / Cancelled

## Database
13 tables: `users`, `patients`, `staff`, `dentists`, `administrative_staff`, `availability_slots`, `appointments`,
`invoices`, `reminders`, `medical_records`, `treatment_plans`, `treatment_procedures`, `prescriptions`.
`users` is the superclass and is split into patient and staff (total, disjoint specialization from the EERD).
The migrations are in `database/migrations/` and `database/dental_clinic_original.sql` is the plain SQL version from the lab.

The lab reports for the three milestones are in [`docs/`](docs):
1. [Conceptual design](docs/milestone1-conceptual-design.pdf) (entities, ER / EERD)
2. [Normalized relational schema](docs/milestone2-normalized-schema.pdf) (up to 3NF)
3. [SQL implementation](docs/milestone3-sql-implementation.pdf) (physical schema, queries)

(I removed the cover pages from the PDFs because they have student IDs on them.)

## Tech
Laravel 10, PHP 8.1+, MySQL / MariaDB, Blade templates with Bootstrap 5.

## How to run it
You need PHP 8.1+, Composer and MySQL (I used XAMPP).

```
composer install
cp .env.example .env
php artisan key:generate
```

Create a database called `dental_clinic` and put your MySQL username and password in `.env`
(`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Then:

```
php artisan migrate --seed
php artisan serve
```

and open http://localhost:8000.

## Demo accounts
The seeder creates a few accounts. All of them have the password `pass123`.

| Username | Role |
|----------|------|
| `ali.raza`, `fatima.khan`, `zainab.hussain` | Patient |
| `dr.tariq`, `dr.sara` | Dentist |
| `admin.john`, `admin.maria` | Admin staff |

## Notes
- Only meant as a university project, not for real patient data. The demo password is public, so don't deploy it as it is.
- `.env` is not in the repo, you need to create your own from `.env.example`.
- I haven't written many tests (`tests/` is mostly the Laravel default).
