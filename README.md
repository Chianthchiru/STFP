# Smart Trade Facilitation Platform (STFP)

A web application prototype for organizing import-export bookings, shipment information and trade-related decisions. It includes PHP booking and administration workflows and a separate Node.js/Express trade-map service.

## Features
- User signup, sign-in and OTP verification workflow.
- Shipment bookings with sender, recipient, goods and package details.
- User order views and administrative booking and user management.
- PDF invoice generation with Dompdf.
- Currency-conversion interface using exchange-rate data.
- Trade-map module with news retrieval, rule-based analysis and route-related estimates.

## Technology stack
| Layer | Technology |
| --- | --- |
| Main application | PHP, HTML, CSS, JavaScript |
| Database | MySQL / MariaDB via MySQLi |
| PDF and email libraries | Composer, Dompdf, PHPMailer |
| Trade-map service | Node.js, Express, CORS, node-fetch |
| External services | Exchange-rate and news data APIs |

## Architecture
```mermaid
flowchart LR
  A[Browser] --> B[PHP application]
  B --> C[(MySQL database)]
  B --> D[PDF invoices]
  A --> E[Express trade-map service]
  E --> F[External news services]
```

## Local setup
Install a PHP-capable web server, PHP with MySQLi, Composer and MySQL/MariaDB. Run `composer install` in the repository root. Create a local test database matching the PHP queries; a complete migration is not included. Configure credentials locally instead of committing them.

For the separate trade-map module:
```bash
cd trade-map
npm ci
```
Review external API configuration and use environment-based credentials before starting `node server.js` (port 3000).

## Repository guide
| Path | Purpose |
| --- | --- |
| index.html, features.html, solutions.html | Main web pages |
| booking.php, myOrders.php, orderDetails.php | Booking and order workflows |
| adminDashboard.php, admin-bookings.php, admin-users.php | Administration |
| invoice.php | PDF invoices |
| currency.php | Currency conversion |
| trade-map/ | Express service and map interface |

## Limitations and future work
This is a development demonstration, not a production logistics or payment platform. External estimates depend on data availability and are not verified shipping routes. Database setup, payment workflow, authorization and configuration need further validation. Do not use real customer data or commit credentials. Future work includes advanced tracking, predictive trade analytics and additional service integrations.

## Contributors
See the repository contribution history for attribution.

Repository maintainer: [Chiranth D E](https://github.com/Chianthchiru) | [LinkedIn](https://www.linkedin.com/in/chiranthde)
