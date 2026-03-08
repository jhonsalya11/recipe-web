**Technical Design: Recipe App**

**1. Architectural Overview**
The application will utilize Laravel 12 as the core MVC framework. The frontend will be securely delivered via server-side rendered Blade templates styled with Bootstrap. For authentication, Laravel Passport will be used as the primary authentication backend, providing secure token/session management in conjunction with Laravel's session driver for web routes. The database backend will be powered by MySQL running within a Docker container, orchestrated via a `docker-compose.yml` file located in the project root.

**2. Data Flow Diagram**
```mermaid
graph TD
    A[User Browser] -->|HTTP Request| B(Laravel Web Routes)
    B -->|Middleware / Auth check| C{Passport Auth / Session}
    C -->|Unauthenticated| D[Login Blade View]
    C -->|Authenticated| E(Controllers)
    E --> F[Models]
    F --> G[(Dockerized DB)]
    G --> F
    F --> E
    E --> H[Blade Templates + Bootstrap]
    H -->|HTTP Response| A
```

**3. Component & Definitions**
*   **Models:**
    *   `User`: Standard Laravel user model (updated to include `HasApiTokens` from Passport).
    *   `Recipe`: Core model representing a meal.
    *   `IngredientMaster`: Model for standard ingredient references.
    *   `UnitMaster`: Model for standard units of measurement.
    *   `RecipeIngredient`: Pivot model for recipe ingredients, including quantity.
    *   `RecipeStep`: Model for sequential cooking instructions.

**4. Web Routes & Endpoint Definitions**

*   **Authentication**
    *   `GET /login`: Render login form.
    *   `POST /login`: Authenticate user.
    *   `POST /logout`: End session.

*   **Recipes**
    *   `GET /`: List all recipes (Homepage).
    *   `GET /recipes/create`: Render create recipe form.
    *   `POST /recipes`: Store new recipe.
    *   `GET /recipes/{recipe}`: Render recipe details.

*   **Master Data**
    *   `GET /master/ingredients`: List ingredients.
    *   `POST /master/ingredients`: Store new ingredient.
    *   `GET /master/units`: List measurement units.
    *   `POST /master/units`: Store new unit.

**5. Database Schema Changes**

```sql
-- Create recipes table
CREATE TABLE recipes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Create ingredient_masters table
CREATE TABLE ingredient_masters (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type ENUM('protein', 'vegetable', 'seasoning') NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Create unit_masters table
CREATE TABLE unit_masters (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Create recipe_ingredients table
CREATE TABLE recipe_ingredients (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipe_id BIGINT UNSIGNED NOT NULL,
    ingredient_master_id BIGINT UNSIGNED NOT NULL,
    quantity DECIMAL(8, 2) NOT NULL,
    unit_master_id BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_master_id) REFERENCES ingredient_masters(id) ON DELETE CASCADE,
    FOREIGN KEY (unit_master_id) REFERENCES unit_masters(id) ON DELETE CASCADE
);

-- Create recipe_steps table
CREATE TABLE recipe_steps (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipe_id BIGINT UNSIGNED NOT NULL,
    step_number INT NOT NULL,
    instruction TEXT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
);
```

**6. Security Considerations**
*   **Authentication:** All routes inside the app (excluding `/login`) will be protected by the `auth` middleware.
*   **CSRF Protection:** All form submissions will require Laravel's typical `@csrf` token for protection against Cross-Site Request Forgery.
*   **Input Validation:** Strict validation rules will be enforced via Laravel Form Requests, particularly validating ingredient `type` against permitted enum values and ensuring numeric `quantity` values.

**7. Test Strategy**
*   **Unit Tests:** Verify model relationships (e.g., a Recipe belongs to many IngredientMasters through RecipeIngredients) and ensure correct validation logic.
*   **Feature Tests:** End-to-end simulation of the user flow:
    *   Unauthenticated users redirecting to login.
    *   Creating a recipe with all fields and displaying it successfully.
    *   Preventing duplicate names in `unit_masters`.
    *   Creating ingredients with valid vs invalid types.
