import csv
import mysql.connector
from pathlib import Path
from getpass import getpass

db = None
cursor = None

try:
    db = mysql.connector.connect(
        host="localhost",
        user="root",
        password=getpass("Enter MySQL password: "),
        database="cape_bird_monitoring"
    )

    cursor = db.cursor()

    sql = """
    INSERT INTO bird_observations
    (observation_id, species_name, site,
     observation_date, bird_count, observer)
    VALUES (%s, %s, %s, %s, %s, %s)
    """

    file_path = Path(__file__).with_name("census.csv")

    imported = 0
    rejected = 0

    with open(file_path, encoding="utf-8-sig") as file:
        reader = csv.DictReader(file)

        for row in reader:
            count = int(row["bird_count"])

            if count < 0:
                rejected += 1
                continue

            values = (
                int(row["observation_id"]),
                row["species_name"],
                row["site"],
                row["observation_date"],
                count,
                row["observer"]
            )

            cursor.execute(sql, values)
            imported += 1

    db.commit()

    print(f"{imported} records imported successfully.")
    print(f"{rejected} records rejected.")

except (mysql.connector.Error, OSError, ValueError, KeyError) as e:
    if db and db.is_connected():
        db.rollback()

    print(f"Error: {e}")

finally:
    if cursor is not None:
        cursor.close()

    if db and db.is_connected():
        db.close()