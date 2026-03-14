# AWS Web Server & RDS Database Integration 

This repository contains the code and documentation for a practical AWS infrastructure project, developed to demonstrate the creation and integration of a web server (Amazon EC2) with a relational database.

## Demonstration Video 

[**Click here to watch the video**](https://drive.google.com/file/d/1dXXgXBO84sSJ9Z0YL4xnGo3NxvpmnLvs/view?usp=sharing)

---

## Project Architecture

The infrastructure was built using the following AWS services:

* **Amazon EC2 (Elastic Compute Cloud):** A web server running Amazon Linux 2023. Responsible for hosting the web application (Apache) and processing the business logic (PHP 8).
* **Amazon RDS (Relational Database Service):** A managed database instance (MariaDB) responsible for securely storing application records.
* **Security Groups:** Firewall configuration set up to allow HTTP (port 80) and SSH (port 22) inbound traffic to the EC2 instance, and MySQL traffic (port 3306) restricted exclusively between the EC2 and RDS instances.

## Application Features

The web application (`index.php`) was developed to register and list financial assets. It meets the following requirements:

1.  **Custom Table Creation:** A custom table named `INVESTIMENTOS` was created in the database, containing 4 fields with distinct data types:
    * id_ativo: `INT` 
    * codigo_ticker: `VARCHAR(10)`
    * valor_investido: `DECIMAL(15, 2)`
    * data_aquisicao: `DATE`
2.  **Create Operation (Insertion):** An HTML form captures user input and uses PHP to securely insert records into the Amazon RDS.
3.  **List Operation (Reading):** The page queries the database via a secure connection and dynamically renders the updated portfolio in a table format.

## File Structure

* `index.php`: Contains the user interface (HTML/CSS) and all the PHP logic to connect to the database, insert new records, and list the current portfolio.
* `dbinfo.inc.example`: A boilerplate file demonstrating the configuration structure for database credentials.
