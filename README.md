<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

---

## REST APIs — Laravel JWT Authentication

This project implements a **REST API** using **Laravel** with **JWT (JSON Web Token)** authentication via the `tymon/jwt-auth` package. It supports role-based user types (`admin` / `user`), mobile number registration, and auto-generated unique user IDs.

---

## Features

- 🔐 JWT-based stateless authentication
- 👤 Role-based user types: `admin` and `user`
- 📱 Mobile number support on registration
- 🆔 Auto-generated unique `user_id` with `UID_` prefix
- 🔄 Token refresh without re-login
- 🚪 Secure logout (token invalidation)
- ✅ Consistent JSON response envelope

---

## API Endpoints

### Authentication

| Method | Endpoint           | Auth Required | Description                          |
|--------|--------------------|---------------|--------------------------------------|
| POST   | `/auth/register`   | ❌             | Register a new user (admin or user)  |
| GET    | `/auth/login`      | ❌             | Login and receive JWT access token   |
| GET    | `/auth/user/refresh`    | ✅             | Refresh the JWT token                |
| GET    | `/auth/user/logout`     | ✅             | Logout and invalidate the token      |

---
