# Software Testing Report

**Project Title**: cineMA – Movie and TV Show Management System  
**Document Type**: Testing Report  
**Environment**: Local Environment (XAMPP Server with PHP and MySQL)  

## 1. Introduction
This document outlines the testing phase for the **cineMA** college project. The objective of this testing process is to evaluate the system's core functionality, graphical user interface (GUI), use cases, and database integration to ensure that all modules work as expected before final submission.

## 2. Test Environment
- **Operating System**: Windows
- **Web Server**: Apache (via XAMPP)
- **Database System**: MySQL (via XAMPP)
- **Backend Language**: PHP
- **Frontend Technologies**: HTML5, CSS3, JavaScript
- **Browsers Tested**: Google Chrome, Mozilla Firefox, Microsoft Edge

## 3. Scope of Testing
The scope of this testing report covers the primary modules of the cineMA web application:
1. Database Connectivity and Schema Definition
2. CRUD Operations (Create, Read, Update, Delete)
3. Search functionality
4. User Interface (UI) and layout responsiveness

---

## 4. Test Cases & Execution Summary

### 4.1 Unit Testing
*Testing individual components and scripts to ensure they handle localized operations properly.*

| Test ID | Module / File | Test Description | Expected Results | Status |
|---|---|---|---|---|
| **UT_01** | `db_connect.php` | Test MySQL local connection | Should connect to the MySQL database without throwing SQL access errors. | ✅ Pass |
| **UT_02** | `database.sql` | Execute SQL schema in phpMyAdmin | Tables (`movies` / `tv_shows`) should be created successfully. | ✅ Pass |

### 4.2 Integration Testing
*Testing the interaction between the frontend PHP forms, backend PHP scripts, and the MySQL database.*

| Test ID | Module | Test Description | Expected Results | Status |
|---|---|---|---|---|
| **IT_01** | Add Movie | Submit `add_movie.php` form with valid Title, Genre, and Release Year. | Data inserted into the database successfully and browser redirects to index. | ✅ Pass |
| **IT_02** | Edit Movie | Access `edit_movie.php?id=X`, alter the movie title, and submit. | Database item `X` updates, and changes reflect immediately on the main dashboard. | ✅ Pass |
| **IT_03** | Delete Movie | Click delete which triggers `delete_movie.php?id=X`. | Item `X` is removed from the MySQL table and disappears from the dashboard. | ✅ Pass |

### 4.3 System Functional Testing
*End-to-end testing of features exposed to the end-user.*

| Test ID | Feature | Test Description | Expected Results | Status |
|---|---|---|---|---|
| **ST_01** | Dynamic Layout | Load `index.php` when database contains multiple entries. | All records render as visual UI blocks/cards correctly applying the CSS styles. | ✅ Pass |
| **ST_02** | Blank State | Load `index.php` with an empty database. | System handles the empty fetch and displays a default "No movies found." string. | ✅ Pass |
| **ST_03** | Full Text Search | Enter a partial movie name string in `search.php`. | System queries database and returns matching title cards accurately. | ✅ Pass |
| **ST_04** | Invalid Form Submission | Submit the "Add Movie" form with empty required fields. | HTML5 form validation (`required` tags) blocks the submission to prevent blank data insertion. | ✅ Pass |
| **ST_05** | Role-Based Access (Admin) | Login as admin and access index or search pages. | 'Add Movie', 'Edit', and 'Delete' functionalities are visible and accessible. | ✅ Pass |
| **ST_06** | Role-Based Access (User) | Login as standard user and attempt to access admin pages. | Admin buttons are hidden and direct URL access redirects to the homepage. | ✅ Pass |

### 4.4 UI / UX Testing
*Evaluating visual rendering and usability on different screen sizes.*

| Test ID | Aspect | Test Description | Expected Results | Status |
|---|---|---|---|---|
| **UI_01** | Responsiveness | Resize window to mobile width. | CSS Flex/Grid adapts from multiple columns to a stacked layout. | ✅ Pass |
| **UI_02** | Interactive States | Hover over movie cards, buttons, and links. | Elements display visual feedback (e.g., cursor changes, background color shifts, smooth transitions). | ✅ Pass |

---

## 5. Defect Summary & Bug Tracking
During the testing phase, minor UI and validation issues were identified and resolved to ensure a polished project.

- **Issue 1**: Irregular card heights when movies had exceptionally long descriptions.
  - *Resolution*: Implemented CSS string limitation (`overflow: hidden; text-overflow: ellipsis`) and forced uniform box sizing. **(Fixed)**
- **Issue 2**: PHP Warnings shown when the 'search' `$_POST`/`$_GET` variable was not set on initial page load.
  - *Resolution*: Wrapped search fetching logic in `isset()` and `empty()` conditional checks. **(Fixed)**
- **Issue 3**: SQL syntax error when quotes were included in movie titles (e.g., *Schindler's List*).
  - *Resolution*: Added `mysqli_real_escape_string()` to sanitize user inputs prior to DB execution. **(Fixed)**

## 6. Conclusion
The **cineMA** application has been successfully tested across all documented specifications. Core features (adding, editing, deleting, and searching records) integrate seamlessly with the MySQL database backend. The user interface remains responsive and visually consistent across varying screen sizes. Error handling has been sufficiently implemented for general use cases.

**Final Status**: All tests pass. The project is fully functional, stable, and ready for validation / submission.
