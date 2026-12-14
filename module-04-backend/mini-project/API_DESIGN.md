# Addis Eats REST API — Specification & Design (API_DESIGN.md)

**API Base URL**: `http://localhost:8000/api/v1`  
**Protocol**: HTTP/1.1 & HTTP/2 over TLS  
**Payload Format**: JSON (`application/json`)  
**Maturity Level**: Richardson Maturity Model — Level 2 (HTTP Verbs & URI-addressable Resources with Envelope Level 3 links for pagination)

---

## 1. Resource Surface Overview

| Resource | URI Pattern | Methods | Purpose |
| :--- | :--- | :--- | :--- |
| **Health** | `/api/health`, `/api/v1/health` | `GET` | Health check and system timestamp |
| **Quote** | `/api/quote`, `/api/v1/quote` | `GET` | Calculate sample pricing quote in Santim and ETB |
| **Menu** | `/api/v1/menu` | `GET` | Filtered affordable menu options for customers |
| **Restaurants** | `/api/v1/restaurants` | `GET`, `POST` | List and register restaurants |
| **Restaurant** | `/api/v1/restaurants/{slug}` | `GET`, `PATCH`, `PUT`, `DELETE` | View, update, or remove restaurant by slug |
| **Restaurant Dishes** | `/api/v1/restaurants/{slug}/dishes` | `GET`, `POST` | Shallow nested dishes belonging to a restaurant |
| **Dishes** | `/api/v1/dishes` | `GET`, `POST` | List dishes with multi-filter and register a dish |
| **Dish** | `/api/v1/dishes/{id}` | `GET`, `PATCH`, `PUT`, `DELETE` | View, update, or remove a dish |
| **Orders** | `/api/v1/orders` | `GET`, `POST` | List order history and place a new order |
| **Order Details** | `/api/v1/orders/{id}` | `GET`, `DELETE` | Retrieve single order details or cancel order |
| **Order Status** | `/api/v1/orders/{id}/status` | `PATCH` | Transition order lifecycle state |

---

## 2. Detailed Endpoints Contract

### Health Check
- **`GET /api/health`** & **`GET /api/v1/health`**
  - **Status**: `200 OK`
  - **Response**:
    ```json
    {
      "status": "ok",
      "service": "addis-eats-api",
      "version": "v1",
      "time": "2026-11-24T06:57:00Z"
    }
    ```

### Pricing Quote
- **`GET /api/quote`**
  - **Status**: `200 OK`
  - **Purpose**: Calculates delivery fee and order total based on Addis Ababa pricing rules.

### Menu
- **`GET /api/v1/menu?area={area}&budget={santim}`**
  - **Status**: `200 OK` (`422 Unprocessable Content` if area is invalid)
  - **Query Params**:
    - `area` (required/default: `Bole`): One of `['Bole', 'Kazanchis', 'Piassa', 'Arat Kilo', 'CMC', 'Ayat']`
    - `budget` (optional integer): Maximum price in santim.

### Restaurants
- **`GET /api/v1/restaurants`**
  - **Status**: `200 OK`
  - **Query Params**:
    - `area`: Filter by delivery zone
    - `q`: Search restaurant name
    - `include=dishes`: Eagerly loads all dishes for each restaurant (avoids N+1 query)
    - `per_page`: 1 to 100 (default: 15)
- **`POST /api/v1/restaurants`**
  - **Status**: `201 Created` with `Location: /api/v1/restaurants/{slug}`
  - **Body**:
    ```json
    {
      "name": "Bait Al Mandi",
      "slug": "bait-al-mandi",
      "area": "Bole",
      "phone": "+251911889900"
    }
    ```
- **`GET /api/v1/restaurants/{slug}`**
  - **Status**: `200 OK` (`404 Not Found` if slug does not exist)
  - **Query Params**: `?include=dishes`
- **`PATCH /api/v1/restaurants/{slug}`**
  - **Status**: `200 OK` (supports partial updates)
- **`DELETE /api/v1/restaurants/{slug}`**
  - **Status**: `204 No Content`

### Dishes
- **`GET /api/v1/dishes`**
  - **Status**: `200 OK`
  - **Query Params**:
    - `area`: string filter (`Bole`, `Kazanchis`, etc.)
    - `max_price`: integer in santim (e.g. `30000` for 300 ETB)
    - `fasting`: boolean (`1` or `0`)
    - `q`: search string on dish name
    - `sort`: `price`, `-price`, `name`, `-name`, `created_at`, `-created_at`
    - `per_page`: 1 to 100 (default: 15)
- **`POST /api/v1/dishes`**
  - **Status**: `201 Created` with `Location: /api/v1/dishes/{id}`
  - **Body**:
    ```json
    {
      "name": "Special Kitfo",
      "restaurant_id": 1,
      "price": 42000,
      "is_fasting": false,
      "area": "Bole"
    }
    ```
- **`GET /api/v1/dishes/{id}`**
  - **Status**: `200 OK` (`404 Not Found` if id missing)
- **`PATCH /api/v1/dishes/{id}`**
  - **Status**: `200 OK`
- **`DELETE /api/v1/dishes/{id}`**
  - **Status**: `204 No Content`

### Orders
- **`GET /api/v1/orders`**
  - **Status**: `200 OK`
- **`POST /api/v1/orders`**
  - **Status**: `201 Created` with `Location: /api/v1/orders/{id}`
  - **Body**:
    ```json
    {
      "area": "Bole",
      "phone": "0911223344",
      "lines": [
        { "dish_id": 1, "qty": 1 },
        { "dish_id": 2, "qty": 2 }
      ]
    }
    ```
  - **Validation Constraints**:
    - `area`: Must be in registered zones.
    - `phone`: Valid Ethiopian TeleBirr mobile number.
    - `lines`: 1 to 30 lines.
    - `after()` hook: All selected dishes must come from the same area.
- **`GET /api/v1/orders/{id}`**
  - **Status**: `200 OK`
- **`PATCH /api/v1/orders/{id}/status`**
  - **Status**: `200 OK` on success, `409 Conflict` on illegal state transition
  - **Body**:
    ```json
    {
      "status": "preparing"
    }
    ```
- **`DELETE /api/v1/orders/{id}`**
  - **Status**: `204 No Content` (Cancels placed order)

---

## 3. Order Lifecycle State Transitions

```
[ Placed ] ----> [ Preparing ] ----> [ Delivered ] (Terminal)
    |
    v
[ Cancelled ] (Terminal)
```

- `placed` -> `preparing` (Allowed)
- `preparing` -> `delivered` (Allowed)
- `placed` -> `cancelled` (Allowed)
- Any other transition (e.g., `delivered` -> `cancelled`, `cancelled` -> `preparing`) throws `IllegalTransitionException` and responds with HTTP **409 Conflict**.
