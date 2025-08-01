# Fundamentos PHP

## 🎯 Propósito del Proyecto
Este es un proyecto de **aprendizaje de PHP** que muestra cómo estructurar una aplicación básica usando características modernas del lenguaje.

## 🏗️ Estructura y Características

### Clases Principales:
1. **`Course`** - Representa un curso con:
   - Título, subtítulo y descripción
   - Sistema de etiquetas (tags) con validaciones
   - Tipo de curso (gratuito o de pago)
   - Métodos mágicos (`__toString`, `__get`)

2. **`CourseType`** - Un enum que define:
   - Tipos de curso: `FREE` y `PAID`
   - Método para obtener etiquetas en español

### Conceptos de PHP Demostrados:
- ✅ **Namespaces** (`App\`)
- ✅ **Autoloading con Composer** (PSR-4)
- ✅ **Constructor con propiedades promovidas** (PHP 8+)
- ✅ **Enums** (PHP 8.1+)
- ✅ **Named arguments**
- ✅ **Métodos mágicos** (`__toString`, `__get`)
- ✅ **Match expressions**
- ✅ **Validaciones y lógica de negocio**

### Funcionalidades:
- Crear cursos con información completa
- Agregar etiquetas con validaciones (máximo 5, sin duplicados, no vacías)
- Renderizar cursos como HTML
- Distinguir entre cursos gratuitos y de pago

## 📚 Conceptos Básicos de PHP Utilizados

### Variables y Propiedades
- **Propiedades públicas**: Todas las propiedades de la clase `Course` son públicas y accesibles directamente
- **Tipos de datos**: Uso de `string`, `array` y objetos personalizados
- **Visibilidad**: Comprensión de `public`, `private` y `protected`

### Programación Orientada a Objetos (OOP)
- **Clases**: Definición y uso de clases (`Course`)
- **Objetos**: Instanciación de objetos con `new`
- **Métodos**: Funciones dentro de clases
- **Constructor**: Inicialización automática de objetos
- **Encapsulación**: Agrupación de datos y métodos relacionados

### Control de Flujo
- **Condicionales**: Uso de `if` para validaciones
- **Bucles**: `foreach` para iterar sobre arrays
- **Funciones de array**: `in_array()`, `count()`, `empty()`

### Manejo de Strings
- **Interpolación**: Inserción de variables en strings con `{}`
- **Concatenación**: Unión de strings con `.`
- **Escape de caracteres**: Manejo correcto de HTML en strings

### Arrays
- **Arrays indexados**: Para almacenar etiquetas
- **Manipulación de arrays**: Agregar elementos con `[]`
- **Iteración**: Recorrido de arrays con `foreach`

### Funciones y Métodos
- **Definición de funciones**: Métodos públicos y privados
- **Parámetros**: Paso de argumentos a funciones
- **Valores de retorno**: Uso de `return` y `void`
- **Validaciones**: Lógica de negocio en métodos

## 🚀 Cómo Funciona
El `index.php` crea un curso de ejemplo y lo muestra en una página web HTML, demostrando cómo PHP puede integrarse con HTML para crear contenido dinámico.

Este proyecto es perfecto para aprender PHP moderno y buenas prácticas de programación orientada a objetos en PHP.

