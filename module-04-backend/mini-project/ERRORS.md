# Addis Eats API — Error Code Catalogue (ERRORS.md)

All client-facing and server errors in the Addis Eats API are returned in a uniform JSON envelope:

```json
{
  "error": {
    "code": "ERROR_CODE_STRING",
    "message": "Human readable summary of the error.",
    "details": [
      {
        "field": "affected_field_name",
        "issue": "Specific explanation of what was violated."
      }
    ]
  }
}
```

---

## Error Catalog

### 1. `VALIDATION_FAILED`
- **HTTP Status**: `422 Unprocessable Content`
- **Occurs when**: Request body or query parameters violate schema, constraints, or format rules.
- **Example**:
  ```json
  {
    "error": {
      "code": "VALIDATION_FAILED",
      "message": "The request was invalid.",
      "details": [
        {
          "field": "phone",
          "issue": "The phone field must be a valid TeleBirr Ethiopian phone number (e.g. 0911234567 or +251911234567)."
        },
        {
          "field": "lines",
          "issue": "All dishes in an order must be from restaurants in the same area. Found dishes across: Bole, Kazanchis"
        }
      ]
    }
  }
  ```

### 2. `OUTSIDE_DELIVERY_ZONE`
- **HTTP Status**: `422 Unprocessable Content`
- **Occurs when**: An order or menu query requests an area outside the configured delivery zones (`Bole`, `Kazanchis`, `Piassa`, `Arat Kilo`, `CMC`, `Ayat`).
- **Example**:
  ```json
  {
    "error": {
      "code": "OUTSIDE_DELIVERY_ZONE",
      "message": "The requested delivery area is outside the active delivery zones.",
      "details": [
        {
          "field": "area",
          "issue": "Area 'Sululta' is not a serviceable delivery zone."
        }
      ]
    }
  }
  ```

### 3. `EMPTY_ORDER`
- **HTTP Status**: `422 Unprocessable Content`
- **Occurs when**: An order is submitted with an empty items/lines array.
- **Example**:
  ```json
  {
    "error": {
      "code": "EMPTY_ORDER",
      "message": "An order must contain at least one item.",
      "details": [
        {
          "field": "lines",
          "issue": "Order must contain at least one dish line."
        }
      ]
    }
  }
  ```

### 4. `NOT_FOUND`
- **HTTP Status**: `404 Not Found`
- **Occurs when**: A specific requested resource model (`Dish`, `Restaurant`, `Order`) does not exist.
- **Example**:
  ```json
  {
    "error": {
      "code": "NOT_FOUND",
      "message": "The requested Dish does not exist."
    }
  }
  ```

### 5. `ROUTE_NOT_FOUND`
- **HTTP Status**: `404 Not Found`
- **Occurs when**: A requested URI does not match any registered API route.
- **Example**:
  ```json
  {
    "error": {
      "code": "ROUTE_NOT_FOUND",
      "message": "The requested endpoint does not exist on this server."
    }
  }
  ```

### 6. `METHOD_NOT_ALLOWED`
- **HTTP Status**: `405 Method Not Allowed`
- **Occurs when**: An unsupported HTTP verb is called on an endpoint (e.g. `POST /api/v1/orders/1`).
- **Example**:
  ```json
  {
    "error": {
      "code": "METHOD_NOT_ALLOWED",
      "message": "The HTTP method is not allowed for this endpoint."
    }
  }
  ```

### 7. `ILLEGAL_TRANSITION`
- **HTTP Status**: `409 Conflict`
- **Occurs when**: A status update attempts an invalid lifecycle transition (e.g. cancelling a delivered order).
- **Example**:
  ```json
  {
    "error": {
      "code": "ILLEGAL_TRANSITION",
      "message": "Cannot transition order status from 'delivered' to 'cancelled'."
    }
  }
  ```

### 8. `INTERNAL_SERVER_ERROR`
- **HTTP Status**: `500 Internal Server Error`
- **Occurs when**: An unexpected unhandled exception occurs on the server. In production, stack traces and internals are shielded.
- **Example**:
  ```json
  {
    "error": {
      "code": "INTERNAL_SERVER_ERROR",
      "message": "An unexpected server error occurred. Please contact support."
    }
  }
  ```
