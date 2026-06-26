# Real-Time Web Productivity Tracker

A self-hosted dashboard that tracks your browsing habits across browsers in real-time, leveraging `systemd`, a Python daemon, and a PHP/Chart.js front-end.

## Features
* **Real-time monitoring:** Powered by a persistent background `systemd` service.
* **Auto-Categorization:** Uses exact string and domain matching to sort URLs into Productivity, Social Media, Communication, or Adult categories.
* **Dynamic Visualization:** Live updating Pie Chart built with Chart.js.

## Installation

### Prerequisites
* A Linux distribution (Ubuntu/Debian recommended).

### 1-Step Setup
Clone the repository and run the automated installer script:

```bash
git clone [https://github.com/yourusername/productivity-tracker.git](https://github.com/yourusername/productivity-tracker.git)
cd productivity-tracker
sudo chmod +x install.sh
sudo ./install.sh



iConfiguration
Update your MySQL details and tracking rules in the config.ini file located at /var/www/html/productivity/config.ini.
