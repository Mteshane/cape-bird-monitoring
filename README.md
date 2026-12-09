# Cape Bird Monitoring Application

## Author
Sanele Moses Mteshane

## Project Description

A full-stack citizen science application for managing, retrieving and analysing bird observations using SQL, Python, PHP, HTML, CSS and JavaScript.

## Software Requirements

- MySQL Server 8.0+
- Python 3.9+
- PHP 8.1+
- PHP PDO MySQL extension
- mysql-connector-python
- requests
- Modern web browser

## Installation and Setup

### 1. Install Python dependencies

```bash
python -m pip install mysql-connector-python requests
```

### 2. Create the database

Execute schema.sql in MySQL Workbench to create the cape_bird_monitoring database and bird_observations table.

### 3. Import CSV data

```bash
python loader.py
```

Enter the MySQL password when prompted. Run the loader against an empty table.

### 4. Configure database credentials

In Windows CMD:

```cmd
set /p "DB_PASSWORD=Enter MySQL password: "
```

### 5. Start PHP development server

From the project directory and in the same CMD window:

```bash
php -S localhost:8000
```

If PHP is not configured in PATH, use the full path to php.exe.

### 6. Open the application

http://localhost:8000/index.html

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| GET | /get.php | Retrieve all observations |
| GET | /get.php?species=Cape%20Sparrow | Filter observations |
| POST | /post.php | Submit a new observation |

## Testing Results

| Test | Result |
|---|---|
| CSV import | 100 records imported |
| Rejected CSV records | 0 |
| GET endpoint | HTTP 200 |
| POST endpoint | HTTP 201 |
| Species filtering | HTTP 200 |
| Cape Sparrow filter | 11 matching records |
| Filter accuracy | True |
| Negative bird count | HTTP 400 |
| Dashboard submission | Successful |

Execute python test_api.py to repeat the GET, filtering and invalid-input tests.

## Application Features

- CSV data importing.
- SQL database management.
- Parameterised SQL queries.
- JSON API responses.
- Dynamic dashboard statistics.
- Species filtering.
- Observation submission.
- Basic input validation.
- Error handling.

## Assumptions and Limitations

- The dataset is fictional and intended for practice.
- The Python loader assumes an empty database table.
- Duplicate observation detection is not implemented.
- Database connection settings may require adjustment on another computer.
- Comprehensive date and input-type validation are not implemented.
- Production authentication is not implemented.
- The application is intended for local development.

## AI Assistance Declaration

OpenAI ChatGPT was used to assist with code generation, technical explanations, debugging, testing and documentation.

The application was implemented and tested by the candidate using a local development environment.

## Framework Compliance

No application frameworks were used. The application uses native Python, PHP, SQL, HTML, CSS and vanilla JavaScript.