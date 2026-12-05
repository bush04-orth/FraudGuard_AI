
import os
import json
import joblib
import numpy as np
import pandas as pd
import uuid

from datetime import datetime

from database import (
    create_transactions_table,
    get_customer_history,
    save_transaction,
    get_db_connection
)

from feature_engineering import engineer_features
from customer_identity import create_customer_key

from flask import Flask, request, jsonify
from flask_cors import CORS


# =====================================================
# FRAUDGUARD AI - API CONFIGURATION
# =====================================================

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

MODEL_PATH = os.path.join(BASE_DIR, "model.pkl")
PREPROCESSING_PATH = os.path.join(BASE_DIR, "preprocessing.pkl")
CONFIG_PATH = os.path.join(BASE_DIR, "model_config.json")

app = Flask(__name__)
CORS(app)


# =====================================================
# LOAD MODEL AND PREPROCESSING
# =====================================================

model = joblib.load(MODEL_PATH)
preprocessing = joblib.load(PREPROCESSING_PATH)

with open(CONFIG_PATH, "r") as file:
    config = json.load(file)

THRESHOLD = float(config["selected_threshold"])

FEATURE_COLUMNS = preprocessing["feature_columns"]
CATEGORICAL_FEATURES = preprocessing["categorical_features"]
NUMERIC_FEATURES = preprocessing["numeric_features"]
ENCODER = preprocessing["ordinal_encoder"]


print("===================================")
print("FRAUDGUARD AI API")
print("Model:", type(model).__name__)
print("Features:", len(FEATURE_COLUMNS))
print("Threshold:", THRESHOLD)
print("API LOADED SUCCESSFULLY")
print("===================================")


# =====================================================
# GLOBAL INPUT VALIDATION
# =====================================================

def validate_transaction(data):

    errors = []

    required_fields = [
        "customer_id",
        "transaction_datetime",
        "amount",
        "category",
        "gender",
        "state",
        "merchant",
        "job",
        "city",
        "city_pop",
        "lat",
        "longitude",
        "merch_lat",
        "merch_long",
        "dob"
    ]

    # 1. Required field validation
    for field in required_fields:

        if (
            field not in data
            or data[field] is None
            or str(data[field]).strip() == ""
        ):
            errors.append(
                f"{field}: This field is required."
            )

    if errors:
        return errors

    # 2. Text validation
    text_fields = [
        "customer_id",
        "category",
        "gender",
        "state",
        "merchant",
        "job",
        "city"
    ]

    for field in text_fields:

        value = str(data[field]).strip()

        if not value:
            errors.append(
                f"{field}: Cannot be empty."
            )

        elif len(value) > 150:
            errors.append(
                f"{field}: Input is too long."
            )

    # Customer ID validation
    if len(str(data["customer_id"]).strip()) > 100:
        errors.append("Customer ID is too long.")

    # 3. Gender validation
    gender = str(data["gender"]).strip().upper()

    if gender not in ["M", "F"]:
        errors.append("Gender must be M or F.")

    # 4. Category validation
    valid_categories = {
        "misc_net",
        "grocery_pos",
        "entertainment",
        "gas_transport",
        "misc_pos",
        "grocery_net",
        "shopping_net",
        "shopping_pos",
        "food_dining",
        "personal_care",
        "health_fitness",
        "travel",
        "kids_pets",
        "home"
    }

    category = str(data["category"]).strip().lower()

    if category not in valid_categories:
        errors.append("Invalid transaction category.")

    # 5. US state validation
    valid_states = {
        "AL", "AK", "AZ", "AR", "CA", "CO",
        "CT", "DE", "FL", "GA", "HI", "ID",
        "IL", "IN", "IA", "KS", "KY", "LA",
        "ME", "MD", "MA", "MI", "MN", "MS",
        "MO", "MT", "NE", "NV", "NH", "NJ",
        "NM", "NY", "NC", "ND", "OH", "OK",
        "OR", "PA", "RI", "SC", "SD", "TN",
        "TX", "UT", "VT", "VA", "WA", "WV",
        "WI", "WY", "DC"
    }

    state = str(data["state"]).strip().upper()

    if state not in valid_states:
        errors.append("Invalid US state code.")

    # 6. Numeric validation
    numeric_fields = [
        "amount",
        "city_pop",
        "lat",
        "longitude",
        "merch_lat",
        "merch_long"
    ]

    numeric_values = {}

    for field in numeric_fields:

        try:

            value = float(data[field])

            if not np.isfinite(value):
                raise ValueError

            numeric_values[field] = value

        except (ValueError, TypeError, OverflowError):

            errors.append(
                f"{field}: Must be a valid finite number."
            )

    if errors:
        return errors

    # 7. Amount validation
    if numeric_values["amount"] < 0:
        errors.append("Transaction amount cannot be negative.")

    # 8. City population validation
    population = numeric_values["city_pop"]

    if population < 0 or not population.is_integer():

        errors.append(
            "City population must be a non-negative whole number."
        )

    elif population > 1_000_000_000:

        errors.append(
            "City population is outside the acceptable range."
        )

    # 9. Latitude validation
    for field in ["lat", "merch_lat"]:

        if not -90 <= numeric_values[field] <= 90:

            errors.append(
                f"{field}: Latitude must be between -90 and 90."
            )

    # 10. Longitude validation
    for field in ["longitude", "merch_long"]:

        if not -180 <= numeric_values[field] <= 180:

            errors.append(
                f"{field}: Longitude must be between -180 and 180."
            )

    # 11. Transaction datetime validation
    transaction_dt = None

    try:

        transaction_dt = pd.to_datetime(
            data["transaction_datetime"],
            errors="raise"
        )

        if pd.isna(transaction_dt):
            raise ValueError("Invalid transaction date.")

        if transaction_dt.tzinfo is not None:

            errors.append(
                "Transaction datetime must not contain a timezone."
            )

        elif transaction_dt.to_pydatetime() > datetime.now():

            errors.append(
                "Transaction date cannot be in the future."
            )

    except Exception:

        errors.append(
            "Invalid transaction date or time."
        )

    # 12. Date of birth validation
    try:

        dob = datetime.strptime(
            str(data["dob"]).strip(),
            "%Y-%m-%d"
        )

        if transaction_dt is not None and not pd.isna(transaction_dt):

            if transaction_dt.tzinfo is None:

                transaction_date = transaction_dt.date()
                birth_date = dob.date()

                if birth_date >= transaction_date:

                    errors.append(
                        "Date of birth must be before transaction date."
                    )

                else:

                    age = (
                        transaction_date - birth_date
                    ).days / 365.2425

                    if age < 18:

                        errors.append(
                            "Customer must be at least 18 years old."
                        )

                    elif age > 100:

                        errors.append(
                            "Customer age exceeds the allowed limit of 100 years."
                        )

    except (ValueError, TypeError):

        errors.append(
            "Date of birth must be a valid date in YYYY-MM-DD format."
        )

    return errors


