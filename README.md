# 🏪 Sistema de Stock para Kiosco

Un sistema completo de gestión de inventario para kioscos desarrollado con PHP, HTML, CSS y Bootstrap 5.

## ✨ Características

- **Visualización intuitiva**: Tabla responsive con estados de stock codificados por colores
- **Gestión completa**: Agregar, quitar y vender productos con validaciones
- **Panel de estadísticas**: Vista general del inventario en tiempo real
- **Interfaz moderna**: Diseño atractivo con Bootstrap 5 y CSS personalizado
- **Operaciones lógicas**: Uso de arrays y operadores lógicos en PHP
- **Sesiones PHP**: Persistencia de datos durante la sesión del usuario

## 🚀 Funcionalidades

### 📊 Panel de Control

- Total de productos en inventario
- Productos sin stock
- Productos con stock bajo
- Valor total del inventario

### 📦 Gestión de Productos

- **Agregar Stock**: Incrementar la cantidad de productos disponibles
- **Quitar Stock**: Reducir cantidad por devoluciones o ajustes
- **Vender Productos**: Procesar ventas con cálculo automático de totales
- **Estados Visuales**:
  - ✅ Stock Alto (más de 15 unidades)
  - 📊 Stock Medio (6-15 unidades)
  - ⚠️ Stock Bajo (1-5 unidades)
  - ❌ Sin Stock (0 unidades)

## 🛠️ Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework CSS**: Bootstrap 5.3.2
- **Iconos**: Font Awesome 6.4.0
- **Sesiones**: PHP Sessions para persistencia de datos

## 📁 Estructura del Proyecto

```
hay_stock/
├── .github/
│   └── copilot-instructions.md
├── css/
│   └── style.css
├── js/
│   └── script.js
├── index.php
└── README.md
```

## 🔧 Instalación

1. **Clonar o descargar** el proyecto en tu servidor web local
2. **Ubicar** los archivos en la carpeta htdocs de XAMPP o similar
3. **Iniciar** Apache desde el panel de XAMPP
4. **Acceder** a `http://localhost/hay_stock/`

## 💻 Requisitos del Sistema

- **Servidor Web**: Apache 2.4+
- **PHP**: Versión 7.4 o superior
- **Navegador**: Cualquier navegador moderno con soporte para ES6

## 🎯 Productos Precargados

El sistema incluye 8 productos de ejemplo:

- Bebidas (Coca Cola, Pepsi, Agua Mineral, Café Nescafé)
- Snacks (Papas Lays)
- Dulces (Galletas Oreo, Chicles Trident)
- Panadería (Pan Tostado)

## 🔄 Cómo Usar

### Agregar Stock

1. Hacer clic en el botón "Agregar" del producto deseado
2. Introducir la cantidad a agregar
3. Confirmar la operación

### Quitar Stock

1. Hacer clic en el botón "Quitar" del producto
2. Introducir la cantidad a quitar
3. El sistema validará que hay suficiente stock

### Realizar Venta

1. Hacer clic en el botón "Vender" del producto
2. Introducir la cantidad a vender
3. Ver el total calculado automáticamente
4. Confirmar la venta

## 🎨 Características de Diseño

- **Gradiente de fondo**: Diseño moderno con degradado azul-púrpura
- **Tarjetas con sombras**: Efectos de profundidad y hover
- **Tabla responsive**: Se adapta a diferentes tamaños de pantalla
- **Modales interactivos**: Ventanas emergentes para las operaciones
- **Animaciones suaves**: Transiciones CSS para mejor UX
- **Códigos de color**: Estados de stock visualmente diferenciados

## 🧠 Lógica de Negocio

### Arrays en PHP

- Productos almacenados en array asociativo multidimensional
- Estructura: `[id => ['nombre', 'stock', 'precio', 'categoria']]`

### Operadores Lógicos

- Validación de stock suficiente antes de ventas/retiros
- Cálculos condicionales según el estado del inventario
- Clasificación automática de productos por nivel de stock

### Sesiones PHP

- Persistencia de datos durante la navegación
- Inicialización automática de productos demo
- Mantenimiento del estado entre operaciones

## 🔒 Validaciones Implementadas

- **Stock no negativo**: Imposible reducir por debajo de 0
- **Cantidades positivas**: Solo se aceptan números enteros positivos
- **Productos existentes**: Validación de IDs de productos válidos
- **Límites de cantidad**: Máximo 999 unidades por operación

## 🎨 Personalización

### Colores de Estado

```css
.table-success  /* Stock Alto - Verde */
/* Stock Alto - Verde */
.table-info     /* Stock Medio - Azul */
.table-warning  /* Stock Bajo - Amarillo */
.table-danger; /* Sin Stock - Rojo */
```

### Umbral de Stock

Modifica la función `getEstadoStock()` en `index.php`:

```php
if ($stock <= 0) return 'Sin Stock';
elseif ($stock <= 5) return 'Stock Bajo';
elseif ($stock <= 15) return 'Stock Medio';
else return 'Stock Alto';
```

## 📱 Responsive Design

- **Desktop**: Vista completa con todas las características
- **Tablet**: Adaptación de botones y espaciados
- **Mobile**: Tabla responsive y botones apilados

## 🚀 Próximas Mejoras

- [ ] Base de datos MySQL para persistencia real
- [ ] Sistema de usuarios y autenticación
- [ ] Historial de ventas y reportes
- [ ] Códigos de barras para productos
- [ ] Alertas automáticas de stock bajo
- [ ] Exportación de datos a Excel/CSV

## 👨‍💻 Autor

**DiegoTe22** - _WebDeb.innovando_

---

### 📞 Soporte

Para soporte técnico o consultas sobre el proyecto, contacta al desarrollador.

### 📄 Licencia

Este proyecto es de uso libre para fines educativos y comerciales.

---

_Sistema desarrollado con ❤️ para la gestión eficiente de inventarios_
