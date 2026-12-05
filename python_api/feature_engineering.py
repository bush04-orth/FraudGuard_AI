
import numpy as np
import pandas as pd
 
def haversine_np(lat1, lon1, lat2, lon2):
    """Calculate geographical distance in kilometers."""
    R = 6371.0

    lat1_rad = np.radians(lat1)
    lon1_rad = np.radians(lon1)
    lat2_rad = np.radians(lat2)
    lon2_rad = np.radians(lon2)

    dlat = lat2_rad - lat1_rad
    dlon = lon2_rad - lon1_rad

    a = (
        np.sin(dlat / 2.0) ** 2
        + np.cos(lat1_rad) * np.cos(lat2_rad)
        * np.sin(dlon / 2.0) ** 2
    )

    c = 2.0 * np.arcsin(np.sqrt(np.clip(a, 0.0, 1.0)))
    return R * c

def engineer_features(df_input):
    """Create FraudGuard AI's 48 engineered numeric features."""

    df = df_input.copy()

    required = [
        "trans_date_trans_time", "amt", "dob", "city_pop",
        "lat", "long", "merch_lat", "merch_long",
        "cc_num", "unix_time", "trans_num", "category"
    ]

    missing = [col for col in required if col not in df.columns]
    if missing:
        raise ValueError(f"Missing input columns: {missing}")

    df["trans_dt"] = pd.to_datetime(
        df["trans_date_trans_time"], errors="coerce"
    )

    if df["trans_dt"].isna().any():
        raise ValueError("Invalid transaction date/time.")

    df = df.sort_values(
        ["unix_time", "trans_num"]
    ).reset_index(drop=True)

    df["amt_clean"] = pd.to_numeric(
        df["amt"], errors="coerce"
    ).fillna(0).clip(lower=0)

    df["log_amt"] = np.log1p(df["amt_clean"])

    df["hour"] = df["trans_dt"].dt.hour
    df["day_of_week"] = df["trans_dt"].dt.dayofweek
    df["day_of_month"] = df["trans_dt"].dt.day
    df["month"] = df["trans_dt"].dt.month

    df["hour_sin"] = np.sin(2 * np.pi * df["hour"] / 24.0)
    df["hour_cos"] = np.cos(2 * np.pi * df["hour"] / 24.0)
    df["dow_sin"] = np.sin(2 * np.pi * df["day_of_week"] / 7.0)
    df["dow_cos"] = np.cos(2 * np.pi * df["day_of_week"] / 7.0)

    df["is_weekend"] = (df["day_of_week"] >= 5).astype(int)
    df["is_night"] = (
        (df["hour"] >= 22) | (df["hour"] <= 5)
    ).astype(int)

    dob_dt = pd.to_datetime(df["dob"], errors="coerce")
    df["customer_age"] = (
        (df["trans_dt"] - dob_dt).dt.days / 365.25
    ).fillna(40.0).clip(18.0, 100.0)

    df["log_city_pop"] = np.log1p(
        pd.to_numeric(df["city_pop"], errors="coerce")
        .fillna(0).clip(lower=0)
    )

    df["cust_merch_dist_km"] = haversine_np(
        df["lat"].to_numpy(), df["long"].to_numpy(),
        df["merch_lat"].to_numpy(), df["merch_long"].to_numpy()
    )

    df["log_cust_merch_dist"] = np.log1p(
        df["cust_merch_dist_km"]
    )

    df["lat_diff"] = np.abs(df["lat"] - df["merch_lat"])
    df["long_diff"] = np.abs(df["long"] - df["merch_long"])

    df = df.sort_values(
        ["cc_num", "unix_time", "trans_num"]
    ).reset_index(drop=True)

    grp = df.groupby("cc_num", sort=False)

    prev_unix = grp["unix_time"].shift(1)
    prev_merch_lat = grp["merch_lat"].shift(1)
    prev_merch_long = grp["merch_long"].shift(1)
    prev_amt = grp["amt_clean"].shift(1)

    df["time_since_last_txn_sec"] = (
        df["unix_time"] - prev_unix
    ).fillna(-1.0)

    df["is_first_txn"] = prev_unix.isna().astype(int)

    prev_dist = haversine_np(
        prev_merch_lat.to_numpy(),
        prev_merch_long.to_numpy(),
        df["merch_lat"].to_numpy(),
        df["merch_long"].to_numpy()
    )

    df["prev_merch_dist_km"] = pd.Series(
        prev_dist, index=df.index
    ).fillna(0.0)

    safe_hours = (
        np.maximum(df["time_since_last_txn_sec"], 60.0) / 3600.0
    )

    df["travel_speed_kmh"] = np.where(
        df["is_first_txn"] == 1,
        0.0,
        np.clip(
            df["prev_merch_dist_km"] / safe_hours,
            0.0, 2000.0
        )
    )

    df["amt_diff_from_prev"] = (
        df["amt_clean"] - prev_amt
    ).fillna(0.0)

    cum_count = grp.cumcount()
    cum_amt_sum = grp["amt_clean"].cumsum() - df["amt_clean"]

    amt_sq = df["amt_clean"] ** 2
    cum_amt_sq_sum = (
        amt_sq.groupby(df["cc_num"]).cumsum() - amt_sq
    )

    df["cust_hist_txn_count"] = cum_count

    df["cust_hist_avg_amt"] = np.where(
        cum_count > 0,
        cum_amt_sum / np.maximum(cum_count, 1),
        df["amt_clean"]
    )

    hist_var = np.where(
        cum_count > 1,
        (
            cum_amt_sq_sum
            - (cum_amt_sum ** 2) / np.maximum(cum_count, 1)
        ) / np.maximum(cum_count - 1, 1),
        0.0
    )

    df["cust_hist_std_amt"] = np.sqrt(
        np.maximum(hist_var, 0.0)
    )

    df["amt_to_hist_avg_ratio"] = (
        df["amt_clean"] / (df["cust_hist_avg_amt"] + 1.0)
    )

    df["amt_hist_zscore"] = np.where(
        cum_count > 1,
        (
            df["amt_clean"] - df["cust_hist_avg_amt"]
        ) / (df["cust_hist_std_amt"] + 1.0),
        0.0
    )

    cat_grp = df.groupby(["cc_num", "category"], sort=False)
    cat_cum_count = cat_grp.cumcount()
    cat_cum_amt = (
        cat_grp["amt_clean"].cumsum() - df["amt_clean"]
    )

    df["cust_cat_hist_count"] = cat_cum_count

    df["cust_cat_hist_avg_amt"] = np.where(
        cat_cum_count > 0,
        cat_cum_amt / np.maximum(cat_cum_count, 1),
        df["cust_hist_avg_amt"]
    )

    df["amt_to_cat_avg_ratio"] = (
        df["amt_clean"] / (df["cust_cat_hist_avg_amt"] + 1.0)
    )

    df["is_new_category_for_cust"] = (
        cat_cum_count == 0
    ).astype(int)

    df = df.sort_values(
        ["cc_num", "trans_dt", "unix_time", "trans_num"]
    ).reset_index(drop=True)

    for window in ["1h", "24h", "7d"]:
        count_values = np.zeros(len(df), dtype=float)
        sum_values = np.zeros(len(df), dtype=float)

        for _, group in df.groupby("cc_num", sort=False):
            rolling_data = group.set_index("trans_dt")["amt_clean"]

            rolling_count = rolling_data.rolling(
                window, closed="left"
            ).count()

            rolling_sum = rolling_data.rolling(
                window, closed="left"
            ).sum()

            count_values[group.index] = (
                rolling_count.fillna(0).to_numpy()
            )
            sum_values[group.index] = (
                rolling_sum.fillna(0).to_numpy()
            )

        df[f"txn_count_{window}"] = count_values
        df[f"txn_amt_sum_{window}"] = sum_values
        df[f"txn_amt_avg_{window}"] = np.where(
            count_values > 0,
            sum_values / np.maximum(count_values, 1.0),
            0.0
        )

    df["amt_to_24h_avg_ratio"] = np.where(
        df["txn_count_24h"] > 0,
        df["amt_clean"] / (df["txn_amt_avg_24h"] + 1.0),
        1.0
    )

    df = df.sort_values(
        ["unix_time", "trans_num"]
    ).reset_index(drop=True)

    return df
