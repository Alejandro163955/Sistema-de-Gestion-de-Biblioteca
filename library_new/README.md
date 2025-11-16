#  Sistema de Gestión de Biblioteca

##  Descripción del Proyecto

Sistema web completo para la gestión de bibliotecas desarrollado en PHP con arquitectura MVC. Permite la administración de libros, autores, usuarios y préstamos, con control de acceso basado en roles.

##  Características Principales

###  Sistema de Autenticación
- **Registro de usuarios** con validaciones completas
- **Inicio de sesión** seguro con username o email
- **Roles de usuario** (Administrador y Lector)
- **Gestión de sesiones** y logout seguro

###  Gestión de Contenido
- **CRUD completo de Autores** (Crear, Leer, Actualizar, Eliminar)
- **CRUD completo de Libros** con relación a autores
- **Sistema de Préstamos** con devoluciones
- **Historial personal** para cada usuario

###  Seguridad y Control
- **Passwords hasheados** con algoritmo bcrypt
- **Validación de datos** en frontend y backend
- **Consultas preparadas** contra SQL injection
- **Control de acceso** por roles

##  Arquitectura del Sistema
library_new/
├──  app/
│ ├──  core/ # Clases base del sistema
│ │ └── Database.php # Manejo de conexiones BD
│ ├──  models/ # Lógica de datos y negocio
│ │ ├── User.php # Gestión de usuarios
│ │ ├── Author.php # Gestión de autores
│ │ ├── Book.php # Gestión de libros
│ │ └── Loan.php # Gestión de préstamos
│ ├──  controllers/ # Lógica de aplicación
│ │ └── AuthController.php # Controlador de autenticación
│ └──  views/ # Interfaces de usuario
│ └──  auth/ # Vistas de autenticación
├──  config/
│ └── database.php # Configuración de base de datos
└──  public/ # Puntos de entrada web
├── index.php # Página de inicio
├── login.php # Inicio de sesión
├── register.php # Registro de usuarios
├── dashboard.php # Panel principal
├── authors.php # Gestión de autores
├── books.php # Gestión de libros
└── loans.php # Gestión de préstamos


##  Requisitos del Sistema

###  Requisitos Técnicos
- **PHP:** 7.4 o superior
- **MySQL:** 5.7 o superior
- **Servidor Web:** Apache o Nginx
- **Extensiones PHP:** PDO, MySQLi, session

###  Base de Datos
Ejecutar el script SQL incluido para crear la estructura:
```sql
-- Crear base de datos y tablas
CREATE DATABASE biblioteca_db;

-- Tabla de usuarios
CREATE TABLE USERS (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    role ENUM('admin','reader') DEFAULT 'reader'
);

-- Tabla de autores
CREATE TABLE AUTHORS (
    id_author INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    nationality VARCHAR(50)
);

-- Tabla de libros
CREATE TABLE BOOKS (
    id_book INT AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(255) NOT NULL,
    publication_year YEAR,
    id_author INT NOT NULL,
    FOREIGN KEY (id_author) REFERENCES AUTHORS(id_author)
);

-- Tabla de préstamos
CREATE TABLE LOANS (
    id_loan INT AUTO_INCREMENT PRIMARY KEY,
    id_book INT NOT NULL,
    id_user INT NOT NULL,
    loan_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('active','returned') DEFAULT 'active',
    FOREIGN KEY (id_book) REFERENCES BOOKS(id_book),
    FOREIGN KEY (id_user) REFERENCES USERS(id_user)
);

## Instalación y Configuración

Paso 1: Configuración del Entorno

Clonar o descargar el proyecto en el directorio web

Configurar un servidor web (XAMPP, WAMP, o similar)

Asegurar que PHP y MySQL estén funcionando

Paso 2: Configuración de Base de Datos

Crear la base de datos biblioteca_db

Ejecutar el script SQL de creación de tablas

Configurar las credenciales en config/database.php:

define('DB_HOST', 'localhost');
define('DB_NAME', 'biblioteca_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8');
Paso 3: Verificación
Acceder a http://localhost/library_new/public/index.php

Registrar el primer usuario (será "reader" por defecto)

Para acceso admin, crear manualmente un usuario con rol "admin"

## Roles y Permisos

// Administrador (admin)

 Gestión completa de autores y libros

 Registro y gestión de préstamos

 Devolución de libros prestados

 Visualización de estadísticas

 Acceso a todo el historial de préstamos

// Lector (reader)
 Visualización de catálogo de libros

 Visualización de lista de autores

 Acceso a su historial personal de préstamos

 No puede modificar contenido

 No puede gestionar préstamos

## Sistema de Autenticación

// Registro de Usuarios

Campos requeridos: username, email, password, full_name

// Validaciones:

Username único (mínimo 3 caracteres)

Email único con formato válido

Password mínimo 6 caracteres

Proceso seguro: Passwords almacenados con password_hash()

// Inicio de Sesión

Flexibilidad: Acepta username o email

Seguridad: Verificación con password_verify()

Experiencia: Mensajes de error descriptivos


### Módulos del Sistema

## Gestión de Autores
Listado completo de autores

Creación de nuevos autores

Edición de información existente

Eliminación con validación (no eliminar con libros asociados)

## Gestión de Libros
Catálogo completo con información de autores

Registro con ISBN único

Validación de datos y relaciones

## Sistema de Préstamos
Registro de nuevos préstamos

Devolución de libros

Historial personal y general

## Modelos

Clase User (app/models/User.php)

// Métodos principales
create($userData)          // Crear usuario
findByUsername($username)  // Buscar por usuario
verifyCredentials()        // Verificar login
getAll()                   // Obtener todos los usuarios

Clase Author (app/models/Author.php)

// Métodos principales  
getAll()                   // Listar autores
getById($id)               // Obtener autor específico
create($authorData)        // Crear autor
update($id, $authorData)   // Actualizar autor
delete($id)                // Eliminar autor

Clase Book (app/models/Book.php)

// Métodos principales
getAll()                   // Listar libros con autores
create($bookData)          // Crear libro
isbnExists($isbn)          // Verificar ISBN único
getAvailableBooks()        // Libros disponibles

Clase Loan (app/models/Loan.php)

// Métodos principales
getActiveLoans()           // Préstamos activos
create($loanData)          // Registrar préstamo
returnBook($loanId)        // Registrar devolución
getStats()                 // Obtener estadísticas

## Características Técnicas

Seguridad Implementada

Consultas preparadas contra SQL injection

Validación de datos de entrada

Control de acceso por roles

Manejo seguro de sesiones

Patrones de Diseño

MVC: Separación clara de responsabilidades

Singleton: Para gestión de conexiones a BD

Validación en frontend y backend

Mensajes de error descriptivos
