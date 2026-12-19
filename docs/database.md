# Database Kedai Iteng

## Ringkasan

Database MySQL menggunakan Laravel migrations, foreign key, index pencarian, enum status, decimal untuk uang, dan soft delete pada data operasional yang perlu dipertahankan.

## ERD

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "mengelola"
    TABLES ||--o{ ORDERS : "memiliki"
    CATEGORIES ||--o{ PRODUCTS : "mengelompokkan"
    ORDERS ||--|{ ORDER_ITEMS : "berisi"
    PRODUCTS o|--o{ ORDER_ITEMS : "direferensikan"
    ORDERS ||--o{ PAYMENTS : "memiliki"
    PAYMENTS ||--o{ PAYMENT_NOTIFICATIONS : "mencatat"

    USERS {
        bigint id PK
        enum role
        enum status
        timestamp deleted_at
    }
    CATEGORIES {
        bigint id PK
        string slug UK
        boolean is_active
        timestamp deleted_at
    }
    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string slug UK
        decimal price
        boolean is_available
        timestamp deleted_at
    }
    TABLES {
        bigint id PK
        string table_number UK
        string qr_token UK
        boolean is_active
        timestamp deleted_at
    }
    ORDERS {
        bigint id PK
        string order_number UK
        bigint user_id FK
        bigint table_id FK
        decimal subtotal
        decimal discount
        decimal total
        enum status
        enum payment_status
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name
        decimal unit_price
        int quantity
        decimal subtotal
    }
    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string gateway
        string gateway_transaction_id
        enum method
        decimal amount
        enum status
        json raw_response
    }
    PAYMENT_NOTIFICATIONS {
        bigint id PK
        string notification_id UK
        bigint payment_id FK
        string transaction_reference
        enum status
        json payload
    }
    SETTINGS {
        bigint id PK
        string key UK
        json value
    }
```

## Relasi dan aturan delete

- `users` ke `orders`: `SET NULL`. User yang dihapus tidak menghilangkan histori pesanan.
- `tables` ke `orders`: `RESTRICT`. Meja dengan pesanan tidak boleh dihapus secara fisik.
- `categories` ke `products`: `RESTRICT`.
- `orders` ke `order_items`: `CASCADE`.
- `products` ke `order_items`: `SET NULL`. Snapshot nama dan harga tetap tersedia pada item.
- `orders` ke `payments`: `CASCADE`.
- `payments` ke `payment_notifications`: `SET NULL`.

`users`, `categories`, `products`, dan `tables` menggunakan soft delete. `orders`, `order_items`, `payments`, dan `payment_notifications` tetap sebagai histori audit dan tidak menggunakan soft delete.

## Status

### User

- Role: `admin`, `cashier`
- Status: `active`, `inactive`

### Order

- Status: `pending`, `confirmed`, `preparing`, `ready`, `completed`, `cancelled`
- Payment status: `unpaid`, `pending`, `paid`, `failed`, `refunded`

### Payment

- Method: `qris`, `cash`, `card`, `bank_transfer`, `other`
- Status: `pending`, `paid`, `failed`, `refunded`, `cancelled`

### Payment notification

- Status: `received`, `processed`, `ignored`, `failed`

## Integritas transaksi

- Nomor pesanan dan QR token memiliki unique constraint.
- `order_items` menyimpan `product_name` dan `unit_price` sebagai snapshot.
- `OrderService` memakai database transaction, row locking, dan harga produk dari database.
- Subtotal dihitung di backend, bukan dari data nominal yang dikirim pelanggan.
- `payments.raw_response` dan `payment_notifications.payload` menyimpan JSON untuk audit. Data sensitif kartu tidak disimpan.
- `settings` menggunakan key-value JSON untuk nama kedai, logo, kontak, dan konfigurasi aplikasi.

## Seeder

`DatabaseSeeder` menyiapkan:

- akun admin dummy;
- akun kasir dummy;
- kategori makanan, minuman, dan dessert;
- produk contoh;
- meja contoh;
- setting kedai.

Seeder dummy ditolak saat environment `production`.