# =====================================================
# BUILD MODEL INPUT FROM CUSTOMER HISTORY
# =====================================================

def build_model_input(customer_id, current_transaction):

    customer_key = create_customer_key(customer_id)

    # Retrieve previous transactions
    history = get_customer_history(customer_id)

    history_rows = []

    for item in history:

        history_rows.append({

            "trans_date_trans_time": item["transaction_datetime"],
            "amt": item["amount"],
            "category": item["category"],
            "gender": item["gender"],
            "state": item["state"],
            "merchant": item["merchant"],
            "job": item["job"],
            "city": item["city"],
            "city_pop": item["city_pop"],
            "lat": item["lat"],
            "long": item["longitude"],
            "merch_lat": item["merch_lat"],
            "merch_long": item["merch_long"],
            "dob": item["dob"],
            "cc_num": customer_key,
            "unix_time": item["unix_time"],
            "trans_num": item["trans_num"]

        })

    # Add current transaction
    current_row = {

        "trans_date_trans_time": current_transaction["transaction_datetime"],
        "amt": current_transaction["amount"],
        "category": current_transaction["category"],
        "gender": current_transaction["gender"],
        "state": current_transaction["state"],
        "merchant": current_transaction["merchant"],
        "job": current_transaction["job"],
        "city": current_transaction["city"],
        "city_pop": current_transaction["city_pop"],
        "lat": current_transaction["lat"],
        "long": current_transaction["longitude"],
        "merch_lat": current_transaction["merch_lat"],
        "merch_long": current_transaction["merch_long"],
        "dob": current_transaction["dob"],
        "cc_num": customer_key,
        "unix_time": current_transaction["unix_time"],
        "trans_num": current_transaction["trans_num"]

    }

    history_rows.append(current_row)

    # Feature engineering
    df = pd.DataFrame(history_rows)

    engineered = engineer_features(df)

    # Merchant and job target encoding
    encoding_maps = preprocessing["target_encoding_maps"]
    global_prior = preprocessing["global_fraud_prior"]

    for column in ["merchant", "job"]:

        engineered[f"{column}_risk_enc"] = (
            engineered[column]
            .map(encoding_maps[column])
            .fillna(global_prior)
        )

    # Ordinal encoding
    engineered[CATEGORICAL_FEATURES] = ENCODER.transform(
        engineered[CATEGORICAL_FEATURES]
    )

    # Select current transaction's 51 features
    model_input = engineered[FEATURE_COLUMNS].iloc[[-1]]

    model_input = model_input.replace(
        [np.inf, -np.inf], np.nan
    ).fillna(0)

    return model_input


# =====================================================
# HOME ROUTE
# =====================================================

@app.route("/", methods=["GET"])
def home():

    return jsonify({

        "status": "success",
        "project": "FraudGuard AI",
        "message": "Fraud Detection API is running"

    })


# =====================================================
# MODEL INFORMATION
# =====================================================

