#!/usr/bin/env python
# -*- coding: utf-8 -*-

"""
Este script ejecuta el monitor de archivos en segundo plano.
La extensión .pyw hace que Windows ejecute el script sin mostrar una ventana de consola.
"""

import os
import sys
import subprocess
import logging
from pathlib import Path

# Configurar logging
log_file = Path(__file__).parent / 'background_service.log'
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(levelname)s - %(message)s',
    handlers=[
        logging.FileHandler(log_file),
    ]
)

logger = logging.getLogger(__name__)

def run_in_background():
    """Ejecuta el monitor de archivos en segundo plano"""
    try:
        # Obtener rutas absolutas
        script_dir = Path(__file__).resolve().parent
        monitor_script = script_dir / "monitor_files.py"
        python_exe = sys.executable
        
        # Crear carpetas diarias primero
        logger.info("Creando carpetas diarias...")
        create_folders_cmd = [python_exe, str(script_dir / "create_daily_folders.py")]
        subprocess.run(create_folders_cmd, check=True)
        
        # Iniciar el monitor en segundo plano
        logger.info("Iniciando monitor de archivos en segundo plano...")
        
        # Usar subprocess con DETACHED_PROCESS para ejecutar en segundo plano
        # El flag CREATE_NO_WINDOW evita que se muestre una ventana de consola
        startupinfo = subprocess.STARTUPINFO()
        startupinfo.dwFlags |= subprocess.STARTF_USESHOWWINDOW
        startupinfo.wShowWindow = 0  # SW_HIDE
        
        monitor_process = subprocess.Popen(
            [python_exe, str(monitor_script)],
            creationflags=subprocess.DETACHED_PROCESS | subprocess.CREATE_NO_WINDOW,
            startupinfo=startupinfo,
            stdout=subprocess.PIPE,
            stderr=subprocess.PIPE
        )
        
        logger.info(f"Monitor iniciado con PID: {monitor_process.pid}")
        return True
    except Exception as e:
        logger.error(f"Error al iniciar el servicio en segundo plano: {e}", exc_info=True)
        return False

if __name__ == "__main__":
    logger.info("Iniciando servicio en segundo plano...")
    success = run_in_background()
    if success:
        logger.info("Servicio iniciado correctamente en segundo plano")
    else:
        logger.error("Error al iniciar el servicio en segundo plano")
