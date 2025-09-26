#!/usr/bin/env python
# -*- coding: utf-8 -*-

"""
Este script crea un archivo .bat simple en la carpeta de inicio de Windows
"""

import os
import winshell
from pathlib import Path
import shutil

def create_simple_startup_bat():
    try:
        # Obtener rutas absolutas
        script_dir = Path(__file__).resolve().parent
        local_bat = script_dir / "OrganizadorDeFotos.bat"
        
        # Verificar que el archivo .bat local existe
        if not local_bat.exists():
            print(f"❌ No se encontró el archivo {local_bat}")
            return False
        
        # Obtener la carpeta de inicio
        startup_folder = Path(winshell.startup())
        
        # Ruta del archivo .bat en la carpeta de inicio
        startup_bat = startup_folder / "OrganizadorDeFotos.bat"
        
        # Copiar el archivo .bat a la carpeta de inicio
        shutil.copy2(local_bat, startup_bat)
        
        # Verificar que el archivo se copió correctamente
        if startup_bat.exists():
            print(f"✅ Archivo .bat copiado correctamente a: {startup_bat}")
            print("El organizador de fotos se iniciará automáticamente al iniciar Windows.")
            return True
        else:
            print(f"❌ No se pudo copiar el archivo .bat a: {startup_bat}")
            return False
            
    except Exception as e:
        print(f"❌ Error al crear el archivo .bat en la carpeta de inicio: {e}")
        return False

if __name__ == "__main__":
    create_simple_startup_bat()
