#!/usr/bin/env python
# -*- coding: utf-8 -*-

"""
Este script crea un archivo .bat en la carpeta de inicio de Windows
para ejecutar automáticamente el monitor de archivos en segundo plano.
"""

import os
import sys
import winshell
from pathlib import Path

def create_startup_bat():
    """Crea un archivo .bat en la carpeta de inicio de Windows"""
    try:
        # Obtener rutas absolutas
        script_dir = Path(__file__).resolve().parent
        background_script = script_dir / "run_background.pyw"
        
        # Obtener la carpeta de inicio
        startup_folder = Path(winshell.startup())
        
        # Crear el archivo .bat
        bat_path = startup_folder / "Organizador de Fotos.bat"
        
        # Obtener la ruta a pythonw.exe
        pythonw_path = str(Path(sys.executable).parent / 'pythonw.exe')
        
        # Crear el contenido del archivo .bat
        bat_content = f'@echo off\r\n'
        bat_content += f'cd /d "{script_dir}"\r\n'
        bat_content += f'start "" "{pythonw_path}" "{background_script}"\r\n'
        
        # Escribir el archivo .bat
        with open(bat_path, 'w') as f:
            f.write(bat_content)
        
        # Verificar que el archivo se creó correctamente
        if bat_path.exists():
            print(f"✅ Archivo .bat creado correctamente en: {bat_path}")
            print("El organizador de fotos se iniciará automáticamente al iniciar Windows.")
            return True
        else:
            print(f"❌ No se pudo verificar la creación del archivo .bat en: {bat_path}")
            return False
            
    except Exception as e:
        print(f"❌ Error al crear el archivo .bat: {e}")
        print(f"Detalles del error: {type(e).__name__}")
        import traceback
        traceback.print_exc()
        return False

if __name__ == "__main__":
    create_startup_bat()
