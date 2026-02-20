# 🇺🇸 Preface
I have transferred this project from my university GitHub account to my private portfolio to centralize my practical work. It showcases the development of a complete **Full-Stack application**, featuring a responsive frontend **(HTML/CSS)**, robust server-side logic **(PHP)**, and persistent data management with **PostgreSQL**, all orchestrated within a modern **Docker** environment.

# 🇩🇪 Vorwort
Dieses Projekt habe ich von meinem universitären GitHub-Account in mein privates Portfolio übernommen, um meine praktischen Arbeiten zentral zu präsentieren. Es demonstriert die Entwicklung einer vollständigen **Full-Stack-Anwendung**: Von der responsiven Benutzeroberfläche **(HTML/CSS)** über die serverseitige Logik **(PHP)** bis hin zur strukturierten Datenhaltung in **PostgreSQL**, voll integriert in eine **Docker**-Infrastruktur.

---

# About the project Tickify



This repository is your group's place to store all files for the implementation phase of Project 1. The Analysis and Design artefacts are still stored on OneDrive, which you have worked with the past weeks.

This project is a ticketing platform designed for discovering, booking, and managing events. It allows users to browse upcoming concerts, shows, and live events, select seats or ticket categories, and complete secure purchases online.
The platform focuses on a user-friendly experience, reliable event information, and smooth booking workflows for both customers and event organizers.

![Homepage picture](homepage.png "Homepage")

## Features

- **Search Tickets / Events** – Find events and tickets using keywords, categories, or dates.
- **Buy Tickets** – Purchase tickets securely through a guided checkout process.
- **Shopping Cart** – Add tickets to the shopping cart, update quantities, or remove items before checkout.
- **User Login** – Log in with an existing account to access personalized features.
- **User Registration (Sign Up)** – Create a new account as a customer, provider, or admin.
- **Logout** – Securely log out of the application.
- **Wishlist** – Save tickets and events to a wishlist for later purchase.
- **Role-Based Accounts** – Sign in as **Admin**, **Customer**, or **Provider** with different permissions.
- **Create Events** – Providers can create and manage events.
- **Create Tickets** – Providers can create and manage tickets for their events.
- **Admin Management** – Admin users can manage users, events, and platform settings.




## Folder Structure

- **.devcontainer/** – Configuration for the development Docker container.
- **website/** – Main application directory containing the core source code.
  - **Database/** – SQL scripts, schemas, and mock data for the database.
    - `Group_5_all_SQL.sql` – Complete database schema.
    - `Group_5_mock_data.sql` – Sample data for development and testing.
  - **Images/** – Static image assets used in the application.
  - **includes/** – Reusable PHP components and utility functions.
  - **javascript/** – Client-side JavaScript files.
  - **pages/** – Application pages and views.
  - **styles/** – CSS stylesheets for layout and design.
  - **index.php** – Main entry point of the application.
- **.env** – Environment variables (excluded from version control).
- **.env-example** – Example environment configuration file.
- **.gitignore** – Git rules for ignored files and folders.
- **compose.yml** – Docker Compose configuration for local development.
- **README.md** – Project documentation.
     

## Start the application

> [!WARNING]
> Docker should be installed, if not follow the instructions from [https://docs.docker.com/get-docker/](https://docs.docker.com/get-docker/)

### Option 1: DevContainer

1. Open the project in VS Code
2. Should get a popup to open the project in DevContainer
![Devconatiner picture](devcontainer.png "DevContainer")
3. Click "Reopen in Container"
4. Wait until the container is downloaded and initialized
5. Open your favorite browser and go to [http://127.0.0.1/](http://127.0.0.1/) or [http://localhost](http://localhost) and it should show a page indicating that everything is working.
    - If not, ask one of the student assistants/lecturers for help
5. Start working in the `website` directory





### Option 2: Docker Compose

1. Copy (do not only rename) the `.env-example` and rename the file to `.env`, make sure the leading 'dot' stays there.
    - Files starting with a `.` are automatically hidden on Linux/MacOS, make sure to show hidden files 
2. Only on Linux change the values of `UID` and `GID` in the `.env` file according to your system
     - To get the correct values, in the terminal type the following commands for `UID` and `GID` respecively:
        - `id -u`
        - `id -g`
3. Open a terminal at the location where you cloned this repository
    - Open a terminal and use `cd` to get to the correct location
    - Or right click in finder/explorer and `Open in terminal`
4. To start the application type the following command:
    - `docker compose up -d`
    - It may take a while on the first start
5. Open your favorite browser and go to [http://127.0.0.1/](http://127.0.0.1/) and it should show a page indicating that everything is working.
6. To stop the docker containters run the following command:
    - `docker compose stop`
7. Now it is also possible to start/stop the container from Docker Desktop
