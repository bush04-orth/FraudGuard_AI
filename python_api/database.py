import sqlite3
import os

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

DATABASE_DIR = os.path.join(BASE_DIR, "database")
os.makedirs(DATABASE_DIR, exist_ok=True)

DATABASE_PATH = os.path.join(DATABASE_DIR, "fraudguard.db")


def get_db_connection():
    conn = sqlite3.connect(DATABASE_PATH)
    conn.row_factory = sqlite3.Row
    return conn


def create_transactions_table():
    conn = get_db_connection()

    conn.execute("""
        CREATE TABLE IF NOT EXISTS transactions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            customer_id TEXT NOT NULL,
            transaction_datetime TEXT NOT NULL,
            amount REAL NOT NULL,
            category TEXT NOT NULL,
            gender TEXT NOT NULL,
            state TEXT NOT NULL,
            merchant TEXT NOT NULL,
            job TEXT NOT NULL,
            city TEXT NOT NULL,
            city_pop INTEGER NOT NULL,
            lat REAL NOT NULL,
            longitude REAL NOT NULL,
            merch_lat REAL NOT NULL,
            merch_long REAL NOT NULL,
            dob TEXT NOT NULL,
            prediction INTEGER,
            fraud_probability REAL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            unix_time INTEGER,
            trans_num TEXT
        )
    """)

    columns = [
        row["name"]
        for row in conn.execute(
            "PRAGMA table_info(transactions)"
        ).fetchall()
    ]

    if "unix_time" not in columns:
        conn.execute(
            "ALTER TABLE transactions ADD COLUMN unix_time INTEGER"
        )

    if "trans_num" not in columns:
        conn.execute(
            "ALTER TABLE transactions ADD COLUMN trans_num TEXT"
        )

    conn.execute("""
        CREATE INDEX IF NOT EXISTS idx_transactions_customer_time
        ON transactions(customer_id, unix_time)
    """)

    conn.commit()
    conn.close()


def get_customer_history(customer_id):
    conn = get_db_connection()

    rows = conn.execute("""
        SELECT
            customer_id,
            transaction_datetime,
            amount,
            category,
            gender,
            state,
            merchant,
            job,
            city,
            city_pop,
            lat,
            longitude,
            merch_lat,
            merch_long,
            dob,
            unix_time,
            trans_num
        FROM transactions
        WHERE customer_id = ?
        ORDER BY unix_time ASC, trans_num ASC
    """, (customer_id,)).fetchall()

    conn.close()

    return [dict(row) for row in rows]


def save_transaction(data):
    conn = get_db_connection()

    conn.execute("""
        INSERT INTO transactions (
            customer_id,
            transaction_datetime,
            amount,
            category,
            gender,
            state,
            merchant,
            job,
            city,
            city_pop,
            lat,
            longitude,
            merch_lat,
            merch_long,
            dob,
            prediction,
            fraud_probability,
            unix_time,
            trans_num
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    """, (
        data["customer_id"],
        data["transaction_datetime"],
        data["amount"],
        data["category"],
        data["gender"],
        data["state"],
        data["merchant"],
        data["job"],
        data["city"],
        data["city_pop"],
        data["lat"],
        data["longitude"],
        data["merch_lat"],
        data["merch_long"],
        data["dob"],
        data["prediction"],
        data["fraud_probability"],
        data["unix_time"],
        data["trans_num"]
    ))

    conn.commit()
    conn.close()
