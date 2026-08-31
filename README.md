## Project Title

Cafe Website

## Description

Professional responsive local cafe website.

## Features

- Responsive design
- Menu
- Dynamic MySQL menu
- Online ordering (order form + admin order management)
- Contact form
- Admin login
- Dashboard
- Category CRUD
- Menu CRUD
- Image upload
- Contact messages

## Technologies

- PHP 8+
- MySQL
- Bootstrap 5
- JavaScript
- HTML5
- CSS3
- XAMPP

## GitHub / Version Control

This project is intended to be stored in a GitHub repository for version control and submission. The local workspace is ready to be initialized as a repository and pushed to GitHub using a standard git workflow.

## AI Usage

This project was developed with AI-assisted workflows for scaffolding, PHP logic, responsive styling, and project documentation. AI was used to accelerate structure, implementation, and refinement while keeping the final work aligned with the assignment requirements and secure coding practices.

## Installation

1. Install XAMPP on your machine.
2. Start Apache from the XAMPP control panel.
3. Start MySQL from the XAMPP control panel.
4. Place the project folder inside the XAMPP htdocs directory, typically at C:/xampp/htdocs/cafe-website.
5. Create a MySQL database for the project, for example cafe_website.
6. Configure the database credentials in the project configuration file under the config folder to match your local MySQL setup.
7. Import the schema from database/database.sql into your database if needed.
8. In includes/functions.php, set the BASE_URL constant to match where the site is served from: '/cafe-website' for a local XAMPP subfolder install, or '' if hosting at a domain root.
9. Open the site in a browser at http://localhost/cafe-website/.

### Deploying to live hosting

This project has been tested for deployment to free shared hosting (e.g. InfinityFree). The steps are the same as local installation, with two differences:

- Set BASE_URL to '' in includes/functions.php if the site lives at your domain's root folder.
- Your host's database credentials (host, name, username, password) are provided by the hosting control panel, not "localhost"/"root" as used locally. Enter these directly into config/database.php on the live server — do not commit real production credentials to this repository.

## Admin

The admin area is located at http://localhost/cafe-website/admin/login.php.

To create a secure admin account:

- Use a unique admin username.
- Create a strong password with at least 12 characters using a mix of uppercase, lowercase, numbers, and symbols.
- Store the password using PHP's password hashing functions instead of saving it in plain text.
- Never commit real credentials to version control or share them in public documentation.
- Use the login page to sign in after the account has been created in the database.

Example pattern for a secure admin setup:

- Username: choose a unique staff username
- Password: use a strong randomly generated secret, not a default or shared value

## Folder structure

- config/ - database configuration and connection setup
- includes/ - shared functions, authentication, and site components
- admin/ - admin login, dashboard, CRUD pages, and protected management screens
- assets/ - CSS, JavaScript, and images used by the website
- uploads/menu/ - uploaded menu item images
- database/ - SQL backup and schema file
- index.php - homepage
- about.php - about page
- menu.php - menu listing page
- order.php - online order form
- contact.php - contact form page

## Future improvements

- Add reservation functionality
- Add product reviews and ratings
- Add multilingual support for local and international visitors
- Add order status tracking (e.g. pending, confirmed, completed) for staff
- Add email notifications for new contact messages and orders
- Improve accessibility and keyboard navigation across all pages
- Add a content management layer for homepage banners and promotions
- Add support for dark mode and theme customization
- Improve security monitoring and audit logging for admin actions

## Testing checklist

This checklist documents the steps for verification. Where browser interaction is required, it must be performed manually in a local browser because this environment does not execute UI flows automatically.

### Public website

- [ ] Home page loads without PHP errors at http://localhost/cafe-website/
- [ ] About page loads and displays the story content at http://localhost/cafe-website/about.php
- [ ] Menu page loads and displays category filters and items at http://localhost/cafe-website/menu.php
- [ ] Contact page loads with all required fields at http://localhost/cafe-website/contact.php
- [ ] Manual browser check: navigate each page and confirm layout, links, and content render correctly

