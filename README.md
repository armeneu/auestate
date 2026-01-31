### Installation & Setup

Start the containers:
   ```bash
   ./vendor/bin/sail up -d
   ```
Run migrations and seed database:
   ```bash
   ./vendor/bin/sail artisan migrate --seed
   ```
Build frontend assets:
   ```bash
   ./vendor/bin/sail npm run build
   ```

### Access the Application
- Frontend: http://localhost:8080/
- API Endpoint: http://localhost:8080/api/properties/search

### Search Properties
```
GET /api/properties/search
```

**Parameters:**
- `name` (string, optional): Partial name match
- `bedrooms` (integer, optional): Exact number of bedrooms
- `bathrooms` (integer, optional): Exact number of bathrooms
- `storeys` (integer, optional): Exact number of storeys
- `garages` (integer, optional): Exact number of garages
- `price_min` (integer, optional): Minimum price
- `price_max` (integer, optional): Maximum price
