# PHP Payment Traffic Split

![Simulation page showing how 100 payments are split between gateways](docs/images/overview.png)

The Payment Traffic Split System is a simple PHP application written in pure PHP (without any PHP framework), offering the ability to route transactions between several payment gateways and change the traffic split algorithm easily.

The application focuses on remaining easy to maintain and test, using the fundamentals of DDD (Domain-Driven Design), TDD (Test-Driven Development), design patterns, and principles of good programming and clean code.

The traffic distribution (split) algorithm is injected through the constructor and wired up in a simple Dependency Injection Container, allowing implementations to be easily swapped. Currently, 2 algorithms have been implemented:
* **Weighted Strategy** - Algorithm that distributes traffic according to weights assigned to specific gateways.
  ![Weighted strategy: gateways weighted 75%, 10% and 15%](docs/images/weighted.png)

* **Least Loaded Strategy** - Algorithm that distributes traffic according to the current load of the gateways, so that traffic is routed to gateways that currently do not have a high load.
  ![Least loaded strategy: Gateway 1 starts with a load of 50 and receives no payments](docs/images/least-loaded.png)

## Architecture and Project Structure

The application has a simple architecture based on DDD fundamentals. I didn't want to “over-develop" the architecture, so I tried to keep everything as simple as possible. The outline of the application architecture is presented in the following diagram:

![architecture_diagram](https://github.com/user-attachments/assets/b164acf6-a6d4-4448-bd7f-178a50cb0c4f)

The application has a rather typical structure:
* `/docs` folder contains images used in this README.
* `/public` folder is the entry point for the application via web (HTTP).
* `/src` folder contains all the logic, including the domain, application, infrastructure, and UI layers.
* `/tests` folder contains unit and integration tests.

## Project Setup
Prerequisites:
* PHP and Composer are installed.

Running the Application:
1. Copy project files (e.g. `git clone`) and navigate to the main (root) project directory.
2. Run `composer install` to install dependencies and generate autoload files.
3. Use a web server like Apache or Nginx to serve the application, the main entry point is `/public/index.php` file. For local usage PHP built-in server might be enough. Navigate to `public` folder and run:
```
   php -S localhost:8000
```
4. Navigate to the application URL (e.g. `localhost:8000`).

The page simulates 100 payments for each strategy and shows how they flow to the gateways. The weighted strategy picks gateways randomly, so its results change slightly on every refresh.

## Tests

To run tests:
* Navigate to root project directory.
* Run in command line: `./vendor/bin/phpunit tests/Unit` to execute unit tests.
* Run in command line: `./vendor/bin/phpunit tests/Integration` to execute integration tests.
* Or run in command line: `./vendor/bin/phpunit tests` to execute all tests.