### Contact

- [ ] Valid form: complete all required fields with correct data and submit successfully
- [ ] Invalid email: submit a malformed email address and confirm a validation error is displayed
- [ ] Missing fields: leave required fields blank and confirm validation blocks submission
- [ ] Database insertion: after a successful submit, verify the message is stored in the messages table in MySQL
- [ ] Manual test: open phpMyAdmin or MySQL client and review the messages table row after submitting a valid message

### Authentication

- [ ] Correct login: sign in with a valid admin account and confirm redirect to the dashboard
- [ ] Wrong password: attempt a login with an incorrect password and confirm access is denied
- [ ] Logout: click logout and confirm the session ends and the user is returned to the login screen
- [ ] Unauthorized access: visit admin pages without logging in and confirm they redirect to the login page
- [ ] Manual test: open http://localhost/cafe-website/admin/login.php and test each flow in the browser

### Categories

- [ ] Add: create a new category and confirm it appears in the category list
- [ ] View: open the categories page and confirm the list displays all rows
- [ ] Edit: update an existing category name and confirm the change is saved
- [ ] Delete: delete a category that has no menu items and confirm the row is removed
- [ ] Manual test: use the admin panel and check each action in the browser and database if needed

### Menu

- [ ] Add: create a new menu item with a valid name, description, price, and status
- [ ] View: confirm the item is displayed in the menu list and public menu page
- [ ] Edit: update the item details and confirm the saved values appear correctly
- [ ] Delete: remove a menu item and confirm it is no longer shown
- [ ] Image upload: upload a valid image and verify it is saved in uploads/menu and displayed in the admin list and menu page
- [ ] Image replacement: replace an existing menu image and confirm the new file is used and the old one is removed if applicable
- [ ] Image deletion: delete an item with an image and confirm the image file is removed from the upload directory
- [ ] Available/unavailable: set item status to available and unavailable and confirm the behavior matches the intended display logic
- [ ] Manual test: complete each menu action in the admin area and verify the public results in the browser

### Messages

- [ ] View: open the messages management page and confirm contact submissions appear
- [ ] Delete: remove a message and confirm it is no longer visible in the admin list
- [ ] Manual test: submit a contact form message then open the admin messages list to verify it appears and can be deleted

### Orders

- [ ] Submit: complete the order form with name, phone, and items wanted, and confirm it submits successfully
- [ ] Missing fields: leave a required field blank and confirm validation blocks submission
- [ ] View: open the admin orders page and confirm submitted orders appear, newest first
- [ ] Delete: remove an order and confirm it is no longer visible in the admin list
- [ ] Manual test: submit an order on the public site then open the admin orders list to verify it appears and can be deleted

### Responsive

- [ ] Mobile: resize to a phone-sized viewport and verify the layout stacks correctly, buttons stay usable, and text remains readable
- [ ] Tablet: test at a tablet viewport and confirm the layout remains balanced and navigation works
- [ ] Desktop: test at a standard desktop width and confirm full layout, spacing, and alignment are correct
- [ ] Manual test: use browser device emulation or manual resizing across the three viewport ranges

### Automated verification already performed

- [x] PHP syntax validation was performed on the project PHP files using the local XAMPP PHP interpreter
- [x] The database backup schema was verified to contain the required tables without destructive statements
- [ ] Browser UI flows remain manual verification steps because interactive browser behavior was not executed automatically in this environment

### Manual test instructions

For every unchecked item above, open the application in the browser and complete the flow directly:

1. Start XAMPP Apache and MySQL.
2. Navigate to the public pages and admin login page.
3. Use the admin dashboard to add, edit, delete, and view categories and menu items.
4. Submit contact form entries and confirm they appear in the admin messages page.
5. Resize the browser window to mobile, tablet, and desktop widths to check responsiveness.
6. Confirm the database reflects the expected inserts and updates in phpMyAdmin or MySQL.