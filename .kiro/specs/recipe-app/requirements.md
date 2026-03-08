**Requirements: Recipe App**

**Introduction**
The application is a web-based recipe management system designed for personal use. It allows the user to browse a list of all recipes, view detailed instructions and ingredients for specific recipes, and add new recipes to their collection. The system tracks master data for ingredients (categorized as protein, vegetable, or seasoning) and measurement units. The application is built using Laravel 12 for the backend, Passport for authentication, and Blade templates styled with Bootstrap for the frontend. Access is restricted to a single authenticated user via a login form without self-registration capabilities.

**Requirements**

**Requirement 1**
**User Story:** As a user, I want to log in to the application via a form, so that I can securely access my personal recipe collection.

**Acceptance Criteria**
1. IF the user navigates to the application, THEN the system SHALL display a login form demanding email and password.
2. WHEN the user submits valid login credentials, THEN the system SHALL authenticate the user via Passport and redirect them to the homepage.
3. WHEN the user submits invalid login credentials, THEN the system SHALL display an error message and keep the user on the login page.
4. WHERE the user is unauthenticated, IF they attempt to access any internal page, THEN the system SHALL redirect them to the login form.

**Requirement 2**
**User Story:** As a logged-in user, I want to view a homepage with a list of all recipes, so that I can quickly browse my available meal options.

**Acceptance Criteria**
1. WHEN the user accesses the homepage, THEN the system SHALL display a list or grid of all saved recipes.
2. IF there are no recipes saved in the system, THEN the homepage SHALL display a friendly message indicating that the recipe list is empty.
3. WHERE recipes are displayed on the homepage, THEN the system SHALL show the recipe title and a brief description for each item.

**Requirement 3**
**User Story:** As a logged-in user, I want to create a new recipe, so that I can expand my personal recipe collection.

**Acceptance Criteria**
1. WHEN the user navigates to the "Create Recipe" page, THEN the system SHALL display a form containing fields for Title, Description, Ingredients, and Cooking Steps.
2. WHEN the user submits the form with all required fields filled correctly, THEN the system SHALL save the new recipe and redirect the user to the recipe detail page.
3. IF the user submits the form with missing required fields (Title, Ingredients, or Cooking steps), THEN the system SHALL display validation error messages and highlight the missing fields.
4. WHILE adding ingredients to the recipe, the system SHALL allow the user to select from existing master data ingredients and specify the quantity and unit.

**Requirement 4**
**User Story:** As a logged-in user, I want to view the details of a specific recipe, so that I can prepare and cook the meal.

**Acceptance Criteria**
1. WHEN the user clicks on a specific recipe from the homepage, THEN the system SHALL navigate to the Recipe Detail page.
2. WHERE the user is on the Recipe Detail page, THEN the system SHALL display the recipe's Title, Description, a detailed list of Ingredients (with quantities and units), and the ordered Cooking steps.
3. IF the requested recipe does not exist, THEN the system SHALL display a "404 Not Found" error page.

**Requirement 5**
**User Story:** As a logged-in user, I want to manage master data for ingredients, so that I can maintain consistency in my ingredient selections across all my recipes.

**Acceptance Criteria**
1. WHEN the user accesses the Ingredient Master Data section, THEN the system SHALL display a list of all known ingredients.
2. WHEN the user creates a new ingredient, THEN the system SHALL require a name and a type categorized strictly as either "protein", "vegetable", or "seasoning".
3. IF the user attempts to save an ingredient without specifying one of the three valid types, THEN the system SHALL reject the submission and display a validation error.

**Requirement 6**
**User Story:** As a logged-in user, I want to manage master data for measurement units, so that I can accurately define ingredient quantities in my recipes.

**Acceptance Criteria**
1. WHEN the user accesses the Units Master Data section, THEN the system SHALL display a list of all defined measurement units (e.g., grams, cups, tablespoons).
2. WHEN the user adds a new unit, THEN the system SHALL save it to the database for future use when creating recipes.
3. IF the user tries to create a duplicate unit name, THEN the system SHALL show an error preventing duplication.
