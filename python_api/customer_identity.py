import hashlib


def create_customer_key(customer_id):
    if not isinstance(customer_id, str) or not customer_id.strip():
        raise ValueError("Invalid customer ID")

    hashed = hashlib.sha256(
        customer_id.strip().encode("utf-8")
    ).hexdigest()

    return int(hashed[:15], 16)
