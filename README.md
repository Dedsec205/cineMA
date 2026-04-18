# cineMA Project

This is a basic web-based system for managing movie and TV show information, built with PHP and MySQL.

## Project Setup Instructions

1.  **Install XAMPP**: Ensure you have XAMPP installed on your Windows machine.
2.  **Start Services**: Open XAMPP Control Panel and start the **Apache** and **MySQL** services.
3.  **Place the Project**: Make sure this entire `cineMA` folder is placed inside `C:\xampp\htdocs\`.
4.  **Database Setup**:
    *   Open your browser and navigate to `http://localhost/phpmyadmin/`.
    *   Click on the **Import** tab.
    *   Choose the file `database.sql` located in this project folder (`C:\xampp\htdocs\cineMA\database.sql`).
    *   Click the **Import** button at the bottom to create the `cinema_db` database and the `movies` table.
5.  **Run the Application**:
    *   Open your web browser.
    *   Go to `http://localhost/cineMA/` to access the homepage.

## Features List
- View all movies and TV shows in a grid layout.
- Click "Trailer" to watch the YouTube trailer in a new tab.
- Admin can search for a movie by title.
- Admin can add new movies/TV shows with a poster (image upload) and a YouTube link.
- Admin can edit existing movie records.
- Admin can delete movie records.
