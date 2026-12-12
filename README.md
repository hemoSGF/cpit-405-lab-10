# CPIT-405 Lab 10 – PHP and MariaDB

**Student ID:** 2340115  
**Student Name:** Ibrahim Alssaggaff

This lab has three small PHP pages, one for each assessment task, plus a menu page.

| File | Task | What it shows |
|------|------|---------------|
| `index.php` | – | Menu with links to the three tasks |
| `power.php` | Task 1 | A power function (recursive and iterative) |
| `oop.php` | Task 2 | The `Person` / `Professor` class diagram written in PHP |
| `databases.php` | Task 3 | Connecting to MariaDB and listing all databases |

---

## How to run

1. Install **XAMPP** (it includes Apache, PHP and MariaDB).
2. Copy the `lab10` folder into XAMPP's `htdocs` folder
   (Windows: `C:\xampp\htdocs\lab10`).
3. Open the XAMPP Control Panel and click **Start** for **Apache** and **MySQL**.
4. Open http://localhost/lab10/ in your browser.

> PHP runs on a server, so double-clicking the files or putting them on GitHub Pages will **not** work. They must be opened through `http://localhost/...`.

---

## Task 1 – Power function (`power.php`)

Calculates `base ^ exponent` in two ways.

**Recursive** – the function calls itself with a smaller exponent until it reaches 0:

```
power(2, 3) = 2 * power(2, 2)
            = 2 * 2 * power(2, 1)
            = 2 * 2 * 2 * power(2, 0)
            = 2 * 2 * 2 * 1 = 8
```

- Base case: any number to the power 0 is `1`.
- Negative exponent: `power(2, -2) = 1 / power(2, 2) = 0.25`.

**Iterative** – a `for` loop starts with `result = 1` and multiplies by the base `exponent` times.

**How the page works:**
- The form uses `method="get"`, so the values are sent in the URL, e.g. `power.php?base=3&exp=4`.
- PHP reads them with `$_GET['base']` and `$_GET['exp']`. If they are missing, it uses `2` and `10`.
- Both functions are called and their results are printed. They should always match.
- `htmlspecialchars()` is used when printing user input back into the page, so typed HTML can't break the page.

---

## Task 2 – Class diagram to code (`oop.php`)

The diagram:

```
┌──────────────────────┐          ┌──────────────────────┐
│ Person               │◁─────────│ Professor            │
├──────────────────────┤ inherits ├──────────────────────┤
│ - name: String       │          │ - salary: Float      │
├──────────────────────┤          ├──────────────────────┤
│ + speak()            │          │ + Teach()            │
│ + getName(): String  │          └──────────────────────┘
└──────────────────────┘
```

How it maps to PHP:

| Diagram | PHP |
|---------|-----|
| `-` (private attribute) | `private string $name;` / `private float $salary;` |
| `+` (public method) | `public function speak()` |
| `: String` return type | `public function getName(): string` |
| Hollow arrow (inheritance) | `class Professor extends Person` |

Key points:
- **Constructor** – `__construct()` runs when an object is created with `new`, and sets the attributes.
- **`parent::__construct($name)`** – `Professor` passes the name up to `Person`'s constructor, because `name` belongs to `Person`.
- **Encapsulation** – `name` is private, so `Professor` can't read `$this->name` directly. It uses the public `getName()` instead.
- **Inheritance** – a `Professor` object can call `speak()` and `getName()` even though they are written in `Person`.

The demo at the bottom creates a `Person` and a `Professor`, calls their methods, and checks `$professor instanceof Person` (which is `Yes`).

---

## Task 3 – List all databases (`databases.php`)

Steps the page follows:

1. **Connection settings** at the top of the file:
   ```php
   $host = "localhost";
   $user = "root";
   $password = "";   // XAMPP default is an empty password
   ```
   Change these if your MariaDB uses a different user or password.
2. **Connect** with `new mysqli($host, $user, $password)`.
   If it fails, `$conn->connect_error` holds the reason and the page stops with `die()`.
3. **Run the query** `SHOW DATABASES` with `$conn->query(...)`.
4. **Read the results** – `fetch_row()` returns one row at a time; `$row[0]` is the database name. A `while` loop prints each one as a list item.
5. **Count** – `$result->num_rows` gives the total number of databases.
6. **Clean up** – `$result->free()` and `$conn->close()` release the result and the connection.

Example output on a fresh install:

```
1. information_schema
2. mysql
3. performance_schema
4. sys
Total: 4 databases
```

Plus any databases you created yourself (e.g. `phpmyadmin`, `test`).

---

## Troubleshooting

| Problem | Fix |
|---------|-----|
| Browser shows the PHP code instead of the page | Open it via `http://localhost/lab10/`, not by double-clicking the file. |
| `Connection failed: Access denied` | Wrong user/password – edit the top of `databases.php`. |
| `Connection failed: Connection refused` | MySQL isn't running – click **Start** next to MySQL in XAMPP. |
| Page not found | Check the folder is at `htdocs/lab10`. |

---

## Database file (`lab10.sql`)

Creates a database called `cpit405_lab10` that matches the Task 2 classes:

- `person` table – `id`, `name`
- `professor` table – `person_id` (links to `person.id`), `salary`. This is how "Professor extends Person" is stored in a database.
- Sample data: 4 people, 2 of them professors.

**Import it:** open http://localhost/phpmyadmin → **Import** → choose `lab10.sql` → **Import**.

After that, `databases.php` (Task 3) will list `cpit405_lab10` along with the other databases.
