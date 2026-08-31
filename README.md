# Customer Relationship Management System (CRMS)

A simple CRM built with HTML, CSS, JavaScript, PHP, and MySQL — manage customers,
contacts, leads, marketing campaigns, opportunities, sales, support tickets, and
basic analytics.

## ✨ Zero-setup database

You do **not** need to create the database or import any `.sql` file by hand.
The moment any page runs (e.g. you open the site for the first time), 
`includes/connection.php` automatically:

1. Creates the `crms` database if it doesn't exist.
2. Creates all required tables (with proper foreign keys) if they don't exist.
3. Seeds one default admin login so you can sign in immediately.

This means you can copy this whole folder onto **any machine with XAMPP**,
start Apache + MySQL, open the site in a browser, and it just works — no
phpMyAdmin steps required. It only runs the setup once; on every later
request it detects the tables already exist and skips straight to your data,
so nothing gets wiped.

**Default login**
| Username | Password |
|---|---|
| `admin` | `admin123` |

Change this after your first login (there's no built-in "change password"
screen yet — easiest way for now is updating the `admin` and `admins` tables
directly in phpMyAdmin, or via the Admin Sign Up form on the landing page).

> Note: this auto-creates a fresh, empty `crms` database on each new
> machine — it does **not** copy data you already entered on a different
> PC. If you want to carry your existing customers/leads/etc. to another
> device, export that data from phpMyAdmin (Export) on the old machine and
> import it (Import) on the new one, same as with any MySQL database.

## 📁 Folder structure

```
CustomerRelationshipSystem2-master/
├── index.php                 # entry point → redirects to app/main.php
├── README.md
├── database/
│   └── schema.sql             # full schema, for reference / manual import if you ever want it
├── includes/
│   ├── connection.php         # DB connection + auto-setup (see above)
│   └── navbar.php             # shared nav markup (currently unused — see Known quirks)
├── assets/
│   ├── css/                   # all stylesheets
│   ├── js/                    # all client-side scripts
│   └── img/                   # logo etc.
└── app/                       # every page + its AJAX endpoints, e.g.:
    ├── main.php                # sign up / sign in landing page
    ├── login.php  logout.php
    ├── demo.php                # dashboard after login
    ├── admin.php
    ├── customer.php  add_customers.php  update_customer.php  delete_customer.php  display_customers.php
    ├── contact.php   add_contact.php    update_contact.php   deleteContact.php    display_contact.php
    ├── leads.php     add_lead.php       update_lead.php      delete_lead.php      display_lead.php
    ├── marketing.php add_market.php     update_market.php    delete_market.php    display_market.php
    ├── opportunities.php  add_opp.php   update_opp.php       delete_opp.php       display_opp.php
    ├── sales.php      add_sale.php      update_sale.php      delete_sale.php      display_sale.php
    ├── support.php    add_support.php   update_support.php   delete_support.php   display_support.php
    └── analytics.php  update_analytic.php  delete_analytic.php  display_analytic.php
```

Each feature's "page" and its "AJAX/action" files (`add_*`, `update_*`,
`delete_*`, `display_*`) are kept together inside `app/`, because the
JavaScript and PHP in this project call each other by bare filename
(e.g. `fetch('add_lead.php')`, `header("Location: leads.php")`). Splitting
those into separate folders would require rewriting every one of those
calls and is easy to break by accident — grouping them keeps the app 100%
working while still separating the truly independent pieces (styles,
scripts, images, DB setup) into their own folders.

## 🚀 Setup (XAMPP)

1. Copy the `CustomerRelationshipSystem2-master` folder into your XAMPP
   `htdocs` directory.
2. Start **Apache** and **MySQL** from the XAMPP Control Panel.
3. Open `http://localhost/CustomerRelationshipSystem2-master/` in your
   browser.
4. That's it — the database sets itself up. Log in with `admin` / `admin123`.

If your MySQL root user has a password set (XAMPP's default is no
password), update the credentials at the top of
`includes/connection.php`:

```php
$host = "localhost";
$dbname = "crms";
$username = "root";
$password = "";
```

## 🗄️ Database schema

| Table | Key columns | Links to |
|---|---|---|
| `admin` / `admins` | id, adminname, email, password | — |
| `customers` | customer_id, customer_name, address, phone, adding_date | — |
| `contacts` | contactID, customerID, email, phone, addingDate | → customers |
| `leads` | LeadID, Lead_name, ContactID, Status, Source, created_at | → contacts |
| `marketing` | CampaignID, LeadID, CampaignName, Channel, Cost | → leads |
| `opportunities` | OpportunityID, Opportunity_Name, LeadID, Status, Probability, Amount | → leads |
| `sales` | SaleID, CustomerID, ProductID, Price, Quantity, SaleDate | → customers |
| `support` | TicketID, CustomerID, Issue, Status, Priority | → customers |
| `analytics` | ReportID, OpportunityID, SalesID, MarketingID | → opportunities, sales, marketing |

Full definitions with types and foreign keys are in `database/schema.sql`.

## ⚠️ Known quirks in the original code

Found while reorganizing — not touched, since they weren't part of this
task, but worth knowing about:

- `app/admin.php` reads from an `admins` (plural) table, while
  `app/login.php` / `app/add_user.php` use `admin` (singular). The
  auto-setup creates and seeds both so nothing crashes, but new admins
  signed up via the form only land in `admin`, not `admins`.
- `app/login.php` stores the session as `$_SESSION["user_id"]`, but
  `app/admin.php` reads `$_SESSION['id']` — they don't match.
- A few files reference `update_Contact.php` (capital C) instead of
  `update_contact.php`. This works on Windows/Mac XAMPP (case-insensitive
  filesystem) but will 404 on Linux.
- `includes/navbar.php` and `assets/js/activeNav.js` aren't included/linked
  by any page — each page has its own nav markup pasted in instead.

Happy to fix any of these if you want — just say the word.
