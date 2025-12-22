# E-commerce Platform API REST with Symfony, API Platform and JWT

An **E-commerce** application developed with **PHP 8.2** / **Symfony 7.2** / **API Platform 4.1** / **JWT** , using **LexikJWTAuthenticationBundle 3.1** / **DTOs** / **Docker Compose**.
It allows users to browse products, manage a shopping cart, and place orders securely.

---

## Technologies Used

-   PHP 8.2 (FPM)
-   Symfony 7
-   API Platform
-   Doctrine ORM
-   MariaDB 10.11.2
-   Nginx (stable-alpine)
-   LexikJWTAuthenticationBundle (JWT)
-   Symfony Serializer y DTOs
-   Docker
-   Docker Compose

---

## Main Features

-   **User** management (JWT login)
-   **Product** management
-   **Category** management
-   **Order** management
-   **Order-Product** management
-   DTOs to expose only the necessary fields in the API for the User entity
-   Authentication y authorization with **JWT**
-   RESTful API ready to be consumed by frontend or mobile applications
-   Support for unit and functional tests

---

## Installation with Docker

1. **Clone the repository**

````bash
git clone https://github.com/YohanDacosta/e-commerce.git
cd e-commerce

````
2. **Build images and start containers**

````bash
docker-compose exec up -d --build

````
4. **Install dependencies**

````bash
docker-compose exec -it php bash
composer install

````
5. API Testing **Postman**

````bash
"http://localhost:8060/api/users" [Get] - Retrieve all users stored in the database.
