# WEB3 Prelim: Group Portfolio

## Members and modules
| Member | Modules |
| --- | --- |
| Dannylyn C. Soberano | Classes, Projects page, Contact page |
| Gilbert A. Panganiban | Layout and design, Home and About, School page, Developer Info |

## Install and run
Needs PHP 8.2 or newer with `intl` and `mbstring`.

1. Clone the repository and open the folder.
2. Copy `env` to `.env`, then set `CI_ENVIRONMENT = development`, `app.baseURL = 'http://localhost:8080/'` and `app.indexPage = ''`.
3. Run `php spark serve`.
4. Open http://localhost:8080/portfolio

## OOP topics
| Topic | Location |
| --- | --- |
| Classes and objects | `app/Models/MemberModel.php` line 20 |
| Encapsulation (getters and setters) | `app/Entities/Project.php` line 10 |
| Constructor | `app/Entities/Project.php` line 15 |
| Inheritance | `app/Entities/Programmer.php` line 6 |
| Abstract class | `app/Entities/Member.php` line 8 |
| Interface | `app/Interfaces/Summarizable.php` line 6 |
| Polymorphism | `app/Entities/Designer.php` line 9 |
| Composition | `app/Entities/Member.php` line 70 |
