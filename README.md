# PHP Practical 2: Future Value Calculator

## Objective
Enhance the supplied PHP Future Value Calculator by validating the interest rate and number of years, calculating the future value, formatting the results, and displaying the current date.

## Files supplied
- `index.php` – input form for investment amount, yearly interest rate, and number of years.
- `display_results.php` – receives the form data, validates it, calculates the future value, and displays the result.
- `main.css` – basic page styling.
- `tests/test_future_value.php` – automated HTTP tests.
- `.github/workflows/php-autograding.yml` – runs the tests automatically using GitHub Actions.

## Student tasks

### 1. Run the application locally
1. Install/start Apache and PHP using XAMPP.
2. Copy this project folder into `xampp/htdocs`.
3. Open `http://localhost/future-value/` (use your actual folder name).
4. Enter values and click **Calculate**.

### 2. Enhance validity checking
Open `display_results.php`.

1. Validate the yearly interest rate. It must be numeric, greater than zero, and less than or equal to 15.
   - If invalid, display exactly:
     `Rate must be greater than zero and less than or equal to 15.`
2. Validate the number of years. It must be numeric, greater than zero, and less than or equal to 50.
   - If invalid, display exactly:
     `Years must be greater than zero and less than or equal to 50.`
3. Keep the existing investment validation.

### 3. Display the current date
At the bottom of the results page, use PHP's `date()` function to display the current date in `dd/mm/yyyy` format, for example:

`This calculation was done on 23/12/2026.`

The displayed date must be generated dynamically, not hard-coded.

### 4. Test the application
Run the application in a browser and try valid and invalid values. Then push your completed files to GitHub. GitHub Actions will run the automated tests.

## Calculation
The application compounds the investment once per year:

`Future Value = Investment × (1 + Interest Rate / 100) ^ Number of Years`

For example, investment = 100, rate = 5, years = 10:

`Future Value = 100 × (1.05)^10 = $162.89` (rounded to two decimal places).

## Automated test cases

| Test | Investment | Rate | Years | Expected result |
|---|---:|---:|---:|---|
| Valid basic input | 100 | 5 | 10 | Future Value: `$162.89` |
| Zero investment | 0 | 5 | 10 | Investment must be greater than zero. |
| Non-numeric investment | abc | 5 | 10 | Investment must be a valid number. |
| Rate is zero | 100 | 0 | 10 | Rate range error |
| Rate exceeds limit | 100 | 15.1 | 10 | Rate range error |
| Years is zero | 100 | 5 | 0 | Years range error |
| Years exceeds limit | 100 | 5 | 51 | Years range error |
| Valid maximum rate and years | 100 | 15 | 50 | Valid future value is displayed |

## GitHub setup
1. Create a GitHub repository, for example `PHP_Future_Value`.
2. Upload the project files and folders. Keep the workflow at the exact path `.github/workflows/php-autograding.yml`.
3. Open the repository's **Actions** tab.
4. The workflow runs automatically when you push changes to the `main` branch. You can also run it manually using **Run workflow**.
5. Open the workflow run to see which test cases passed or failed.

## Important
GitHub Actions executes the PHP program and checks its responses. It does not host a permanent PHP website. GitHub Pages cannot run PHP. To access the live PHP application publicly, deploy it to a PHP-supported hosting service.
