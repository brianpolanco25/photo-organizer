# Organizador de Fotos

Esta aplicación organiza automáticamente fotos en carpetas según su tamaño.

## Características

- Crea carpetas diarias automáticamente a las 7 de la mañana
- Organiza fotos en subcarpetas según su tamaño (1.5in x 2.25in, 2in x 2in)
- Monitorea una carpeta de entrada para nuevas fotos
- Se ejecuta automáticamente al iniciar Windows

## Requisitos

- Python 3.6 o superior
- Bibliotecas Python (instalables con `pip install -r requirements.txt`):
  - watchdog
  - Pillow

## Instalación

1. Clona o descarga este repositorio
2. Instala las dependencias:

```
pip install -r requirements.txt
```

3. Configura las tareas programadas de Windows:

```
python setup_scheduler.py
```

## Uso

### Estructura de carpetas

- `incoming_photos/`: Coloca aquí las fotos que deseas organizar
- `organized_photos/`: Aquí se crearán las carpetas diarias con las fotos organizadas

### Ejecución manual

Para crear las carpetas del día actual:

```
python main.py --create-folders
```

Para iniciar el monitoreo de archivos:

```
python main.py --monitor
```

Para configurar las tareas programadas de Windows:

```
python main.py --setup-scheduler
```

Para ejecutar todas las tareas:

```
python main.py --all
```

### Ejecución en segundo plano

Para ejecutar la aplicación en segundo plano (sin mostrar ventana de consola):

```
pythonw run_background.pyw
```

Para configurar la aplicación para que se inicie automáticamente con Windows:

```
python create_startup_shortcut.py
```

Esto creará un acceso directo en la carpeta de inicio de Windows que ejecutará la aplicación en segundo plano cada vez que inicies sesión.

## Configuración

Puedes modificar la configuración en el archivo `config.ini`:

- `base_dir`: Directorio base para las carpetas organizadas
- `watch_dir`: Directorio a monitorear para nuevas fotos
- `sizes`: Tamaños de fotos a organizar (separados por comas)

## Registro de actividad

La aplicación registra todas las actividades en el archivo `file_organizer.log`.
