# About the project Tickify



This repository is your group's place to store all files for the implementation phase of Project 1. The Analysis and Design artefacts are still stored on OneDrive, which you have worked with the past weeks.

This project is a ticketing platform designed for discovering, booking, and managing events. It allows users to browse upcoming concerts, shows, and live events, select seats or ticket categories, and complete secure purchases online.
The platform focuses on a user-friendly experience, reliable event information, and smooth booking workflows for both customers and event organizers.

## Start the application

There are two ways to start the application, the first option is the recommended way.

> [!WARNING]
> Docker should be installed, if not follow the instructions from [https://docs.docker.com/get-docker/](https://docs.docker.com/get-docker/)

### Option 1: DevContainer

1. Open the project in VS Code
2. Should get a popup to open the project in DevContainer
![Homepage picture](homepage.png "Homepage")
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