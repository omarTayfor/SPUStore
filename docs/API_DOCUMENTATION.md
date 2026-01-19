# API Documentation - Admin Panel System

## 📋 Table of Contents

1. [Introduction](#introduction)
2. [Authentication](#authentication)
3. [Order Management APIs](#order-management-apis)
4. [Customer Management APIs](#customer-management-apis)
5. [Product Management APIs](#product-management-apis)
6. [Coupon Management APIs](#coupon-management-apis)
7. [Payment Methods APIs](#payment-methods-apis)
8. [Shipping Methods APIs](#shipping-methods-apis)
9. [Reports APIs](#reports-apis)
10. [Settings APIs](#settings-apis)
11. [Activity Logs APIs](#activity-logs-apis)
12. [Error Handling](#error-handling)
13. [Rate Limiting](#rate-limiting)

---

## 1. Introduction {#introduction}

This document provides comprehensive documentation for all APIs and services developed for the Admin Panel System of the Used Auto Parts Store.

### Base URL
```
https://yourstore.com/api/admin
```

### API Version
```
v1
```

### Content Type
```
application/json
```

---

## 2. Authentication {#authentication}

All admin API endpoints require authentication using Laravel Sanctum tokens.

### Login
```http
POST /api/admin/login
```

**Request Body:**
```json
{
    "email": "admin@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@example.com",
            "is_admin": true
        },
        "token": "1|abc123def456..."
    }
}
```

### Logout
```http
POST /api/admin/logout
```

**Headers:**
```
Authorization: Bearer {token}
```

---

## 3. Order Management APIs {#order-management-apis}

### Get Orders List
```http
GET /api/admin/orders
```

**Query Parameters:**
- `page` (int): Page number (default: 1)
- `per_page` (int): Items per page (default: 20)
- `status` (string): Filter by status
- `search` (string): Search by order number or customer name
- `date_from` (date): Filter from date
- `date_to` (date): Filter to date

**Response:**
```json
{
    "success": true,
    "data": {
        "orders": [
            {
                "id": 1,
                "order_number": "ORD-001",
                "user_id": 2,
                "status": "pending",
                "total_amount": 150.00,
                "created_at": "2025-07-20T10:00:00Z",
                "customer": {
                    "name": "John Doe",
                    "email": "john@example.com"
                }
            }
        ],
        "pagination": {
            "current_page": 1,
            "total_pages": 5,
            "total_items": 100
        }
    }
}
```

### Get Order Details
```http
GET /api/admin/orders/{id}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "order": {
            "id": 1,
            "order_number": "ORD-001",
            "status": "pending",
            "subtotal": 140.00,
            "shipping_amount": 10.00,
            "tax_amount": 7.00,
            "discount_amount": 7.00,
            "total_amount": 150.00,
            "customer": {
                "name": "John Doe",
                "email": "john@example.com",
                "phone": "+1234567890"
            },
            "items": [
                {
                    "product_name": "Brake Pads",
                    "quantity": 2,
                    "price": 70.00,
                    "total": 140.00
                }
            ],
            "shipping_method": {
                "name": "Standard Shipping",
                "cost": 10.00
            },
            "coupon": {
                "code": "SAVE5",
                "discount": 7.00
            }
        }
    }
}
```

### Update Order Status
```http
PATCH /api/admin/orders/{id}/status
```

**Request Body:**
```json
{
    "status": "processing"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Order status updated successfully",
    "data": {
        "order": {
            "id": 1,
            "status": "processing",
            "updated_at": "2025-07-20T11:00:00Z"
        }
    }
}
```

### Generate Invoice
```http
GET /api/admin/orders/{id}/invoice
```

**Response:** PDF file download

---

## 4. Customer Management APIs {#customer-management-apis}

### Get Customers List
```http
GET /api/admin/customers
```

**Query Parameters:**
- `page` (int): Page number
- `search` (string): Search by name or email
- `city` (string): Filter by city
- `status` (string): active, blocked

**Response:**
```json
{
    "success": true,
    "data": {
        "customers": [
            {
                "id": 2,
                "name": "John Doe",
                "email": "john@example.com",
                "phone": "+1234567890",
                "city": "New York",
                "is_blocked": false,
                "total_orders": 5,
                "total_spent": 750.00,
                "last_order_date": "2025-07-15T14:30:00Z"
            }
        ]
    }
}
```

### Get Customer Details
```http
GET /api/admin/customers/{id}
```

### Toggle Customer Status
```http
PATCH /api/admin/customers/{id}/toggle-status
```

**Response:**
```json
{
    "success": true,
    "message": "Customer status updated successfully",
    "data": {
        "customer": {
            "id": 2,
            "is_blocked": true
        }
    }
}
```

---

## 5. Product Management APIs {#product-management-apis}

### Get Products List
```http
GET /api/admin/products
```

### Create Product
```http
POST /api/admin/products
```

**Request Body:**
```json
{
    "name": "Brake Pads Set",
    "description": "High quality brake pads for Toyota Camry",
    "price": 75.00,
    "stock_quantity": 50,
    "category_id": 1,
    "brand_id": 2,
    "is_active": true
}
```

### Update Product
```http
PUT /api/admin/products/{id}
```

### Delete Product
```http
DELETE /api/admin/products/{id}
```

---

## 6. Coupon Management APIs {#coupon-management-apis}

### Get Coupons List
```http
GET /api/admin/coupons
```

### Create Coupon
```http
POST /api/admin/coupons
```

**Request Body:**
```json
{
    "code": "SAVE20",
    "type": "percentage",
    "value": 20.00,
    "minimum_amount": 100.00,
    "usage_limit": 50,
    "starts_at": "2025-07-20T00:00:00Z",
    "expires_at": "2025-08-20T23:59:59Z",
    "is_active": true
}
```

### Validate Coupon
```http
POST /api/admin/coupons/validate
```

**Request Body:**
```json
{
    "code": "SAVE20",
    "order_amount": 150.00
}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "valid": true,
        "discount_amount": 30.00,
        "coupon": {
            "id": 1,
            "code": "SAVE20",
            "type": "percentage",
            "value": 20.00
        }
    }
}
```

### Get Coupon Statistics
```http
GET /api/admin/coupons/{id}/statistics
```

---

## 7. Payment Methods APIs {#payment-methods-apis}

### Get Payment Methods
```http
GET /api/admin/payment-methods
```

### Create Payment Method
```http
POST /api/admin/payment-methods
```

**Request Body:**
```json
{
    "name": "Credit Card",
    "type": "gateway",
    "config": {
        "gateway": "stripe",
        "public_key": "pk_test_...",
        "secret_key": "sk_test_..."
    },
    "is_active": true
}
```

### Update Payment Method
```http
PUT /api/admin/payment-methods/{id}
```

---

## 8. Shipping Methods APIs {#shipping-methods-apis}

### Get Shipping Methods
```http
GET /api/admin/shipping-methods
```

### Create Shipping Method
```http
POST /api/admin/shipping-methods
```

**Request Body:**
```json
{
    "name": "Express Shipping",
    "cost": 15.00,
    "estimated_days": 2,
    "zones": ["New York", "California", "Texas"],
    "is_active": true
}
```

### Calculate Shipping Cost
```http
POST /api/admin/shipping/calculate
```

**Request Body:**
```json
{
    "shipping_method_id": 1,
    "destination": "New York",
    "weight": 2.5
}
```

---

## 9. Reports APIs {#reports-apis}

### Get Dashboard Statistics
```http
GET /api/admin/reports/dashboard
```

**Response:**
```json
{
    "success": true,
    "data": {
        "total_orders": 150,
        "completed_orders": 120,
        "pending_orders": 30,
        "total_customers": 75,
        "total_products": 200,
        "total_revenue": 15000.00,
        "monthly_sales": {
            "2025-06": 5000.00,
            "2025-07": 7500.00
        }
    }
}
```

### Get Sales Report
```http
GET /api/admin/reports/sales
```

**Query Parameters:**
- `period` (string): daily, weekly, monthly, custom
- `date_from` (date): Start date for custom period
- `date_to` (date): End date for custom period

### Get Top Selling Products
```http
GET /api/admin/reports/products/top-selling
```

### Get Top Customers
```http
GET /api/admin/reports/customers/top-customers
```

### Export Report
```http
GET /api/admin/reports/{type}/export
```

**Query Parameters:**
- `format` (string): pdf, excel, csv

---

## 10. Settings APIs {#settings-apis}

### Get All Settings
```http
GET /api/admin/settings
```

**Response:**
```json
{
    "success": true,
    "data": {
        "settings": {
            "site_name": "Auto Parts Store",
            "site_description": "Best used auto parts",
            "currency": "USD",
            "contact_email": "contact@store.com",
            "contact_phone": "+1234567890"
        }
    }
}
```

### Update Settings
```http
POST /api/admin/settings
```

**Request Body:**
```json
{
    "site_name": "Updated Store Name",
    "currency": "EUR",
    "contact_email": "new@store.com"
}
```

### Upload Logo
```http
POST /api/admin/settings/logo
```

**Request:** Multipart form data with `logo` file

---

## 11. Activity Logs APIs {#activity-logs-apis}

### Get Activity Logs
```http
GET /api/admin/activity-logs
```

**Query Parameters:**
- `user_id` (int): Filter by user
- `action` (string): Filter by action type
- `model_type` (string): Filter by model
- `date_from` (date): Start date
- `date_to` (date): End date

**Response:**
```json
{
    "success": true,
    "data": {
        "logs": [
            {
                "id": 1,
                "user_id": 1,
                "action": "order_status_updated",
                "model_type": "Order",
                "model_id": 5,
                "details": {
                    "old_status": "pending",
                    "new_status": "processing"
                },
                "created_at": "2025-07-20T10:30:00Z",
                "user": {
                    "name": "Admin User"
                }
            }
        ]
    }
}
```

---

## 12. Error Handling {#error-handling}

### Standard Error Response
```json
{
    "success": false,
    "message": "Error description",
    "errors": {
        "field_name": ["Validation error message"]
    },
    "code": "ERROR_CODE"
}
```

### HTTP Status Codes
- `200` - Success
- `201` - Created
- `400` - Bad Request
- `401` - Unauthorized
- `403` - Forbidden
- `404` - Not Found
- `422` - Validation Error
- `429` - Too Many Requests
- `500` - Internal Server Error

### Common Error Codes
- `UNAUTHORIZED` - Invalid or missing authentication token
- `FORBIDDEN` - Insufficient permissions
- `VALIDATION_ERROR` - Request validation failed
- `NOT_FOUND` - Resource not found
- `RATE_LIMIT_EXCEEDED` - Too many requests

---

## 13. Rate Limiting {#rate-limiting}

### Limits
- **General API calls**: 1000 requests per hour
- **Authentication**: 5 attempts per minute
- **Report generation**: 10 requests per hour
- **File uploads**: 20 requests per hour

### Headers
Rate limit information is included in response headers:
```
X-RateLimit-Limit: 1000
X-RateLimit-Remaining: 999
X-RateLimit-Reset: 1642694400
```

---

## 📝 Service Classes Documentation

### ReportService

**Location**: `app/Services/ReportService.php`

#### Methods:

##### `getSalesReport($startDate, $endDate)`
Generates sales report for specified date range.

**Parameters:**
- `$startDate` (Carbon): Start date
- `$endDate` (Carbon): End date

**Returns:** Array with sales statistics

##### `getTopSellingProducts($limit = 10)`
Gets top selling products.

**Parameters:**
- `$limit` (int): Number of products to return

**Returns:** Collection of products with sales data

##### `getDashboardStats()`
Gets dashboard statistics.

**Returns:** Array with dashboard metrics

---

### CouponService

**Location**: `app/Services/CouponService.php`

#### Methods:

##### `validateCoupon($code, $orderAmount)`
Validates coupon code and order amount.

**Parameters:**
- `$code` (string): Coupon code
- `$orderAmount` (float): Order total amount

**Returns:** Array with validation result

##### `applyCoupon($order, $couponCode)`
Applies coupon to order.

**Parameters:**
- `$order` (Order): Order instance
- `$couponCode` (string): Coupon code

**Returns:** Boolean success status

---

### ActivityLogService

**Location**: `app/Services/ActivityLogService.php`

#### Methods:

##### `log($user, $action, $model = null, $details = [])`
Logs admin activity.

**Parameters:**
- `$user` (User): User performing action
- `$action` (string): Action type
- `$model` (Model): Related model (optional)
- `$details` (array): Additional details

**Returns:** ActivityLog instance

---

## 🔧 Usage Examples

### JavaScript/Axios Example
```javascript
// Login
const loginResponse = await axios.post('/api/admin/login', {
    email: 'admin@example.com',
    password: 'password'
});

const token = loginResponse.data.data.token;

// Set default authorization header
axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

// Get orders
const ordersResponse = await axios.get('/api/admin/orders', {
    params: {
        status: 'pending',
        page: 1
    }
});

// Update order status
await axios.patch(`/api/admin/orders/${orderId}/status`, {
    status: 'processing'
});
```

### PHP/Guzzle Example
```php
use GuzzleHttp\Client;

$client = new Client(['base_uri' => 'https://yourstore.com/api/admin/']);

// Login
$response = $client->post('login', [
    'json' => [
        'email' => 'admin@example.com',
        'password' => 'password'
    ]
]);

$token = json_decode($response->getBody())->data->token;

// Get customers
$response = $client->get('customers', [
    'headers' => ['Authorization' => "Bearer {$token}"],
    'query' => ['page' => 1, 'search' => 'john']
]);
```

---

**Documentation Version**: 1.0  
**Last Updated**: 2025-07-20  
**Prepared by**: Development Team