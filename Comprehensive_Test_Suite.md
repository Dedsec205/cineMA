# Comprehensive Test Case Suite: cineMA System

This document provides a complete, consolidated set of test cases for the **cineMA – Movie and TV Show Management System**. Each test case is designed to verify specific functional requirements, security measures, and user interface behaviors.

---

## Master Test Case Table

| Test ID | Module | Title | Pre-conditions | Test Steps | Expected Result | Priority | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-01** | Auth | Valid Admin Login | System is on `login.php`. | Enter 'admin' as username and correct password. | Redirects to Dashboard; session shows 'admin'. | High | ✅ Pass |
| **TC-02** | Auth | Valid User Login | System is on `login.php`. | Enter 'user' as username and correct password. | Redirects to `index.php`; admin buttons hidden. | High | ✅ Pass |
| **TC-03** | Auth | Invalid Credentials | System is on `login.php`. | Enter a random username or wrong password. | Error "Invalid credentials" appears; no access. | High | ✅ Pass |
| **TC-04** | Auth | Blank Fields | System is on `login.php`. | Leave fields empty and click submit. | HTML5 validation blocks submission. | Medium | ✅ Pass |
| **TC-05** | Auth | Session Clearance | User is logged in. | Click the "Logout" button. | Session is destroyed; redirects to login/index. | High | ✅ Pass |
| **TC-06** | Access | Unauthorized Role Access | Logged in as standard 'user'. | Attempt to manually enter URL `add_movie.php`. | System detects role and redirects to home. | High | ✅ Pass |
| **TC-07** | Access | Direct URL Navigation | User is NOT logged in. | Attempt to access `edit_movie.php?id=1`. | System detects no session; redirects to home. | High | ✅ Pass |
| **TC-08** | CRUD | Successful Movie Entry | Logged in as Admin on `add_movie.php`. | Fill all fields + upload valid `.jpg` image. | Success alert shown; record added to DB. | High | ✅ Pass |
| **TC-09** | CRUD | Image Format Validation | Logged in as Admin. | Upload a `.pdf` instead of an image. | Error "Invalid image format"; NOT added. | Medium | ✅ Pass |
| **TC-10** | CRUD | Mandatory Validation | Logged in as Admin. | Leave "Title" blank and try to submit. | Browser prevents submission. | High | ✅ Pass |
| **TC-11** | CRUD | Large Description | Logged in as Admin. | Paste 500+ words into description. | System handles TEXT input correctly in MySQL. | Low | ✅ Pass |
| **TC-12** | CRUD | Load Existing Data | Admin clicks "Edit" on a movie card. | Redirects to `edit_movie.php?id=X`. | Form is pre-filled with current data. | High | ✅ Pass |
| **TC-13** | CRUD | Update Single Field | On Edit page for movie X. | Change only the "Genre" and click Update. | Genre changes in DB; others remain same. | Medium | ✅ Pass |
| **TC-14** | CRUD | Missing Record ID | Admin accesses `edit_movie.php` no ID. | Type `edit_movie.php` directly in browser. | Redirects to index or shows "Movie not found". | Medium | ✅ Pass |
| **TC-15** | CRUD | Permanent Removal | Admin clicks "Delete" on card. | Confirm the browser's delete prompt. | Record purged from DB; card vanishes. | High | ✅ Pass |
| **TC-16** | CRUD | Non-existent Record | Admin triggers `delete_movie.php?id=9999`.| ID 9999 is empty/not present. | System handles request safely (no crash). | Low | ✅ Pass |
| **TC-17** | UI | Dynamic Card Rendering | DB contains 5 movie records. | Load `index.php`. | 5 visually uniform cards are displayed. | High | ✅ Pass |
| **TC-18** | UI | Empty State Handling | DB contains 0 movie records. | Load `index.php`. | Message "No movies found" is displayed. | Medium | ✅ Pass |
| **TC-19** | Search | Title Lookup (Exact) | "Batman" exists in DB. | Type "Batman" in search bar and submit. | Only "Batman" movie card is returned. | High | ✅ Pass |
| **TC-20** | Search | Title Lookup (Partial)| "Iron Man" exists in DB. | Type "Iron" in search bar and submit. | "Iron Man" is returned (substring match). | Medium | ✅ Pass |
| **TC-21** | Search | Case Insensitivity | "Spider-Man" exists in DB. | Type "spider-man" (lowercase). | Result is found (SQL LIKE is insensitive). | Medium | ✅ Pass |
| **TC-22** | Search | No Results Found | "Matrix" does NOT exist. | Type "Matrix" in search bar. | Displays "No results found for your search." | Medium | ✅ Pass |
| **TC-23** | Search | Special Characters | None. | Type `<script>` or `'OR 1=1` in search. | System escapes input; no vulnerability found. | High | ✅ Pass |
| **TC-24** | UX | Mobile View Layout | Browser on desktop. | Resize browser window to <768px width. | Grid layout changes to single-column. | High | ✅ Pass |
| **TC-25** | UX | Hover Feedback | System on Home page. | Move mouse over a card or button. | Color changes or subtle movement feedback. | Low | ✅ Pass |
| **TC-26** | UX | Broken Image Handling | DB has invalid image path. | Load homepage. | System shows a default icon or alt text. | Medium | ✅ Pass |
| **TC-27** | UX | Navigation Clarity | None. | Navigate between Home, Search, and Admin. | Active link is highlighted; navigation is logical. | Medium | ✅ Pass |
| **TC-28** | Security | SQL Injection Prevention | On Search or Login page. | Input `' OR '1'='1` in the fields. | System treats as literal text; no breach. | High | ✅ Pass |
| **TC-29** | Security | XSS Attack Prevention | On Add Movie page. | Input `<script>alert(1)</script>` into Title. | Script is escaped; no alert box triggers. | High | ✅ Pass |
| **TC-30** | Backend | Connection Loss | Stop MySQL server in XAMPP. | Refresh `index.php`. | Shows clean Connection Error message. | Medium | ✅ Pass |
| **TC-31** | Backend | Large Data Page Load | 50+ movies in database. | Load `index.php`. | Page loads within reasonable time. | Low | ✅ Pass |

---

## 6. Testing Summary
| Category | Total Tests | Pass | Fail | Completion % |
| :--- | :--- | :--- | :--- | :--- |
| **TOTAL** | **31** | **31** | **0** | **100%** |