@app.route("/model-info", methods=["GET"])
def model_info():

    return jsonify({

        "model": type(model).__name__,
        "total_features": len(FEATURE_COLUMNS),
        "threshold": THRESHOLD,

        "validation_precision": config.get("validation_precision"),
        "validation_recall": config.get("validation_recall"),

        "test_precision": config.get("final_test_precision"),
        "test_recall": config.get("final_test_recall"),
        "test_f1": config.get("final_test_f1"),
        "test_pr_auc": config.get("final_test_pr_auc"),
        "test_roc_auc": config.get("final_test_roc_auc")

    })


# =====================================================
# TRANSACTION PREDICTION API
# =====================================================

@app.route("/predict", methods=["POST"])
def predict():

    try:

        # 1. Receive JSON data
        data = request.get_json(silent=True)

        if not isinstance(data, dict):

            return jsonify({

                "status": "invalid_input",
                "message": "Valid JSON data is required.",
                "errors": [
                    "Request body must be a JSON object."
                ]

            }), 422

        # 2. Validate all user inputs
        validation_errors = validate_transaction(data)

        if validation_errors:

            return jsonify({

                "status": "invalid_input",
                "message": "Transaction contains invalid information.",
                "errors": validation_errors

            }), 422

        # 3. Prepare transaction data
        customer_id = str(data["customer_id"]).strip()

        transaction_dt = pd.to_datetime(
            data["transaction_datetime"]
        )

        transaction_datetime = transaction_dt.strftime(
            "%Y-%m-%d %H:%M:%S"
        )

        current_transaction = {

            "customer_id": customer_id,

            "transaction_datetime": transaction_datetime,

            "amount": float(data["amount"]),

            "category": str(data["category"]).strip().lower(),

            "gender": str(data["gender"]).strip().upper(),

            "state": str(data["state"]).strip().upper(),

            "merchant": str(data["merchant"]).strip(),

            "job": str(data["job"]).strip(),

            "city": str(data["city"]).strip(),

            "city_pop": int(float(data["city_pop"])),

            "lat": float(data["lat"]),

            "longitude": float(data["longitude"]),

            "merch_lat": float(data["merch_lat"]),

            "merch_long": float(data["merch_long"]),

            "dob": str(data["dob"]).strip(),

            "unix_time": int(transaction_dt.timestamp()),

            "trans_num": uuid.uuid4().hex

        }

        # 4. Build model input
        model_input = build_model_input(
            customer_id,
            current_transaction
        )

        # 5. Validate generated features
        if model_input.empty:

            return jsonify({

                "status": "invalid_input",
                "message": "Unable to generate model features.",
                "errors": ["Model input is empty."]

            }), 422

        if not np.isfinite(
            model_input.to_numpy(dtype=float)
        ).all():

            return jsonify({

                "status": "invalid_input",
                "message": "Invalid model features generated.",
                "errors": [
                    "Please check the transaction information."
                ]

            }), 422

        # 6. CatBoost prediction
        fraud_probability = float(
            model.predict_proba(model_input)[0][1]
        )

        if not np.isfinite(fraud_probability):

            raise ValueError(
                "Model returned an invalid probability."
            )

        prediction = int(
            fraud_probability >= THRESHOLD
        )

        result = (
            "FRAUD"
            if prediction == 1
            else "LEGITIMATE"
        )

        # 7. Save valid transaction
        save_data = current_transaction.copy()

        save_data["prediction"] = prediction

        save_data["fraud_probability"] = fraud_probability

        save_transaction(save_data)

        # 8. Return prediction result
        return jsonify({

            "status": "success",

            "customer_id": customer_id,

            "prediction": result,

            "fraud_probability": round(
                fraud_probability, 6
            ),

            "fraud_percentage": round(
                fraud_probability * 100, 2
            ),

            "threshold": THRESHOLD,

            "model": type(model).__name__,

            "features_used": len(FEATURE_COLUMNS),

            "transaction_id": current_transaction["trans_num"]

        })

    # 9. Handle invalid input errors
    except (ValueError, TypeError, OverflowError) as error:

        return jsonify({

            "status": "invalid_input",

            "message": "Invalid transaction information.",

            "errors": [str(error)]

        }), 422

    # 10. Handle unexpected server errors
    except Exception:

        app.logger.exception("Prediction failed")

        return jsonify({

            "status": "error",

            "message": "Prediction could not be completed."

        }), 500


# =====================================================
# TRANSACTION HISTORY API
# =====================================================

@app.route("/transactions", methods=["GET"])
def get_transactions():

    try:

        conn = get_db_connection()

        rows = conn.execute("""

            SELECT customer_id, amount, prediction,
                   fraud_probability, created_at

            FROM transactions

            ORDER BY id DESC

            LIMIT 100

        """).fetchall()

        conn.close()

        return jsonify({

            "status": "success",

            "total": len(rows),

            "transactions": [dict(row) for row in rows]

        })

    except Exception:

        app.logger.exception("Transaction history error")

        return jsonify({

            "status": "error",

            "message": "Could not load transaction history."

        }), 500


# =====================================================
# RUN SERVER
# =====================================================

if __name__ == "__main__":

    app.run(

        host="127.0.0.1",
        port=5000,
        debug=True

    )
