# Rice Harvest Service System

A web-based service management system built with **PHP** and **MySQL** (XAMPP). The system simplifies paddy harvesting logistics by connecting **Farmers**, **Reaper Machine Operators (Admins)**, and **Transport Drivers**. 

It enables farmers to schedule harvesting, book trucks to deliver harvested paddy to processing plants, and helps reaper operators track operational costs (fuel, snacks, maintenance) to calculate net profit and loss.

---

## 📌 Features & Key User Roles

### 🚜 1. Admin / Reaper Operator
* **Dashboard:** Overview of total income, pending/completed harvest requests, and financial summary.
* **Harvest Request Management:** Review, accept, schedule, or complete farmer harvesting requests.
* **Expense Management:** Track all operational overhead per job:
  * ⛽ **Fuel / Oil Costs**
  * 🍿 **Snack / Food Expenses for Workers**
  * 🔧 **Maintenance & Extra Costs**
* **Profit & Loss Calculator:** Automatically calculates net financial balance for each harvest operation.

### 👨‍🌾 2. Farmer
* **Request Harvesting:** Submit land location, field size (acres), and preferred date to connect with reaper operators.
* **Book Paddy Transport:** Search available drivers and rent vehicles/trucks to haul harvested paddy from the farm to the processing plant or mill.
* **Order Tracking:** Track the status of active harvesting and transport requests.

### 🚚 3. Driver
* **Transport Requests:** View incoming vehicle booking requests from farmers.
* **Job Management:** Accept or decline transport jobs, update drop-off status, and record trips to processing plants.

---

## 🛠️ Tech Stack

* **Backend:** PHP (Native)
* **Database:** MySQL
* **Frontend:** HTML5, CSS3, JavaScript, Bootstrap 5
* **Environment:** Apache / XAMPP Stack

---

## 🚀 Getting Started

Follow these instructions to set up and run the project locally using XAMPP.

### Prerequisites
* [XAMPP](https://www.apachefriends.org/index.html) (PHP 8.x + MySQL + Apache)
* Modern Web Browser (Chrome, Firefox, Edge)

---

### 📥 Installation & Setup

1. **Clone or Download the Repository**
   Place the project folder inside your XAMPP `htdocs` directory:
   ```bash
   C:\xampp\htdocs\rice-harvest-system
