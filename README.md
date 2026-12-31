# Primeros Pasos (Greenter)
Ejemplo básico de creación de una factura electrónica con [Greenter](https://github.com/thegreenter/greenter) según el estandar **UBL 2.1**.

[![Open in Gitpod](https://gitpod.io/button/open-in-gitpod.svg)](https://gitpod.io/#https://github.com/thegreenter/firststeps)

## Requisitos
- PHP 8.1 o superior, con las extensiones `soap`, `openssl`, `dom` y `zip`.
- Greenter 6.0 está en beta, ver la [guía de actualización](https://github.com/thegreenter/greenter/blob/master/UPGRADE-6.0.md) desde 5.x.

## Ejecutar
```bash
composer install
php factura.php
```
