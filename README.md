# Website containing my projects

## Overview

This PHP website contains all projects I wanted to make. Most of these are fun games or fun tools. All the text on the website is in dutch. The website includes the following:

## 1. Users

People can register an account which gives them access to certain features of the website. There are 5 possible access levels an user can have. Users can edit their username and password.

### 2. Memory

A memory game where you have to match pictures. This game uses dutch memes as pictures. When an user is logged in their scores are tracked and shown in a leaderboard.

### 3. Maze

This page generates a maze in which you have to guide a mouse to the cheese by pressing the buttons on screen or the arrow keys. This game also has a 2 player mode where you are racing against eachother. One player uses the arrow keys and the other player the 'wasd' keys. When an user is logged in and playing singleplayer, their scores are tracked and shown in a leaderboard.

### 4. Size

Simple page letting you know how big your screen is.

### 5. Buzzers

A buzzer system where users that are logged in can create a session, others can make teams in this session and press a buzzer as one of these teams. The user that made the session can view the admin panel, showing the teams, their points and the recent buzzes. The user can add and subtract points from teams and delete teams or buzzes.

### 6. Server

A info page showing the status of a minecraft server.

### 7. Counters

Users that are logged in can create counters which can be: visible and editable by everyone, only visible by everyone or only visible and editable by themselves. When an user can edit the counter they can increment or decrement the counter with different step sizes.

### 8. Feedback

Users that are logged in can leave feedback for this website.

## Getting Started

1. Download the repository.
2. Choose your database username and password and put it in a .ENV along with other variables needed.
3. Run docker compose up --build.
4. go to localhost:8080 or another port if you changed the ports.
