# Full Stack Test
WPoets Full Stack Developer Test

Hi Full-stacker!

Great that you're interested in this exercise! Thanks a lot for making it. The exercise consits of an assignment. It is related to the WPoets working ways. Good luck and we are looking forward to hearing from you soon!

To complete these assignment you need to fork this repo. When you're done you can push your changes to your own repo (and let us know where to find it ofcourse).

<h2>Task</h2>
<ul>
  <li>Create a CRUD functionality using PHP, MySQL.</li>
	<li>Fetch the data to display the section that matches the given design using HTML5, CSS3, jQuery, Bootstrap.</li>
</ul>

<h2>Design</h2>

<h5>In Web view</h5>
<ul>
  <li>Column 1 is tabs. Each tab is a seperate slider.</li>
	<li>Clicking on the tab will change the slider in Column 2.</li>
	<li>
		Column 2 is a slider connected with column 3.
		<ul>
			<li>Which means when the slide in column 2 changes, the image in column 3 will change with it.</li>
			<li>Controls are attached to column 2 only.</li>
		</ul>
	</li>
	<li>Image in column 3 is a 1:1 image.</li>
</ul>

<h5>In Mobile view</h5>
<ul>
  <li>Column 1 changes to accordion.</li>
  <li>Column 2 is a slider with images from column 3 as background images.</li>
</ul>

<strong>Note: Please refer to the files directory for design files, relevant icons/images and styleguide.</strong>

<h2>Technical questions</h2>

Please answer the following questions in a markdown file called <code>Answers to technical questions.md</code>
<ul>
  <li>How long did you spend on the coding test? What would you add to your solution if you had more time? If you didn't spend much time on the coding test then use this as an opportunity to explain what you would add.</li>
	<li>How would you track down a performance issue in production? Have you ever had to do this?</li>
	<li>Please describe yourself using JSON.</li>
</ul>

---

# Solution

A small full-stack module implementing the **DelphianLogic in Action** section
on top of a PHP + MySQL CRUD API. The data (tabs and their slides) is stored in
MySQL, served as JSON by a PHP REST API, and rendered with HTML5/CSS3, jQuery
and Bootstrap 5.

Answers to the technical questions are in [`Answers to technical questions.md`](Answers%20to%20technical%20questions.md).

## What it does

- **Web view (≥ 992px)** — Column 1 is the list of tabs; clicking a tab swaps the
  Column 2 slider. Each tab is its own slider and remembers its position.
  Column 2's controls (dots + prev/next) change the slide, and the 1:1 image in
  Column 3 stays in sync.
- **Mobile view (< 992px)** — Column 1 becomes an accordion; the open item
  reveals a slider that uses the Column 3 image as its background.
- **Admin CRUD** at `/admin/` — create, edit and delete slides with validation.

## Tech & structure

```
api/                 PHP JSON REST API
  config.php           DB config (env-overridable)
  Database.php         PDO connection (prepared statements, exceptions)
  SlideRepository.php  Data-access layer for tabs & slides
  index.php            Router + input validation
admin/index.php      CRUD admin UI
assets/              css / js / images
index.php            Public page (the design section)
sql/schema.sql       Schema + seed data
Dockerfile, docker-compose.yml
```

The API uses PDO with **real prepared statements** everywhere, validates input
server-side (returning `422` with per-field errors), and returns appropriate
HTTP status codes. Colours and typography follow `files/Moodboard.xlsx`
(Titillium Web headings, Open Sans body; navy `#11324d`, teal `#64b4c8`,
red `#c4351e`).

## Run it

### Option A — Docker (one command)

```bash
docker compose up --build
```

Then open **http://localhost:8080** (public page) and
**http://localhost:8080/admin/** (CRUD). The schema and seed data import
automatically on first start.

### Option B — XAMPP / MAMP

1. Copy this folder into your web root (XAMPP/MAMP `htdocs/`).
2. Start Apache + MySQL from the XAMPP/MAMP control panel.
3. Import the database — via phpMyAdmin (import `sql/schema.sql`) or:
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
4. If your MySQL credentials differ from the defaults (XAMPP `root` / empty,
   MAMP `root` / `root`), set them in `api/config.php` or via the `DB_USER` /
   `DB_PASS` environment variables.
5. Open `http://localhost/full-stack-test/` (adjust to your folder name).

## API reference

| Method | Endpoint                          | Purpose                       |
|--------|-----------------------------------|-------------------------------|
| GET    | `api/?resource=content`           | Tabs nested with their slides |
| GET    | `api/?resource=tabs`              | List tabs                     |
| GET    | `api/?resource=slides`            | List slides                   |
| GET    | `api/?resource=slides&id={id}`    | Single slide                  |
| POST   | `api/?resource=slides`            | Create slide (JSON body)      |
| PUT    | `api/?resource=slides&id={id}`    | Update slide                  |
| DELETE | `api/?resource=slides&id={id}`    | Delete slide                  |
